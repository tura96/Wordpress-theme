# TISCO WordPress Theme - Template Documentation

## Overview

This WordPress theme has been created based on the TISCO Ingénierie website structure. It includes specialized templates for different page types commonly used on the TISCO website.

## Theme Structure

```
tisco-theme/
├── index.php                          # Main template
├── header.php                         # Header template
├── footer.php                         # Footer template
├── sidebar.php                        # Sidebar template
├── functions.php                      # Theme functions
├── style.css                          # Main stylesheet
├── template-styles.css                # Template-specific styles
├── README.md                          # Theme documentation
└── template-parts/
    ├── content-singular.php           # Single post/page display
    ├── content.php                    # Post listing
    ├── content-none.php               # No posts found
    ├── template-home.php              # Home page template
    ├── template-about.php             # About page template
    ├── template-services.php          # Services page template
    └── template-portfolio.php         # Portfolio page template
```

## Page Templates

### 1. Home Page (`template-home.php`)

**Usage**: Set as your homepage

**Features**:
- Hero section with title and subtitle
- Main content area
- Automatic services preview from posts categorized as "Services"
- Responsive layout

**To use**:
1. Create a new page titled "Home"
2. In page settings, select "Home Page" as the template
3. The page will automatically display services posts

---

### 2. About Page (`template-about.php`)

**Usage**: For company information and team display

**Features**:
- Hero section with featured image
- About content
- Team member grid (displays posts categorized as "Team")
- Values section with 3 core company values
- Responsive team member cards

**To use**:
1. Create a new page titled "About" or "À Propos"
2. Select "About Page" as the template
3. Add page content
4. Create team member posts in the "Team" category with featured images

---

### 3. Services Page (`template-services.php`)

**Usage**: Showcase all services/prestations

**Features**:
- Professional page header
- Service grid displaying all posts in "Services" category
- Service cards with image, title, excerpt, and read more link
- Call-to-action section
- Automatic service list from posts

**To use**:
1. Create a new page titled "Services" or "Prestations"
2. Select "Services Page" as the template
3. Create individual service posts and categorize them as "Services"
4. Add featured images to service posts (recommended: 400x300px)

---

### 4. Portfolio Page (`template-portfolio.php`)

**Usage**: Display completed projects and case studies

**Features**:
- Hero section for portfolio
- Project gallery grid with image overlays
- Hover effects on project cards
- Statistics section (50+ projects, 15+ years, etc.)
- Category tags for projects
- Project excerpt and "View Project" links

**To use**:
1. Create a new page titled "Portfolio" or "Réalisations"
2. Select "Portfolio Page" as the template
3. Create project posts and categorize them as "Projets"
4. Add featured images to project posts
5. Statistics are hardcoded but can be customized in the template

---

## Creating Content

### Service Posts

1. Go to WordPress Admin → Posts → Add New
2. Add title (e.g., "Structural Analysis")
3. Add description/content
4. In Categories, select "Services"
5. Upload a featured image
6. Publish

### Project Posts

1. Go to WordPress Admin → Posts → Add New
2. Add project title
3. Add detailed project description
4. In Categories, select "Projets"
5. Upload a featured image (recommended size: 800x600px)
6. Set menu order if you want to customize display order
7. Publish

### Team Member Posts

1. Go to WordPress Admin → Posts → Add New
2. Add member name as title
3. Add biography/details in content
4. In Categories, select "Team"
5. Upload a professional photo as featured image
6. Use custom field `_team_role` for job title (optional)
7. Publish

---

## Template Customization

### Colors

Main theme colors are defined in the stylesheet:
- Primary gradient: `#667eea` to `#764ba2`
- Text color: `#333`
- Light background: `#f9f9f9`

To change colors, edit `style.css` or `template-styles.css`:

```css
.btn-primary {
    background: #YOUR_COLOR;
}
```

### Typography

Default fonts:
- Body: System fonts (Arial, Helvetica, sans-serif)
- Headings: Same system fonts

To change fonts, update in `style.css`:

```css
body {
    font-family: 'Your Font Here', sans-serif;
}
```

### Layout

All templates use a max-width container of 1200px. Adjust in `template-styles.css`:

```css
.container {
    max-width: 1400px; /* Change this value */
}
```

---

## Creating New Page Templates

To create a custom page template:

1. **Create new file** in `template-parts/` folder named `template-yourname.php`

2. **Add template header**:
```php
<?php
/**
 * Template Name: Your Template Name
 * Description: Your template description
 *
 * @package Tisco
 */

get_header();
?>

<!-- Your template content here -->

<?php
get_footer();
?>
```

3. **Select in page settings** when editing a page

---

## SEO Optimization

The theme includes:
- Proper semantic HTML structure
- Meta description support
- Schema.org structured data (WebSite schema)
- Canonical URLs
- Mobile-responsive design
- Fast loading (CSS is minimal and optimized)

---

## Performance Tips

1. **Optimize images**: Keep image files under 100KB
2. **Use lazy loading**: WordPress automatically lazy-loads images with `loading="lazy"`
3. **Cache**: Enable browser caching in your hosting
4. **CDN**: Consider using a CDN for static assets
5. **Minify**: Use a minification plugin for CSS/JS

---

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## Troubleshooting

### Pages not showing custom template
- Ensure template file is in `template-parts/` folder
- Template filename must start with `template-`
- Clear any caching plugins
- Make sure page template selector is available in page editor

### Services/Projects not displaying
- Verify posts are created
- Check categories are correctly assigned ("Services", "Projets", "Team")
- Ensure featured images are uploaded
- Check post status is "Published"

### Styling issues
- Clear browser cache (Ctrl+Shift+Del)
- Check if a caching plugin is enabled
- Verify all CSS files are enqueued properly

---

## Support

For theme support or customization needs:
1. Check the README.md file in theme root
2. Review WordPress documentation: https://developer.wordpress.org
3. Contact the theme developer

---

## Version

Theme Version: 1.0.0
Last Updated: December 2024

