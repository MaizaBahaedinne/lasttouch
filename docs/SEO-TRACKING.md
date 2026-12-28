# Analytics tracking

Google scripts load only after the visitor accepts. Refusing stops the events and removes the Analytics cookies.

## Setup

Use **one** code in the server `.env`, never both:

- `GOOGLE_ANALYTICS_ID=G-DJKFVZ7SPM`: Google Analytics directly. Recommended.
- `GOOGLE_ANALYTICS_ID=GTM-57LD6F67`: Tag Manager. Each event below then needs its own trigger and GA4 tag inside Tag Manager, otherwise only page views are counted.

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
