<?php
/**
 * Template Name: Projects Page
 * Description: Projects realisations page template with category sidebar and offset grid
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

// Get selected category filter from URL
$selected_category = isset( $_GET['category'] ) ? sanitize_text_field( $_GET['category'] ) : '';
?>

<main id="primary" class="site-main projects-page">

	<!-- Page Hero -->
	<section class="page-hero" style="<?php echo esc_attr( $hero_styles ); ?>">
		<div class="hero-overlay" style="background-color: <?php echo esc_attr( $rgba_color ); ?>;"></div>
		<div class="hero-content">
			<h1><?php esc_html_e( 'Nos Projets', 'tisco' ); ?></h1>
		</div>
	</section>

	<!-- Projects Section with Sidebar -->
	<section class="projects-section">
		<div class="container">
			<div class="projects-wrapper">

				<!-- Sidebar with Category Filters -->
				<aside class="projects-sidebar">
					<div class="sidebar-filters">
						<!-- <div class="filter-group active">
							<h3 class="filter-title" role="button" tabindex="0">
								<span><?php esc_html_e( 'Agences Terrell', 'tisco' ); ?></span>
								<span class="toggle-icon">&#9662;</span>
							</h3>
							<ul class="filter-list">
								<li><a href="<?php echo esc_url( remove_query_arg( 'category' ) ); ?>" class="<?php echo empty( $selected_category ) ? 'active' : ''; ?>"><?php esc_html_e( 'Tous les projets', 'tisco' ); ?></a></li>
							</ul>
						</div> -->

						<div class="filter-group active">
						<h3 class="filter-title" role="button" tabindex="0">
								<span><?php esc_html_e( 'Expertises', 'tisco' ); ?></span>
								<span class="toggle-icon">&#9662;</span>
							</h3>
							<ul class="filter-list">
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
										$is_active = $selected_category === $category->slug ? 'active' : '';
										echo '<li><a href="' . esc_url( add_query_arg( 'category', $category->slug ) ) . '" class="' . esc_attr( $is_active ) . '">' . esc_html( $category->name ) . '</a></li>';
									}
								}
								?>
							</ul>
						</div>

						<!-- <div class="filter-group">
						<h3 class="filter-title" role="button" tabindex="0">
								<span><?php esc_html_e( 'Type de bâtiment', 'tisco' ); ?></span>
								<span class="toggle-icon">&#9662;</span>
							</h3>
							<ul class="filter-list">
								<li><a href="#"><?php esc_html_e( 'Tous types', 'tisco' ); ?></a></li>
							</ul>
						</div> -->
					</div>
				</aside>

				<!-- Projects Grid -->
				<div class="projects-grid-wrapper">
					<?php
					// Build query args
					$args = array(
						'post_type'      => 'achievement',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					);

					// Add tax query if category is selected
					if ( ! empty( $selected_category ) ) {
						$args['tax_query'] = array(
							array(
								'taxonomy' => 'achievement_category',
								'field'    => 'slug',
								'terms'    => $selected_category,
							),
						);
					}

					$projects = get_posts( $args );

					if ( $projects ) {
						echo '<div class="projects-grid offset-grid">';
						$counter = 0;
						foreach ( $projects as $project ) {
							$offset_class = ( $counter % 2 === 1 ) ? 'offset' : '';
							echo '<div class="project-card ' . esc_attr( $offset_class ) . '">';

							if ( has_post_thumbnail( $project->ID ) ) {
								echo '<div class="project-image">';
								echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '">';
								echo get_the_post_thumbnail( $project->ID, 'large', array( 'class' => 'project-thumbnail' ) );
								echo '<div class="project-overlay">';
								// echo '<div class="project-hover-content">';
								// echo '<span class="project-link-arrow">→</span>';
								// echo '</div>';
								echo '</div>';
								echo '</a>';
								echo '</div>';
							}

							echo '<div class="project-content">';
							echo '<h3><a href="' . esc_url( get_permalink( $project->ID ) ) . '">' . esc_html( $project->post_title ) . '</a></h3>';
							
							// Get project location/description
							$project_location = get_post_meta( $project->ID, '_project_location', true );
							if ( $project_location ) {
								echo '<p class="project-location">' . esc_html( $project_location ) . '</p>';
							}
							
							// echo '<a href="' . esc_url( get_permalink( $project->ID ) ) . '" class="project-link">' . esc_html__( 'Voir le projet', 'tisco' ) . '</a>';
							echo '</div>';

							echo '</div>';
							$counter++;
						}
						echo '</div>';
					} else {
						echo '<p>' . esc_html__( 'No projects found.', 'tisco' ) . '</p>';
					}
					?>
				</div>

			</div>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
?>
