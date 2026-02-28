<?php
/**
 * Tisco Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Tisco
 */

if ( ! defined( '_S_VERSION' ) ) {
	define( '_S_VERSION', '2.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function tisco_setup() {
	load_theme_textdomain( 'tisco', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 250, 'width' => 250, 'flex-height' => true, 'flex-width' => true ) );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary', 'tisco' ),
			'footer'  => esc_html__( 'Footer', 'tisco' ),
		)
	);
}
add_action( 'after_setup_theme', 'tisco_setup' );

/**
 * Enqueue scripts and styles.
 */
function tisco_scripts() {
	// Enqueue Swiper CSS and JS from CDN
	wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0' );
	wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true );

	// Enqueue main compiled CSS
	wp_enqueue_style( 'tisco-main', get_stylesheet_directory_uri() . '/css/main.css', array(), rand() );

	// Enqueue carousel script
	wp_enqueue_script( 'tisco-carousel', get_stylesheet_directory_uri() . '/js/carousel.js', array( 'swiper-js' ), rand(), true );

	// Enqueue projects filter script
	if ( is_page_template( 'template-parts/template-projects.php' ) ) {
		wp_enqueue_script( 'tisco-projects-filter', get_stylesheet_directory_uri() . '/js/projects-filter.js', array(), rand(), true );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tisco_scripts' );

/**
 * Custom excerpt length.
 */
function tisco_custom_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'tisco_custom_excerpt_length', 999 );

/**
 * Custom excerpt more text.
 */
function tisco_custom_excerpt_more( $more ) {
	return ' ...';
}
add_filter( 'excerpt_more', 'tisco_custom_excerpt_more' );

/**
 * Register widget area.
 */
function tisco_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Primary Sidebar', 'tisco' ),
			'id'            => 'primary-sidebar',
			'description'   => esc_html__( 'Primary sidebar widget area', 'tisco' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'tisco_widgets_init' );

/**
 * Register Custom Post Type: Achievements
 */
function tisco_register_achievements_cpt() {
	$labels = array(
		'name'               => esc_html_x( 'Achievements', 'Post Type General Name', 'tisco' ),
		'singular_name'      => esc_html_x( 'Achievement', 'Post Type Singular Name', 'tisco' ),
		'menu_name'          => esc_html__( 'Achievements', 'tisco' ),
		'parent_item_colon'  => esc_html__( 'Parent Achievement', 'tisco' ),
		'all_items'          => esc_html__( 'All Achievements', 'tisco' ),
		'view_item'          => esc_html__( 'View Achievement', 'tisco' ),
		'add_new_item'       => esc_html__( 'Add New Achievement', 'tisco' ),
		'add_new'            => esc_html__( 'Add New', 'tisco' ),
		'edit_item'          => esc_html__( 'Edit Achievement', 'tisco' ),
		'update_item'        => esc_html__( 'Update Achievement', 'tisco' ),
		'search_items'       => esc_html__( 'Search Achievement', 'tisco' ),
		'not_found'          => esc_html__( 'Not found', 'tisco' ),
		'not_found_in_trash' => esc_html__( 'Not found in Trash', 'tisco' ),
	);

	$args = array(
		'label'              => esc_html__( 'Achievements', 'tisco' ),
		'description'        => esc_html__( 'Project achievements and portfolio items', 'tisco' ),
		'labels'             => $labels,
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'achievement' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-star-filled',
		'show_in_rest'       => true,
		'taxonomies'         => array( 'achievement_category' ),
	);

	register_post_type( 'achievement', $args );
}
add_action( 'init', 'tisco_register_achievements_cpt', 0 );

/**
 * Register Custom Taxonomy: Achievement Category
 */
function tisco_register_achievement_category_taxonomy() {
	$labels = array(
		'name'              => esc_html_x( 'Achievement Categories', 'taxonomy general name', 'tisco' ),
		'singular_name'     => esc_html_x( 'Achievement Category', 'taxonomy singular name', 'tisco' ),
		'search_items'      => esc_html__( 'Search Achievement Categories', 'tisco' ),
		'all_items'         => esc_html__( 'All Achievement Categories', 'tisco' ),
		'parent_item'       => esc_html__( 'Parent Achievement Category', 'tisco' ),
		'parent_item_colon' => esc_html__( 'Parent Achievement Category:', 'tisco' ),
		'edit_item'         => esc_html__( 'Edit Achievement Category', 'tisco' ),
		'update_item'       => esc_html__( 'Update Achievement Category', 'tisco' ),
		'add_new_item'      => esc_html__( 'Add New Achievement Category', 'tisco' ),
		'new_item_name'     => esc_html__( 'New Achievement Category Name', 'tisco' ),
		'menu_name'         => esc_html__( 'Achievement Categories', 'tisco' ),
	);

	$args = array(
		'labels'            => $labels,
		'description'       => esc_html__( 'Achievement category taxonomy', 'tisco' ),
		'hierarchical'      => true,
		'public'            => true,
		'publicly_queryable' => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'achievement-category' ),
	);

	register_taxonomy( 'achievement_category', 'achievement', $args );
}
add_action( 'init', 'tisco_register_achievement_category_taxonomy', 0 );

/**
 * Register Custom Post Type: Services
 */
function tisco_register_services_cpt() {
	$labels = array(
		'name'               => esc_html_x( 'Services', 'Post Type General Name', 'tisco' ),
		'singular_name'      => esc_html_x( 'Service', 'Post Type Singular Name', 'tisco' ),
		'menu_name'          => esc_html__( 'Services', 'tisco' ),
		'parent_item_colon'  => esc_html__( 'Parent Service', 'tisco' ),
		'all_items'          => esc_html__( 'All Services', 'tisco' ),
		'view_item'          => esc_html__( 'View Service', 'tisco' ),
		'add_new_item'       => esc_html__( 'Add New Service', 'tisco' ),
		'add_new'            => esc_html__( 'Add New', 'tisco' ),
		'edit_item'          => esc_html__( 'Edit Service', 'tisco' ),
		'update_item'        => esc_html__( 'Update Service', 'tisco' ),
		'search_items'       => esc_html__( 'Search Service', 'tisco' ),
		'not_found'          => esc_html__( 'Not found', 'tisco' ),
		'not_found_in_trash' => esc_html__( 'Not found in Trash', 'tisco' ),
	);

	$args = array(
		'label'              => esc_html__( 'Services', 'tisco' ),
		'description'        => esc_html__( 'Service offerings and prestations', 'tisco' ),
		'labels'             => $labels,
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'service' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-briefcase',
		'show_in_rest'       => true,
		'taxonomies'         => array( 'service_category' ),
	);

	register_post_type( 'service', $args );
}
add_action( 'init', 'tisco_register_services_cpt', 0 );

/**
 * Register Custom Taxonomy: Service Category
 */
function tisco_register_service_category_taxonomy() {
	$labels = array(
		'name'              => esc_html_x( 'Service Categories', 'taxonomy general name', 'tisco' ),
		'singular_name'     => esc_html_x( 'Service Category', 'taxonomy singular name', 'tisco' ),
		'search_items'      => esc_html__( 'Search Service Categories', 'tisco' ),
		'all_items'         => esc_html__( 'All Service Categories', 'tisco' ),
		'parent_item'       => esc_html__( 'Parent Service Category', 'tisco' ),
		'parent_item_colon' => esc_html__( 'Parent Service Category:', 'tisco' ),
		'edit_item'         => esc_html__( 'Edit Service Category', 'tisco' ),
		'update_item'       => esc_html__( 'Update Service Category', 'tisco' ),
		'add_new_item'      => esc_html__( 'Add New Service Category', 'tisco' ),
		'new_item_name'     => esc_html__( 'New Service Category Name', 'tisco' ),
		'menu_name'         => esc_html__( 'Service Categories', 'tisco' ),
	);

	$args = array(
		'labels'            => $labels,
		'description'       => esc_html__( 'Service category taxonomy', 'tisco' ),
		'hierarchical'      => true,
		'public'            => true,
		'publicly_queryable' => true,
		'show_ui'           => true,
		'show_in_menu'      => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'service-category' ),
	);

	register_taxonomy( 'service_category', 'service', $args );
}
add_action( 'init', 'tisco_register_service_category_taxonomy', 0 );

/**
 * Create Contact Form 7 form on theme activation
 */
function tisco_create_contact_form() {
	if ( ! function_exists( 'wpcf7' ) ) {
		return;
	}

	// Check if form already exists
	$existing_form = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 1,
			's'              => 'TISCO Contact Form',
		)
	);

	if ( ! empty( $existing_form ) ) {
		return;
	}

	// Form HTML
	$form_html = <<<'EOD'
<label> Your name
    [text* your-name autocomplete:name] </label>

<label> Your email
    [email* your-email autocomplete:email] </label>

<label> Subject
    [text* your-subject] </label>

<label> Your message (optional)
    [textarea your-message] </label>

[submit "Submit"]
EOD;

	// Mail body
	$mail_body = <<<'EOD'
Name: [your-name]
Email: [your-email]
Subject: [your-subject]
Message:
[your-message]
EOD;

	// Create form post
	$form_post = array(
		'post_title'  => 'TISCO Contact Form',
		'post_status' => 'publish',
		'post_type'   => 'wpcf7_contact_form',
		'post_content'=> $form_html,
	);

	$form_id = wp_insert_post( $form_post );

	if ( $form_id && ! is_wp_error( $form_id ) ) {
		// Add form meta
		update_post_meta(
			$form_id,
			'_mail',
			array(
				'active'      => true,
				'subject'     => 'New Contact Form Submission from [your-name]',
				'sender'      => '[your-email]',
				'body'        => $mail_body,
				'recipient'   => get_option( 'admin_email' ),
				'use_html'    => false,
				'attachments' => '',
			)
		);

		update_post_meta(
			$form_id,
			'_mail_2',
			array(
				'active'      => true,
				'subject'     => 'Thank you for contacting TISCO',
				'sender'      => get_option( 'admin_email' ),
				'body'        => 'Thank you for your message. We will get back to you soon.',
				'recipient'   => '[your-email]',
				'use_html'    => false,
				'attachments' => '',
			)
		);
	}
}
add_action( 'wp_loaded', 'tisco_create_contact_form' );

/**
 * Register ACF Repeater Field for Client Logos
 */
function tisco_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_tisco_client_logos',
			'title'    => 'Client Logos',
			'fields'   => array(
				array(
					'key'        => 'field_tisco_client_logos_repeater',
					'label'      => 'Client Logos',
					'name'       => 'tisco_client_logos',
					'type'       => 'repeater',
					'required'   => 0,
					'min'        => 0,
					'max'        => 0,
					'layout'     => 'table',
					'button_label' => 'Add Logo',
					'sub_fields' => array(
						array(
							'key'           => 'field_tisco_client_logo_image',
							'label'         => 'Logo Image',
							'name'          => 'logo_image',
							'type'          => 'image',
							'required'      => 1,
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'library'       => 'all',
						),
						array(
							'key'      => 'field_tisco_client_name',
							'label'    => 'Client Name',
							'name'     => 'client_name',
							'type'     => 'text',
							'required' => 0,
						),
						array(
							'key'      => 'field_tisco_client_url',
							'label'    => 'Client Website',
							'name'     => 'client_url',
							'type'     => 'url',
							'required' => 0,
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'tisco-theme-settings',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
		)
	);

	// Achievement Gallery Fields
	// acf_add_local_field_group(
	// 	array(
	// 		'key'      => 'group_achievement_gallery',
	// 		'title'    => 'Achievement Gallery',
	// 		'fields'   => array(
	// 			array(
	// 				'key'           => 'field_achievement_gallery',
	// 				'label'         => 'Gallery Images',
	// 				'name'          => 'achievement_gallery',
	// 				'type'          => 'gallery',
	// 				'instructions'  => 'Select images for the achievement carousel gallery. These will be displayed on the right side of the single achievement page.',
	// 				'required'      => 0,
	// 				'return_format' => 'array',
	// 				'preview_size'  => 'medium',
	// 				'library'       => 'all',
	// 				'min'           => 0,
	// 				'max'           => 10,
	// 				'insert'        => 'append',
	// 			),
	// 		),
	// 		'location' => array(
	// 			array(
	// 				array(
	// 					'param'    => 'post_type',
	// 					'operator' => '==',
	// 					'value'    => 'achievement',
	// 				),
	// 			),
	// 		),
	// 		'menu_order'            => 0,
	// 		'position'              => 'normal',
	// 		'style'                 => 'default',
	// 		'label_placement'       => 'top',
	// 		'instruction_placement' => 'label',
	// 		'hide_on_screen'        => '',
	// 	)
	// );

	// Hero Section Settings
	acf_add_local_field_group(
		array(
			'key'      => 'group_tisco_hero_section',
			'title'    => 'Hero Section Settings',
			'fields'   => array(
				array(
					'key'      => 'field_tisco_hero_bg_type',
					'label'    => 'Background Type',
					'name'     => 'tisco_hero_bg_type',
					'type'     => 'radio',
					'choices'  => array(
						'color' => 'Color',
						'image' => 'Image',
					),
					'default_value' => 'color',
					'layout'   => 'horizontal',
				),
				array(
					'key'      => 'field_tisco_hero_bg_color',
					'label'    => 'Background Color',
					'name'     => 'tisco_hero_bg_color',
					'type'     => 'color_picker',
					'default_value' => '#2c2c2c',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_tisco_hero_bg_type',
								'operator' => '==',
								'value'    => 'color',
							),
						),
					),
				),
				array(
					'key'           => 'field_tisco_hero_bg_image',
					'label'         => 'Background Image',
					'name'          => 'tisco_hero_bg_image',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_tisco_hero_bg_type',
								'operator' => '==',
								'value'    => 'image',
							),
						),
					),
				),
				array(
					'key'      => 'field_tisco_hero_overlay_opacity',
					'label'    => 'Overlay Opacity (%)',
					'name'     => 'tisco_hero_overlay_opacity',
					'type'     => 'number',
					'default_value' => 50,
					'min'      => 0,
					'max'      => 100,
					'step'     => 5,
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_tisco_hero_bg_type',
								'operator' => '==',
								'value'    => 'image',
							),
						),
					),
				),
				array(
					'key'      => 'field_tisco_hero_overlay_color',
					'label'    => 'Overlay Color',
					'name'     => 'tisco_hero_overlay_color',
					'type'     => 'color_picker',
					'default_value' => '#000000',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_tisco_hero_bg_type',
								'operator' => '==',
								'value'    => 'image',
							),
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'tisco-theme-settings',
					),
				),
			),
			'menu_order'            => 1,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
		)
	);

	// Google Maps Settings
	acf_add_local_field_group(
		array(
			'key'      => 'group_tisco_google_maps',
			'title'    => 'Google Maps Settings',
			'fields'   => array(
				array(
					'key'          => 'field_tisco_google_maps_embed',
					'label'        => 'Google Maps Embed Code',
					'name'         => 'tisco_google_maps_embed',
					'type'         => 'textarea',
					'instructions' => 'Paste the full Google Maps iframe embed code here. To get this, go to Google Maps, search for your location, click "Share", then "Embed a map", and copy the iframe code.',
					'rows'         => 5,
					'placeholder'  => '<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
				),
				array(
					'key'          => 'field_tisco_google_maps_url',
					'label'        => 'Google Maps URL (Alternative)',
					'name'         => 'tisco_google_maps_url',
					'type'         => 'url',
					'instructions' => 'Alternatively, paste a Google Maps URL. The embed code above takes priority if both are filled.',
					'placeholder'  => 'https://www.google.com/maps/place/...',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'tisco-theme-settings',
					),
				),
			),
			'menu_order'            => 2,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
		)
	);
}
add_action( 'acf/init', 'tisco_register_acf_fields' );

/**
 * Register Theme Settings Page for ACF
 */
function tisco_add_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => 'TISCO Theme Settings',
			'menu_title' => 'TISCO Settings',
			'menu_slug'  => 'tisco-theme-settings',
			'capability' => 'manage_options',
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'tisco_add_options_page' );

/**
 * Convert HEX color to RGBA
 *
 * @param string $color HEX color code (e.g., #000000).
 * @param float  $alpha Alpha value (0-1).
 * @return string RGBA color code.
 */
function tisco_hex_to_rgba( $color, $alpha = 1 ) {
	// Remove # if present
	$color = ltrim( $color, '#' );

	// Expand shorthand form (e.g. "03F") to full form (e.g. "0033FF")
	if ( strlen( $color ) === 3 ) {
		$color = str_repeat( substr( $color, 0, 1 ), 2 ) . str_repeat( substr( $color, 1, 1 ), 2 ) . str_repeat( substr( $color, 2, 1 ), 2 );
	}

	// Convert to RGB
	$r = hexdec( substr( $color, 0, 2 ) );
	$g = hexdec( substr( $color, 2, 2 ) );
	$b = hexdec( substr( $color, 4, 2 ) );

	return 'rgba(' . $r . ', ' . $g . ', ' . $b . ', ' . $alpha . ')';
}

/**
 * Enqueue menu toggle script
 */
function tisco_enqueue_menu_script() {
	wp_enqueue_script( 'tisco-menu-toggle', get_template_directory_uri() . '/js/menu-toggle.js', array(), _S_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'tisco_enqueue_menu_script' );

/**
 * Enqueue carousel script for single achievement pages
 */
function tisco_enqueue_carousel_script() {
	if ( is_single() && get_post_type() === 'achievement' ) {
		wp_enqueue_script( 'tisco-carousel', get_template_directory_uri() . '/js/carousel.js', array(), _S_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'tisco_enqueue_carousel_script' );


