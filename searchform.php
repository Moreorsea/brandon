<?php
/**
 * Custom search form
 *
 * @package your-theme-name
 */
$unique_id = esc_attr(uniqid('search-form-'));
?>

<form role="search" method="get" id="searchform" action="<?php echo home_url( '/' ) ?>" >
  <div class="search-form  fullwidth">
		<div class="form-group">
      <input type="text" value="<?php echo get_search_query() ?>" name="s" id="<?php echo $unique_id; ?>" placeholder="Enter keyword" class="form-control" />
      <input type="submit" class="btn btn-search" id="searchsubmit" value="" />
      <!-- <button class="btn btn-search"><i class="fa fa-search"></i></button> -->
		</div>
	</div>
</form>