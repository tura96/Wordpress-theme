<?php
/**
 * Template Name: About Page
 * Description: About page template for TISCO company information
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

<main id="primary" class="site-main about-page">

	<!-- Hero Section -->
	<!-- <section class="page-hero" style="<?php echo esc_attr( $hero_styles ); ?>">
		<div class="hero-overlay" style="background-color: <?php echo esc_attr( $rgba_color ); ?>;"></div>
		<div class="hero-wrapper">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'about-hero-image' ) );
			}
			?>
			<h1><?php esc_html_e( 'À Propos', 'tisco' ); ?></h1>
		</div>
	</section> -->

	<!-- About Content -->
	<section class="about-content container">
		<div class="content-wrapper">
			<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</article>
					<?php
				}
			}
			?>
		</div>
	</section>

	<!-- Team Section -->
	<section class="team-section">
		<div class="container">
			<h2><?php esc_html_e( 'Notre Équipe', 'tisco' ); ?></h2>
			<?php
			// Get team members from ACF repeater field
			// $team_members = get_field( 'tisco_team_members', 'option' );
			$team_members = get_field('team_members');

			if ( $team_members ) {
				echo '<div class="team-grid">';
				foreach ( $team_members as $member ) {
					$member_image = isset( $member['member_image'] ) ? $member['member_image'] : array();
					$member_name = isset( $member['member_name'] ) ? $member['member_name'] : '';
					$member_role = isset( $member['member_role'] ) ? $member['member_role'] : '';

					if ( ! empty( $member_image ) ) {
						$image_id = is_array( $member_image ) ? $member_image['ID'] : $member_image;

						echo '<div class="team-member">';
						echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'team-photo', 'alt' => esc_attr( $member_name ) ) );
						echo '<h3>' . esc_html( $member_name ) . '</h3>';
						if ( $member_role ) {
							echo '<p class="team-role">' . esc_html( $member_role ) . '</p>';
						}
						echo '</div>';
					}
				}
				echo '</div>';
			} else {
				echo '<p>' . esc_html__( 'No team members found.', 'tisco' ) . '</p>';
			}
			?>
		</div>
	</section>

	<!-- Clients Section -->
	<section class="clients-section about-clients">
		<div class="container">
			<h2><?php esc_html_e( 'Parmi nos clients', 'tisco' ); ?></h2>
			<div class="clients-grid">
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
							
							echo '<div class="client-logo">';
							
							if ( $client_url ) {
								echo '<a href="' . esc_url( $client_url ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr( $client_name ) . '">';
								echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'client-image', 'alt' => esc_attr( $client_name ) ) );
								echo '</a>';
							} else {
								echo wp_get_attachment_image( $image_id, 'medium', false, array( 'class' => 'client-image', 'alt' => esc_attr( $client_name ) ) );
							}
							
							echo '</div>';
						}
					}
				} else {
					echo '<p>' . esc_html__( 'No clients added yet.', 'tisco' ) . '</p>';
				}
				?>
			</div>
		</div>
	</section>

	<!-- Values Section -->
	<!-- <section class="values-section">
		<div class="container">
			<h2><?php esc_html_e( 'Nos Valeurs', 'tisco' ); ?></h2>
			<div class="values-grid">
				<div class="value-card">
					<h3><?php esc_html_e( 'Excellence', 'tisco' ); ?></h3>
					<p><?php esc_html_e( 'Expertise et qualité dans chaque projet', 'tisco' ); ?></p>
				</div>
				<div class="value-card">
					<h3><?php esc_html_e( 'Intégrité', 'tisco' ); ?></h3>
					<p><?php esc_html_e( 'Transparence et confiance avec nos clients', 'tisco' ); ?></p>
				</div>
				<div class="value-card">
					<h3><?php esc_html_e( 'Innovation', 'tisco' ); ?></h3>
					<p><?php esc_html_e( 'Solutions modernes et durables', 'tisco' ); ?></p>
				</div>
			</div>
		</div>
	</section> -->

</main><!-- #primary -->

<?php
get_footer();
?>
