<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav>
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
  <ul class="nav-links" id="nav-links">
    <li><a href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">Listings</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#types' ) ); ?>">Types</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#how' ) ); ?>">How It Works</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a></li>
    <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="nav-cta">Apply Now</a></li>
  </ul>
  <button class="nav-ham" onclick="document.getElementById('nav-links').classList.toggle('open')" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>
