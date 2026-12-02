<?php
/**
 * Home: «حسن انجام کار» — appreciation plaques teaser.
 *
 * @package Atiyeh
 */

?>
<section class="trust" id="trust">
	<?php atiyeh_wave( 'M0 0H1440V50C1180 100 900 0 640 50S200 90 0 40Z', 'var(--c-page)', 'trust__wave' ); ?>
	<div class="trust__frame spin" aria-hidden="true"></div>
	<div class="container trust__inner">
		<div class="trust__text rvr">
			<span class="kicker kicker--pale"><?php echo atiyeh_ct( 'home.trust_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<h2 class="trust__title"><?php echo atiyeh_ct( 'home.trust_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="trust__desc"><?php echo atiyeh_ct( 'home.trust_desc' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<a class="btn btn--white" href="<?php echo esc_url( post_type_exists( 'appreciation' ) ? (string) get_post_type_archive_link( 'appreciation' ) : home_url( '/appreciations/' ) ); ?>">مشاهده لوح‌های سپاس <span class="ar" aria-hidden="true">←</span></a>
		</div>
		<div class="trust__media rvl">
			<div class="trust__img lift">
				<img src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'home.trust_image' ) ) ); ?>" alt="لوح‌های سپاس کارفرمایان" class="pimg" width="700" height="525" loading="lazy" decoding="async">
			</div>
			<div class="trust__ball float" aria-hidden="true"></div>
		</div>
	</div>
</section>
