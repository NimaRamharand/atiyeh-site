// Sends the theme and the atiyeh-core plugin to the live host over FTP.
// Content, database, uploads, form entries and résumés on the host are never touched.
//
//   npm run deploy          → upload
//   npm run deploy -- --dry → only check the connection and list what would be sent
//
// Settings come from a `.env` file in the project root (never committed):
//   FTP_SERVER=ftp.amarpp.com
//   FTP_USERNAME=name@amarpp.com
//   FTP_PASSWORD=...
//   FTP_DIR=wp-content          # path of wp-content as seen from the FTP account's own folder
//   FTP_SECURE=true             # FTPS (explicit TLS); set to false only if the host has no TLS
//
// Each folder is uploaded next to the live one as «<name>.uploading» and then swapped in with two
// renames, so visitors never see a half-uploaded theme. The previous version is moved to
// wp-content/atiyeh-deploy-backup/ (outside themes/ and plugins/, so WordPress does not list it).
import { Client } from 'basic-ftp';
import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT } from './lib.mjs';

const dry = process.argv.includes('--dry');
const env = loadEnv(join(ROOT, '.env'));
for (const key of ['FTP_SERVER', 'FTP_USERNAME', 'FTP_PASSWORD']) {
  if (!env[key]) fail(`مقدار ${key} در فایل .env نیست. نمونه: .env.example`);
}
const remoteBase = (env.FTP_DIR || 'wp-content').replace(/\/+$/, '');
const parts = [
  ['themes', 'atiyeh'],
  ['plugins', 'atiyeh-core'],
];

const client = new Client(60_000);
try {
  await client.access({
    host: env.FTP_SERVER,
    port: Number(env.FTP_PORT || 21),
    user: env.FTP_USERNAME,
    password: env.FTP_PASSWORD,
    secure: env.FTP_SECURE !== 'false',
    secureOptions: { rejectUnauthorized: env.FTP_TLS_STRICT === 'true' },
  });
  console.log('✔ اتصال به هاست برقرار شد');

  // Sanity check: the target must look like a WordPress wp-content folder.
  let top;
  try {
    top = (await client.list(remoteBase)).map((f) => f.name);
  } catch {
    const here = (await client.list('/')).map((f) => f.name).join(', ');
    fail(`مسیر «${remoteBase}» روی هاست پیدا نشد. FTP_DIR را درست کنید. پوشه‌هایی که این اکانت FTP می‌بیند: ${here || '(خالی)'}`);
  }
  if (!top.includes('themes') || !top.includes('plugins')) {
    fail(`در مسیر «${remoteBase}» پوشه‌های themes و plugins پیدا نشد. FTP_DIR را بررسی کنید. محتویات: ${top.join(', ')}`);
  }

  for (const [kind, name] of parts) {
    const local = join(ROOT, 'wp-content', kind, name);
    const dir = `${remoteBase}/${kind}`;
    const files = countFiles(local);
    if (dry) { console.log(`• ${kind}/${name}: ${files} فایل آماده ارسال`); continue; }

    console.log(`▸ ارسال ${kind}/${name} (${files} فایل)…`);
    await removeIfExists(`${dir}/${name}.uploading`);
    await client.ensureDir(`${dir}/${name}.uploading`);
    await client.cd('/');
    await client.uploadFromDir(local, `${dir}/${name}.uploading`);
    await client.cd('/');

    const backup = `${remoteBase}/atiyeh-deploy-backup`;
    await client.ensureDir(backup);
    await client.cd('/');
    const names = (await client.list(dir)).map((f) => f.name);
    await removeIfExists(`${backup}/${kind}-${name}`);
    if (names.includes(name)) await client.rename(`${dir}/${name}`, `${backup}/${kind}-${name}`);
    await client.rename(`${dir}/${name}.uploading`, `${dir}/${name}`);
    console.log(`✔ ${kind}/${name} به‌روز شد (نسخه قبلی در atiyeh-deploy-backup)`);
  }
  console.log(dry ? '\n✔ بررسی تمام شد؛ چیزی ارسال نشد.' : '\n✔ سایت به‌روز شد. صفحه را با Ctrl+F5 تازه کنید.');
} catch (err) {
  fail(`ارسال ناموفق بود: ${err.message}`);
} finally {
  client.close();
}

async function removeIfExists(path) {
  try { await client.removeDir(path); } catch { /* not there */ }
  await client.cd('/');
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
