<?php
/**
 * Single Post Template
 * The general template for all single posts if a more specific one isn't found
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
					$post_type = get_post_type();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>

						<?php if ( $post_type === 'achievement' ) { ?>
							<!-- Achievement Layout: Content Left, Images Right -->
							<div class="achievement-layout">
								<div class="achievement-content">
									<!-- Back Button -->
									<div class="back-navigation">
										<a href="<?php echo home_url( '/portfolio/' ); ?>" class="back-btn">
											<svg class="back-arrow" width="20" height="20" viewBox="0 0 20 20" fill="none">
												<path d="M12.5 15L7.5 10L12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
											<?php esc_html_e( 'Retour à la liste', 'tisco' ); ?>
										</a>
									</div>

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
										$post_type_obj = get_post_type_object( $post_type );
										?>
										<div class="post-meta">
											<span class="post-date"><?php echo get_the_date( 'F j, Y' ); ?></span>
											<span class="post-type"><?php echo esc_html( $post_type_obj->labels->singular_name ); ?></span>
										</div>
									</footer><!-- .entry-footer -->
								</div>

								<div class="achievement-gallery">
									<?php
									// Get gallery images from ACF or post attachments
									$gallery_images = get_field( 'achievement_gallery' );
									if ( ! $gallery_images ) {
										// Fallback to post attachments
										$gallery_images = get_attached_media( 'image', get_the_ID() );
									}

									if ( $gallery_images ) {
										?>
										<div class="image-carousel">
											<div class="carousel-container">
												<?php
												$image_count = 0;
												foreach ( $gallery_images as $image ) {
													$image_url = is_array( $image ) ? $image['sizes']['large'] : wp_get_attachment_image_url( $image->ID, 'large' );
													$image_alt = is_array( $image ) ? $image['alt'] : get_post_meta( $image->ID, '_wp_attachment_image_alt', true );
													?>
													<div class="carousel-slide <?php echo $image_count === 0 ? 'active' : ''; ?>">
														<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
													</div>
													<?php
													$image_count++;
												}
												?>
											</div>
											
											<?php if ( count( $gallery_images ) > 1 ) { ?>
												<div class="carousel-controls">
													<button class="carousel-btn prev-btn" aria-label="Previous image">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none">
															<path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
													</button>
													<button class="carousel-btn next-btn" aria-label="Next image">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none">
															<path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
													</button>
												</div>

												<div class="carousel-indicators">
													<?php
													for ( $i = 0; $i < count( $gallery_images ); $i++ ) {
														?>
														<button class="indicator <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></button>
														<?php
													}
													?>
												</div>
											<?php } ?>
										</div>
										<?php
									} elseif ( has_post_thumbnail() ) {
										?>
										<div class="single-featured-image">
											<?php the_post_thumbnail( 'large' ); ?>
										</div>
										<?php
									}
									?>
								</div>
							</div>

						<?php } else { ?>
							<!-- Default Layout for other post types -->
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
								$post_type_obj = get_post_type_object( $post_type );
								?>
								<div class="post-meta">
									<span class="post-date"><?php echo get_the_date( 'F j, Y' ); ?></span>
									<span class="post-type"><?php echo esc_html( $post_type_obj->labels->singular_name ); ?></span>
								</div>
							</footer><!-- .entry-footer -->
						<?php } ?>

					</article><!-- #post-<?php the_ID(); ?> -->

					<!-- Related Posts -->
					<?php
				// Get the appropriate taxonomy for the post type
				$taxonomy = ( $post_type === 'achievement' ) ? 'achievement_category' : 'service_category';
				$current_terms = get_the_terms( get_the_ID(), $taxonomy );
				$term_ids = array();

				if ( $current_terms && ! is_wp_error( $current_terms ) ) {
					$term_ids = wp_list_pluck( $current_terms, 'term_id' );
				}

				$related_args = array(
					'post_type'      => $post_type,
					'posts_per_page' => 3,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
					'post__not_in'   => array( get_the_ID() ),
				);

				// Add tax_query if terms exist
				if ( ! empty( $term_ids ) ) {
					$related_args['tax_query'] = array(
						array(
							'taxonomy' => $taxonomy,
							'field'    => 'term_id',
							'terms'    => $term_ids,
						),
					);
				}

				$related_posts = get_posts( $related_args );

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