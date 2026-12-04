<footer>
  <div class="fg2">
    <div class="fb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl">
        <div class="ni">
          <?php if ( has_custom_logo() ) :
            $logo_id  = get_theme_mod( 'custom_logo' );
            $logo_src = wp_get_attachment_image_src( $logo_id, 'thumbnail' );
            if ( $logo_src ) : ?>
              <img src="<?php echo esc_url( $logo_src[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="nav-logo-img">
            <?php endif;
          else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo( 'name' ); ?>" class="nav-logo-img">
          <?php endif; ?>
        </div>
        <div class="nt">
          <span><?php bloginfo( 'name' ); ?></span>
          <span>Off-Campus Student Housing</span>
        </div>
      </a>
      <p>Quality student rentals just blocks from the University of Toledo.</p>
      <p class="fd"><?php bloginfo( 'name' ); ?> is an independent private business and is NOT affiliated with, endorsed by, or connected to the University of Toledo in any way.</p>
    </div>
    <div class="fc">
      <h4>Listings</h4>
      <ul>
        <li><a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>" onclick="window.activePill='';document.querySelectorAll('.pill').forEach(function(x){x.classList.remove('active')});var f=document.querySelector('.pill');if(f)f.classList.add('active');document.querySelectorAll('.property-card').forEach(function(c){c.style.display=''})">All Properties</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>" onclick="setTimeout(function(){window.activePill='small';document.querySelectorAll('.pill').forEach(function(x){x.classList.remove('active')});document.querySelectorAll('.pill').forEach(function(x){if(x.textContent.indexOf('Small')!==-1)x.classList.add('active')});document.querySelectorAll('.property-card').forEach(function(c){var b=parseInt(c.getAttribute('data-beds'))||0;c.style.display=b<=3?'':'none'})},300)">Small (2-3 Bed) Properties</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>" onclick="setTimeout(function(){window.activePill='medium';document.querySelectorAll('.pill').forEach(function(x){x.classList.remove('active')});document.querySelectorAll('.pill').forEach(function(x){if(x.textContent.indexOf('Medium')!==-1)x.classList.add('active')});document.querySelectorAll('.property-card').forEach(function(c){var b=parseInt(c.getAttribute('data-beds'))||0;c.style.display=(b>=4&&b<=5)?'':'none'})},300)">Medium (4-5 Bed) Properties</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>" onclick="setTimeout(function(){window.activePill='large';document.querySelectorAll('.pill').forEach(function(x){x.classList.remove('active')});document.querySelectorAll('.pill').forEach(function(x){if(x.textContent.indexOf('Large')!==-1)x.classList.add('active')});document.querySelectorAll('.property-card').forEach(function(c){var b=parseInt(c.getAttribute('data-beds'))||0;c.style.display=b>=6?'':'none'})},300)">Large (6-7 Bed) Properties</a></li>
      </ul>
    </div>
    <div class="fc">
      <h4>Renting</h4>
      <ul>
        <li><a href="<?php echo esc_url( home_url( '/#how' ) ); ?>">How It Works</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#types' ) ); ?>">Property Types</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Apply Now</a></li>
      </ul>
    </div>
    <div class="fc">
      <h4>Contact</h4>
      <ul>
        <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Send a Message</a></li>
        <li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', utsr_phone() ) ); ?>"><?php echo esc_html( utsr_phone() ); ?></a></li>
        <li><a href="mailto:<?php echo esc_attr( utsr_email() ); ?>"><?php echo esc_html( utsr_email() ); ?></a></li>
      </ul>
    </div>
  </div>
  <div class="fbot">
    <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. Independent private landlord. Not affiliated with the University of Toledo.</p>
    <div class="us">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="UT Student Rentals LLC" style="width:24px;height:24px;object-fit:contain;filter:invert(1)">
    </div>
  </div>
</footer>
<div class="mbar" role="navigation" aria-label="Contact">
  <a href="tel:<?php echo esc_attr( utsr_phone_digits() ); ?>">Call</a>
  <a href="sms:<?php echo esc_attr( utsr_phone_digits() ); ?>">Text</a>
  <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="mbar-cta">Book a tour</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
