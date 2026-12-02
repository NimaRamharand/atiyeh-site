<?php
/**
 * Home: about — team image with mission overlay + four sweep links to the about sub-pages.
 *
 * @package Atiyeh
 */

$atiyeh_links = array(
	array( 'company', 'معرفی شرکت', 'a' ),
	array( 'licenses', 'مجوزها و رتبه‌بندی‌ها', 'b' ),
);
?>
<section class="about container" id="about">
	<div class="about__media rvr">
		<div class="about__img rvc">
			<img src="<?php echo esc_url( atiyeh_img( atiyeh_c( 'home.about_image' ) ) ); ?>" alt="<?php echo esc_attr( atiyeh_img_alt( atiyeh_c( 'home.about_image' ), 'بازدید میدانی تیم آمار پژوهان پارسیان از پروژه نصب پلاک کدپستی' ) ); ?>" class="pimg" width="1280" height="960" loading="lazy" decoding="async">
		</div>
		<div class="about__ball float" aria-hidden="true"></div>
		<div class="about__frame spin" aria-hidden="true"></div>
		<div class="about__mission">
			<div class="about__mission-k"><?php echo atiyeh_ct( 'home.about_mission_label' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="about__mission-t"><?php echo atiyeh_ct( 'home.about_mission' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
	<div class="about__text rvl">
		<span class="kicker"><?php echo atiyeh_ct( 'home.about_kicker' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		<h2 class="about__title"><?php echo atiyeh_ct( 'home.about_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
		<p class="about__lead"><?php echo atiyeh_ch( 'home.about_lead' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<div class="about__links">
			<?php foreach ( $atiyeh_links as [ $slug, $label, $shape ] ) : ?>
				<a class="sweep about__link about__link--<?php echo esc_attr( $shape ); ?>" href="<?php echo esc_url( atiyeh_page_url( "about/{$slug}", '/#about' ) ); ?>"><?php echo esc_html( $label ); ?> <span aria-hidden="true">←</span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
