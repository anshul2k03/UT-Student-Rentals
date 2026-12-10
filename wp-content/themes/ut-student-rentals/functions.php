<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// ── THEME SETUP ──────────────────────────────────────────
function utsr_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery' ) );
    add_theme_support( 'custom-logo', array(
        'width'       => 80,
        'height'      => 80,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
}
add_action( 'after_setup_theme', 'utsr_setup' );

// ── ENQUEUE ───────────────────────────────────────────────
function utsr_enqueue() {
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap', array(), null );
    wp_enqueue_style( 'utsr-style', get_template_directory_uri() . '/assets/css/main.css', array(), '2.7.3' );
    wp_enqueue_script( 'utsr-script', get_template_directory_uri() . '/assets/js/main.js', array(), '2.7.3', true );
}
add_action( 'wp_enqueue_scripts', 'utsr_enqueue' );

// ── PROPERTY CUSTOM POST TYPE ─────────────────────────────
function utsr_register_cpt() {
    register_post_type( 'property', array(
        'labels' => array(
            'name'          => 'Properties',
            'singular_name' => 'Property',
            'add_new_item'  => 'Add New Property',
            'edit_item'     => 'Edit Property',
            'menu_name'     => 'Properties',
        ),
        'public'        => true,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-building',
        'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'property' ),
        'show_in_rest'  => true,
    ) );
}
add_action( 'init', 'utsr_register_cpt' );

// ── PROPERTY TYPE TAXONOMY ────────────────────────────────
function utsr_register_taxonomy() {
    register_taxonomy( 'property_type', 'property', array(
        'labels' => array(
            'name'          => 'Property Types',
            'singular_name' => 'Property Type',
            'add_new_item'  => 'Add New Type',
            'menu_name'     => 'Property Types',
        ),
        'hierarchical' => true,
        'show_ui'      => true,
        'show_in_rest' => true,
        'rewrite'      => array( 'slug' => 'property-type' ),
    ) );
}
add_action( 'init', 'utsr_register_taxonomy' );

// ── META BOXES ────────────────────────────────────────────
function utsr_add_meta_boxes() {
    add_meta_box( 'utsr_details', 'Property Details', 'utsr_details_cb', 'property', 'normal', 'high' );
    add_meta_box( 'utsr_duplex',  'Duplex Unit Details (duplexes only)', 'utsr_duplex_cb', 'property', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'utsr_add_meta_boxes' );

function utsr_details_cb( $post ) {
    wp_nonce_field( 'utsr_save', 'utsr_nonce' );
    $fields = array(
        'utsr_address'   => array( 'label' => 'Full Address',         'placeholder' => 'e.g. 914 Searles St, Toledo, OH 43607' ),
        'utsr_rent_bed'  => array( 'label' => 'Rent per Bedroom',     'placeholder' => 'e.g. 400 (the site shows 400 × bedrooms as the monthly total)' ),
        'utsr_rent'      => array( 'label' => 'Monthly Rent (total)', 'placeholder' => 'Only if not using Rent per Bedroom, e.g. 1600' ),
        'utsr_bedrooms'  => array( 'label' => 'Total Bedrooms',       'placeholder' => 'e.g. 4' ),
        'utsr_bathrooms' => array( 'label' => 'Total Bathrooms',      'placeholder' => 'e.g. 2' ),
        'utsr_distance'  => array( 'label' => 'Distance from Campus', 'placeholder' => 'e.g. 2 blocks' ),
        'utsr_available' => array( 'label' => 'Available Date',       'placeholder' => 'e.g. August 1, 2026' ),
    );
    echo '<table style="width:100%;border-collapse:collapse">';
    foreach ( $fields as $key => $f ) {
        $val = get_post_meta( $post->ID, $key, true );
        echo '<tr><td style="padding:8px 4px;width:180px;font-weight:600;font-size:13px">' . esc_html( $f['label'] ) . '</td>';
        echo '<td style="padding:8px 4px"><input type="text" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $f['placeholder'] ) . '" style="width:100%;padding:7px 10px;border:1px solid #ddd;border-radius:4px;font-size:14px"></td></tr>';
    }
    // Amenities
    $amenities = get_post_meta( $post->ID, 'utsr_amenities', true );
    echo '<tr><td style="padding:8px 4px;font-weight:600;font-size:13px;vertical-align:top;padding-top:12px">Amenities<br><small style="font-weight:400;color:#888">One per line</small></td>';
    echo '<td style="padding:8px 4px"><textarea name="utsr_amenities" rows="5" placeholder="Washer &amp; Dryer&#10;Off-Street Parking&#10;Security System" style="width:100%;padding:7px 10px;border:1px solid #ddd;border-radius:4px;font-size:14px;font-family:inherit">' . esc_textarea( $amenities ) . '</textarea></td></tr>';
    // Status
    $status = get_post_meta( $post->ID, 'utsr_status', true );
    if ( ! $status ) $status = 'available';
    echo '<tr><td style="padding:8px 4px;font-weight:600;font-size:13px">Availability Status</td><td style="padding:8px 4px">';
    echo '<select name="utsr_status" style="padding:7px 10px;border:1px solid #ddd;border-radius:4px;font-size:14px">';
    foreach ( array( 'available' => 'Available', 'coming_soon' => 'Coming Soon', 'rented' => 'Rented' ) as $v => $l ) {
        echo '<option value="' . esc_attr( $v ) . '"' . selected( $status, $v, false ) . '>' . esc_html( $l ) . '</option>';
    }
    echo '</select></td></tr>';
    echo '</table>';
}

function utsr_duplex_cb( $post ) {
    echo '<p style="color:#666;margin-bottom:16px">Only fill this in if the property is a Duplex. Leave blank for single unit houses.</p>';
    $units = array( 'upper' => 'Upper Unit', 'lower' => 'Lower Unit' );
    echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">';
    foreach ( $units as $unit => $label ) {
        $beds  = get_post_meta( $post->ID, 'utsr_' . $unit . '_beds',  true );
        $baths = get_post_meta( $post->ID, 'utsr_' . $unit . '_baths', true );
        $rooms = get_post_meta( $post->ID, 'utsr_' . $unit . '_rooms', true );
        echo '<div style="background:#f9f9f9;border:1px solid #e0e0e0;border-radius:6px;padding:16px">';
        echo '<h4 style="margin:0 0 12px;color:#002147">' . esc_html( $label ) . '</h4>';
        echo '<label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">Bedrooms</label>';
        echo '<input type="number" name="utsr_' . $unit . '_beds" value="' . esc_attr( $beds ) . '" style="width:100%;padding:6px 8px;border:1px solid #ddd;border-radius:4px;margin-bottom:10px">';
        echo '<label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">Bathrooms</label>';
        echo '<input type="number" name="utsr_' . $unit . '_baths" value="' . esc_attr( $baths ) . '" style="width:100%;padding:6px 8px;border:1px solid #ddd;border-radius:4px;margin-bottom:10px">';
        echo '<label style="display:block;font-size:13px;font-weight:600;margin-bottom:4px">Rooms / Features</label>';
        echo '<input type="text" name="utsr_' . $unit . '_rooms" value="' . esc_attr( $rooms ) . '" placeholder="e.g. 1 Kitchen, 1 Living Room, Own Entrance" style="width:100%;padding:6px 8px;border:1px solid #ddd;border-radius:4px">';
        echo '</div>';
    }
    echo '</div>';
}

// ── SAVE META ─────────────────────────────────────────────
function utsr_save_meta( $post_id ) {
    if ( ! isset( $_POST['utsr_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['utsr_nonce'], 'utsr_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = array(
        'utsr_address', 'utsr_rent', 'utsr_rent_bed', 'utsr_bedrooms', 'utsr_bathrooms',
        'utsr_distance', 'utsr_available', 'utsr_amenities', 'utsr_status',
        'utsr_upper_beds', 'utsr_upper_baths', 'utsr_upper_rooms',
        'utsr_lower_beds', 'utsr_lower_baths', 'utsr_lower_rooms',
    );
    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_textarea_field( $_POST[ $field ] ) );
        }
    }
}
add_action( 'save_post_property', 'utsr_save_meta' );

require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/analytics.php';

// ── CUSTOMIZER ────────────────────────────────────────────
function utsr_customizer( $wp_customize ) {

    // Contact Info
    $wp_customize->add_section( 'utsr_contact', array( 'title' => 'Contact Information', 'priority' => 30 ) );
    $contact = array(
        'utsr_phone'   => array( 'label' => 'Phone Number',  'default' => '(419) 210-5005' ),
        'utsr_email'   => array( 'label' => 'Email Address', 'default' => 'leasing@utstudentrentals.com' ),
        'utsr_area'    => array( 'label' => 'Area Served',   'default' => 'Walking distance from the University of Toledo, Toledo, OH' ),
    );
    foreach ( $contact as $key => $f ) {
        $wp_customize->add_setting( $key, array( 'default' => $f['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $key, array( 'label' => $f['label'], 'section' => 'utsr_contact', 'type' => 'text' ) );
    }
    $wp_customize->add_setting( 'utsr_form_mode', array( 'default' => 'quick', 'sanitize_callback' => function ( $v ) { return $v === 'forminator' ? 'forminator' : 'quick'; } ) );
    $wp_customize->add_control( 'utsr_form_mode', array(
        'label'       => 'Contact form',
        'description' => 'Quick form: short tour/apply form built into the theme. Requests are emailed to the address above and saved under Leads in the admin menu.',
        'section'     => 'utsr_contact',
        'type'        => 'radio',
        'choices'     => array( 'quick' => 'Quick form (recommended)', 'forminator' => 'Forminator form #70 (old long form)' ),
    ) );

    // Hero (v2.2 keys; the old utsr_hero_image / title / sub settings are no longer used,
    // so the old stadium photo and slogan stored in the database can't come back).
    $wp_customize->add_section( 'utsr_hero', array( 'title' => 'Hero Section', 'priority' => 31 ) );
    $wp_customize->add_setting( 'utsr_hero_photo',    array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_setting( 'utsr_hero_headline', array( 'default' => utsr_hero_defaults( 'headline' ), 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'utsr_hero_subhead',  array( 'default' => utsr_hero_defaults( 'subhead' ),  'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'utsr_hero_photo', array( 'label' => 'Hero photo', 'description' => 'One of your properties, landscape, at least 1600px wide. Leave empty to use the photo of the first available listing. Do not use University of Toledo photos or logos.', 'section' => 'utsr_hero' ) ) );
    $wp_customize->add_control( 'utsr_hero_headline', array( 'label' => 'Headline', 'section' => 'utsr_hero', 'type' => 'text' ) );
    $wp_customize->add_control( 'utsr_hero_subhead',  array( 'label' => 'Subheadline', 'section' => 'utsr_hero', 'type' => 'textarea' ) );

}
add_action( 'customize_register', 'utsr_customizer' );

// ── HELPERS ───────────────────────────────────────────────
function utsr_phone()   { return get_theme_mod( 'utsr_phone', '(419) 210-5005' ); }
function utsr_email()   { return get_theme_mod( 'utsr_email', 'leasing@utstudentrentals.com' ); }
function utsr_area()    { return get_theme_mod( 'utsr_area',  'Walking distance from the University of Toledo, Toledo, OH' ); }

function utsr_get_properties() {
    $props = get_posts( array(
        'post_type'      => 'property',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ) );

    // Available first, then Coming Soon, then Rented; keep menu_order within each group.
    $rank = array( 'available' => 0, 'coming_soon' => 1, 'rented' => 2 );
    $keyed = array();
    foreach ( $props as $i => $p ) {
        $s = get_post_meta( $p->ID, 'utsr_status', true );
        $keyed[] = array( isset( $rank[ $s ] ) ? $rank[ $s ] : 0, $i, $p );
    }
    usort( $keyed, function ( $a, $b ) {
        return ( $a[0] <=> $b[0] ) ?: ( $a[1] <=> $b[1] );
    } );
    return array_map( function ( $k ) { return $k[2]; }, $keyed );
}

/**
 * Everything the templates need about one property, read from the meta keys
 * the admin "Property Details" box actually saves (see utsr_save_meta).
 * Used by single-property.php; index.php reads the same keys.
 */
function utsr_property_data( $id ) {
    $content = get_post_field( 'post_content', $id );
    $status  = get_post_meta( $id, 'utsr_status', true );
    if ( ! $status ) $status = 'available';

    $terms = wp_get_post_terms( $id, 'property_type' );
    $type  = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'house';

    $amenities = get_post_meta( $id, 'utsr_amenities', true );
    $amenity_list = $amenities ? array_values( array_filter( array_map( 'trim', explode( "\n", $amenities ) ) ) ) : array();

    // Gallery: featured image first, then every image placed in the description.
    $gallery = array();
    if ( has_post_thumbnail( $id ) ) {
        $gallery[] = get_the_post_thumbnail_url( $id, 'large' );
    }
    if ( preg_match_all( '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $m ) ) {
        foreach ( $m[1] as $src ) {
            if ( ! in_array( $src, $gallery, true ) ) $gallery[] = $src;
        }
    }

    $data = array(
        'id'        => $id,
        'title'     => get_the_title( $id ),
        'link'      => get_permalink( $id ),
        'address'   => get_post_meta( $id, 'utsr_address',   true ),
        'rent'      => get_post_meta( $id, 'utsr_rent',      true ),
        'rent_bed'  => get_post_meta( $id, 'utsr_rent_bed',  true ),
        'beds'      => get_post_meta( $id, 'utsr_bedrooms',  true ),
        'baths'     => get_post_meta( $id, 'utsr_bathrooms', true ),
        'distance'  => get_post_meta( $id, 'utsr_distance',  true ),
        'available' => get_post_meta( $id, 'utsr_available', true ),
        'status'    => $status,
        'badge'     => utsr_badge( $status ),
        'type'      => $type,
        'amenities' => $amenity_list,
        'gallery'   => $gallery,
        'units'     => array(),
    );

    if ( $type === 'duplex' && get_post_meta( $id, 'utsr_upper_beds', true ) ) {
        foreach ( array( 'upper' => 'Upper Unit', 'lower' => 'Lower Unit' ) as $u => $label ) {
            $data['units'][ $u ] = array(
                'label' => $label,
                'beds'  => get_post_meta( $id, 'utsr_' . $u . '_beds',  true ),
                'baths' => get_post_meta( $id, 'utsr_' . $u . '_baths', true ),
                'rooms' => get_post_meta( $id, 'utsr_' . $u . '_rooms', true ),
            );
        }
    }
    return $data;
}

/** Badge text shown on cards and the property page, e.g. "Available January 1, 2027". */
function utsr_badge_text( $status, $available ) {
    $b = utsr_badge( $status );
    return ( $available && $status === 'available' ) ? $b['text'] . ' ' . $available : $b['text'];
}

/** Phone number as digits only, for tel: and sms: links. */
function utsr_phone_digits() {
    return preg_replace( '/[^0-9]/', '', utsr_phone() );
}

function utsr_badge( $status ) {
    $map = array(
        'available'   => array( 'text' => 'Available',   'class' => 'ba' ),
        'coming_soon' => array( 'text' => 'Coming Soon', 'class' => 'bl' ),
        'rented'      => array( 'text' => 'Rented',      'class' => 'br' ),
    );
    return isset( $map[ $status ] ) ? $map[ $status ] : $map['available'];
}

// ── v2.2 HELPERS ──────────────────────────────────────────

function utsr_hero_defaults( $k ) {
    $d = array(
        'headline' => 'Student rentals a short walk from campus.',
        'subhead'  => '2 to 7 bedroom properties next to the University of Toledo. Bring your group, split the rent, walk to class.',
    );
    return $d[ $k ];
}

/**
 * A real listing is a house with a street address ("2158 Wyndhurst Ave ...").
 * Info cards published as "properties" (e.g. "Single Semester or 6 Month lease",
 * "2-3 Bedroom Properties") are not listings: they're excluded by slug, and any
 * post whose address doesn't start with a street number is excluded too.
 */
function utsr_is_listing( $id ) {
    $not_listings = array( 'single-semester-or-6-month-lease', '2-3-bedroom-properties' );
    if ( in_array( get_post_field( 'post_name', $id ), $not_listings, true ) ) return false;
    $addr = trim( (string) get_post_meta( $id, 'utsr_address', true ) );
    return (bool) preg_match( '/^\d+\s+\S/', $addr );
}

/** Public listings: real properties that are not rented. Rented ones stay published but are hidden. */
function utsr_listings() {
    return array_values( array_filter( utsr_get_properties(), function ( $p ) {
        return utsr_is_listing( $p->ID ) && get_post_meta( $p->ID, 'utsr_status', true ) !== 'rented';
    } ) );
}

/** Rented property pages: keep the URL working for old links, but keep them out of Google. */
function utsr_is_rented_page() {
    return is_singular( 'property' ) && get_post_meta( get_queried_object_id(), 'utsr_status', true ) === 'rented';
}
add_filter( 'wp_robots', function ( $r ) { if ( utsr_is_rented_page() ) { $r['noindex'] = true; $r['follow'] = true; } return $r; } );
add_filter( 'wpseo_robots', function ( $r ) { return utsr_is_rented_page() ? 'noindex, follow' : $r; } );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
    foreach ( get_posts( array( 'post_type' => 'property', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => 'utsr_status', 'meta_value' => 'rented' ) ) as $id ) $ids[] = $id;
    return $ids;
} );

function utsr_available_count() {
    $n = 0;
    foreach ( utsr_listings() as $p ) {
        $s = get_post_meta( $p->ID, 'utsr_status', true );
        if ( ! $s || $s === 'available' ) $n++;
    }
    return $n;
}

/**
 * Group-lease pricing. Uses Rent per Bedroom × bedrooms when set, otherwise the Monthly Rent total.
 * Returns array( 'total' => '$1,600', 'per' => '$400' ) or null when no amount is entered.
 * 'per' is only a comparison figure: the group signs one lease for the total.
 */
function utsr_price( $rent, $beds, $per_bed = '' ) {
    $num = function ( $v ) { return preg_match( '/\d[\d,]*(\.\d+)?/', (string) $v, $m ) ? (float) str_replace( ',', '', $m[0] ) : 0; };
    $beds = (int) $beds;
    $per  = $num( $per_bed );
    if ( $per > 0 && $beds > 0 ) {
        // Rent per Bedroom entered: the total is per bedroom × bedrooms.
        return array( 'total' => '$' . number_format( $per * $beds ), 'per' => '$' . number_format( round( $per ) ) );
    }
    $total = $num( $rent );
    if ( $total <= 0 ) return null;
    // No bedroom count: nothing to divide by, so show the total only.
    if ( $beds <= 0 ) return null;
    return array(
        'total' => '$' . number_format( $total ),
        'per'   => '$' . number_format( round( $total / $beds ) ),
    );
}

/** True when the rent field holds a number ("$2,250/month"), not "Contact for pricing". */
function utsr_has_price( $rent ) {
    return (bool) preg_match( '/\d/', (string) $rent );
}

/** Hero photo: Customizer choice, else the first available listing's photo, else the neighborhood photo. */
function utsr_hero_photo() {
    $custom = get_theme_mod( 'utsr_hero_photo', '' );
    if ( $custom ) return $custom;
    $fallback = '';
    foreach ( utsr_listings() as $p ) {
        if ( ! has_post_thumbnail( $p->ID ) ) continue;
        $url = get_the_post_thumbnail_url( $p->ID, 'full' );
        $s   = get_post_meta( $p->ID, 'utsr_status', true );
        if ( ! $s || $s === 'available' ) return $url;
        if ( ! $fallback ) $fallback = $url;
    }
    return $fallback;
}

/** A listing photo different from the hero, for the location section ('' if none). */
function utsr_second_photo( $not ) {
    foreach ( utsr_listings() as $p ) {
        if ( ! has_post_thumbnail( $p->ID ) ) continue;
        $url = get_the_post_thumbnail_url( $p->ID, 'large' );
        $full = get_the_post_thumbnail_url( $p->ID, 'full' );
        if ( $url && $full !== $not && $url !== $not ) return $url;
    }
    return '';
}

/** Card image: featured image, else the first photo in the description. */
function utsr_card_image( $id ) {
    if ( has_post_thumbnail( $id ) ) return get_the_post_thumbnail_url( $id, 'medium_large' );
    $d = utsr_property_data( $id );
    return $d['gallery'] ? $d['gallery'][0] : '';
}

/** Size group used by the filter: small (2-3), medium (4-5), large (6+). */
function utsr_size_group( $beds ) {
    $b = (int) $beds;
    if ( $b >= 6 ) return 'large';
    if ( $b >= 4 ) return 'medium';
    return $b ? 'small' : '';
}

/** Inline line icons (24px grid, stroke = currentColor). */
function utsr_icon( $name, $size = 20 ) {
    $paths = array(
        'bed'      => '<path d="M3 18v-7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7M3 14h18M3 18v2M21 18v2M7 9V6h4v3"/>',
        'bath'     => '<path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3zM6 12V6a2 2 0 0 1 3.5-1.3M7 19l-1 2M17 19l1 2"/>',
        'walk'     => '<circle cx="13" cy="4" r="1.6"/><path d="M10 21l2-6 3 3v3M9 11l3-3 3 3 3 1M12 8l-1 5"/>',
        'pin'      => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'message'  => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
        'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'check'    => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'users'    => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0M16 4.5a3.2 3.2 0 0 1 0 6.3M21 20a6 6 0 0 0-4-5.6"/>',
        'wrench'   => '<path d="M14.7 6.3a4 4 0 0 0 5 5L12 19a2.1 2.1 0 0 1-3-3l7.7-7.7zM14.7 6.3L17 4M9 16l-4.5 4.5"/>',
        'leaf'     => '<path d="M5 19c0-8 6-14 15-14 0 9-6 15-14 15M5 19l7-7"/>',
        'doc'      => '<path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h6"/>',
        'key'      => '<circle cx="8" cy="15" r="4"/><path d="M11 12l8-8M16 7l2 2M14 9l2 2"/>',
        'home'     => '<path d="M4 11l8-7 8 7v9a1 1 0 0 1-1 1h-5v-6h-4v6H5a1 1 0 0 1-1-1z"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3"/>',
        'shield'   => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
        'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'left'     => '<path d="M15 6l-6 6 6 6"/>',
        'right'    => '<path d="M9 6l6 6-6 6"/>',
    );
    if ( ! isset( $paths[ $name ] ) ) return '';
    return '<svg class="ic" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}
