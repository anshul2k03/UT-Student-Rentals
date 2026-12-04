<?php get_header(); ?>

<div style="padding-top:70px;">

  <!-- Archive Header -->
  <div style="background:var(--ut-blue);padding:60px 5%;text-align:center;">
    <div style="font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--ut-gold);margin-bottom:12px;">All Listings</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(32px,5vw,56px);color:#fff;font-weight:900;">Student Properties</h1>
    <p style="color:rgba(255,255,255,0.7);font-size:16px;margin-top:12px;">Browse all available rental properties near the University of Toledo</p>
  </div>

  <!-- Search + Filter Bar -->
  <div class="search-section">
    <div class="search-bar">
      <input type="text" id="search-input" placeholder="Search by address or neighborhood…" aria-label="Search">
      <select id="filter-beds" aria-label="Bedrooms">
        <option value="">Any Bedrooms</option>
        <option value="1">1 Bed</option>
        <option value="2">2 Beds</option>
        <option value="3">3 Beds</option>
        <option value="4">4+ Beds</option>
      </select>
      <select id="filter-price" aria-label="Price">
        <option value="">Any Price</option>
        <option value="600">Under $600</option>
        <option value="900">$600–$900</option>
        <option value="1200">$900–$1,200</option>
      </select>
      <button onclick="utsr_searchProperties()">🔍 Search</button>
    </div>
  </div>

  <!-- Property Grid -->
  <section style="padding:60px 5%;background:var(--off-white);">
    <div class="properties-grid" id="properties-grid">
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <?php get_template_part( 'template-parts/property', 'card' ); ?>
        <?php endwhile; ?>
      <?php else : ?>
        <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--gray-mid);">
          <p style="font-size:18px;">No properties found. Check back soon for new listings!</p>
          <a href="<?php echo esc_url( home_url( '#contact' ) ); ?>" class="btn-primary" style="margin-top:20px;display:inline-block;">Contact Us for Availability</a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div style="text-align:center;margin-top:48px;">
      <?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>
    </div>
  </section>

</div>

<!-- Modal -->
<div class="modal-overlay" id="modal" role="dialog" aria-modal="true" onclick="utsr_closeModal(event)">
  <div class="modal">
    <button class="modal-close" onclick="utsr_closeModal()" aria-label="Close">✕</button>
    <h2 id="modal-title"></h2>
    <div class="price" id="modal-price"></div>
    <p id="modal-desc" style="font-size:14px;color:var(--gray-mid);margin-bottom:16px;"></p>
    <div class="modal-features" id="modal-features"></div>
    <a href="<?php echo esc_url( home_url( '#contact' ) ); ?>" class="btn-primary" style="width:100%;text-align:center;margin-top:16px;display:block;">Schedule a Tour →</a>
  </div>
</div>

<?php get_footer(); ?>
