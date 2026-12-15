# Build4U Demo Builder

A floating **“Preview a free demo”** button. A visitor gives a **first and last name**, email, **phone number**, company and industry, and gets a nine-section demo site in a full-screen preview; the plugin saves the lead, mails you, and shows every request in wp-admin — with **its own colours, fonts and layout**, deliberately unlike the host theme and different for every lead.

**No CRM, no external calls.** Version 2.0.0 removed Zoho entirely: no OAuth panel, no field map, no cron push, no webhook, no secret stored. A lead lives in this WordPress database, in the notification email and in the CSV export — nowhere else. Nothing on the site talks to a third party.

**This is a completely fresh install.** Every option, table, transient, REST route and hook uses its own `b4u_db_*` prefix, so it starts with empty settings and empty lead tables and never reads a byte of data from any other demo plugin on the site.

```
build4u-demo-builder/
├── build4u-demo-builder.php              bootstrap, options, REST + admin-ajax, footer shell
├── includes/class-b4udb-blueprints.php   ten industry content sets
├── includes/class-b4udb-store.php        leads + picks tables, style/layout picker
├── includes/class-b4udb-recaptcha.php    reCAPTCHA v3 / v2 wrapper + siteverify
├── includes/class-b4udb-admin.php        settings, lead table, selected templates, CSV export
├── assets/demo.css                      trigger, dialog, preview, demo site
├── assets/demo.js                       modal, form, request, site renderer
├── assets/img/                          bundled industry photography (35 photos)
├── tools/check-design.py                contrast + theme-isolation audit, no WordPress needed
└── README.md
```

## Install

1. Upload the **whole** `build4u-demo-builder` folder — every PHP file, both assets files **and** `assets/img/` — into `wp-content/plugins/`. A partial upload is the one way to see a WordPress “critical error”, and the plugin now spots it: a red strip names the missing file and wp-admin lists it.
2. Activate **Build4U Demo Builder**. Two tables are created on activation: `wp_b4u_db_leads` and `wp_b4u_db_picks`.
3. Open **Demo Builder** in wp-admin to set the button label, floating toggle, dialog copy, notification email and reCAPTCHA.
4. The floating button appears site-wide; `[build4u_builder]` places an extra inline trigger anywhere.

## What is new in 2.0.0 — Zoho is gone

- **No CRM code at all.** `class-b4udb-zoho.php` is deleted, and with it the OAuth panel, the redirect URI, the grant-code box, the field map, the delivery modes (API / webhook / Web-to-Lead), the per-lead `zoho_status` / `zoho_ref` / `zoho_error` columns, the `b4u_db_push_lead` cron event and the **Push to Zoho** button. Deactivate and reactivate once and the three old columns can be dropped by hand if you want a tidy table (`ALTER TABLE wp_b4u_db_leads DROP COLUMN zoho_status, DROP COLUMN zoho_ref, DROP COLUMN zoho_error;`) — nothing reads them any more.
- **The lead is stored, mailed and exported.** That is the whole path now: `wp_b4u_db_leads`, one notification email, and **Download CSV** in wp-admin. No outbound request of any kind, so nothing can hang, time out or be firewalled between the form and the demo.
- **The saving is still behind the response** (`fastcgi_finish_request` where available), so the demo appears without waiting for the mail server.
- Everything else is unchanged: the nine-section renderer, 18 looks / 10 industries, template picking, reCAPTCHA v3/v2, the health check, the boot marker and the build chip.

## What is new in 2.0.3 — "rendered" finally means "on screen"

The 2.0.2 report was green everywhere (cache miss, our script in the page, the shell in the page, `last event: [rendered]`) and the answer was still "I cannot see the demo". `rendered` only ever meant *the canvas has children* — it said nothing about whether the overlay was on the screen.

- **The demo measures itself.** One frame after it opens, `demo.js` records the preview's box (`1280x800@0,0`), the viewport, the element actually at the centre of the screen (`inside the preview` or the theme element covering it), the computed `display/opacity/visibility`, whether it is in the popover top layer, and **what is inside**: how many sections the canvas holds and how tall it is. That string is the `detail` in the health check, and a plain-language `verdict` sits under it.
- **`not-visible` and `closed-early` are now events.** If the box is not on screen the record says so instead of lying; if the overlay closes within three seconds of opening, that is recorded too.
- **A rescue path.** When the box is off-screen the plugin lifts the preview out of whatever wrapper the theme put it in, re-applies the inline geometry and the top layer, and measures again — then, only if that fails, closes it and tells the visitor with a visible message.
- **A reparented preview still closes**: `.b4udb-preview[hidden]` (and its siblings) now carry their own `display: none !important`, because the old guard only reached elements still inside `.b4udb`.

## What is new in 2.0.2 — stale cached pages are purged, not explained

The health check that reported `last event: [rendered]` and **2 leads stored** also reported, in the same breath:

```
home page                  : 200 · 133 KB · cache: hit
demo.js in that page       : yes
demo markup in that page   : NO — the footer shell is missing
```

That is the classic half-updated site: the logged-in admin bypasses the page cache and gets the new HTML (so the demo works and leads arrive), while **visitors receive yesterday's cached copy**, which still points at the old files. It looks like "works for me, broken for everyone".

- **The plugin purges once per build, automatically.** On activation, and on the first request after any version change, it fires `litespeed_purge_all`, `rocket_clean_domain`, `w3tc_flush_all`, `wp_cache_clear_cache`, `wpfc_clear_all_cache` and `wp_cache_flush` — whichever exist.
- **Demo Builder → Purge every cache** does the same on demand and tells you what it purged.
- **The probe now names the verdict.** It looks for *our* script path (not any `assets/demo.js`), lists scripts from Suite/Studio/audit engine if an old page still carries them, shows the `age` header, and prints one line: `STALE PAGE CACHE`, `re-upload the folder`, or `the page carries the current build`.

## What is new in 2.0.1 — the health check reads the real page

The 2.0.0 report showed `script registered: no` and nothing else, which is exactly the ambiguity that wastes a day. Both are now answered with evidence:

- **Front page probe.** The health check fetches `home_url( '/' )` the way an anonymous visitor does and reports what came back: HTTP code, size, the cache header, whether `assets/demo.js` and `assets/demo.css` are in that HTML, whether the demo shell (`data-b4udb-boot`) and the floating button are there, and whether our `data-no-optimize` attributes survived the cache plugin.
- **Server-side breadcrumb.** `demo.js` now reports its own progress to `admin-ajax.php?action=b4u_db_ping` — `boot`, `submit`, `rendered`, `request-failed`, `form-error`, `fatal` — and wp-admin prints the last event with a timestamp, the page URL and the build. A visitor who "sees nothing" now leaves a row that says exactly how far the script got.
- **The two misleading rows are gone.** `wp-admin` never fires `wp_enqueue_scripts`, so the handles can never be "registered" there; the line now says so instead of failing.

If the button still does nothing: open the site once in a normal tab, then run the health check again. `last event` is the answer — `boot` means the script runs and the request or the form is the problem, `NEVER` means the file is not reaching the browser at all.

## What is new in 1.0.1 — a demo that cannot fail silently

The report was "after the form, nothing opens; only the home page is there". That is what a demo looks like when **`demo.js` never runs**: the markup is static, so the button exists, the dialog is hidden, and every click is ignored.

- **A boot marker.** The shell prints a small red line that only `demo.js` removes. It stays invisible for three seconds and then reveals itself if the script never started, naming the exact URL to open (`…/assets/demo.js`).
- **Missing assets are caught before they are enqueued**, with a red strip on the page and a notice in wp-admin.
- **Six seconds without the demo shell** prints *Demo markup missing · cached HTML is older than the plugin*.
- **Errors inside `demo.js`** become a card (`Demo stopped · message · build · file:line`).
- **Demo → health check**: plain-text report of asset files, REST routes, AJAX action, tables and row counts, cron, and every page-cache plugin detected.

## What is new in 1.0.0 — first release

- **The preview lives in the browser's top layer** (`popover="manual"` + `showPopover()`), so no theme wrapper, stacking context or header z-index can hide it. Inline geometry is the fallback, and a failed open reports on the form instead of leaving a blank page.
- **Cache plugins are told to keep their hands off** `demo.js` / `demo.css` (`data-no-optimize`, `data-no-defer`, `data-no-delay`), and the dialog prints `Build 2.0.0 · top layer` under the submit button so you can see which file the page is really running.
- **A reload can no longer hide**: the submit path leaves a breadcrumb trail, and a page load that finds an unfinished trail shows a red *Demo request interrupted* card with the last step.
- **Native submit cannot take over**: the form's submit listener cancels the event at document level, so a theme that re-renders the form cannot turn the button into a page reload.
- reCAPTCHA v3/v2 on the form, the nine-section demo copy per industry, the lead table with tap-to-call phone numbers, template picking and CSV export.

## The demo itself

Ten industries × eighteen palettes × seven type treatments × three corner shapes × three header arrangements × three navs — every lead gets a combination it has not seen before, with bundled photography, its own colour variables and `all: revert` isolation so the host theme cannot bleed in.

`[build4u_builder]` places an extra trigger; `[build4u_builder label="Try a demo"]` overrides the label.

## Leads and mail

- **Demo Builder → leads table** shows every request with name, email, phone, company, city, industry and time. **Download CSV** exports the same rows.
- **One notification email per lead** goes to the address in the settings, with `From` following the notification mailbox's domain and a `Reply-To` pointing at the visitor. **Send a test email** proves the path; the last eight attempts, including failures, are listed on the panel.
- **A mail failure never blocks the demo**: the row is already saved, and the log says what the mail server answered.

## When something looks wrong

1. **The page itself tells you.** A red strip means the script or the stylesheet did not load (or the upload is incomplete). A *Demo stopped* card means the script threw. A *Demo request interrupted* card means a reload cut the submission off — with the last step reached.
2. **Demo Builder → Run the health check** prints one page of plain text: asset files with sizes and dates, image count, REST routes, AJAX action, both tables with row counts, cron, detected cache plugins, object cache, last mail error and the active plugin list. Copy that text instead of guessing.
3. **After every update**: purge the page cache (LiteSpeed → Toolbox → Purge All) and reload with Ctrl+Shift+R. The dialog's `Build …` line tells you which file the browser is actually running.
