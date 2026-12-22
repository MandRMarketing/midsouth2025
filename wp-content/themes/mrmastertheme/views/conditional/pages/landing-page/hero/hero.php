<?php
//Landing page hero: full-width photo with a dark overlay, H1, highlighted rate, short intro, & buttons
$title_area = get_field('title_area');
$title = !empty($title_area['page_title']) ? $title_area['page_title'] : get_the_title();
$hero = get_field('landing_hero');
$hero = is_array($hero) ? $hero : [];
$image_id = $hero['image'] ?? 0;
$buttons = $hero['buttons'] ?? [];
?>
<header class="landing-hero">
    <?php
    if ($image_id) {
        echo wp_get_attachment_image($image_id, 'full', false, [
            'class' => 'landing-hero__image',
            'alt' => '',
            'sizes' => '100vw',
            'loading' => 'eager',
            'fetchpriority' => 'high',
        ]);
    }
    ?>
    <div class="landing-hero__inner">
        <div class="landing-hero__content">
            <h1><?= esc_html($title) ?></h1>
            <?php if (!empty($hero['rate_highlight'])) : ?>
                <p class="landing-hero__rate"><?= esc_html($hero['rate_text'] ?? '') ?> <strong><?= esc_html($hero['rate_highlight']) ?></strong></p>
            <?php endif; ?>
            <?php if (!empty($hero['subheading'])) : ?>
                <p class="landing-hero__subheading"><?= esc_html($hero['subheading']) ?></p>
            <?php endif; ?>
            <?php if (!empty($hero['intro'])) : ?>
                <p class="landing-hero__intro"><?= esc_html($hero['intro']) ?></p>
            <?php endif; ?>
            <?php if ($buttons) : ?>
                <div class="landing-hero__buttons">
                    <?php foreach ($buttons as $button) : ?>
                        <a class="button<?= $button['style'] === 'outline' ? ' button--outline' : '' ?>" href="<?= esc_url($button['link']) ?>"><?= esc_html($button['label']) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
