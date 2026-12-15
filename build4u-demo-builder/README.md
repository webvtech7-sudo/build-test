# Build4U Demo Builder

A floating **“Preview a free demo”** button. A visitor gives a **first and last name**, email, **phone number**, company and industry, and gets a nine-section demo site in a full-screen preview; the plugin saves the lead, **pushes it into Zoho CRM three minutes later**, and mails you — with **its own colours, fonts and layout**, deliberately unlike the host theme and different for every lead.

**This is a completely fresh install.** Every option, table, transient, REST route and hook uses its own `b4u_db_*` prefix, so it starts with empty settings and empty lead tables and never reads a byte of data from any other demo plugin on the site. Install it beside them, or delete them — nothing carries over.

No React, no Tailwind, no CDN, no external requests. One CSS file, one JS file and a small set of bundled photos.

```
build4u-demo-builder/
├── build4u-demo-builder.php              bootstrap, options, REST + admin-ajax, footer shell
├── includes/class-b4udb-blueprints.php   ten industry content sets
├── includes/class-b4udb-store.php        leads + picks tables, style/layout picker
├── includes/class-b4udb-zoho.php         Zoho CRM: OAuth, lead creation, webhook fallback
├── includes/class-b4udb-recaptcha.php    reCAPTCHA v3 / v2 wrapper + siteverify
├── includes/class-b4udb-admin.php        settings, lead table, selected templates, CSV export
├── assets/demo.css                      trigger, dialog, preview, demo site
├── assets/demo.js                       modal, form, request, site renderer
├── assets/img/                          bundled industry photography (35 photos)
├── tools/check-design.py                contrast + theme-isolation audit, no WordPress needed
└── README.md
```

## Install

0. **Nothing to migrate.** Deactivate any other Build4U demo plugin if you do not want two buttons on the site; this one has its own settings, its own tables and its own shortcode.
1. Upload the **whole** `build4u-demo-builder` folder — every PHP file, both assets files **and** `assets/img/` — into `wp-content/plugins/`. A partial upload is the one way to see a WordPress “critical error”, and the plugin now spots it: the demo button simply stays off and wp-admin lists the missing files.
2. Activate **Build4U Demo Builder**. Two tables are created on activation: `wp_b4u_db_leads` and `wp_b4u_db_picks` (`DB_VERSION` 1.4.0). Upgrading adds the `phone` and `zoho_*` columns on the next page load — no re-activation needed.
3. Open **Demo Builder** in wp-admin to set the button label, floating toggle, dialog copy, notification email and Zoho CRM.
4. The floating button appears site-wide; `[build4u_builder]` places an extra inline trigger anywhere.

### What is new in 1.0.1 — a demo that cannot fail silently

The report was "after the form, nothing opens; only the home page is there". That is what a demo looks like when **`demo.js` never runs**: the markup is static, so the button exists, the dialog is hidden, and every click is ignored. Nothing on the page said so.

- **A boot marker.** The shell prints a small red line that only `demo.js` removes. It stays invisible for three seconds and then reveals itself if the script never started, naming the exact URL to open (`…/assets/demo.js`). A 404 or an error page there means a partial upload; a minified or rewritten file means a cache plugin.
- **Missing assets are caught before they are enqueued.** If `assets/demo.js` or `assets/demo.css` is not readable, the plugin stops enqueueing, prints *why* on the page as a plain red strip, and lists the file in wp-admin. A half-uploaded folder used to look like a working site with a dead button.
- **A script that runs but finds no demo markup says so too** — after six seconds it shows *Demo markup missing · cached HTML is older than the plugin*, which is the cached-page case.
- **Errors inside `demo.js` now surface as a card** (`Demo stopped · <message> · build · file:line`) instead of a console line nobody sees.
- **Demo → health check**: one button in wp-admin prints a plain-text report — asset files with sizes and dates, REST routes, AJAX action, tables and lead counts, Zoho queue, cron, and every page-cache plugin detected on the site. If the button ever misbehaves again, that text answers it in one round.

### What is new in 1.0.0 — first release

- **Contact details only go to Zoho.** The CRM receives first name, last name, email, phone and company — nothing else. Industry, city, focus, the template/layout code, lead source and the free-text description stay in this database, so Zoho has no mapping to reject and no demo internals leak into the CRM. Opt back in with `add_filter( 'b4u_db_zoho_send_template_details', '__return_true' );`.
- **The push happens three minutes after the submit**, through a cron event (`b4u_db_push_lead`) — never while the visitor waits. The lead row shows `queued` until then, then `sent` / `failed`; each row has its own **Push** button. With WP-Cron off, the first wp-admin page load pushes one due lead.
- **The preview lives in the browser's top layer** (`popover="manual"` + `showPopover()`), so no theme wrapper, stacking context or header z-index can hide it. Inline geometry is the fallback, and a failed open reports on the form instead of leaving a blank page.
- **Cache plugins are told to keep their hands off** `demo.js` / `demo.css` (`data-no-optimize`, `data-no-defer`, `data-no-delay`), and the dialog prints `Build 1.0.1 · top layer` under the submit button so you can see which file the page is really running.
- **A reload can no longer hide**: the submit path leaves a breadcrumb trail, and a page load that finds an unfinished trail shows a red *Demo request interrupted* card with the last step.
- reCAPTCHA v3/v2, the field map, the lead table, template picking and CSV export are all here, unchanged in behaviour.

### What is new in 3.0.3 — the demo survives cache plugins, and says which build it is

- **LiteSpeed / WP Rocket / Autoptimize can no longer touch the demo files.** `demo.js` is printed with `data-no-optimize` / `data-no-defer` / `data-no-delay` and `demo.css` with `data-no-optimize`, so the cache plugin neither combines them into a bundle, moves them into the footer later, nor holds them back until the first interaction. Those three rewrites are the classic way a working demo turns into "loading, then just the website".
- **The dialog shows its build.** Under the submit button: `Build 3.0.3 · top layer` (or `· fixed overlay` on a browser without the popover API). One glance tells you whether the page is really running the new file or a cached older one.
- **The panel tells you when LiteSpeed is active** and links straight to *LiteSpeed Cache → Toolbox → Purge All* — the step that actually matters after every update.

### What is new in 3.0.2 — an interrupted submit reports itself

A page load in the middle of a submit leaves **no error message**: the visitor only sees the site again, which is impossible to diagnose from a screenshot. The form now leaves a breadcrumb trail (`submit → captcha → request → response → overlay`) in `sessionStorage`; if the next page load finds a trail that never reached `overlay`, it shows a red card at the top of the page:

> **Demo request interrupted** — the page reloaded before the demo could open. Build 3.0.2, last step: `request`.
> `submit → request`
> Please screenshot this card and send it to us.

The card is appended to `<body>` with its own CSS (no theme CSS applies), it can be dismissed, and the trail is cleared as soon as it is reported — so a normal visit stays quiet. Every step is also logged to the console as `[build4u] <step>`.

The submit button now also carries its own click handler (`preventDefault` + the same submit path), so a theme that swallows the form's `submit` event cannot fall back to a native POST.

### What is new in 3.0.1 — Zoho push moved to 3 minutes later

**The form no longer talks to Zoho at all.** If the CRM is slow, firewalled or the host kills long requests, that used to sit between the visitor and their demo. Now:

1. The visitor submits. The lead is **saved to the table immediately** (nothing is lost whether they pick a template afterwards or close the tab) and the **demo is returned and opened at once**.
2. A cron event (`b4u_db_push_lead`) is scheduled **180 seconds later** and pushes that lead to Zoho — API, webhook or Web-to-Lead, exactly as configured — while nobody is waiting. The row shows **queued** until then, then `sent` / `failed`.
3. `spawn_cron()` is called after the response so a busy site does not wait for the next unrelated page view.
4. **If WP-Cron is disabled** on the host: the first wp-admin page load after the delay pushes one queued lead (at most once a minute), and every row in the lead table still has its own **Push** button.
5. The delay is a filter — `add_filter( 'b4u_db_zoho_delay', fn() => 60 );` — and `0` means "on the next cron run".

The notification email still goes out right after the response (it never blocks the demo), and it now says the CRM push is queued.

### What is new in 3.0.0 (refined release)

This is the same product under a new name and folder — **Build4U Demo Builder** — so a site can install it next to, or instead of, `build4u-demo-studio`. It keeps the tables (`wp_b4u_db_leads`, `wp_b4u_db_picks`) and every option key, so **switching plugins keeps your settings, the Zoho connection and every saved lead**; only one of the two may be active (loading both would redeclare the same classes), and this copy steps aside with a plain admin notice if the studio plugin is still active.

**The demo preview now lives in the browser's top layer.** The overlay is a `popover="manual"` element and is opened with `showPopover()`. A top-layer element is painted above *every* stacking context, so nothing on the host page can hide it any more — not a transformed/`filter`ed wrapper, not a sticky header with `z-index: 99999`, not a theme that re-parents the page shell. Where the API is unavailable the 2.2.4 inline geometry still covers the viewport, and a final visibility check after the opening frame re-applies both, then reports on the form instead of leaving the page looking untouched.

Everything from 2.2.4 is included: the demo is drawn **before** the overlay is shown, a failed draw restores the form with a readable message, a native form POST can no longer take over, and a stale/mismatched shell is detected instead of drawing into a detached node.

### Fixed in 2.2.4

**Loading finished and the visitor landed back on the site's home page.** The request was fine — the overlay was the problem. `openPreview()` hid the dialog and showed the preview *before* drawing the demo, so anything that went wrong in between left a transparent, empty full-screen layer over the page: the visitor saw the site behind it and read that as "the demo never opened". Four guards now make that impossible:

- **Draw first, cover second.** The demo page is built while the form is still on screen. If the render throws, or the canvas comes back empty, the overlay is never shown: the dialog stays, the loading panel goes, the button is enabled and the visitor reads *"The demo could not be drawn. Please reload the page and try again."* The same restore path runs for every failure (`restoreForm()`).
- **The overlay carries its own geometry.** `position`, all four offsets, `width`/`height`, `display:flex`, `overflow`, `z-index: 2147483000` and an opaque background are set **inline** when the preview opens (and cleared on close). A stale cached stylesheet, a stylesheet that failed to load, or a theme header with a bigger `z-index` can no longer leave the preview invisible behind the page.
- **Native submit can't take over.** The form carries `onsubmit="return false"` and a document-level *capture* submit listener cancels the event, calls the same handler and sends exactly one request. Before this, a theme or page builder that re-rendered the form dropped our listener, the browser did a real POST and the page reloaded to the home page.
- **A detached shell is detected.** If the theme replaced the markup (or an old cached HTML is paired with the new script), `openPreview()` sees the canvas is no longer in the document and reports *"This page is running a different version of the demo… reload (Ctrl+F5)"* instead of drawing into a node nobody can see.
- `bind()` guards the scroll container, so a stale shell can no longer abort the whole binding and leave the submit button dead.

### Fixed in 2.2.3

**The form was filled in and the demo never appeared.** The lead was saved, but the visitor's browser sat on a spinner: Zoho and the notification email ran *before* the JSON was returned, so one slow (or firewalled) outbound call to `zohoapis` held the whole request — and on a shared host that can also hit the PHP time limit, which looks exactly like "the demo page never comes".

- **The demo is now built and returned first, Zoho and mail run afterwards.** The lead is inserted, the payload goes back to the browser, then `fastcgi_finish_request()` (PHP-FPM / LiteSpeed) hands the response to the visitor while the script keeps working. The row records `sent` / `failed` when the push finishes, and **Send a test lead** can still push it by hand — a blocked CRM costs you nothing but the status.
- **No request can hang forever.** Each AJAX/REST attempt now has a 75-second abort timer with a plain message (*"The server took too long to answer…"*) instead of an endless spinner, and the form comes back with the button enabled.
- **The reCAPTCHA step has an 8-second watchdog.** If the Google script is blocked or half-loaded, `grecaptcha.ready` never fires and the old code waited for ever with the button disabled; the timeout now resolves and the form continues (or says why it cannot).
- **A render error is reported, never a blank screen.** The preview call is wrapped: if the shell and the script disagree (an old cached file after an update), the visitor sees *"The demo was saved but could not be drawn…"* and the form stays usable, and the browser console gets `[build4u] preview failed`.
- **Strictly no SMTP change**, no new option, no new request: this only reorders work that already happened.

### Fixed in 2.2.2

**“Connect to Zoho” answered *Invalid Redirect Uri* / *invalid url* and the consent screen never appeared.** Zoho only shows the consent screen when the `redirect_uri` we send is byte-for-byte one of the URIs saved on that exact client, in that exact data centre. Three changes make that diagnosable and give a path that always works:

- **The redirect URI is copyable.** The panel now shows it in a read-only field with a **Copy** button (and select-on-focus as a fallback), next to the exact scope. No more re-typing `?action=b4u_db_zoho_callback` by hand and losing a character.
- **A temporary-host warning.** When the site runs on a build host such as `*.hostingersite.com`, the panel says so plainly: a client created for the real domain will never match this host, and the URI has to be added to the same client that owns the Client ID.
- **Connect with a grant code — no redirect URI at all.** New *Trouble connecting?* block: API console → **Self Client** → scope `ZohoCRM.modules.leads.CREATE`, 10 minutes → *Generate Code* → paste the code here. The token request sends `grant_type`, `client_id`, `client_secret` and `code` and **no `redirect_uri`**, so a mismatch cannot happen. Pasted codes are cleaned of quotes, spaces and newlines before the exchange.
- The refresh token, API domain and connection time are stored exactly as on the OAuth path, so lead delivery, **Send a test lead** and the field map behave identically. The *denied* notice now names the two real causes (URI not identical, or Client ID from another data centre) and points at the grant-code block.
- Both paths are filterable/unchanged for existing installs: `b4u_db_zoho_redirect_uri` overrides the URI, and the old `admin-post.php?action=b4u_db_zoho_callback` route still handles a return from Zoho.

### Fixed in 2.2.1

- **The preview now opens on a phone.** Three things could leave the visitor staring at the page after a successful submit, and all three are handled:
  - **A transformed ancestor.** Themes that wrap the page for smooth scrolling (Lenis), parallax or an off-canvas menu turn `position: fixed` into `position: absolute` inside that wrapper — the overlay opened at the top of the *document*, not the screen, so a phone scrolled to the form saw nothing. The shell is now moved to `<body>` before anything is measured.
  - **The keyboard.** The field stayed focused, so the visual viewport was still shifted when the overlay painted. Focus is released first, then the preview is shown, then a frame later the scroll is pinned to the top.
  - **Odd viewports.** After opening, the overlay is measured; if it is not covering the viewport (off by more than 2px or shorter than the screen) the offset and height are corrected in pixels. `resize`, `orientationchange` and `visualViewport` re-run the check, and closing clears it.
- **`inset` was replaced with `top` / `right` / `bottom` / `left`** everywhere in `demo.css` — iOS Safari before 14.1 and older Android WebViews ignore the shorthand, which left the scrim and the preview without offsets at all. The preview also takes `100dvh` where supported so a mobile URL bar cannot eat its bottom edge.

### What is new in 2.2.0

- **The form now asks for a first name and a last name**, matching the Zoho field map. Two half-width fields (`firstName`, `lastName`) sit where the single "Your name" box used to be; the last name is optional, the first name is required.
- The two halves travel with the lead as `firstName` / `lastName` and are stored as one `name` ("Rahul Sharma") so the table, CSV, notification and snapshot code did not change.
- **Zoho gets them as they were typed** — `First_Name` and `Last_Name` straight from the two fields, no splitting guessing which word is the surname. A one-word name still works: it is sent as `Last_Name`, which is the field Zoho insists on.
- An older client that still posts one `name` field keeps working (the server splits it), so a cached page cannot break the form.

### What is new in 2.1.0

- **reCAPTCHA on the demo form**, same wrapper as `build4u-audit-engine`. Demo Builder → **reCAPTCHA**: switch it on, pick **v3** (invisible, score based) or **v2** ("I'm not a robot" checkbox), paste the site key and secret, and set the v3 minimum score (0.1 – 0.9, default 0.5).
  - **v3** fetches a fresh token at submit time (they expire after two minutes) and sends it in the same REST / `admin-ajax` payload as the lead; the server does one `siteverify` call and rejects a score below the threshold or a mismatched action (`b4u_db`).
  - **v2** renders the checkbox above the button, reads its response on submit and resets it when the dialog is closed or the server says no.
  - **Only the public site key reaches the browser.** The secret and the last failure stay in `wp_options`; the panel shows *Last reCAPTCHA note* instead of hiding a silent block.
  - **A captcha problem is never a lost lead.** If Google cannot be reached (`siteverify` timeout, DNS), the submission goes through and the panel records why. With the toggle on but the secret empty, nothing is verified and the panel says so in yellow.
  - The rejected visitor sees one plain sentence — *"Please tick the reCAPTCHA box and try again."* / the server's own message — and the form stays open with everything they typed.
- Placeholder keys are never shipped: the panel starts with reCAPTCHA **off**, so an upgrade changes nothing until you paste a key pair.

### What is new in 2.0.1

- **Zoho now connects exactly the way `build4u-audit-engine` does** — same panel, same order, same words. One **Save connection settings** form (data centre, **Send leads by** = Automatic / API / Webhook / Web-to-Lead, Client ID, Client Secret, Web-to-Lead Org ID and Form ID, webhook URL), then the **Redirect URI** to paste into the Zoho API console with the exact scope next to it, then **Connect to Zoho** → Zoho consent → back here with a *Connected* notice and the token age. **Disconnect** forgets the refresh token; **Send a test lead** proves the path without a real visitor.
- **Three transports, one code path.** `api` (OAuth, `crm/v8/Leads`), `webhook` (Zoho Flow / Zapier JSON) and `webform` (Zoho **Web-to-Lead**, `xnQsjsdp` / `xmIwtLD` from the embed code) — the audit plugin's delivery code, reused. **Automatic** picks the first one that is configured, in that order.
- **Editable field mapping.** A table maps each demo value (first name, last name, email, phone, company, city, lead source, description, layout code) to the **Zoho CRM API field name** and to the **Web-to-Lead input name**, so a renamed or Hindi-language field works without touching PHP. Empty row = that value is not sent.
- **The SMTP panel is gone.** 1.9.0's built-in SMTP settings are removed from the plugin — no toggle, no password field, no `phpmailer_init` hook. Mail is plain `wp_mail()` again with the `From` / `Reply-To` logic of 1.8.2, the eight-entry log and the **Send a test email** button kept for diagnosis. Stale `b4u_db_smtp_*` rows were never written after this update.
- The lead pipeline is untouched: form → row in `wp_b4u_db_leads` → Zoho → notification email, and a Zoho failure never blocks the demo.

### What is new in 2.0.0

- **The email code step is gone.** A six-digit code was a delivery problem pretending to be a filter: when the host drops mail, real visitors never got a demo. The form now builds immediately. Nothing to wait for, nothing to resend, nothing that can silently eat a lead.
- **Phone number in the form.** A `type="tel"` field with `inputmode="tel"` and `autocomplete="tel"` sits between email and company. It is required by default (**Demo Builder → Phone number** turns the rule off), validated in the browser *and* on the server, and normalised to `+` and digits only — the shape Zoho accepts. Stored in a new `phone` column, shown in the lead table (tap-to-call, `tel:`), included in the CSV, and in the notification email.
- **Leads go to Zoho CRM.** Server-side, in three possible ways (all driven by the field map in 2.0.1):
  - **Zoho CRM API (OAuth).** Paste the Client ID and Client Secret from the Zoho API console, copy the **Redirect URI** the panel prints, choose the matching data centre (`in` / `com` / `eu` / `com.au` / `jp`), press **Connect to Zoho**, approve lead creation, done. The refresh token is stored and the access token is cached until it expires. Leads are created in the **Leads** module with `Last_Name`, `First_Name`, `Email`, `Phone`, `Company`, `City`, `Lead_Source = Demo Builder` and a `Description` listing the industry, what they sell and the demo layout. Zoho insists on `Last_Name`, so a one-word name is used as the last name instead of being rejected.
  - **Webhook (Zoho Flow / Zapier / Make).** No API console at all: paste a catch-hook URL and the same record is posted as JSON. Used whenever the API is not connected — good enough to have leads flowing in five minutes.
- **A failed push never costs a lead.** The row is written to `wp_b4u_db_leads` first, then pushed. `zoho_status`, `zoho_ref` and `zoho_error` are stored per lead, the table shows **sent + record id** or **failed + the reason with a “Push again” link**, and **Send a test lead** proves the connection without touching a real visitor. If Zoho is down, the demo still builds and the notification email reports `Zoho: failed: …`.
- Mail is now a convenience, not a gate: **lead → database → Zoho → notification email**. A broken mailbox costs a notification, never a lead.

### Removed in 2.0.1 — built-in SMTP (1.9.0)

- The **Outgoing mail (SMTP)** panel is gone: no host, port, encryption, mailbox or password fields, no toggle, no `phpmailer_init` hook, no stored credentials. `wp_options` has no `b4u_db_smtp_*` rows. The 1.9.0 release notes stay in the changelog only so an older entry is not mistaken for current behaviour.
- Mail is plain `wp_mail()` again, with the `From` / `Reply-To` and temporary-host logic of 1.8.2, the eight-entry log and **Send a test email** kept so a silent host is still visible in one click.
- Why: the mail server belongs to the host or to an SMTP plugin, not to a demo builder — and the Zoho connection is what actually needs configuring here.

### Fixed in 1.8.2

- **The From address no longer follows a temporary host.** On a preview build (`*.hostingersite.com`, WP Engine, Kinsta, localhost, an IP) the site's own hostname has no SPF record, so Gmail and Outlook bin the six-digit codes even though a test to your own mailbox looks fine. `From` is now, in order: the **From address** setting → `noreply@` on your **notification address's** domain → the site host *only if it is a real domain*. Temporary hosts are detected (filter: `build4u_db_temp_hosts`) and never used.
- **New setting: From address.** One field in Demo Builder; leave it empty to follow the notification mailbox's domain, or type `codes@yourdomain.com`. The panel prints the address that will actually be used, and warns in yellow when the site is still on a temporary host.
- **The test email can go anywhere.** The Email delivery form takes an address, so a code can be tested against Gmail — the mailbox your visitors actually use — instead of only the studio inbox.
- **Blocked code requests are logged too**: rate limits and dead domains now appear in the log as `code-blocked` with the reason, so a missing code has an answer either way.

### Fixed in 1.8.1

- **Codes that never arrive are now diagnosable.** Every message the plugin sends goes through one mail path: `From: noreply@<your-domain>` (never `wordpress@`), `Reply-To` set to the notification address, `Content-Type: text/plain`, and a **log entry whether it worked or not** — failures carry the exact `wp_mail_failed` message. **Demo Builder → Email delivery** lists the last eight attempts and has a **Send a test email** button, so a silent host is visible in one click instead of guessed at.
- **Dead domains are refused before a code is sent.** The address's domain is checked for an MX (or A) record, which catches the classic `gmial.com` / `gmail.co` typos. A host that cannot resolve DNS at all is detected first, and the check is skipped there rather than blocking every visitor.
- **Clearer code panel.** The fine print now says what to do when the mail is slow: check spam, press Resend after the countdown, or Change details if the address was mistyped.
- Bot traffic that reaches the form is best answered with **reCAPTCHA** (Demo Builder → reCAPTCHA) — it needs no plugin and no mail server.
- If the log says *handed over* but nothing arrives, WordPress has done its part and the host or receiving mailbox dropped it — a hosting matter. A `From` address on your own domain is the fix; the lead itself is already stored and in Zoho.

### What is new in 1.8.0

- **Email verification (OTP) before a demo is built.** The form now sends a six-digit code to the address the visitor typed. Nothing is built, stored or counted until that code comes back: `/otp` mails it (10-minute expiry, hashed, five attempts, resend on a 45-second countdown), `/verify` returns a single-use ticket, and `/generate` refuses a build without a matching ticket (`403 otp-required`). The offer is rate limited per IP and per inbox, the honeypot is checked at both steps, and **Demo Builder → Email verification** turns the whole step off if the site cannot send mail.
- **Ten industries instead of five.** Retail/D2C, transport & logistics, construction & interiors, hotels & hospitality, and CA/legal/consulting join the original five — each with its own headline, promises, process, pricing and questions.
- **Two new photo sets** (retail, logistics) and **shared pools** for related trades — construction reads from the property set, hospitality from the restaurant set, and CA/legal from the office set — so the bundle grows by ten files, not thirty.

### Fixed in 1.7.1

- **The thanks card no longer covers the preview.** 1.7.0 gave `.b4udb-thanks` a `display: flex` with no `[hidden]` guard, and an author `display` rule beats the browser's own `[hidden]` rule — so the “Great! Our team will get back to you soon.” card was painted over the demo from the moment it opened, before anyone pressed the select button. The stylesheet now carries one guard for every shell element that ships hidden (`.b4udb [hidden] { display: none !important }`) instead of a hand-kept list of three, and `tools/check-design.py` fails the build if a future element repeats the mistake. The card also closes on Escape and on a click on its backdrop.

### What is new in 1.7.0

- **Select this template.** The preview dock carries a primary button. Pressing it stores the full page snapshot the visitor is looking at — the entire `.b4u-site` markup — in `wp_b4u_db_picks`, keyed to their lead, and answers with *“Great! Our team will get back to you soon.”* Each pick shows up beside the leads under **Demo Builder → Selected templates**, with a **View page** button that renders that exact snapshot (own stylesheet, sandboxing headers, no host theme around it).
- **Thirteen layout axes.** Commitments, deliverables, coverage, questions, closing and cards all gained structural variants, so the layout grid grew from 6,480 to **1,399,680** and every axis now moves on every lead.
- **Two more sections** — deliverables and coverage — so the page carries eleven sections plus the footer.
- **Mobile pass** over every new variant: the 860 px breakpoint and the in-preview *Mobile* toggle both collapse the new splits, mosaics and tables.

### If you see “There has been a critical error”

0. **Fixed in 1.4.2:** 1.4.0/1.4.1 registered `B4U_DB_Store::maybe_upgrade()` on `plugins_loaded` without ever defining that method, so every page load after activation died with *Call to undefined method*. The method now exists, the table gains its `city` / `focus` columns through it (`DB_VERSION` 1.1.0), the registration is wrapped in `method_exists()`, activation is wrapped in `try/catch`, and the whole bootstrap is wrapped in `try/catch` — a runtime error is written to an option and shown as an admin notice instead of white-screening the site.


1. The admin notice names any missing file — re-upload those first.
2. Turn on `WP_DEBUG` in `wp-config.php` and reload; the fatal line is then in `wp-content/debug.log`.
3. Nothing in the plugin needs a PHP extension beyond the WordPress minimum. String trimming runs on `mbstring` when present and falls back to plain PCRE when it is not, so a host without `mbstring` can no longer break the demo form.

## What the visitor gets

| Step | What happens |
| --- | --- |
| Click | A dialog opens with four fields and an industry picker. Focus moves into the dialog, Escape and backdrop close it, body scroll is locked. |
| Submit | The form posts straight to `/generate`. The lead is stored, pushed to Zoho and then mailed to you — one round trip, no code to wait for. |
| Preview | A full-screen overlay renders the demo with a desktop/mobile toggle, the combination hash and preset names in the dock, a **Select this template** button and a close button. The demo scrolls inside its own container — the page behind it is locked. |
| Select | Pressing *Select this template* stores the **whole page the visitor is looking at** — the full `.b4u-site` markup — in `wp_b4u_db_picks`, next to the lead that asked for it, and confirms with *“Great! Our team will get back to you soon.”* Every pick is listed under **Demo Builder → Selected templates**, with a **View page** button that opens that exact snapshot. |

## How a demo is requested

| Step | What happens |
| --- | --- |
| Details | Name, email, **phone**, company, plus optional city and a one-line focus. The industry chips pick the content set. |
| Build | `POST /wp-json/build4u-demo-builder/v1/generate` validates the details — including the phone rule — stores the lead and picks the next unused layout. One request, no waiting on mail. |
| Zoho | The stored row is pushed to Zoho CRM immediately (API when connected, otherwise the webhook) and the outcome is written back to the row. |
| Notify | One email to the notification address, carrying the Zoho result. If mail fails the lead is still stored and still in Zoho. |

The honeypot and the per-IP limit (8 requests / 15 minutes) still guard the endpoint. There is no code step to switch off, because there is no code step.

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

**Two grids, rotated together.** The *style* grid is 18 palettes × 7 type treatments × 3 headline treatments × 3 corner shapes × 3 header arrangements = **3,402 styles**. The *layout* grid is 5 heroes × 6 section orders × 3 about blocks × 4 card styles × 3 process styles × 3 commitment styles × 2 deliverables × 2 coverage × 3 proof styles × 3 pricing styles × 2 FAQ styles × 2 closings × 3 footers = **1,399,680 layouts**. `B4U_DB_Store::next_layout()` walks both from the lead count — and every layout axis steps by a number coprime with its own size, so *all thirteen* axes move on every single lead instead of only the fastest ones. 3,402 × 1,399,680 = **4,761,711,360 possible pages**, and two consecutive leads always differ in both colour and structure.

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

Add a preset with the `build4u_db_style_presets` filter plus a matching `[data-palette|data-type|data-heading|data-shape|data-nav="id"]` block in `assets/demo.css` — the filter only carries ids and labels, colour stays in the stylesheet.

## Content follows the visitor's details

The form asks for name, email and company; **city and "what do you sell" are optional** and change the copy:

| Input | Where it lands |
| --- | --- |
| Company | Logo, footer brand, closing headline, `{company}` in every blueprint string |
| City | Hero kicker (`· Kanpur`), about paragraph, footer contact rows (adds a location row) |
| What you sell | A focus line under the hero subhead, in the visitor's own words |

City and focus are stored on the lead and appear in the admin table, the CSV and the notification email, so the enquiry arrives with context instead of just a company name.

## Content## Content

Five industries ship with the plugin: **SaaS/agency, real estate, restaurant, medical, education**. Each has a tagline, headline, subhead, four credibility badges, four bento tiles, three features, a quote, three plans and FAQs.

Two deliberate content rules:

* **No invented numbers.** Badges read “Same day”, “Fixed scope”, “Title first” — commitments you can keep — instead of fake “₹4.8M pipeline” and “1,200+ workspaces” claims.
* **Pricing is labelled sample.** The preview says so in the section head, so a prospect never mistakes placeholder amounts for a quote.

Add your own industry:

```php
add_filter( 'build4u_db_blueprints', function ( $all ) {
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

* Both entry points (the REST route and the `admin-ajax` fallback) forward name, email, **phone**, company, **city**, **focus** and industry into `process()`.
* Table `{prefix}b4u_db_leads`: name, email, phone, company, city, focus, industry, layout hash (up to 80 characters: it carries the style, hero, section order and layout id), `zoho_status` / `zoho_ref` / `zoho_error`, created at. The schema upgrades itself in place (`dbDelta`) when the stored version is behind, so earlier leads survive and simply show an empty phone.
* Admin screen shows the latest 200 with a total count, a tap-to-call phone column and a Zoho column (**sent + record id**, or **failed + reason + Push again**); **Export CSV** pulls up to 5,000 rows with the same columns.
* One notification email per request, sent to the address on the settings screen, ending with the Zoho result.

## Requests and safety

* REST route `POST /wp-json/build4u-demo-builder/v1/generate`, with an `admin-ajax.php` fallback for sites where `wp-json` is blocked. Same server handler either way.
* First name, email and company are validated on both sides (last name is optional; a one-word name is sent to Zoho as `Last_Name`); industry is whitelisted against the blueprint keys.
* Hidden honeypot field — bots that fill it get a 400.
* Rate limit: 8 requests per IP per 15 minutes.
* Optional reCAPTCHA v3 / v2 (Demo Builder → reCAPTCHA): the token travels with the lead, one server-side `siteverify` call decides, and a Google outage lets the submission through instead of losing it. The secret never reaches the browser; only the public site key does.
* The layout picker reads usage counts from the leads table; if a host blocks `SHOW TABLES` it falls back to rotating the style and layout grids by the number of leads, so designs still differ instead of repeating the first one.
* The blueprints are rendered with `textContent` only; a company name containing `<img onerror=…>` or `<script>` shows up as text, never as markup (covered by a test).

## Design notes

* The plugin chrome (trigger, dialog, dock) reads the theme tokens, so the widget always belongs on the site. The generated demo resolves its own `--p-*` preset first and falls back to the same tokens when no preset is sent.
* Accent tints use `color-mix()` where supported.
* Dialog inputs are scoped with `#b4udb-dialog` so the theme's global field styling does not fight the local one.
* The theme flattens `<button>` shadows with `!important`, so states rely on borders, background and `outline`.
* Single-file CSS/JS: no build step, no dependencies, nothing requests a third-party host.
* Reduced-motion preference disables the pulse and spinner animations.
* Performance: `content-visibility: auto` on each demo section so off-screen blocks skip layout and paint; grids are built in a `DocumentFragment` and attached once; the CSS is pruned of the retired bento/split rules; assets are one 39 KB stylesheet and one 28 KB script, both versioned for cache-busting and neither parser-blocking.
* Photography: 25 industry photos (five each for office/software, property, restaurant, clinic, classroom) are **bundled inside the plugin** under `assets/img/`, generated for Build4U — no stock licence, no CDN, no request to another host. The hero takes frame 1, the "who we are" panel takes frame 2 and the three industry cards take frames 3–5, all from the visitor's own industry set, `loading="lazy"` + `decoding="async"` with real `alt` text. A photo that fails to load removes itself, leaving the gradient artwork.
* Section visuals outside those photos are gradient and grid compositions with inline SVG glyphs, so the design still holds with photography disabled.
* No emoji anywhere: icons are inline SVG using `currentColor`.

## Scrolling (important)

The Build4U theme runs Lenis for smooth page scroll, and Lenis cancels native wheel events at the window. A fixed overlay with its own scroll container therefore appears frozen — the demo looked correct and refused to scroll.

Three defences, all in place:

1. `data-lenis-prevent="true"` on the scroll container, the dialog and the preview shell, which is Lenis's own documented opt-out (the theme already uses it on the mobile drawer).
2. A capture-phase `wheel` / `touchstart` / `touchmove` listener on the container that stops propagation, so a page-level scroll handler never sees the event.
3. `min-height: 0` on the flex child, so the container can actually shrink below its content height and produce an overflow.

`touch-action: pan-y` and `overscroll-behavior: contain` finish the job on mobile.
