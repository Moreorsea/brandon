<section class="portfolio" id="portfolio">
		<div class="container">
			<div class="section-title">
				<div class="section_header wow zoomIn" data-wow-delay="0.3s">
					<h2>My portfolio: получение по id рубрики</h2>
				</div>
				<div class="portfolio_filter">
					<ul>
						<li class="select-cat" data-filter="*">All</li>
						<?php
						$tags = get_tags(array(
							'hide_empty' => false
						));

						if($tags) :?>
							<?php foreach($tags as $tag) : ?>
								<li data-filter=".<?php echo $tag->name; ?>"><?php echo $tag->name; ?></li>
							<?php endforeach; ?>
						<?php else : ?>
							<p>Метки еще не созданы</p>
						<?php endif; ?>
					</ul>
				</div>
			</div>
			<!--Portfolio Items-->
			<div class="row">
				<div class="col-md-12 col-sm-12 col-xs-12">
					<div class="isotope_items row">
						<!-- получение по id рубрики -->
            <?php if (have_posts()) : query_posts("cat=4");
              while(have_posts()) : the_post(); ?>
						<!-- Item -->
						<a href="<?php the_post_thumbnail_url([360, 360]); ?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp
            <?php
              $tags = wp_get_post_tags($post->ID);
              if ($tags) {
                foreach ($tags as $tag) {
                  echo ' ' . $tag->name;
                }
              }
            ?>" data-wow-delay="0.3s">
							<img src="<?php
                $large_image_url = wp_get_attachment_image_src(get_post_thumbnail_id(), "large");
                echo $large_image_url[0];
              ?>" alt="">
						</a>

            <?php endwhile; endif; wp_reset_query(); ?>
					</div>
				</div>
			</div>
		</div>
	</section>