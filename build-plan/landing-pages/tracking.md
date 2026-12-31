# Landing page tracking

Checked 2026-12-29 against the live pages and the published container `GTM-THGHDZD9` (version 2). On the same
day, five changes were made through the browser and **published as version 3** at Logan's request (to roll back, publish version 2).
Nothing has been changed in Meta. GA4: see "Google Ads and GA4". JotForm: see "Campaign parameters".

## Apply Now click: live
Variable `LP - Apply Button Location`, trigger `Click - LP Apply Now`, tag `GA4 - LP Apply Now Click`. Copies are in `gtm/`, in the
toolkit's `gtm plan-entity` format. They send the GA4 event `apply_now_click`
with `button_text`, `button_location` and `landing_page`. The trigger is limited to `/lp/`.

- Use an **All Elements** click trigger. A Just Links trigger never fires on these buttons, because the theme's smooth-scroll
  script stops the click before GTM's link listener sees it.
- The trigger rule was tested on the live pages: one matching click event per button click on all three.

## Meta base pixel: live, whole site
The existing `Meta Pixel - All Pages` tag (PageView, advanced matching off) is unpaused, and the `Meta Pixel ID` variable is set to
`1092182092510052`, replacing a placeholder. It fires on the whole site, not only `/lp/` (Logan, 2026-12-29). Don't also paste the
pixel script into the theme or a Custom HTML tag. `Meta - Contact Form Submission` and `Meta - Phone Link Click` stay paused until
the Meta events are agreed.

## Draft tested in GTM Preview, 2026-12-29
On all three live pages (desktop, one browser): one PageView to pixel `1092182092510052` per page load, and one `apply_now_click` to
`G-2PGSSJFS95` per click on every Apply button, with the right text, location and page. Not checked: GA4 and Events Manager
reports, or a phone. Ad blockers stop the pixel, so test with them off.

## Checked live after publishing, 2026-12-29
- One PageView per page load on the three landing pages and the home page.
- One `apply_now_click` per click on every visible Apply button on all three pages, and on Auto Loans at phone width.
- **Meta receives only the domain, not the page path** (`dl=https://www.midsouthfcu.org`). The pixel's own settings from Meta have
  Protected Data Mode on, which fits; confirm in Events Manager. Until then, don't plan audiences or conversions based on page URLs.
- Meta's bot blocking is on, so headless browsers send no PageView. Check the pixel in a normal browser.

## Campaign parameters: saved in the form
JotForm's embed copies the page's query string into the form's address. On 2026-12-30, at Logan's request, eight hidden, optional
Short Text fields were added above Submit in form `260716264091051` (IDs 93-100). Their **unique names** must stay exactly:
`utm_source`, `utm_medium`, `utm_campaign`, `utm_id`, `utm_content`, `utm_term`, `gclid`, `fbclid`.

- Checked live: all three pages pass the values to the form and all eight fields fill in. Not checked with a real submission.
- The main site's `/loan-application/` page uses the same form, so its applications record them too when the address has them.
- The parameters are lost if the visitor leaves the page they landed on before applying.

## Application submission: live in GTM version 4
- The form shows its thank-you text inside the embed; there is no thank-you page to track.
- The theme pushes `loan_application_submitted` to the dataLayer once per page view when JotForm reports `submission-completed`,
  with `form_id` and `landing_page` and no applicant data. It runs only on landing pages, so the main site's application page is
  not counted. It has not been confirmed with a real submission.
- Drew agreed on 2026-12-31 (through Logan) that a submitted application is the primary Google Ads conversion.
- `gtm/4-trigger-application.json` and `gtm/5-tag-application.json` send the GA4 event `loan_application_submit` with `landing_page`
  only. **Published as version 4** on 2026-12-31 at Logan's request (to roll back, publish version 3).
- Tested in GTM Preview on 2026-12-31, live Auto Loans page, with a simulated JotForm message: one `loan_application_submit` reached
  `G-2PGSSJFS95` with only `landing_page`. A duplicate and a message from another sender were ignored. No application was submitted.
  The test left one `loan_application_submit` event in GA4 on that date.
- Checked again after publishing, with tracking requests blocked: all three landing pages send the event once, and the homepage doesn't.
- Tested with a real JotForm submission on 2026-12-31, using a copy of the form (`263646180104149`, "TEST - do not use") swapped into the
  live Auto Loans page in one browser tab. JotForm's own message sent one `loan_application_submit` to GA4 with only `landing_page`, and
  the hidden `utm_source`, `utm_medium` and `utm_campaign` fields saved. The copy has no staff email, push alerts or integrations, and its
  SSN and driver's license fields are optional so no ID numbers were entered. The real form (`260716264091051`) wasn't submitted or
  changed. It emails `loanapplications@midsouthfcu.org`, so don't test on it. The copy was moved to JotForm's
  trash on 2026-12-31 (deleted for good after 30 days).
- Keep the old `Ads - ...` conversion tags in GTM paused: conversions now come from GA4.
- On 2026-12-31, at Logan's request, `loan_application_submit` was marked as a GA4 key event (no default value) and imported into Google
  Ads as **primary**: goal "Request quote" (Google doesn't offer this event under "Submit lead form"), one conversion per click, 90-day
  window, $1 placeholder value. Don't add a separate Google Ads tag; it would count applications twice.

## Google Ads and GA4, 2026-12-31
- MidSouth's GA4 property (`251087417`, stream `G-2PGSSJFS95`) was linked to its Google Ads account on 2026-12-30.
- `mr_contact_form_submission` and `mr_phone_link_click` were marked as GA4 key events at Logan's request. To undo, clear their stars
  in Admin > Events.
- Google Ads conversions, changed at Logan's request: added `mr_phone_link_click` and `mr_contact_form_submission` (imported from
  GA4, category Contact, **secondary**). Removed "Contact Form Submission" and "Phone Link Click", which listened for old event names
  the site doesn't send. A conversion's GA4 event can't be edited after it is created.
- Both events cover the whole site, not only `/lp/`.
- `loan_application_submit` is the only active primary conversion. "Lead form - Submit" (Google's own lead form) was made secondary on
  2026-12-31 at Logan's request. The "Submit lead form" and "Contact" goals show "Misconfigured" because they have no primary; expected.
- On 2026-12-30 the paused refinance ads still pointed to `/lp/auto-loans/`. Change them to `/lp/auto-refinance/` before launch.

## Other findings
- The message form on these pages should already send the GA4 event `mr_contact_form_submission`. Don't add a second
  `contact_form_submit` tag beside it.
- Consent was set to "granted" before any cookie banner choice in the test browser, so tags can fire before a visitor chooses.
