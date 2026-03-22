<section class="portfolio" id="portfolio">
		<div class="container">
			<div class="section-title">
				<div class="section_header wow zoomIn" data-wow-delay="0.3s">
					<h2>My portfolio: получение по slug рубрики</h2>
				</div>
				<div class="portfolio_filter">
					<?php $categories = get_categories(array(
						'hide_empty' => false
					));
					?>

					<?php if($categories) : ?>
						<?php foreach ($categories as $category) :?>
							<a href="<?php echo get_category_link($category->term_id) ?>" target="_blank">
								<p><?php echo $category->name; ?>, id: <?php echo $category->term_id; ?>, <b>slug: <?php echo $category->slug ?></b></p>
							</a>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
			<!--Portfolio Items-->
			<div class="row">
				<div class="col-md-12 col-sm-12 col-xs-12">
					<div class="isotope_items row">
						<?php
							$args = [
								'post_type'      => 'post',
								'posts_per_page' => 10,
								'category_name'  => 'portfolio',
							];

							$news_query = new WP_Query($args);
						?>

            <?php if ($news_query->have_posts()) : ?>
							<?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
								<a href="<?php the_post_thumbnail_url([360, 360]); ?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
									<img src="<?php
                		$large_image_url = wp_get_attachment_image_src(get_post_thumbnail_id(), "large");
                		echo $large_image_url[0];
              			?>" alt="">
								</a>
							<?php endwhile; ?>
						<?php else : ?>
							<p>Новостей нет</p>
						<?php endif ; ?>
					</div>
					<br />
					<br />
					<br />
					<br />

					<h2>Получение дочерних рубрик </h2>
					<?php
						$parent_slug = 'vegetables';
						$parent = get_category_by_slug($parent_slug);
						$parent_id = $parent->term_id;
						$cat_data=get_categories(array('parent'=>$parent_id, 'hide_empty'=>0));

						if($cat_data) {
							$cat_links = '';
							foreach ( $cat_data as $one_cat_data)
							$cat_links .= sprintf( '<div><a href="%s">%s</a></div>', get_category_link( $one_cat_data->term_id ) , $one_cat_data->cat_name );
							printf( '<div class="nav-cat">%s</div>', $cat_links );
						}
					?>
				</div>
			</div>
		</div>
	</section>