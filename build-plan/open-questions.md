# Open questions: loan landing pages

## Must be settled before go-live
1. **Auto rate claims conflict.** The copy says "the same low rates on every term up to 60 months" and "3.75% APR on terms up to 60 months", but the table shows 4.10% for 37-60 months.
2. Client to confirm all rates and the "$102 a month" example.
3. Disclosure dates differ: auto says December 14, 2026; personal says October 1, 2026.
4. Refinance "Tight Payments" uses footnote 2; it may need to be 4.
5. Final URLs (Drew Parks).
6. Message form recipient.
7. Final videos: all three pages use the same temporary one.
8. JotForm tracking needs one real test submission, then a GTM trigger on `loan_application_submitted`.
9. Message form needs a full test on a domain the reCAPTCHA keys accept.

## Smaller content points
- Figma leaves "Educational costs" off the personal loan list; the copy doc has it. Built to Figma.
- "Ashley R." had a typo in the source, now fixed.
- The refinance table heading uses footnote 2, per the copy doc.
- The footer company name differs from the design's.
- Some icons are reused for unrelated items, as in Figma.
- The loan application's fields don't match Figma (outlined white fields instead of grey ones without borders). They are styled in JotForm, which the page can't override.
- On phones, should the dealer list be hidden and only the PDF button shown, as in the hidden mobile frame?
