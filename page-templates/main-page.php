<?php
 /* Template name: Главная страница */
get_header() ?>

	<?php get_template_part('/components/main/contacts') ?>

	<?php //get_template_part('/components/main/about') ?>

	<?php
    // Вывод контента из редактора Gutenberg
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            ?>
            <div class="page-content">
                <?php the_content(); ?>
            </div>
            <?php
        endwhile;
    endif;
    ?>

	<?php get_template_part('/components/main/counter') ?>

	<?php /* get_template_part('/components/main/portfolio-by-category-id') ?>

	<?php get_template_part('/components/main/portfolio-by-category-slug') */ ?>

	<?php get_template_part('/components/main/portfolio-by-rest') ?>

	<?php /* get_template_part('/components/main/portfolio-from-acf') */ ?>

	<?php get_template_part('/components/main/blog') ?>

	<?php /*get_template_part('/components/main/contacts2')*/ ?>

	<?php
		if ( comments_open() || get_comments_number() ) :
    	comments_template();
		endif;
	?>

  <?php get_footer() ?>