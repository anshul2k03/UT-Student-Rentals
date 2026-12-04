<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$hero_image = get_theme_mod( 'utsr_hero_image', 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9e/University_of_Toledo_-_Glass_Bowl_stadium.jpg/1280px-University_of_Toledo_-_Glass_Bowl_stadium.jpg' );
$hero_title = get_theme_mod( 'utsr_hero_title', 'Live Close. Study Smarter. Rent Better.' );
$hero_sub   = get_theme_mod( 'utsr_hero_sub',   'Quality 2-7 bedroom houses and duplexes just blocks from the University of Toledo. Private, affordable, and built for student groups.' );
$nbh_image  = get_theme_mod( 'utsr_nbh_image',  get_template_directory_uri() . '/assets/images/bancroft-hills.jpeg' );
$nbh_title  = get_theme_mod( 'utsr_nbh_title',  'Bancroft Hills - Right Next to Campus' );
$nbh_text1  = get_theme_mod( 'utsr_nbh_text1',  'All of our properties are located in the Bancroft Hills neighborhood, one of Toledo\'s most established residential areas - directly adjacent to the University of Toledo main campus.' );
$nbh_text2  = get_theme_mod( 'utsr_nbh_text2',  'Tree-lined streets, quiet residential blocks, and everything you need within walking distance.' );

$all_props   = utsr_get_properties();
$avail_count = 0;
foreach ( $all_props as $p ) {
    $s = get_post_meta( $p->ID, 'utsr_status', true );
    if ( $s !== 'rented' ) $avail_count++;
}
?>

<!-- HERO -->
<section id="hero" <?php if ( $hero_image ) echo 'style="background-image:url(' . esc_url( $hero_image ) . ')"'; ?>>
  <div class="hov"></div>
  <div class="hin">
    <div class="hcon">
      <div class="hbadge">Off-Campus Student Housing Near UT</div>
      <h1><?php echo esc_html( $hero_title ); ?></h1>
      <p><?php echo esc_html( $hero_sub ); ?></p>
      <div class="hctas">
        <a href="#properties" class="btn-primary">Browse Available Properties</a>
        <a href="#how" class="btn-outline">How It Works</a>
      </div>
      <div class="hstats">
        <div class="sc"><div class="snum">Now Leasing</div><div class="slbl">Spring 2027 &amp; 2027-28</div></div>
        <div class="sc"><div class="snum">2-7</div><div class="slbl">Bedrooms</div></div>
        <div class="sc"><div class="snum">100%</div><div class="slbl">Student-Focused</div></div>
      </div>
    </div>
  </div>
</section>

<!-- SEARCH -->
<div class="ss">
  <div class="sb">
    <input type="text" id="si" placeholder="Search by street name or address...">
    <select id="ft">
      <option value="">Any Size</option>
      <option value="small">Small (2-3 Bed)</option>
      <option value="medium">Medium (4-5 Bed)</option>
      <option value="large">Large (6-7 Bed)</option>
    </select>
    <button onclick="applyFilters()">Search</button>
  </div>
</div>

<!-- LISTINGS -->
<section id="properties">
  <div class="ph">
    <div>
      <div class="sl">All Rentals</div>
      <div class="st">Available Properties</div>
      <p class="ssub" style="margin-top:8px">Student rentals just blocks from UT campus.</p>
    </div>
    <div class="fp">
      <div class="pill active" onclick="pill(this,'')">All</div>
      <div class="pill" onclick="pill(this,'small')">Small (2-3 Bed)</div>
      <div class="pill" onclick="pill(this,'medium')">Medium (4-5 Bed)</div>
      <div class="pill" onclick="pill(this,'large')">Large (6-7 Bed)</div>
    </div>
  </div>
  <div class="properties-grid" id="grid">
    <?php if ( ! empty( $all_props ) ) :
      foreach ( $all_props as $post ) :
        setup_postdata( $post );
        $id        = $post->ID;
        $title     = get_the_title( $post );
        $addr      = get_post_meta( $id, 'utsr_address',   true );
        $rent      = get_post_meta( $id, 'utsr_rent',      true );
        $beds      = get_post_meta( $id, 'utsr_bedrooms',  true );
        $baths     = get_post_meta( $id, 'utsr_bathrooms', true );
        $dist      = get_post_meta( $id, 'utsr_distance',  true );
        $avail     = get_post_meta( $id, 'utsr_available', true );
        $status    = get_post_meta( $id, 'utsr_status',    true );
        $amenities = get_post_meta( $id, 'utsr_amenities', true );
        $desc      = get_the_content( null, false, $post );
        if ( ! $status ) $status = 'available';

        $terms     = wp_get_post_terms( $id, 'property_type' );
        $type      = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->slug : 'house';
        $type_lbl  = ( $type === 'duplex' ) ? 'Duplex' : 'Single Unit House';
        $badge     = utsr_badge( $status );
        $thumb     = get_the_post_thumbnail_url( $id, 'medium' );

        $u_beds    = get_post_meta( $id, 'utsr_upper_beds',  true );
        $u_baths   = get_post_meta( $id, 'utsr_upper_baths', true );
        $u_rooms   = get_post_meta( $id, 'utsr_upper_rooms', true );
        $l_beds    = get_post_meta( $id, 'utsr_lower_beds',  true );
        $l_baths   = get_post_meta( $id, 'utsr_lower_baths', true );
        $l_rooms   = get_post_meta( $id, 'utsr_lower_rooms', true );
        $is_duplex = ( $type === 'duplex' && $u_beds );

        $amenity_list = array();
        if ( $amenities ) {
            $amenity_list = array_filter( array_map( 'trim', explode( "\n", $amenities ) ) );
        }

        $tags_html = '';
        if ( $beds )  $tags_html .= '<span class="tag">' . esc_html( $beds )  . ' Bed</span>';
        if ( $baths ) $tags_html .= '<span class="tag">' . esc_html( $baths ) . ' Bath</span>';
        foreach ( array_slice( $amenity_list, 0, 3 ) as $a ) {
            $tags_html .= '<span class="tag">' . esc_html( $a ) . '</span>';
        }
        $tags_html .= '<span class="tag tag-util">Tenant pays utilities</span>';
        $tags_html .= '<span class="tag tag-util">Lawn by landlord</span>';

        $feats_html = '';
        if ( $beds )  $feats_html .= '<div class="mf"><b>Bedrooms</b>'  . esc_html( $beds )  . '</div>';
        if ( $baths ) $feats_html .= '<div class="mf"><b>Bathrooms</b>' . esc_html( $baths ) . '</div>';
        foreach ( $amenity_list as $a ) {
            $feats_html .= '<div class="mf"><b>Feature</b>' . esc_html( $a ) . '</div>';
        }
        $feats_html .= '<div class="mf"><b>Utilities</b>Paid by tenant</div>';
        $feats_html .= '<div class="mf"><b>Lawn Care</b>By landlord</div>';
        if ( $avail ) $feats_html .= '<div class="mf"><b>Available</b>' . esc_html( $avail ) . '</div>';

        $units_html = '';
        if ( $is_duplex ) {
            $units_html  = '<div class="mu-wrap"><div class="mu-label">Unit Breakdown</div><div class="mus">';
            $units_html .= '<div class="mub upper"><div class="mul">Upper Unit</div><p><b>' . esc_html( $u_beds ) . ' Bed / ' . esc_html( $u_baths ) . ' Bath</b><br>' . esc_html( $u_rooms ) . '</p></div>';
            $units_html .= '<div class="mub lower"><div class="mul">Lower Unit</div><p><b>' . esc_html( $l_beds ) . ' Bed / ' . esc_html( $l_baths ) . ' Bath</b><br>' . esc_html( $l_rooms ) . '</p></div>';
            $units_html .= '</div></div>';
        }

        $btn_html = $is_duplex
            ? '<button class="apply-btn full" onclick="applyFor(\'Full Duplex\',\'' . esc_js( $title ) . '\')">Apply for This Property</button>'
            : '<button class="apply-btn single" onclick="applyFor(\'Single Unit House\',\'' . esc_js( $title ) . '\')">Apply for This Property</button>';
        $btn_html .= '<a class="apply-btn link" href="' . esc_url( get_permalink( $id ) ) . '">Full listing page: photos, map &amp; share link</a>';

        $pi = ( $id % 8 ) + 1;
        $card_bg = $thumb
            ? '<img src="' . esc_url( $thumb ) . '" alt="' . esc_attr( $title ) . '" style="width:100%;height:100%;object-fit:cover">'
            : '<div class="pib pi' . $pi . '">' . ( $type === 'duplex' ? 'D' : 'H' ) . '</div>';

        $badge_text = $badge['text'];
        if ( $avail && $status === 'available' ) $badge_text .= ' ' . $avail;

        // Build gallery for modal - featured image first, then content images
        $gallery_html = '';
        if ( has_post_thumbnail( $id ) ) {
            $large_thumb = get_the_post_thumbnail_url( $id, 'large' );
            $gallery_html .= '<img src="' . esc_url( $large_thumb ) . '" style="width:100%;border-radius:10px;margin-bottom:10px;object-fit:cover;max-height:280px;display:block" alt="' . esc_attr( $title ) . '">';
        }
        preg_match_all( '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $desc, $img_matches );
        if ( ! empty( $img_matches[1] ) ) {
            foreach ( $img_matches[1] as $img_url ) {
                $gallery_html .= '<img src="' . esc_url( $img_url ) . '" style="width:100%;border-radius:10px;margin-bottom:10px;object-fit:cover;max-height:280px;display:block" alt="' . esc_attr( $title ) . '">';
            }
        }

        $desc_text = wp_strip_all_tags( $desc );
    ?>
    <div class="property-card"
      data-type="<?php echo esc_attr( $type ); ?>"
      data-beds="<?php echo esc_attr( $beds ); ?>"
      data-name="<?php echo esc_attr( $title ); ?>"
      data-addr="<?php echo esc_attr( $addr ); ?>"
      onclick="openM(<?php echo intval( $id ); ?>)">
      <div class="property-img">
        <?php echo $card_bg; ?>
        <div class="pbadge <?php echo esc_attr( $badge['class'] ); ?>"><?php echo esc_html( $badge_text ); ?></div>
        <button class="pfav" onclick="fav(event,this)">&#9825;</button>
      </div>
      <div class="pb">
        <div class="pat"><?php echo esc_html( $title ); ?></div>
        <div class="pas"><?php echo esc_html( $addr ); ?></div>
        <div class="prb"><div class="prt"><?php echo esc_html( $rent ); ?></div></div>
        <div class="ptags"><?php echo $tags_html; ?></div>
        <div class="pfoot">
          <span class="pdist"><?php if ( $dist ) echo '<b>' . esc_html( $dist ) . '</b> from Campus'; ?></span>
          <span class="btn-sm">View Details</span>
        </div>
      </div>
    </div>
    <div id="md-<?php echo intval( $id ); ?>" style="display:none"
      data-badge="<?php echo esc_attr( $badge_text ); ?>"
      data-title="<?php echo esc_attr( $title ); ?>"
      data-addr="<?php echo esc_attr( $addr ); ?>"
      data-rent="<?php echo esc_attr( $rent ); ?>"
      data-desc="<?php echo esc_attr( $desc_text ); ?>"
      data-feats="<?php echo esc_attr( $feats_html ); ?>"
      data-units="<?php echo esc_attr( $units_html ); ?>"
      data-btns="<?php echo esc_attr( $btn_html ); ?>"
      data-thumb="<?php echo esc_attr( $thumb ); ?>"
      data-gallery="<?php echo esc_attr( $gallery_html ); ?>">
    </div>
    <?php endforeach;
    wp_reset_postdata();
    else : ?>
    <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#9B9589">
      <p style="font-size:18px;margin-bottom:10px">No properties listed yet.</p>
      <p>Go to <strong>WordPress Admin &rarr; Properties &rarr; Add New</strong> to add your first listing.</p>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- NEIGHBORHOOD -->
<section id="neighborhood">
  <div class="nbh-grid">
    <div class="nbh-img">
      <?php if ( $nbh_image ) : ?>
      <img src="<?php echo esc_url( $nbh_image ); ?>" alt="<?php echo esc_attr( $nbh_title ); ?>">
      <?php endif; ?>
      <div class="nbh-ov"></div>
    </div>
    <div class="nbh-con">
      <div class="sl">The Neighborhood</div>
      <div class="st"><?php echo esc_html( $nbh_title ); ?></div>
      <p><?php echo esc_html( $nbh_text1 ); ?></p>
      <p><?php echo esc_html( $nbh_text2 ); ?></p>
      <div class="nbh-chips">
        <span class="nbh-chip">Walk to Class</span>
        <span class="nbh-chip">Quiet Residential Streets</span>
        <span class="nbh-chip">Close to Dining</span>
        <span class="nbh-chip">Safe Neighborhood</span>
      </div>
    </div>
  </div>
</section>

<!-- PROPERTY TYPES -->
<section id="types" style="background:var(--b);padding:64px 5%">
  <div class="sl" style="color:var(--g)">What We Offer</div>
  <div class="st" style="color:#fff">Find Your Perfect Fit</div>
  <div class="tg">
    <div class="tc"><div class="tico">&#127968;</div><h3>Small</h3><p>Perfect for smaller groups. 2-3 bedroom options available — contact us directly for availability and pricing on these units.</p><div class="td"><span class="chip">2-3 Bedrooms</span><span class="chip">Small Groups</span><span class="chip">Contact for Details</span></div></div>
    <div class="tc"><div class="tico">&#127968;</div><h3>Medium</h3><p>Our most popular size. Entire house for your group with kitchen, living room, yard, and off-street parking all to yourselves.</p><div class="td"><span class="chip">4-5 Bedrooms</span><span class="chip">Entire Home</span><span class="chip">Off-Street Parking</span></div></div>
    <div class="tc"><div class="tico">&#127864;</div><h3>Large</h3><p>Maximum space for bigger groups. Our duplexes offer upper and lower units each with their own kitchen, living room, and private entrance.</p><div class="td"><span class="chip">6-7 Bedrooms</span><span class="chip">Best for Big Groups</span><span class="chip">Multiple Living Spaces</span></div></div>
  </div>
</section>

<!-- WHY US -->
<section id="why" style="background:var(--gl)">
  <div class="sl">Why Choose Us</div>
  <div class="st">Built Around Student Life</div>
  <p class="ssub">We have rented to UT students for years. We know what matters and we deliver on it.</p>
  <div class="wg">
    <div class="wc"><div class="wi">&#128205;</div><h3>Blocks from Campus</h3><p>All properties are just a few blocks from UT main campus. No long commutes.</p></div>
    <div class="wc"><div class="wi">&#128101;</div><h3>Perfect for Groups</h3><p>Properties for groups of 2-7 students. Bring your crew and split the cost.</p></div>
    <div class="wc"><div class="wi">&#128295;</div><h3>Fast Maintenance</h3><p>When something needs fixing, we take care of it quickly.</p></div>
    <div class="wc"><div class="wi">&#127807;</div><h3>Lawn Care Included</h3><p>Grass mowing is taken care of by us.</p></div>
    <div class="wc"><div class="wi">&#128196;</div><h3>Simple Leases</h3><p>No hidden fees. Straightforward leases. All tenants are required to have a parent or guardian co-sign the lease.</p></div>
    <div class="wc"><div class="wi">&#128176;</div><h3>Great Value</h3><p>Renting with a group makes our houses incredibly affordable per person.</p></div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section id="how">
  <div style="text-align:center;max-width:600px;margin:0 auto">
    <div class="sl">Simple Process</div>
    <div class="st">Renting Made Easy</div>
    <p class="ssub" style="margin:0 auto">Transparent and straightforward every step of the way.</p>
  </div>
  <div class="steps">
    <div class="step"><div class="step-num">1</div><h3>Browse and Filter</h3><p>Find properties that fit your group size and preferences.</p></div>
    <div class="step"><div class="step-num">2</div><h3>Schedule a Tour</h3><p><a href="tel:<?php echo esc_attr( utsr_phone_digits() ); ?>">Call</a>, <a href="sms:<?php echo esc_attr( utsr_phone_digits() ); ?>">text</a> or <a href="#contact">send the form</a>. Evenings and weekends work.</p></div>
    <div class="step"><div class="step-num">3</div><h3>Apply</h3><p>Simple process. Co-signers welcome.</p></div>
    <div class="step"><div class="step-num">4</div><h3>Sign and Move In</h3><p>Sign your lease, get your keys, and settle in.</p></div>
  </div>
</section>

<!-- CTA -->
<section id="cta">
  <h2>Quality Rentals. Just Blocks from UT.<br>Ready When You Are.</h2>
  <p>Properties for student groups. Leases go fast.</p>
  <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
    <a href="#properties" class="btn-primary" style="background:var(--b);color:#fff">See All Listings</a>
    <a href="#contact" style="background:transparent;color:var(--b);border:2px solid var(--b);padding:16px 36px;border-radius:8px;font-weight:600;text-decoration:none;font-size:15px;display:inline-block">Get In Touch</a>
  </div>
</section>

<!-- CONTACT / APPLY -->
<section id="contact">
  <div class="sl">Apply Now</div>
  <div class="st">Start Your Application</div>
  <p class="ssub">Fill out the form below and we will be in touch within 24 hours. Fields marked * are required.</p>
  <div class="cg">
    <div class="cf">
      <?php echo do_shortcode('[forminator_form id="70"]'); ?>
    </div>
    <div class="ci">
      <div class="cit"><div class="cion">&#128222;</div><div><h4>Call or Text</h4><p><?php echo esc_html( utsr_phone() ); ?><br>Available 7 days a week</p></div></div>
      <div class="cit"><div class="cion">&#9993;</div><div><h4>Email</h4><p><?php echo esc_html( utsr_email() ); ?><br>We reply within 24 hours</p></div></div>
      <div class="cit"><div class="cion">&#128205;</div><div><h4>Area Served</h4><p><?php echo esc_html( utsr_area() ); ?></p></div></div>
      <div class="cit"><div class="cion">&#9888;</div><div><h4>Independent Landlord</h4><p><?php bloginfo( 'name' ); ?> is a private landlord. We are <strong>not affiliated</strong> with the University of Toledo.</p></div></div>
    </div>
  </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
  <button class="lb-close" onclick="closeLightbox()" aria-label="Close">&#10005;</button>
  <button class="lb-prev" onclick="lbMove(-1)" aria-label="Previous photo">&#8592;</button>
  <img class="lb-img" id="lb-img" src="" alt="">
  <button class="lb-next" onclick="lbMove(1)" aria-label="Next photo">&#8594;</button>
  <div class="lb-count" id="lb-count"></div>
</div>

<!-- MODAL -->
<div class="mo" id="modal" onclick="closeModal(event)">
  <div class="md">
    <button class="mc" onclick="closeModal()">&#10005;</button>
    <div class="mbadge" id="mb"></div>
    <h2 id="mt"></h2>
    <div class="maddr" id="ma"></div>
    <div class="mrb" id="mr"></div>
    <div class="mis">
      <div class="mip">Tenants pay all utilities</div>
      <div class="mip">Lawn mowing by landlord</div>
    </div>
    <div id="mthumb"></div>
    <p class="mdesc" id="mdesc"></p>
    <div class="mfeats" id="mf"></div>
    <div id="mu"></div>
    <div class="mab" id="mbtns"></div>
  </div>
</div>

<?php get_footer(); ?>
