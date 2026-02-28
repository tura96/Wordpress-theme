<?php
/**
 * Template Name: Services Page
 * Description: Services/Prestations page template for TISCO
 *
 * @package Tisco
 */

get_header();

// Get hero section settings
$hero_bg_type = get_field( 'tisco_hero_bg_type', 'option' ) ?: 'color';
$hero_bg_color = get_field( 'tisco_hero_bg_color', 'option' ) ?: '#2c2c2c';
$hero_bg_image = get_field( 'tisco_hero_bg_image', 'option' );
$hero_overlay_opacity = get_field( 'tisco_hero_overlay_opacity', 'option' ) ?: 50;
$hero_overlay_color = get_field( 'tisco_hero_overlay_color', 'option' ) ?: '#FFFFFF';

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

<main id="primary" class="site-main services-page parallax" style="<?php echo esc_attr( $parallax_styles ); ?>">

	<!-- Page Hero -->
	<!-- <section class="page-hero" style="<?php echo esc_attr( $hero_styles ); ?>"> -->
	<section class="page-hero" >
		<!-- <div class="hero-overlay" style="background-color: <?php echo esc_attr( $rgba_color ); ?>;"></div> -->
		<div class="hero-overlay" style="background-color: #fff;"></div>
		<div class="container">
			<div class="hero-content">
				<h1><?php esc_html_e( 'Nos Prestations', 'tisco' ); ?></h1>
				<p class="subtitle">
					<?php
					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post();
							the_content();
						}
					} else {
						esc_html_e( "A13 Ingénieur vous accompagne dans la réalisation de vos projets grâce à un éventail complet de prestations en études de structure( Conception et Exécution), Diagnostics de structure, sondages structurels, maîtrise d'œuvre et BIM. Que ce soit pour des travaux de rénovation, des extensions ou des réaménagements, notre équipe spécialisée met son savoir-faire technique et organisationnel au service de solutions sur mesure, alliant innovation, performance et respect des normes.", "tisco" );
					}
					?>
				</p>
			</div>
		</div>
	</section>

	<!-- Intro Content -->
	<!-- <section class="intro-content container">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		}
		?>
	</section> -->

	<!-- Services Grid by Category -->
	<section class="services-grid-section">
		<div class="container-lg">
			<?php
			// Get all service categories
			$categories = get_terms(
				array(
					'taxonomy'   => 'service_category',
					'hide_empty' => true,
					'orderby'    => 'menu_order',
					'order'      => 'ASC',
				)
			);

			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
				foreach ( $categories as $category ) {
					echo '<div class="service-category-section">';
					echo '<h2 class="category-title">' . esc_html( $category->name ) . '</h2>';
					
					// Get services in this category
					$services = get_posts(
						array(
							'post_type'      => 'service',
							'posts_per_page' => -1,
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
							'tax_query'      => array(
								array(
									'taxonomy' => 'service_category',
									'field'    => 'term_id',
									'terms'    => $category->term_id,
								),
							),
						)
					);

					if ( $services ) {
						echo '<div class="services-grid">';
						foreach ( $services as $service ) {
							echo '<div class="service-item">';
							
							if ( has_post_thumbnail( $service->ID ) ) {
								echo '<div class="service-image">';
								echo get_the_post_thumbnail( $service->ID, 'medium', array( 'class' => 'service-thumbnail' ) );
								echo '</div>';
							} else {
								echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' ) . '" alt="' . esc_attr( $service->post_title ) . '" class="service-image placeholder" />';
							}
							
							echo '<div class="service-body">';
							echo '<h3>' . esc_html( $service->post_title ) . '</h3>';
							$excerpt = wp_trim_words( strip_tags( $service->post_content ), 30, '...' );
							echo '<div class="service-excerpt"><p>' . esc_html( $excerpt ) . '</p></div>';
							echo '<a href="' . esc_url( get_permalink( $service->ID ) ) . '" class="btn btn-secondary">' . esc_html__( 'Lire plus', 'tisco' ) . '</a>';
							echo '</div>';
							
							echo '</div>';
						}
						echo '</div>';
					}
					
					echo '</div>';
				}
			} else {
				// Fallback if no categories exist
				$services = get_posts(
					array(
						'post_type'      => 'service',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					)
				);

				if ( $services ) {
					echo '<div class="services-grid">';
					foreach ( $services as $service ) {
						echo '<div class="service-item">';
						
						if ( has_post_thumbnail( $service->ID ) ) {
							echo '<div class="service-image">';
							echo get_the_post_thumbnail( $service->ID, 'medium', array( 'class' => 'service-thumbnail' ) );
							echo '</div>';
						} else {
							echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' ) . '" alt="' . esc_attr( $service->post_title ) . '" class="service-image placeholder" />';
						}
						
						echo '<div class="service-body">';
						echo '<h3>' . esc_html( $service->post_title ) . '</h3>';
						$excerpt = wp_trim_words( strip_tags( $service->post_content ), 30, '...' );
						// echo '<div class="service-excerpt"><p>' . esc_html( $excerpt ) . '</p></div>';
						echo '<div class="service-excerpt">' . $service->post_content . '</div>';
						echo '<a href="' . esc_url( get_permalink( $service->ID ) ) . '" class="btn btn-secondary">' . esc_html__( 'Lire mehr', 'tisco' ) . '</a>';
						echo '</div>';
						
						echo '</div>';
					}
					echo '</div>';
				} else {
					echo '<p>' . esc_html__( 'No services found.', 'tisco' ) . '</p>';
				}
			}
			?>
		</div>
	</section>

	<!-- CTA Section -->
	<section class="cta-section">
		<div class="container">
			<h2><?php esc_html_e( 'Vous avez un projet ?', 'tisco' ); ?></h2>
			<p><?php esc_html_e( 'Contactez-nous pour une consultation gratuite', 'tisco' ); ?></p>
			<a href="<?php echo esc_url( home_url( '#contact' ) ); ?>" class="btn btn-primary btn-large">
				<?php esc_html_e( 'Nous Contacter', 'tisco' ); ?>
			</a>
		</div>
	</section>

</main><!-- #primary -->

<?php
get_footer();
?>
