# GA4 tracking on amatchless.com (theme 3.34.0)

GTM container `GTM-N5F7RG6V` loads GA4 (`G-3N1D2H5MR8`). Site Kit also loads the Google tag `GT-57V3975V` for the same stream; checked on 12 Dec 2026 that a page sends one `page_view`, not two.

## Page views
Automatic on every page, including the service pages (/business-consultancy/, /business-discovery-strategy/, /seo-aeo-geo/, /google-meta-ads/, /social-media-management/, /ai-automation/, /custom-software-web/, /influencer-marketing/). Nothing to add.

## Events the theme sends (assets/js/site.js)
Every click on a link or button sends exactly one of these:

| Event | When | Parameters |
|---|---|---|
| calendly_click | any "Book a call" button | click_source, link_text |
| whatsapp_click | WhatsApp links and floating button | click_source, link_text |
| email_click | mailto links | click_source, link_text |
| phone_call_click | tel links | click_source, phone_number |
| social_click | social profile links | social_platform, click_source |
| outbound_click | other external links | outbound_url, link_text, click_source |
| cta_click | any `.btn` button | cta_text, cta_location, cta_href |
| card_click | case study, testimonial, blog and contact cards | card_type, card_title, card_url, click_source |
| nav_click | header, Services dropdown, mobile menu, footer links | nav_link_text, nav_link_url, nav_location (header, services_dropdown, mobile_menu, mobile_services_menu, footer) |
| link_click (new) | any other link | link_text, link_url, click_source |
| button_click (new) | any other button (Services toggle, menu button, ...) | link_text, click_source |

Other events: calendly_scheduled (booking made), form_start, form_submit_attempt, form_submit_success, form_error, generate_lead, careers_application, faq_open, scroll_depth, section_view, time_on_page, exit_intent, consent_update. Ad landing pages (landing.js) add lp_view.

## GTM changes (done 12 Dec 2026, container version 5 live)
The GA4 event tag forwards only the events listed in its trigger regex. On 12 Dec 2026 that regex was:

`^(cta_click|form_start|form_submit_attempt|form_submit_success|generate_lead|form_error|scroll_depth|faq_open|whatsapp_click|phone_call_click|section_view|exit_intent|time_on_page|outbound_click|social_click|nav_click|email_click|card_click)$`

so Calendly clicks and bookings never reached GA4. In GTM:

1. Triggers: open the Custom Event trigger used by the GA4 event tag, set Event name (regex) to
   `^(cta_click|form_start|form_submit_attempt|form_submit_success|generate_lead|form_error|scroll_depth|faq_open|whatsapp_click|phone_call_click|section_view|exit_intent|time_on_page|outbound_click|social_click|nav_click|email_click|card_click|calendly_click|calendly_scheduled|careers_application|link_click|button_click|lp_view)$`
2. Variables: add a Data Layer Variable `DLV - link_url` (name `link_url`), and `DLV - lp_service` (name `lp_service`).
3. Tags: in the GA4 event tag, add event parameters `link_url` = `{{DLV - link_url}}` and `lp_service` = `{{DLV - lp_service}}`.
4. Submit and publish.

## GA4 admin changes (custom dimensions done 12 Dec 2026; key event still to do)
1. Admin > Events: once `calendly_scheduled` shows under Recent events (after the first booking), click its star to make it a key event. GA4 has no way to add a key event before the event has arrived. Existing key events: generate_lead, whatsapp_click, phone_call_click, email_click.
2. Admin > Custom definitions: add event-scoped dimensions `link_url` and `lp_service`. The other parameters are already registered.
