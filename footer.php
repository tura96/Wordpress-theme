<?php
/**
 * The template for displaying the footer
 *
 * @package Tisco
 */

?>
	<!-- Contact Section -->
	<section class="contact-section" id="contact">
		<div class="container">
			<div class="contact-wrapper">
				<!-- Google Map - Left 50% -->
				<div class="contact-map">
					<div class="contact-info">
						<p><?php esc_html_e( '4 Rte de Gisy, 91570 Bièvres', 'tisco' ); ?></p>
						<p><a href="mailto:contact@test.fr"><?php esc_html_e( 'contact@test.fr', 'tisco' ); ?></a></p>
						<p><a href="tel:01234565789"><?php esc_html_e( '01 234565789', 'tisco' ); ?></a></p>
						<p><?php esc_html_e( '© 2025 par A13 Ingénierie', 'tisco' ); ?></p>
					</div>
					<div class="map">
					<?php
					$google_maps_url = get_field( 'tisco_google_maps_url', 'option' );
					$google_maps_embed = get_field( 'tisco_google_maps_embed', 'option' );
					
					if ( $google_maps_embed ) {
						echo wp_kses_post( $google_maps_embed );
					} elseif ( $google_maps_url ) {
						// Extract coordinates or place from URL for iframe
						echo '<iframe src="' . esc_url( $google_maps_url ) . '" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
					} else {
						// Default placeholder map (Paris, France)
						echo '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2629.792111955113!2d2.2170414639642244!3d48.766766167957485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e67970f19f506d%3A0x7e05f1d87fa58f60!2s4%20Rte%20de%20Gisy%2C%2091570%20Bi%C3%A8vres%2C%20Ph%C3%A1p!5e0!3m2!1svi!2s!4v1767452998667!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
					}
					?>
					</div>
				</div>
	
				<!-- Form and Title - Right 50% -->
				<div class="contact-form-wrapper">
					<div class="contact-content">
						<h2><?php esc_html_e( 'Contactez-nous', 'tisco' ); ?></h2>
						<p><?php esc_html_e( "Contactez-nous pour discuter de vos besoins en projets d'ingénierie des structures.", 'tisco' ); ?></p>
						
						<div class="contact-form">
							<?php
							// Display TISCO Contact Form
							$contact_form = get_posts(
								array(
									'post_type'      => 'wpcf7_contact_form',
									'posts_per_page' => 1,
									'orderby'        => 'date',
									'order'          => 'DESC',
								)
							);
	
							if ( ! empty( $contact_form ) ) {
								echo do_shortcode( '[contact-form-7 id="' . esc_attr( $contact_form[0]->ID ) . '"]' );
							} else {
								// Fallback if Contact Form 7 not available
								echo '<p>' . esc_html__( 'Contact form is not available. Please install Contact Form 7 plugin.', 'tisco' ) . '</p>';
							}
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<footer id="colophon" class="site-footer">
		<div class="site-info">
			<?php
			printf(
				/* translators: %s: CMS Name, i.e. WordPress. */
				esc_html__( 'Developed with WordPress by  %s', 'tisco' ),
				'<a href="' . esc_url( __( 'https://github.com/tura96', 'tisco' ) ) . '">Tee Nguyen</a>'
			);
			?>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
	</div><!-- #page -->
	<?php wp_footer(); ?>
</body>
</html>
