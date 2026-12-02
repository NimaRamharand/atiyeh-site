<?php
/**
 * «درباره ما»: intro (editable page content) with an image collage, mission & vision, values,
 * the two services, links to the four sub-pages, and a closing call to action.
 *
 * @package Atiyeh
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'kicker' => 'درباره ما',
			'desc'   => 'از ۱۳۸۸ در طرح‌های آماری، اسکن و آرشیو الکترونیک اسناد، بهنگام‌سازی کدپستی و پلاک کدپستی هوشمند؛ با تمرکز بر دقت میدانی و نظم اطلاعات.',
			'img'    => 'plaque-site-inspection.webp',
		)
	);
	$atiyeh_intro = atiyeh_page_intro();
	?>
	<section class="container split-intro">
		<div class="collage rvr" aria-hidden="true">
			<div class="collage__big rvc"><img class="pimg" src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'about.collage_big' ) ) ); ?>" alt="" width="1280" height="960" loading="lazy" decoding="async"></div>
			<div class="collage__small rvc"><img class="pimg" src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'about.collage_small' ) ) ); ?>" alt="" width="960" height="1280" loading="lazy" decoding="async"></div>
			<div class="collage__badge float"><b><?php echo atiyeh_ct( 'about.badge_value' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></b><span><?php echo atiyeh_ct( 'about.badge_label' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></div>
			<div class="collage__ring spin"></div>
		</div>
		<div class="split-intro__text rvl">
			<span class="kicker"><?php echo atiyeh_ct( 'about.intro_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<h2 class="section-title"><?php echo atiyeh_ct( 'about.intro_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="prose split-intro__prose"><?php echo $atiyeh_intro ? $atiyeh_intro : '<p>[ متن معرفی شرکت ]</p>'; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<ul class="ticks" role="list">
				<?php foreach ( atiyeh_lines( atiyeh_c( 'about.ticks' ) ) as $atiyeh_tick ) : ?>
					<li><?php echo atiyeh_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $atiyeh_tick ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="container mv">
		<article class="mv__card mv__card--mission rvs">
			<span class="mv__icon float" aria-hidden="true"><?php echo atiyeh_icon( 'target', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<span class="kicker kicker--pale">رسالت ما</span>
			<h2 class="mv__title"><?php echo atiyeh_ct( 'about.mission_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p><?php echo atiyeh_ct( 'about.mission_text' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</article>
		<article class="mv__card mv__card--vision rvs">
			<span class="mv__icon float2" aria-hidden="true"><?php echo atiyeh_icon( 'growth', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<span class="kicker">چشم‌انداز</span>
			<h2 class="mv__title"><?php echo atiyeh_ct( 'about.vision_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p><?php echo atiyeh_ct( 'about.vision_text' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</article>
	</section>

	<?php
	get_template_part(
		'template-parts/blocks/icon-cards',
		null,
		array(
			'items'  => atiyeh_values(),
			'kicker' => (string) atiyeh_c( 'about.values_kicker' ),
			'title'  => (string) atiyeh_c( 'about.values_title' ),
			'desc'   => (string) atiyeh_c( 'about.values_desc' ),
		)
	);
	?>

	<section class="container duo">
		<?php foreach ( array_slice( atiyeh_service_pages(), 0, 3 ) as $atiyeh_i => $atiyeh_s ) : ?>
			<a class="duo__card lift zoom <?php echo $atiyeh_i % 2 ? 'rvl' : 'rvr'; ?>" href="<?php echo esc_url( $atiyeh_s['url'] ); ?>">
				<?php if ( $atiyeh_s['img'] ) : ?>
					<img class="zi pimg duo__img" src="<?php echo esc_url( $atiyeh_s['img'] ); ?>" alt="" width="600" height="450" loading="lazy" decoding="async">
				<?php endif; ?>
				<span class="duo__shade" aria-hidden="true"></span>
				<span class="duo__body">
					<span class="duo__badge"><?php echo esc_html( 'خدمت ' . atiyeh_fa_num( $atiyeh_i + 1 ) ); ?></span>
					<b class="duo__title"><?php echo esc_html( $atiyeh_s['card'] ); ?></b>
					<span class="duo__desc"><?php echo esc_html( $atiyeh_s['excerpt'] ); ?></span>
					<span class="duo__more">جزئیات خدمت <span aria-hidden="true">←</span></span>
				</span>
			</a>
		<?php endforeach; ?>
	</section>

	<?php
	get_template_part( 'template-parts/blocks/about-nav' );
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
