<?php
/**
 * Template Name: Home Page
 * Description: Homepage template for TISCO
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

<main id="primary" class="site-main home-page">

	<!-- Hero Section -->
	<section class="hero-section" style="<?php echo esc_attr( $hero_styles ); ?>">
		<div class="hero-overlay" style="background-color: <?php echo esc_attr( $rgba_color ); ?>;"></div>
		<div class="hero-content">
			<h1 class="hero-title"><?php esc_html_e( 'A13 Ingénieur', 'tisco' ); ?></h1>
			<!-- <p class="hero-subtitle"><?php esc_html_e( 'OFFICE', 'tisco' ); ?></p> -->
			<p class="hero-description"><?php esc_html_e( 'A13 Ingénieur est un bureau d\'études techniques spécialisé en ingénierie des structures. Nous mettons notre savoir-faire au service de projets variés dans les secteurs de l\'habitation, de la santé, des infrastructures et de l\'industrie, aussi bien en constructions neuves qu\'en réhabilitations et restructurations.', 'tisco' ); ?>
			<p class="hero-description"><?php esc_html_e( 'Nous travaillons avec une clientèle diversifiée : particuliers, syndics de copropriété, entreprises, investisseurs privés, ainsi que des projets à l\'international au sein de l\'Union européenne.', 'tisco' ); ?></p>
			<p class="hero-description"><?php esc_html_e( 'Nous intervenons sur différentes phases du projet – telles que l\'ESQ, l\'APS, l\'APD, le PRO, le DCE ou les études d\'exécution – en fonction des besoins de nos clients', 'tisco' ); ?></p></p>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'full', array( 'class' => 'hero-image' ) );
			}
			?>
			<div class="scroll-indicator">
				<svg class="chevron-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<polyline points="6 9 12 15 18 9"></polyline>
				</svg>
			</div>
		</div>
	</section>

	<!-- Main Content -->

	<!-- Services Section -->
	<section class="services-section">
		<div class="container-lg">
			<h2 class="section-title"><?php esc_html_e( 'PRESTATIONS', 'tisco' ); ?></h2>
			<?php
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
					echo '<div class="service-card">';
					if ( has_post_thumbnail( $service->ID ) ) {
						echo get_the_post_thumbnail( $service->ID, 'medium', array( 'class' => 'service-image' ) );
					} else {
						echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' ) . '" alt="' . esc_attr( $service->post_title ) . '" class="service-image placeholder" />';
					}
					echo '<div class="service-content">';
					echo '<h3>' . esc_html( $service->post_title ) . '</h3>';
					// echo '<p>' . esc_html( wp_trim_words( $service->post_content, 90 ) ) . '</p>';
					echo '<div class="service-excerpt">' . esc_html( $service->post_excerpt ) . '</div>';
					echo '<a href="' . esc_url( get_permalink( $service->ID ) ) . '" class="service-link">' . esc_html__( 'EN SAVOIR PLUS', 'tisco' ) . '</a>';
					echo '</div>';
					echo '</div>';
				}
				echo '</div>';
			}
			?>
		</div>
	</section>

	<!-- Clients Section -->
	<section class="clients-section">
		<div class="container">
			<p class="clients-label"><?php esc_html_e( 'Ils nous font confiance', 'tisco' ); ?></p>
			<div class="swiper clients-swiper">
				<div class="swiper-wrapper">
					<!-- <div class="clients-grid"> -->
						<!-- <div class="swiper-slide"> -->
						<?php
							// Get client logos from ACF field
							$client_logos = get_field( 'tisco_client_logos', 'option' );
							
							if ( $client_logos ) {
								foreach ( $client_logos as $logo ) {
									$logo_image = isset( $logo['logo_image'] ) ? $logo['logo_image'] : array();
									$client_name = isset( $logo['client_name'] ) ? $logo['client_name'] : '';
									$client_url = isset( $logo['client_url'] ) ? $logo['client_url'] : '';

									if ( ! empty( $logo_image ) ) {
										$image_id = is_array( $logo_image ) ? $logo_image['ID'] : $logo_image;
										echo '<div class="swiper-slide">';
										
										echo '<div class="client-logo">';
										
										if ( $client_url ) {
											echo '<a href="' . esc_url( $client_url ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr( $client_name ) . '">';
											echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'client-image', 'alt' => esc_attr( $client_name ) ) );
											echo '</a>';
										} else {
											echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'client-image', 'alt' => esc_attr( $client_name ) ) );
										}
										
										echo '</div>';
										echo '</div>';

									}
								}
							} else {
								echo '<p>' . esc_html__( 'No client logos added yet.', 'tisco' ) . '</p>';
							}
							?>
						<!-- </div> -->
					<!-- </div> -->
				</div>
				
				<!-- Navigation buttons -->
				<div class="swiper-button-prev"></div>
				<div class="swiper-button-next"></div>
			</div>
		</div>
	</section>

	<!-- Achievements Section -->
	<section class="achievements-section">
		<div class="container-lg">
			<h2 class="section-title"><?php esc_html_e( 'ACHIEVEMENTS', 'tisco' ); ?></h2>
			<div class="achievements-grid">
				<?php
				$achievements = get_field( 'achievement_posts' );

				if ( $achievements ) {
					foreach ( $achievements as $achievement ) {
						echo '<div class="achievement-card">';
						if ( has_post_thumbnail( $achievement->ID ) ) {
							echo '<div class="achievement-image">';
							echo '<a href="' . esc_url( get_permalink( $achievement->ID ) ) . '">';
							echo get_the_post_thumbnail( $achievement->ID, 'medium', array( 'class' => 'achievement-thumbnail' ) );
							echo '</a>';
							echo '</div>';
						}
						echo '<div class="achievement-content">';
						echo '<h3><a href="' . esc_url( get_permalink( $achievement->ID ) ) . '">' . esc_html( $achievement->post_title ) . '</a></h3>';
						// echo '<p>' . esc_html( wp_trim_words( $achievement->post_content, 15 ) ) . '</p>';
						echo '</div>';
						echo '</div>';
					}
				}
				?>
			</div>
		</div>
	</section>
	

</main><!-- #primary -->

<?php
get_footer();
?>
