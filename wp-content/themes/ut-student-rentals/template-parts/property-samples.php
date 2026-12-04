<?php
/**
 * Sample property cards — displayed when no 'property' CPT posts exist yet.
 * Replace these by adding real properties in WP Admin → Properties → Add New.
 */

$samples = [
  [
    'id'      => 'maple',
    'price'   => '750',
    'name'    => 'Maple Street House',
    'addr'    => '2340 Maple St, Toledo, OH 43606',
    'badge'   => 'Available Aug 2025',
    'bclass'  => 'available',
    'tags'    => ['🛏 4 Bed','🚿 2 Bath','🐾 Pet OK','🔌 Utilities Incl.'],
    'dist'    => '0.3 mi',
    'icon'    => '1',
    'desc'    => 'A spacious 4-bedroom home just 0.3 miles from UT\'s main campus. Large backyard, updated kitchen, and off-street parking.',
    'details' => [['Bedrooms','4'],['Bathrooms','2'],['Sq Footage','1,800 sqft'],['Lease Terms','9 or 12 mo'],['Parking','2 spaces'],['Laundry','In-unit'],['Pets','Dogs & Cats OK'],['Utilities','Included']],
  ],
  [
    'id'      => 'bancroft',
    'price'   => '595',
    'name'    => 'Bancroft Ave Bungalow',
    'addr'    => '1815 Bancroft Ave, Toledo, OH 43606',
    'badge'   => 'Available Now',
    'bclass'  => 'available',
    'tags'    => ['🛏 3 Bed','🚿 1 Bath','🅿️ Parking','🌿 Yard'],
    'dist'    => '0.5 mi',
    'icon'    => '2',
    'desc'    => 'Charming 3-bedroom bungalow on a quiet street half a mile from campus. Great natural light and hardwood floors throughout.',
    'details' => [['Bedrooms','3'],['Bathrooms','1'],['Sq Footage','1,200 sqft'],['Lease Terms','12 mo'],['Parking','Street + 1 driveway'],['Laundry','Shared'],['Pets','Cats only'],['Utilities','Not included']],
  ],
  [
    'id'      => 'collingwood',
    'price'   => '699',
    'name'    => 'Collingwood Commons',
    'addr'    => '3102 Collingwood Blvd, Toledo, OH 43610',
    'badge'   => '2 Spots Left',
    'bclass'  => 'limited',
    'tags'    => ['🛏 5 Bed','🚿 2 Bath','📶 High-Speed WiFi','🍳 Modern Kitchen'],
    'dist'    => '0.8 mi',
    'icon'    => '3',
    'desc'    => 'A large 5-bedroom home close to the Health Science Campus, ideal for medical and nursing students. Fiber internet included.',
    'details' => [['Bedrooms','5'],['Bathrooms','2'],['Sq Footage','2,100 sqft'],['Lease Terms','9 or 12 mo'],['Parking','3 spaces'],['Laundry','In-unit'],['Pets','No'],['Internet','Fiber included']],
  ],
  [
    'id'      => 'ottawa',
    'price'   => '850',
    'name'    => 'Ottawa Hills Premium',
    'addr'    => '4455 Ottawa Hills Rd, Toledo, OH 43606',
    'badge'   => 'Available May 2025',
    'bclass'  => 'available',
    'tags'    => ['🛏 2 Bed','🚿 2 Bath','🧺 In-unit Laundry','❄️ Central A/C'],
    'dist'    => '1.2 mi',
    'icon'    => '4',
    'desc'    => 'Upscale 2-bedroom apartment in the peaceful Ottawa Hills neighborhood. Modern open-concept layout ideal for graduate students.',
    'details' => [['Bedrooms','2'],['Bathrooms','2'],['Sq Footage','1,050 sqft'],['Lease Terms','12 mo'],['Parking','1 space'],['Laundry','In-unit'],['A/C','Central'],['Pets','Small dogs OK']],
  ],
  [
    'id'      => 'sylvania',
    'price'   => '620',
    'name'    => 'Sylvania Ave Student Home',
    'addr'    => '2718 Sylvania Ave, Toledo, OH 43613',
    'badge'   => 'Available Aug 2025',
    'bclass'  => '',
    'tags'    => ['🛏 4 Bed','🚿 2 Bath','🐾 Pet OK','🅿️ Parking'],
    'dist'    => '1.5 mi',
    'icon'    => '5',
    'desc'    => 'Budget-friendly 4-bedroom home on Sylvania Ave with easy TARTA bus access to campus.',
    'details' => [['Bedrooms','4'],['Bathrooms','2'],['Sq Footage','1,600 sqft'],['Lease Terms','12 mo'],['Parking','2 spaces'],['Laundry','Shared'],['Pets','Dogs & Cats OK'],['Bus Stop','1 block']],
  ],
  [
    'id'      => 'central',
    'price'   => '675',
    'name'    => 'Central Campus Flat',
    'addr'    => '1230 W Bancroft St, Toledo, OH 43606',
    'badge'   => 'Last Room!',
    'bclass'  => 'limited',
    'tags'    => ['🛏 3 Bed','🚿 1 Bath','🔌 Utilities Incl.','📶 WiFi'],
    'dist'    => '0.1 mi',
    'icon'    => '6',
    'desc'    => 'Can\'t get closer to campus than this! A 3-bedroom flat just 0.1 miles from UT\'s main entrance. All utilities and WiFi included.',
    'details' => [['Bedrooms','3'],['Bathrooms','1'],['Sq Footage','1,100 sqft'],['Lease Terms','9 or 12 mo'],['Parking','Street'],['Laundry','Shared'],['Utilities','All included'],['WiFi','Included']],
  ],
];

foreach ( $samples as $s ) :
  // Encode for JS data attribute
  $details_json = json_encode( $s['details'] );
?>
<div class="property-card"
  onclick="utsr_openModalStatic(this)"
  data-title="<?php echo esc_attr( $s['name'] ); ?>"
  data-price="$<?php echo esc_attr( $s['price'] ); ?> / mo per room"
  data-desc="<?php echo esc_attr( $s['desc'] ); ?>"
  data-details="<?php echo esc_attr( $details_json ); ?>"
  role="button" tabindex="0"
  aria-label="View details for <?php echo esc_attr( $s['name'] ); ?>">

  <div class="property-img">
    <div class="property-img-bg house-<?php echo esc_attr( $s['icon'] ); ?> house-inner">🏡</div>
    <div class="property-badge <?php echo esc_attr( $s['bclass'] ); ?>"><?php echo esc_html( $s['badge'] ); ?></div>
    <button class="property-fav" onclick="event.stopPropagation(); this.textContent = this.textContent === '♡' ? '♥' : '♡';" aria-label="Save">♡</button>
  </div>

  <div class="property-body">
    <div class="property-price">$<?php echo esc_html( $s['price'] ); ?> <span>/ mo per room</span></div>
    <div class="property-name"><?php echo esc_html( $s['name'] ); ?></div>
    <div class="property-addr">📍 <?php echo esc_html( $s['addr'] ); ?></div>
    <div class="property-tags">
      <?php foreach ( $s['tags'] as $tag ) : ?>
        <span class="tag"><?php echo esc_html( $tag ); ?></span>
      <?php endforeach; ?>
    </div>
    <div class="property-footer">
      <div class="property-dist">🚶 <strong><?php echo esc_html( $s['dist'] ); ?></strong> to Main Campus</div>
      <span class="btn-sm">View Details</span>
    </div>
  </div>

</div>
<?php endforeach; ?>
