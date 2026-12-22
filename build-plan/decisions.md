# Decisions

## Loan landing pages (2026-12-21, Logan)
- Temporary URLs `/lp/auto-loans/`, `/lp/personal-loans/`, `/lp/auto-refinance/`, set to noindex. Final URLs come later.
- The client's Ziflow edits are ignored.
- On production, the message form goes to the same address as the site's Contact Form (Logan, 2026-12-22). Local keeps a placeholder.
- Dealer names are plain text, with a button to the participating dealerships PDF.
- Final videos supplied by Logan 2026-12-22: Donna B. (auto), Eric R. (personal), Ashley R. (refinance).
- Footer "Disclosures" goes to the page's own disclosures section. "Terms of Service" is removed.
- The `thefontzone.com` script is left off these pages.
- Auto Refinance: the "Tight Payments" card points to footnote 4, about extending the loan term (team, 2026-12-22).
- Disclosure dates stay as they are (Auto Loans and Auto Refinance December 14, 2026; Personal Loans October 1, 2026) unless the client asks for a change (team, 2026-12-22).

## Build choices (Claude)
- The existing JotForm application is embedded. When JotForm reports a submission, the page pushes `loan_application_submitted` to the dataLayer.
- The landing header shows the site-wide emergency message when it is on. It is not in the design.
- The Medallia script is left off these pages.
- Copy follows Figma. Where Figma and the copy doc differ, see `open-questions.md`.

## Design audit (2026-12-22): where the pages differ from Figma on purpose
- Where Figma is inconsistent with itself, the pages use one value: step card text starts at the same height in every card, list icons share one text offset and row height, the message form has the same gap above it on all three pages, "Step 2" uses the brand red, and first-column table headings are centered.
- FAQs start closed. Figma shows them all open.
- Eric's video still keeps its real proportions. Figma squashes it by about 9%.
- The calculator's tax rate field shows "%", not Figma's "#". The phone field keeps its "(999) 999-9999" hint.
- Not in Figma: the disclosures section, the dealerships PDF button, and the emergency message bar.
- Phones: the only mobile design is a hidden, older frame of the auto page. Its heading sizes, card padding and footer layout are used. Its 14px body text and 12px footer links are kept larger for readability (table cells are 14px), and the dealer list stays visible (the frame shows only the button; Logan confirmed keeping the list, 2026-12-22).
- Above 1440px (not in Figma), content grows to 1600px so the side margins stay smaller (Logan, 2026-12-22). Set by `--lp-content` in `_landing-page.scss`. Tables, the message form and centered text keep their design widths.
- The loan application form is as wide as on the main site's `/loan-application/` page, not Figma's 768px (Logan, 2026-12-22). Its heading and intro keep the design's width.
- The calculator's fields line up with the loan application's visible fields (1172px at 1440), not Figma's 768px (Logan, 2026-12-22). Phones are unchanged.
