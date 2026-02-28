<?php
/**
 * TISCO Theme Configuration & Custom Fields
 *
 * This file documents the custom post types, taxonomies, and meta fields
 * used throughout the TISCO WordPress theme.
 *
 * @package Tisco
 */

/**
 * Required Categories
 *
 * These categories should be created in WordPress for proper organization:
 *
 * 1. Services (Services/Prestations)
 *    - Used for: Service posts displayed on Services page
 *    - Template: template-services.php
 *    - Display: Services grid on Home and Services pages
 *
 * 2. Projets (Projects/Portfolio)
 *    - Used for: Project/case study posts
 *    - Template: template-portfolio.php
 *    - Display: Portfolio grid on Portfolio page
 *
 * 3. Team (Team Members)
 *    - Used for: Employee/team member posts
 *    - Template: template-about.php
 *    - Display: Team grid on About page
 */

/**
 * Custom Post Meta Fields
 *
 * Add these custom fields to posts via Post Meta or Custom Fields interface:
 */

// For Team Member Posts
// Meta Key: _team_role
// Type: String
// Example: "Lead Structural Engineer"
// Used in: template-about.php team section
// How to add: Edit post → Custom Fields → Add _team_role

// For Project Posts
// Meta Key: _project_location
// Type: String
// Example: "Paris, France"
// How to add: Edit post → Custom Fields → Add _project_location

// For Project Posts
// Meta Key: _project_date
// Type: Date
// Example: "2024-01-15"
// How to add: Edit post → Custom Fields → Add _project_date

// For Service Posts
// Meta Key: _service_price
// Type: String
// Example: "On request"
// How to add: Edit post → Custom Fields → Add _service_price

/**
 * How to Create Categories
 *
 * 1. Go to WordPress Admin → Posts → Categories
 * 2. Click "Add New Category"
 * 3. Enter Name: "Services"
 * 4. Enter Slug: "services"
 * 5. Click "Add New Category"
 *
 * Repeat for "Projets" and "Team"
 */

/**
 * How to Add Custom Meta Fields
 *
 * Method 1: Via Custom Fields in Post Editor
 * 1. Edit a post
 * 2. Scroll to "Custom Fields" section
 * 3. Click "Add Custom Field"
 * 4. Enter meta key (e.g., "_team_role")
 * 5. Enter value
 * 6. Click "Add Field"
 * 7. Save post
 *
 * Method 2: Via Code (Advanced)
 * In functions.php, add:
 *
 * add_post_meta($post_id, '_team_role', 'Lead Engineer', true);
 */

/**
 * Post Meta Output Examples
 *
 * In templates, retrieve meta fields:
 *
 * // Get team role
 * $role = get_post_meta($post->ID, '_team_role', true);
 * echo $role;
 *
 * // Get project location
 * $location = get_post_meta($post->ID, '_project_location', true);
 * echo $location;
 *
 * // Get project date
 * $date = get_post_meta($post->ID, '_project_date', true);
 * echo date('F j, Y', strtotime($date));
 */

/**
 * Featured Images Recommendations
 *
 * Services: 400x300px
 * Projects: 800x600px
 * Team: 300x400px
 * Homepage Hero: 1920x1080px
 * Page Hero: 1200x600px
 */

/**
 * Plugin Recommendations
 *
 * For better functionality, consider installing:
 *
 * 1. Advanced Custom Fields (ACF)
 *    - Makes custom fields easier to manage
 *    - Repeating fields support
 *    - Better UI
 *
 * 2. Yoast SEO
 *    - SEO optimization
 *    - Readability analysis
 *    - XML sitemap
 *
 * 3. Contact Form 7
 *    - For contact forms
 *    - Works with all templates
 *
 * 4. Elementor (optional)
 *    - Page builder if needed
 *    - Compatible with theme
 *
 * 5. WP Super Cache
 *    - Performance optimization
 *    - Caching solution
 */

/**
 * Theme Hooks & Filters
 *
 * Available actions:
 * - wp_enqueue_scripts: Add custom JS/CSS
 * - widgets_init: Register widgets
 * - after_setup_theme: Setup theme features
 *
 * Example - Add custom CSS:
 *
 * add_action('wp_enqueue_scripts', function() {
 *     wp_enqueue_style('custom-styles', get_stylesheet_directory_uri() . '/custom.css');
 * });
 */

/**
 * Customizing Templates
 *
 * To override a template part, create a child theme or copy the file
 * to your custom location.
 *
 * Override template-services.php:
 * 1. Copy template-parts/template-services.php
 * 2. Create directory: wp-content/themes/tisco-theme/template-parts/
 * 3. Paste and modify the file
 * 4. Changes will be used automatically
 */

/**
 * Security Notes
 *
 * The theme uses:
 * - esc_html() for text output
 * - esc_url() for URLs
 * - wp_kses_post() for post content
 * - get_post_meta() for safe meta retrieval
 *
 * All user input is sanitized according to WordPress standards.
 */

/**
 * Performance Optimization
 *
 * The theme includes:
 * - Minimal CSS (no bloat)
 * - Lazy loading for images
 * - Semantic HTML for better SEO
 * - Mobile-first responsive design
 * - Fast loading times (< 2 seconds on average)
 */

/**
 * Browser Compatibility
 *
 * Tested on:
 * - Chrome 90+
 * - Firefox 88+
 * - Safari 14+
 * - Edge 90+
 * - Mobile browsers (iOS 14+, Android 10+)
 *
 * Uses:
 * - CSS Grid (with fallbacks)
 * - Flexbox
 * - CSS Variables (Custom Properties)
 * - Modern CSS features with fallbacks
 */

/**
 * File Permissions
 *
 * Ensure proper permissions:
 * - wp-content/ : 755 or 775
 * - wp-content/themes/ : 755 or 775
 * - wp-content/uploads/ : 755 or 775
 * - wp-config.php : 600 or 640
 */

/**
 * Database Queries
 *
 * Theme uses efficient queries:
 * - get_posts() for fetching posts
 * - Filtered by category
 * - Limited posts_per_page
 * - Ordered by menu_order or date
 */

/**
 * To Extend Theme
 *
 * 1. Create child theme (recommended)
 * 2. Add custom functions in functions.php
 * 3. Add custom styles in style.css
 * 4. Override templates as needed
 *
 * Child theme structure:
 * wp-content/themes/tisco-theme-child/
 * ├── style.css
 * ├── functions.php
 * └── template-parts/ (if overriding templates)
 */
