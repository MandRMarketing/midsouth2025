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
6. **JotForm tracking:** the GTM tag is live (version 4) and passed a test on a copy of the form. The GA4 key event and the primary Google Ads conversion are set up. Still to do: delete the test copy from JotForm, and confirm Google Ads records a conversion once ads run. See `landing-pages/tracking.md`.

## Smaller content points

### Auto Loans only
- **Dealer list:** four dealers have no working website, so they aren't linked: Five Star Chrysler, Dodge, Jeep, Ram of Warner Robins; Jeff Smith Chrysler, Dodge, Jeep, Ram; Pinky's Auto Sales; Swans Automotive. Ask the client for current addresses, or whether they still participate. Two others now go to a dealer with a different name: Phil Brannen Ford of Perry (Wingate Ford) and Sutton Chevrolet (Countryside Chevrolet). Ask whether to rename them.

### Personal Loans only
- "The average credit card charges more than 20% APR" no longer cites a source: footnote 1 covers MidSouth's own rates. Client/compliance to confirm.
- Figma leaves "Educational costs" off the "Life's Surprises" list; the copy doc has it. Built to Figma.

### Auto Refinance only
- "Ashley R." (video testimonial) had a typo in the source, now fixed.

### All three pages
- **JotForm account changes** (can't be done from the site): hide the Social Security number as it is typed, and remove "Powered by Jotform".
- Figma still shows "Terms of Service" in the footer. It stays off (Logan, 2026-12-21).
- Figma dates the auto APR footnotes October 13, 2026; the pages keep December 14, 2026.
- The footer company name differs from the design's.
- The loan application's fields don't match Figma (outlined white fields instead of grey ones without borders). They are styled in JotForm, which the page can't override.
