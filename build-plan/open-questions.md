# Open questions: loan landing pages

Grouped by the page each issue is on. Temporary URLs: Auto Loans `/lp/auto-loans/`, Personal Loans `/lp/personal-loans/`, Auto Refinance `/lp/auto-refinance/`.

## Must be settled before go-live

### Auto Loans only
1. **Rate claims conflict.** The "Low Rates, New or Used" card says "3.75% APR on terms up to 60 months", but the rates table shows 4.10% for 37-60 months. Client to confirm which is right, and whether the 3.75% in the hero needs to change too (team, 2026-12-22).

### Personal Loans only
- None. See the shared issues below.

### Auto Refinance only
2. **"$102 a month" savings figure:** client to confirm.

### All three pages
3. **Rates:** client to confirm the rates on each page.
4. **Final URLs** (Drew Parks).
5. **Message form:** needs a full test on a domain the reCAPTCHA keys accept.
6. **JotForm tracking:** needs one real test submission, then a GTM trigger on `loan_application_submitted`. See `landing-pages/tracking.md`.

## Smaller content points

### Personal Loans only
- Figma drops footnote 2 (Federal Reserve G.19), the source for "more than 20% APR". The page keeps it. Designer to confirm.
- Figma leaves "Educational costs" off the "Life's Surprises" list; the copy doc has it. Built to Figma.
- Some list icons are reused for unrelated items, as in Figma (for example, a car beside "Medical bills" and beside "Proof of income").

### Auto Refinance only
- "Ashley R." (video testimonial) had a typo in the source, now fixed.
- Figma drops the text of footnote 4 (extending the loan term) but the first FAQ still refers to it. The page keeps it. Designer to confirm.
- Some checklist icons are reused for unrelated items, as in Figma (for example, a receipt beside "Proof of auto insurance").

### All three pages
- Figma dates the auto APR footnotes October 13, 2026; the pages keep December 14, 2026.
- The footer company name differs from the design's.
- The loan application's fields don't match Figma (outlined white fields instead of grey ones without borders). They are styled in JotForm, which the page can't override.
