<?php
/**
 * Creates or updates the three loan landing pages, their images, and the "Message MidSouth" form.
 *
 * Dry run (default):  wp eval-file build-plan/landing-pages/populate.php
 * Write:              wp eval-file build-plan/landing-pages/populate.php commit
 *
 * Safe to run more than once: pages are matched by path, images by the _lp_asset meta key, & the form by its title.
 * It overwrites the landing pages' modules, so don't re-run it after someone has edited them in wp-admin.
 * Only runs on a .local site, or on production when "live" is passed as well ("live" alone is a dry run there).
 */

if (!defined('WP_CLI') || !WP_CLI) exit;

$host = (string) wp_parse_url(home_url(), PHP_URL_HOST);
$live = in_array('live', $args ?? [], true);
if ($live ? $host !== 'www.midsouthfcu.org' : substr($host, -6) !== '.local') {
    WP_CLI::error("This script only runs on a .local site, or on www.midsouthfcu.org with \"live\". This one is $host.");
}

$commit = in_array('commit', $args ?? [], true);

//same recipient as the site's Contact Form on production; a placeholder everywhere else
$form_recipient = $live ? 'moreinformation@midsouthfcu.org' : 'landing-page-placeholder@example.com';

$jotform_script = '<script type="text/javascript" src="https://form.jotform.com/jsform/260716264091051"></script>';
$modules_field_key = 'field_6973d68ba6a50';
$title_area_field_key = 'field_6973d68ba2fb5';

$grey = '#f2f2f2';
$dark_grey = '#d9d9d9';

/* ---------- Images ---------- */

$alt_text = [
    'lp-card-family-car.jpg' => 'Smiling parents and child riding in a car',
    'lp-card-mobile-card.jpg' => 'Person holding a MidSouth debit card and a phone showing the MidSouth app',
    'lp-card-dealership.jpg' => 'Car keys being handed over at a dealership desk',
    'lp-step-apply.jpg' => 'Couple using a laptop at their kitchen counter',
    'lp-step-decision.jpg' => 'Loan application form stamped approved',
    'lp-step-funds.jpg' => 'Phone showing the MidSouth app',
    'lp-step-shop.jpg' => 'Smiling driver being handed the keys to a car',
    'lp-step-payoff.jpg' => 'Lender reviewing paperwork with a customer',
    'lp-checklist-auto.jpg' => 'Person filling out paperwork next to a toy car',
    'lp-checklist-personal.jpg' => 'Two people reviewing and signing a form',
    'lp-life-moments.jpg' => 'Engagement ring being placed on a finger',
    'lp-poster-donna.jpg' => 'MidSouth member Donna B.',
    'lp-poster-eric.jpg' => 'MidSouth member Eric R.',
    'lp-poster-ashley.jpg' => 'MidSouth member Ashley R.',
];

require_once ABSPATH . 'wp-admin/includes/image.php';

//keep Imagify from sending these images to its API while the script runs
add_filter('imagify_auto_optimize_attachment', '__return_false', 999);

$images = [];
foreach (glob(__DIR__ . '/assets/*.{jpg,webp,svg}', GLOB_BRACE) as $file) {
    $name = basename($file);
    $existing = get_posts(['post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_lp_asset', 'meta_value' => $name, 'fields' => 'ids', 'numberposts' => 1]);

    if ($existing) {
        $images[$name] = $existing[0];
        //refresh the file if the source changed
        $target = get_attached_file($existing[0]);
        if ($commit && $target && (!file_exists($target) || md5_file($target) !== md5_file($file))) {
            copy($file, $target);
            if (substr($name, -4) !== '.svg') wp_update_attachment_metadata($existing[0], wp_generate_attachment_metadata($existing[0], $target));
            WP_CLI::log("image updated: $name");
        }
        continue;
    }

    if (!$commit) {
        WP_CLI::log("would import image: $name");
        $images[$name] = 0;
        continue;
    }

    $uploads = wp_upload_dir();
    $target = $uploads['path'] . '/' . wp_unique_filename($uploads['path'], $name);
    if (!copy($file, $target)) WP_CLI::error("Could not copy $name");

    $types = ['jpg' => 'image/jpeg', 'webp' => 'image/webp', 'svg' => 'image/svg+xml'];
    $id = wp_insert_attachment([
        'post_title' => ucwords(str_replace(['lp-', '-'], ['', ' '], pathinfo($name, PATHINFO_FILENAME))) . ' (landing pages)',
        'post_mime_type' => $types[pathinfo($name, PATHINFO_EXTENSION)],
        'post_status' => 'inherit',
    ], $target, 0, true);
    if (is_wp_error($id)) WP_CLI::error($id->get_error_message());

    if (substr($name, -4) !== '.svg') wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $target));
    update_post_meta($id, '_lp_asset', $name);
    update_post_meta($id, '_wp_attachment_image_alt', $alt_text[$name] ?? '');
    $images[$name] = $id;
    WP_CLI::log("image imported: $name ($id)");
}

$img = function ($name) use ($images) {
    if (!array_key_exists($name, $images)) WP_CLI::error("Missing image: $name");
    return $images[$name];
};

/* ---------- "Message MidSouth" form ---------- */

$form_title = 'Landing Pages: Message MidSouth';
$form_id = 0;
foreach (GFAPI::get_forms(null) as $existing_form) {
    if ($existing_form['title'] === $form_title) $form_id = (int) $existing_form['id'];
}

$thanks = '<h2>Thank You for Contacting Us!</h2>
<p>Your message has been sent to a MidSouth team member, who will review it and respond shortly.</p>
<p>In the meantime, visit us at midsouthfcu.org to explore all of our products and member benefits.</p>';

$field = function ($id, $type, $label, $extra = []) {
    return array_merge([
        'id' => $id,
        'type' => $type,
        'label' => $label,
        'isRequired' => true,
        'size' => 'large',
        'layoutGridColumnSpan' => 6,
    ], $extra);
};

$form = [
    'title' => $form_title,
    'is_active' => true,
    'is_trash' => false,
    'description' => '',
    'labelPlacement' => 'top_label',
    'descriptionPlacement' => 'below',
    'requiredIndicator' => 'asterisk',
    'enableHoneypot' => true,
    'markupVersion' => 2,
    'button' => ['type' => 'text', 'text' => 'Submit'],
    'fields' => [
        $field(1, 'text', 'First name', ['autocompleteAttribute' => 'given-name', 'enableAutocomplete' => true]),
        $field(2, 'text', 'Last name', ['autocompleteAttribute' => 'family-name', 'enableAutocomplete' => true]),
        $field(3, 'phone', 'Phone', ['phoneFormat' => 'standard', 'autocompleteAttribute' => 'tel', 'enableAutocomplete' => true]),
        $field(4, 'email', 'Email', ['autocompleteAttribute' => 'email', 'enableAutocomplete' => true]),
        $field(5, 'textarea', 'Additional Notes', ['isRequired' => false, 'layoutGridColumnSpan' => 12]),
        $field(6, 'html', 'Email notice', [
            'isRequired' => false,
            'layoutGridColumnSpan' => 12,
            'content' => 'Please be aware that email is not a secure form of communication. Please do not include sensitive information such as account number(s), passwords, or PINs.',
        ]),
        $field(7, 'hidden', 'Landing page', ['isRequired' => false, 'defaultValue' => '{embed_post:post_title}', 'layoutGridColumnSpan' => 12]),
    ],
    'confirmations' => [
        'lpconfirmation' => [
            'id' => 'lpconfirmation',
            'name' => 'Default Confirmation',
            'isDefault' => true,
            'type' => 'message',
            'message' => $thanks . '<p><a class="button" href="' . esc_url(home_url('/', 'https')) . '">Visit Website</a></p>',
            'url' => '',
            'pageId' => '',
            'queryString' => '',
        ],
    ],
    'notifications' => [
        'lpnotification' => [
            'id' => 'lpnotification',
            'name' => 'MidSouth team notification',
            'service' => 'wordpress',
            'event' => 'form_submission',
            'toType' => 'email',
            'to' => $form_recipient,
            'from' => 'noreply@midsouthfcu.org',
            'fromName' => 'MidSouth Community FCU',
            'replyTo' => '{Email:4}',
            'subject' => 'New message from {Landing page:7}',
            'message' => '{all_fields}',
            'isActive' => true,
        ],
        'lpthankyou' => [
            'id' => 'lpthankyou',
            'name' => 'Confirmation email to visitor',
            'service' => 'wordpress',
            'event' => 'form_submission',
            'toType' => 'field',
            'to' => '4',
            'from' => 'noreply@midsouthfcu.org',
            'fromName' => 'MidSouth Community FCU',
            'replyTo' => '',
            'subject' => 'Thank You for Contacting Us!',
            'message' => $thanks . '<p><a href="https://www.midsouthfcu.org/">Visit Website</a></p>',
            'isActive' => true,
        ],
    ],
];

if ($commit) {
    if ($form_id) {
        $form['id'] = $form_id;
        $result = GFAPI::update_form($form, $form_id);
    } else {
        $result = GFAPI::add_form($form);
        if (!is_wp_error($result)) $form_id = (int) $result;
    }
    if (is_wp_error($result)) WP_CLI::error($result->get_error_message());
    WP_CLI::log("form saved: $form_title ($form_id)");
} else {
    WP_CLI::log(($form_id ? "would update form $form_id" : 'would create form') . ": $form_title");
}

/* ---------- Module builders ---------- */

$padding = function ($top = 'double', $bottom = 'double') {
    return ['top_padding_desktop' => $top, 'bottom_padding_desktop' => $bottom, 'top_padding_mobile' => $top, 'bottom_padding_mobile' => $bottom];
};
$background = function ($color = '', $image = 0) {
    return [
        'background_type' => $image ? 'image' : ($color ? 'color' : 'transparent'),
        'background_color' => $image ? '' : $color,
        'background_image' => $image ?: '',
        'background_image_position' => 'right',
        'include_overlay' => 0,
        'overlay_color' => '',
    ];
};
$text_color = ['headings_color' => '', 'body_text_color' => '', 'link_color' => '', 'link_hover_color' => ''];

$common = function ($id = '', $class = '', $color = '', $width = 'standard', $top = 'double', $image = 0) use ($padding, $background) {
    return [
        'tag_type' => 'section',
        'container_width' => $width,
        'unique_identifiers' => ['id' => $id, 'class_names' => $class],
        'padding' => $padding($top),
        'background' => $background($color, $image),
    ];
};
$button = function ($label, $link = '#application') {
    return '<p><a class="button" href="' . $link . '">' . $label . '</a></p>';
};
$intro = function ($heading, $copy = '') {
    return "<h2>$heading</h2>" . ($copy ? "<p>$copy</p>" : '');
};

$reviews = function ($heading, $items) use ($common, $intro) {
    return ['acf_fc_layout' => 'reviews', 'intro_content' => $intro($heading), 'reviews' => array_map(function ($item) {
        return ['name' => $item[0], 'review' => '“' . $item[1] . '”'];
    }, $items)] + $common();
};
$video = function ($youtube_id, $poster, $quote, $name) use ($common) {
    return ['acf_fc_layout' => 'video_testimonial', 'video_link' => "https://www.youtube.com/watch?v=$youtube_id", 'poster_image' => $poster, 'quote' => $quote, 'name' => $name] + $common('', 'lp-dots', '', 'standard', 'none');
};
//$cards: [heading, copy, media type, image ID, eyebrow]
$cards = function ($intro_content, $items, $columns, $settings, $extra = []) {
    return $extra + ['acf_fc_layout' => 'cards_media', 'intro_content' => $intro_content, 'column_count' => $columns, 'image_position' => 'top', 'staggered' => 0, 'outro_content' => '', 'cards' => array_map(function ($item) {
        return ['content' => "<h3>{$item[0]}</h3><p>{$item[1]}</p>", 'media_type' => $item[2] ?? 'none', 'image' => $item[3] ?? '', 'eyebrow' => $item[4] ?? ''];
    }, $items)] + $settings;
};
//$columns: header => cells
$table = function ($intro_content, $columns, $outro, $highlighted, $settings) {
    $rows = [];
    foreach ($columns as $header => $cells) {
        $rows[] = ['column_header' => $header, 'rows' => array_map(function ($cell) {
            return ['cell' => $cell];
        }, $cells)];
    }
    return ['acf_fc_layout' => 'table', 'table_header' => '', 'intro_content' => $intro_content, 'columns' => $rows, 'outro_content' => $outro, 'highlighted_column' => (string) $highlighted] + $settings;
};
$calculator = function ($type, $intro_content, $disclaimer, $outro) use ($common) {
    return ['acf_fc_layout' => 'loan_calculator', 'calculator_type' => $type, 'intro_content' => $intro_content, 'disclaimer' => $disclaimer, 'outro_content' => $outro] + $common('calculator');
};
$list = function ($content, $items, $image, $position, $settings) {
    return ['acf_fc_layout' => 'icon_list', 'content' => $content, 'image' => $image, 'image_position' => $position, 'items' => array_map(function ($item) {
        return ['icon' => $item[0], 'text' => $item[1]];
    }, $items)] + $settings;
};
$band = function ($content) use ($padding, $background, $text_color) {
    return [
        'acf_fc_layout' => 'callout',
        'content' => $content,
        'tag_type' => 'section',
        'unique_identifiers' => ['id' => '', 'class_names' => ''],
        'module_background' => $background(),
        'module_padding' => $padding(),
        'container_width' => 'slim',
        'container_background' => ['background_type' => 'transparent', 'background_color' => '', 'background_image' => '', 'background_image_position' => 'center'],
        'container_padding' => $padding('none', 'none'),
        'text_color' => $text_color,
    ];
};
$faqs = function ($intro_content, $items) use ($common, $grey, $text_color) {
    $toggles = [];
    foreach ($items as $question => $answer) $toggles[] = ['title' => $question, 'content' => "<p>$answer</p>", 'image' => ''];
    return ['acf_fc_layout' => 'toggles', 'add_toggle_sections' => 0, 'intro_content' => $intro_content, 'image' => '', 'toggles' => $toggles, 'column_count' => 'one', 'text_color' => $text_color] + $common('faqs', 'lp-dots-left', $grey, 'slim');
};
$content = function ($rows, $id, $class, $color = '') use ($padding, $background, $text_color) {
    return [
        'acf_fc_layout' => 'standard_content',
        'rows' => $rows,
        'tag_type' => 'section',
        'unique_identifiers' => ['id' => $id, 'class_names' => $class],
        'padding' => $padding(),
        'background' => $background($color),
        'text_color' => $text_color,
    ];
};
$row = function ($html, $width = 'slim') {
    return ['container_width' => $width, 'include_lr_padding' => 0, 'column_count' => 'one', 'column_content_single' => $html, 'reverse_order_mobile' => 0];
};
$application = function ($heading, $copy) use ($content, $row, $intro, $jotform_script) {
    return $content([$row($intro($heading, $copy) . "\n" . $jotform_script)], 'application', 'lp-centered jotform-column');
};
$message = function ($copy) use ($content, $row, $intro, $form_id, $dark_grey) {
    return $content([$row($intro('Message MidSouth', $copy) . "\n[gravityform id=\"$form_id\" title=\"false\" description=\"false\" ajax=\"true\"]")], 'message', 'lp-centered', $dark_grey);
};
$disclosures = function ($paragraphs) use ($content, $row, $grey) {
    //the design shows these without a heading, directly above the footer. The heading is for screen readers.
    return $content([$row('<h2 data-visually-hidden="true">Disclosures</h2><p>' . implode('</p><p>', $paragraphs) . '</p>', 'standard')], 'disclosures', 'lp-disclosures', $grey);
};

/* ---------- Content shared by more than one page ---------- */

$counties = 'Membership is available to anyone who lives, works, or attends school in Baldwin, Bibb, Crawford, Hancock, Houston, Jones, Monroe, Peach, Pulaski, Putnam, Twiggs, Washington, or Wilkinson County.';

//$loan: "an auto loan" or "a personal loan"
$membership = function ($loan) use ($counties) {
    return "Once you join, you can open an iChecking Account and earn dividends on your average daily balance. The more you swipe your debit card, the more you can earn! When you apply for $loan, membership becomes part of the application process. By joining MidSouth, you become a part-owner of a not-for-profit financial cooperative and experience benefits like lower rates, higher dividends, and reduced fees.</p><p>$counties";
};

$comparison = $table(
    $intro('Credit Union vs. Bank: Which Is Better for Your Loan?', 'Banks are owned by stockholders. Credit unions like MidSouth are owned by their members. That means we serve our members and they shape every benefit we can provide.'),
    [
        'Ownership' => ['Who owns it', "How it's run", 'Where earnings go', 'Deposit insurance'],
        'MidSouth' => ['Members, like you', 'Not-for-profit, guided by a member-elected board', 'Back to members through lower loan rates, higher dividends, and reduced fees', 'Federally insured by NCUA'],
        'Typical bank' => ['Stockholders', 'For-profit', 'To stockholders as profits', 'Federally insured by FDIC'],
    ],
    '',
    2,
    $common('', '', $grey)
);

$auto_terms = ['0–36 months', '37–48 months', '49–60 months', '61–72 months', '73–84 months'];
$auto_rates = ['3.75%', '4.10%', '4.10%', '5.00%', '5.90%'];

$auto_apr_disclosure = 'APR – Annual Percentage Rate. Annual Percentage Rate is accurate as of December 14, 2026. Rates listed are our best rates (A+ credit) based on credit approval and our lending requirements. Rates are accurate as of the above date and are subject to change. The actual interest offered may be higher depending on the applicant’s credit rating and other underwriting factors. Terms, conditions, and membership requirements apply. All loans are subject to credit approval. Not valid with auto loans currently financed with MidSouth Community FCU.';
$gap_disclosure = "³GAP and warranty products are not products of the Credit Union and are not obligations of or guaranteed by the Credit Union. GAP or warranties may be purchased from an agent or an insurance company of the Member's choice, and Credit Union makes no representations as to the services of any provider.";

$credit_check_answer = 'Applying for a loan includes a credit check, which can cause a small, temporary change to your score. Our lending team can answer questions before you apply.';
$membership_answer = "Yes, but joining is part of the process. If you live, work, or attend school in one of our 13 Middle Georgia counties, you're eligible.";

// Addresses from the client's dealer PDF, checked 2026-12-30. An empty address had no working website, so the name stays plain text.
$dealers = [
    'ALM Chrysler Dodge Jeep Ram' => 'https://www.almcdjrperry.com/',
    'ALM Kia of Perry' => 'https://www.almkiaperry.com/',
    'Phil Brannen Ford of Perry' => 'https://www.wingateford.com/',
    'Butler Chevrolet' => 'https://www.butlerchevy.com/',
    'Butler Lexus' => 'https://www.butlerlexus.com/',
    'Butler Nissan of Macon' => 'https://butlernissan.com/',
    'Byron Auto Group' => 'https://byronautos.com/',
    'Childre Chevrolet, Buick, GMC' => 'https://www.childrechevy.com/',
    'Dublin Chevrolet, Buick, GMC' => 'https://www.mydublinchevrolet.com/',
    'Five Star Chevrolet, Cadillac, Buick, GMC' => 'https://www.fivestarchevy.net/',
    'Five Star Chrysler, Dodge, Jeep, Ram of Macon' => 'https://www.drivefivestar.com/',
    'Five Star Chrysler, Dodge, Jeep, Ram of Warner Robins' => '',
    'Five Star Ford' => 'https://www.fivestarfordga.com/',
    'Five Star Hyundai' => 'https://www.hyundaiwarnerrobins.com/',
    'Hamby Automotive' => 'https://www.hamby.com/',
    'Hughes Honda' => 'https://www.hugheshonda.com/',
    'Hutchinson Buick, GMC' => 'https://www.hutchinsongmc.com/',
    'Hutchinson Kia' => 'https://www.kiaofmacon.com/',
    'Hyundai of Milledgeville' => 'https://www.hyundaiofmilledgeville.com/',
    'Jackson Automotive Group' => 'https://www.jacksonautomotive.com/',
    'Jeff Smith Chrysler, Dodge, Jeep, Ram' => '',
    'Jeff Smith Ford' => 'https://www.jeffsmithford.com/',
    'Lowe Toyota' => 'https://www.lowetoyota.com/',
    'Pinky’s Auto Sales' => '',
    'Pitts Toyota' => 'https://www.pittstoyota.com/',
    'Riverside Ford' => 'https://www.riversideford.net/',
    'Southern Ford of Thomaston' => 'https://www.southernfordofthomaston.com/',
    'Sutton Acura' => 'https://www.suttonacura.com/',
    'Sutton Chevrolet' => 'https://www.byronchevy.com/',
    'Swans Automotive' => '',
    'Victory Lane Auto Sales' => 'https://victorylaneautos.com/',
    'Volkswagen of Macon' => 'https://www.vwofmacon.com/',
    'Volume Chevrolet' => 'https://www.volumechevrolet.com/',
    'Walsh Honda' => 'https://www.walshhonda.com/',
];
$dealer_items = array_map(fn($name, $url) => '<li>' . ($url ? '<a href="' . esc_url($url) . '">' . $name . '</a>' : $name) . '</li>', array_keys($dealers), $dealers);
$footer_links = function ($loan_label, $loan_path) {
    $links = [];
    foreach ([$loan_label => $loan_path, 'Checking' => '/checking-accounts/', 'Savings' => '/savings-accounts/'] as $label => $link) $links[] = ['label' => $label, 'link' => $link];
    return $links;
};

$refinance_link = wp_make_link_relative(home_url('/lp/auto-refinance/'));

/* ---------- Pages ---------- */

$pages = [];

$pages['auto-loans'] = [
    'post_title' => 'Auto Loans',
    'h1' => 'Go Further With Low Auto Loan Rates From MidSouth',
    'meta_title' => 'Low Auto Loan Rates in Middle Georgia | MidSouth CFCU',
    'meta_description' => 'Get preapproved for a new or used car loan from MidSouth Community FCU. Rates as low as 3.75% APR, plus no payment for 90 days. Apply online today.',
    'hero' => [
        'image' => $img('lp-hero-auto.jpg'),
        'rate_text' => 'as low as',
        'rate_highlight' => '3.75% APR¹',
        'subheading' => 'Plus, make no payment for 90 days!²',
        'intro' => 'Shopping for a new or used car? Get preapproved before you head to the dealership to know your budget and your rate before you start negotiating. Buying your first car? Our lending team walks you through every step without the pressure.',
        'buttons' => [
            ['label' => 'Get Preapproved', 'link' => '#application', 'style' => 'solid'],
            ['label' => 'Calculate Your Loan', 'link' => '#calculator', 'style' => 'outline'],
        ],
    ],
    'modules' => [
        $reviews('5 Stars for MidSouth’s Auto Loans', [
            ['Leticia H.', 'Loan specialist, Bridget, was awesome. She went over and beyond to ensure all of my expectations were met with my auto loan. She was very knowledgeable and thoroughly communicated with me throughout the entire process. I definitely would recommend her to anyone who’s interested in getting a car loan through Midsouth.'],
            ['Lauren S.', 'Janet Malin at the loan center was amazing. She got me a wonderful deal and interest rate!! She was very informative and talked me through the process. I love MidSouth for financing cars anyways, two cars with them and they have just been perfect!'],
            ['Jody V.', 'My daughter moved to Georgia in September. She was leasing her car and planned to buy it when the lease ended. A co-worker suggested she join MidSouth. She walked in today and was approved for the loan. They handled all the paperwork. Much easier than working through the dealer.'],
        ]),
        $video('M1hr2VIgXd0', $img('lp-poster-donna.jpg'), '<p>“That’s the benefit of being a MidSouth member—<strong>I get lower interest rates, great customer service, and a relationship with everyone at my branch.”</strong></p>', 'Donna B.'),
        $table(
            $intro("Today's Auto Loan Rates"),
            ['Term' => $auto_terms, 'APR¹ as low as' => $auto_rates],
            $button('Get Preapproved'),
            0,
            $common('rates', '', $grey)
        ),
        $cards(
            $intro('Why Finance Your Next Car With MidSouth?', "As a not-for-profit credit union, MidSouth works for our members. As a result, we're built to offer lower loan rates, higher dividends, and reduced fees."),
            [
                ['Low Rates, New or Used', 'Rates as low as 3.75% APR¹ on terms up to 60 months, for new and used vehicles.', 'image', $img('lp-card-family-car.jpg')],
                ['No Payment for 90 Days', 'Make your first payment up to 90 days² after you buy, giving your budget room to breathe.', 'icon', $img('lp-icon-paid.svg')],
                ['Bank Anywhere', 'Eight MidSouth branches, plus 30,000+ surcharge-free ATMs and 5,000+ shared credit union branches nationwide.', 'image', $img('lp-card-mobile-card.jpg')],
                ['Bank From Your Phone', 'Apply online, then manage your loan and set up autopay in the MidSouth mobile app.', 'icon', $img('lp-icon-phone.svg')],
                ['Finance at the Dealership', 'Get a MidSouth auto loan right on the showroom floor at participating local dealerships.', 'image', $img('lp-card-dealership.jpg')],
                ['Local Since 1936', 'Founded by two Bibb County school principals and serving Middle Georgia ever since.', 'icon', $img('lp-icon-pin.svg')],
            ],
            'three',
            $common(),
            ['staggered' => 1]
        ),
        $comparison,
        $calculator(
            'auto',
            $intro('Your Car Loan Estimation Calculator: See What MidSouth Can Do for You', "Plug in your numbers for a ballpark idea of how much you'll borrow and what you'll pay each month."),
            'This calculator provides estimates for illustration only and is not a loan offer. Your actual rate and payment depend on credit approval and underwriting.',
            $button('Get Preapproved')
        ),
        $cards(
            $intro('3 Steps To Purchasing Your New Ride', 'Follow these steps to drive off the lot with confidence.'),
            [
                ['Get Preapproved Online', "Tell us about yourself and the vehicle you're shopping for, from your phone or computer.", 'image', $img('lp-step-apply.jpg'), 'Step 1'],
                ['Get Your Decision', 'Our lending team reviews your application and walks you through your rate, term, and monthly payment.', 'image', $img('lp-step-decision.jpg'), 'Step 2'],
                ['Get Your Car', 'Head to the dealership knowing your budget and your financing.', 'image', $img('lp-step-shop.jpg'), 'Step 3'],
            ],
            'three',
            $common('', '', $grey),
            ['image_position' => 'bottom']
        ),
        $content([
            [
                'container_width' => 'standard',
                'include_lr_padding' => 0,
                'column_count' => 'two',
                'column_widths' => ['dual_column_width_selection' => 'variable', 'left_column_width' => 'one-half', 'right_column_width' => 'one-half'],
                'column_content_halves_left' => '<h2>Already at the Dealership?</h2>',
                'column_content_halves_right' => '<p>Ask if they offer MidSouth financing. Our indirect lending program lets you get a MidSouth auto loan on the showroom floor at participating local dealerships, and you can set up automatic payments right there, too!</p><p><button type="button" class="content-toggle" aria-expanded="false" aria-controls="dealer-list">View Participating Dealerships</button></p>',
                'reverse_order_mobile' => 0,
            ],
            $row('<ul class="dealer-list" id="dealer-list" hidden>' . implode('', $dealer_items) . '</ul>', 'standard'),
        ], 'dealers', 'lp-dots'),
        $band($intro('Not a Member Yet?', $membership('an auto loan'))),
        $list(
            $intro('Items You’ll Need Before You Apply for an Auto Loan', 'Have the following handy before starting the application:'),
            [
                [$img('lp-icon-id-card.svg'), "Driver's license or state ID"],
                [$img('lp-icon-car.svg'), "Vehicle details, if you've picked one: year, make, model, VIN, and mileage, or the dealer's buyer's order"],
                [$img('lp-icon-receipt.svg'), 'Proof of income, such as recent pay stubs'],
                [$img('lp-icon-payments.svg'), 'Trade-in details, if you have one: current lender and payoff amount'],
                [$img('lp-icon-insurance.svg'), 'Proof of auto insurance'],
            ],
            $img('lp-checklist-auto.jpg'),
            'right',
            $common('', 'lp-dots', $grey)
        ),
        $band($intro('Protect Your Car and Your Credit', 'When you finance with MidSouth, ask about Guaranteed Asset Protection (GAP)³ and warranty products³ like Mechanical Breakdown Protection. GAP covers the remaining balance of your loan in case you total your vehicle and end up owing more than insurance will pay. Similar to GAP, there are various warranty products—Mechanical Breakdown Protection and Depreciation Protection Waiver—designed to protect you in case your vehicle experiences problems.')),
        $faqs($intro('FAQs', 'Check out these answers to common questions about MidSouth auto loans and the application process.'), [
            'Can I get preapproved before I pick out a car?' => "Yes. Getting preapproved before you shop gives you a clear budget and a rate to compare against your bank's or dealer's financing.",
            'This is my first car loan. Can MidSouth help?' => 'Yes. Our lending team helps first-time buyers understand their budget, rate, and monthly payment before they shop, and answers questions along the way.',
            'Do you offer auto loans for used cars?' => 'Yes, MidSouth offers loans for both new and used cars with competitive rates, based on your term and credit.',
            'What affects my auto loan rate?' => 'Your rate depends on your credit history, your loan term, and our lending requirements. The rates above are our best rates for borrowers with excellent credit.¹',
            'Should I choose a shorter or longer loan term for my auto loan?' => 'A shorter term usually means a lower rate and less interest overall, with a higher monthly payment. A longer term lowers your monthly payment but increases the total interest you pay.',
            'How does the 90-day no-payment offer work?' => 'You can make your first payment up to 90 days after your loan closes. Interest still accrues during that time, and deferring your payment extends the life of the loan.²',
            "Is a credit union auto loan better than a bank's?" => "As a not-for-profit cooperative, MidSouth returns its earnings to members instead of stockholders, through lower loan rates and reduced fees. Compare our rates above with your bank's or dealer's offer to see the difference.",
            'Does applying for an auto loan affect my credit?' => $credit_check_answer,
            'Do I need to be a MidSouth member before I can apply for an auto loan?' => $membership_answer,
            'What if I already have a car loan with another lender?' => 'You may be able to lower your rate by <a href="' . $refinance_link . '">refinancing</a> with MidSouth.',
        ]),
        $application('Get Preapproved for an Auto Loan With MidSouth', 'Start your auto loan application today so that you can get behind the wheel for less.'),
        $message('Have a question about auto loans or rates? Fill out this form, and a team member will reach out shortly.'),
        $disclosures([
            '¹' . $auto_apr_disclosure,
            '²Interest will continue to accrue and deferment of payment will extend the life of the loan. For questions or complaints, please call <a href="tel:4784719946">478.471.9946</a>. Equal Opportunity Lender.',
            $gap_disclosure,
        ]),
    ],
];

$pages['personal-loans'] = [
    'post_title' => 'Personal Loans',
    'h1' => 'Life Happens. A Personal Loan From MidSouth Can Help.',
    'meta_title' => 'Personal Loans in Middle Georgia | MidSouth CFCU',
    'meta_description' => 'Personal loans from MidSouth Community FCU with fixed rates and fixed payments. Signature loans with no collateral and share secured loans to build credit. Join and apply online.',
    'hero' => [
        'image' => $img('lp-hero-personal.jpg'),
        'rate_text' => 'Rates as low as',
        'rate_highlight' => '3.50% APR¹',
        'subheading' => '',
        'intro' => 'From an unexpected car repair to a medical bill, a personal loan from MidSouth gives you the funds you need, with a fixed rate and a fixed monthly payment.',
        'buttons' => [
            ['label' => 'Apply Now', 'link' => '#application', 'style' => 'solid'],
            ['label' => 'Calculate Your Loan', 'link' => '#calculator', 'style' => 'outline'],
        ],
    ],
    'modules' => [
        $reviews('5 Stars for Personal Financing', [
            ['Spencer H.', 'We do business with several banks and financial institutions but there is no one that consistently offers the level of services we receive from MidSouth.'],
            ['Tina S.', "Always waited on in a friendly yet professional manner by a staff of dedicated, knowledgeable experts in the world of finance. In today's society, it is very satisfying to feel that my money is in the hands of competent people who have my total trust."],
            ['Nikki T.', 'It feels really good to do business with an organization that is focused on the customer and the customer’s needs. I have been doing business with MSFCU since I moved to Georgia in 2010 and I will never switch.'],
        ]),
        $video('iofr2XsraMI', $img('lp-poster-eric.jpg'), '<p>“I love MidSouth because of their customer service and their courtesy. <strong>How they treat their members is fantastic.”</strong></p>', 'Eric R.'),
        $cards(
            $intro('Find the Personal Loan That Fits Your Needs', 'Whether you need cash for an unexpected expense, need help with a planned purchase, or want to build your credit, MidSouth has a personal loan option for you.'),
            [
                ['Signature Loan', 'An unsecured loan backed only by your credit history and your signature, with no collateral required. Rates as low as 9.90% APR¹ on terms up to 60 months.'],
                ['Share Secured Loan', 'Use the funds in your MidSouth savings account or certificate as collateral to borrow at a lower rate and build your credit. Rates as low as 3.50% APR.¹'],
                ['Fixed Rate, Fixed Payment', 'Your rate and monthly payment stay the same for the life of the loan.'],
                ['Need to Consolidate Debt?', 'Combine high-interest credit card balances into one fixed monthly payment.'],
            ],
            'two',
            $common('', 'lp-corner-photo', '', 'standard', 'double', $img('lp-bg-bills.webp')),
            ['outro_content' => $button('Apply Now')]
        ),
        $table(
            $intro("Today's Personal Loan Rates"),
            [
                'Loan type' => ['Signature Loan', 'Share Secured Loan', 'Share Secured Loan', 'Share Secured Loan'],
                'Term' => ['Up to 60 months', 'Up to 12 months', '13–24 months', '25–36 months'],
                'APR¹ as low as' => ['9.90%', '3.50%', '4.00%', '4.50%'],
            ],
            $button('Apply Now'),
            0,
            $common('rates')
        ),
        $band($intro('Pay Off High-Interest Credit Cards With One Fixed Payment', 'Juggling balances on several credit cards? The average credit card charges more than 20% APR.¹ A MidSouth Signature Loan can combine those balances into one loan, with rates as low as 9.90% APR¹ and one predictable monthly payment.') . $button('Apply Now')),
        $list(
            $intro("A Personal Loan for Life's Surprises and Big Moments", 'When life happens, you might not have all the funds you need to pay for it. A signature loan from MidSouth can help you cover:'),
            [
                [$img('lp-icon-emergency.svg'), 'Emergency expenses'],
                [$img('lp-icon-medical.svg'), 'Medical bills'],
                [$img('lp-icon-repairs.svg'), 'Home and car repairs'],
                [$img('lp-icon-payments.svg'), 'Large purchases'],
                [$img('lp-icon-travel.svg'), 'Travel and vacations'],
                [$img('lp-icon-wedding.svg'), 'Weddings'],
            ],
            $img('lp-life-moments.jpg'),
            'left',
            $common('', 'lp-dots', $grey)
        ),
        $calculator(
            'personal',
            $intro('Know Before You Borrow:<br>Estimate Your Monthly Payment', "Plug your numbers into our loan calculator for a ballpark idea of what you'll pay each month."),
            'This calculator provides estimates for illustration only and is not a loan offer. Your actual rate and payment depend on credit approval and underwriting.',
            $button('Apply Now')
        ),
        $band($intro('Build Your Credit While You Borrow', 'A Share Secured Loan is one of the simplest ways to establish or rebuild your credit. Your savings or certificate balance secures the loan, so you can qualify for a lower rate. Those funds are held for the life of the loan, but they keep earning dividends. As you make on-time monthly payments, you build a positive credit history.') . $button('Apply Now')),
        $comparison,
        $cards(
            $intro('Why Choose MidSouth?', "As a not-for-profit credit union, MidSouth works for our members. As a result, we're built to offer lower loan rates, higher dividends, and reduced fees."),
            [
                ['No Collateral Needed', 'Our Signature Loan is backed by your credit and your signature, not your car or home.', 'icon', $img('lp-icon-collateral.svg')],
                ['Fixed Rate, Fixed Payment', 'Your rate and monthly payment stay the same for the life of the loan, so you always know what you owe.', 'icon', $img('lp-icon-paid.svg')],
                ['Bank From Anywhere', 'Eight MidSouth branches, plus 30,000+ surcharge-free ATMs and 5,000+ shared credit union branches nationwide.', 'icon', $img('lp-icon-branch.svg')],
                ['Easy Autopay', 'Schedule payments from your MidSouth checking or savings through digital banking or the mobile app.', 'icon', $img('lp-icon-autopay.svg')],
            ],
            'two',
            $common(),
            ['outro_content' => $button('Apply Now')]
        ),
        $cards(
            $intro('Three Steps to the Funds You Need'),
            [
                ['Apply Online', "Tell us about yourself and how much you'd like to borrow, from your phone or computer.", 'image', $img('lp-step-apply.jpg'), 'Step 1'],
                ['Get Your Decision', 'Our lending team looks at the whole person, not just a credit score, and walks you through your rate, term, and monthly payment.', 'image', $img('lp-step-decision.jpg'), 'Step 2'],
                ['Get Your Funds', 'Once your loan closes, your funds are ready to use.', 'image', $img('lp-step-funds.jpg'), 'Step 3'],
            ],
            'three',
            $common('', '', $grey),
            ['image_position' => 'bottom']
        ),
        $band($intro('Not a Member Yet? Not a Problem!', $membership('a personal loan'))),
        $list(
            $intro("Items You'll Need Before You Apply for a Personal Loan", 'Have the following handy before starting the application:'),
            [
                [$img('lp-icon-id-card.svg'), "Driver's license or state ID"],
                [$img('lp-icon-receipt.svg'), 'Proof of income, such as recent pay stubs'],
                [$img('lp-icon-payments.svg'), "The amount you'd like to borrow and what it's for"],
                [$img('lp-icon-account.svg'), "For a Share Secured Loan: the MidSouth savings account or certificate you'll use as collateral"],
            ],
            $img('lp-checklist-personal.jpg'),
            'right',
            $common('', 'lp-dots')
        ),
        $faqs($intro('Your Personal Loan Questions, Answered'), [
            "What's the difference between a Signature Loan and a Share Secured Loan?" => "A Signature Loan is unsecured, so you don't pledge any collateral. A Share Secured Loan uses your MidSouth savings or certificate as collateral, which typically means a lower rate and is a great way to build credit.",
            'How much can I borrow for a personal loan?' => 'It depends on the loan type, your credit, and your income. Call our lending team to talk through the right amount for you.',
            'What can I use a personal loan for?' => 'Almost anything: emergencies, car and home repairs, medical bills, paying off high-interest credit cards, home projects, travel, weddings, educational costs, and more.',
            'Can a personal loan help build my credit?' => "Yes. Making on-time payments on any loan helps build your credit history. A Share Secured Loan is designed for exactly that, and it's easier to qualify for because your savings secure it.",
            'Can I use a personal loan to consolidate credit card debt?' => 'Yes. A Signature Loan can pay off several high-interest balances, leaving you with one fixed rate and one monthly payment.',
            'Does applying for a personal loan affect my credit?' => $credit_check_answer,
            'Do I need to be a MidSouth member to apply for a personal loan?' => $membership_answer,
            'Is a credit union better than a bank for a personal loan?' => "Both can lend you money, but a credit union is owned by its members, not stockholders. As a not-for-profit, MidSouth returns its earnings to members through lower loan rates, higher dividends, and reduced fees. Compare our rates above with your bank's rates to see the difference.",
        ]),
        $application('Apply for a Personal Loan With MidSouth', 'Complete your personal loan application to better handle whatever life is bringing.'),
        $message('Have a question about personal loans or rates? Fill out this form, and a team member will reach out shortly.'),
        $disclosures([
            '¹APR – Annual Percentage Rate. APR is accurate as of October 1, 2026. Rates listed are our best rates (A+ credit) based on credit approval and our lending requirements. Rates are accurate as of the above date &amp; are subject to change. The actual interest offered may be higher depending on the applicant’s credit rating &amp; other underwriting factors. Rates &amp; terms are subject to change. Membership requirements apply. For questions or complaints, please call <a href="tel:4784719946">478-471-9946</a>. Equal Opportunity Lender.',
        ]),
    ],
];

$pages['auto-refinance'] = [
    'post_title' => 'Auto Loan Refinancing',
    'h1' => 'Lower Your Monthly Payment. Refinance Your Auto Loan With MidSouth!',
    'meta_title' => 'Auto Loan Refinance: Lower Your Payment | MidSouth CFCU',
    'meta_description' => 'Refinance your auto loan with MidSouth Community FCU and you could lower your monthly payment. Serving Middle Georgia since 1936. See what you could save.',
    'hero' => [
        'image' => $img('lp-hero-refinance.jpg'),
        'rate_text' => 'Auto refinance rates as low as',
        'rate_highlight' => '3.75% APR¹',
        'subheading' => '',
        'intro' => 'Financed your vehicle through a bank or a dealer? Move your auto loan to MidSouth and you could lower your monthly payment and your rate! Same car. Better savings. Local service.',
        'buttons' => [
            ['label' => 'See What You Could Save', 'link' => '#calculator', 'style' => 'solid'],
            ['label' => 'Start My Refinance', 'link' => '#application', 'style' => 'outline'],
        ],
    ],
    'modules' => [
        $reviews('5 Stars for Auto Financing', [
            ['Adam M.', 'I financed a vehicle with MidSouth and was able to obtain the most competitive rate in Middle GA. The lending specialist went above and beyond making it an extremely smooth process. I highly recommend, thank you!!'],
            ['Nicole M.', 'Nice staff and really help get things done. Financed my car, no problems. And it is a collectable car, so some banks go 3 years on older cars. [MidSouth] helped me, and I have a 5-year loan. I was in and out in about 15 minutes. Thanks MidSouth!'],
            ['Belinda M.', 'I’ve been a customer for over 30+ years! I’m very happy with banking here! I’ve joined other banks &amp; tried to get a car loan &amp; was denied, not even refinancing the car I was driving! MidSouth came through for me!'],
        ]),
        $video('HxMKuL_eWwY', $img('lp-poster-ashley.jpg'), '<p><strong>“I knew MidSouth was where I wanted to be</strong> because I wanted to be at a credit union where I was more than just a number.”</p>', 'Ashley R.'),
        $cards(
            $intro('Is Your Car Loan Still the Right Fit?', "The loan you signed with your bank or dealer doesn't have to be the loan you stick with. Refinancing with MidSouth could lower your monthly payment, putting money back in your pocket."),
            [
                ['Manage Payments', 'A new rate, a new term, or both could make your monthly budget easier to manage.'],
                ['Improved Credit', 'A stronger score since your purchase could qualify you for a better rate and a lower payment.'],
                ['Bank or Dealer Financing', "Loans from banks, dealers, and automakers aren't always the lowest rate available to you."],
                ['Change in Rates', "Today's rate may be lower than the one you originally agreed to, which could lower your monthly payment."],
            ],
            'four',
            $common('', 'lp-corner-photo lp-corner-photo--refinance', '', 'standard', 'double', $img('lp-bg-family-car.webp')),
            ['outro_content' => $button('Start My Refinance')]
        ),
        $cards(
            $intro('Refinancing Is Easier Than You Think'),
            [
                ['Apply Online', 'Tell us about yourself, your vehicle, and your current auto loan from your phone or computer.', 'image', $img('lp-step-apply.jpg'), 'Step 1'],
                ['Get Your Decision', 'Our lending team reviews your application and walks you through your new rate, term, and monthly payment.', 'image', $img('lp-step-decision.jpg'), 'Step 2'],
                ['We Pay Off Your Old Lender', 'Once your loan closes, MidSouth pays off your current lender and you start making payments to us.', 'image', $img('lp-step-payoff.jpg'), 'Step 3'],
            ],
            'three',
            $common('', 'lp-tall-steps', $dark_grey),
            ['image_position' => 'bottom']
        ),
        $band($intro('Not a MidSouth Member Yet?', $membership('an auto loan')) . $button('Start My Refinance')),
        $table(
            $intro('Auto Refinance Rates', 'Refinance your auto loan from another lender at the same low rates that MidSouth members get on new and used vehicles.'),
            ['Term' => $auto_terms, 'APR¹ as low as' => $auto_rates],
            $button('Start My Refinance'),
            0,
            $common('rates', 'lp-compact', $grey)
        ),
        $calculator(
            'refinance',
            $intro('Your Loan Refinance Calculator:<br>See What You Could Save', 'Enter your current loan details and a MidSouth rate to estimate your new monthly payment. It takes less than a minute.'),
            'This calculator provides estimates for illustration only and is not a loan offer. Your actual rate, payment, and savings depend on credit approval and underwriting.',
            $button('Start My Refinance')
        ),
        $cards(
            $intro('Why Middle Georgia Drivers Refinance With MidSouth', 'MidSouth is a not-for-profit credit union owned by our members, so our earnings go back to you as lower loan rates and reduced fees. That can mean a lower monthly payment on the car you already drive.'),
            [
                ['Serving Members Since 1936', 'Founded by two Bibb County school principals and serving Middle Georgia ever since.', 'icon', $img('lp-icon-star.svg')],
                ['43,000+ Members', 'Your neighbors across 13 Middle Georgia counties already bank with us.', 'icon', $img('lp-icon-member.svg')],
                ['Bank From Anywhere', 'Eight MidSouth branches, plus 30,000+ surcharge-free ATMs and 5,000+ shared credit union branches nationwide.', 'icon', $img('lp-icon-branch.svg')],
                ['Easy Autopay', 'Schedule payments from your MidSouth checking or savings through digital banking or the mobile app.', 'icon', $img('lp-icon-autopay.svg')],
            ],
            'two',
            $common('', '', $dark_grey),
            ['outro_content' => $button('Start My Refinance')]
        ),
        $comparison,
        $band($intro('Protect Your Car and Your Credit With Guaranteed Asset Protection', 'When you refinance, ask about Guaranteed Asset Protection (GAP)³ and warranty products³ like Mechanical Breakdown Protection. GAP covers the remaining balance of your loan in case you total your vehicle and end up owing more than insurance will pay. Similar to GAP, there are various warranty products—Mechanical Breakdown Protection and Depreciation Protection Waiver—designed to protect you in case your vehicle experiences problems.')),
        $list(
            $intro('Items You’ll Need Before You Apply for Auto Refinance', 'Have the following handy before starting the application:'),
            [
                [$img('lp-icon-id-card.svg'), "Driver's license or state ID"],
                [$img('lp-icon-loan-statement.svg'), "Your current lender's name and loan account number (a recent statement works)"],
                [$img('lp-icon-car.svg'), 'Vehicle details: year, make, model, VIN, and mileage'],
                [$img('lp-icon-receipt.svg'), 'Proof of income, such as recent pay stubs'],
                [$img('lp-icon-insurance.svg'), 'Proof of auto insurance'],
            ],
            $img('lp-checklist-auto.jpg'),
            'right',
            $common('', 'lp-dots')
        ),
        $faqs($intro('Your Auto Refinance Questions, Answered'), [
            'Will refinancing my auto loan lower my monthly payment?' => 'It can, through a lower rate, a longer term, or both. Keep in mind that a longer term may lower your payment but increase the total interest you pay over the life of the loan.',
            'Can I refinance an auto loan from a bank or dealership?' => "Yes. Whether your loan came through a dealership, an automaker's finance company, or a national bank, you can apply to move it to MidSouth.",
            'How much could I save by refinancing with MidSouth?' => 'It depends on your current rate, balance, remaining term, and credit. On average, credit union members who refinance save $102 a month.² Use the calculator above for an estimate, or call our lending team for a personal look at your numbers.',
            'Does applying for a new auto loan affect my credit?' => $credit_check_answer,
            'Do I need to be a MidSouth member before applying?' => $membership_answer,
            'Can I refinance an auto loan I already have with MidSouth?' => 'These rates apply to auto loans financed with other lenders. If you already have a MidSouth auto loan, call us at <a href="tel:4784757819">478-475-7819</a> to talk through your options.',
            'Will my current lender charge a fee to pay off my auto loan early?' => 'Some loans include a prepayment penalty. Check your current loan agreement or ask your lender before you apply.',
        ]),
        $application('Refinance Your Auto Loan', 'Keep more money in your wallet by applying for auto loan refinancing with MidSouth today!'),
        $message('Have a question about loans or rates? Fill out this form, and a team member will reach out shortly.'),
        $disclosures([
            '¹' . $auto_apr_disclosure . ' For questions or complaints, please call <a href="tel:4784719946">478.471.9946</a>. Equal Opportunity Lender.',
            '²Average monthly savings for borrowers who refinanced with a credit union, Experian, Q2 2026. Your savings will depend on your current loan, rate, term, and credit.',
            $gap_disclosure,
        ]),
    ],
];

/* ---------- Write the pages ---------- */

if ($commit && !term_exists('landing-page', 'page_category')) {
    $term = wp_insert_term('Landing Page', 'page_category', ['slug' => 'landing-page']);
    if (is_wp_error($term)) WP_CLI::error($term->get_error_message());
    WP_CLI::log('page category created: Landing Page');
}

//an unpublished parent gives the pages their temporary /lp/ URLs without creating a public /lp/ page
$parent = get_page_by_path('lp');
$parent_id = $parent ? $parent->ID : 0;
if (!$parent_id && $commit) {
    $parent_id = wp_insert_post(['post_type' => 'page', 'post_title' => 'Landing Pages', 'post_name' => 'lp', 'post_status' => 'private'], true);
    if (is_wp_error($parent_id)) WP_CLI::error($parent_id->get_error_message());
}

foreach ($pages as $slug => $page) {
    $existing = $parent_id ? get_page_by_path("lp/$slug") : null;

    if (!$commit) {
        WP_CLI::log(($existing ? "would update page {$existing->ID}" : 'would create page') . ": /lp/$slug/ with " . count($page['modules']) . ' modules');
        continue;
    }

    $post = ['post_type' => 'page', 'post_title' => $page['post_title'], 'post_name' => $slug, 'post_parent' => $parent_id, 'post_status' => 'publish'];
    if ($existing) $post['ID'] = $existing->ID;
    $id = wp_insert_post($post, true);
    if (is_wp_error($id)) WP_CLI::error($id->get_error_message());

    wp_set_object_terms($id, 'landing-page', 'page_category');

    update_field($title_area_field_key, ['page_title' => $page['h1'], 'include_intro_content' => 0, 'intro_content' => ''], $id);
    update_field('field_' . substr(md5('lp:lp/hero'), 0, 13), $page['hero'], $id);
    update_field('field_' . substr(md5('lp:lp/footer'), 0, 13), 'MidSouth Community Federal Credit Union', $id);
    update_field('field_' . substr(md5('lp:lp/footer_links'), 0, 13), $slug === 'personal-loans' ? $footer_links('Auto Loan', '/auto-loans/') : $footer_links('Personal Loan', '/personal-loans/'), $id);
    update_field($modules_field_key, $page['modules'], $id);

    //The SEO Framework
    update_post_meta($id, '_genesis_title', $page['meta_title']);
    update_post_meta($id, '_tsf_title_no_blogname', 1);
    update_post_meta($id, '_genesis_description', $page['meta_description']);
    update_post_meta($id, '_genesis_noindex', 1);
    //keep the pages out of the site's own search & the page category archive
    update_post_meta($id, 'exclude_local_search', 1);
    update_post_meta($id, 'exclude_from_archive', 1);

    //read it back
    $saved = array_column(get_field($modules_field_key, $id, false) ?: [], 'acf_fc_layout');
    $expected = array_column($page['modules'], 'acf_fc_layout');
    if ($saved !== $expected) WP_CLI::error("/lp/$slug/ did not save correctly: " . implode(', ', $saved));
    WP_CLI::log("page saved: " . get_permalink($id) . " ($id), " . count($saved) . ' modules');
}

WP_CLI::success($commit ? 'Done.' : 'Dry run only. Add "commit" to write.');
