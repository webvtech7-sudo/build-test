# Build4U Demo Studio

A floating **“Preview a free demo”** button. A visitor gives a few details and picks an industry; the plugin saves the lead, mails you, and builds an eleven-section demo site in a full-screen preview with **its own colours, fonts and layout** — deliberately unlike the host theme, and different for every lead.

No React, no Tailwind, no CDN. One CSS file, one JS file and a small set of bundled photos — and the page itself makes no external request unless you switch Zoho CRM or reCAPTCHA on.

```
build4u-demo-studio/
├── build4u-demo-studio.php              bootstrap, options, REST + admin-ajax, footer shell
├── includes/class-b4u-demo-blueprints.php   eleven industry content sets
├── includes/class-b4u-demo-zoho.php         Zoho CRM hand-off (OAuth, webhook, web-to-lead)
├── includes/class-b4u-demo-recaptcha.php    reCAPTCHA v2 / v3
├── includes/class-b4u-demo-store.php        leads + picks tables, style/layout picker
├── includes/class-b4u-demo-admin.php        settings, lead table, selected templates, CSV export
├── assets/demo.css                      trigger, dialog, preview, demo site
├── assets/demo.js                       modal, form, request, site renderer
├── assets/img/                          bundled industry photography (25 photos)
├── tools/check-design.py                contrast + theme-isolation audit, no WordPress needed
└── README.md
```

## Install

1. Upload the **whole** `build4u-demo-studio` folder — every PHP file, both assets files **and** `assets/img/` — into `wp-content/plugins/`. A partial upload is the one way to see a WordPress “critical error”, and the plugin now spots it: the demo button simply stays off and wp-admin lists the missing files.
2. Activate **Build4U Demo Studio**. Two tables are created on activation: `wp_b4u_demo_leads` and `wp_b4u_demo_picks` (`DB_VERSION` 1.6.0). Upgrading from 1.6.x adds the picks table on the next page load — no re-activation needed.
3. Open **Demo Studio** in wp-admin to set the button label, floating toggle, dialog copy and notification email.
4. The floating button appears site-wide; `[build4u_demo]` places an extra inline trigger anywhere.

### What is new in 1.15.2

**The tab is square and still.** No rounding, no hover.

- `border-radius: 0` on the tab at every width (desktop tab, phone pill, full-width bar).
- No `transition`, no hover lift, no hover brightness — the button does not move or fade when the pointer crosses it. Focus ring stays, so keyboard users still see where they are.
- The inline `[build4u_demo]` button inside a page keeps its own hover: it is a normal button in the content flow, not the floating tab.

Simultaneously fixed: the shared hover rule used to rewrite the tab's `transform`, which un-rotated the vertical text for a split second on hover. That rule now applies to the inline button only.

### What is new in 1.15.1

**The trigger moved to the right edge, mid-screen.** Visitors walk past a bottom-right pill; a tab pinned to the middle of the right edge is the shape they already read as "something is over here" (the same place chat widgets live). It stays put while the page scrolls and slides 4px further out on hover.

- **Desktop:** `right: 0`, `top: 50%`, vertical text, rounded on its left side only, soft shadow on the left. Under the WordPress admin bar it drops 16px so nothing overlaps.
- **Phones (≤620px):** unchanged — the same bottom pill as before, full-width bar at ≤420px. A sideways tab fights the thumb, so it never appears there.
- **Nothing else moved:** same button element, same `data-b4u-demo-open` hook, same label option, same dialog, same demo, same lead flow. The trigger still sits under the scrim while the dialog is open, so it never floats over the preview.

### What is new in 1.15.0

**Every customer gets their own layout.** The demo used to alternate section backgrounds on a fixed three-beat loop and pad every section the same way, so two customers with different palettes still *breathed* identically. Two new axes fix that:

| Axis | Values | What the visitor sees |
| --- | --- | --- |
| `rhythm` | `alternate`, `reverse`, `sparse` | which sections get a tinted band, which get an inset card, and how often |
| `density` | `airy`, `compact` | section padding and heading spacing — a roomy page or a tight one |

Both come out of the same layout picker, so `Layout` code (`?b4u_debug=1`) now carries them too. Nothing else moved: order, hero, cards, palettes, photos, sections, Zoho and the lead flow are untouched, and a lead saved by 1.14.x still renders exactly as it did.

Layout space is now **35,271,936** layout combinations (120 billion pages once styling is counted). Fifty customers in a row get fifty different layout codes, fifty different page structures and fifty different palettes — verified in `variety50.php`.

**Deleting test leads no longer recycles a layout.** The counter used to be the row count, so clearing old leads rewound the whole grid and the next visitor could inherit a layout somebody already had. `B4U_Demo_Store::sequence()` now takes whichever is larger — rows in the table, or the highest lead id ever used. Nothing is lost, nothing repeats: a new customer always gets a layout nobody has seen before.

### What is new in 1.14.2

**The industry goes to the real `Industry` field now.** 1.14.1 sent it to `Description` to be safe; your Zoho already has an Industry picklist, so that was the wrong trade. The default map is `industry → Industry` again, and the safety net moved to where it belongs:

- the lead is posted with `Industry` first;
- if Zoho answers `INVALID_DATA` — a picklist value the org never defined — the **same lead is sent again with the label in `Description`**, so a visitor is never lost to a picklist;
- the web-to-lead path does the same when the 200 response is actually an error page ("Invalid data");
- the fallback is written to **Last Zoho note** in the admin, so it is visible rather than silent;
- a picklist that already has the value costs exactly one request — no retry, nothing changed.

The label is still the short name (`Manufacturing`, `Construction`, `Finance & CA`), and pointing the box at `Description` in Field mapping still works if you would rather always do that.

### What is new in 1.14.1

**The industry now reaches Zoho too.** A demo lead used to arrive as pure contact details; the industry the visitor picked stayed on the site. Now it travels with the record as a short, readable label — `SaaS & IT`, `Construction`, `Finance & CA`:

- it is part of the contact payload (`B4U_Demo_Zoho::CONTACT_KEYS`), so every destination gets it: the CRM API, the Web-to-Lead form and the webhook;
- the default target is **`Description`**, because that is a plain text field on every Zoho account — a value the `Industry` picklist does not know would make Zoho reject the whole lead;
- the admin **Field mapping** table has an "Industry" row, so switching the target to `Industry`, or to your own custom field, is one edit;
- an empty or unknown industry sends nothing at all, and city and "what do you sell?" are still never sent.

### What is new in 1.14.0

**No section repeats another.** Two neighbouring blocks were showing the *same* photographs and the *same* captions: “Built for these teams” drew restaurant-2, -3 and -4 into its cards, then “Work that looks like this” drew the same three frames with the same four industry titles underneath. That is gone by splitting the jobs:

- **Audience cards are typographic.** A glyph tile, the tag chip, a `01…04` index, the heading, the copy and the link — no photograph at all.
- **The gallery owns the photography**, with three frames and no captions, so no sentence appears twice on a page.
- **The closing panel is artwork** (a large `↗` over the gradient) instead of a fourth copy of the same picture.
- Result: **five photographs per page, every one unique** — hero 1, about 2, gallery 3-4-5. The harness asserts that no `src` repeats.

**Three background treatments, not one.** Sections rotate `plain → band → inset`: the inset variant sits in its own rounded panel with a tint wash and a soft shadow, so the page has a rhythm instead of a single column of blocks.

**Faster preview.** The image set was re-encoded (max 1000px, quality 74, metadata stripped, progressive): **10.1 MB → 5.7 MB**, average 105 KB. A demo page now loads **five frames (~526 KB) instead of eight (~1.9 MB)**, and the chosen industry's five photos are **pre-warmed** as soon as a visitor picks it, so the preview usually paints with pictures already in cache. Only the hero photo is eager + `fetchpriority="high"`; everything else stays lazy and async.

### What is new in 1.13.1

**The phone number cannot be skipped, and the form now says so.** It was already `required` in the markup, checked in the browser and refused by the REST route when empty — but nothing on screen told the visitor. Now:

- every required label carries a small accent `*` (first name, last name, email, phone, company), next to the existing `optional` markers on city and "what do you sell?";
- a field that stops the submit is highlighted — orange border, tinted ring, label in warning colour, `aria-invalid="true"` — and the flag clears as soon as the visitor types;
- the summary line above the button still reads the message, so screen readers hear the reason.

The rule itself is unchanged: required, not policed. Any number a visitor types is accepted as typed.

### What is new in 1.13.0

**The form finally looks designed.** Eleven industries used to be a tall column of full sentences — “SaaS, software, agency or IT services”, one under the other — with the selected one simply turning into a blue pill. Now:

- the picker is a **responsive grid of cards** (three across in the dialog, two on a phone), each with a letter mark, a **short name** (`SaaS & IT`, `E-commerce`, `Finance & CA`) and a tick that fades in when chosen;
- the **full label stays for screen readers** and tooltips (`aria-label` + `title`), so nothing is lost;
- the picker sits in its own band under a divider with a one-line hint: *Pick the closest match — the whole demo is written for it*;
- labels are readable rather than a whisper (`11px`, `.07em`), inputs have a real surface, hover border and a clear focus ring, the dialog is 600px wide with a little more air, and the submit button gained height, radius and a soft accent shadow.

Copy lives in `B4U_Demo_Blueprints::short_labels()`, so a new industry cannot ship without a short name (the harness fails if one is missing or longer than 15 characters).

### What is new in 1.12.1

**The Mobile canvas now behaves like a phone, hero included.** The preview's Mobile mode is a 420px column inside a desktop window, so the viewport media queries never fired inside it and the hero kept its two-column grid: the headline was squeezed into ~165px, the four badges stacked into 90px columns and broke mid-word (“DISPA / TCH”), and the photo survived as a sliver. `.b4u-demo-canvas.is-mobile` now collapses the hero to one column, drops the copy's max width, unwraps the mirrored and centred variants, caps the headline at 27px, moves the panel under the photo, makes facts two-up, stretches the buttons and shrinks the padding. Desktop and real phones are untouched — this is scoped to the Mobile canvas.

A new audit (`/tmp/rendertest/mobilecanvas.mjs`) fails whenever a rule that collapses a grid at a breakpoint has no `.b4u-demo-canvas.is-mobile` twin: 18 nested collapse rules, 6/6 hero rules, 0 gaps.

### What is new in 1.12.0

**The gallery can no longer be cropped into columns.** Every showcase picture now sits in a ratio box (`padding-top: 68%`) with an absolutely positioned `object-fit: cover` image, so a stretched grid row cannot turn a landscape photo into a tall strip. The four cards also get four *different* frames instead of repeating the first.

**Copy that wrapped badly now wraps well.** The hero eyebrow was a mono, letter-spaced, uppercase pill — fine for three words, ugly for a sentence like “Filing dates, documents and follow-ups in one file”. It is now a normal sentence in the body face, 12px, wrapping inside a rounded chip, centred on the centred hero.

**The support code is not customer copy.** `Layout P8-T0-S0-X0-N0-H3-O5-…` is hidden by default and only appears when the page is opened with `?b4u_debug=1` (it stays in the admin table and the CSV).

**A phone opens a phone preview.** Under 768px the canvas opens in the mobile column, the Desktop/Mobile switch is hidden, and a resized window re-applies the right shape. The device class is re-applied after the site renders, so a new demo no longer comes back as a desktop canvas.

**The demo can be opened from anywhere.** Three ways, all working on any page:

| How | Markup |
|---|---|
| Shortcode (styled button) | `[build4u_demo label="Get a free demo"]` |
| Your own button | `<button type="button" data-b4u-demo-open>Book a demo</button>` |
| A plain link | `<a href="/any-page/?b4u_demo=1">` or `…/#demo` |

Triggers are matched with one delegated listener, so a button anywhere in the theme works — not only the ones the plugin prints. A `?b4u_demo=1` link also loads the app on a page that has neither the floating button nor the shortcode.

### What is new in 1.11.0

**More copy, on every industry.** Each of the eleven blueprints gained two features, a fourth "who we serve" card, two more FAQs, a fourth proof point and one more line on every price plan — merged in `B4U_Demo_Blueprints::enrich()`, so the hand-written blueprints stay readable. A demo page now carries five features, four audience cards, four FAQs, four proof points and five bullets per plan (about 700 words of copy). Four of those blocks show more than before: deliverables list four features plus four proof points, and the showcase gallery shows four frames.

**Every breakpoint, no broken layout.** The demo is shown on a phone far more often than on a monitor, so the responsive layer was rebuilt around intrinsic sizing instead of a list of breakpoints:

- Card collections (audience cards, commitments, pricing, showcase, footer) use `repeat(auto-fit, minmax(min(100%, 240px), 1fr))`, so a four-card row becomes three, two or one by itself — no orphan card stranded on its own line.
- `min-width: 0` and `overflow-wrap: break-word` across the site, so one long word can no longer push the page sideways.
- The hero keeps content left / photo right on desktop and stacks content-first on a phone; the new `split-badges` and `split-chips` variants drop to two facts per row at 560px and one at 340px.
- Explicit passes at 1024 / 860 / 720 / 560 / 420 / 340: nav links fold away at 720, buttons go full width at 560, the thanks card stacks its two buttons, the dialog becomes a full-width sheet at 420 and the floating trigger spans the bottom.
- The preview's own "Mobile" switch keeps all twelve blocks, the hero facts and the gallery.

Verified by two new harnesses: a CSS parse (`rrweb-cssom`, 499 rules / 2034 declarations, none empty or `undefined`) and a responsive audit that fails if any multi-column grid rule has no narrow-screen fallback.

### What is new in 1.10.2

- **E-commerce and hospitality complete the set.** `ecommerce-1…5` (a packing bench, a doorstep handover, a warehouse scan, a product-photography setup, a van being loaded) and `hospitality-1…5` (a lobby, a made-up room, a dining room in service, the terrace at sunset, a front-desk check-in).
- **Every one of the eleven industries now has its own five bundled photos** — 55 frames, 10 MB, all inside the plugin. No industry borrows another's set any more, which is what made a fitness demo show a physio bench.

### What is new in 1.10.1

- **Fitness and finance ship their own photography.** `fitness-1…5` (dumbbell rack, a coached squat, a yoga studio, the front desk, an assessment on the body-composition scale) and `finance-1…5` (advisors with a client, returns on a desk, an insurance briefing, an accounting team, papers being signed). A fitness demo no longer shows dental instruments or a physio bench. Seven of eleven industries now carry their own set; e-commerce and hospitality follow.

### What is new in 1.10.0

- **The photos finally match the industry.** Construction and manufacturing now ship their own five-frame sets (`construction-1…5`, `manufacturing-1…5`) instead of borrowing the property and office pictures — a construction demo shows site work, finished interiors, a modular kitchen fit-out, a commercial fit-out and plans on a desk; a manufacturing demo shows a machining centre, machined parts, inspection, racking and an engineering desk. E-commerce, hospitality, fitness and finance keep the closest existing set until their own frames land.
- **“Back to home” actually goes home.** The thanks card only had *Back to the preview*, which hid the card but left the visitor inside the demo — the page never came back. There is now a second button that closes the card **and** the preview, restores the body scroll, clears the state and puts focus back on the floating trigger.
- **Two more hero compositions.** `split-badges` puts the four credibility facts in a strip **under the copy** (photo on the right, no panel), `split-chips` turns them into chips **above the headline**. With `split-right` that is three of seven hero variants built exactly like the brief: content on the left, image on the right, badges in view. The hero index is no longer clamped at five.
- **A new showcase section** between the other blocks: three photo cards of the visitor's own industry, captioned from the blueprint, in three variants (`gallery`, `strip`, `offset`). That is the twelfth section and eight photos per page, all from the bundled set — so a demo reads as a real site instead of a skeleton.
- **Layout space grew** to 7 heroes × 6 section orders × 14 axes (the new `showcase` axis), still moving on every lead.

### What is new in 1.9.0

- **First name and last name, front to back.** The dialog now asks for them separately (autofill hints `given-name` / `family-name`, both required), the request carries `firstName` and `lastName`, the leads table stores them in their own columns, and the CSV export gained *First name* / *Last name* next to the composed name. The composed `name` column is still written (`Priya Nair`), so every older feature — the mail, the pick snapshots, the admin table — keeps working untouched. A request that still sends a single `name` is split on the last space, and a lead stored before 1.9.0 is split on the fly when it goes to Zoho.
- **Lead source: “Demo Preview Form”.** Zoho's `Lead_Source` is now mapped and filled with a fixed marker, not with visitor input. It is editable on the Integrations screen (*Lead source value*) — every demo lead arrives in CRM already tagged, so the CRM view can tell demo-form contacts from everything else without a custom field.
- **DB `1.6.0`.** `first_name` and `last_name` join `wp_b4u_demo_leads` (`dbDelta`, plus the same explicit `ALTER TABLE` guard the other columns use).
- **Validation** is now two checks instead of one: both name parts must be present, then email and company. The messages say exactly which part is missing.

### Fixed in 1.8.2

- **“Connect Zoho” did nothing.** The button sent the browser to Zoho with `wp_safe_redirect()`, and WordPress silently rewrites any URL that is not on this site's own host — so the request never left wp-admin. It now uses a plain `wp_redirect()`, with a clickable fallback link if the server has already sent headers.
- **The callback URL is yours to pick.** *Zoho CRM & reCAPTCHA → Callback URL* offers both entry points: `admin-post.php?action=b4u_demo_zoho_callback` (default) and `admin.php?page=build4u-demo&b4u_demo_zoho=callback`, for hosts and WAFs that answer `admin-post.php` with a 403 or a blank page. Both are handled, and the scheme follows the site (a proxy that reports `http` in `admin_url()` is corrected to `https`).
- **Advanced override.** Paste the exact redirect URI registered in the Zoho console into *Override* and the plugin uses that string verbatim — for the consent request **and** for the token exchange, which is where a mismatch shows up as `invalid_code` / `invalid redirect uri`. The screen warns when the saved URI points at a different host, because no redirect can ever come back from there.
- **Connect with a code.** If the browser still never returns, paste the whole URL Zoho sent you (it carries `?code=…`) into the new box and press *Finish connection*. The code is parsed out of the URL, and a bare code works too.
- Version `1.8.2`. Nothing about the demo, the form or the Zoho hand-off itself changed.

### Fixed in 1.8.1

- **The phone field is required, nothing more.** 1.7.2 asked for at least seven digits and named a `+91` example, so a visitor who typed their number in their own format — or just `+91` — was stopped by a red line that would not go away. Both sides now only check that the field is not empty. Whatever the visitor writes is stored as written (`+91 98765 43210`, `(020) 7946 0958`, `98765-43210`), trimmed and capped at the column width, and it is Zoho's `Phone` field as-is.

### What is new in 1.8.0

- **A Zoho pipeline that only carries contact details.** The moment a lead is stored, a single cron job (`b4u_demo_zoho_send`) is queued for that lead and `spawn_cron()` is poked, so the visitor gets the demo without waiting on Zoho. The job maps **first name, last name, email, phone and company** into a Zoho Lead and nothing else — industry, city, what the visitor does, the layout code and the demo itself stay on this site. The name is split on the last space (`Rahul Kumar Sharma` → `Rahul Kumar` / `Sharma`, and a one-word name becomes the last name, because Zoho insists on one).
- **Three delivery paths, one switch.** CRM API over OAuth (`ZohoCRM.modules.leads.CREATE`), a Zoho Flow / Zapier **webhook**, or a classic **Web-to-Lead form** (Org ID + Form ID). *Automatic* picks the first one that is configured. The token is refreshed on demand, a stale token is retried once, and every path posts the same five mapped fields.
- **A real field-mapping screen.** Demo Studio → *Zoho CRM & reCAPTCHA* has one row per contact field (`First_Name`, `Last_Name`, `Email`, `Phone`, `Company` by default). Rename a target, or empty a row to leave that field out of the record. The redirect URI is printed there for copy-paste — a mismatch is what most “invalid redirect URI” errors come from.
- **Result per lead.** Each lead row in wp-admin carries a small `Zoho ✓ / ✗ / —` marker with the CRM record id, a **retry** link for a failed hand-off, and the CSV export gained a `Zoho` column. *Send a test contact* pushes the current admin user through the live path without creating a lead.
- **reCAPTCHA v2 or v3 in front of the form.** v3 is invisible (a score, with a configurable floor, default 0.5); v2 is the familiar checkbox, rendered inside the dialog. Only the public site key reaches the browser. Verification happens server-side before the lead is written, and both entry points (REST and `admin-ajax`) go through the same `process()`, so neither can skip it. If Google is unreachable the lead is still kept — a network problem on Google's side must not throw a visitor's enquiry away — while a wrong or missing token is rejected with a readable message.
- **Off by default, and quiet when off.** No credentials means no external request at all: the Zoho job marks the lead `skipped` and the form behaves exactly as it did in 1.7.2.
- **DB `1.5.0`.** `zoho_status` and `zoho_ref` join `wp_b4u_demo_leads` (`dbDelta`, plus the explicit `ALTER TABLE` guard). Deactivating the plugin clears any queued hand-off.

### What is new in 1.7.2

- **Six more industries.** Construction and interiors, manufacturing, e-commerce/D2C, hospitality, fitness and finance join the picker — **eleven** in all, covering the trades most Indian SMEs actually sell. Each one is a full blueprint (tagline, headline, four badges, four bento tiles, four process steps, about, three industry cards, three features, a quote, three plans, three FAQs), so a construction lead gets a site written for a builder, not a SaaS page with the words swapped. The photography comes from the bundled sets (interiors shots for construction, dining room for hospitality, clinic floor for fitness, software office for e-commerce and finance), so **no new image files and no external request**.
- **Phone number in the demo form.** A required `tel` field sits between email and company. It is validated on both sides — at least seven digits, a leading `+` kept, everything else stripped and capped at fifteen digits — so `+91 98765 43210` arrives as `+919876543210`. The number is saved with the lead, shown as a clickable `tel:` link in **Demo Studio → Leads**, included in the CSV export and in the notification mail.
- **Upgrade is automatic.** `DB_VERSION` moves to 1.4.0: the `phone` column is added to `wp_b4u_demo_leads` on the next page load (`dbDelta`, plus an explicit `ALTER TABLE` guard for hosts where dbDelta does not run). Existing leads keep working and simply show a dash where the number is missing.

### Fixed in 1.7.1

- **The thanks card no longer covers the preview.** 1.7.0 gave `.b4u-demo-thanks` a `display: flex` with no `[hidden]` guard, and an author `display` rule beats the browser's own `[hidden]` rule — so the “Great! Our team will get back to you soon.” card was painted over the demo from the moment it opened, before anyone pressed the select button. The stylesheet now carries one guard for every shell element that ships hidden (`.b4u-demo [hidden] { display: none !important }`) instead of a hand-kept list of three, and `tools/check-design.py` fails the build if a future element repeats the mistake. The card also closes on Escape and on a click on its backdrop.

### What is new in 1.7.0

- **Select this template.** The preview dock carries a primary button. Pressing it stores the full page snapshot the visitor is looking at — the entire `.b4u-site` markup — in `wp_b4u_demo_picks`, keyed to their lead, and answers with *“Great! Our team will get back to you soon.”* Each pick shows up beside the leads under **Demo Studio → Selected templates**, with a **View page** button that renders that exact snapshot (own stylesheet, sandboxing headers, no host theme around it).
- **Thirteen layout axes.** Commitments, deliverables, coverage, questions, closing and cards all gained structural variants, so the layout grid grew from 6,480 to **1,399,680** and every axis now moves on every lead.
- **Two more sections** — deliverables and coverage — so the page carries eleven sections plus the footer.
- **Mobile pass** over every new variant: the 860 px breakpoint and the in-preview *Mobile* toggle both collapse the new splits, mosaics and tables.

### Connecting Zoho CRM

1. **Zoho API console → Add client → Server-based application.** Copy the Client ID and Client Secret into *Demo Studio → Zoho CRM & reCAPTCHA* and pick the matching data centre (`zoho.in` for India).
2. **Redirect URI:** paste the one the screen prints (`…/wp-admin/admin-post.php?action=b4u_demo_zoho_callback`) into the console exactly. Then press **Save integrations**, then **Connect Zoho**, and approve on Zoho's consent screen. The scope requested is `ZohoCRM.modules.leads.CREATE` only.
3. No API client? Use **Web-to-Lead** (Org ID + Form ID from the Zoho form's hidden fields) or a **Webhook** URL from Zoho Flow — both accept the same five mapped fields.
4. Press **Send a test contact** and check that a Lead appeared in Zoho. Real leads then go automatically, one background job per submission.

ReCAPTCHA: create a v3 (or v2 “I'm not a robot”) key pair at google.com/recaptcha, paste the site key and secret, tick *Require a reCAPTCHA check*, save. The script is only loaded on pages where the button is printed.

### If you see “There has been a critical error”

0. **Fixed in 1.4.2:** 1.4.0/1.4.1 registered `B4U_Demo_Store::maybe_upgrade()` on `plugins_loaded` without ever defining that method, so every page load after activation died with *Call to undefined method*. The method now exists, the table gains its `city` / `focus` columns through it (`DB_VERSION` 1.1.0), the registration is wrapped in `method_exists()`, activation is wrapped in `try/catch`, and the whole bootstrap is wrapped in `try/catch` — a runtime error is written to an option and shown as an admin notice instead of white-screening the site.


1. The admin notice names any missing file — re-upload those first.
2. Turn on `WP_DEBUG` in `wp-config.php` and reload; the fatal line is then in `wp-content/debug.log`.
3. Nothing in the plugin needs a PHP extension beyond the WordPress minimum. String trimming runs on `mbstring` when present and falls back to plain PCRE when it is not, so a host without `mbstring` can no longer break the demo form.

## What the visitor gets

| Step | What happens |
| --- | --- |
| Click | A dialog opens with four fields (name, email, phone, company), two optional ones (city, what they do) and an industry picker. Focus moves into the dialog, Escape and backdrop close it, body scroll is locked. |
| Submit | The lead is stored, you get one email, and the demo payload comes back. |
| Preview | A full-screen overlay renders the demo with a desktop/mobile toggle, the combination hash and preset names in the dock, a **Select this template** button and a close button. The demo scrolls inside its own container — the page behind it is locked. |
| Select | Pressing *Select this template* stores the **whole page the visitor is looking at** — the full `.b4u-site` markup — in `wp_b4u_demo_picks`, next to the lead that asked for it, and confirms with *“Great! Our team will get back to you soon.”* Every pick is listed under **Demo Studio → Selected templates**, with a **View page** button that opens that exact snapshot. |

## The generated site

Eleven sections plus a footer, in the order a buyer actually reads them:

| # | Section | Content |
| --- | --- | --- |
| 01 | Nav | Company name, five links, the industry CTA |
| 02 | Hero | Headline, subhead, two buttons, live-workspace panel with four commitments |
| 03 | Process | Four numbered steps (`01`–`04`) from enquiry to handover |
| 04 | Who we are | Media panel with tag and a small card, heading, paragraph, three outcome points |
| 05 | Commitments | Four icon cards — the promises a buyer checks first |
| 06 | Industries | Three cards with a glyph, a tag chip and a one-line description |
| 07 | Quote | One customer line with author and role |
| 08 | Pricing | Three plans, clearly labelled *sample* |
| 09 | Deliverables | What is handed over, as a two-column checklist or a chip wall |
| 10 | Coverage | Service area and response times, as a band or a split with rows |
| 11 | FAQ | Accordion, or a two-column grid |
| 12 | Closing | Call to action with the honest "this is a sample" line — a band, or copy beside a photo |
| 13 | Footer | Brand and blurb, three contact rows, two link columns, a quote card, and a legal bar |

Sections 03 and 04 stay put (they explain the business). The other seven — commitments, deliverables, industries, coverage, proof, pricing and questions — rotate through six different orders, so the same content reads differently for every lead, and each of them has its own structural variants on top of that.

## Every lead gets a different website

The demo is a **stranger's website, not your theme**. It carries its own colours, fonts, headline treatment and corner system, and never reads `--accent`, `--font-body`, `--radius-lg`, `--glass` or any other host token — a rule-level audit in the test suite fails the build if a `.b4u-site` rule touches one. Only the widget around it (floating button, form, dock) follows the theme, because that part has to sit on your site.

**Two grids, rotated together.** The *style* grid is 18 palettes × 7 type treatments × 3 headline treatments × 3 corner shapes × 3 header arrangements = **3,402 styles**. The *layout* grid is 7 heroes × 6 section orders × 3 about blocks × 4 card styles × 3 process styles × 3 commitment styles × 2 deliverables × 2 coverage × 3 proof styles × 3 pricing styles × 2 FAQ styles × 3 showcase styles × 3 section rhythms × 2 densities × 2 closings × 3 footers = **35,271,936 layouts**. `B4U_Demo_Store::next_layout()` walks both from the lead count — and every layout axis steps by a number coprime with its own size, so *every* axis moves on every single lead instead of only the fastest ones. 3,402 × 35,271,936 = **119,995,126,272 possible pages**, and two consecutive leads always differ in both colour and structure.

### Palettes

| Light | | Dark | |
| --- | --- | --- | --- |
| Forest light | paper + deep green | Ink mono | black + off-white |
| Slate indigo | cool grey + royal blue | Midnight cyan | navy + cyan |
| Ocean teal | blue-grey + teal | Violet night | dark plum + lavender |
| Plum paper | lilac white + purple | Black amber | near-black + amber |
| Warm sand | cream + terracotta | Crimson ink | red-black + coral |
| Blush rose | pale pink + crimson | Ice navy | navy + bright blue |
| Olive field | sage + olive | Emerald deep | forest black + mint |
| Paper black | white + black only | Tangerine night | espresso + orange |
| Coast blue | sky white + ocean blue | | |
| Mustard cream | cream + ochre | | |

### Layout axes

| Axis | Values |
| --- | --- |
| Hero | copy left / photo right, photo left / copy right, centred above a wide photo, full-bleed photo band with the copy over it, photo with the facts card overlapping its edge |
| Section order | six orders of commitments, deliverables, industries, coverage, proof, pricing and questions |
| About | media right, media left, media stacked above the copy |
| Cards | 3-up grid, asymmetric first card, horizontal rows with the photo at the side, mosaic (one tall card beside two) |
| Process | four across, 2 × 2, vertical timeline |
| Commitments | four icon cards, two-up rows, single-column list |
| Deliverables | two-column checklist, chip wall beside the copy |
| Coverage | full-width band with chips, split with a pinned row list |
| Proof | quote band, quote beside the questions (merges two sections into one), wide quote strip with the author on the same line |
| Pricing | even cards, the picked plan lifted out of the row, a comparison table of rows |
| Questions | accordion, two-column grid |
| Closing | call-to-action band, copy beside a photo |
| Footer | four columns, centred, single compact row |

### The style axes

| Axis | Values |
| --- | --- |
| Type | Grotesk sans, editorial serif, neutral system, technical mono, uppercase editorial, humanist sans, condensed poster |
| Headline | Centred (640 px), left-aligned (680 px), display (780 px, tighter tracking, larger) |
| Corners | Soft `22px`, sharp `4px`, pill `30px` |
| Header | Links inline, centred links, two-row header |
| Hero | Copy left with photo right, photo left with copy right, centred copy above a wide photo |
| Section order | Six orders, so the blocks are never stacked in the same sequence |

**Loop order matters**: palette varies fastest, then hero, then header, then headline, then type, then section order, then corners. The first eighteen leads get eighteen different palettes, and **no two consecutive demos share a colour**.

Contrast and theme isolation are audited by script (`python3 tools/check-design.py`, no dependencies) across all 18 palettes: ≥ 7:1 body text, ≥ 5:1 soft text, ≥ 4.5:1 muted text, ≥ 4.5:1 button text and ≥ 3:1 accent on background.

Fonts are system stacks, so eighteen palettes and seven type treatments cost **zero font requests**. Nothing is fetched from a CDN, nothing is licensed.

Add a preset with the `build4u_demo_style_presets` filter plus a matching `[data-palette|data-type|data-heading|data-shape|data-nav="id"]` block in `assets/demo.css` — the filter only carries ids and labels, colour stays in the stylesheet.

## Content follows the visitor's details

The form asks for name, email and company; **city and "what do you sell" are optional** and change the copy:

| Input | Where it lands |
| --- | --- |
| Company | Logo, footer brand, closing headline, `{company}` in every blueprint string |
| City | Hero kicker (`· Kanpur`), about paragraph, footer contact rows (adds a location row) |
| What you sell | A focus line under the hero subhead, in the visitor's own words |

City and focus are stored on the lead and appear in the admin table, the CSV and the notification email, so the enquiry arrives with context instead of just a company name.

## Content## Content

Eleven industries ship with the plugin: **SaaS/agency, real estate, restaurant, medical, education, construction, manufacturing, e-commerce, hospitality, fitness, finance**. Each has a tagline, headline, subhead, four credibility badges, four bento tiles, three features, a quote, three plans and FAQs.

Two deliberate content rules:

* **No invented numbers.** Badges read “Same day”, “Fixed scope”, “Title first” — commitments you can keep — instead of fake “₹4.8M pipeline” and “1,200+ workspaces” claims.
* **Pricing is labelled sample.** The preview says so in the section head, so a prospect never mistakes placeholder amounts for a quote.

Add your own industry:

```php
add_filter( 'build4u_demo_blueprints', function ( $all ) {
	$all['logistics'] = array(
		'label'      => 'Logistics & transport',
		'tagline'    => 'Dispatch, tracking and proof of delivery',
		'headline'   => 'Every truck accounted for',
		'subhead'    => '{company} runs dispatch and delivery proof in one board.',
		'cta'        => 'Book a dispatch walkthrough',
		'badges'     => array( /* four: value + label */ ),
		'bento'      => array( /* four: badge, title, desc — becomes the commitment cards */ ),
		'features'   => array( /* three: title, desc — the first two become about bullets */ ),
		'process'    => array( /* four: title, desc — the numbered steps */ ),
		'about'      => array( 'title' => '…', 'body' => '{company} …', 'tag' => 'Who we are', 'points' => array( /* three */ ) ),
		'industries' => array( /* three: tag, title, desc */ ),
		'proof'      => array( 'quote' => '…', 'author' => '…', 'role' => '…' ),
		'pricing'    => array( /* three: name, price, period, popular, features[] */ ),
		'faqs'       => array( /* two or more: q, a */ ),
	);
	return $all;
} );
```

`{company}` is replaced with the visitor's company name in every string, including nested arrays.

The footer builds itself from the blueprint: the brand blurb is the tagline, and the contact rows use a derived `hello@company.in` with masked placeholders for the phone and WhatsApp — a demo should never invent a working number.

## Lead storage

* Both entry points (the REST route and the `admin-ajax` fallback) forward name, email, **phone**, company, **city**, **focus** and industry into `process()`; 1.4.2 dropped city/focus in the REST adapter, so leads from the main path were saved without them.
* Table `{prefix}b4u_demo_leads`: name, first name, last name, email, phone, company, city, focus, industry, layout hash, Zoho status and record id (up to 80 characters: it carries the style, hero, section order and layout id), created at. City and focus are read from the request (`process()` used an undefined `$payload` in 1.4.0, so they were being saved empty). The schema upgrades itself in place (`dbDelta`) when the stored version is behind, so earlier leads survive.
* Admin screen shows the latest 200 with a total count; **Export CSV** pulls up to 5,000 rows.
* One notification email per request, sent to the address on the settings screen.

## Requests and safety

* REST route `POST /wp-json/build4u-demo/v1/generate`, with an `admin-ajax.php` fallback for sites where `wp-json` is blocked. Same server handler either way.
* Name, email and company are validated on both sides; phone is required but never re-formatted; **reCAPTCHA** (when on) is verified server-side before the row is written; industry is whitelisted against the blueprint keys.
* Hidden honeypot field — bots that fill it get a 400.
* Rate limit: 8 requests per IP per 15 minutes.
* The layout picker reads usage counts from the leads table; if a host blocks `SHOW TABLES` it falls back to rotating the style and layout grids by the number of leads, so designs still differ instead of repeating the first one.
* The blueprints are rendered with `textContent` only; a company name containing `<img onerror=…>` or `<script>` shows up as text, never as markup (covered by a test).

## Design notes

* The plugin chrome (trigger, dialog, dock) reads the theme tokens, so the widget always belongs on the site. The generated demo resolves its own `--p-*` preset first and falls back to the same tokens when no preset is sent.
* Accent tints use `color-mix()` where supported.
* Dialog inputs are scoped with `#b4u-demo-dialog` so the theme's global field styling does not fight the local one.
* The theme flattens `<button>` shadows with `!important`, so states rely on borders, background and `outline`.
* Single-file CSS/JS: no build step, no dependencies, nothing requests a third-party host.
* Reduced-motion preference disables the pulse and spinner animations.
* Performance: `content-visibility: auto` on each demo section so off-screen blocks skip layout and paint; grids are built in a `DocumentFragment` and attached once; the CSS is pruned of the retired bento/split rules; assets are one 39 KB stylesheet and one 28 KB script, both versioned for cache-busting and neither parser-blocking.
* Photography: 25 industry photos (five each for office/software, property, restaurant, clinic, classroom) are **bundled inside the plugin** — the six new industries reuse those sets by alias under `assets/img/`, generated for Build4U — no stock licence, no CDN, no request to another host. The hero takes frame 1, the "who we are" panel takes frame 2 and the three industry cards take frames 3–5, all from the visitor's own industry set, `loading="lazy"` + `decoding="async"` with real `alt` text. A photo that fails to load removes itself, leaving the gradient artwork.
* Section visuals outside those photos are gradient and grid compositions with inline SVG glyphs, so the design still holds with photography disabled.
* No emoji anywhere: icons are inline SVG using `currentColor`.

## Scrolling (important)

The Build4U theme runs Lenis for smooth page scroll, and Lenis cancels native wheel events at the window. A fixed overlay with its own scroll container therefore appears frozen — the demo looked correct and refused to scroll.

Three defences, all in place:

1. `data-lenis-prevent="true"` on the scroll container, the dialog and the preview shell, which is Lenis's own documented opt-out (the theme already uses it on the mobile drawer).
2. A capture-phase `wheel` / `touchstart` / `touchmove` listener on the container that stops propagation, so a page-level scroll handler never sees the event.
3. `min-height: 0` on the flex child, so the container can actually shrink below its content height and produce an overflow.

`touch-action: pan-y` and `overscroll-behavior: contain` finish the job on mobile.
