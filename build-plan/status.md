# Status: loan landing pages

**2026-12-21:** built on Logan's Local site, branch `feature/loan-landing-pages`. Not pushed or deployed.

**2026-12-22:** design audit of all three pages against Figma at 1440, plus the hidden mobile frame. Differences fixed; the intentional ones are listed in `decisions.md`.

**2026-12-22:** deployed to production at Logan's request, and the three pages created there under `/lp/` (page IDs 11364 auto, 11365 personal, 11366 refinance; form ID 6). They are published but noindexed, left out of the sitemap, site search and page category archive, and not linked from anywhere.

**2026-12-29:** updated all three pages to the revised Figma design on the Local site, branch `feature/landing-page-design-updates`. Deployed to production the same day (theme first, then the content with `populate.php live commit`). Checked at 1440 against Figma, plus 390 and 1920; five existing pages are unchanged.

**2026-12-30:** applied the Ziflow revisions (branch `feature/landing-page-revisions`) and deployed them to production, theme first, then the content with `populate.php live commit`. 19 of the 24 Ziflow comments are resolved; the rest are in `open-questions.md`. Later that day the dealer names on Auto Loans were linked and the content updated live (no theme changes).

## Checked
- All three pages at 1440 and 390: no sideways scrolling.
- Calculators (results checked against a separate calculation), required-field errors, FAQs, mobile menu, section links, video popup.
- JotForm displays; tracking responds to simulated messages only.
- Message form: required fields and both notification emails (sending intercepted). Full submission is blocked locally by reCAPTCHA.
- Five existing pages, old code against new at 1440: same sizes and styles (sliders and iframes excluded).
- After the audit: no sideways scrolling at 360, 390, 768, 1100, 1440 or 1920; calculators, section links and FAQs work; the same five existing pages are unchanged.

## Deploying
- Pushing to the `prod` remote's `main` deploys. Production serves `build-plan/`, `CLAUDE.md` and `AGENTS.md` publicly, so the release commit held only the theme files. It is merged into this branch. Pushing this branch or `main` to `prod` as it is would publish these notes.
- To update the live content from the script, run `landing-pages/populate.php` over SSH with `live` (dry run) or `live commit`. It overwrites the pages' modules, so check for wp-admin edits first. Copy the script and run it in one SSH connection, because `/tmp` is cleared between connections.
- Still to do: work through `open-questions.md`.
