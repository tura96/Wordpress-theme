# TISCO WordPress Theme - Quick Setup Guide

## ⚡ Quick Start

### 1. Install Theme
1. Copy `tisco-theme` folder to `wp-content/themes/`
2. Go to WordPress Admin → Appearance → Themes
3. Find "Tisco Structural Engineering" and click "Activate"

### 2. Create Basic Pages

#### Homepage
- Create page: "Home"
- Select template: "Home Page"
- Add welcome content
- Add menu to display this as homepage in Settings

#### About Page
- Create page: "À Propos"
- Select template: "About Page"
- Add company information
- Create team posts in "Team" category

#### Services Page
- Create page: "Prestations"
- Select template: "Services Page"
- Create service posts in "Services" category

#### Portfolio/Projects
- Create page: "Réalisations"
- Select template: "Portfolio Page"
- Create project posts in "Projets" category

---

## 📝 Creating Content

### Add a Service
```
Posts → Add New
Title: Your Service Name
Content: Service description
Category: Services ✓
Featured Image: Upload image
Publish
```

### Add a Project
```
Posts → Add New
Title: Project Name
Content: Project details
Category: Projets ✓
Featured Image: Upload image
Publish
```

### Add Team Member
```
Posts → Add New
Title: Person's Name
Content: Biography
Category: Team ✓
Featured Image: Team photo
Publish
```

---

## 🎨 Customization

### Change Colors
Edit `template-styles.css`:
```css
.btn-primary { background: #YOUR_COLOR; }
.value-card { background: linear-gradient(135deg, #COLOR1 0%, #COLOR2 100%); }
```

### Change Fonts
Edit `style.css`:
```css
body { font-family: 'Your Font', sans-serif; }
```

### Change Container Width
Edit `template-styles.css`:
```css
.container { max-width: 1400px; }
```

---

## 🔧 Template Files

| Template | File | Use For |
|----------|------|---------|
| Home | `template-home.php` | Homepage with services preview |
| About | `template-about.php` | Company info & team |
| Services | `template-services.php` | All services listing |
| Portfolio | `template-portfolio.php` | Projects showcase |

---

## 📋 Post Categories to Create

Must create these categories:
- `Services` - For service posts
- `Projets` - For project posts
- `Team` - For team member posts

Create at: Posts → Categories

---

## 🖼️ Image Recommendations

- **Service images**: 400×300px, 50-100KB
- **Project images**: 800×600px, 100-150KB
- **Team photos**: 300×400px, 75-100KB
- **Hero images**: 1920×1080px, 200-300KB

---

## 📱 Responsive Features

- Mobile-first design
- Breakpoints: 768px (tablets), 480px (phones)
- All grids automatically stack on mobile
- Touch-friendly buttons and links

---

## ⚙️ Essential Setup

1. **Set Homepage**
   - Settings → Reading
   - Select your "Home" page as Front page

2. **Set Menus**
   - Appearance → Menus
   - Create menu with Pages
   - Set as Primary Menu

3. **Set Logo**
   - Appearance → Customize
   - Site Identity → Logo
   - Upload your TISCO logo

4. **Customize Colors** (Optional)
   - Edit CSS files for brand colors

---

## 🚀 Common Tasks

### Hide Sidebar
Edit `index.php`:
```php
// Comment out or remove:
get_sidebar();
```

### Change Button Colors
Edit `template-styles.css`:
```css
.btn-primary:hover { background: #NEW_COLOR; }
```

### Add New Service Category
Posts → Categories → Add New
- Name: Your Category
- Slug: your-category
- Create post with new category

### Sort Projects by Date
In `template-portfolio.php`, change:
```php
'orderby' => 'date', // Changed from 'menu_order'
```

---

## 🔗 Important Links

- **WordPress Codex**: https://developer.wordpress.org/
- **Theme Directory**: `/wp-content/themes/tisco-theme/`
- **Uploads Directory**: `/wp-content/uploads/`

---

## 📞 Support

**Documentation Files**:
- `README.md` - Full theme documentation
- `TEMPLATES.md` - Detailed template guide
- `style.css` - Main styles with comments

---

## ✅ Checklist

- [ ] Theme activated
- [ ] Homepage created and set
- [ ] Menu created and assigned
- [ ] Logo uploaded
- [ ] Categories created (Services, Projets, Team)
- [ ] Sample service posts created
- [ ] Sample project posts created
- [ ] About page created with team members
- [ ] Contact page created (optional)
- [ ] Colors customized (optional)

---

**Version**: 1.0.0 | **Updated**: December 2024
