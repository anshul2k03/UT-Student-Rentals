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
        'lease' => array(
            'full'     => 'Full school year',
            'semester' => 'Semester / 6 months',
            'unsure'   => 'Not sure yet',
        ),
        'year' => array(
            'freshman'  => 'Freshman',
            'sophomore' => 'Sophomore',
            'junior'    => 'Junior',
            'senior'    => 'Senior',
            'grad'      => 'Grad student',
            'other'     => 'Other',
        ),
        'avail' => array(
            'weekday-day' => 'Weekday daytime',
            'weekday-eve' => 'Weekday evenings',
            'weekend'     => 'Weekends',
        ),
        'title' => array(
            'tour'     => 'Tour request',
            'apply'    => 'Application request',
            'question' => 'Question',
        ),
        'group' => array(
            '1' => 'Just me', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7+',
        ),
    );
    return $c[ $key ];
}

/** Move-in months: this month through the next 13, as 'YYYY-MM' => 'January 2027'. */
function utsr_lead_months() {
    $out = array();
    $y = (int) current_time( 'Y' ); $m = (int) current_time( 'n' );
    for ( $i = 0; $i < 14; $i++ ) {
        $ts = mktime( 0, 0, 0, $m + $i, 1, $y );
        $out[ date( 'Y-m', $ts ) ] = date( 'F Y', $ts );
    }
    return $out;
}

/** Older links used term names; map them to a month / lease length. */
function utsr_lead_legacy( $movein ) {
    $map = array( 'spring-2027' => array( '2027-01', '' ), '2027-28' => array( '2027-08', 'full' ), 'semester' => array( '', 'semester' ) );
    return isset( $map[ $movein ] ) ? $map[ $movein ] : array( $movein, '' );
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
        'utsr_lease'     => 'Lease',
        'utsr_year'      => 'Year',
        'utsr_group'     => 'Group',
        'utsr_avail'     => 'Tour times',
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
    $pre_lease  = isset( $_GET['lease'] )    ? sanitize_key( wp_unslash( $_GET['lease'] ) )      : '';
    list( $pre_movein, $legacy_lease ) = utsr_lead_legacy( $pre_movein );
    if ( ! $pre_lease ) $pre_lease = $legacy_lease;
    $pre_group  = isset( $_GET['group'] )    ? sanitize_key( wp_unslash( $_GET['group'] ) )      : '';
    $pre_intent = isset( $_GET['intent'] )   ? sanitize_key( wp_unslash( $_GET['intent'] ) )     : 'tour';
    if ( ! isset( utsr_lead_choices( 'intent' )[ $pre_intent ] ) ) $pre_intent = 'tour';

    if ( isset( $_GET['sent'] ) ) {
        $tel  = utsr_phone_digits();
        $kind = sanitize_key( wp_unslash( $_GET['sent'] ) );
        $next = array(
            'tour'     => 'We&#8217;ll get back to you within 24 hours with a tour time that works for your whole group.',
            'apply'    => 'We&#8217;ll email you our rental application within 24 hours. Each person in your group fills one out.',
            'question' => 'We&#8217;ll answer your question within 24 hours, usually much sooner.',
        );
        $msg = isset( $next[ $kind ] ) ? $next[ $kind ] : 'We&#8217;ll get back to you within 24 hours, usually much sooner.';
        echo '<div class="lead-done" role="status">'
           . '<span class="lead-done-ic">' . utsr_icon( 'check', 28 ) . '</span>'
           . '<h3>Thanks, we got it.</h3>'
           . '<p>' . $msg . ' Need an answer now? Call or text <a href="tel:' . esc_attr( $tel ) . '">' . esc_html( utsr_phone() ) . '</a>.</p>'
           . '<a class="link-btn" href="' . esc_url( home_url( '/#contact' ) ) . '">Send another request</a>'
           . '</div>';
        return;
    }

    $error = isset( $_GET['lead_error'] ) ? sanitize_key( wp_unslash( $_GET['lead_error'] ) ) : '';
    // Which blocks show for each choice. Without JavaScript everything stays visible.
    $show = function ( $for ) use ( $pre_intent ) {
        return in_array( $pre_intent, explode( ' ', $for ), true ) ? '' : ' hidden';
    };
    $msg = array(
        'tour'     => array( 'Anything else? <em>Optional</em>', 'Specific days or times, roommates you still need...' ),
        'apply'    => array( 'Anything else? <em>Optional</em>', 'Names of your roommates, questions about the lease...' ),
        'question' => array( 'Your question', 'Ask us anything about our properties, leases or availability' ),
    );
    $btn = array( 'tour' => 'Request a tour', 'apply' => 'Email me the application', 'question' => 'Send question' );
    ?>
    <form class="lead" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate
          data-btn='<?php echo esc_attr( wp_json_encode( $btn ) ); ?>' data-msg='<?php echo esc_attr( wp_json_encode( $msg ) ); ?>'>
      <input type="hidden" name="action" value="utsr_lead">
      <input type="hidden" name="ts" value="<?php echo (int) time(); ?>">
      <input type="hidden" name="src" value="" data-lead-src>
      <div class="lead-hp" aria-hidden="true">
        <label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label>
      </div>

      <?php if ( $error ) : ?>
        <p class="lead-error" role="alert"><?php echo $error === 'question' ? 'Please type your question, then send again.' : 'Please check your name, phone number and email, then send again.'; ?></p>
      <?php endif; ?>

      <fieldset class="lead-intent">
        <legend>I'd like to</legend>
        <div class="seg">
          <?php foreach ( utsr_lead_choices( 'intent' ) as $v => $label ) : ?>
            <label><input type="radio" name="intent" value="<?php echo esc_attr( $v ); ?>" <?php checked( $pre_intent, $v ); ?>><span><?php echo esc_html( $label ); ?></span></label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <p class="lead-hint" data-for="apply"<?php echo $show( 'apply' ); ?>><?php echo utsr_icon( 'doc', 18 ); ?> <span>We&#8217;ll email you our rental application (PDF). Each person in your group fills one out. Haven&#8217;t seen the property yet? Choose <b>Book a tour</b> first.</span></p>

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
        <label class="fld" data-for="tour apply"<?php echo $show( 'tour apply' ); ?>>
          <span>Group size</span>
          <select name="group">
            <option value="">Select</option>
            <?php foreach ( utsr_lead_choices( 'group' ) as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $pre_group, (string) $v ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="fld" data-for="tour apply"<?php echo $show( 'tour apply' ); ?>>
          <span>Year in school</span>
          <select name="year">
            <option value="">Select</option>
            <?php foreach ( utsr_lead_choices( 'year' ) as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>"><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="fld" data-for="tour apply"<?php echo $show( 'tour apply' ); ?>>
          <span>Move-in date</span>
          <select name="movein">
            <option value="">Select month</option>
            <?php foreach ( utsr_lead_months() as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $pre_movein, $v ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
            <option value="unsure" <?php selected( $pre_movein, 'unsure' ); ?>>Not sure yet</option>
          </select>
        </label>
        <label class="fld" data-for="tour apply"<?php echo $show( 'tour apply' ); ?>>
          <span>Lease length</span>
          <select name="lease">
            <option value="">Select</option>
            <?php foreach ( utsr_lead_choices( 'lease' ) as $v => $label ) : ?>
              <option value="<?php echo esc_attr( $v ); ?>" <?php selected( $pre_lease, $v ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <p class="lead-small fld-full" data-lead-small <?php echo ( $pre_intent !== 'question' && in_array( $pre_group, array( '1', '2', '3' ), true ) ) ? '' : 'hidden'; ?>>
          <?php echo utsr_icon( 'users', 18 ); ?> We have options for smaller groups that aren&#8217;t listed online. We&#8217;ll send them to you.
        </p>
        <fieldset class="fld fld-full lead-avail" data-for="tour"<?php echo $show( 'tour' ); ?>>
          <legend>When can your whole group tour? <em>Pick all that work</em></legend>
          <div class="pills">
            <?php foreach ( utsr_lead_choices( 'avail' ) as $v => $label ) : ?>
              <label><input type="checkbox" name="avail[]" value="<?php echo esc_attr( $v ); ?>"><span><?php echo esc_html( $label ); ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <label class="fld fld-full">
          <span data-msg-label><?php echo wp_kses( $msg[ $pre_intent ][0], array( 'em' => array() ) ); ?></span>
          <textarea name="message" rows="3" maxlength="1000" placeholder="<?php echo esc_attr( $msg[ $pre_intent ][1] ); ?>"<?php echo $pre_intent === 'question' ? ' required' : ''; ?>></textarea>
        </label>
      </div>

      <button type="submit" class="btn btn-accent btn-lg btn-block lead-submit"><?php echo esc_html( $btn[ $pre_intent ] ); ?></button>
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

    $titles  = utsr_lead_choices( 'title' );
    $avails  = utsr_lead_choices( 'avail' );
    $intents = utsr_lead_choices( 'intent' );
    $leases  = utsr_lead_choices( 'lease' );
    $years   = utsr_lead_choices( 'year' );
    $months  = utsr_lead_months();
    $groups  = utsr_lead_choices( 'group' );

    $name    = sanitize_text_field( $p['name'] ?? '' );
    $phone   = sanitize_text_field( $p['phone'] ?? '' );
    $email   = sanitize_email( $p['email'] ?? '' );
    $intent  = sanitize_key( $p['intent'] ?? 'tour' );
    $movein  = sanitize_key( $p['movein'] ?? '' );
    $lease   = sanitize_key( $p['lease'] ?? '' );
    $year    = sanitize_key( $p['year'] ?? '' );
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
    if ( $intent === 'question' && $message === '' ) {
        wp_safe_redirect( add_query_arg( array( 'intent' => 'question', 'lead_error' => 'question' ), $back ) . '#contact' );
        exit;
    }
    $avail = array();
    if ( $intent === 'tour' && ! empty( $p['avail'] ) && is_array( $p['avail'] ) ) {
        foreach ( $p['avail'] as $a ) { $a = sanitize_key( $a ); if ( isset( $avails[ $a ] ) ) $avail[] = $avails[ $a ]; }
    }
    if ( $intent === 'question' ) { $group = ''; $movein = ''; $lease = ''; $year = ''; }

    $property = 'Not sure yet';
    if ( $slug ) {
        $post = get_page_by_path( $slug, OBJECT, 'property' );
        if ( $post ) $property = get_the_title( $post );
    }
    $movein_l = isset( $months[ $movein ] ) ? $months[ $movein ] : ( preg_match( '/^\d{4}-\d{2}$/', $movein ) ? $movein : ( $movein === 'unsure' ? 'Not sure yet' : 'Not given' ) );
    $lease_l  = isset( $leases[ $lease ] ) ? $leases[ $lease ] : 'Not given';
    $year_l   = isset( $years[ $year ] ) ? $years[ $year ] : 'Not given';
    $group_l  = isset( $groups[ $group ] ) ? $groups[ $group ] : 'Not given';

    $title = $titles[ $intent ] . ': ' . $name . ' (' . $property . ')';
    $todo  = array(
        'tour'     => 'Reply with a tour time for the whole group.',
        'apply'    => 'Email them the rental application (PDF).',
        'question' => 'Answer their question.',
    );
    $lines = array(
        'Request:   ' . $titles[ $intent ],
        'To do:     ' . $todo[ $intent ],
        'Name:      ' . $name,
        'Phone:     ' . $phone,
        'Email:     ' . $email,
        'Property:  ' . $property,
        'Group:     ' . $group_l,
        'Year:      ' . $year_l,
        'Move-in:   ' . $movein_l,
        'Lease:     ' . $lease_l,
    );
    if ( $intent === 'tour' ) $lines[] = 'Tour times: ' . ( $avail ? implode( ', ', $avail ) : 'Not given' );
    array_push( $lines,
        '',
        'Message:',
        $message !== '' ? $message : '(none)',
        '',
        'Page: ' . $from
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
        update_post_meta( $lead_id, 'utsr_lease', $lease_l );
        update_post_meta( $lead_id, 'utsr_year', $year_l );
        update_post_meta( $lead_id, 'utsr_avail', implode( ', ', $avail ) );
    }

    $headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',' ), '', $name ) . ' <' . $email . '>' );
    $sent = wp_mail( utsr_email(), '[Website] ' . $title, $body . "\n\nAlso saved in WP Admin → Leads.", $headers );
    if ( $lead_id && ! is_wp_error( $lead_id ) ) update_post_meta( $lead_id, 'utsr_emailed', $sent ? 'yes' : 'FAILED' );

    set_transient( $key, $count + 1, HOUR_IN_SECONDS );
    wp_safe_redirect( add_query_arg( 'sent', $intent, $back ) . '#contact' );
    exit;
}
add_action( 'admin_post_nopriv_utsr_lead', 'utsr_lead_handle' );
add_action( 'admin_post_utsr_lead', 'utsr_lead_handle' );
