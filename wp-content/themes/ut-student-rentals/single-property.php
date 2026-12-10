<?php
/**
 * Single property page: /property/<slug>/
 * Reads the meta keys the admin "Property Details" box saves, via utsr_property_data().
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
the_post();

$p         = utsr_property_data( get_the_ID() );
$tel       = utsr_phone_digits();
$has_price = utsr_has_price( $p['rent'] );
$badge     = utsr_badge_text( $p['status'], $p['available'] );

// Description without the photos (they are shown in the gallery).
$desc = apply_filters( 'the_content', get_the_content() );
$desc = preg_replace( '#<figure\b[^>]*>.*?</figure>#is', '', $desc );
$desc = preg_replace( '#<img\b[^>]*>#i', '', $desc );
$desc = preg_replace( '#<p>\s*(&nbsp;)?\s*</p>#i', '', $desc );

$total = count( $p['gallery'] );
$shown = $total >= 5 ? 5 : ( $total >= 3 ? 3 : $total );
?>

<main id="main" class="sp">
  <div class="wrap">

    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
      <?php echo utsr_icon( 'right', 14 ); ?>
      <a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">Properties</a>
      <?php echo utsr_icon( 'right', 14 ); ?>
      <span><?php echo esc_html( $p['title'] ); ?></span>
    </nav>

    <?php if ( $total ) : ?>
    <div class="gallery n<?php echo (int) $shown; ?>" data-gallery='<?php echo esc_attr( wp_json_encode( array_values( array_map( 'esc_url_raw', $p['gallery'] ) ) ) ); ?>'>
      <?php foreach ( array_slice( $p['gallery'], 0, $shown ) as $i => $src ) : ?>
        <button type="button" class="gallery-item" data-index="<?php echo (int) $i; ?>" aria-label="Open photo <?php echo (int) $i + 1; ?> of <?php echo (int) $total; ?>">
          <img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $p['title'] . ', photo ' . ( $i + 1 ) ); ?>" <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
          <?php if ( $i === $shown - 1 && $total > $shown ) : ?><span class="gallery-more">+<?php echo (int) ( $total - $shown ); ?> <?php echo ( $total - $shown ) === 1 ? 'photo' : 'photos'; ?></span><?php endif; ?>
        </button>
      <?php endforeach; ?>
      <?php if ( $total > 1 ) : ?><span class="gallery-count"><?php echo (int) $total; ?> photos</span><?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="sp-grid">
      <div class="sp-main">
        <span class="status status-<?php echo esc_attr( $p['status'] ); ?> status-inline"><?php echo esc_html( $badge ); ?></span>
        <h1 class="sp-title"><?php echo esc_html( $p['title'] ); ?></h1>
        <?php if ( $p['address'] ) : ?>
          <p class="sp-addr"><?php echo utsr_icon( 'pin', 18 ); ?> <?php echo esc_html( $p['address'] ); ?></p>
        <?php endif; ?>

        <ul class="sp-facts">
          <?php if ( $p['beds'] ) : ?><li><?php echo utsr_icon( 'bed', 22 ); ?><b><?php echo esc_html( $p['beds'] ); ?></b><span>Bedrooms</span></li><?php endif; ?>
          <?php if ( $p['baths'] ) : ?><li><?php echo utsr_icon( 'bath', 22 ); ?><b><?php echo esc_html( $p['baths'] ); ?></b><span>Bathrooms</span></li><?php endif; ?>
          <?php if ( $p['distance'] ) : ?><li><?php echo utsr_icon( 'walk', 22 ); ?><b><?php echo esc_html( $p['distance'] ); ?></b><span>To campus</span></li><?php endif; ?>
        </ul>

        <?php /* Unit split (upper/lower) is kept in WP Admin only and never shown publicly. */ ?>

        <?php if ( trim( wp_strip_all_tags( $desc ) ) !== '' ) : ?>
          <h2 class="sp-h2">About this property</h2>
          <div class="prose"><?php echo wp_kses_post( $desc ); ?></div>
        <?php endif; ?>

        <h2 class="sp-h2">What's included</h2>
        <ul class="ticks ticks-2">
          <?php foreach ( $p['amenities'] as $a ) : ?>
            <li><?php echo utsr_icon( 'check', 18 ); ?> <?php echo esc_html( $a ); ?></li>
          <?php endforeach; ?>
          <li><?php echo utsr_icon( 'check', 18 ); ?> Lawn mowing by landlord</li>
        </ul>
        <p class="sp-note">Tenants pay all utilities.</p>

        <?php if ( $p['address'] ) : ?>
          <h2 class="sp-h2">Location</h2>
          <div class="map">
            <iframe title="Map of <?php echo esc_attr( $p['address'] ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
              src="https://www.google.com/maps?q=<?php echo rawurlencode( $p['address'] ); ?>&amp;output=embed"></iframe>
          </div>
        <?php endif; ?>
      </div>

      <aside class="sp-side">
        <div class="book">
          <?php $slug = get_post_field( 'post_name', get_the_ID() ); ?>
          <?php if ( $p['status'] === 'rented' ) : ?>
            <p class="book-price book-price-ask">This property is leased</p>
            <p class="book-leased">Tell us your group size and we'll show you what's open.</p>
            <a class="btn btn-accent btn-block btn-lg" href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">See available properties</a>
            <div class="book-row">
              <a class="btn btn-line" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'phone', 18 ); ?> Call</a>
              <a class="btn btn-line" href="sms:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'message', 18 ); ?> Text</a>
            </div>
            <a class="book-apply" href="<?php echo esc_url( add_query_arg( array( 'intent' => 'question' ), home_url( '/' ) ) . '#contact' ); ?>">Ask about similar properties <?php echo utsr_icon( 'arrow', 14 ); ?></a>
          <?php else : ?>
            <?php $pr = utsr_price( $p['rent'], $p['beds'], $p['rent_bed'] ); if ( $pr ) : ?>
              <p class="book-price"><?php echo esc_html( $pr['total'] ); ?><small> / month</small></p>
              <p class="book-price-sub">Group lease for the whole property<?php echo $p['beds'] ? ' (' . esc_html( $p['beds'] ) . ' bedrooms)' : ''; ?>.<?php if ( $pr['per'] ) : ?> Works out to about <?php echo esc_html( $pr['per'] ); ?> per bedroom.<?php endif; ?> Tenants pay utilities.</p>
            <?php else : ?>
              <p class="book-price book-price-ask">Ask for current pricing</p>
            <?php endif; ?>
            <p class="book-avail"><?php echo utsr_icon( 'calendar', 16 ); ?> <?php echo esc_html( $badge ); ?></p>
            <a class="btn btn-accent btn-block btn-lg" href="<?php echo esc_url( add_query_arg( array( 'intent' => 'tour', 'property' => $slug ), home_url( '/' ) ) . '#contact' ); ?>">Book a tour</a>
            <div class="book-row">
              <a class="btn btn-line" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'phone', 18 ); ?> Call</a>
              <a class="btn btn-line" href="sms:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'message', 18 ); ?> Text</a>
            </div>
            <a class="book-apply" href="<?php echo esc_url( add_query_arg( array( 'intent' => 'apply', 'property' => $slug ), home_url( '/' ) ) . '#contact' ); ?>">Ready to apply? Start here <?php echo utsr_icon( 'arrow', 14 ); ?></a>
            <p class="book-note"><?php echo utsr_icon( 'video', 16 ); ?> Not in Toledo? Ask for a video walkthrough.</p>
          <?php endif; ?>
        </div>
      </aside>
    </div>

  </div>
</main>

<?php if ( $total ) : ?>
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photos" hidden>
  <button class="lb-btn lb-close" type="button" aria-label="Close"><?php echo utsr_icon( 'close', 26 ); ?></button>
  <button class="lb-btn lb-prev" type="button" aria-label="Previous photo"><?php echo utsr_icon( 'left', 28 ); ?></button>
  <img class="lb-img" id="lb-img" src="" alt="">
  <button class="lb-btn lb-next" type="button" aria-label="Next photo"><?php echo utsr_icon( 'right', 28 ); ?></button>
  <p class="lb-count" id="lb-count"></p>
</div>
<?php endif; ?>

<?php get_footer(); ?>
