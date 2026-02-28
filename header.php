<?php
/**
 * The header for Tisco theme
 *
 * @package Tisco
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'tisco' ); ?></a>

		<header id="masthead" class="site-header">
			<div class="header-container">
				<div class="site-branding">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} elseif ( file_exists( get_template_directory() . '/assets/images/logo.jpg' ) ) {
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.jpg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="custom-logo">
						</a>
						<?php
					} else {
						?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
						<?php
						$description = get_bloginfo( 'description', 'display' );
						if ( $description ) {
							?>
							<p class="site-description"><?php echo esc_html( $description ); ?></p>
							<?php
						}
					}
					?>
				</div><!-- .site-branding -->

				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'tisco' ); ?></button>
				<nav id="site-navigation" class="main-navigation" role="navigation">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_id'         => 'primary-menu',
							'fallback_cb'     => 'wp_page_menu',
						)
					);
					?>
				</nav><!-- #site-navigation -->
			</div><!-- .header-container -->
		</header><!-- #masthead -->
