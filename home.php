<?php
/**
 * Шаблон для страницы блога (списка записей)
 */
get_header('page'); ?>

<section class="blog-section blog-section-bg">
<div class="breadcrumb">
        <nav class="container">
            <ul>
                <li><a href="index.html">home</a></li>
                <li class="active">blog 1</li>
            </ul>
        </nav>
    </div>
    <!--./Blog-breadcrumb--><!--  -->
    <div class="blog-wrapper">
        <!------ BEGIN BLOG WRAPPER ------>
        <div class="container">
            <div class="row">
               <div class="blog-list clearfix">


               <h1><?php the_archive_title(); ?></h1>
    <p><?php the_archive_description(); ?></p>
        <!-- BLOG CONTENT -->
        <div class="col-md-9">
          <div class=" blog-content">
            <?php
              $query_args = [
                'post_per_page' => 4,
                'category__not_in' => '7',
                'paged' => get_query_var('paged') ?: 1
              ];
            ?>

            <?php if(have_posts()) { while (have_posts()) { the_post(); ?>
            <div class="col-md-6 col-sm-6">
              <div class="content-box">
                <div class="blog-img-frame">
                  <a class="blog-img" href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail([371, 278]); ?>
                  </a>
                </div>
                <div class="content">
                  <a href="<?php the_permalink(); ?>">
                    <h4 class="blog-text-uppercase"><?php the_title(); ?></h4>
                  </a>
                  <p class="block-date"><?php the_author(); ?> - <?php echo get_the_date(); ?></p>
                  <!-- 27 месяц год -->

                  <p><?php the_excerpt(); ?></p>
                  <div class="blog-buttons">
                    <a href="<?php the_permalink(); ?>">read more
                      <i class="fa fa-long-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <?php } /** конец while */ ?>
            <?php } /** конец if */ ?>
            <!-- PAGE NUMBER -->
            <div class="col-md-12">
              <nav class="box-pagination text-center">
                <ul class="blog-pagination">
                  <li class="back arrow"><a href="#">back</a></li>
                  <li class="active">1</li>
                  <li><a href="#">2</a></li>
                  <li><a href="#">3</a></li>
                  <li><a href="#">4</a></li>
                  <li><a href="#">5</a></li>
                  <li><a href="#">6</a></li>
                  <li class="next arrow"><a href="#">next</a></li>
                </ul>
              </nav>
            </div>

            <div class="blog-pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => '← Назад',
                    'next_text' => 'Вперед →',
                ));
                ?>
            </div>
          </div>
        </div>
        <!-- BLOG SIDEBAR -->
        <div class="col-md-3">
          <?php get_sidebar(); ?>
        </div>
      </div>
    </div>
  </div>
  <!------ END BLOG WRAPPER ------>
</div>
</section>

<?php
get_footer();
?>