<?php

$title = get_field('accordion_label');

$attrs = [];
if (! empty($block['anchor'])) {
    $attrs['id'] = $block['anchor'];
}

?>

<section class="block-accordion container" <?php the_attrs($attrs); ?>>
    <div class="block-accordion__content container container--grid">
        <div class="column-1"></div>
        <div class="column-11">
            <h2 class="block-accordion__title"><?= $title; ?></h2>
        </div>
    </div>
    <div class="block-accordion__wrapper">
        <div class="block-accordion__wrapper-overflow">
            <div class="block-accordion__item">
                <InnerBlocks />
            </div>
        </div>
    </div>
</section>
