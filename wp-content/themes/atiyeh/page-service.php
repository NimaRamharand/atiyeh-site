<?php
/**
 * One service (child page of «خدمات»): hero from the page title / summary / featured image, the page
 * body from the block editor (intro, feature list, FAQ), then the shared process steps and the
 * projects and clients tagged with this service (page meta `_atiyeh_service_term`).
 *
 * @package Atiyeh
 */

get_header();
while ( have_posts() ) :
	the_post();
	$atiyeh_term = (string) get_post_meta( get_the_ID(), '_atiyeh_service_term', true );
	$atiyeh_key  = (string) get_post_meta( get_the_ID(), '_atiyeh_service_key', true );
	get_template_part( 'template-parts/page-hero', null, array( 'kicker' => 'خدمات' ) );
	?>
	<article class="container service-body">
		<?php if ( in_array( $atiyeh_key, array( 'scanner', 'informatics' ), true ) ) : ?>
			<div class="service-body__art <?php echo 'scanner' === $atiyeh_key ? 'scanner__art' : 'informatics-mini'; ?> rvr" aria-hidden="true">
				<?php get_template_part( 'template-parts/blocks/' . ( 'scanner' === $atiyeh_key ? 'scanner-art' : 'ai-art' ) ); ?>
			</div>
		<?php endif; ?>
		<div class="service-body__content prose rv">
			<?php the_content(); ?>
			<p class="service-body__cta"><a class="btn btn--primary" href="<?php echo esc_url( atiyeh_page_url( 'request', '/#request' ) ); ?>">ثبت درخواست این خدمت <span class="ar" aria-hidden="true">←</span></a></p>
		</div>
	</article>

	<div class="services-process"><?php get_template_part( 'template-parts/home/process' ); ?></div>

	<?php
	if ( $atiyeh_term && post_type_exists( 'project' ) ) :
		$atiyeh_projects = get_posts(
			array(
				'post_type'   => 'project',
				'numberposts' => 3,
				'orderby'     => 'menu_order',
				'order'       => 'ASC',
				'tax_query'   => array( array( 'taxonomy' => 'service', 'field' => 'slug', 'terms' => $atiyeh_term ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $atiyeh_projects ) :
			?>
			<section class="container projects related" aria-labelledby="svc-projects-title">
				<div class="sec-head rv">
					<div><span class="kicker">نمونه کارها</span><h2 class="section-title" id="svc-projects-title">پروژه‌های این خدمت</h2></div>
					<a class="btn btn--outline" href="<?php echo esc_url( (string) get_term_link( $atiyeh_term, 'service' ) ); ?>">همه پروژه‌ها <span class="ar" aria-hidden="true">←</span></a>
				</div>
				<ul class="projects__grid" role="list">
					<?php foreach ( $atiyeh_projects as $atiyeh_p ) : ?>
						<?php get_template_part( 'template-parts/card-project', null, atiyeh_project_item( $atiyeh_p ) ); ?>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php
		endif;
		$atiyeh_clients = get_posts(
			array(
				'post_type'   => 'client',
				'numberposts' => 8,
				'orderby'     => 'menu_order',
				'order'       => 'ASC',
				'tax_query'   => array( array( 'taxonomy' => 'service', 'field' => 'slug', 'terms' => 'plaque' === $atiyeh_term ? array( 'plaque', 'update' ) : array( $atiyeh_term ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $atiyeh_clients ) :
			?>
			<section class="container service-clients" aria-labelledby="svc-clients-title">
				<h2 class="about-nav__title rv" id="svc-clients-title">کارفرمایان این خدمت</h2>
				<ul class="service-clients__grid" role="list">
					<?php foreach ( $atiyeh_clients as $atiyeh_c ) : ?>
						<li class="service-clients__item rv" title="<?php echo esc_attr( get_the_title( $atiyeh_c ) ); ?>">
							<?php if ( has_post_thumbnail( $atiyeh_c ) ) : ?>
								<?php echo get_the_post_thumbnail( $atiyeh_c, 'medium', array( 'alt' => 'لوگوی ' . get_the_title( $atiyeh_c ) ) ); ?>
							<?php else : ?>
								<span><?php echo esc_html( get_the_title( $atiyeh_c ) ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php
		endif;
	endif;

	// Other services.
	$atiyeh_others = array_filter( atiyeh_service_pages(), static fn( array $s ): bool => $s['url'] !== get_permalink() );
	if ( $atiyeh_others ) :
		?>
		<section class="container about-nav" aria-labelledby="svc-others-title">
			<h2 class="about-nav__title rv" id="svc-others-title">خدمات دیگر</h2>
			<ul class="about-nav__grid" role="list">
				<?php foreach ( array_slice( array_values( $atiyeh_others ), 0, 4 ) as $atiyeh_s ) : ?>
					<li class="rv">
						<a class="sweep quick-card" href="<?php echo esc_url( $atiyeh_s['url'] ); ?>">
							<span class="bd quick-card__icon" aria-hidden="true"><?php echo atiyeh_icon( $atiyeh_s['icon'], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<b class="quick-card__title"><?php echo esc_html( $atiyeh_s['card'] ); ?></b>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php
	endif;
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
