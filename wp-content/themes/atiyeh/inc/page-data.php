<?php
/**
 * Data for the inner pages. Lists the operator can edit come from the content store
 * (پیشخوان ← محتوای سایت, defaults in inc/content/fields.php); atiyeh_service_blocks() is the
 * source text the service pages were created from (inc/content/services.php).
 *
 * @package Atiyeh
 */

/** Core values (about page). */
function atiyeh_values(): array {
	return array_map( static fn( array $r ): array => array( $r['icon'], $r['title'], $r['desc'] ), atiyeh_rows( 'about.values' ) );
}

/** Why-us reasons (company page). */
function atiyeh_reasons(): array {
	return array_map( static fn( array $r ): array => array( $r['icon'], $r['title'], $r['desc'] ), atiyeh_rows( 'company.reasons' ) );
}

/**
 * Service detail blocks (services page). Facts come from the company profile.
 * visual: plaque | docs | stats | scanner | ai.
 */
function atiyeh_service_blocks(): array {
	$areas = atiyeh_home_areas();
	return array(
		array(
			'id'       => 'plaque',
			'badge'    => 'خدمت ۱',
			'title'    => 'پلاک کدپستی',
			'lead'     => 'از فهرست‌برداری و بهنگام‌سازی کدپستی تا ساخت و نصب پلاک؛ تمام مراحل با یک تیم و یک استاندارد انجام می‌شود.',
			'text'     => 'از سال ۱۳۹۳ طرح‌های فهرست‌برداری و بهنگام‌سازی کدپستی ده‌رقمی اداره کل پست استان اصفهان را اجرا می‌کنیم و برای شهرداری‌ها پلاک کدپستی، از جمله پلاک‌های بارکددار (هوشمند)، می‌سازیم و نصب می‌کنیم. اطلاعات هر پلاک در نرم‌افزار Postcod ثبت و پس از بازرسی کنترل کیفیت تأیید می‌شود.',
			'img'      => 'smart-qr-plaque-install.webp',
			'visual'   => 'plaque',
			'icons'    => array( 'pin', 'plaque', 'growth', 'check', 'doc', 'spark' ),
			'features' => array(
				array( '', 'برداشت و فهرست‌برداری میدانی', 'برداشت اطلاعات کدپستی ساختمان‌ها و واحدها، محله‌به‌محله.' ),
				$areas[0],
				$areas[2],
				$areas[3],
				array( '', 'ورود اطلاعات در Postcod', 'ثبت اطلاعات پلاک و کدپستی در نرم‌افزار شرکت ملی پست.' ),
				array( '', 'پلاک بارکددار (هوشمند)', 'پلاک‌های کدپستی ده‌رقمی بارکددار، مانند پروژه منطقه ۱۴ اصفهان.' ),
			),
		),
		array(
			'id'       => 'archive',
			'badge'    => 'خدمت ۲',
			'title'    => 'آرشیو الکترونیک اسناد',
			'lead'     => 'اسناد کاغذی سازمان شما، به‌ویژه پرونده‌های پزشکی بیمارستان‌ها، به آرشیوی دیجیتال، منظم و قابل جستجو تبدیل می‌شود.',
			'text'     => 'تخصص ما آرشیو الکترونیک اسناد پزشکی است و برای بیمارستان‌های الزهرا (س)، امام حسین (ع)، امین، شهید بهشتی و عیسی بن مریم (ع) اجرا شده یا در حال اجراست. پرونده‌ها پس از آماده‌سازی اسکن و در نرم‌افزارهای بایگانی بیمارستان، مانند سبارا، HIS و Informatics Archive، ثبت می‌شوند.',
			'img'      => 'scan-medical-records-operator.webp',
			'visual'   => 'photo',
			'icons'    => array( 'doc', 'shield', 'users' ),
			'features' => array(
				$areas[4],
				array( '', 'آرشیو الکترونیک پرونده‌های پزشکی', 'اسکن و ثبت پرونده‌های بیمارستان در نرم‌افزارهای سبارا، HIS و Informatics Archive.' ),
				array( '', 'دیجیتال‌سازی بایگانی پرسنلی', 'اسکن پرونده‌های پرسنلی سازمان‌ها، مانند پروژه معاونت درمان دانشگاه علوم پزشکی.' ),
			),
		),
		array(
			'id'       => 'stats',
			'badge'    => 'خدمت ۳',
			'title'    => 'آمار و داده',
			'lead'     => 'از آمارگیری میدانی تا داده‌ای تمیز و قابل تحلیل؛ با پشتوانه گواهینامه صلاحیت شرکت‌های آماری از مرکز آمار ایران.',
			'text'     => 'از سال ۱۳۸۸ اجرای کامل طرح‌های آماری را بر عهده داشته‌ایم: عملیات میدانی و آمارگیری، بازبینی، استخراج، ورود اطلاعات و داده‌آمایی. اجرای بیش از ۸۰ درصد طرح‌های آماری و سرشماری مرکز آمار ایران در سال‌های ۱۳۸۸ تا ۱۳۹۳ و ژئوکدسازی اطلاعات کدپستی ده‌رقمی استان اصفهان بخشی از این سابقه است.',
			'img'      => 'project-map-update.webp',
			'visual'   => 'stats',
			'icons'    => array( 'users', 'check', 'layers', 'pin', 'target', 'chart' ),
			'features' => array(
				array( '', 'آمارگیری و عملیات میدانی', 'اجرای طرح‌های آماری و سرشماری با نیروهای آموزش‌دیده.' ),
				array( '', 'بازبینی و استخراج', 'کنترل پرسشنامه‌ها و استخراج نتایج طبق دستورالعمل طرح.' ),
				array( '', 'ورود اطلاعات و داده‌آمایی', 'ورود دقیق داده‌ها در نرم‌افزارهای کارفرما و آماده‌سازی برای تحلیل.' ),
				array( '', 'ژئوکدسازی و فایل‌های جغرافیایی', 'اتصال نشانی‌ها به موقعیت مکانی و تهیه پوشه نقشه‌ها.' ),
				array( '', 'پیمایش و سنجش رضایت', 'طرح‌هایی مانند سنجش رضایت ارباب رجوع شهرداری‌ها و آمارگیری مبدأ و مقصد جاده‌ای.' ),
				array( '', 'آمارگیری صنعتی', 'بررسی وضعیت کارگاه‌های صنعتی، مانند طرح شرکت شهرک‌های صنعتی استان اصفهان.' ),
			),
		),
		array(
			'id'       => 'scanner',
			'badge'    => 'خدمت ۴',
			'title'    => 'مشاوره و تأمین اسکنر',
			'lead'     => 'اسکنر مناسب کار شما را بر اساس تجربه پروژه‌های اسکن عمده پیشنهاد، تأمین و راه‌اندازی می‌کنیم.',
			'text'     => 'انتخاب اسکنر به حجم کار، نوع و اندازه اسناد و بودجه سازمان بستگی دارد. پیش از خرید نیاز شما را بررسی می‌کنیم، دستگاه و تجهیزات جانبی را تأمین می‌کنیم و پس از نصب، اپراتورها را آموزش می‌دهیم.',
			'img'      => '',
			'visual'   => 'scanner',
			'icons'    => array( 'target', 'layers', 'spark', 'users' ),
			'features' => array(
				array( '', 'مشاوره انتخاب', 'اسکنر متناسب با حجم کار، نوع اسناد و بودجه.' ),
				array( '', 'تأمین دستگاه', 'خرید اسکنر و تجهیزات جانبی موردنیاز.' ),
				array( '', 'نصب و راه‌اندازی', 'راه‌اندازی دستگاه و نرم‌افزار اسکن در محل.' ),
				array( '', 'آموزش و پشتیبانی', 'آموزش اپراتورها و همراهی پس از خرید.' ),
			),
		),
		array(
			'id'       => 'informatics',
			'badge'    => 'خدمت ۵',
			'title'    => 'خدمات انفورماتیک و هوش مصنوعی',
			'lead'     => 'راهکارهای نرم‌افزاری و هوشمند برای سازمان‌ها؛ با گواهینامه صلاحیت انفورماتیک از سازمان برنامه و بودجه و پروانه نظام صنفی رایانه‌ای.',
			'text'     => 'سامانه‌های اختصاصی تحت وب طراحی می‌کنیم و با بهره‌گیری از هوش مصنوعی، کارهای زمان‌بر مثل دسته‌بندی، استخراج اطلاعات از اسناد و گزارش‌گیری را خودکار می‌کنیم تا داده‌های پراکنده به اطلاعاتی قابل اتکا برای مدیریت تبدیل شوند.',
			'img'      => '',
			'visual'   => 'ai',
			'icons'    => array( 'layers', 'spark', 'doc', 'chart' ),
			'features' => array(
				array( '', 'سامانه‌های تحت وب', 'طراحی و پیاده‌سازی سامانه‌های اختصاصی.' ),
				array( '', 'خودکارسازی با هوش مصنوعی', 'سپردن کارهای تکراری به دستیارهای هوشمند.' ),
				array( '', 'استخراج هوشمند اطلاعات', 'متن قابل جستجو از اسناد اسکن‌شده.' ),
				array( '', 'داشبورد مدیریتی', 'نمایش شاخص‌های کلیدی برای تصمیم‌گیری.' ),
			),
		),
	);
}

/** Licences and certificates (company profile, page 7): [title, issuer / grade]. */
function atiyeh_licenses(): array {
	return array_map( static fn( array $r ): array => array( $r['title'], $r['meta'], $r['image'] ), atiyeh_rows( 'licenses.items' ) );
}

/** FAQ (services page). */
function atiyeh_faq(): array {
	return array(
		array( 'برای شروع همکاری چه اطلاعاتی لازم است؟', 'کافی است فرم درخواست خدمات را تکمیل کنید. کارشناسان ما برای دریافت جزئیات پروژه، مانند محدوده اجرا یا حجم تقریبی اسناد، با شما تماس می‌گیرند.' ),
		array( 'آیا امکان اجرای پروژه در شهرهای مختلف وجود دارد؟', 'بله. تیم‌های میدانی بر اساس برنامه‌ای که با کارفرما تنظیم می‌شود به محل پروژه اعزام می‌شوند.' ),
		array( 'اسناد در طول اسکن کجا نگهداری می‌شوند؟', 'بسته به نیاز سازمان، اسکن در محل کارفرما یا در مرکز اسکن شرکت انجام می‌شود و تحویل و بازگرداندن اسناد صورت‌جلسه می‌شود.' ),
		array( 'خروجی آرشیو الکترونیک به چه شکل تحویل داده می‌شود؟', 'فایل‌های اسکن‌شده در نرم‌افزار بایگانی مورد استفاده سازمان، مانند سبارا یا HIS، ثبت و تحویل داده می‌شوند.' ),
		array( 'آیا طرح‌های آماری و آمارگیری میدانی هم اجرا می‌کنید؟', 'بله. شرکت دارای گواهینامه صلاحیت شرکت‌های آماری از مرکز آمار ایران است و از سال ۱۳۸۸ طرح‌های آماری، از عملیات میدانی تا داده‌آمایی، را اجرا می‌کند.' ),
		array( 'هزینه پروژه چگونه برآورد می‌شود؟', 'هزینه بر اساس تعداد پلاک یا حجم اسناد و شرایط اجرا برآورد می‌شود و پیش از شروع کار به‌صورت مکتوب به کارفرما ارائه می‌شود.' ),
	);
}

/** Careers perks and hiring steps. */
function atiyeh_perks(): array {
	return array_map( static fn( array $r ): array => array( $r['icon'], $r['title'], $r['desc'] ), atiyeh_rows( 'careers.perks' ) );
}

/** Hiring steps. */
function atiyeh_hiring_steps(): array {
	$out = array();
	foreach ( atiyeh_rows( 'careers.steps' ) as $i => $r ) {
		$out[] = array( atiyeh_fa_num( $i + 1 ), $r['title'], $r['desc'] );
	}
	return $out;
}

/** What happens after a service request. */
function atiyeh_request_steps(): array {
	return array_map( static fn( array $r ): array => array( $r['icon'], $r['title'], $r['desc'] ), atiyeh_rows( 'request.steps' ) );
}

/** The four «درباره ما» sub-pages: slug => [title, icon, description]. */
function atiyeh_about_children(): array {
	return array(
		'company'    => array( 'معرفی شرکت', 'spark', 'داستان، رسالت و دلایل انتخاب ما.' ),
		'management' => array( 'تیم مدیریت', 'users', 'مدیرانی که پروژه‌ها را هدایت می‌کنند.' ),
		'licenses'   => array( 'مجوزها و رتبه‌بندی‌ها', 'award', 'گواهینامه‌های مرکز آمار ایران، سازمان برنامه و بودجه و اداره کل تعاون، کار و رفاه اجتماعی.' ),
		'org-chart'  => array( 'چارت سازمانی', 'layers', 'ساختار واحدها و مسیر هماهنگی پروژه‌ها.' ),
	);
}

/** Org chart (sample structure until the company provides its own). */
function atiyeh_org_chart(): array {
	$units = array();
	foreach ( atiyeh_rows( 'org.units' ) as $r ) {
		$units[] = array( $r['title'], atiyeh_lines( $r['teams'] ), $r['manager'] );
	}
	return array(
		'top'   => array( (string) atiyeh_c( 'org.top_label' ), (string) atiyeh_c( 'org.top_name' ) ),
		'ceo'   => array( (string) atiyeh_c( 'org.ceo_label' ), (string) atiyeh_c( 'org.ceo_name' ) ),
		'units' => $units,
	);
}

/** Intro text of a page from its editor content, ignoring the old «[ … تکمیل می‌شود ]» placeholder. */
function atiyeh_page_intro(): string {
	$raw = trim( wp_strip_all_tags( get_the_content() ) );
	if ( '' === $raw || str_contains( $raw, 'توسط شرکت تکمیل می‌شود' ) ) {
		return '';
	}
	return (string) apply_filters( 'the_content', get_the_content() );
}
