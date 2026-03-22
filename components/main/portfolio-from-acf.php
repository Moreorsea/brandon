<section class="portfolio" id="portfolio">
		<div class="container">
			<div class="section-title">
				<div class="section_header wow zoomIn" data-wow-delay="0.3s">
					<h2>My portfolio: получение типа записи портфолио из acf</h2>
				</div>
				<div class="portfolio_filter">
					<ul>
						<li class="select-cat" data-filter="*">All</li>
						<li data-filter=".web-design">Web Design</li>
						<li data-filter=".aplication">Applications</li>
						<li data-filter=".development">Development</li>
					</ul>
				</div>
			</div>
			<!--Portfolio Items-->
			<div class="row">
				<div class="col-md-12 col-sm-12 col-xs-12">
					<div class="isotope_items row">
						<?php
							$args = [
								'post_type'      => 'portfolio',
								'posts_per_page' => -1,
							];

							$query = new WP_Query($args);
						?>

            <?php if ($query->have_posts()) : ?>
							<?php while ($query->have_posts()) : $query->the_post(); ?>
								<a href="<?php the_post_thumbnail_url([360, 360]); ?>" class="single_item link col-md-4 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
								<h2><?php the_title(); ?></h2>
								<?php the_post_thumbnail('medium'); ?>
									<!-- <img src="<?php
                		$large_image_url = wp_get_attachment_image_src(get_post_thumbnail_id(), "large");
                		echo $large_image_url[0];
              			?>" alt=""> -->
								</a>
							<?php endwhile; ?>
						<?php else : ?>
							<p>Новостей нет</p>
						<?php endif ; ?>
					</div>
				</div>
			</div>
		</div>
	</section>