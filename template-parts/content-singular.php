<?php
/**
 * Template part for displaying single posts
 * Displays individual achievement, service, and regular posts
 *
 * @package Tisco
 */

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
$post_type = get_post_type();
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
