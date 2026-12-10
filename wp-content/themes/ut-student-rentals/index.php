<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$listings  = utsr_listings();
$hero_img  = utsr_hero_photo();
$headline  = get_theme_mod( 'utsr_hero_headline', utsr_hero_defaults( 'headline' ) );
$subhead   = get_theme_mod( 'utsr_hero_subhead',  utsr_hero_defaults( 'subhead' ) );
$nbh_image = utsr_second_photo( $hero_img );
$tel       = utsr_phone_digits();

$sizes = array( 'small' => 0, 'medium' => 0, 'large' => 0 );
foreach ( $listings as $p ) {
    $g = utsr_size_group( get_post_meta( $p->ID, 'utsr_bedrooms', true ) );
    if ( $g ) $sizes[ $g ]++;
}
?>

<main id="main">

<!-- HERO -->
<section class="hero">
  <?php if ( $hero_img ) : ?><img class="hero-img" src="<?php echo esc_url( $hero_img ); ?>" alt="" fetchpriority="high"><?php endif; ?>
  <div class="hero-shade" aria-hidden="true"></div>
  <div class="wrap hero-in">
    <p class="eyebrow eyebrow-light">Next to UT main campus</p>
    <h1><?php echo esc_html( $headline ); ?></h1>
    <p class="hero-sub"><?php echo esc_html( $subhead ); ?></p>
    <div class="hero-ctas">
      <a href="#properties" class="btn btn-accent btn-lg">See available properties</a>
      <a href="#contact" class="btn btn-ghost btn-lg">Book a tour</a>
    </div>
    <ul class="hero-proof">
      <li><?php echo utsr_icon( 'bed', 18 ); ?> 2&ndash;7 bedrooms</li>
      <li><?php echo utsr_icon( 'walk', 18 ); ?> Walk to class</li>
      <li><?php echo utsr_icon( 'calendar', 18 ); ?> Spring 2027 &amp; 2027&ndash;28</li>
    </ul>
  </div>
</section>

<!-- LISTINGS -->
<section id="properties" class="section">
  <div class="wrap">
    <div class="section-head split">
      <div>
        <p class="eyebrow">Available properties</p>
        <h2>Find a property for your group</h2>
        <p class="lede">Your group gets the whole place, not a room in a complex. Tap a property for photos, details and a map.</p>
      </div>
      <div class="filters" role="group" aria-label="Filter properties">
        <div class="chips" id="size-chips">
          <button type="button" class="chip-btn is-active" data-size="">All</button>
          <button type="button" class="chip-btn" data-size="small" aria-controls="small-panel">2&ndash;3 bed</button>
          <?php if ( $sizes['medium'] ) : ?><button type="button" class="chip-btn" data-size="medium">4&ndash;5 bed</button><?php endif; ?>
          <?php if ( $sizes['large'] ) : ?><button type="button" class="chip-btn" data-size="large">6&ndash;7 bed</button><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="small-panel" id="small-panel" hidden>
      <div>
        <h3>Smaller group? We have 2 and 3 bedroom options.</h3>
        <p>They aren't listed online. Tell us about your group and we'll send you what's open and set up a tour.</p>
      </div>
      <div class="small-panel-cta">
        <a class="btn btn-accent" href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'group' => '2' ), home_url( '/' ) ) . '#contact' ); ?>">Group of 2</a>
        <a class="btn btn-accent" href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'group' => '3' ), home_url( '/' ) ) . '#contact' ); ?>">Group of 3</a>
      </div>
    </div>

    <?php if ( $listings ) : ?>
    <div class="cards" id="cards">
      <?php foreach ( $listings as $post ) :
        $d    = utsr_property_data( $post->ID );
        $img  = utsr_card_image( $post->ID );
        $size = utsr_size_group( $d['beds'] );
      ?>
      <a class="card" href="<?php echo esc_url( $d['link'] ); ?>"
         data-size="<?php echo esc_attr( $size ); ?>">
        <div class="card-media">
          <?php if ( $img ) : ?>
            <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $d['title'] ); ?>" loading="lazy">
          <?php else : ?>
            <div class="card-noimg"><?php echo utsr_icon( 'home', 40 ); ?></div>
          <?php endif; ?>
          <span class="status status-<?php echo esc_attr( $d['status'] ); ?>"><?php echo esc_html( utsr_badge_text( $d['status'], $d['available'] ) ); ?></span>
        </div>
        <div class="card-body">
          <h3 class="card-title"><?php echo esc_html( $d['title'] ); ?></h3>
          <?php if ( $d['address'] ) : ?><p class="card-addr"><?php echo esc_html( $d['address'] ); ?></p><?php endif; ?>
          <ul class="facts">
            <?php if ( $d['beds'] ) : ?><li><?php echo utsr_icon( 'bed', 18 ); ?> <?php echo esc_html( $d['beds'] ); ?> bed</li><?php endif; ?>
            <?php if ( $d['baths'] ) : ?><li><?php echo utsr_icon( 'bath', 18 ); ?> <?php echo esc_html( $d['baths'] ); ?> bath</li><?php endif; ?>
            <?php if ( $d['distance'] ) : ?><li><?php echo utsr_icon( 'walk', 18 ); ?> <?php echo esc_html( $d['distance'] ); ?></li><?php endif; ?>
          </ul>
          <div class="card-foot">
            <?php $pr = utsr_price( $d['rent'], $d['beds'], $d['rent_bed'] ); if ( $pr ) : ?>
              <span class="price"><b><span class="approx" title="About">&asymp;</span><?php echo esc_html( $pr['per'] ); ?><sup>*</sup></b><small> / bedroom</small><span class="price-per">*<?php echo esc_html( $pr['total'] ); ?>/month for a group of <?php echo (int) $d['beds']; ?> students &middot; plus utilities</span></span>
            <?php else : ?>
              <span class="price price-ask">Ask for pricing</span>
            <?php endif; ?>
            <span class="card-link">View property <?php echo utsr_icon( 'arrow', 16 ); ?></span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="cards-empty" id="cards-empty" hidden>No properties of that size are listed right now. <button type="button" class="link-btn" id="clear-filters">Show all properties</button></p>
    <?php else : ?>
      <p class="cards-empty">New listings are on the way. <a href="#contact">Tell us what you're looking for</a> and we'll reach out first.</p>
    <?php endif; ?>

    <div class="callout" id="props-callout">
      <div>
        <h3>Need a smaller place, a semester lease, or roommates?</h3>
        <p>Tell us your group size, budget and move-in month. We'll match you with what fits, including properties that open up later.</p>
      </div>
      <a href="#contact" class="btn btn-dark">Tell us what you need</a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section section-tint" id="why">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Why students rent with us</p>
      <h2>Well-kept properties, a landlord who picks up</h2>
    </div>
    <div class="features">
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'walk', 24 ); ?></span><h3>Blocks from campus</h3><p>Every property is a short walk from UT main campus. No parking passes, no shuttle.</p></div>
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'users', 24 ); ?></span><h3>Made for groups</h3><p>2 to 7 bedrooms, so you live with your own friends and split the rent.</p></div>
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'message', 24 ); ?></span><h3>Quick answers</h3><p>Call or text and talk to a real person, not a call center.</p></div>
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'wrench', 24 ); ?></span><h3>Fast maintenance</h3><p>When something breaks, tell us and we get it fixed quickly.</p></div>
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'leaf', 24 ); ?></span><h3>Lawn care included</h3><p>We handle the mowing. You handle your classes.</p></div>
      <div class="feature"><span class="feature-ic"><?php echo utsr_icon( 'doc', 24 ); ?></span><h3>Straightforward leases</h3><p>Clear terms and no hidden fees.</p></div>
    </div>
  </div>
</section>

<!-- LEASE OPTIONS -->
<section class="section" id="leases">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Lease options</p>
      <h2>Move in when it works for you</h2>
      <p class="lede">Ask about current rates and dates for any property.</p>
    </div>
    <div class="leases">
      <div class="lease">
        <span class="lease-tag">Starting January</span>
        <h3>Spring 2027</h3>
        <p>Move in for the spring semester. Ideal for transfers, January starts and grad students.</p>
        <ul class="ticks">
          <li><?php echo utsr_icon( 'check', 18 ); ?> Properties ready for January move-in</li>
          <li><?php echo utsr_icon( 'check', 18 ); ?> Ask about staying through 2027&ndash;28</li>
        </ul>
        <a href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'movein' => '2027-01' ), home_url( '/' ) ) . '#contact' ); ?>" class="btn btn-dark btn-block">Ask about Spring</a>
      </div>
      <div class="lease lease-featured">
        <span class="lease-tag">Most popular</span>
        <h3>2027&ndash;28 school year</h3>
        <p>A full-year lease for your group. The best choice of properties goes to groups who sign early.</p>
        <ul class="ticks">
          <li><?php echo utsr_icon( 'check', 18 ); ?> Pick your property before it's gone</li>
          <li><?php echo utsr_icon( 'check', 18 ); ?> Current tenants get first chance to renew</li>
        </ul>
        <a href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'movein' => '2027-08', 'lease' => 'full' ), home_url( '/' ) ) . '#contact' ); ?>" class="btn btn-accent btn-block">Reserve a tour</a>
      </div>
      <div class="lease">
        <span class="lease-tag">Flexible</span>
        <h3>Semester &amp; 6-month</h3>
        <p>Shorter terms on select properties for students who only need one semester.</p>
        <ul class="ticks">
          <li><?php echo utsr_icon( 'check', 18 ); ?> Limited availability</li>
          <li><?php echo utsr_icon( 'check', 18 ); ?> Tell us your exact dates</li>
        </ul>
        <a href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'lease' => 'semester' ), home_url( '/' ) ) . '#contact' ); ?>" class="btn btn-dark btn-block">Check availability</a>
      </div>
    </div>
  </div>
</section>

<!-- NEIGHBORHOOD -->
<section class="nbh<?php echo $nbh_image ? '' : ' nbh-noimg'; ?>" id="neighborhood">
  <?php if ( $nbh_image ) : ?>
  <div class="nbh-media"><img src="<?php echo esc_url( $nbh_image ); ?>" alt="" loading="lazy"></div>
  <?php endif; ?>
  <div class="nbh-copy">
    <p class="eyebrow eyebrow-light">The location</p>
    <h2>Right next to campus</h2>
    <p>Our properties sit on quiet residential streets directly next to the University of Toledo main campus.</p>
    <p>Class, food and shops are all within walking distance, so you can leave the car at home.</p>
    <ul class="nbh-list">
      <li><?php echo utsr_icon( 'walk', 18 ); ?> Walk to class</li>
      <li><?php echo utsr_icon( 'home', 18 ); ?> Quiet residential streets</li>
      <li><?php echo utsr_icon( 'pin', 18 ); ?> Close to food and shops</li>
    </ul>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" id="how">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">How it works</p>
      <h2>From first tour to move-in</h2>
    </div>
    <ol class="steps">
      <li><span class="step-n">1</span><h3>Pick a few properties</h3><p>Browse the listings and filter by group size.</p></li>
      <li><span class="step-n">2</span><h3>Book a tour</h3><p><a href="tel:<?php echo esc_attr( $tel ); ?>">Call</a>, <a href="sms:<?php echo esc_attr( $tel ); ?>">text</a> or <a href="#contact">use the form</a>. Evenings and weekends work.</p></li>
      <li><span class="step-n">3</span><h3>Apply as a group</h3><p>Each person in your group fills out one short application.</p></li>
      <li><span class="step-n">4</span><h3>Sign and move in</h3><p>Sign the lease, pick up your keys, and settle in.</p></li>
    </ol>
  </div>
</section>

<!-- FAQ -->
<section class="section section-tint" id="faq">
  <div class="wrap narrow">
    <div class="section-head center">
      <p class="eyebrow">Questions</p>
      <h2>Good to know before you tour</h2>
    </div>
    <div class="faq">
      <details><summary>What's included in the rent?</summary><p>Tenants pay all utilities. We take care of lawn mowing. Each listing shows what's included, such as laundry, parking and air conditioning.</p></details>
      <details><summary>Can I rent for just one semester?</summary><p>On select properties, yes. Semester and 6-month leases depend on availability, so send us your dates and we'll tell you what fits.</p></details>
      <details><summary>How big are the properties?</summary><p>Our properties have 2 to 7 bedrooms, so groups of almost any size can live together.</p></details>
      <details><summary>I'm not in Toledo yet. Can I still see a property?</summary><p>Yes. Ask us for a live video walkthrough and we'll schedule one.</p></details>
      <details><summary>Are you part of the University of Toledo?</summary><p>No. <?php bloginfo( 'name' ); ?> is an independent, privately owned landlord. We are not affiliated with or endorsed by the University of Toledo.</p></details>
    </div>
  </div>
</section>

<!-- CONTACT / APPLY -->
<section class="section" id="contact">
  <div class="wrap">
    <div class="contact">
      <div class="contact-info">
        <p class="eyebrow">Tours &amp; applications</p>
        <h2>Let's find the right property</h2>
        <p class="lede">Tell us a little about your group and we'll reply within 24 hours with available properties and tour times. For the fastest answer, call or text.</p>
        <ul class="contact-list">
          <li><span class="feature-ic"><?php echo utsr_icon( 'phone', 22 ); ?></span><div><b>Call or text</b><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( utsr_phone() ); ?></a><span>7 days a week</span></div></li>
          <li><span class="feature-ic"><?php echo utsr_icon( 'mail', 22 ); ?></span><div><b>Email</b><a href="mailto:<?php echo esc_attr( utsr_email() ); ?>"><?php echo esc_html( utsr_email() ); ?></a><span>Replies within 24 hours</span></div></li>
          <li><span class="feature-ic"><?php echo utsr_icon( 'pin', 22 ); ?></span><div><b>Where</b><span><?php echo esc_html( utsr_area() ); ?></span></div></li>
        </ul>
      </div>
      <div class="form-card">
        <?php if ( get_theme_mod( 'utsr_form_mode', 'quick' ) === 'forminator' ) : ?>
          <h3>Start your application</h3>
          <p class="form-note">Fields marked * are required.</p>
          <?php echo do_shortcode( '[forminator_form id="70"]' ); ?>
        <?php else : ?>
          <?php if ( ! isset( $_GET['sent'] ) ) : ?>
            <h3>Request a tour or apply</h3>
            <p class="form-note">Takes about 30 seconds. Only name, phone and email are required.</p>
          <?php endif; ?>
          <?php utsr_lead_form(); ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>
