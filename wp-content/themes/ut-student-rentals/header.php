<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#0f1d33">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>

<?php $utsr_avail = utsr_available_count(); if ( $utsr_avail > 0 ) : ?>
<div class="announce">
  <span>Now leasing for Spring 2027 and the 2027&ndash;28 school year</span>
  <span class="announce-sep" aria-hidden="true">&middot;</span>
  <a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>"><?php echo (int) $utsr_avail; ?> <?php echo $utsr_avail === 1 ? 'property' : 'properties'; ?> available <?php echo utsr_icon( 'arrow', 14 ); ?></a>
</div>
<?php endif; ?>

<header class="site-header" id="top">
  <div class="wrap header-in">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
      <span class="brand-mark">
        <?php
        $logo_src = false;
        if ( has_custom_logo() ) {
            $logo_src = wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'thumbnail' );
        }
        $logo_url = $logo_src ? $logo_src[0] : get_template_directory_uri() . '/assets/images/logo.png';
        ?>
        <img src="<?php echo esc_url( $logo_url ); ?>" alt="" width="40" height="40">
      </span>
      <span class="brand-text">
        <span class="brand-name"><?php bloginfo( 'name' ); ?></span>
        <span class="brand-tag">Off-campus student housing &middot; Toledo, OH</span>
      </span>
    </a>

    <nav class="nav" id="nav" aria-label="Main">
      <a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">Properties</a>
      <a href="<?php echo esc_url( home_url( '/#leases' ) ); ?>">Lease options</a>
      <a href="<?php echo esc_url( home_url( '/#how' ) ); ?>">How it works</a>
      <a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
      <a href="tel:<?php echo esc_attr( utsr_phone_digits() ); ?>" class="nav-phone"><?php echo utsr_icon( 'phone', 16 ); ?> <?php echo esc_html( utsr_phone() ); ?></a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-accent btn-sm nav-cta">Book a tour</a>
    </nav>

    <button class="nav-toggle" type="button" aria-controls="nav" aria-expanded="false" aria-label="Open menu">
      <span class="nav-toggle-open"><?php echo utsr_icon( 'menu', 24 ); ?></span>
      <span class="nav-toggle-close"><?php echo utsr_icon( 'close', 24 ); ?></span>
    </button>
  </div>
</header>
