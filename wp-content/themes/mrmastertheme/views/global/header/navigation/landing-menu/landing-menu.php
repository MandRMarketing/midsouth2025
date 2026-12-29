<div class="landing-menu">
    <?php get_template_part('views/global/widgets/site-logo-home-link/site-logo-home-link-standard'); ?>
    <button type="button" class="landing-menu__toggle" aria-expanded="false" aria-controls="landing-nav">
        <span data-visually-hidden="true">Menu</span>
        <span class="landing-menu__bars" aria-hidden="true"></span>
    </button>
    <nav id="landing-nav" class="landing-menu__nav" aria-label="Main">
        <?php get_template_part('views/global/header/navigation/landing-menu/landing-menu-links'); ?>
        <a class="button" href="#application">Apply Now</a>
    </nav>
</div>
