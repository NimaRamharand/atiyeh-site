<?php
/**
 * «مجوزها و رتبه‌بندی‌ها»: certificate cards (CSS illustrations) with placeholder titles until the scans arrive.
 *
 * @package Atiyeh
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'kicker' => 'درباره ما', 'desc' => 'گواهینامه‌های صلاحیت از مرکز آمار ایران، سازمان برنامه و بودجه، سازمان نظام صنفی رایانه‌ای و اداره کل تعاون، کار و رفاه اجتماعی.', 'img' => 'trust-plaques.webp' ) );
	$atiyeh_intro = atiyeh_page_intro();
	?>
	<section class="container section-pad certs">
		<?php if ( $atiyeh_intro ) : ?>
			<div class="team__intro prose rv"><?php echo $atiyeh_intro; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php endif; ?>
		<ul class="certs__grid" role="list">
			<?php foreach ( atiyeh_licenses() as [ $atiyeh_title, $atiyeh_meta, $atiyeh_scan ] ) : ?>
				<li class="cert rvs">
					<?php if ( $atiyeh_scan ) : ?>
						<a class="cert__scan" href="<?php echo esc_url( atiyeh_img( $atiyeh_scan, 'full' ) ); ?>" data-lightbox data-caption="<?php echo esc_attr( $atiyeh_title ); ?>"><img src="<?php echo esc_url( atiyeh_img( $atiyeh_scan, 'medium' ) ); ?>" alt="<?php echo esc_attr( $atiyeh_title ); ?>" loading="lazy"></a>
					<?php else : ?>
					<span class="cert__paper" aria-hidden="true">
						<i class="cert__head"></i><i></i><i class="w80"></i><i></i><i class="w55"></i>
						<span class="cert__seal"><?php echo atiyeh_icon( 'award', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="cert__shine"></span>
					</span>
					<?php endif; ?>
					<b class="cert__title"><?php echo esc_html( $atiyeh_title ); ?></b>
					<span class="mut cert__meta"><?php echo esc_html( $atiyeh_meta ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php get_template_part( 'template-parts/blocks/profile-download' ); ?>
	</section>
	<dialog class="lightbox" data-lightbox-dialog aria-label="نمایش تصویر">
		<button type="button" class="icon-btn lightbox__close" aria-label="بستن" data-lightbox-close><?php echo atiyeh_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<img src="" alt="" data-lightbox-img>
		<p class="lightbox__caption" data-lightbox-caption></p>
	</dialog>
	<?php
	get_template_part( 'template-parts/blocks/about-nav' );
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
