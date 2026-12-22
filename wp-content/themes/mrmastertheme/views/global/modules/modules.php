<?php
//if an ID is passed as an argument to this file, use it
if (isset($args['id'])) {
    $ID = $args['id'];
} else {
    $ID = false;
}

if (have_rows('modules', $ID)) :

    while (have_rows('modules', $ID)) : the_row();

        //Standard Content Module 
        if (get_row_layout() == 'standard_content') :
            get_template_part('views/global/modules/standard-content/standard-content');

        //Background Start
        elseif (get_row_layout() == 'background_start') :
            get_template_part('views/global/modules/background-start/background-start');

        //Background Stop
        elseif (get_row_layout() == 'background_stop') :
            get_template_part('views/global/modules/background-stop/background-stop');

        //Reviews
        elseif (get_row_layout() == 'reviews') :
            get_template_part('views/global/modules/reviews/reviews');

        //Video Testimonial
        elseif (get_row_layout() == 'video_testimonial') :
            get_template_part('views/global/modules/video-testimonial/video-testimonial');

        //Cards - Image or Icon
        elseif (get_row_layout() == 'cards_media') :
            get_template_part('views/global/modules/cards-media/cards-media');

        //Icon List with Image
        elseif (get_row_layout() == 'icon_list') :
            get_template_part('views/global/modules/icon-list/icon-list');

        //Loan Calculator
        elseif (get_row_layout() == 'loan_calculator') :
            get_template_part('views/global/modules/loan-calculator/loan-calculator');

        //Callout
        elseif (get_row_layout() == 'callout') :
            get_template_part('views/global/modules/callout/callout');

        //Blog Slider
        elseif (get_row_layout() == 'slider_blog') :
            get_template_part('views/global/modules/blog-slider/blog-slider');

        //Curved Top Slider
        elseif (get_row_layout() == 'slider_curved_top') :
            get_template_part('views/global/modules/curved-top-slider/curved-top-slider');

        //Cards
        elseif (get_row_layout() == 'cards') :
            get_template_part('views/global/modules/cards/cards');

        //Cards - Images Hover
        elseif (get_row_layout() == 'cards_images_hover_effect') :
            get_template_part('views/global/modules/cards-images-hover/cards-images-hover');

        //Cards - Links
        elseif (get_row_layout() == 'cards_links') :
            get_template_part('views/global/modules/cards-links/cards-links');

        //Full Width - Card Icons
        elseif (get_row_layout() == 'full_width_card_icons') :
            get_template_part('views/global/modules/full-width-card-icons/full-width-card-icons');

        //Full Width - Two Columns
        elseif (get_row_layout() == 'full_width_two_columns') :
            get_template_part('views/global/modules/full-width-two-columns/full-width-two-columns');

        //History Timeline
        elseif (get_row_layout() == 'history_timeline') :
            get_template_part('views/global/modules/history-timeline/history-timeline');

        //Locations
        elseif (get_row_layout() == 'locations') :
            get_template_part('views/global/modules/locations/locations');

        //Rates List
        elseif (get_row_layout() == 'rates_list') :
            get_template_part('views/global/modules/rates-list/rates-list');

        // Stats List
        elseif (get_row_layout() == 'stats_list') :
            get_template_part('views/global/modules/stats-list/stats-list');

        //Table
        elseif (get_row_layout() == 'table') :
            get_template_part('views/global/modules/table/table');

        //Toggles
        elseif (get_row_layout() == 'toggles') :
            get_template_part('views/global/modules/toggles/toggles');

        endif;

    endwhile;

endif;
