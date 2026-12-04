<?php
/**
 * Single property page: /property/<slug>/
 *
 * Reads the same meta keys as the homepage cards (utsr_rent, utsr_available,
 * utsr_status, ...). The previous version called utsr_meta() and
 * utsr_badge_class(), which no longer exist, so every property URL crashed.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
the_post();

$p     = utsr_property_data( get_the_ID() );
$phone = utsr_phone();
$tel   = utsr_phone_digits();

// Description without the photos (they are shown in the gallery above it).
$desc = apply_filters( 'the_content', get_the_content() );
$desc = preg_replace( '#<figure\b[^>]*>.*?</figure>#is', '', $desc );
$desc = preg_replace( '#<img\b[^>]*>#i', '', $desc );
$desc = preg_replace( '#<p>\s*(&nbsp;)?\s*</p>#i', '', $desc );
?>

<main class="sp">

  <div class="sp-top">
    <a class="sp-back" href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">&larr; All properties</a>
  </div>

  <?php if ( ! empty( $p['gallery'] ) ) :
    // Grid layouts exist for 1, 2, 3 and 5 tiles; pick the largest that fits.
    $total = count( $p['gallery'] );
    $shown = $total >= 5 ? 5 : ( $total >= 3 ? 3 : $total );
  ?>
  <div class="sp-gallery n<?php echo (int) $shown; ?>">
    <?php foreach ( array_slice( $p['gallery'], 0, $shown ) as $i => $src ) : ?>
      <button type="button" class="sp-gi<?php echo $i === 0 ? ' main' : ''; ?>" onclick="openLightbox(<?php echo (int) $i; ?>)" aria-label="View photo <?php echo (int) $i + 1; ?>">
        <img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $p['title'] . ' photo ' . ( $i + 1 ) ); ?>" <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
        <?php if ( $i === $shown - 1 && $total > $shown ) : ?>
          <span class="sp-more">+<?php echo (int) ( $total - $shown ); ?> photos</span>
        <?php endif; ?>
      </button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="sp-grid">

    <div class="sp-main">
      <div class="pbadge sp-badge <?php echo esc_attr( $p['badge']['class'] ); ?>"><?php echo esc_html( utsr_badge_text( $p['status'], $p['available'] ) ); ?></div>
      <h1 class="sp-title"><?php echo esc_html( $p['title'] ); ?></h1>
      <?php if ( $p['address'] ) : ?>
        <div class="sp-addr"><?php echo esc_html( $p['address'] ); ?><?php if ( $p['distance'] ) echo ' &middot; <b>' . esc_html( $p['distance'] ) . '</b> from campus'; ?></div>
      <?php endif; ?>

      <?php if ( $p['rent'] ) : ?>
        <div class="mrb sp-rent"><div class="mrt"><?php echo esc_html( $p['rent'] ); ?></div></div>
      <?php endif; ?>

      <div class="mis">
        <div class="mip">Tenants pay all utilities</div>
        <div class="mip">Lawn mowing by landlord</div>
        <div class="mip">Parent/guardian co-signer required</div>
      </div>

      <div class="mfeats sp-feats">
        <?php if ( $p['beds'] ) : ?><div class="mf"><b>Bedrooms</b><?php echo esc_html( $p['beds'] ); ?></div><?php endif; ?>
        <?php if ( $p['baths'] ) : ?><div class="mf"><b>Bathrooms</b><?php echo esc_html( $p['baths'] ); ?></div><?php endif; ?>
        <?php if ( $p['available'] ) : ?><div class="mf"><b>Available</b><?php echo esc_html( $p['available'] ); ?></div><?php endif; ?>
        <div class="mf"><b>Type</b><?php echo $p['type'] === 'duplex' ? 'Duplex' : 'Single Unit House'; ?></div>
        <?php foreach ( $p['amenities'] as $a ) : ?>
          <div class="mf"><b>Feature</b><?php echo esc_html( $a ); ?></div>
        <?php endforeach; ?>
      </div>

      <?php if ( ! empty( $p['units'] ) ) : ?>
        <div class="mu-wrap">
          <div class="mu-label">Unit Breakdown</div>
          <div class="mus">
            <?php foreach ( $p['units'] as $u => $unit ) : ?>
              <div class="mub <?php echo esc_attr( $u ); ?>">
                <div class="mul"><?php echo esc_html( $unit['label'] ); ?></div>
                <p><b><?php echo esc_html( $unit['beds'] ); ?> Bed / <?php echo esc_html( $unit['baths'] ); ?> Bath</b><br><?php echo esc_html( $unit['rooms'] ); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if ( trim( wp_strip_all_tags( $desc ) ) !== '' ) : ?>
        <h2 class="sp-h2">About this property</h2>
        <div class="sp-desc"><?php echo wp_kses_post( $desc ); ?></div>
      <?php endif; ?>

      <?php if ( $p['address'] ) : ?>
        <h2 class="sp-h2">Location</h2>
        <div class="sp-map">
          <iframe title="Map of <?php echo esc_attr( $p['address'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q=<?php echo rawurlencode( $p['address'] ); ?>&amp;output=embed"></iframe>
        </div>
      <?php endif; ?>
    </div>

    <aside class="sp-side">
      <div class="sp-card">
        <div class="sp-card-rent"><?php echo esc_html( $p['rent'] ?: 'Contact for pricing' ); ?></div>
        <div class="sp-card-sub"><?php echo esc_html( utsr_badge_text( $p['status'], $p['available'] ) ); ?></div>
        <a class="btn-primary sp-btn" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Book a tour / Apply</a>
        <a class="sp-btn sp-btn-2" href="tel:<?php echo esc_attr( $tel ); ?>">Call <?php echo esc_html( $phone ); ?></a>
        <a class="sp-btn sp-btn-2" href="sms:<?php echo esc_attr( $tel ); ?>">Text us</a>
        <p class="sp-note">Evenings and weekends work. Video tours available if you can't come in person.</p>
      </div>
    </aside>

  </div>
</main>

<?php if ( ! empty( $p['gallery'] ) ) : ?>
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
  <button class="lb-close" onclick="closeLightbox()" aria-label="Close">&#10005;</button>
  <button class="lb-prev" onclick="lbMove(-1)" aria-label="Previous photo">&#8592;</button>
  <img class="lb-img" id="lb-img" src="" alt="">
  <button class="lb-next" onclick="lbMove(1)" aria-label="Next photo">&#8594;</button>
  <div class="lb-count" id="lb-count"></div>
</div>
<script>window.utsrGallery = <?php echo wp_json_encode( array_values( array_map( 'esc_url_raw', $p['gallery'] ) ) ); ?>;</script>
<?php endif; ?>

<?php get_footer(); ?>
