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
  - Address, monthly rent, bedrooms, bathrooms, distance from campus, available date
  - Amenities (one per line)
  - Availability status (Available / Coming Soon / Rented)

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
├── functions.php           ← Setup, property post type, meta box, helpers (utsr_property_data)
├── inc/leads.php           ← Quick tour/apply form, submission handler, Leads admin list
├── inc/analytics.php       ← Google Analytics 4 (ID in Customizer → Analytics); events listed in the file
├── index.php               ← Homepage: hero, listings, lease options, neighborhood, how it works, FAQ, form 70
├── front-page.php          ← Homepage (loads index.php)
├── page.php                ← Ordinary pages (Privacy Policy)
├── 404.php                 ← Page not found
├── single-property.php     ← /property/<slug>/ page (gallery, details, map, tour/call/text)
├── header.php / footer.php ← Announcement bar, nav + mobile menu, footer, sticky phone bar
└── assets/
    ├── css/main.css        ← All styles
    ├── js/main.js          ← Mobile menu, listing filters, photo lightbox
    └── images/             ← Logo
```

Property meta keys (saved by the Property Details box): `utsr_address`, `utsr_rent`,
`utsr_bedrooms`, `utsr_bathrooms`, `utsr_distance`, `utsr_available`, `utsr_amenities`
(one per line), `utsr_status` (available / coming_soon / rented), and for duplexes
`utsr_{upper,lower}_{beds,baths,rooms}`.

## Key Features

- **Custom Post Type**: `property` with full meta box support
- **Custom Taxonomy**: `property_type` (house / duplex)
- **WordPress Customizer**: edit contact info without touching code
- **Contact form**: built-in quick form (inc/leads.php). Requests are emailed to the Contact email
  (Customizer → Contact Information, sent through FluentSMTP) with Reply-To set to the student, and saved
  under **Leads** in WP Admin even if email fails. Links can prefill it: `/?intent=tour|apply|question&property=<slug>&movein=spring-2027|2027-28|semester#contact`.
  Spam: honeypot, 3-second minimum, 6 requests per IP per hour. Switch back to Forminator form 70 under
  Customizer → Contact Information → Contact form.
- **Responsive**: mobile-friendly with hamburger nav
- **University of Toledo Branding**: navy blue (#002147) and gold (#FFC72C)

## Hero photo

Appearance → Customize → Hero Section → Hero photo. If empty, the homepage uses the featured
image of the first available listing. Posts without an address (info/placeholder cards) are
not shown in the listings grid.
