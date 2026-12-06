<?php
/**
 * Google Analytics 4.
 *
 * Paste the Measurement ID (G-XXXXXXXXXX) in Appearance → Customize → Analytics.
 * Nothing loads until an ID is entered. Logged-in editors/admins are not tracked,
 * so your own visits don't skew the numbers.
 *
 * Events sent from assets/js/main.js:
 *   generate_lead      tour/question request sent (intent, property, group_size, move_in)
 *   form_start         first time someone types in the form
 *   call_click         tapped a phone number (location)
 *   text_click         tapped Text (location)
 *   email_click        tapped the email address (location)
 *   book_tour_click    tapped a "Book a tour" button (location)
 *   filter_size        used the bedroom filter (size)
 *   small_group_click  "Group of 2/3" in the 2–3 bed panel (group_size)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function utsr_ga_id() {
    $id = strtoupper( trim( (string) get_theme_mod( 'utsr_ga_id', '' ) ) );
    return preg_match( '/^G-[A-Z0-9]{4,15}$/', $id ) ? $id : '';
}

function utsr_ga_customizer( $wp_customize ) {
    $wp_customize->add_section( 'utsr_analytics', array( 'title' => 'Analytics', 'priority' => 32 ) );
    $wp_customize->add_setting( 'utsr_ga_id', array(
        'default'           => '',
        'sanitize_callback' => function ( $v ) {
            $v = strtoupper( trim( (string) $v ) );
            return preg_match( '/^G-[A-Z0-9]{4,15}$/', $v ) ? $v : '';
        },
    ) );
    $wp_customize->add_control( 'utsr_ga_id', array(
        'label'       => 'Google Analytics Measurement ID',
        'description' => 'Looks like G-XXXXXXXXXX (Google Analytics → Admin → Data streams → your website). Leave empty to turn tracking off. Visits while you are logged in are not counted.',
        'section'     => 'utsr_analytics',
        'type'        => 'text',
        'input_attrs' => array( 'placeholder' => 'G-XXXXXXXXXX' ),
    ) );
}
add_action( 'customize_register', 'utsr_ga_customizer' );

function utsr_ga_head() {
    $id = utsr_ga_id();
    if ( ! $id || current_user_can( 'edit_posts' ) || is_customize_preview() ) return;
    ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?php echo esc_js( $id ); ?>');
</script>
    <?php
}
add_action( 'wp_head', 'utsr_ga_head', 1 );
