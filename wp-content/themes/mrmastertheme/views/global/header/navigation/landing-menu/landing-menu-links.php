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
    <?php foreach ($landing_links as $anchor => $label) : ?>
        <li><a href="<?= $anchor ?>"><?= $label ?></a></li>
    <?php endforeach; ?>
</ul>
