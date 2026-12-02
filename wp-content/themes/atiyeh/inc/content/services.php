<?php
/**
 * Service pages: one real WordPress page per service under «خدمات» (/services/<slug>/), created once
 * with the approved keywords (docs/seo/keyword-analysis.md). After that they are ordinary pages the
 * operator edits in the block editor: title (H1), summary (hero text), featured image, body
 * (intro, feature list, FAQ as «details» blocks) and the Rank Math box.
 *
 * Creation never overwrites anything: a page is only added when no page carries its key yet.
 *
 * @package Atiyeh
 */

const ATIYEH_SERVICES_VERSION = 1;

/**
 * Service definitions: key => data. `term` links related projects/clients (service taxonomy).
 *
 * @return array<string, array<string, mixed>>
 */
function atiyeh_service_defs(): array {
	$faq_start = array( 'برای شروع همکاری چه اطلاعاتی لازم است؟', 'کافی است فرم درخواست خدمات را تکمیل کنید. کارشناسان ما برای دریافت جزئیات پروژه، مانند محدوده اجرا یا حجم کار، با شما تماس می‌گیرند.' );
	$faq_cost  = array( 'هزینه پروژه چگونه برآورد می‌شود؟', 'هزینه بر اساس حجم کار و شرایط اجرا برآورد می‌شود و پیش از شروع کار به‌صورت مکتوب به کارفرما ارائه می‌شود.' );
	$faq_city  = array( 'آیا امکان اجرای پروژه در شهرهای مختلف وجود دارد؟', 'بله. تیم‌های میدانی بر اساس برنامه‌ای که با کارفرما تنظیم می‌شود به محل پروژه اعزام می‌شوند.' );
	return array(
		'archive'     => array(
			'slug'     => 'medical-records-scanning',
			'title'    => 'اسکن مدارک پزشکی بیمارستان و آرشیو الکترونیک اسناد',
			'card'     => 'اسکن و آرشیو الکترونیک اسناد',
			'term'     => 'archive',
			'image'    => 'scan-medical-records-operator.webp',
			'icon'     => 'doc',
			'excerpt'  => 'اسکن پرونده‌های پزشکی بیمارستان‌ها و اسناد سازمان‌ها و ثبت در نرم‌افزار بایگانی؛ آرشیوی دیجیتال، منظم و قابل جستجو.',
			'focus'    => 'اسکن مدارک پزشکی بیمارستان',
			'seo'      => 'اسکن مدارک پزشکی بیمارستان و آرشیو الکترونیک پرونده‌ها با نرم‌افزارهای سبارا و HIS؛ با سابقه بیمارستان‌های الزهرا، امام حسین و شهید بهشتی اصفهان.',
			'intro'    => array(
				'تخصص ما <strong>اسکن مدارک پزشکی</strong> و <strong>آرشیو الکترونیک پرونده‌های بیمارستانی</strong> است. این خدمت برای بیمارستان‌های الزهرا (س)، امام حسین (ع)، امین، شهید بهشتی و عیسی بن مریم (ع) در اصفهان اجرا شده یا در حال اجراست.',
				'پرونده‌ها پس از آماده‌سازی اسکن و در نرم‌افزارهای بایگانی بیمارستان، مانند سبارا، HIS و Informatics Archive، ثبت می‌شوند تا اسناد کاغذی به آرشیوی دیجیتال، امن و پایدار تبدیل شوند و دسترسی به اطلاعات سریع‌تر شود.',
			),
			'features' => array(
				array( 'اسکن عمده اسناد', 'اسکن سریع و دقیق حجم بالای اسناد و پرونده‌ها.' ),
				array( 'آرشیو الکترونیک پرونده‌های پزشکی', 'اسکن و ثبت پرونده‌های بیمارستان در نرم‌افزارهای سبارا، HIS و Informatics Archive.' ),
				array( 'دیجیتال‌سازی بایگانی پرسنلی', 'اسکن پرونده‌های پرسنلی سازمان‌ها، مانند پروژه معاونت درمان دانشگاه علوم پزشکی اصفهان.' ),
			),
			'faq'      => array(
				array( 'اسناد در طول اسکن کجا نگهداری می‌شوند؟', 'بسته به نیاز سازمان، اسکن در محل کارفرما یا در مرکز اسکن شرکت انجام می‌شود و تحویل و بازگرداندن اسناد صورت‌جلسه می‌شود.' ),
				array( 'خروجی آرشیو الکترونیک به چه شکل تحویل داده می‌شود؟', 'فایل‌های اسکن‌شده در نرم‌افزار بایگانی مورد استفاده سازمان، مانند سبارا یا HIS، ثبت و تحویل داده می‌شوند.' ),
				$faq_start,
				$faq_cost,
			),
		),
		'plaque'      => array(
			'slug'     => 'postal-code-plaque',
			'title'    => 'ساخت و نصب پلاک کدپستی',
			'card'     => 'ساخت و نصب پلاک کدپستی',
			'term'     => 'plaque',
			'image'    => 'smart-qr-plaque-install.webp',
			'icon'     => 'plaque',
			'excerpt'  => 'طراحی، تولید و نصب پلاک کدپستی و پلاک کدپستی هوشمند بارکددار بر سر در ساختمان‌ها، با کنترل کیفیت میدانی.',
			'focus'    => 'ساخت و نصب پلاک کدپستی',
			'seo'      => 'ساخت و نصب پلاک کدپستی و پلاک کدپستی هوشمند بارکددار برای شهرداری‌ها؛ از اصفهان تا نطنز، مبارکه، افوس، اشترجان و بهارستان.',
			'intro'    => array(
				'برای شهرداری‌ها <strong>پلاک کدپستی</strong>، از جمله <strong>پلاک‌های کدپستی هوشمند بارکددار</strong>، طراحی و تولید می‌کنیم و بر سر در ساختمان‌ها نصب می‌کنیم. این کار در مناطق ۲، ۶ و ۱۴ اصفهان و شهرهای نطنز، مبارکه، بهارستان، افوس، اشترجان، دیزیچه و فلاورجان اجرا شده یا در حال اجراست.',
				'اطلاعات هر پلاک در نرم‌افزار Postcod ثبت و پس از بازرسی کنترل کیفیت تأیید می‌شود.',
			),
			'features' => array(
				array( 'تولید پلاک کدپستی', 'طراحی و ساخت پلاک ماندگار با استاندارد کدپستی.' ),
				array( 'پلاک بارکددار (هوشمند)', 'پلاک‌های کدپستی ده‌رقمی با بارکد، مانند پروژه منطقه ۱۴ اصفهان.' ),
				array( 'نصب میدانی پلاک', 'نصب پلاک بر سر در ساختمان‌ها با تیم آموزش‌دیده.' ),
				array( 'کنترل کیفیت نصب', 'بازرسی و تأیید صحت نصب و اطلاعات هر پلاک.' ),
			),
			'faq'      => array( $faq_city, $faq_start, $faq_cost ),
		),
		'update'      => array(
			'slug'     => 'postal-code-update',
			'title'    => 'بهنگام‌سازی کدپستی و برداشت اطلاعات',
			'card'     => 'بهنگام‌سازی کدپستی',
			'term'     => 'update',
			'image'    => 'plaque-install-gate.webp',
			'icon'     => 'pin',
			'excerpt'  => 'برداشت میدانی، فهرست‌برداری و بهنگام‌سازی کدپستی ده‌رقمی، ورود اطلاعات در Postcod و ژئوکدسازی نشانی‌ها.',
			'focus'    => 'بهنگام‌سازی کدپستی',
			'seo'      => 'بهنگام‌سازی کدپستی ده‌رقمی، برداشت اطلاعات و فهرست‌برداری میدانی و ژئوکدسازی برای شرکت ملی پست؛ با سابقه از ۱۳۹۳.',
			'intro'    => array(
				'از سال ۱۳۹۳ طرح‌های <strong>فهرست‌برداری و بهنگام‌سازی کدپستی ده‌رقمی</strong> اداره کل پست استان اصفهان را اجرا می‌کنیم؛ از کلان‌شهرهای اصفهان و شیراز تا شهرستان‌های نطنز، مبارکه، نجف‌آباد، لنجان، کاشان، فلاورجان و بهارستان.',
				'اطلاعات برداشت‌شده در نرم‌افزار Postcod شرکت ملی پست ثبت می‌شود و <strong>ژئوکدسازی</strong> اطلاعات کدپستی استان اصفهان نیز بخشی از این سابقه است.',
			),
			'features' => array(
				array( 'برداشت و فهرست‌برداری میدانی', 'برداشت اطلاعات کدپستی ساختمان‌ها و واحدها، محله‌به‌محله.' ),
				array( 'بهنگام‌سازی کدپستی', 'به‌روزرسانی نشانی و کدپستی واحدها و ساختمان‌ها.' ),
				array( 'ورود اطلاعات در Postcod', 'ثبت اطلاعات پلاک و کدپستی در نرم‌افزار شرکت ملی پست.' ),
				array( 'ژئوکدسازی', 'اتصال نشانی‌ها به موقعیت مکانی دقیق.' ),
			),
			'faq'      => array( $faq_city, $faq_start ),
		),
		'stats'       => array(
			'slug'     => 'statistical-surveys',
			'title'    => 'اجرای طرح‌های آماری و آمارگیری میدانی',
			'card'     => 'طرح‌های آماری و آمارگیری',
			'term'     => 'stats',
			'image'    => 'project-map-update.webp',
			'icon'     => 'chart',
			'excerpt'  => 'آمارگیری میدانی، بازبینی، استخراج و داده‌آمایی؛ با گواهینامه صلاحیت شرکت‌های آماری از مرکز آمار ایران.',
			'focus'    => 'اجرای طرح‌های آماری',
			'seo'      => 'اجرای طرح‌های آماری و آمارگیری میدانی، بازبینی، استخراج و داده‌آمایی با گواهینامه صلاحیت مرکز آمار ایران؛ بیش از ۴۰ طرح آماری از ۱۳۸۸.',
			'intro'    => array(
				'از سال ۱۳۸۸ <strong>اجرای کامل طرح‌های آماری</strong> را بر عهده داشته‌ایم: عملیات میدانی و <strong>آمارگیری</strong>، بازبینی، استخراج، ورود اطلاعات و <strong>داده‌آمایی</strong>. شرکت دارای گواهینامه صلاحیت شرکت‌های آماری (پایه ۲) از مرکز آمار ایران است.',
				'اجرای بیش از ۸۰ درصد طرح‌های آماری و سرشماری مرکز آمار ایران در سال‌های ۱۳۸۸ تا ۱۳۹۳، طرح‌های سازمان مدیریت و برنامه‌ریزی استان اصفهان و آمارگیری وضعیت کارگاه‌های صنعتی استان بخشی از این سابقه است.',
			),
			'features' => array(
				array( 'آمارگیری و عملیات میدانی', 'اجرای طرح‌های آماری و سرشماری با نیروهای آموزش‌دیده.' ),
				array( 'بازبینی و استخراج', 'کنترل پرسشنامه‌ها و استخراج نتایج طبق دستورالعمل طرح.' ),
				array( 'ورود اطلاعات و داده‌آمایی', 'ورود دقیق داده‌ها در نرم‌افزارهای کارفرما و آماده‌سازی برای تحلیل.' ),
				array( 'ژئوکدسازی و فایل‌های جغرافیایی', 'اتصال نشانی‌ها به موقعیت مکانی و تهیه پوشه نقشه‌ها.' ),
				array( 'پیمایش و سنجش رضایت', 'طرح‌هایی مانند سنجش رضایت ارباب رجوع شهرداری‌ها و آمارگیری مبدأ و مقصد جاده‌ای.' ),
				array( 'آمارگیری صنعتی', 'بررسی وضعیت کارگاه‌های صنعتی، مانند طرح شرکت شهرک‌های صنعتی استان اصفهان.' ),
			),
			'faq'      => array(
				array( 'شرکت چه مجوزی برای طرح‌های آماری دارد؟', 'آمار پژوهان پارسیان دارای گواهینامه صلاحیت شرکت‌های آماری (پایه ۲) از مرکز آمار ایران است.' ),
				$faq_start,
			),
		),
		'scanner'     => array(
			'slug'     => 'scanner-consulting',
			'title'    => 'مشاوره و خرید اسکنر اسناد',
			'card'     => 'مشاوره و تأمین اسکنر',
			'term'     => '',
			'image'    => '',
			'icon'     => 'target',
			'excerpt'  => 'اسکنر مناسب کار شما را بر اساس تجربه پروژه‌های اسکن عمده پیشنهاد، تأمین و راه‌اندازی می‌کنیم.',
			'focus'    => 'مشاوره خرید اسکنر اسناد',
			'seo'      => 'مشاوره خرید اسکنر اسناد و اسکنر بایگانی حجیم؛ انتخاب، تأمین، نصب و آموزش بر اساس تجربه پروژه‌های اسکن عمده بیمارستان‌ها.',
			'intro'    => array(
				'انتخاب <strong>اسکنر اسناد</strong> به حجم کار، نوع و اندازه اسناد و بودجه سازمان بستگی دارد. تجربه اجرای پروژه‌های اسکن عمده در بیمارستان‌ها کمک می‌کند بهترین دستگاه را متناسب با نیاز شما پیشنهاد دهیم.',
				'پیش از خرید نیاز شما را بررسی می‌کنیم، دستگاه و تجهیزات جانبی را تأمین می‌کنیم و پس از نصب، اپراتورها را آموزش می‌دهیم.',
			),
			'features' => array(
				array( 'مشاوره انتخاب', 'اسکنر متناسب با حجم کار، نوع اسناد و بودجه.' ),
				array( 'تأمین دستگاه', 'خرید اسکنر و تجهیزات جانبی موردنیاز.' ),
				array( 'نصب و راه‌اندازی', 'راه‌اندازی دستگاه و نرم‌افزار اسکن در محل.' ),
				array( 'آموزش و پشتیبانی', 'آموزش اپراتورها و همراهی پس از خرید.' ),
			),
			'faq'      => array( $faq_start ),
		),
		'informatics' => array(
			'slug'     => 'informatics-ai',
			'title'    => 'خدمات انفورماتیک و هوش مصنوعی برای سازمان‌ها',
			'card'     => 'خدمات انفورماتیک و هوش مصنوعی',
			'term'     => '',
			'image'    => '',
			'icon'     => 'spark',
			'excerpt'  => 'سامانه‌های اختصاصی، خودکارسازی فرایندها و تحلیل داده با بهره‌گیری از هوش مصنوعی.',
			'focus'    => 'خدمات انفورماتیک و هوش مصنوعی',
			'seo'      => 'خدمات انفورماتیک و هوش مصنوعی برای سازمان‌ها: سامانه‌های تحت وب، خودکارسازی فرایندها، استخراج هوشمند اطلاعات از اسناد و داشبورد مدیریتی.',
			'intro'    => array(
				'با گواهینامه صلاحیت انفورماتیک از سازمان برنامه و بودجه و پروانه نظام صنفی رایانه‌ای، <strong>سامانه‌های اختصاصی تحت وب</strong> طراحی می‌کنیم.',
				'با بهره‌گیری از <strong>هوش مصنوعی</strong>، کارهای زمان‌بر مثل دسته‌بندی، استخراج اطلاعات از اسناد و گزارش‌گیری را خودکار می‌کنیم تا داده‌های پراکنده به اطلاعاتی قابل اتکا برای مدیریت تبدیل شوند.',
			),
			'features' => array(
				array( 'سامانه‌های تحت وب', 'طراحی و پیاده‌سازی سامانه‌های اختصاصی متناسب با فرایندهای سازمان.' ),
				array( 'خودکارسازی با هوش مصنوعی', 'سپردن کارهای تکراری مثل دسته‌بندی، پاسخ‌گویی و گزارش‌گیری به دستیارهای هوشمند.' ),
				array( 'استخراج هوشمند اطلاعات از اسناد', 'تبدیل اسناد اسکن‌شده به متن قابل جستجو و بیرون کشیدن اطلاعات کلیدی.' ),
				array( 'داشبورد مدیریتی', 'نمایش شاخص‌های کلیدی برای تصمیم‌گیری سریع‌تر و دقیق‌تر.' ),
			),
			'faq'      => array( $faq_start ),
		),
	);
}

/** Block markup for a service page body (editable later in the block editor). */
function atiyeh_service_blocks_markup( array $s ): string {
	$p  = static fn( string $t ): string => "<!-- wp:paragraph -->\n<p>{$t}</p>\n<!-- /wp:paragraph -->";
	$h2 = static fn( string $t ): string => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">{$t}</h2>\n<!-- /wp:heading -->";
	$out = array();
	foreach ( $s['intro'] as $t ) {
		$out[] = $p( $t );
	}
	$out[] = $h2( 'خدمات ما در این حوزه' );
	$items = '';
	foreach ( $s['features'] as [ $t, $d ] ) {
		$items .= "<!-- wp:list-item -->\n<li><strong>{$t}</strong>؛ {$d}</li>\n<!-- /wp:list-item -->\n";
	}
	$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$items}</ul>\n<!-- /wp:list -->";
	$out[] = $h2( 'پرسش‌های متداول' );
	foreach ( $s['faq'] as [ $q, $a ] ) {
		$out[] = "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>{$q}</summary><!-- wp:paragraph -->\n<p>{$a}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->";
	}
	return implode( "\n\n", $out );
}

/** Imports a theme image into the media library once (shared across pages) and returns its ID. */
function atiyeh_service_import_image( string $file, string $alt ): int {
	if ( '' === $file ) {
		return 0;
	}
	$existing = get_posts( array( 'post_type' => 'attachment', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_atiyeh_theme_image', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = ATIYEH_DIR . '/assets/img/' . $file;
	if ( ! is_readable( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_atiyeh_theme_image', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * Creates the missing service pages under «خدمات». Returns how many were created.
 *
 * @param bool $demo Demo seeding: remove earlier service pages first and tag new ones for reset-demo.
 */
function atiyeh_service_install( bool $demo = false ): int {
	$parent = get_page_by_path( 'services' );
	if ( ! $parent ) {
		return 0;
	}
	if ( $demo ) {
		foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_atiyeh_service_key' ) ) as $old ) { // phpcs:ignore WordPress.DB.SlowDBQuery
			wp_delete_post( $old, true );
		}
	}
	$made  = 0;
	$order = 0;
	foreach ( atiyeh_service_defs() as $key => $s ) {
		$order++;
		$exists = get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_atiyeh_service_key', 'meta_value' => $key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $exists || get_page_by_path( 'services/' . $s['slug'] ) ) {
			continue;
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_parent'  => $parent->ID,
					'post_name'    => $s['slug'],
					'post_title'   => $s['title'],
					'post_excerpt' => $s['excerpt'],
					'post_content' => atiyeh_service_blocks_markup( $s ),
					'menu_order'   => $order,
				)
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_atiyeh_service_key', $key );
		update_post_meta( $id, '_atiyeh_service_term', $s['term'] );
		update_post_meta( $id, 'rank_math_description', $s['seo'] );
		update_post_meta( $id, 'rank_math_focus_keyword', $s['focus'] );
		if ( $demo ) {
			update_post_meta( $id, '_atiyeh_demo', 1 );
		}
		$img = atiyeh_service_import_image( $s['image'], $s['title'] );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
			if ( $demo ) {
				update_post_meta( $img, '_atiyeh_demo', 1 );
			}
		}
		$made++;
	}
	return $made;
}

// Live sites: create the pages once, on the first request after this version is uploaded.
// The lock is a plain INSERT on the unique option_name: only one concurrent request can win it
// (add_option() is not usable here — it upserts, so every racing request would "get" the lock).
add_action(
	'init',
	static function (): void {
		if ( (int) get_option( 'atiyeh_services_version', 0 ) >= ATIYEH_SERVICES_VERSION || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return;
		}
		global $wpdb;
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name = 'atiyeh_services_lock' AND option_value < %d", time() - 300 ) ); // Stale lock.
		$got = $wpdb->query( $wpdb->prepare( "INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES ('atiyeh_services_lock', %s, 'off')", (string) time() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( 1 !== (int) $got ) {
			return; // Another request is creating them right now.
		}
		wp_cache_delete( 'atiyeh_services_version', 'options' );
		if ( (int) get_option( 'atiyeh_services_version', 0 ) < ATIYEH_SERVICES_VERSION ) {
			atiyeh_service_install( false );
			update_option( 'atiyeh_services_version', ATIYEH_SERVICES_VERSION );
		}
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name = 'atiyeh_services_lock'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	},
	30
);

/**
 * The service pages for listings (hub cards, about page, menus, schema), in menu order.
 *
 * @return array<int, array{key:string, title:string, card:string, excerpt:string, url:string, img:string, icon:string, term:string}>
 */
function atiyeh_service_pages(): array {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	$defs = atiyeh_service_defs();
	$out  = array();
	$parent = get_page_by_path( 'services' );
	$pages  = $parent ? get_pages( array( 'parent' => $parent->ID, 'sort_column' => 'menu_order', 'post_status' => 'publish' ) ) : array();
	foreach ( $pages as $p ) {
		$key   = (string) get_post_meta( $p->ID, '_atiyeh_service_key', true );
		$def   = $defs[ $key ] ?? array();
		$out[] = array(
			'key'     => $key,
			'title'   => get_the_title( $p ),
			'card'    => $def['card'] ?? get_the_title( $p ),
			'excerpt' => has_excerpt( $p ) ? get_the_excerpt( $p ) : ( $def['excerpt'] ?? '' ),
			'url'     => (string) get_permalink( $p ),
			'img'     => (string) get_the_post_thumbnail_url( $p, 'large' ),
			'icon'    => $def['icon'] ?? 'check',
			'term'    => (string) get_post_meta( $p->ID, '_atiyeh_service_term', true ),
		);
	}
	return $out;
}

/** Is this page a service page (child of «خدمات»)? */
function atiyeh_is_service_page( ?int $id = null ): bool {
	$id     = $id ?? get_queried_object_id();
	$parent = $id ? (int) wp_get_post_parent_id( $id ) : 0;
	return $parent && 'services' === get_post_field( 'post_name', $parent );
}

// Service pages use their own template.
add_filter(
	'template_include',
	static function ( string $template ): string {
		if ( is_page() && atiyeh_is_service_page() ) {
			$t = locate_template( 'page-service.php' );
			return $t ? $t : $template;
		}
		return $template;
	}
);
