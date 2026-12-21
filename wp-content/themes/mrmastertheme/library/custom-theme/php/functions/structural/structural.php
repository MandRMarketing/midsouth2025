<?php
    //The Events Calendar plugin's options for customizing their templates creates a conflict with our new M&R theme directory structure. So, we'd like to avoid customizing templates their way unless absolutely necessary. By default, their views lack a <main> tag, which is essential for our <header>'s fixed styling. We call a function based on post type that will open the <main> in header.php, & close it in footer.php:
    function mandr_open_semantic_main_tag() {
        echo '<main id="main" class="primary-content">';
    }

    function mandr_close_semantic_main_tag() {
        echo '</main>';
    }

    //Builds the opening tag, closing tag, & hidden settings <span> tags that every page-builder module needs, from the current flexible content row. The <span> tags follow the same data-attribute pattern the CSS structural systems read.
    function mandr_get_module_wrapper($base_class) {
        $tag_type = in_array(get_sub_field('tag_type'), ['section', 'aside', 'div'], true) ? get_sub_field('tag_type') : 'section';
        $identifiers = get_sub_field('unique_identifiers');
        $id = $identifiers['id'] ?? '';
        $class_names = trim($base_class . ' ' . ($identifiers['class_names'] ?? ''));

        $padding = get_sub_field('padding');
        $settings = '<span class="padding"';
        foreach (['top_padding_desktop', 'bottom_padding_desktop', 'top_padding_mobile', 'bottom_padding_mobile'] as $side) {
            $settings .= ' data-' . str_replace('_', '-', $side) . '="' . esc_attr($padding[$side] ?? '') . '"';
        }
        $settings .= '><span class="validator-text" data-nosnippet>padding settings</span></span>';

        return [
            'open' => '<' . $tag_type . ($id ? ' id="' . esc_attr($id) . '"' : '') . ' class="' . esc_attr($class_names) . '">',
            'close' => '</' . $tag_type . '>',
            'container_settings' => '<span class="container-settings" data-container-width="' . esc_attr(get_sub_field('container_width') ?: 'standard') . '"><span class="validator-text" data-nosnippet>settings</span></span>',
            'module_settings' => '<span class="module-settings" data-nosnippet>' . $settings . mandr_get_background_settings_tag(get_sub_field('background')) . '<span class="validator-text">module settings</span></span>',
        ];
    }

    function mandr_get_background_settings_tag($background) {
        $type = $background['background_type'] ?? '';
        $label = '<span class="validator-text" data-nosnippet>background settings</span></span>';

        if ($type === 'color' && !empty($background['background_color'])) {
            return '<span class="background" style="background-color:' . esc_attr($background['background_color']) . '">' . $label;
        }

        if ($type === 'image' && !empty($background['background_image']['url'])) {
            $style = 'background-image:url(' . esc_url($background['background_image']['url']) . ')';
            $overlay = '';
            if (!empty($background['include_overlay']) && !empty($background['overlay_color'])) {
                $style .= '; --overlay-color:' . $background['overlay_color'];
                $overlay = ' data-background-overlay="true"';
            }
            return '<span class="background" style="' . esc_attr($style) . '"' . $overlay . ' data-background-image-position="' . esc_attr($background['background_image_position'] ?? 'center') . '">' . $label;
        }

        return '';
    }
?>