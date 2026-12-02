<?php
/**
 * Home: careers banner with role chips.
 *
 * @package Atiyeh
 */

// Role chips = titles of the active job openings (فرصت‌های شغلی).
$atiyeh_roles = post_type_exists( 'job' ) ? wp_list_pluck( get_posts( array( 'post_type' => 'job', 'numberposts' => 8, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_key' => '_atiyeh_active', 'meta_value' => '1' ) ), 'post_title' ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
?>
<section class="careers container" id="careers">
	<div class="careers__card rvs">
		<div class="careers__girih" aria-hidden="true"></div>
		<div class="careers__bubble float" aria-hidden="true"></div>
		<div class="careers__frame spin" aria-hidden="true"></div>
		<div class="careers__text">
			<h2 class="careers__title"><?php echo atiyeh_ct( 'home.careers_title' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
			<p class="careers__desc"><?php echo atiyeh_ct( 'home.careers_desc' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<ul class="careers__roles" role="list">
				<?php foreach ( $atiyeh_roles as $role ) : ?>
					<li class="chip"><?php echo esc_html( $role ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<a class="btn btn--accent careers__cta" href="<?php echo esc_url( atiyeh_page_url( 'careers', '/#careers' ) ); ?>">دعوت به همکاری <span class="ar" aria-hidden="true">←</span></a>
	</div>
</section>
