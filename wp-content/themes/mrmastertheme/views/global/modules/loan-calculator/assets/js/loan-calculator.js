//Loan calculators for the loan_calculator module. Uses the same math as the Gravity Forms calculators on the main site.
(function () {
    var forms = document.querySelectorAll('.loan-calculator__form');

    //standard amortization formula: M = P * [r(1+r)^n] / [(1+r)^n - 1]
    function monthlyPayment(principal, annualRate, months) {
        if (annualRate === 0) return principal / months;
        var rate = annualRate / 100 / 12;
        var factor = Math.pow(1 + rate, months);
        return (principal * (rate * factor)) / (factor - 1);
    }

    function money(amount) {
        return '$' + amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    //a difference is written out ("$45.10 less"), so it can't be misread when the new loan costs more
    function difference(amount) {
        if (Math.abs(amount) < 0.005) return 'No change';
        return money(Math.abs(amount)) + (amount > 0 ? ' less' : ' more');
    }

    var calculators = {
        auto: function (v) {
            var amount = v.price + v.price * (v.tax / 100) - v.down - (v.trade - v.owed);
            if (amount <= 0) {
                return { message: 'Your down payment and trade-in cover the full cost, so there is no loan to estimate.' };
            }
            return {
                amount: money(amount),
                payment: money(monthlyPayment(amount, v.rate, v.term)),
            };
        },
        personal: function (v) {
            var payment = monthlyPayment(v.amount, v.rate, v.term);
            return {
                payment: money(payment),
                interest: money(Math.max(0, payment * v.term - v.amount)),
            };
        },
        refinance: function (v) {
            var current = monthlyPayment(v.balance, v.current_rate, v.months);
            var next = monthlyPayment(v.balance, v.rate, v.term);
            return {
                difference: difference(current - next),
                current_payment: money(current),
                payment: money(next),
                interest_difference: difference(current * v.months - next * v.term),
            };
        },
    };

    var positive = ['price', 'amount', 'balance', 'months'];
    var percentages = ['rate', 'current_rate', 'tax'];

    //returns the field's number, or sets an error message & returns null
    function readField(field) {
        var label = field.getAttribute('data-label');
        var raw = field.value.trim();
        var number = Number(raw.replace(/[$,%\s]|months?|mo\.?/gi, ''));
        var error = '';

        if (raw === '') {
            if (field.required) error = label + ' is required.';
        } else if (isNaN(number) || number < 0) {
            error = 'Enter a valid number.';
        } else if (positive.indexOf(field.name) !== -1 && number === 0) {
            error = 'Enter a number greater than 0.';
        } else if (field.name === 'months' && (number % 1 !== 0 || number > 480)) {
            error = 'Enter a whole number of months.';
        } else if (percentages.indexOf(field.name) !== -1 && number > 100) {
            error = 'Enter a percentage from 0 to 100.';
        }

        document.getElementById(field.id + '-error').textContent = error;
        field.setAttribute('aria-invalid', error ? 'true' : 'false');
        return error ? null : number;
    }

    forms.forEach(function (form) {
        var calculate = calculators[form.getAttribute('data-calculator')];
        var message = form.querySelector('.loan-calculator__message');
        var list = form.querySelector('.loan-calculator__results dl');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var values = {};
            var firstInvalid = null;

            form.querySelectorAll('input, select').forEach(function (field) {
                values[field.name] = readField(field);
                if (values[field.name] === null && !firstInvalid) firstInvalid = field;
            });

            if (firstInvalid) {
                list.hidden = true;
                message.hidden = true;
                firstInvalid.focus();
                return;
            }

            var results = calculate(values);
            message.hidden = !results.message;
            message.textContent = results.message || '';
            list.hidden = !!results.message;

            if (!results.message) {
                list.querySelectorAll('[data-result]').forEach(function (item) {
                    item.textContent = results[item.getAttribute('data-result')];
                });
            }
        });
    });
})();
