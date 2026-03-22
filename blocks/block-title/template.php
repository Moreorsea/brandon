<?php
$title = get_field('my_title_field');
?>
<div class="container">
    <div class="my-custom-block">
        <h1><?php echo esc_html($title); ?></h1>
    </div>
</div>
