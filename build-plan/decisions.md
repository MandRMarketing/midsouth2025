# Decisions

## Loan landing pages (2026-12-21, Logan)
- Temporary URLs `/lp/auto-loans/`, `/lp/personal-loans/`, `/lp/auto-refinance/`, set to noindex. Final URLs come later.
- The client's Ziflow edits are ignored.
- On production, the message form goes to the same address as the site's Contact Form (Logan, 2026-12-22). Local keeps a placeholder.
- Dealer names link to the dealers' websites, using the client's dealer PDF (approved 2026-12-30). Four without a working website stay plain text. The PDF button was replaced on 2026-12-29 by the design's "View Participating Dealerships" toggle. It starts closed and is a red button (client, via Ziflow, 2026-12-30).
- Final videos supplied by Logan 2026-12-22: Donna B. (auto), Eric R. (personal), Ashley R. (refinance).
- "Terms of Service" is removed from the footer. "Disclosures" was removed with the 2026-12-29 design, which puts the footnotes directly above the footer.
- The `thefontzone.com` script is left off these pages.
- Auto Refinance: the "Tight Payments" card pointed to footnote 4 (team, 2026-12-22). The 2026-12-29 design renames it "Manage Payments" and drops the footnote there.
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
- Not in Figma: the emergency message bar.
- Phones: the only mobile design is a hidden, older frame of the auto page. Its heading sizes, card padding and footer layout are used. Its 14px body text and 12px footer links are kept larger for readability (table cells are 14px), and the dealer list stays visible (the frame shows only the button; Logan confirmed keeping the list, 2026-12-22).
- Above 1440px (not in Figma), content grows to 1600px so the side margins stay smaller (Logan, 2026-12-22). Set by `--lp-content` in `_landing-page.scss`. Tables, calculators, forms and centered text keep their design widths.
- The calculator, loan application and message form all use the design's 768px. Wider forms, matching the main site's `/loan-application/` page, were tried on 2026-12-22 and reversed the same day (Logan). JotForm insets its fields 22px, so its frame is 812px wide on desktop.

## Design update (2026-12-29, Logan: "get all of those added")
Built from the Figma file as it stood on 2026-12-29. Where the pages still differ from it on purpose:
- Auto Loans and Auto Refinance footnote 1 keeps December 14, 2026. Figma says October 13, 2026, before the December 14 rate change (team decision, 2026-12-22).
- "Ashley R." is spelled correctly (Figma: "Ashely").
- The two columns of cards under "Find the Personal Loan That Fits Your Needs" are the same width. Figma's differ by 30px.
- Footer links Personal Loan/Auto Loan, Checking and Savings go to the site's existing pages. They are editable per page ("Footer Links").
- JotForm leaves blank space at the bottom of its frame (more when the frame is wider than 768px). The pages trim it so the section ends with the same padding as the others (Logan, 2026-12-29). The amounts are in `_landing-page.scss` and `jotform-spacing.js`; recheck them if the form's theme or "Powered by" line changes in JotForm.

## Ziflow revisions (2026-12-30, team proofs of all three pages)
- Personal Loans: footnote 2 (Federal Reserve G.19) is removed and "more than 20% APR" points to footnote 1. Auto Refinance: footnote 4 is removed, along with its marker in the first FAQ; that answer still says a longer term can cost more.
- List icons follow the designer's updated Figma icons.
- The site-wide notice bar uses smaller text on phones, on the landing pages only.
- Videos open in a popup on phones too, on the landing pages only. The rest of the site sends phones to YouTube, which also fails inside Ziflow's preview.

## Google Ads conversions (2026-12-31)
- A submitted loan application is the primary conversion (Drew, through Logan). Contact form and phone link clicks are secondary.
