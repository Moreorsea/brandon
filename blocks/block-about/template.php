<?php
/**
 * Block Name: About Me
 * Description: Блок "О нас" с настраиваемым контентом
 */
	$left_column = get_field('left-column');
	$center_column = get_field('center-column');
	$right_column = get_field('right-column');
	$webdesign = get_field('web-design');
	$development = get_field('development');
	$painting = get_field('painting');
	$marketing = get_field('marketing');

	if (!$left_column) {
		$left_column = 'Значение еще не завезли';
	}
	if (!$center_column) {
		$center_column = 'Значение для центральной колонки еще не завезли';
	}
	if (!$right_column) {
		$right_column = 'Значение для правой колонки еще не завезли';
	}
	if(!$webdesign) {
		$webdesign = 'Web-design';
	}

	if(!$development) {
		$development = 'Development';
	}

	if(!$painting) {
		$painting = 'Painting';
	}

	if(!$marketing) {
		$marketing = 'Marketing';
	}

 ?>
<section id="about">
		<div class="container">
			<div class="row">
				<div class="section_header wow zoomIn" data-wow-delay="0.3s">
					<h2>About me</h2>
				</div>
				<div class="col-md-4 col-sm-4 small_screen wow fadeInUp" data-wow-delay="0.2s">
					<p><?php echo wp_kses_post($left_column); ?></p>
				</div>
				<div class="col-md-4 col-sm-4 small_screen wow fadeInUp" data-wow-delay="0.4s">
					<p><?php echo wp_kses_post($center_column); ?></p>
				</div>
				<div class="col-md-4 col-sm-4 small_screen wow fadeInUp" data-wow-delay="0.6s">
					<p><?php echo wp_kses_post($right_column); ?></p>
				</div>
			</div><!-- end row -->
			<div class="row about_block">
				<div class="col-md-3 col-sm-3 wow fadeInUp" data-wow-delay="0.2s">
					<div class="about_block_border">
						<img src="<?php echo B_IMG_DIR ?>/icon1.png" alt="">
						<h4>WEB DESIGN</h4>
						<p><?php echo wp_kses_post($webdesign); ?></p>
					</div>
				</div>
				<div class="col-md-3 col-sm-3 wow fadeInUp" data-wow-delay="0.4s">
					<div class="about_block_border">
						<img src="<?php echo B_IMG_DIR ?>/icon2.png" alt="">
						<h4>DEVELOPMENT</h4>
						<p><?php echo wp_kses_post($development); ?></p>
					</div>
				</div>
				<div class="col-md-3 col-sm-3 wow fadeInUp" data-wow-delay="0.6s">
					<div class="about_block_border">
						<img src="<?php echo B_IMG_DIR ?>/icon3.png" alt="">
						<h4>PAINTING</h4>
						<p><?php echo wp_kses_post($painting); ?></p>
					</div>
				</div>
				<div class="col-md-3 col-sm-3 wow fadeInUp" data-wow-delay="0.8s">
					<div class="about_block_border">
						<img src="<?php echo B_IMG_DIR ?>/icon4.png" alt="">
						<h4>MARKETING</h4>
						<p><?php echo wp_kses_post($marketing); ?></p>
					</div>
				</div>
			</div><!-- end row -->
		</div><!-- end container -->
	</section>
	<!-- End Section About -->