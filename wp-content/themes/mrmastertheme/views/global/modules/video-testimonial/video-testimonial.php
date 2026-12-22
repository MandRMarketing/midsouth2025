<?php
$video_link = get_sub_field('video_link');
$poster_image = get_sub_field('poster_image');
$quote = get_sub_field('quote');
$name = get_sub_field('name');

if ($quote || $video_link) :
    //the video player's poster image is optional, & falls back to the platform's own thumbnail
    $poster = $poster_image ? [
        'poster_image_url' => $poster_image['url'],
        'poster_image_width' => $poster_image['width'],
        'poster_image_height' => $poster_image['height'],
        'poster_image_alt' => $poster_image['alt'],
    ] : [];
    $wrapper = mandr_get_module_wrapper('video-testimonial');
    echo $wrapper['open'];
?>
    <div class="container">
        <div class="video-testimonial__columns">
            <div class="video-testimonial__video">
                <?= mandr_video_player($video_link, $poster, esc_html('Play video testimonial' . ($name ? ' from ' . $name : ''))) ?>
            </div>
            <figure class="video-testimonial__quote">
                <blockquote><?= $quote ?></blockquote>
                <?php if ($name) : ?>
                    <figcaption><?= esc_html($name) ?></figcaption>
                <?php endif; ?>
            </figure>
        </div>
        <?= $wrapper['container_settings'] ?>
    </div>
    <?= $wrapper['module_settings'] ?>
<?php
    echo $wrapper['close'];
endif;
?>
