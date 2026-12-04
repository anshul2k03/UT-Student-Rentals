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
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap', array(), null );
    wp_enqueue_style( 'utsr-style', get_template_directory_uri() . '/assets/css/main.css', array(), '2.1' );
    wp_enqueue_script( 'utsr-script', get_template_directory_uri() . '/assets/js/main.js', array(), '2.1', true );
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
        'utsr_rent'      => array( 'label' => 'Monthly Rent',         'placeholder' => 'e.g. $1,500/month' ),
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
        'utsr_address', 'utsr_rent', 'utsr_bedrooms', 'utsr_bathrooms',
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

// ── CUSTOMIZER ────────────────────────────────────────────
function utsr_customizer( $wp_customize ) {

    // Contact Info
    $wp_customize->add_section( 'utsr_contact', array( 'title' => 'Contact Information', 'priority' => 30 ) );
    $contact = array(
        'utsr_phone'   => array( 'label' => 'Phone Number',  'default' => '(419) 290-5423' ),
        'utsr_email'   => array( 'label' => 'Email Address', 'default' => 'leasing@utstudentrentals.com' ),
        'utsr_area'    => array( 'label' => 'Area Served',   'default' => 'Walking distance from the University of Toledo, Toledo, OH' ),
    );
    foreach ( $contact as $key => $f ) {
        $wp_customize->add_setting( $key, array( 'default' => $f['default'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( $key, array( 'label' => $f['label'], 'section' => 'utsr_contact', 'type' => 'text' ) );
    }

    // Hero
    $wp_customize->add_section( 'utsr_hero', array( 'title' => 'Hero Section', 'priority' => 31 ) );
    $wp_customize->add_setting( 'utsr_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_setting( 'utsr_hero_title', array( 'default' => 'Live Close. Study Smarter. Rent Better.', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'utsr_hero_sub',   array( 'default' => 'Quality 2-7 bedroom houses and duplexes just blocks from the University of Toledo.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'utsr_hero_image', array( 'label' => 'Hero Background Image', 'section' => 'utsr_hero' ) ) );
    $wp_customize->add_control( 'utsr_hero_title', array( 'label' => 'Hero Headline', 'section' => 'utsr_hero', 'type' => 'text' ) );
    $wp_customize->add_control( 'utsr_hero_sub',   array( 'label' => 'Hero Subtitle',  'section' => 'utsr_hero', 'type' => 'textarea' ) );

    // Neighborhood
    $wp_customize->add_section( 'utsr_neighborhood', array( 'title' => 'Neighborhood Section', 'priority' => 32 ) );
    $wp_customize->add_setting( 'utsr_nbh_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_setting( 'utsr_nbh_title', array( 'default' => 'Bancroft Hills - Right Next to Campus', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_setting( 'utsr_nbh_text1', array( 'default' => 'All of our properties are located in the Bancroft Hills neighborhood, one of Toledo\'s most established residential areas - directly adjacent to the University of Toledo main campus.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_setting( 'utsr_nbh_text2', array( 'default' => 'Tree-lined streets, quiet residential blocks, and everything you need within walking distance.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'utsr_nbh_image', array( 'label' => 'Neighborhood Photo', 'description' => 'Upload your neighborhood photo here (e.g. Bancroft Hills sign)', 'section' => 'utsr_neighborhood' ) ) );
    $wp_customize->add_control( 'utsr_nbh_title', array( 'label' => 'Section Title',  'section' => 'utsr_neighborhood', 'type' => 'text' ) );
    $wp_customize->add_control( 'utsr_nbh_text1', array( 'label' => 'Paragraph 1',    'section' => 'utsr_neighborhood', 'type' => 'textarea' ) );
    $wp_customize->add_control( 'utsr_nbh_text2', array( 'label' => 'Paragraph 2',    'section' => 'utsr_neighborhood', 'type' => 'textarea' ) );
}
add_action( 'customize_register', 'utsr_customizer' );

// ── HELPERS ───────────────────────────────────────────────
function utsr_phone()   { return get_theme_mod( 'utsr_phone', '(419) 290-5423' ); }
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
