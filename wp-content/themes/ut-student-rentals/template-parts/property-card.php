<?php
/**
 * Template Part: Property Card
 * Used in the main loop to display each property post.
 */

$price        = utsr_meta( 'utsr_price' );
$bedrooms     = utsr_meta( 'utsr_bedrooms' );
$bathrooms    = utsr_meta( 'utsr_bathrooms' );
$address      = utsr_meta( 'utsr_address' );
$distance     = utsr_meta( 'utsr_distance' );
$availability = utsr_meta( 'utsr_availability' );
$badge_type   = utsr_meta( 'utsr_badge_type' );
$amenities    = utsr_meta( 'utsr_amenities' );
$pets         = utsr_meta( 'utsr_pets' );
$laundry      = utsr_meta( 'utsr_laundry' );
$parking      = utsr_meta( 'utsr_parking' );
$sqft         = utsr_meta( 'utsr_sqft' );
$lease_terms  = utsr_meta( 'utsr_lease_terms' );

$badge_class = utsr_badge_class( $badge_type );
$post_id     = get_the_ID();

// Build amenity tags
$amenity_tags = [];
if ( $bedrooms )  $amenity_tags[] = "🛏 {$bedrooms} Bed";
if ( $bathrooms ) $amenity_tags[] = "🚿 {$bathrooms} Bath";
if ( $amenities ) {
    foreach ( explode( ',', $amenities ) as $a ) {
        $amenity_tags[] = trim( $a );
    }
}
?>

<article class="property-card" onclick="utsr_openModal(<?php echo $post_id; ?>)"
  data-id="<?php echo esc_attr( $post_id ); ?>"
  data-title="<?php echo esc_attr( get_the_title() ); ?>"
  data-price="<?php echo esc_attr( '$' . $price . ' / mo per room' ); ?>"
  data-desc="<?php echo esc_attr( get_the_excerpt() ?: get_the_content() ); ?>"
  data-beds="<?php echo esc_attr( $bedrooms ); ?>"
  data-baths="<?php echo esc_attr( $bathrooms ); ?>"
  data-sqft="<?php echo esc_attr( $sqft ); ?>"
  data-lease="<?php echo esc_attr( $lease_terms ); ?>"
  data-parking="<?php echo esc_attr( $parking ); ?>"
  data-laundry="<?php echo esc_attr( $laundry ); ?>"
  data-pets="<?php echo esc_attr( $pets ); ?>"
  role="button"
  tabindex="0"
  aria-label="View details for <?php the_title_attribute(); ?>">

  <div class="property-img">
    <?php if ( has_post_thumbnail() ) : ?>
      <?php the_post_thumbnail( 'medium_large', [ 'class' => 'property-img-bg', 'style' => 'width:100%;height:100%;object-fit:cover;' ] ); ?>
    <?php else : ?>
      <div class="property-img-bg house-<?php echo ( ( $post_id % 6 ) + 1 ); ?> house-inner">🏡</div>
    <?php endif; ?>

    <?php if ( $availability ) : ?>
      <div class="property-badge <?php echo esc_attr( $badge_class ); ?>">
        <?php echo esc_html( $availability ); ?>
      </div>
    <?php endif; ?>

    <button class="property-fav" onclick="event.stopPropagation(); this.textContent = this.textContent === '♡' ? '♥' : '♡';" aria-label="Save property">♡</button>
  </div>

  <div class="property-body">
    <div class="property-price">
      $<?php echo esc_html( $price ); ?> <span>/ mo per room</span>
    </div>
    <div class="property-name"><?php the_title(); ?></div>
    <?php if ( $address ) : ?>
      <div class="property-addr">📍 <?php echo esc_html( $address ); ?></div>
    <?php endif; ?>

    <?php if ( ! empty( $amenity_tags ) ) : ?>
      <div class="property-tags">
        <?php foreach ( array_slice( $amenity_tags, 0, 4 ) as $tag ) : ?>
          <span class="tag"><?php echo esc_html( $tag ); ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="property-footer">
      <?php if ( $distance ) : ?>
        <div class="property-dist">🚶 <strong><?php echo esc_html( $distance ); ?></strong> to Main Campus</div>
      <?php endif; ?>
      <span class="btn-sm">View Details</span>
    </div>
  </div>

</article>
