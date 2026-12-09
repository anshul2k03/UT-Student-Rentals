<?php
/** Ordinary pages (Privacy Policy, etc.). */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
the_post();
?>
<main id="main" class="page-main">
  <div class="wrap narrow">
    <h1 class="page-title"><?php the_title(); ?></h1>
    <div class="prose page-body"><?php the_content(); ?></div>
  </div>
</main>
<?php get_footer(); ?>
