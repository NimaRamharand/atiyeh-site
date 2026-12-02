<?php
/**
 * «معرفی شرکت»: editable intro beside an image, a mission quote, why-us cards.
 *
 * @package Atiyeh
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'kicker' => 'درباره ما', 'desc' => 'از ۱۳۸۸ در طرح‌های آماری، اسکن و آرشیو الکترونیک اسناد، بهنگام‌سازی کدپستی و پلاک‌های کدپستی هوشمند؛ با پشتوانه گواهینامه‌های معتبر.', 'img' => 'hero-1-green-city.webp' ) );
	$atiyeh_intro = atiyeh_page_intro();
	?>
	<section class="container split-intro split-intro--card">
		<div class="split-intro__text rvl">
			<span class="kicker"><?php echo atiyeh_ct( 'company.kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<h2 class="section-title"><?php echo atiyeh_ct( 'company.title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<div class="prose split-intro__prose"><?php echo $atiyeh_intro ? $atiyeh_intro : '<p>[ متن معرفی شرکت ]</p>'; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<dl class="facts">
				<?php foreach ( atiyeh_rows( 'company.facts' ) as $atiyeh_f ) : ?>
					<div class="facts__item"><dt><?php echo esc_html( $atiyeh_f['label'] ); ?></dt><dd><?php echo esc_html( $atiyeh_f['value'] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<?php get_template_part( 'template-parts/blocks/profile-download' ); ?>
		</div>
		<div class="arch-img rvr">
			<div class="arch-img__frame rvc"><img class="pimg" src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'company.image' ) ) ); ?>" alt="نصب پلاک کدپستی توسط تیم آمار پژوهان پارسیان" width="1280" height="960" loading="lazy" decoding="async"></div>
			<div class="arch-img__ball float" aria-hidden="true"></div>
			<div class="arch-img__frame2 spin" aria-hidden="true"></div>
		</div>
	</section>

	<section class="container quote-band rvs">
		<div class="quote-band__mark" aria-hidden="true">«</div>
		<p class="quote-band__text split-me"><?php echo atiyeh_ct( 'company.quote' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<span class="quote-band__by"><?php echo atiyeh_ct( 'company.quote_by' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	</section>

	<?php
	get_template_part(
		'template-parts/blocks/icon-cards',
		null,
		array(
			'items'  => atiyeh_reasons(),
			'kicker' => (string) atiyeh_c( 'company.reasons_kicker' ),
			'title'  => (string) atiyeh_c( 'company.reasons_title' ),
			'cols'   => 3,
		)
	);
	get_template_part( 'template-parts/blocks/about-nav' );
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
