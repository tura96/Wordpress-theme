# TISCO Theme - SCSS Architecture

## Overview
This theme uses SCSS (Sass) for better CSS organization, maintainability, and consistency across all stylesheets. All shared variables, colors, typography, and spacing values are centralized in one place for easy updates.

## Directory Structure

```
scss/
├── _variables.scss           # Shared variables (colors, fonts, spacing, etc.)
├── style.scss                # Main entry point (imports all partials)
├── base/
│   ├── _normalize.scss       # HTML/CSS reset
│   ├── _typography.scss      # Headings, text, typography rules
│   └── _links.scss           # Link styling
├── layout/
│   ├── _header.scss          # Header and navigation
│   ├── _footer.scss          # Footer styling
│   └── _containers.scss      # Container, layout utilities, entry styles
├── templates/
│   ├── _home.scss            # Home page styles
│   ├── _services.scss        # Services page styles
│   ├── _portfolio.scss       # Portfolio page styles
│   └── _about.scss           # About page styles
└── utilities/
    ├── _responsive.scss      # Media queries and responsive utilities
    └── _buttons.scss         # Button styles and variants
```

## Compilation

To compile SCSS to CSS, you'll need a Sass compiler. Popular options:

### Using Node Sass (Deprecated)
```bash
npm install -g node-sass
node-sass scss/style.scss -o . --output-style compressed
```

### Using Dart Sass (Recommended)
```bash
npm install -g sass
sass scss/style.scss style.css --style=compressed
```

### Using VS Code Extensions
- Install "Sass" or "Live Sass Compiler" extension
- Click "Watch Sass" to automatically compile on save

### In WordPress Theme Functions
Add this to `functions.php` if you want automatic compilation:
```php
// Enqueue compiled CSS
wp_enqueue_style( 'tisco-style', get_stylesheet_uri(), array(), _S_VERSION );
```

## Key Variables

### Colors
```scss
$color-primary: #ff6b35;           // Orange
$color-secondary: #2c2c2c;         // Dark gray
$color-text: #333;                 // Main text
$color-white: #fff;                // White
```

### Typography
```scss
$font-family-base: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, ...;
$font-size-h1: 3.2rem;
$font-size-h2: 2.8rem;
$font-weight-bold: 700;
$line-height-relaxed: 1.8;
```

### Spacing (8px scale)
```scss
$spacing-xs: 0.5rem;    // 8px
$spacing-sm: 1rem;      // 16px
$spacing-md: 1.5rem;    // 24px
$spacing-lg: 2rem;      // 32px
$spacing-xl: 3rem;      // 48px
```

### Breakpoints
```scss
$breakpoint-xs: 480px;
$breakpoint-sm: 576px;
$breakpoint-md: 768px;
$breakpoint-lg: 992px;
$breakpoint-xl: 1200px;
```

## Useful Mixins

### Container
```scss
@include container;        // Max width 1200px
@include container-lg;     // Max width 1400px
```

### Flexbox
```scss
@include flex-center;      // Flex with center alignment
@include flex-between;     // Flex with space-between
```

### Responsive Grid
```scss
@include responsive-grid(3, 2, 1);  // 3 cols desktop, 2 tablet, 1 mobile
```

### Buttons
```scss
@include button-primary;   // Primary button style
@include button-secondary; // Secondary button style
```

### Text Truncation
```scss
@include truncate;         // Single line ellipsis
@include truncate(2);      // Multi-line truncate (2 lines)
```

## Updating Colors

To update the brand color throughout the theme, simply change one variable:

```scss
$color-primary: #new-color;  // Changes all primary buttons, links, accents
```

## Adding New Breakpoints

Add to `_variables.scss`:
```scss
$breakpoint-new: 1400px;
```

Then use in your SCSS:
```scss
@media (max-width: $breakpoint-new) {
	// Mobile styles
}
```

## Best Practices

1. **Use variables** instead of hardcoding colors, sizes, spacing
2. **Use mixins** for repeated patterns (buttons, grids, etc.)
3. **Keep files organized** - one concern per file
4. **Mobile-first approach** - start with mobile, add larger screens with min-width
5. **Use semantic selectors** - avoid deeply nested selectors (max 3 levels)
6. **Utilize spacing scale** - use predefined spacing variables

## Compiled Output

After compilation, `style.css` will be generated. This is the file WordPress loads.

The compiled CSS includes all SCSS variables expanded to their actual values and all SCSS features compiled to standard CSS 3 syntax.

## Performance

- SCSS compiled to minified CSS reduces file size
- Single `style.css` loaded per page (after compilation)
- All styles organized and easy to maintain
- Variables make global updates quick and easy
