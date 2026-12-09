<?php
/**
 * Quick contact / tour request form.
 *
 * - Short form rendered by utsr_lead_form() in the homepage contact section.
 * - Submissions post to admin-post.php (action utsr_lead), are saved as a private
 *   "Lead" in WP Admin and emailed to the Contact email (Customizer), Reply-To the student.
 * - Spam: hidden honeypot field, minimum fill time, per-IP hourly limit. No nonce, so
 *   pages served from the page cache / Cloudflare never break the form.
 * - Appearance → Customize → Contact Information → "Contact form" switches back to
 *   Forminator form 70.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function utsr_lead_choices( $key ) {
    $c = array(
        'intent' => array(
            'tour'     => 'Book a tour',
            'apply'    => 'Apply',
            'question' => 'Question',
        ),
        'movein' => array(
            'spring-2027' => 'Spring 2027 (January)',
            '2027-28'     => '2027–28 school year',
            'semester'    => 'Semester / 6-month lease',
            'unsure'      => 'Not sure yet',
        ),
        'group' => array(
            '1' => 'Just me', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7+',
        ),
    );
    return $c[ $key ];
}

/* ── Leads list in WP Admin ───────────────────────────────── */
function utsr_register_leads() {
    register_post_type( 'utsr_lead', array(
        'labels'          => array(
            'name' => 'Leads', 'singular_name' => 'Lead', 'menu_name' => 'Leads',
            'edit_item' => 'Lead', 'all_items' => 'All leads', 'search_items' => 'Search leads',
            'not_found' => 'No leads yet',
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'show_in_rest'    => false,
        'menu_icon'       => 'dashicons-groups',
        'menu_position'   => 26,
        'supports'        => array( 'title', 'editor' ),
        'capability_type' => 'post',
        'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap'    => true,
    ) );
}
add_action( 'init', 'utsr_register_leads' );

function utsr_lead_columns( $cols ) {
    return array(
        'cb'             => $cols['cb'],
        'title'          => 'Lead',
        'utsr_phone'     => 'Phone',
        'utsr_email'     => 'Email',
        'utsr_property'  => 'Property',
        'utsr_movein'    => 'Move-in',
        'utsr_group'     => 'Group',
        'date'           => 'Received',
    );
}
add_filter( 'manage_utsr_lead_posts_columns', 'utsr_lead_columns' );

function utsr_lead_column( $col, $id ) {
    $v = get_post_meta( $id, $col, true );
    if ( $col === 'utsr_phone' && $v ) {
        echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $v ) ) . '">' . esc_html( $v ) . '</a>';
    } elseif ( $col === 'utsr_email' && $v ) {
        echo '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
    } else {
        echo esc_html( $v );
    }
}
add_action( 'manage_utsr_lead_posts_custom_column', 'utsr_lead_column', 10, 2 );

/* ── Form ─────────────────────────────────────────────────── */
function utsr_lead_form() {
    $pre_prop   = isset( $_GET['property'] ) ? sanitize_title( wp_unslash( $_GET['property'] ) ) : '';
    $pre_movein = isset( $_GET['movein'] )   ? sanitize_key( wp_unslash( $_GET['movein'] ) )     : '';
    $pre_group  = isset( $_GET['group'] )    ? sanitize_key( wp_unslash( $_GET['group'] ) )      : '';
    $pre_intent = isset( $_GET['intent'] )   ? sanitize_key( wp_unslash( $_GET['intent'] ) )     : 'tour';
    if ( ! isset( utsr_lead_choices( 'intent' )[ $pre_intent ] ) ) $pre_intent = 'tour';

    if ( isset( $_GET['sent'] ) ) {
        $tel = utsr_phone_digits();
        echo '<div class="lead-done" role="status">'
           . '<span class="lead-done-ic">' . utsr_icon( 'check', 28 ) . '</span>'
           . '<h3>Thanks, we got it.</h3>'
           . '<p>We&#8217;ll get back to you within 24 hours, usually much sooner. Need an answer now? Call or text <a href="tel:' . esc_attr( $tel ) . '">' . esc_html( utsr_phone() ) . '</a>.</p>'
           . '<a class="link-btn" href="' . esc_url( home_url( '/#contact' ) ) . '">Send another request</a>'
           . '</div>';
        return;
    }

    $error = isset( $_GET['lead_error'] );
    ?>
    <form class="lead" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
      <input type="hidden" name="action" value="utsr_lead">
      <input type="hidden" name="ts" value="<?php echo (int) time(); ?>">
      <input type="hidden" name="src" value="" data-lead-src>
      <div class="lead-hp" aria-hidden="true">
        <label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label>
      </div>

      <?php if ( $error ) : ?>
        <p class="lead-error" role="alert">Please check your name, phone number and email, then send again.</p>
      <?php endif; ?>

      <fieldset class="lead-intent">
        <legend>I'd like to</legend>
        <div class="seg">
          <?php foreach ( utsr_lead_choices( 'intent' ) as $v => $label ) : ?>
            <label><input type="radio" name="intent" value="<?php echo esc_attr( $v ); ?>" <?php checked( $pre_intent, $v ); ?>><span><?php echo esc_html( $label ); ?></span></label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <div class="lead-grid">
        <label class="fld fld-full">
          <span>Your name</span>
          <input type="text" name="name" required maxlength="80" autocomplete="name" placeholder="First and last name">
        </label>
        <label class="fld">
          <span>Phone</span>
          <input type="tel" name="phone" required maxlength="30" autocomplete="tel" inputmode="tel" placeholder="(419) 555-0123">
        </label>
        <label class="fld">
          <span>Email</span>
          <input type="email" name="email" required maxlength="120" autocomplete="email" inputmode="email" placeholder="you@email.com">
        </label>
        <label class="fld fld-full">
          <span>Property</span>
          <select name="property">
            <option value="">Not sure yet, show me options</option>
            <?php foreach ( utsr_listings() as $p ) :
              $slug = get_post_field( 'post_name', $p->ID );
              $beds = get_post_meta( $p->ID, 'utsr_bedrooms', true ); ?>
              <option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $pre_prop, $slug ); ?>><?php echo esc_html( get_the_title( $p ) . ( $beds ? ' · ' . $beds . ' bed' : '' ) ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="fld">
          <span>Group size</span>
          <select name="group">
            <option value="">Select</option>
            <?php foreach ( utsr_lead_choices( 'group' ) as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $pre_group, (string) $v ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="fld">
          <span>Move-in</span>
          <select name="movein">
            <option value="">Select</option>
            <?php foreach ( utsr_lead_choices( 'movein' ) as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $pre_movein, $v ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <p class="lead-small fld-full" data-lead-small <?php echo in_array( $pre_group, array( '1', '2', '3' ), true ) ? '' : 'hidden'; ?>>
          <?php echo utsr_icon( 'users', 18 ); ?> We have options for smaller groups that aren&#8217;t listed online. We&#8217;ll send them to you.
        </p>
        <label class="fld fld-full">
          <span>Anything else? <em>Optional</em></span>
          <textarea name="message" rows="3" maxlength="1000" placeholder="Best times for a tour, questions about the property, roommates you still need..."></textarea>
        </label>
      </div>

      <button type="submit" class="btn btn-accent btn-lg btn-block lead-submit">Send request</button>
      <p class="lead-fine">We reply within 24 hours. Your details are only used to answer your request.<?php if ( get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy Policy</a><?php endif; ?></p>
    </form>
    <?php
}

/* ── Submission ───────────────────────────────────────────── */
function utsr_lead_handle() {
    // The form lives on the homepage; always return there. The sending page is kept for the email.
    $from = wp_get_referer();
    $from = ( $from && strpos( $from, home_url() ) === 0 ) ? strtok( $from, '#' ) : home_url( '/' );
    $back = home_url( '/' );

    $p = wp_unslash( $_POST );

    // Bots: honeypot filled, submitted faster than 3 seconds, or too many from one IP.
    $ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( $_SERVER['REMOTE_ADDR'] ) : '';
    $key   = 'utsr_lead_' . md5( $ip );
    $count = (int) get_transient( $key );
    $ts    = isset( $p['ts'] ) ? (int) $p['ts'] : 0;
    if ( ! empty( $p['company'] ) || ( $ts && time() - $ts < 3 ) || $count >= 6 ) {
        wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact' );
        exit;
    }

    $intents = utsr_lead_choices( 'intent' );
    $moveins = utsr_lead_choices( 'movein' );
    $groups  = utsr_lead_choices( 'group' );

    $name    = sanitize_text_field( $p['name'] ?? '' );
    $phone   = sanitize_text_field( $p['phone'] ?? '' );
    $email   = sanitize_email( $p['email'] ?? '' );
    $intent  = sanitize_key( $p['intent'] ?? 'tour' );
    $movein  = sanitize_key( $p['movein'] ?? '' );
    $group   = sanitize_text_field( $p['group'] ?? '' );
    $slug    = sanitize_title( $p['property'] ?? '' );
    $message = sanitize_textarea_field( $p['message'] ?? '' );
    $src     = sanitize_text_field( $p['src'] ?? '' );

    $digits = preg_replace( '/\D/', '', $phone );
    if ( mb_strlen( $name ) < 2 || strlen( $digits ) < 10 || ! is_email( $email ) ) {
        wp_safe_redirect( add_query_arg( 'lead_error', '1', $back ) . '#contact' );
        exit;
    }
    if ( ! isset( $intents[ $intent ] ) ) $intent = 'tour';

    $property = 'Not sure yet';
    if ( $slug ) {
        $post = get_page_by_path( $slug, OBJECT, 'property' );
        if ( $post ) $property = get_the_title( $post );
    }
    $movein_l = isset( $moveins[ $movein ] ) ? $moveins[ $movein ] : 'Not given';
    $group_l  = isset( $groups[ $group ] ) ? $groups[ $group ] : 'Not given';

    $title = $intents[ $intent ] . ': ' . $name . ' (' . $property . ')';
    $lines = array(
        'Request:   ' . $intents[ $intent ],
        'Name:      ' . $name,
        'Phone:     ' . $phone,
        'Email:     ' . $email,
        'Property:  ' . $property,
        'Group:     ' . $group_l,
        'Move-in:   ' . $movein_l,
        '',
        'Message:',
        $message !== '' ? $message : '(none)',
        '',
        'Page: ' . $from,
    );
    if ( $src ) $lines[] = 'Source: ' . $src;
    $body = implode( "\n", $lines );

    $lead_id = wp_insert_post( array(
        'post_type'    => 'utsr_lead',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_content' => $body,
    ) );
    if ( $lead_id && ! is_wp_error( $lead_id ) ) {
        update_post_meta( $lead_id, 'utsr_phone', $phone );
        update_post_meta( $lead_id, 'utsr_email', $email );
        update_post_meta( $lead_id, 'utsr_property', $property );
        update_post_meta( $lead_id, 'utsr_movein', $movein_l );
        update_post_meta( $lead_id, 'utsr_group', $group_l );
        update_post_meta( $lead_id, 'utsr_intent', $intent );
    }

    $headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',' ), '', $name ) . ' <' . $email . '>' );
    $sent = wp_mail( utsr_email(), '[Website] ' . $title, $body . "\n\nAlso saved in WP Admin → Leads.", $headers );
    if ( $lead_id && ! is_wp_error( $lead_id ) ) update_post_meta( $lead_id, 'utsr_emailed', $sent ? 'yes' : 'FAILED' );

    set_transient( $key, $count + 1, HOUR_IN_SECONDS );
    wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact' );
    exit;
}
add_action( 'admin_post_nopriv_utsr_lead', 'utsr_lead_handle' );
add_action( 'admin_post_utsr_lead', 'utsr_lead_handle' );
