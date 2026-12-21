<?php
//note: class names here can't start with "icon-", because the theme's icon font targets [class^='icon-']
$content = get_sub_field('content');
$items = get_sub_field('items');
$image = get_sub_field('image');
$image_position = get_sub_field('image_position') ?: 'right';

//we're only generating HTML if the module has a list to display
if ($items) :
    $wrapper = mandr_get_module_wrapper('list-with-icons');
    echo $wrapper['open'];
?>
    <div class="container">
        <div class="list-with-icons__columns" data-image-position="<?= esc_attr($image_position) ?>">
            <div class="list-with-icons__content">
                <?= $content ?>
                <ul class="list-with-icons__items">
                    <?php foreach ($items as $item) : ?>
                        <li>
                            <?php if ($item['icon']) : ?>
                                <img src="<?= esc_url($item['icon']['url']) ?>" width="38" height="38" alt="" loading="lazy">
                            <?php endif; ?>
                            <span><?= esc_html($item['text']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
            if ($image) {
                echo wp_get_attachment_image($image['ID'], 'full', false, [
                    'class' => 'list-with-icons__image',
                    'sizes' => '(max-width: 1024px) 100vw, 600px',
                    'loading' => 'lazy',
                ]);
            }
            ?>
        </div>
        <?= $wrapper['container_settings'] ?>
    </div>
    <?= $wrapper['module_settings'] ?>
<?php
    echo $wrapper['close'];
endif;
?>
