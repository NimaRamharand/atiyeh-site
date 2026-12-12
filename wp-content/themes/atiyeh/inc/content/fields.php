<?php
/**
 * Every operator-editable text and image of the theme, grouped by admin screen
 * (پیشخوان ← محتوای سایت). Each field's `default` is the text the site shipped with, so a site
 * that has never saved anything looks exactly as before — no data migration is needed.
 *
 * Field types: text | textarea | html (paragraph with <strong>, <a>, <br>) | url (absolute or «/path/») |
 * image (attachment ID; default = file in assets/img) | icon | lines (one item per line) |
 * select (`options`) | repeater (`fields`, rows of the types above).
 *
 * @package Atiyeh
 */

/** Icon choices for icon fields: name => label. */
function atiyeh_icon_choices(): array {
	return array(
		'target' => 'هدف', 'award' => 'نشان', 'shield' => 'سپر', 'users' => 'افراد', 'clock' => 'ساعت',
		'pin' => 'مکان', 'phone' => 'تلفن', 'mail' => 'نامه', 'doc' => 'سند', 'plaque' => 'پلاک', 'layers' => 'لایه‌ها',
		'chart' => 'نمودار', 'spark' => 'درخشش', 'growth' => 'رشد', 'check' => 'تیک', 'search' => 'جستجو',
	);
}

/**
 * Admin screens: slug => [ title, description, fields ].
 *
 * @return array<string, array{title:string, desc:string, fields:array<string, array<string, mixed>>}>
 */
function atiyeh_content_groups(): array {
	static $groups = null;
	if ( null !== $groups ) {
		return $groups;
	}
	$icon_row = static fn( string $t = 'عنوان', string $d = 'توضیح' ): array => array(
		'icon'  => array( 'type' => 'icon', 'label' => 'آیکن' ),
		'title' => array( 'type' => 'text', 'label' => $t ),
		'desc'  => array( 'type' => 'textarea', 'label' => $d ),
	);
	$plain_row = static fn(): array => array(
		'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
		'desc'  => array( 'type' => 'textarea', 'label' => 'توضیح' ),
	);

	$groups = array(
		'home'     => array(
			'title'  => 'صفحه اصلی',
			'desc'   => 'متن‌ها و تصاویر بخش‌های صفحه اصلی، به ترتیب نمایش. اسلاید مناسبتی، کارفرمایان، پروژه‌ها و آمار دایره‌ای منوهای جدا دارند.',
			'fields' => array(
				'home.slides'               => array(
					'type'    => 'repeater',
					'label'   => 'اسلایدهای بالای صفحه (بعد از اسلاید مناسبتی)',
					'fields'  => array(
						'kicker' => array( 'type' => 'text', 'label' => 'برچسب کوچک' ),
						'title'  => array( 'type' => 'text', 'label' => 'عنوان' ),
						'desc'   => array( 'type' => 'textarea', 'label' => 'متن' ),
						'cta'    => array( 'type' => 'text', 'label' => 'متن دکمه' ),
						'link'   => array( 'type' => 'url', 'label' => 'لینک دکمه' ),
						'image'  => array( 'type' => 'image', 'label' => 'تصویر' ),
						'style'  => array( 'type' => 'select', 'label' => 'رنگ پس‌زمینه', 'options' => array( 'blue' => 'آبی', 'slate' => 'طوسی تیره', 'mixed' => 'آبی و طوسی', 'navy' => 'سرمه‌ای' ) ),
						'visual' => array( 'type' => 'select', 'label' => 'تصویرسازی', 'options' => array( 'photo' => 'عکس', 'ai' => 'گرافیک هوش مصنوعی (بدون عکس)' ) ),
					),
					'default' => array(
						array( 'kicker' => 'خدمت اصلی', 'title' => 'پلاک کدپستی، نشانی درست هر ملک', 'desc' => 'تولید، نصب و بهنگام‌سازی پلاک کدپستی در سطح شهر، همراه با کنترل کیفیت میدانی.', 'cta' => 'خدمات پلاک', 'link' => '/services/postal-code-plaque/', 'image' => 'smart-qr-plaque-install.webp', 'style' => 'blue', 'visual' => 'photo' ),
						array( 'kicker' => 'آرشیو الکترونیک', 'title' => 'اسناد سازمان شما، دیجیتال و در دسترس', 'desc' => 'اسکن عمده اسناد و پرونده‌های پزشکی و ثبت در نرم‌افزار بایگانی؛ بدون دغدغه فضا و فرسودگی کاغذ.', 'cta' => 'اسکن و آرشیو اسناد', 'link' => '/services/medical-records-scanning/', 'image' => 'scan-medical-records-operator.webp', 'style' => 'slate', 'visual' => 'photo' ),
						array( 'kicker' => 'میدانی', 'title' => 'بهنگام‌سازی کدپستی در سراسر شهر', 'desc' => 'برداشت میدانی و به‌روزرسانی نشانی و کدپستی ساختمان‌ها با نیروهای آموزش‌دیده.', 'cta' => 'بهنگام‌سازی', 'link' => '/services/postal-code-update/', 'image' => 'plaque-install-gate.webp', 'style' => 'mixed', 'visual' => 'photo' ),
						array( 'kicker' => 'خدمات انفورماتیک', 'title' => 'راهکارهای هوشمند، با قدرت هوش مصنوعی', 'desc' => 'سامانه‌های اختصاصی، خودکارسازی فرایندها و تحلیل داده؛ برای سازمانی سریع‌تر، دقیق‌تر و کم‌هزینه‌تر.', 'cta' => 'خدمات انفورماتیک', 'link' => '/services/informatics-ai/', 'image' => '', 'style' => 'navy', 'visual' => 'ai' ),
					),
				),
				'home.clients_title'        => array( 'type' => 'text', 'label' => 'تیتر نوار لوگوی کارفرمایان', 'default' => 'مورد اعتماد کارفرمایان' ),
				'home.about_kicker'         => array( 'type' => 'text', 'label' => 'درباره شرکت: برچسب', 'default' => 'درباره شرکت' ),
				'home.about_title'          => array( 'type' => 'text', 'label' => 'درباره شرکت: تیتر', 'default' => 'آمار پژوهان پارسیان' ),
				'home.about_lead'           => array( 'type' => 'html', 'label' => 'درباره شرکت: متن معرفی', 'help' => 'برای پررنگ کردن عبارت‌های مهم: <strong>عبارت</strong>', 'default' => 'شرکت آمار پژوهان پارسیان در اصفهان، از سال ۱۳۸۸ در اجرای <strong>طرح‌های آماری و سرشماری</strong>، <strong>اسکن و آرشیو الکترونیک اسناد</strong>، <strong>بهنگام‌سازی کدپستی</strong> و <strong>ساخت و نصب پلاک‌های کدپستی هوشمند</strong> فعالیت می‌کند. گواهینامه صلاحیت شرکت‌های آماری از مرکز آمار ایران و گواهینامه صلاحیت انفورماتیک از سازمان برنامه و بودجه، در کنار اجرای بخش قابل توجهی از طرح‌های آماری و پروژه‌های کلان کشور، آمار پژوهان پارسیان را به شریکی قابل اعتماد برای سازمان‌های دولتی و خصوصی تبدیل کرده است.' ),
				'home.about_image'          => array( 'type' => 'image', 'label' => 'درباره شرکت: تصویر', 'default' => 'plaque-site-inspection.webp' ),
				'home.about_mission_label'  => array( 'type' => 'text', 'label' => 'درباره شرکت: برچسب روی تصویر', 'default' => 'رسالت ما' ),
				'home.about_mission'        => array( 'type' => 'text', 'label' => 'درباره شرکت: جمله روی تصویر', 'default' => 'نشانی دقیق و اسناد ماندگار، برای شهری منظم‌تر' ),
				'home.areas_kicker'         => array( 'type' => 'text', 'label' => 'حوزه‌های فعالیت: برچسب', 'default' => 'خدمات' ),
				'home.areas_title'          => array( 'type' => 'text', 'label' => 'حوزه‌های فعالیت: تیتر', 'default' => 'حوزه‌های فعالیت' ),
				'home.areas_desc'           => array( 'type' => 'text', 'label' => 'حوزه‌های فعالیت: توضیح', 'default' => 'از برداشت و بهنگام‌سازی کدپستی و نصب پلاک تا اسکن عمده اسناد.' ),
				'home.areas'                => array(
					'type'    => 'repeater',
					'label'   => 'حوزه‌های فعالیت (شماره‌ها خودکار است)',
					'fields'  => $plain_row(),
					'default' => array(
						array( 'title' => 'تولید پلاک کدپستی', 'desc' => 'طراحی و ساخت پلاک ماندگار با استاندارد کدپستی' ),
						array( 'title' => 'نصب میدانی پلاک', 'desc' => 'نصب پلاک بر سر در ساختمان‌ها با تیم آموزش‌دیده' ),
						array( 'title' => 'بهنگام‌سازی کدپستی', 'desc' => 'به‌روزرسانی نشانی و کدپستی واحدها و ساختمان‌ها' ),
						array( 'title' => 'کنترل کیفیت نصب', 'desc' => 'بازرسی و تأیید صحت نصب و اطلاعات هر پلاک' ),
						array( 'title' => 'اسکن عمده اسناد', 'desc' => 'اسکن سریع و دقیق حجم بالای اسناد سازمانی' ),
					),
				),
				'home.products_kicker'      => array( 'type' => 'text', 'label' => 'خدمات شاخص: برچسب', 'default' => 'خدمات شاخص' ),
				'home.products_title'       => array( 'type' => 'text', 'label' => 'خدمات شاخص: تیتر', 'default' => 'خدمات شاخص، یک تعهد به کیفیت' ),
				'home.products_main_badge'  => array( 'type' => 'text', 'label' => 'کارت بزرگ: برچسب', 'default' => 'خدمت اصلی' ),
				'home.products_main_title'  => array( 'type' => 'text', 'label' => 'کارت بزرگ: عنوان', 'default' => 'پلاک کدپستی' ),
				'home.products_main_desc'   => array( 'type' => 'textarea', 'label' => 'کارت بزرگ: متن', 'default' => 'تولید و نصب پلاک کدپستی و بهنگام‌سازی نشانی ساختمان‌ها، از برداشت میدانی تا تأیید نهایی.' ),
				'home.products_main_link'   => array( 'type' => 'url', 'label' => 'کارت بزرگ: لینک', 'default' => '/services/postal-code-plaque/' ),
				'home.products_main_image'  => array( 'type' => 'image', 'label' => 'کارت بزرگ: تصویر', 'default' => 'plaque-install-officials.webp' ),
				'home.products_cards'       => array(
					'type'    => 'repeater',
					'label'   => 'کارت‌های کوچک (۴ کارت)',
					'max'     => 4,
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'link'  => array( 'type' => 'url', 'label' => 'لینک' ),
					),
					'default' => array(
						array( 'title' => 'آرشیو الکترونیک اسناد', 'link' => '/services/medical-records-scanning/' ),
						array( 'title' => 'نصب و بهنگام‌سازی', 'link' => '/services/postal-code-update/' ),
						array( 'title' => 'اسکن مدارک پزشکی', 'link' => '/services/medical-records-scanning/' ),
						array( 'title' => 'آمارگیری و داده‌آمایی', 'link' => '/services/statistical-surveys/' ),
					),
				),
				'home.ticker'               => array( 'type' => 'lines', 'label' => 'نوار متحرک (هر خط یک عبارت)', 'default' => array( 'پلاک کدپستی', 'آرشیو الکترونیک اسناد', 'بهنگام‌سازی کدپستی', 'آمارگیری میدانی', 'ژئوکدسازی', 'اسکن مدارک پزشکی' ) ),
				'home.scanner_kicker'       => array( 'type' => 'text', 'label' => 'اسکنر: برچسب', 'default' => 'مشاوره و تأمین تجهیزات' ),
				'home.scanner_title'        => array( 'type' => 'text', 'label' => 'اسکنر: تیتر', 'default' => 'اسکنر مناسب کارتان را با هم انتخاب کنیم' ),
				'home.scanner_lead'         => array( 'type' => 'textarea', 'label' => 'اسکنر: متن', 'default' => 'تجربه اجرای پروژه‌های اسکن عمده کمک می‌کند بهترین دستگاه را متناسب با نیاز سازمان شما پیشنهاد دهیم؛ از مشاوره و خرید تا راه‌اندازی و آموزش.' ),
				'home.scanner_points'       => array(
					'type'    => 'repeater',
					'label'   => 'اسکنر: موارد',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'target', 'title' => 'مشاوره انتخاب', 'desc' => 'اسکنر متناسب با حجم کار، نوع و اندازه اسناد و بودجه شما.' ),
						array( 'icon' => 'layers', 'title' => 'تأمین دستگاه', 'desc' => 'خرید اسکنر و تجهیزات جانبی موردنیاز با هماهنگی کامل.' ),
						array( 'icon' => 'spark', 'title' => 'نصب و راه‌اندازی', 'desc' => 'راه‌اندازی دستگاه و تنظیم نرم‌افزار اسکن در محل شما.' ),
						array( 'icon' => 'users', 'title' => 'آموزش و پشتیبانی', 'desc' => 'آموزش اپراتورها و همراهی پس از خرید.' ),
					),
				),
				'home.scanner_cta'          => array( 'type' => 'text', 'label' => 'اسکنر: متن دکمه', 'default' => 'درخواست مشاوره خرید' ),
				'home.projects_kicker'      => array( 'type' => 'text', 'label' => 'پروژه‌ها: برچسب', 'default' => 'نمونه کارها' ),
				'home.projects_title'       => array( 'type' => 'text', 'label' => 'پروژه‌ها: تیتر', 'default' => 'پروژه‌های شاخص' ),
				'home.informatics_kicker'   => array( 'type' => 'text', 'label' => 'انفورماتیک: برچسب', 'default' => 'خدمات انفورماتیک' ),
				'home.informatics_title'    => array( 'type' => 'text', 'label' => 'انفورماتیک: تیتر', 'default' => 'از داده تا تصمیم، با هوش مصنوعی' ),
				'home.informatics_lead'     => array( 'type' => 'textarea', 'label' => 'انفورماتیک: متن', 'default' => 'در کنار پلاک کدپستی و آرشیو اسناد، راهکارهای نرم‌افزاری و هوشمند برای سازمان‌ها ارائه می‌کنیم. با بهره‌گیری از هوش مصنوعی، کارهای زمان‌بر را خودکار می‌کنیم و داده‌های پراکنده را به اطلاعاتی قابل اتکا برای مدیریت تبدیل می‌کنیم.' ),
				'home.informatics_cards'    => array(
					'type'    => 'repeater',
					'label'   => 'انفورماتیک: کارت‌ها',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'layers', 'title' => 'سامانه‌ها و نرم‌افزارهای تحت وب', 'desc' => 'طراحی و پیاده‌سازی سامانه‌های اختصاصی، متناسب با فرایندهای سازمان شما.' ),
						array( 'icon' => 'spark', 'title' => 'خودکارسازی با هوش مصنوعی', 'desc' => 'سپردن کارهای تکراری مثل دسته‌بندی، پاسخ‌گویی و گزارش‌گیری به دستیارهای هوشمند.' ),
						array( 'icon' => 'doc', 'title' => 'استخراج هوشمند اطلاعات از اسناد', 'desc' => 'تبدیل اسناد اسکن‌شده به متن قابل جستجو و بیرون کشیدن اطلاعات کلیدی، به کمک هوش مصنوعی.' ),
						array( 'icon' => 'chart', 'title' => 'تحلیل داده و داشبورد مدیریتی', 'desc' => 'نمایش شاخص‌های کلیدی در داشبوردهای گویا، برای تصمیم‌گیری سریع‌تر و دقیق‌تر.' ),
					),
				),
				'home.trust_kicker'         => array( 'type' => 'text', 'label' => 'حسن انجام کار: برچسب', 'default' => 'حسن انجام کار' ),
				'home.trust_title'          => array( 'type' => 'text', 'label' => 'حسن انجام کار: تیتر', 'default' => 'سندی بر تخصص و تعهد' ),
				'home.trust_desc'           => array( 'type' => 'textarea', 'label' => 'حسن انجام کار: متن', 'default' => 'ده‌ها پلاک نصب‌شده، هرکدام با لوح سپاس کارفرمایان. نمونه‌ای از تقدیرنامه‌ها را ببینید.' ),
				'home.trust_image'          => array( 'type' => 'image', 'label' => 'حسن انجام کار: تصویر', 'default' => 'trust-plaques.webp' ),
				'home.process_kicker'       => array( 'type' => 'text', 'label' => 'روش کار: برچسب', 'default' => 'روش کار' ),
				'home.process_title'        => array( 'type' => 'text', 'label' => 'روش کار: تیتر', 'default' => 'از درخواست تا تحویل، در چهار گام' ),
				'home.steps'                => array(
					'type'    => 'repeater',
					'label'   => 'روش کار: مراحل (در صفحه‌های خدمات هم نمایش داده می‌شود)',
					'fields'  => $plain_row(),
					'default' => array(
						array( 'title' => 'ثبت درخواست', 'desc' => 'دریافت نیاز و بررسی اولیه توسط کارشناس' ),
						array( 'title' => 'طراحی و برنامه‌ریزی', 'desc' => 'تعیین نیروها، تجهیزات و زمان‌بندی پروژه' ),
						array( 'title' => 'اجرا', 'desc' => 'نصب میدانی پلاک یا اسکن عمده اسناد با کنترل کیفیت' ),
						array( 'title' => 'گزارش و تحویل', 'desc' => 'تحویل پلاک‌ها و گزارش، یا آرشیو دیجیتال قابل جستجو' ),
					),
				),
				'home.request_kicker'       => array( 'type' => 'text', 'label' => 'درخواست خدمات: برچسب', 'default' => 'درخواست خدمات' ),
				'home.request_title'        => array( 'type' => 'text', 'label' => 'درخواست خدمات: تیتر', 'default' => 'پروژه‌تان را برای ما بنویسید' ),
				'home.request_desc'         => array( 'type' => 'textarea', 'label' => 'درخواست خدمات: متن', 'default' => 'فرم را تکمیل کنید تا کارشناسان ما برای بررسی و ارائه پیشنهاد با شما تماس بگیرند.' ),
				'home.careers_title'        => array( 'type' => 'text', 'label' => 'همکاری: تیتر', 'help' => 'عنوان‌های شغلی زیر آن، خودکار از آگهی‌های فعال می‌آید.', 'default' => 'به تیم ما بپیوندید' ),
				'home.careers_desc'         => array( 'type' => 'textarea', 'label' => 'همکاری: متن', 'default' => 'نیروهای میدانی، همگام‌ساز، اپراتور اسکن و نصاب پلاک کدپستی؛ رزومه خود را برای ما ارسال کنید.' ),
			),
		),
		'services' => array(
			'title'  => 'خدمات',
			'desc'   => 'صفحه «خدمات» (فهرست). عنوان، متن و تصویر هر کارت، و متن، ویژگی‌ها و پرسش‌های هر خدمت، در «برگه‌ها ← خدمات ← نام خدمت» ویرایش می‌شود (عنوان، «خلاصه» و «تصویر شاخص» همان برگه).',
			'fields' => array(
				'services.hero_desc'    => array( 'type' => 'textarea', 'label' => 'بالای صفحه: متن زیر عنوان', 'default' => 'پلاک کدپستی، آرشیو الکترونیک اسناد، آمار و داده، مشاوره خرید اسکنر و خدمات انفورماتیک؛ همه در یک مجموعه.' ),
				'services.hero_img'     => array( 'type' => 'image', 'label' => 'بالای صفحه: تصویر', 'default' => 'plaque-install-gate.webp' ),
				'services.intro'        => array( 'type' => 'html', 'label' => 'متن مقدمه (اختیاری، زیر بخش بالا)', 'default' => '' ),
				'services.cards_kicker' => array( 'type' => 'text', 'label' => 'صفحه خدمات: برچسب فهرست خدمات', 'default' => 'خدمات ما' ),
				'services.cards_title'  => array( 'type' => 'text', 'label' => 'صفحه خدمات: تیتر فهرست خدمات', 'default' => 'یک مجموعه، پنج تخصص' ),
			),
		),
		'about'    => array(
			'title'  => 'درباره ما',
			'desc'   => 'متن معرفی خود صفحه در «برگه‌ها ← درباره ما» ویرایش می‌شود.',
			'fields' => array(
				'about.intro_kicker'  => array( 'type' => 'text', 'label' => 'برچسب بخش معرفی', 'default' => 'ما که هستیم' ),
				'about.intro_title'   => array( 'type' => 'text', 'label' => 'تیتر بخش معرفی', 'default' => 'آمار دقیق، نشانی درست، اسناد ماندگار' ),
				'about.collage_big'   => array( 'type' => 'image', 'label' => 'تصویر بزرگ', 'default' => 'plaque-install-officials.webp' ),
				'about.collage_small' => array( 'type' => 'image', 'label' => 'تصویر کوچک', 'default' => 'scan-medical-records-operator.webp' ),
				'about.badge_value'   => array( 'type' => 'text', 'label' => 'دایره روی تصویر: عدد', 'default' => '۱۳۸۸' ),
				'about.badge_label'   => array( 'type' => 'text', 'label' => 'دایره روی تصویر: متن', 'default' => 'آغاز فعالیت' ),
				'about.ticks'         => array( 'type' => 'lines', 'label' => 'موارد تیک‌دار (هر خط یک مورد)', 'default' => array( 'گواهینامه صلاحیت شرکت‌های آماری از مرکز آمار ایران (پایه ۲)', 'گواهینامه صلاحیت انفورماتیک از سازمان برنامه و بودجه (پایه ۴)', 'کارفرمایانی چون شرکت ملی پست، مرکز آمار ایران، شهرداری‌ها و بیمارستان‌ها' ) ),
				'about.mission_title' => array( 'type' => 'text', 'label' => 'رسالت: تیتر', 'default' => 'نشانی دقیق و اسناد ماندگار، برای شهری منظم‌تر' ),
				'about.mission_text'  => array( 'type' => 'textarea', 'label' => 'رسالت: متن', 'default' => 'کمک به شهرداری‌ها و سازمان‌ها برای داشتن نشانی‌های درست و اسنادی که همیشه در دسترس‌اند؛ با اجرای دقیق، سریع و قابل پیگیری.' ),
				'about.vision_title'  => array( 'type' => 'text', 'label' => 'چشم‌انداز: تیتر', 'default' => 'همراهی مطمئن برای هر پروژه نشانی و آرشیو' ),
				'about.vision_text'   => array( 'type' => 'textarea', 'label' => 'چشم‌انداز: متن', 'default' => 'تبدیل شدن به انتخاب نخست کارفرمایان در پروژه‌های پلاک کدپستی و دیجیتال‌سازی اسناد، با تکیه بر کیفیت و پایبندی به تعهدات.' ),
				'about.values_kicker' => array( 'type' => 'text', 'label' => 'ارزش‌ها: برچسب', 'default' => 'ارزش‌های ما' ),
				'about.values_title'  => array( 'type' => 'text', 'label' => 'ارزش‌ها: تیتر', 'default' => 'آنچه ما را متمایز می‌کند' ),
				'about.values_desc'   => array( 'type' => 'text', 'label' => 'ارزش‌ها: توضیح', 'default' => 'چهار اصل که در همه پروژه‌ها، کوچک یا بزرگ، به آن پایبندیم.' ),
				'about.values'        => array(
					'type'    => 'repeater',
					'label'   => 'ارزش‌ها',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'target', 'title' => 'دقت در جزئیات', 'desc' => 'هر پلاک و هر سند با کنترل کیفیت چندمرحله‌ای بررسی می‌شود تا اطلاعات نادرست به دست کارفرما نرسد.' ),
						array( 'icon' => 'award', 'title' => 'تعهد به زمان‌بندی', 'desc' => 'برنامه اجرای هر پروژه پیش از شروع با کارفرما تنظیم می‌شود و گزارش پیشرفت به‌صورت منظم ارائه می‌شود.' ),
						array( 'icon' => 'shield', 'title' => 'امنیت اطلاعات', 'desc' => 'اسناد و داده‌های سازمان‌ها در فرایندی کنترل‌شده نگهداری می‌شوند و دسترسی به آن‌ها محدود و ثبت‌شده است.' ),
						array( 'icon' => 'users', 'title' => 'نیروی آموزش‌دیده', 'desc' => 'تیم‌های میدانی و اپراتورهای اسکن پیش از شروع هر پروژه آموزش می‌بینند و با دستورالعمل واحد کار می‌کنند.' ),
					),
				),
			),
		),
		'company'  => array(
			'title'  => 'معرفی شرکت',
			'desc'   => 'سه پاراگراف معرفی در «برگه‌ها ← معرفی شرکت» ویرایش می‌شود.',
			'fields' => array(
				'company.kicker'        => array( 'type' => 'text', 'label' => 'برچسب', 'default' => 'داستان ما' ),
				'company.title'         => array( 'type' => 'text', 'label' => 'تیتر', 'default' => 'از نشانی هر ملک تا هر برگ سند' ),
				'company.image'         => array( 'type' => 'image', 'label' => 'تصویر', 'default' => 'plaque-install-officials.webp' ),
				'company.facts'         => array(
					'type'    => 'repeater',
					'label'   => 'مشخصات کوتاه',
					'fields'  => array(
						'label' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'value' => array( 'type' => 'text', 'label' => 'مقدار' ),
					),
					'default' => array(
						array( 'label' => 'آغاز فعالیت', 'value' => '۱۳۸۸' ),
						array( 'label' => 'شماره ثبت', 'value' => '۵۰۴۱۱' ),
						array( 'label' => 'دفتر مرکزی', 'value' => 'اصفهان' ),
						array( 'label' => 'مدیرعامل', 'value' => 'اعظم عباسیان' ),
					),
				),
				'company.quote'         => array( 'type' => 'text', 'label' => 'جمله رسالت (نوار تیره)', 'default' => 'نشانی دقیق و اسناد ماندگار، برای شهری منظم‌تر.' ),
				'company.quote_by'      => array( 'type' => 'text', 'label' => 'زیر جمله رسالت', 'default' => 'رسالت آمار پژوهان پارسیان' ),
				'company.reasons_kicker' => array( 'type' => 'text', 'label' => 'چرا ما: برچسب', 'default' => 'چرا ما' ),
				'company.reasons_title' => array( 'type' => 'text', 'label' => 'چرا ما: تیتر', 'default' => 'شش دلیل برای انتخاب ما' ),
				'company.reasons'       => array(
					'type'    => 'repeater',
					'label'   => 'چرا ما: دلایل',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'layers', 'title' => 'تمرکز بر تخصص', 'desc' => 'به‌جای پراکندگی، تجربه و تجهیزات خود را روی آمار، کدپستی و پلاک، و آرشیو الکترونیک اسناد متمرکز کرده‌ایم.' ),
						array( 'icon' => 'pin', 'title' => 'اجرای میدانی منظم', 'desc' => 'برداشت، نصب و بهنگام‌سازی نشانی‌ها با برنامه محله‌به‌محله و ثبت دقیق موقعیت انجام می‌شود.' ),
						array( 'icon' => 'doc', 'title' => 'اسکن با کیفیت بالا', 'desc' => 'اسناد با تنظیمات مناسب هر نوع کاغذ اسکن می‌شوند تا خوانا و قابل استناد باقی بمانند.' ),
						array( 'icon' => 'chart', 'title' => 'گزارش‌دهی شفاف', 'desc' => 'کارفرما در هر مرحله از پیشرفت کار، حجم انجام‌شده و موارد نیازمند پیگیری مطلع است.' ),
						array( 'icon' => 'shield', 'title' => 'حفاظت از داده', 'desc' => 'فرایندهای کار با اسناد محرمانه، از تحویل تا بازگرداندن نسخه کاغذی، کنترل‌شده است.' ),
						array( 'icon' => 'clock', 'title' => 'پشتیبانی پس از تحویل', 'desc' => 'پس از تحویل پروژه، برای رفع اشکال و پاسخ به پرسش‌های کارفرما در دسترس هستیم.' ),
					),
				),
			),
		),
		'team'     => array(
			'title'  => 'تیم مدیریت',
			'desc'   => 'کارت‌های صفحه «تیم مدیریت». عکس اختیاری است؛ بدون عکس، آواتار نمایش داده می‌شود.',
			'fields' => array(
				'team.members' => array(
					'type'    => 'repeater',
					'label'   => 'اعضای تیم',
					'fields'  => array(
						'name'  => array( 'type' => 'text', 'label' => 'نام و نام خانوادگی' ),
						'role'  => array( 'type' => 'text', 'label' => 'سمت' ),
						'bio'   => array( 'type' => 'textarea', 'label' => 'معرفی کوتاه' ),
						'phone' => array( 'type' => 'text', 'label' => 'تلفن (اختیاری)' ),
						'photo' => array( 'type' => 'image', 'label' => 'عکس (اختیاری)' ),
					),
					'default' => array(
						array( 'name' => 'اعظم عباسیان', 'role' => 'مدیرعامل', 'bio' => 'هدایت طرح‌های آماری، کدپستی، پلاک و آرشیو الکترونیک شرکت.', 'phone' => '۰۹۱۳۲۳۳۳۷۲۰', 'photo' => '' ),
					),
				),
			),
		),
		'licenses' => array(
			'title'  => 'مجوزها',
			'desc'   => 'کارت‌های صفحه «مجوزها و رتبه‌بندی‌ها». با گذاشتن تصویر اسکن مجوز، به‌جای طرح کاغذ نمایش داده می‌شود.',
			'fields' => array(
				'licenses.items' => array(
					'type'    => 'repeater',
					'label'   => 'مجوزها و گواهینامه‌ها',
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'عنوان' ),
						'meta'  => array( 'type' => 'text', 'label' => 'مرجع صادرکننده / پایه' ),
						'image' => array( 'type' => 'image', 'label' => 'تصویر اسکن (اختیاری)' ),
					),
					'default' => array(
						array( 'title' => 'گواهینامه صلاحیت شرکت‌های آماری', 'meta' => 'مرکز آمار ایران · پایه ۲', 'image' => '' ),
						array( 'title' => 'گواهینامه صلاحیت انفورماتیک', 'meta' => 'سازمان برنامه و بودجه · پایه ۴', 'image' => '' ),
						array( 'title' => 'پروانه فعالیت نظام صنفی رایانه‌ای', 'meta' => 'سازمان نظام صنفی رایانه‌ای استان اصفهان', 'image' => '' ),
						array( 'title' => 'گواهینامه صلاحیت ایمنی امور پیمانکاری', 'meta' => 'اداره کل تعاون، کار و رفاه اجتماعی', 'image' => '' ),
						array( 'title' => 'گواهینامه رتبه‌بندی خدمات، پشتیبانی و فنی‌مهندسی', 'meta' => 'اداره کل تعاون، کار و رفاه اجتماعی', 'image' => '' ),
						array( 'title' => 'مجوز دفتر مشاوره و خدمات کارآفرینی', 'meta' => 'اداره کل تعاون، کار و رفاه اجتماعی', 'image' => '' ),
					),
				),
			),
		),
		'org'      => array(
			'title'  => 'چارت سازمانی',
			'desc'   => 'سطرهای چارت صفحه «چارت سازمانی».',
			'fields' => array(
				'org.top_label' => array( 'type' => 'text', 'label' => 'سطر اول: عنوان', 'default' => 'هیئت مدیره' ),
				'org.top_name'  => array( 'type' => 'text', 'label' => 'سطر اول: نام‌ها', 'default' => '[ نام اعضا ]' ),
				'org.ceo_label' => array( 'type' => 'text', 'label' => 'سطر دوم: عنوان', 'default' => 'مدیرعامل' ),
				'org.ceo_name'  => array( 'type' => 'text', 'label' => 'سطر دوم: نام', 'default' => 'اعظم عباسیان' ),
				'org.units'     => array(
					'type'    => 'repeater',
					'label'   => 'واحدها',
					'fields'  => array(
						'title'   => array( 'type' => 'text', 'label' => 'نام واحد' ),
						'manager' => array( 'type' => 'text', 'label' => 'مدیر واحد' ),
						'teams'   => array( 'type' => 'lines', 'label' => 'زیرمجموعه‌ها (هر خط یکی)' ),
					),
					'default' => array(
						array( 'title' => 'واحد پلاک کدپستی', 'manager' => '[ مدیر واحد ]', 'teams' => array( 'تولید پلاک', 'نصب میدانی', 'بهنگام‌سازی' ) ),
						array( 'title' => 'واحد آرشیو الکترونیک', 'manager' => '[ مدیر واحد ]', 'teams' => array( 'اسکن اسناد', 'نمایه‌سازی', 'بازیابی و پشتیبان' ) ),
						array( 'title' => 'واحد آمار و داده', 'manager' => '[ مدیر واحد ]', 'teams' => array( 'آمارگیری میدانی', 'استخراج و داده‌آمایی' ) ),
						array( 'title' => 'واحد اداری و مالی', 'manager' => '[ مدیر واحد ]', 'teams' => array( 'منابع انسانی', 'امور مالی' ) ),
					),
				),
				'org.note'      => array( 'type' => 'text', 'label' => 'یادداشت زیر چارت (خالی = بدون یادداشت)', 'default' => 'این چارت نمونه است و پس از دریافت ساختار رسمی شرکت به‌روزرسانی می‌شود.' ),
			),
		),
		'careers'  => array(
			'title'  => 'همکاری با ما',
			'desc'   => 'آگهی‌ها در منوی «فرصت‌های شغلی» و متن بالای صفحه در «برگه‌ها ← همکاری با ما» است.',
			'fields' => array(
				'careers.perks_kicker' => array( 'type' => 'text', 'label' => 'مزایا: برچسب', 'default' => 'چرا با ما' ),
				'careers.perks_title'  => array( 'type' => 'text', 'label' => 'مزایا: تیتر', 'default' => 'کار در آمار پژوهان پارسیان' ),
				'careers.perks'        => array(
					'type'    => 'repeater',
					'label'   => 'مزایا',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'users', 'title' => 'کار در تیمی منسجم', 'desc' => 'در کنار نیروهای باتجربه، روی پروژه‌های شهری و سازمانی کار کنید.' ),
						array( 'icon' => 'growth', 'title' => 'آموزش و رشد', 'desc' => 'پیش از شروع هر پروژه آموزش‌های لازم را می‌بینید و مسیر پیشرفت شغلی روشن است.' ),
						array( 'icon' => 'clock', 'title' => 'برنامه کاری مشخص', 'desc' => 'ساعات و محل کار برای هر پروژه از قبل مشخص و اعلام می‌شود.' ),
						array( 'icon' => 'spark', 'title' => 'کار اثرگذار', 'desc' => 'نتیجه کار شما در نظم نشانی‌های شهر و ماندگاری اسناد دیده می‌شود.' ),
					),
				),
				'careers.steps_title'  => array( 'type' => 'text', 'label' => 'مسیر استخدام: تیتر', 'default' => 'مسیر استخدام' ),
				'careers.steps'        => array(
					'type'    => 'repeater',
					'label'   => 'مسیر استخدام: مراحل',
					'fields'  => $plain_row(),
					'default' => array(
						array( 'title' => 'ارسال رزومه', 'desc' => 'فرم پایین همین صفحه را تکمیل و رزومه را پیوست کنید.' ),
						array( 'title' => 'بررسی رزومه', 'desc' => 'رزومه شما توسط واحد منابع انسانی بررسی می‌شود.' ),
						array( 'title' => 'مصاحبه', 'desc' => 'در صورت تناسب، برای مصاحبه با شما تماس می‌گیریم.' ),
						array( 'title' => 'شروع همکاری', 'desc' => 'پس از دوره آموزشی، به تیم پروژه می‌پیوندید.' ),
					),
				),
			),
		),
		'contact'  => array(
			'title'  => 'تماس و درخواست',
			'desc'   => 'آدرس، تلفن و ایمیل در «نمایش ← سفارشی‌سازی ← اطلاعات تماس شرکت» است.',
			'fields' => array(
				'contact.hours'  => array( 'type' => 'text', 'label' => 'ساعات کاری (صفحه تماس)', 'default' => '[ روزها و ساعات کاری ]' ),
				'request.steps'  => array(
					'type'    => 'repeater',
					'label'   => 'صفحه درخواست خدمات: مراحل بعد از ارسال',
					'fields'  => $icon_row(),
					'default' => array(
						array( 'icon' => 'mail', 'title' => 'دریافت درخواست', 'desc' => 'درخواست شما ثبت و به کارشناس مربوط ارجاع می‌شود.' ),
						array( 'icon' => 'phone', 'title' => 'تماس کارشناس', 'desc' => 'برای دریافت جزئیات و بررسی نیاز با شما تماس می‌گیریم.' ),
						array( 'icon' => 'doc', 'title' => 'ارائه پیشنهاد', 'desc' => 'برنامه اجرا و برآورد هزینه به‌صورت مکتوب ارسال می‌شود.' ),
					),
				),
			),
		),
		'general'  => array(
			'title'  => 'عمومی',
			'desc'   => 'بخش‌های مشترک همه صفحه‌ها. متن و تصویر بالای هر برگه از «خلاصه» و «تصویر شاخص» همان برگه می‌آید.',
			'fields' => array(
				'general.cta_kicker'         => array( 'type' => 'text', 'label' => 'کادر دعوت پایین صفحه‌ها: برچسب', 'default' => 'شروع همکاری' ),
				'general.cta_title'          => array( 'type' => 'text', 'label' => 'کادر دعوت: تیتر', 'default' => 'پروژه‌ای در نظر دارید؟' ),
				'general.cta_desc'           => array( 'type' => 'text', 'label' => 'کادر دعوت: متن', 'default' => 'درباره پلاک کدپستی، آرشیو الکترونیک اسناد یا طرح‌های آماری با کارشناسان ما صحبت کنید.' ),
				'general.footer_tagline'     => array( 'type' => 'text', 'label' => 'فوتر: زیر نام شرکت', 'default' => 'پلاک کدپستی · آرشیو الکترونیک اسناد · آمار و داده' ),
				'general.footer_blurb'       => array( 'type' => 'textarea', 'label' => 'فوتر: معرفی کوتاه', 'default' => 'تولید و نصب پلاک کدپستی، بهنگام‌سازی نشانی‌ها، طرح‌های آماری و تبدیل اسناد کاغذی به آرشیو الکترونیک؛ با دقت میدانی و امنیت اطلاعات.' ),
				'general.projects_desc'      => array( 'type' => 'textarea', 'label' => 'صفحه پروژه‌ها: متن بالای صفحه', 'default' => 'نمونه‌ای از پروژه‌های پلاک کدپستی، آرشیو الکترونیک و طرح‌های آماری که برای کارفرمایان اجرا شده است.' ),
				'general.projects_image'     => array( 'type' => 'image', 'label' => 'صفحه پروژه‌ها: تصویر بالای صفحه', 'default' => 'plaque-install-gate.webp' ),
				'general.appreciations_desc' => array( 'type' => 'textarea', 'label' => 'صفحه لوح‌های سپاس: متن بالای صفحه', 'default' => 'سندی بر تخصص و تعهد؛ تقدیرنامه‌های کارفرمایان پس از اجرای پروژه‌ها.' ),
				'general.appreciations_image' => array( 'type' => 'image', 'label' => 'صفحه لوح‌های سپاس: تصویر بالای صفحه', 'default' => 'trust-plaques.webp' ),
				'general.appreciations_intro' => array( 'type' => 'textarea', 'label' => 'صفحه لوح‌های سپاس: کادر توضیح', 'default' => 'هر لوح سپاس، بازخورد کارفرمایی است که پروژه‌اش را به ما سپرده است. برای دیدن تصویر کامل هر لوح، روی آن کلیک کنید.' ),
			),
		),
	);
	return $groups;
}

/**
 * All fields keyed by content key.
 *
 * @return array<string, array<string, mixed>>
 */
function atiyeh_content_fields(): array {
	static $all = null;
	if ( null === $all ) {
		$all = array();
		foreach ( atiyeh_content_groups() as $group ) {
			$all += $group['fields'];
		}
	}
	return $all;
}
