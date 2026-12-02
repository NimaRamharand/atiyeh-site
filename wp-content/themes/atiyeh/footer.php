<?php
/**
 * Site footer: wave, intro, quick links, contact, newsletter.
 *
 * @package Atiyeh
 */
?>
</main>

<footer class="site-footer" id="contact">
	<?php atiyeh_wave( 'M0 80V40C240 0 520 70 800 30S1240 10 1440 40V80Z', 'var(--c-footer)', 'wave--footer', 80 ); ?>
	<div class="site-footer__inner">
		<div class="site-footer__about rv">
			<b class="site-footer__name"><span class="site-footer__mark" aria-hidden="true"><?php echo atiyeh_logo_svg( true, 46 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php bloginfo( 'name' ); ?></b>
			<p><?php echo atiyeh_ct( 'general.footer_tagline' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<p class="site-footer__blurb"><?php echo atiyeh_ct( 'general.footer_blurb' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>

		<nav class="site-footer__col rv" aria-label="دسترسی سریع">
			<b class="site-footer__title">دسترسی سریع</b>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'site-footer__links',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<?php $atiyeh_footer_services = atiyeh_service_pages(); ?>
		<?php if ( $atiyeh_footer_services ) : ?>
			<nav class="site-footer__col site-footer__col--services rv" aria-label="خدمات">
				<b class="site-footer__title">خدمات</b>
				<ul class="site-footer__links">
					<?php foreach ( $atiyeh_footer_services as $atiyeh_fs ) : ?>
						<li><a class="nav-a" href="<?php echo esc_url( $atiyeh_fs['url'] ); ?>"><?php echo esc_html( $atiyeh_fs['card'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="site-footer__col rv">
			<b class="site-footer__title">تماس</b>
			<address class="site-footer__contact">
				<span><?php echo esc_html( atiyeh_contact( 'address' ) ); ?></span>
				<span>کد پستی: <?php echo esc_html( atiyeh_contact( 'postal' ) ); ?></span>
				<a class="nav-a" href="tel:<?php echo esc_attr( atiyeh_tel( atiyeh_contact( 'phone' ) ) ); ?>">تلفن: <span dir="ltr"><?php echo esc_html( atiyeh_contact( 'phone' ) ); ?></span></a>
				<a class="nav-a" href="tel:<?php echo esc_attr( atiyeh_tel( atiyeh_contact( 'mobile' ) ) ); ?>">همراه: <span dir="ltr"><?php echo esc_html( atiyeh_contact( 'mobile' ) ); ?></span></a>
				<a class="nav-a" href="mailto:<?php echo esc_attr( atiyeh_contact( 'email' ) ); ?>" dir="ltr"><?php echo esc_html( atiyeh_contact( 'email' ) ); ?></a>
			</address>
			<?php if ( atiyeh_profile_url() ) : ?>
				<a class="site-footer__pdf" href="<?php echo esc_url( atiyeh_profile_url() ); ?>" download><?php echo atiyeh_icon( 'doc', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> دانلود رزومه شرکت (PDF)</a>
			<?php endif; ?>
		</div>

		<div class="site-footer__newsletter rv" id="newsletter">
			<b class="site-footer__title">دریافت خبرنامه</b>
			<?php
			$atiyeh_nl  = isset( $_GET['newsletter'] ) ? sanitize_key( $_GET['newsletter'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			$atiyeh_nlm = array(
				'ok'      => array( 'ok', 'عضویت شما در خبرنامه ثبت شد.' ),
				'invalid' => array( 'err', 'لطفاً یک ایمیل معتبر وارد کنید.' ),
				'expired' => array( 'err', 'زمان فرم به پایان رسیده است؛ دوباره تلاش کنید.' ),
			);
			if ( isset( $atiyeh_nlm[ $atiyeh_nl ] ) ) {
				printf( '<p class="form-msg form-msg--%1$s form-msg--dark" role="%2$s" tabindex="-1" data-focus>%3$s</p>', esc_attr( $atiyeh_nlm[ $atiyeh_nl ][0] ), 'ok' === $atiyeh_nlm[ $atiyeh_nl ][0] ? 'status' : 'alert', esc_html( $atiyeh_nlm[ $atiyeh_nl ][1] ) );
			}
			?>
			<form class="newsletter" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="atiyeh_newsletter">
				<?php wp_nonce_field( 'atiyeh_newsletter', '_atiyeh_nonce' ); ?>
				<label class="screen-reader-text" for="newsletter-email">ایمیل</label>
				<input id="newsletter-email" type="email" name="email" placeholder="ایمیل شما" required autocomplete="email">
				<button class="btn btn--primary" type="submit">عضویت</button>
			</form>
		</div>
	</div>
	<div class="site-footer__copy">© <?php echo esc_html( atiyeh_jyear() ); ?> کلیه حقوق برای <?php bloginfo( 'name' ); ?> محفوظ است.</div>
</footer>

<button class="to-top" type="button" aria-label="بازگشت به بالای صفحه" data-to-top>
	<svg class="to-top__ring" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><circle cx="24" cy="24" r="21"/><circle cx="24" cy="24" r="21" data-to-top-ring/></svg>
	<?php echo atiyeh_icon( 'up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
