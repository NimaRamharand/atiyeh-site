<?php
/**
 * «خدمات» (hub): hero, the page's own intro (editable in the editor), a card per service page
 * (title, summary and featured image of each child page), the shared process, and the CTA.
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
			'kicker' => 'خدمات',
			'desc'   => atiyeh_c( 'services.hero_desc' ),
			'img'    => atiyeh_c( 'services.hero_img' ),
		)
	);
	$atiyeh_intro = atiyeh_page_intro();
	if ( '' === $atiyeh_intro && '' !== trim( (string) atiyeh_c( 'services.intro' ) ) ) {
		$atiyeh_intro = wpautop( wp_kses( (string) atiyeh_c( 'services.intro' ), atiyeh_html_allowed() ) );
	}
	if ( $atiyeh_intro ) {
		echo '<div class="container"><div class="team__intro team__intro--top prose rv">' . $atiyeh_intro . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	?>
	<section class="container svc-hub" aria-labelledby="svc-hub-title">
		<div class="sec-head rv">
			<div><span class="kicker"><?php echo atiyeh_ct( 'services.cards_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><h2 class="section-title" id="svc-hub-title"><?php echo atiyeh_ct( 'services.cards_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2></div>
		</div>
		<ul class="svc-hub__grid" role="list">
			<?php foreach ( atiyeh_service_pages() as $atiyeh_i => $atiyeh_s ) : ?>
				<li class="rv">
					<a class="svc-card lift<?php echo $atiyeh_s['img'] ? '' : ' svc-card--art'; ?>" href="<?php echo esc_url( $atiyeh_s['url'] ); ?>">
						<span class="svc-card__media zoom">
							<?php if ( $atiyeh_s['img'] ) : ?>
								<img class="zi pimg" src="<?php echo esc_url( $atiyeh_s['img'] ); ?>" alt="" width="600" height="450" loading="lazy" decoding="async">
							<?php else : ?>
								<span class="svc-card__icon" aria-hidden="true"><?php echo atiyeh_icon( $atiyeh_s['icon'], 54 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php endif; ?>
							<span class="svc-card__n" aria-hidden="true"><?php echo esc_html( atiyeh_fa_num( str_pad( (string) ( $atiyeh_i + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
						</span>
						<span class="svc-card__body">
							<b class="svc-card__title"><?php echo esc_html( $atiyeh_s['title'] ); ?></b>
							<span class="mut svc-card__desc"><?php echo esc_html( $atiyeh_s['excerpt'] ); ?></span>
							<span class="svc-card__more">جزئیات خدمت <span aria-hidden="true">←</span></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<div class="services-process"><?php get_template_part( 'template-parts/home/process' ); ?></div>
	<?php
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
