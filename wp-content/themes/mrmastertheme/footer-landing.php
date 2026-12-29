<?php
//Slim footer for paid-traffic landing pages (page category: landing-page). Loaded with get_footer('landing').
//Medallia is left out on purpose, the same way footer.php leaves it out of /loan-application/: these pages embed the loan application.
$copyright_name = get_field('landing_footer_name') ?: get_bloginfo('name');
$footer_links = get_field('landing_footer_links') ?: [];
$certifications = get_field('certifications', 'options');
?>
<footer class="footer--landing">
    <div class="landing-footer">
        <?php if ($certifications) : ?>
            <ul class="landing-footer__certifications">
                <?php foreach ($certifications as $certification) : ?>
                    <li>
                        <?php if (!empty($certification['icon']['url'])) : ?>
                            <img src="<?= esc_url($certification['icon']['url']) ?>" alt="<?= esc_attr($certification['icon']['alt']) ?>" loading="lazy">
                        <?php endif; ?>
                        <div><?= $certification['description'] ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="landing-footer__middle">
            <?php get_template_part('views/global/widgets/site-logo-home-link/site-logo-home-link-standard'); ?>
            <nav aria-label="Footer">
                <?php get_template_part('views/global/header/navigation/landing-menu/landing-menu-links', null, ['extra_links' => $footer_links]); ?>
            </nav>
        </div>
        <div class="landing-footer__legal">
            <p>&copy; <?= wp_date('Y') ?> <?= esc_html($copyright_name) ?>. All rights reserved.</p>
            <a href="<?= esc_url(home_url('/privacy-policy/')) ?>">Privacy Policy</a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>

</html>
