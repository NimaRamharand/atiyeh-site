<?php
/**
 * «تیم مدیریت»: team cards with illustrated avatars. Names, roles and bios stay placeholders.
 *
 * @package Atiyeh
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'kicker' => 'درباره ما', 'desc' => 'مدیرانی که برنامه‌ریزی، اجرا و کیفیت پروژه‌ها را هدایت می‌کنند.', 'img' => 'plaque-site-inspection.webp' ) );
	$atiyeh_intro = atiyeh_page_intro();
	$atiyeh_team = atiyeh_rows( 'team.members' );
	?>
	<section class="container section-pad team">
		<?php if ( $atiyeh_intro ) : ?>
			<div class="team__intro prose rv"><?php echo $atiyeh_intro; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php endif; ?>
		<ul class="team__grid<?php echo count( $atiyeh_team ) < 2 ? ' team__grid--solo' : ''; ?>" role="list">
			<?php foreach ( $atiyeh_team as $atiyeh_m ) : ?>
				<li class="team-card rvs">
					<span class="team-card__avatar" aria-hidden="true">
						<?php if ( $atiyeh_m['photo'] ) : ?>
							<img src="<?php echo esc_url( atiyeh_img( $atiyeh_m['photo'], 'medium' ) ); ?>" alt="" width="132" height="132" loading="lazy">
						<?php else : ?>
						<svg viewBox="0 0 120 120"><circle cx="60" cy="46" r="22"/><path d="M18 116c4-26 21-40 42-40s38 14 42 40z"/></svg>
						<?php endif; ?>
						<span class="team-card__ring spin"></span>
					</span>
					<b class="team-card__name"><?php echo esc_html( $atiyeh_m['name'] ); ?></b>
					<span class="team-card__role"><?php echo esc_html( $atiyeh_m['role'] ); ?></span>
					<span class="mut team-card__bio"><?php echo esc_html( $atiyeh_m['bio'] ); ?></span>
					<?php if ( $atiyeh_m['phone'] ) : ?>
						<a class="team-card__tel" href="tel:<?php echo esc_attr( atiyeh_tel( $atiyeh_m['phone'] ) ); ?>" dir="ltr"><?php echo esc_html( $atiyeh_m['phone'] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
	<?php
	get_template_part( 'template-parts/blocks/about-nav' );
	get_template_part( 'template-parts/blocks/cta' );
endwhile;
get_footer();
