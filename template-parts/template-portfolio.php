<?php
/**
 * Template Name: Portfolio Page
 * Description: Portfolio/Realisations page template for TISCO projects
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
	$parallax_styles = 'background-image: url(' . esc_url( $image_url ) . ');';

}

// Convert hex to rgba for overlay
$rgba_color = tisco_hex_to_rgba( $hero_overlay_color, $hero_overlay_opacity / 100 );
?>

<main id="primary" class="site-main portfolio-page parallax" style="<?php echo esc_attr( $parallax_styles ); ?>">

	<!-- Page Hero -->
	<!-- <section class="page-hero" style="<?php echo esc_attr( $hero_styles ); ?>"> -->
	<section class="page-hero">
		<div class="hero-overlay" style="background-color:#fff;"></div>
		<div class="hero-content">
			<h1><?php esc_html_e( 'Nos Réalisations', 'tisco' ); ?></h1>
			<p><?php esc_html_e( 'Découvrez nos projets récents et nos réussites', 'tisco' ); ?></p>
		</div>
	</section>

	<!-- Portfolio Intro -->
	<!-- <section class="portfolio-intro container">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		}
		?>
	</section> -->

	<!-- Portfolio Gallery Grid by Category -->
	<section class="portfolio-grid-section">
		<div class="container">
			<?php
			// Get all achievement categories
			$categories = get_terms(
				array(
					'taxonomy'   => 'achievement_category',
					'hide_empty' => true,
					'orderby'    => 'menu_order',
					'order'      => 'ASC',
				)
			);

			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
				foreach ( $categories as $category ) {
					echo '<div class="portfolio-category-section">';
					$category_title = ( 'Études' === $category->name ) ? 'DCE' : $category->name;
					echo '<h2 class="category-title">' . esc_html( $category_title ) . '</h2>';
					
					// Get projects in this category
					$projects = get_posts(
						array(
							'post_type'      => 'achievement',
							'posts_per_page' => -1,
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
							'tax_query'      => array(
								array(
									'taxonomy' => 'achievement_category',
									'field'    => 'term_id',
									'terms'    => $category->term_id,
								),
							),
						)
					);

					if ( $projects ) {
						echo '<div class="portfolio-grid">';
						foreach ( $projects as $project ) {
							echo '<div class="portfolio-item">';
							
							if ( has_post_thumbnail( $project->ID ) ) {
								echo '<div class="portfolio-image">';
								echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '">';
								echo get_the_post_thumbnail( $project->ID, 'large', array( 'class' => 'project-thumbnail' ) );
								echo '<div class="portfolio-overlay">';
								echo '<h3>' . esc_html( $project->post_title ) . '</h3>';
								echo '</div>';
								echo '</a>';
								echo '</div>';
							} else {
								echo '<div class="portfolio-image">';
								echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '">';
								echo '<div class="portfolio-placeholder">';
								// echo '<span class="placeholder-icon">📷</span>';
								echo '</div>';
								echo '<div class="portfolio-overlay">';
								echo '<h3>' . esc_html( $project->post_title ) . '</h3>';
								echo '</div>';
								echo '</a>';
								echo '</div>';
							}
							
							echo '<div class="portfolio-info">';
							echo '<h3><a href="' . esc_url( get_permalink( $project->ID ) ) . '">' . esc_html( $project->post_title ) . '</a></h3>';
							echo '<p class="project-excerpt">' . esc_html( wp_trim_words( $project->post_content, 20 ) ) . '</p>';
							echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '" class="read-more">' . esc_html__( 'Voir le projet', 'tisco' ) . '</a>';
							echo '</div>';
							
							echo '</div>';
						}
						echo '</div>';
					}
					
					echo '</div>';
				}
			} else {
				// Fallback if no categories exist
				$projects = get_posts(
					array(
						'post_type'      => 'achievement',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					)
				);

				if ( $projects ) {
					echo '<div class="portfolio-grid">';
					foreach ( $projects as $project ) {
						echo '<div class="portfolio-item">';
						
						if ( has_post_thumbnail( $project->ID ) ) {
							echo '<div class="portfolio-image">';
							echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '">';
							echo get_the_post_thumbnail( $project->ID, 'large', array( 'class' => 'project-thumbnail' ) );
							echo '<div class="portfolio-overlay">';
							echo '<h3>' . esc_html( $project->post_title ) . '</h3>';
							echo '</div>';
							echo '</a>';
							echo '</div>';
						} else {
							echo '<div class="portfolio-image">';
							echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '">';
							echo '<div class="portfolio-placeholder">';
							// echo '<span class="placeholder-icon">📷</span>';
							echo '</div>';
							echo '<div class="portfolio-overlay">';
							echo '<h3>' . esc_html( $project->post_title ) . '</h3>';
							echo '</div>';
							echo '</a>';
							echo '</div>';
						}
						
						echo '<div class="portfolio-info">';
						echo '<h3><a href="' . esc_url( get_permalink( $project->ID ) ) . '">' . esc_html( $project->post_title ) . '</a></h3>';
						// echo '<p class="project-excerpt">' . esc_html( wp_trim_words( $project->post_content, 20 ) ) . '</p>';
						// echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '" class="read-more">' . esc_html__( 'Voir le projet', 'tisco' ) . '</a>';
						echo '</div>';
						
						echo '</div>';
					}
					echo '</div>';
				} else {
					echo '<p>' . esc_html__( 'No projects found.', 'tisco' ) . '</p>';
				}
			}
			?>
		</div>
	</section>

	<!-- Statistics Section -->
	<section class="portfolio-stats">
		<div class="container">
			<div class="stats-grid">
				<div class="stat-card">
					<div class="stat-number">50+</div>
					<div class="stat-label"><?php esc_html_e( 'Projets réalisés', 'tisco' ); ?></div>
				</div>
				<div class="stat-card">
					<div class="stat-number">15+</div>
					<div class="stat-label"><?php esc_html_e( 'Ans d\'expérience', 'tisco' ); ?></div>
				</div>
				<div class="stat-card">
					<div class="stat-number">100%</div>
					<div class="stat-label"><?php esc_html_e( 'Clients satisfaits', 'tisco' ); ?></div>
				</div>
				<div class="stat-card">
					<div class="stat-number">24/7</div>
					<div class="stat-label"><?php esc_html_e( 'Support disponible', 'tisco' ); ?></div>
				</div>
			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
?>
