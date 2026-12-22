<?php
//Slim header for paid-traffic landing pages (page category: landing-page). Loaded with get_header('landing').
//It keeps the site's analytics, schema & wp_head, but swaps the full navigation for a logo, on-page anchors, & one call to action.
?>
<!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <link rel="preconnect" href="https://www.googletagmanager.com">

    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Midsouth Federal Credit Union" />
    <link rel="manifest" href="/site.webmanifest" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <?php
    //GTM Container Script pt 1.
    get_template_part('views/global/widgets/google-tag-manager/container-script-head');

    //Structured Data Schema - Organization Info
    get_template_part('views/conditional/pages/front-page/schema/organization');

    wp_head();
    ?>
    <script src=https://px.premion.com/pixel.js?pxid=680b8e62064820ee51866464></script>
</head>

<body <?php body_class(); ?>>
    <?php
    //GTM Container Script pt 2.
    get_template_part('views/global/widgets/google-tag-manager/container-script-body');
    wp_body_open();
    ?>

    <header id="header" class="header header--landing">
        <?php
        if (is_emergency_message_enabled()) {
            get_template_part('views/global/widgets/emergency-message/emergency-message');
        }
        ?>
        <a class="skip-content" href="#main" title="Skip navigation menu links to go to main content of page" tabindex="0" data-visually-hidden="true">Skip navigation menu links to go to main content of page</a>
        <?php get_template_part('views/global/header/navigation/landing-menu/landing-menu'); ?>
    </header>
