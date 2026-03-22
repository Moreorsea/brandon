<?php
/**
 * Template Name: Портфолио
 * Template Post Type: page
 */
get_header('page') ?>

<main>
  <h1><?php the_title(); ?></h1>

  <?php the_content(); ?>
</main>

<?php get_footer() ?>