# Analytics tracking

Google scripts load only after the visitor accepts. Refusing stops the events and removes the Analytics cookies.

## Setup

In the server `.env`:

    GOOGLE_ANALYTICS_ID=G-DJKFVZ7SPM
    GOOGLE_TAG_MANAGER_ID=GTM-K25SQVZ6

- **Analytics** receives page views and all events below, directly from the site.
- **Tag Manager** is for other tags, such as Google Ads or Meta. On 28 December 2026 the published container `GTM-K25SQVZ6` was empty.
- **Do not add a GA4 tag for `G-DJKFVZ7SPM` inside Tag Manager.** Visits would be counted twice.
- The site loads Tag Manager after consent, so do not paste Google's snippet or its `noscript` part into the pages. Advertising consent stays refused: an advertising tag needs a new consent choice and privacy text first.
- `GTM-57LD6F67`, used before, is no longer needed.

**User-provided data:** on the same date, the Google tag for this property had automatic detection of e-mail addresses, phone numbers and postal addresses switched on. Turn it off in Google Analytics: Admin, Data collection, User-provided data collection. The privacy page says that these details are not sent.

Run `bash deploy/install.sh` after changing `.env`.

## Events

| Event | When | Extra data |
|---|---|---|
| `whatsapp_click` | Click on a WhatsApp link | |
| `phone_click` | Click on the phone number | |
| `email_click` | Click on the e-mail address | |
| `quote_start` | First entry in the quote form, once per page | |
| `quote_submit` | The request was received by the site | |
| `service_view` | A service page is opened | |
| `project_view` | A photo is opened in the viewer | `project_id` |
| `language_change` | Another language is chosen | `new_language` |

Every event also has `site_language` and, on a service page, `service`. Names, phone numbers, messages and photos are never sent.

## In Google Analytics

1. Admin, then Events: mark `quote_submit`, `whatsapp_click` and `phone_click` as key events, once they appear.
2. Admin, then Custom definitions: add `service`, `site_language` and `new_language` as event-scoped dimensions.
3. Check with Reports, then Realtime: accept the banner on the live site and click the WhatsApp button.

A click on WhatsApp or the phone number does not prove that a message was sent or a call was made. Visitors who refuse are not counted.
