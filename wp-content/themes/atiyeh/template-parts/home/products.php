<?php
/**
 * Home: dark bento of the two core services (featured services).
 *
 * @package Atiyeh
 */

$atiyeh_services = atiyeh_page_url( 'services', '/#areas' );
$atiyeh_cards    = atiyeh_rows( 'home.products_cards' );
$atiyeh_card     = static function ( int $i, string $class ) use ( $atiyeh_cards ): void {
	if ( empty( $atiyeh_cards[ $i ] ) ) {
		return;
	}
	$c = $atiyeh_cards[ $i ];
	printf(
		'<article class="bento__card %1$s rvs dk">%2$s<div><h3 class="bento__sub">%3$s</h3><a class="bento__link" href="%4$s">مشاهده <span class="screen-reader-text">%3$s</span> <span aria-hidden="true">←</span></a></div></article>',
		esc_attr( $class ),
		0 === $i ? '<span class="bento__icon" aria-hidden="true">◎</span>' : '',
		esc_html( $c['title'] ),
		esc_url( atiyeh_link( (string) $c['link'] ) ?: atiyeh_page_url( 'services', '/' ) )
	);
};
?>
<section class="products" id="products">
	<div class="products__ring spin" aria-hidden="true"></div>
	<div class="container products__inner">
		<div class="sec-head rv">
			<div><span class="kicker kicker--light"><?php echo atiyeh_ct( 'home.products_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><h2 class="section-title"><?php echo atiyeh_ct( 'home.products_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2></div>
			<a class="btn btn--outline-dark" href="<?php echo esc_url( $atiyeh_services ); ?>">همه خدمات <span class="ar" aria-hidden="true">←</span></a>
		</div>
		<div class="bento">
			<article class="bento__card bento__card--main rvs dk">
				<img src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'home.products_main_image' ) ) ); ?>" alt="" class="pimg bento__bg" width="600" height="750" loading="lazy" decoding="async">
				<div class="bento__shade" aria-hidden="true"></div>
				<div class="bento__bubble float" aria-hidden="true"></div>
				<div class="bento__frame spin" aria-hidden="true"></div>
				<span class="bento__badge"><?php echo atiyeh_ct( 'home.products_main_badge' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div class="bento__body">
					<h3 class="bento__title"><?php echo atiyeh_ct( 'home.products_main_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
					<p class="bento__desc"><?php echo atiyeh_ct( 'home.products_main_desc' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<a class="btn btn--white" href="<?php echo esc_url( atiyeh_link( (string) atiyeh_c( 'home.products_main_link' ) ) ); ?>">اطلاعات بیشتر <span class="ar" aria-hidden="true">←</span></a>
				</div>
			</article>
			<?php
			$atiyeh_card( 0, 'bento__card--archive' );
			$atiyeh_card( 1, 'bento__card--s1' );
			$atiyeh_card( 2, 'bento__card--s2' );
			$atiyeh_card( 3, 'bento__card--s3' );
			?>
		</div>
	</div>
	<?php atiyeh_wave( 'M0 100V60C300 110 520 10 800 50S1250 90 1440 30V100Z', 'var(--c-page)', 'products__wave', 100 ); ?>
</section>
