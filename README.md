# Tisco Structural Engineering - WordPress Theme

A clean, modern WordPress theme for TISCO Structural Engineering Firm based in Paris.

## Theme Structure

```
tisco-theme/
├── index.php              # Main template file
├── header.php             # Header template
├── footer.php             # Footer template
├── sidebar.php            # Sidebar template
├── functions.php          # Theme functions and features
├── style.css              # Main stylesheet
├── template-parts/
│   ├── content-singular.php  # Single post/page template
│   ├── content.php           # Post listing template
│   └── content-none.php      # No posts found template (to create)
└── languages/             # Translation files
```

## Installation

1. **Upload the theme folder** to your WordPress installation:
   ```
   wp-content/themes/tisco-theme/
   ```

2. **Activate the theme** from WordPress Admin:
   - Go to Appearance → Themes
   - Click "Activate" on the Tisco theme

3. **Set up your site**:
   - Add your site logo (Appearance → Customize → Site Identity)
   - Create or assign your primary menu (Appearance → Menus)
   - Create your pages and posts with content

## Features

- ✅ Responsive design (mobile-friendly)
- ✅ Custom logo support
- ✅ Featured image support
- ✅ Navigation menus
- ✅ Widget areas
- ✅ Sidebar support
- ✅ Post thumbnails
- ✅ HTML5 markup
- ✅ SEO-friendly structure

## Customization

### Adding Custom Styles

Edit `style.css` to customize colors, fonts, and layouts. The theme uses a mobile-first approach with a breakpoint at 768px for tablets and above.

### Custom Post Types

Add custom post types in `functions.php` using `register_post_type()`.

### Custom Taxonomies

Register custom taxonomies in `functions.php` using `register_taxonomy()`.

### Adding Pages

Use the default page template by creating new pages in the WordPress admin.

## Required WordPress Version

- WordPress 5.0 or higher
- PHP 7.2 or higher

## Creating Additional Templates

To create a custom template for specific pages:

1. Create a new file in the theme root, e.g., `template-services.php`
2. Add the template header:
   ```php
   <?php
   /*
   Template Name: Services Page
   */
   ```
3. In the WordPress admin, edit the page and select your custom template

## Menus

The theme supports two menu locations:

1. **Primary Menu** - Main navigation (header)
2. **Footer Menu** - Footer navigation

Set these up in Appearance → Menus → Display location

## Development Notes

- Uses WordPress coding standards
- Properly enqueues scripts and styles
- Sanitizes and escapes output
- Uses proper text domain for translations: `tisco`

## Support

For theme customization and support, contact your theme developer.

---

**Theme Version**: 1.0.0  
**Last Updated**: 2024
