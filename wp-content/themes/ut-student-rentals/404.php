<?php
if ( ! defined( 'ABSPATH' ) ) exit;
status_header( 404 );
get_header();
?>
<main id="main" class="page-main">
  <div class="wrap narrow center">
    <p class="eyebrow">Page not found</p>
    <h1 class="page-title">That page isn&#8217;t here.</h1>
    <p class="lede" style="margin-inline:auto">It may have moved, or the property may no longer be listed.</p>
    <p style="margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a class="btn btn-accent" href="<?php echo esc_url( home_url( '/#properties' ) ); ?>">See available properties</a>
      <a class="btn btn-line" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact us</a>
    </p>
  </div>
</main>
<?php get_footer(); ?>
