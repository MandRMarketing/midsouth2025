# Decisions

## Loan landing pages (2026-12-21, Logan)
- Temporary URLs `/lp/auto-loans/`, `/lp/personal-loans/`, `/lp/auto-refinance/`, set to noindex. Final URLs come later.
- The client's Ziflow edits are ignored.
- The message form uses a placeholder recipient.
- Dealer names are plain text, with a button to the participating dealerships PDF.
- Temporary video links; real videos are uploaded later.
- Footer "Disclosures" goes to the page's own disclosures section. "Terms of Service" is removed.
- The `thefontzone.com` script is left off these pages.

## Build choices (Claude)
- The existing JotForm application is embedded. When JotForm reports a submission, the page pushes `loan_application_submitted` to the dataLayer.
- The landing header shows the site-wide emergency message when it is on. It is not in the design.
- The Medallia script is left off these pages.
- Copy follows Figma. Where Figma and the copy doc differ, see `open-questions.md`.
