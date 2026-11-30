This project is a customized portfolio site based on free/open-source libraries.

🎨 FEATURES:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✓ Fully customized for Shikhar Joshi's portfolio
✓ Marine blue color theme with centralized theming system
✓ Free image upload management system
✓ Responsive design (mobile, tablet, desktop)
✓ Portfolio filtering with project categories
✓ Contact form with PHP email handler
✓ Optimized performance with WebP images
✓ SEO-friendly structure

📁 KEY DIRECTORIES:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
assets/
  ├── css/              - Styling (main.css, theme-config.css)
  ├── js/               - JavaScript functionality
  ├── img/              - Original portfolio images
  ├── uploads/          - User-uploaded images (NEW!)
  └── vendor/           - Third-party libraries (Bootstrap, etc.)

forms/
  └── contact.php       - Contact form handler

includes/
  └── image-utils.php   - Image serving utilities (NEW!)

admin-images.php        - Image management panel (NEW!)
index.php               - Dynamic portfolio with image serving (NEW!)

📄 DOCUMENTATION:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
THEMING.md              - How to customize colors and design
IMAGE_MANAGEMENT.md     - Complete guide to image uploads
QUICK_START_IMAGES.md   - Quick reference for image management
THIRD_PARTY.md          - Open-source libraries and licenses
LICENSE                 - MIT license for custom code

⚙️ CUSTOMIZATION NOTES:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
- Template and source have been edited to remove paid/commercial components
- Isotope (GPL/commercial) was removed and replaced with free filtering
- All remaining libraries are MIT licensed (see THIRD_PARTY.md)
- Theme colors can be changed in assets/css/main.css (:root section)
- Contact form uses PHP mail() with optional PHPMailer for SMTP
- If you need original SCSS or paid features, purchase from template author

🖼️ IMAGE MANAGEMENT (NEW!):
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Upload your own portfolio and profile images:
1. Click "Manage Images" in portfolio header
2. Or visit: /admin-images.php
3. Upload JPG, PNG, WebP, or GIF (max 5MB)
4. Original images are kept as backup
5. Revert to original anytime

See IMAGE_MANAGEMENT.md for detailed instructions.

🎨 THEMING SYSTEM:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Colors, typography, and spacing are centralized in assets/css/main.css.
Current theme:
- Primary: Marine Blue (#0066cc)
- Text: Dark Navy (#1a2332)
- Headings: Darker Blue-Black (#0d1b2a)
- Background: White (#ffffff)
- Light Background: Icy Blue (#f0f6fb)

Change colors in the :root section of main.css to customize the entire site.
See THEMING.md for complete customization guide.

📧 CONTACT FORM:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Built-in PHP email handler in forms/contact.php:
- Uses PHP mail() by default (works with most hosting)
- Supports PHPMailer via Composer for SMTP (optional)
- Validates form inputs
- Sends confirmation to recipient
- Returns clean success/error messages

Requirements: PHP 5.6+

🚀 DEPLOYMENT:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Requirements:
- PHP 5.6+ enabled on your server
- Writable assets/uploads/ directory for image uploads
- Standard web hosting (no special configuration needed)

Steps:
1. Upload all files to your web server
2. Ensure PHP is enabled
3. Test at: yoursite.com/admin-images.php
4. Start uploading images!

💡 HELPFUL LINKS:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
- Image Management: admin-images.php
- Theme Customization: See THEMING.md
- Original Images: assets/img/
- Uploaded Images: assets/uploads/
- Third-party Licenses: assets/vendor/licenses/

📝 CHANGELOG:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✓ Custom portfolio content for Shikhar Joshi
✓ Marine blue color theme
✓ Centralized theming system (main.css)
✓ Removed GPL Isotope, replaced with free filtering
✓ Custom PHP email handler
✓ Image upload management system (NEW!)
✓ Dynamic image serving (NEW!)
✓ Admin panel interface (NEW!)
✓ Comprehensive documentation

This portfolio is 100% free and legally compliant!