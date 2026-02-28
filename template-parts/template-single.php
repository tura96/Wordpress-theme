<?php
/**
 * Single Post/Custom Post Type Template
 * Displays individual achievement and service posts
 *
 * @package Tisco
 */

get_header();

// Get hero section settings
$hero_bg_type = get_field( 'tisco_hero_bg_type', 'option' ) ?: 'color';
$hero_bg_color = get_field( 'tisco_hero_bg_color', 'option' ) ?: '#2c2c2c';
$hero_bg_image = get_field( 'tisco_hero_bg_image', 'option' );
$hero_overlay_opacity = get_field( 'tisco_hero_overlay_opacity', 'option' ) ?: 50;
$hero_overlay_color = get_field( 'tisco_hero_overlay_color', 'option' ) ?: '#000000';

// Build hero section inline styles
$hero_styles = '';
if ( 'color' === $hero_bg_type ) {
	$hero_styles = 'background: ' . esc_attr( $hero_bg_color ) . ';';
} elseif ( 'image' === $hero_bg_type && ! empty( $hero_bg_image ) ) {
	$image_url = is_array( $hero_bg_image ) ? $hero_bg_image['url'] : $hero_bg_image;
	$hero_styles = 'background: url(' . esc_url( $image_url ) . ') center/cover no-repeat;';
}

// Convert hex to rgba for overlay
$rgba_color = tisco_hex_to_rgba( $hero_overlay_color, $hero_overlay_opacity / 100 );
?>

<main id="primary" class="site-main single-post-page">

	<!-- Page Hero -->
	<section class="page-hero" style="<?php echo esc_attr( $hero_styles ); ?>">
		<div class="hero-overlay" style="background-color: <?php echo esc_attr( $rgba_color ); ?>;"></div>
		<div class="hero-content">
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
	</section>

	<!-- Single Post Content -->
	<section class="single-content">
		<div class="container">
			<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>

						<?php if ( has_post_thumbnail() ) { ?>
							<div class="single-featured-image">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php } ?>

						<div class="entry-content">
							<?php
							the_content(
								sprintf(
									wp_kses(
										/* translators: %s: Name of current post. Only visible to screen readers */
										__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'tisco' ),
										array(
											'span' => array(
												'class' => array(),
											),
										)
									),
									wp_kses_post( get_the_title() )
								)
							);

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'tisco' ),
									'after'  => '</div>',
								)
							);
							?>
						</div><!-- .entry-content -->

						<footer class="entry-footer">
							<?php
							$post_type = get_post_type();
							$post_type_obj = get_post_type_object( $post_type );
							?>
							<div class="post-meta">
								<span class="post-date"><?php echo get_the_date( 'F j, Y' ); ?></span>
								<span class="post-type"><?php echo esc_html( $post_type_obj->labels->singular_name ); ?></span>
							</div>
						</footer><!-- .entry-footer -->

					</article><!-- #post-<?php the_ID(); ?> -->

					<!-- Related Posts -->
					<?php
					$related_posts = get_posts( array(
						'post_type'      => $post_type,
						'posts_per_page' => 3,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
						'post__not_in'   => array( get_the_ID() ),
					) );

					if ( $related_posts ) {
						?>
						<section class="related-posts">
							<h2><?php esc_html_e( 'Articles connexes', 'tisco' ); ?></h2>
							<div class="related-grid">
								<?php
								foreach ( $related_posts as $post ) {
									setup_postdata( $post );
									?>
									<div class="related-item">
										<?php if ( has_post_thumbnail() ) { ?>
											<div class="related-image">
												<a href="<?php the_permalink(); ?>">
													<?php the_post_thumbnail( 'medium' ); ?>
												</a>
											</div>
										<?php } ?>
										<div class="related-content">
											<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
											<p><?php echo esc_html( wp_trim_words( get_the_content(), 15 ) ); ?></p>
											<a href="<?php the_permalink(); ?>" class="read-more-link"><?php esc_html_e( 'Lire plus', 'tisco' ); ?></a>
										</div>
									</div>
									<?php
								}
								wp_reset_postdata();
								?>
							</div>
						</section>
						<?php
					}
					?>

					<?php
				}
			} else {
				?>
				<p><?php esc_html_e( 'Post not found.', 'tisco' ); ?></p>
				<?php
			}
			?>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
