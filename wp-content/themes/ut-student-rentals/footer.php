<?php $tel = utsr_phone_digits(); ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-cta">
      <div>
        <h2>Ready to see a property?</h2>
        <p>Tours most evenings and weekends. Bring your group.</p>
      </div>
      <div class="footer-cta-btns">
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-accent btn-lg">Book a tour</a>
        <a href="tel:<?php echo esc_attr( $tel ); ?>" class="btn btn-ghost btn-lg"><?php echo utsr_icon( 'phone', 18 ); ?> <?php echo esc_html( utsr_phone() ); ?></a>
      </div>
    </div>

    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
          <span class="brand-mark"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="" width="40" height="40"></span>
          <span class="brand-text"><span class="brand-name"><?php bloginfo( 'name' ); ?></span><span class="brand-tag">Off-campus student housing &middot; Toledo, OH</span></span>
        </a>
        <p>Student rental properties for groups, a short walk from the University of Toledo.</p>
      </div>
      <div class="footer-col">
        <h4>Properties</h4>
        <a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">All properties</a>
        <a href="<?php echo esc_url( home_url( '/#leases' ) ); ?>">Lease options</a>
        <a href="<?php echo esc_url( home_url( '/#neighborhood' ) ); ?>">Location</a>
      </div>
      <div class="footer-col">
        <h4>Renting</h4>
        <a href="<?php echo esc_url( home_url( '/#how' ) ); ?>">How it works</a>
        <a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a>
        <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Apply</a>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( utsr_phone() ); ?></a>
        <a href="sms:<?php echo esc_attr( $tel ); ?>">Text us</a>
        <a href="mailto:<?php echo esc_attr( utsr_email() ); ?>"><?php echo esc_html( utsr_email() ); ?></a>
      </div>
    </div>

    <div class="footer-legal">
      <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. An independent, privately owned landlord. Not affiliated with, endorsed by, or connected to the University of Toledo.</p>
      <p class="eho"><?php echo utsr_icon( 'home', 16 ); ?> Equal Housing Opportunity<?php if ( get_privacy_policy_url() ) : ?> <span aria-hidden="true">&middot;</span> <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy Policy</a><?php endif; ?></p>
    </div>
  </div>
</footer>

<div class="mbar" aria-label="Quick contact">
  <a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'phone', 18 ); ?> Call</a>
  <a href="sms:<?php echo esc_attr( $tel ); ?>"><?php echo utsr_icon( 'message', 18 ); ?> Text</a>
  <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="mbar-cta">Book a tour</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
