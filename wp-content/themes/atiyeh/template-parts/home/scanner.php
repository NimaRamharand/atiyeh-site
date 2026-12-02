<?php
/**
 * Home: scanner consulting & supply — an animated scanner illustration beside the offer.
 *
 * @package Atiyeh
 */

$atiyeh_points = atiyeh_rows( 'home.scanner_points' );
?>
<section class="scanner container" id="scanner" aria-labelledby="scanner-title">
	<div class="scanner__art rvr" aria-hidden="true"><?php get_template_part( 'template-parts/blocks/scanner-art' ); ?></div>
	<div class="scanner__text rvl">
		<span class="kicker"><?php echo atiyeh_ct( 'home.scanner_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<h2 class="section-title" id="scanner-title"><?php echo atiyeh_ct( 'home.scanner_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<p class="scanner__lead"><?php echo atiyeh_ct( 'home.scanner_lead' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<ul class="scanner__points" role="list">
			<?php foreach ( $atiyeh_points as [ 'icon' => $atiyeh_icon, 'title' => $atiyeh_t, 'desc' => $atiyeh_d ] ) : ?>
				<li class="svc-feature rv">
					<span class="svc-feature__icon" aria-hidden="true"><?php echo atiyeh_icon( $atiyeh_icon, 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><b class="svc-feature__title"><?php echo esc_html( $atiyeh_t ); ?></b><span class="mut svc-feature__desc"><?php echo esc_html( $atiyeh_d ); ?></span></span>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="btn btn--primary" href="<?php echo esc_url( atiyeh_page_url( 'request', '/#request' ) ); ?>"><?php echo atiyeh_ct( 'home.scanner_cta' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span class="ar" aria-hidden="true">←</span></a>
	</div>
</section>
