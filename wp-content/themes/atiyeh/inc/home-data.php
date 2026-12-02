<?php
/**
 * Homepage content taken verbatim from the approved mockup (docs/mockup/export/Main.dc.html).
 * Bracketed values such as «[ ۰۰ ]» are real data the company has not provided yet — never invent them.
 *
 * Sections whose content becomes editable later (projects, clients) read from WordPress first
 * and fall back to these arrays.
 *
 * @package Atiyeh
 */

/** URL of a page by slug, or a home anchor when the page is missing. */
function atiyeh_page_url( string $slug, string $fallback = '/' ): string {
	$page = get_page_by_path( $slug );
	return $page ? (string) get_permalink( $page ) : home_url( $fallback );
}

/**
 * Hero slides, rotating every 5.5 s. The operator's current «اسلاید مناسبتی» (atiyeh-core) always comes first.
 *
 * @return array<int, array<string, mixed>>
 */
function atiyeh_hero_slides(): array {
	$styles = array(
		'blue'  => array( 'linear-gradient(135deg,#0f3f8a,#1757b8)', '#2a6fd6', '#7ab8ff' ),
		'slate' => array( 'linear-gradient(135deg,#1f262b,#34404a)', '#134aa0', '#7ab8ff' ),
		'mixed' => array( 'linear-gradient(135deg,#134aa0,#2f3b43)', '#2563c4', '#cfe3ff' ),
		'navy'  => array( 'linear-gradient(135deg,#0a1a3d,#13306b)', '#102a5c', '#7ab8ff' ),
	);
	$slides = array();
	foreach ( atiyeh_rows( 'home.slides' ) as $r ) {
		[ $bg, $c1, $c2 ] = $styles[ $r['style'] ] ?? $styles['blue'];
		$ai       = 'ai' === $r['visual'];
		$slides[] = array(
			'kicker'  => $r['kicker'],
			'title'   => $r['title'],
			'desc'    => $r['desc'],
			'cta'     => $r['cta'],
			'href'    => '' !== $r['link'] ? atiyeh_link( (string) $r['link'] ) : '#products',
			'bg'      => $bg,
			'c1'      => $c1,
			'c2'      => $c2,
			'chip'    => $r['kicker'],
			'img_url' => $ai ? '' : atiyeh_img( $r['image'] ),
			'ai'      => $ai,
			'docs'    => false,
		);
	}
	$occasion = function_exists( 'atiyeh_core_occasion_slide' ) ? atiyeh_core_occasion_slide() : null;
	if ( $occasion ) {
		array_unshift( $slides, $occasion );
	}
	return $slides;
}

/**
 * Client logos for the homepage marquee: the first 10 clients (admin order).
 *
 * @return array<int, array{src:string, alt:string}>
 */
function atiyeh_home_clients(): array {
	if ( post_type_exists( 'client' ) ) {
		$out = array();
		foreach ( get_posts( array( 'post_type' => 'client', 'numberposts' => 10, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $c ) {
			// Clients without a logo show their name as a text tile.
			$out[] = array( 'src' => (string) get_the_post_thumbnail_url( $c, 'medium' ), 'alt' => get_the_title( $c ) );
		}
		if ( $out ) {
			return $out;
		}
	}
	return array(
		array( 'src' => atiyeh_asset( 'img/logos/logo-esfahan.webp' ), 'alt' => 'شهرداری اصفهان' ),
		array( 'src' => atiyeh_asset( 'img/logos/logo-afus.webp' ), 'alt' => 'شهرداری افوس' ),
	);
}

/**
 * The activity areas (three were removed after the demo meeting).
 *
 * @return array<int, array{0:string,1:string,2:string}>
 */
function atiyeh_home_areas(): array {
	$out = array();
	foreach ( atiyeh_rows( 'home.areas' ) as $i => $r ) {
		$out[] = array( atiyeh_fa_num( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ), $r['title'], $r['desc'] );
	}
	return $out;
}

/**
 * Stats circles. Values are editable in the Customizer and stay «[ ۰۰ ]» until the company provides them.
 *
 * @return array<int, array{v:string, l:string}>
 */
function atiyeh_home_stats(): array {
	$out = array();
	foreach ( atiyeh_stat_labels() as $key => $label ) {
		$value = trim( (string) get_theme_mod( "atiyeh_stat_{$key}", '' ) );
		$out[] = array(
			'v' => '' === $value ? '[ ۰۰ ]' : $value,
			'l' => $label,
		);
	}
	return $out;
}

/**
 * Service filter chips: slug => label.
 *
 * @return array<string, string>
 */
function atiyeh_service_terms(): array {
	return array(
		'plaque'  => 'پلاک کدپستی',
		'archive' => 'آرشیو الکترونیک',
		'update'  => 'بهنگام‌سازی',
		'stats'   => 'آمار و داده',
	);
}

/**
 * Featured projects. Phase 3 replaces this with the `project` post type.
 *
 * @return array<int, array{title:string, desc:string, service:string, img:string, url:string}>
 */
function atiyeh_home_projects(): array {
	if ( post_type_exists( 'project' ) ) {
		$posts = get_posts( array( 'post_type' => 'project', 'numberposts' => 3, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		if ( $posts ) {
			return array_map( 'atiyeh_project_item', $posts );
		}
	}
	return array(
		array( 'title' => 'نصب پلاک کدپستی [ شهر ]', 'desc' => '[ توضیح کوتاه پروژه و کارفرما ]', 'service' => 'plaque', 'img' => atiyeh_asset( 'img/project-postal-plaque.webp' ), 'url' => '#' ),
		array( 'title' => 'آرشیو دیجیتال اسناد [ سازمان ]', 'desc' => '[ توضیح کوتاه پروژه و کارفرما ]', 'service' => 'archive', 'img' => atiyeh_asset( 'img/careers-team.webp' ), 'url' => '#' ),
		array( 'title' => 'بهنگام‌سازی کدپستی [ شهر ]', 'desc' => '[ توضیح کوتاه پروژه و کارفرما ]', 'service' => 'update', 'img' => atiyeh_asset( 'img/project-map-update.webp' ), 'url' => '#' ),
	);
}

/**
 * Card data for one project post.
 *
 * @return array{title:string, desc:string, service:string, services:string[], img:string, url:string}
 */
function atiyeh_project_item( WP_Post $p ): array {
	$terms    = get_the_terms( $p, 'service' );
	$services = is_array( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	$img      = get_the_post_thumbnail_url( $p, 'atiyeh-card' );
	return array(
		'title'    => get_the_title( $p ),
		'desc'     => has_excerpt( $p ) ? get_the_excerpt( $p ) : '[ توضیح کوتاه پروژه و کارفرما ]',
		'service'  => $services[0] ?? '',
		'services' => $services,
		'img'      => $img ? $img : atiyeh_asset( 'img/project-postal-plaque.webp' ),
		'url'      => (string) get_permalink( $p ),
		'status'   => (string) get_post_meta( $p->ID, '_atiyeh_status', true ),
	);
}

/**
 * Process steps.
 *
 * @return array<int, array{0:string,1:string,2:string}>
 */
function atiyeh_home_steps(): array {
	$out = array();
	foreach ( atiyeh_rows( 'home.steps' ) as $i => $r ) {
		$out[] = array( atiyeh_fa_num( $i + 1 ), $r['title'], $r['desc'] );
	}
	return $out;
}
