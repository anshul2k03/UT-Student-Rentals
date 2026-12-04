<?php get_header(); the_post(); ?>

<?php
$price       = utsr_meta( 'utsr_price' );
$bedrooms    = utsr_meta( 'utsr_bedrooms' );
$bathrooms   = utsr_meta( 'utsr_bathrooms' );
$sqft        = utsr_meta( 'utsr_sqft' );
$address     = utsr_meta( 'utsr_address' );
$distance    = utsr_meta( 'utsr_distance' );
$lease_terms = utsr_meta( 'utsr_lease_terms' );
$parking     = utsr_meta( 'utsr_parking' );
$laundry     = utsr_meta( 'utsr_laundry' );
$pets        = utsr_meta( 'utsr_pets' );
$availability= utsr_meta( 'utsr_availability' );
$badge_type  = utsr_meta( 'utsr_badge_type' );
$badge_class = utsr_badge_class( $badge_type );
?>

<div style="padding-top:70px;">

  <!-- Hero Image -->
  <div style="height:420px;overflow:hidden;position:relative;background:linear-gradient(135deg,var(--ut-blue),var(--ut-blue-mid));">
    <?php if ( has_post_thumbnail() ) : ?>
      <?php the_post_thumbnail( 'full', [ 'style' => 'width:100%;height:100%;object-fit:cover;opacity:0.7;' ] ); ?>
    <?php else : ?>
      <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:120px;">🏡</div>
    <?php endif; ?>
    <div style="position:absolute;bottom:32px;left:5%;">
      <?php if ( $availability ) : ?>
        <span class="property-badge <?php echo esc_attr( $badge_class ); ?>" style="font-size:14px;padding:8px 18px;"><?php echo esc_html( $availability ); ?></span>
      <?php endif; ?>
    </div>
  </div>

  <!-- Property Detail Body -->
  <div style="max-width:1100px;margin:0 auto;padding:48px 5%;display:grid;grid-template-columns:1fr 360px;gap:48px;">

    <!-- Left: Details -->
    <div>
      <div style="font-size:13px;color:var(--gray-mid);margin-bottom:8px;">
        📍 <?php echo esc_html( $address ); ?>
        <?php if ( $distance ) : ?> · 🚶 <?php echo esc_html( $distance ); ?> to campus<?php endif; ?>
      </div>
      <h1 style="font-family:'Playfair Display',serif;font-size:clamp(28px,4vw,44px);color:var(--ut-blue);margin-bottom:16px;"><?php the_title(); ?></h1>

      <div style="display:flex;gap:24px;margin-bottom:32px;flex-wrap:wrap;">
        <?php if ( $price ) : ?>
          <div>
            <span style="font-family:'Playfair Display',serif;font-size:32px;font-weight:900;color:var(--ut-blue);">$<?php echo esc_html( $price ); ?></span>
            <span style="color:var(--gray-mid);font-size:14px;"> / mo per room</span>
          </div>
        <?php endif; ?>
      </div>

      <!-- Specs Grid -->
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:36px;">
        <?php
        $specs = [
          ['🛏','Bedrooms', $bedrooms],
          ['🚿','Bathrooms', $bathrooms],
          ['📐','Square Feet', $sqft ? $sqft . ' sqft' : null],
          ['📋','Lease Terms', $lease_terms],
          ['🅿️','Parking', $parking],
          ['🧺','Laundry', $laundry],
          ['🐾','Pets', $pets],
          ['🚶','To Campus', $distance],
        ];
        foreach ( $specs as $spec ) :
          if ( ! $spec[2] ) continue; ?>
          <div style="background:var(--gray-light);border-radius:10px;padding:16px;">
            <div style="font-size:20px;margin-bottom:6px;"><?php echo $spec[0]; ?></div>
            <div style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:var(--gray-mid);margin-bottom:2px;"><?php echo esc_html( $spec[1] ); ?></div>
            <div style="font-size:15px;font-weight:600;color:var(--text-dark);"><?php echo esc_html( $spec[2] ); ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Description -->
      <h2 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--ut-blue);margin-bottom:16px;">About This Property</h2>
      <div style="line-height:1.8;color:var(--text-body);font-size:15px;">
        <?php the_content(); ?>
      </div>
    </div>

    <!-- Right: Sidebar CTA -->
    <div style="position:sticky;top:90px;height:fit-content;">
      <div style="background:var(--white);border-radius:16px;padding:32px;box-shadow:var(--shadow);border:1.5px solid var(--gray-light);">
        <div style="font-family:'Playfair Display',serif;font-size:28px;font-weight:900;color:var(--ut-blue);">
          $<?php echo esc_html( $price ?: '—' ); ?><span style="font-size:14px;font-weight:400;font-family:'DM Sans',sans-serif;color:var(--gray-mid);"> /mo</span>
        </div>
        <div style="font-size:13px;color:var(--gray-mid);margin-bottom:24px;">per room · <?php echo esc_html( $lease_terms ?: 'flexible' ); ?> lease</div>
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn-primary" style="display:block;text-align:center;margin-bottom:12px;">Schedule a Tour</a>
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn-outline" style="display:block;text-align:center;color:var(--ut-blue);border-color:var(--ut-blue);">Apply Now</a>
        <hr style="margin:20px 0;border-color:var(--gray-light);">
        <div style="font-size:13px;color:var(--gray-mid);text-align:center;">
          Questions? Call us at<br>
          <strong style="color:var(--ut-blue);"><?php echo esc_html( get_theme_mod( 'utsr_phone', '(419) 555-7368' ) ); ?></strong>
        </div>
      </div>
    </div>

  </div><!-- grid -->

  <!-- Back to listings -->
  <div style="text-align:center;padding:0 5% 60px;">
    <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="btn-outline" style="color:var(--ut-blue);border-color:var(--ut-blue);">← Back to All Listings</a>
  </div>

</div>

<?php get_footer(); ?>
