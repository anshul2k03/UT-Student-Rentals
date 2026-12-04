# UT Student Rentals LLC — WordPress Theme

A professional WordPress theme for student housing near the University of Toledo.

## Installation

1. Upload the `ut-student-rentals/` folder to `/wp-content/themes/`
2. In WordPress Admin → Appearance → Themes, activate **UT Student Rentals LLC**
3. Go to Settings → Permalinks → Save Changes (flushes rewrite rules for custom post types)

## Adding Properties

Go to **WP Admin → Properties → Add New**. Fill in:
- Title (property name)
- Content/description (shown on single property page)
- Featured Image (property photo)
- All fields in the **Property Details** meta box:
  - Price per room, bedrooms, bathrooms, square footage
  - Address, distance to campus
  - Lease terms, parking, laundry, pets
  - Availability badge text and type (available / limited / default)
  - Amenities (comma-separated: e.g. "Utilities Included, Pet OK, Parking")

## Customizing Contact Info

Go to **Appearance → Customize → Contact Information** to update:
- Phone number
- Email address
- Office address
- Office hours

## Navigation Menus

Go to **Appearance → Menus**, create a menu, and assign it to **Primary Navigation**.
Add links to: #properties, #neighborhoods, #how, #contact — and a button-style link with CSS class `nav-cta` for "Apply Now".

## Theme Files

```
ut-student-rentals/
├── style.css               ← Theme identification (required by WordPress)
├── functions.php           ← Theme setup, CPT, meta boxes, AJAX handler
├── index.php               ← Homepage (all sections)
├── header.php              ← <head>, nav
├── footer.php              ← footer, wp_footer()
├── archive-property.php    ← /properties/ listing page
├── single-property.php     ← Individual property detail page
├── css/
│   └── main.css            ← All styles
├── js/
│   └── main.js             ← Modal, search, form AJAX, mobile nav
└── template-parts/
    ├── property-card.php   ← Reusable card (used in WP loop)
    └── property-samples.php← Hardcoded sample cards (shown before any CPT posts)
```

## Key Features

- **Custom Post Type**: `property` with full meta box support
- **Custom Taxonomies**: `neighborhood`, `property_type`
- **WordPress Customizer**: edit contact info without touching code
- **AJAX Contact Form**: submissions sent to admin email via `wp_mail()`
- **Responsive**: mobile-friendly with hamburger nav
- **University of Toledo Branding**: navy blue (#002147) and gold (#FFC72C)
