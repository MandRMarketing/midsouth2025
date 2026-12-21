<?php
//Everything here is calculated in the browser (see assets/js/loan-calculator.js). Nothing the visitor types is submitted or stored.
$type = get_sub_field('calculator_type') ?: 'auto';
$intro_content = get_sub_field('intro_content');
$disclaimer = get_sub_field('disclaimer');
$outro_content = get_sub_field('outro_content');

//name => [label, required, prefix, suffix]
$calculators = [
    'auto' => [
        'fields' => [
            'price' => ['Vehicle price', true, '$', ''],
            'down' => ['Down payment', true, '$', ''],
            'trade' => ['Trade-in value', false, '$', ''],
            'owed' => ['Amount owed on trade-in', false, '$', ''],
            'rate' => ['Interest rate', true, '', '%'],
            'tax' => ['Tax rate', false, '', '%'],
        ],
        'term_label' => 'New loan term',
        'terms' => [36, 48, 60, 72, 84],
        'results' => ['amount' => 'Estimated loan amount', 'payment' => 'Estimated monthly payment'],
    ],
    'personal' => [
        'fields' => [
            'amount' => ['Loan amount', true, '$', ''],
            'rate' => ['Interest rate', true, '', '%'],
        ],
        'term_label' => 'Loan term',
        'terms' => [12, 24, 36, 48, 60],
        'results' => ['payment' => 'Estimated monthly payment', 'interest' => 'Estimated total interest paid'],
    ],
    'refinance' => [
        'fields' => [
            'balance' => ['Current loan balance', true, '$', ''],
            'current_rate' => ['Current interest rate', true, '', '%'],
            'months' => ['Months remaining', true, '', ''],
            'rate' => ['New interest rate', true, '', '%'],
        ],
        'term_label' => 'New loan term',
        'terms' => [36, 48, 60, 72, 84],
        'results' => [
            'difference' => 'Estimated monthly difference',
            'current_payment' => 'Current monthly payment',
            'payment' => 'Estimated new monthly payment',
            'interest_difference' => 'Estimated total interest difference',
        ],
    ],
];

if (isset($calculators[$type])) :
    $calculator = $calculators[$type];
    $prefix = wp_unique_id('loan-calculator-');
    $wrapper = mandr_get_module_wrapper('loan-calculator');
    echo $wrapper['open'];
?>
    <div class="container">
        <?php if ($intro_content) : ?>
            <div class="intro-content"><?= $intro_content ?></div>
        <?php endif; ?>
        <form class="loan-calculator__form" data-calculator="<?= esc_attr($type) ?>" novalidate>
            <?php
            foreach ($calculator['fields'] as $name => [$label, $required, $before, $after]) :
                $id = $prefix . '-' . $name;
            ?>
                <div class="loan-calculator__field">
                    <label for="<?= $id ?>"><?= $label . ($required ? '*' : '') ?></label>
                    <div class="loan-calculator__input" <?= $before ? 'data-before="' . $before . '"' : '' ?> <?= $after ? 'data-after="' . $after . '"' : '' ?>>
                        <input
                            type="text"
                            inputmode="<?= $name === 'months' ? 'numeric' : 'decimal' ?>"
                            autocomplete="off"
                            id="<?= $id ?>"
                            name="<?= $name ?>"
                            data-label="<?= esc_attr($label) ?>"
                            aria-describedby="<?= $id ?>-error"
                            <?= $name === 'months' ? 'placeholder="32 Months"' : '' ?>
                            <?= $required ? 'required' : '' ?>>
                    </div>
                    <p class="loan-calculator__error" id="<?= $id ?>-error"></p>
                </div>
            <?php endforeach; ?>
            <div class="loan-calculator__field loan-calculator__field--full">
                <label for="<?= $prefix ?>-term"><?= $calculator['term_label'] ?>*</label>
                <div class="loan-calculator__input loan-calculator__input--select">
                    <select id="<?= $prefix ?>-term" name="term" data-label="<?= esc_attr($calculator['term_label']) ?>" aria-describedby="<?= $prefix ?>-term-error" required>
                        <option value="">Select one...</option>
                        <?php foreach ($calculator['terms'] as $term) : ?>
                            <option value="<?= $term ?>"><?= $term ?> mo.</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="loan-calculator__error" id="<?= $prefix ?>-term-error"></p>
            </div>
            <?php if ($disclaimer) : ?>
                <p class="loan-calculator__disclaimer"><?= esc_html($disclaimer) ?></p>
            <?php endif; ?>
            <button type="submit" class="button">Calculate</button>
            <div class="loan-calculator__results" role="status" aria-live="polite">
                <p class="loan-calculator__message" hidden></p>
                <dl hidden>
                    <?php foreach ($calculator['results'] as $name => $label) : ?>
                        <div>
                            <dt><?= $label ?></dt>
                            <dd data-result="<?= $name ?>"></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </form>
        <?php if ($outro_content) : ?>
            <div class="outro-content"><?= $outro_content ?></div>
        <?php endif; ?>
        <?= $wrapper['container_settings'] ?>
    </div>
    <?= $wrapper['module_settings'] ?>
<?php
    echo $wrapper['close'];
endif;
?>
