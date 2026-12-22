# Status: loan landing pages

**2026-12-21:** built on Logan's Local site, branch `feature/loan-landing-pages`. Not pushed or deployed.

**2026-12-22:** design audit of all three pages against Figma at 1440, plus the hidden mobile frame. Differences fixed; the intentional ones are listed in `decisions.md`.

## Checked
- All three pages at 1440 and 390: no sideways scrolling.
- Calculators (results checked against a separate calculation), required-field errors, FAQs, mobile menu, section links, video popup.
- JotForm displays; tracking responds to simulated messages only.
- Message form: required fields and both notification emails (sending intercepted). Full submission is blocked locally by reCAPTCHA.
- Five existing pages, old code against new at 1440: same sizes and styles (sliders and iframes excluded).
- After the audit: no sideways scrolling at 360, 390, 768, 1100, 1440 or 1920; calculators, section links and FAQs work; the same five existing pages are unchanged.

## To deploy
1. Deploy the theme, including the compiled `style.css` and `footer.min.js`.
2. Sync the ACF field groups "Landing Page" and the standard page group.
3. Recreate the content. `landing-pages/populate.php` does this (dry run by default, `commit` to write) but refuses to run outside a `.local` site.
4. Work through `open-questions.md`.
