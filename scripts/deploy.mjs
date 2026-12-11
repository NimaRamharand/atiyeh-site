// Sends the theme and the atiyeh-core plugin to the host over FTP(S).
// Content, database, uploads, form entries and résumés on the host are never touched.
//
//   npm run deploy            → CHECK ONLY: connects, shows what would be sent. Sends nothing.
//   npm run deploy:staging    → sends to the test copy of the site (asks for confirmation)
//   npm run deploy:live       → sends to the real site (asks for confirmation)
//   npm run rollback:staging  → puts back the version that was there before the last send
//   npm run rollback:live
//
// (Modes are separate npm scripts on purpose: PowerShell strips «--», so «npm run deploy -- --dry»
// would not reach this script.)
//
// Settings: `.env` in the project root (never committed), see .env.example.
//
// How a send works, per folder (themes/atiyeh, plugins/atiyeh-core):
//   1. upload to wp-content/atiyeh-deploy/incoming/…   (outside themes/ and plugins/: WordPress ignores it)
//   2. move the live folder to wp-content/atiyeh-deploy/previous/…
//   3. move the uploaded folder into place
// If the upload breaks halfway, step 2–3 never run and the site keeps the old version.
import { Client } from 'basic-ftp';
import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { createInterface } from 'node:readline/promises';
import { ROOT } from './lib.mjs';

const arg = process.argv[2] || 'check';
const [action, target] = arg.includes(':') ? arg.split(':') : [arg, 'live'];
if (!['check', 'send', 'rollback'].includes(action) || !['live', 'staging'].includes(target)) fail(`دستور نامعتبر: ${arg}`);

const env = loadEnv(join(ROOT, '.env'));
for (const key of ['FTP_SERVER', 'FTP_USERNAME', 'FTP_PASSWORD']) {
  if (!env[key]) fail(`مقدار ${key} در فایل .env نیست. نمونه: .env.example`);
}
const dirKey = target === 'staging' ? 'FTP_DIR_STAGING' : 'FTP_DIR';
if (target === 'staging' && !env.FTP_DIR_STAGING) fail('برای نسخه آزمایشی، FTP_DIR_STAGING را در .env بنویسید.');
const base = (env[dirKey] || 'wp-content').replace(/\/+$/, '');
const work = `${base}/atiyeh-deploy`;
const parts = [['themes', 'atiyeh'], ['plugins', 'atiyeh-core']];
const label = target === 'staging' ? 'نسخه آزمایشی (staging)' : 'سایت اصلی';

let client = new Client(60_000);
try {
  // Ask BEFORE connecting: an FTP connection left idle while waiting for the answer is dropped by
  // the host («Timeout (control socket)»).
  if (action === 'send') await confirm(`قالب و افزونه روی «${label}» جایگزین شوند؟ برای ادامه «بله» یا yes بنویسید: `);
  if (action === 'rollback') await confirm(`نسخه قبلی روی «${label}» برگردانده شود؟ برای ادامه «بله» یا yes بنویسید: `);

  await withRetry(() => connect(), 4, false);
  console.log(`✔ اتصال برقرار شد — مقصد: ${label} (${base})`);
  await checkTarget(base);

  if (action === 'check') {
    for (const [kind, name] of parts) {
      console.log(`• ${kind}/${name}: ${countFiles(join(ROOT, 'wp-content', kind, name))} فایل آماده ارسال`);
    }
    await report();
    console.log('\n✔ فقط بررسی بود؛ چیزی ارسال نشد.');
    console.log('  ارسال به نسخه آزمایشی: npm run deploy:staging');
    console.log('  ارسال به سایت اصلی:   npm run deploy:live');
  } else if (action === 'send') {
    await withRetry(() => cleanupLegacy());
    for (const [kind, name] of parts) await withRetry(() => send(kind, name));
    console.log(`\n✔ ${label} به‌روز شد. صفحه را با Ctrl+F5 تازه کنید.`);
    console.log(`  اگر مشکلی دیدید: npm run rollback:${target}`);
  } else {
    for (const [kind, name] of parts) await withRetry(() => rollback(kind, name));
    console.log(`\n✔ نسخه قبلی روی ${label} برگشت.`);
  }
} catch (err) {
  fail(`ناموفق بود: ${err.message}\n  سایت با نسخه قبلی کار می‌کند؛ جایگزینی فقط بعد از کامل شدن آپلود انجام می‌شود.\n  دوباره همان دستور را بزنید؛ از نو و امن ادامه می‌دهد.`);
} finally {
  client.close();
}

async function connect() {
  client.close();
  client = new Client(60_000);
  client.ftp.verbose = env.FTP_VERBOSE === 'true';
  console.log(`… اتصال به ${env.FTP_SERVER}`);
  await client.access({
    host: env.FTP_SERVER,
    port: Number(env.FTP_PORT || 21),
    user: env.FTP_USERNAME,
    password: env.FTP_PASSWORD,
    secure: env.FTP_SECURE !== 'false',
    secureOptions: { rejectUnauthorized: env.FTP_TLS_STRICT === 'true' },
  });
}

// Every step is safe to repeat, so a dropped connection is reopened and the step run again.
// The initial connect is retried the same way (reconnect = false: the step itself connects).
async function withRetry(step, tries = 3, reconnect = true) {
  for (let i = 1; ; i++) {
    try {
      return await step();
    } catch (err) {
      if (i >= tries) throw err;
      console.log(`  ⚠ ${reconnect ? 'اتصال قطع شد' : 'اتصال برقرار نشد'} (${err.message})؛ تلاش ${i + 1} از ${tries} تا چند ثانیه دیگر…`);
      await new Promise((r) => setTimeout(r, 5000 * i));
      if (reconnect) await withRetry(() => connect(), 3, false);
    }
  }
}

async function send(kind, name) {
  const local = join(ROOT, 'wp-content', kind, name);
  const live = `${base}/${kind}/${name}`;
  const incoming = `${work}/incoming/${kind}-${name}`;
  const previous = `${work}/previous/${kind}-${name}`;
  console.log(`▸ آپلود ${kind}/${name} (${countFiles(local)} فایل)…`);
  await removeDir(incoming);
  await client.ensureDir(incoming);
  await client.cd('/');
  await client.uploadFromDir(local, incoming);
  await client.cd('/');
  await client.ensureDir(`${work}/previous`);
  await client.cd('/');
  // If a retry finds no live folder, the old one is already in previous/: keep it there.
  if (await exists(live)) {
    await removeDir(previous);
    await client.rename(live, previous);
  }
  await client.rename(incoming, live);
  console.log(`✔ ${kind}/${name} جایگزین شد`);
}

async function rollback(kind, name) {
  const live = `${base}/${kind}/${name}`;
  const previous = `${work}/previous/${kind}-${name}`;
  if (!(await exists(previous))) { console.log(`• ${kind}/${name}: نسخه قبلی وجود ندارد؛ دست نخورد`); return; }
  const swap = `${work}/swap-${kind}-${name}`;
  await removeDir(swap);
  if (await exists(live)) await client.rename(live, swap);
  await client.rename(previous, live);
  if (await exists(swap)) await client.rename(swap, previous); // rollback again = back to the newer one
  console.log(`✔ ${kind}/${name} به نسخه قبلی برگشت`);
}

// Folders left by the first version of this script inside themes/ and plugins/.
async function cleanupLegacy() {
  for (const [kind, name] of parts) {
    for (const suffix of ['.uploading', '.previous']) await removeDir(`${base}/${kind}/${name}${suffix}`);
  }
}

async function report() {
  for (const [kind, name] of parts) {
    const leftovers = [`${base}/${kind}/${name}.uploading`, `${base}/${kind}/${name}.previous`];
    for (const p of leftovers) if (await exists(p)) console.log(`  ⚠ پوشه اضافه «${p}» روی هاست هست؛ در ارسال بعدی پاک می‌شود.`);
    console.log(`  نسخه قبلی برای برگرداندن ${kind}/${name}: ${(await exists(`${work}/previous/${kind}-${name}`)) ? 'موجود' : 'ندارد'}`);
  }
}

async function checkTarget(path) {
  let names;
  try {
    names = (await client.list(path)).map((f) => f.name);
  } catch {
    const here = (await client.list('/')).map((f) => f.name).join(', ');
    fail(`مسیر «${path}» روی هاست پیدا نشد. ${dirKey} را در .env درست کنید. پوشه‌هایی که این اکانت FTP می‌بیند: ${here || '(خالی)'}`);
  }
  if (!names.includes('themes') || !names.includes('plugins')) {
    fail(`«${path}» پوشه wp-content وردپرس نیست (themes و plugins ندارد). محتویات: ${names.join(', ')}`);
  }
}

async function exists(path) {
  const i = path.lastIndexOf('/');
  try {
    return (await client.list(path.slice(0, i) || '/')).some((f) => f.name === path.slice(i + 1));
  } catch {
    return false;
  } finally {
    await client.cd('/');
  }
}

async function removeDir(path) {
  if (await exists(path)) await client.removeDir(path);
  await client.cd('/');
}

async function confirm(question) {
  if (process.argv.includes('--yes')) return;
  const rl = createInterface({ input: process.stdin, output: process.stdout });
  const answer = (await rl.question(question)).trim().toLowerCase();
  rl.close();
  if (!['بله', 'yes', 'y'].includes(answer)) fail('لغو شد؛ چیزی تغییر نکرد.');
}

function countFiles(dir) {
  let n = 0;
  for (const f of readdirSync(dir)) {
    const p = join(dir, f);
    n += statSync(p).isDirectory() ? countFiles(p) : 1;
  }
  return n;
}

function loadEnv(file) {
  if (!existsSync(file)) fail('فایل .env پیدا نشد. از روی .env.example بسازید و اطلاعات FTP را در آن بنویسید.');
  const out = {};
  for (const line of readFileSync(file, 'utf8').split(/\r?\n/)) {
    const m = line.match(/^\s*([A-Z_]+)\s*=\s*(.*?)\s*$/);
    if (m) out[m[1]] = m[2].replace(/^(['"])(.*)\1$/, '$2');
  }
  return out;
}

function fail(msg) {
  console.error('✖ ' + msg);
  process.exit(1);
}
