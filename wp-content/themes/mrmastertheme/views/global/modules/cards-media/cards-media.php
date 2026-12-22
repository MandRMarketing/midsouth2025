<?php
$cards = get_sub_field('cards');
$intro_content = get_sub_field('intro_content');
$outro_content = get_sub_field('outro_content');
$column_count = get_sub_field('column_count') ?: 'three';
$image_position = get_sub_field('image_position') ?: 'top';
$staggered = get_sub_field('staggered');

//we're only generating HTML if the module has cards to display
if ($cards) :
    $wrapper = mandr_get_module_wrapper('cards-media');
    echo $wrapper['open'];
?>
    <div class="container">
        <?php if ($intro_content) : ?>
            <div class="intro-content"><?= $intro_content ?></div>
        <?php endif; ?>
        <ul
            class="cards-media__grid"
            data-columns="<?= esc_attr($column_count) ?>"
            data-image-position="<?= esc_attr($image_position) ?>"
            data-staggered="<?= $staggered ? 'true' : 'false' ?>">
            <?php
            foreach ($cards as $card) :
                $media_type = $card['media_type'] ?: 'none';
            ?>
                <li class="media-card media-card--<?= esc_attr($media_type) ?>">
                    <?php
                    if ($media_type === 'image' && $card['image']) {
                        echo wp_get_attachment_image($card['image']['ID'], 'full', false, [
                            'class' => 'media-card__image',
                            'sizes' => '(max-width: 768px) 100vw, 405px',
                            'loading' => 'lazy',
                        ]);
                    }
                    ?>
                    <div class="media-card__content">
                        <?php if ($media_type === 'icon' && $card['image']) : ?>
                            <img class="media-card__icon" src="<?= esc_url($card['image']['url']) ?>" width="48" height="48" alt="" loading="lazy">
                        <?php endif; ?>
                        <?php if ($card['eyebrow']) : ?>
                            <p class="media-card__eyebrow"><?= esc_html($card['eyebrow']) ?></p>
                        <?php endif; ?>
                        <?= $card['content'] ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($outro_content) : ?>
            <div class="outro-content"><?= $outro_content ?></div>
        <?php endif; ?>
        <?= $wrapper['container_settings'] ?>
    </div>
    <?= $wrapper['module_settings'] ?>
<?php
    echo $wrapper['close'];
endif;
?>
