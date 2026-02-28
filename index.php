<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 *
 * @package Tisco
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	if ( have_posts() ) {

		// Load the appropriate template part
		if ( is_singular() ) {
			get_template_part( 'template-parts/content', 'singular' );
		} else {
			get_template_part( 'template-parts/content', get_post_type() );
		}

	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
	?>

</main><!-- #primary -->

<?php
get_sidebar();
get_footer();
?>
