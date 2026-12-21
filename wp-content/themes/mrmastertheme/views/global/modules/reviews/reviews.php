<?php
$reviews = get_sub_field('reviews');
$intro_content = get_sub_field('intro_content');
$images = get_template_directory_uri() . '/views/global/modules/reviews/assets/images/';

//we're only generating HTML if the module has reviews to display
if ($reviews) :
    $wrapper = mandr_get_module_wrapper('reviews');
    echo $wrapper['open'];
?>
    <div class="container">
        <?php if ($intro_content) : ?>
            <div class="intro-content"><?= $intro_content ?></div>
        <?php endif; ?>
        <ul class="reviews__list">
            <?php foreach ($reviews as $review) : ?>
                <li class="review">
                    <div class="review__top">
                        <img src="<?= $images ?>stars.svg" width="116" height="19" alt="5 out of 5 stars" loading="lazy">
                        <img src="<?= $images ?>google-g.svg" width="24" height="24" alt="Google review" loading="lazy">
                    </div>
                    <blockquote><?= wp_kses_post($review['review']) ?></blockquote>
                    <p class="review__name"><?= esc_html($review['name']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <?= $wrapper['container_settings'] ?>
    </div>
    <?= $wrapper['module_settings'] ?>
<?php
    echo $wrapper['close'];
endif;
?>
