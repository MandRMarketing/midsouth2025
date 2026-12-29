<?php
//These anchors match the section IDs used on every landing page
$landing_links = [
    '#rates' => 'Rates',
    '#calculator' => 'Calculator',
    '#faqs' => 'FAQs',
    '#application' => 'Loan Application',
];
?>
<ul class="landing-links">
    <?php foreach ($args['extra_links'] ?? [] as $extra_link) : ?>
        <li><a href="<?= esc_url($extra_link['link']) ?>"><?= esc_html($extra_link['label']) ?></a></li>
    <?php endforeach; ?>
    <?php foreach ($landing_links as $anchor => $label) : ?>
        <li><a href="<?= $anchor ?>"><?= $label ?></a></li>
    <?php endforeach; ?>
</ul>
