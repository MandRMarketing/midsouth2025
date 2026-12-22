# Open questions: loan landing pages

Grouped by the page each issue is on. Temporary URLs: Auto Loans `/lp/auto-loans/`, Personal Loans `/lp/personal-loans/`, Auto Refinance `/lp/auto-refinance/`.

## Must be settled before go-live

### Auto Loans only
1. **Rate claims conflict.** The rates intro says "the same low rates on every term up to 60 months" and the "Low Rates, New or Used" card says "3.75% APR on terms up to 60 months", but the rates table shows 4.10% for 37-60 months.

### Personal Loans only
- None. See the shared issues below.

### Auto Refinance only
2. **"$102 a month" savings figure:** client to confirm.
3. **"Tight Payments" card footnote:** it uses footnote 2 (the APR note); it may need to be 4 (extending the loan term).

### All three pages
4. **Rates:** client to confirm the rates on each page.
5. **Disclosure dates differ:** Auto Loans and Auto Refinance say December 14, 2026; Personal Loans says October 1, 2026.
6. **Final URLs** (Drew Parks).
7. **Message form recipient:** currently a placeholder.
8. **Message form:** needs a full test on a domain the reCAPTCHA keys accept.
9. **JotForm tracking:** needs one real test submission, then a GTM trigger on `loan_application_submitted`.

## Smaller content points

### Personal Loans only
- Figma leaves "Educational costs" off the "Life's Surprises" list; the copy doc has it. Built to Figma.
- Some list icons are reused for unrelated items, as in Figma (for example, a car beside "Medical bills" and beside "Proof of income").

### Auto Refinance only
- "Ashley R." (video testimonial) had a typo in the source, now fixed.
- The rates table heading uses footnote 2, per the copy doc.
- Some checklist icons are reused for unrelated items, as in Figma (for example, a receipt beside "Proof of auto insurance").

### All three pages
- The footer company name differs from the design's.
- The loan application's fields don't match Figma (outlined white fields instead of grey ones without borders). They are styled in JotForm, which the page can't override.
