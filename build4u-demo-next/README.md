# Build4U Demo Next

A standalone **“Preview a free demo”** plugin for WordPress. A visitor enters a
first and last name, email, phone number, company and industry; the plugin
stores the lead in its own tables, builds a nine-section demo site in a
full-screen preview, and pushes the lead into Zoho CRM. Optionally, Google
reCAPTCHA v3 or v2 can sit in front of the submit button.

This is a clean build, not a rename of Demo Studio or Demo Suite. It has its own
class names, option keys and database tables (`b4u_demo_next_leads` and
`b4u_demo_next_picks`). It does not import, read or migrate leads from the older
plugins. Both older plugins can remain installed; deactivate them if you do not
want two floating buttons on the same page.

No React, no Tailwind, no CDN, no external requests unless you switch
reCAPTCHA on. One CSS file, one JS file and a small set of bundled photos.

```
build4u-demo-next/
├── build4u-demo-next.php                  bootstrap, options, REST + admin-ajax, footer shell
├── includes/class-b4u-demo-next-blueprints.php   fourteen industry content sets
├── includes/class-b4u-demo-next-store.php        leads + picks tables, layout picker
├── includes/class-b4u-demo-next-zoho.php         Zoho CRM: OAuth, webhook, Web-to-Lead
├── includes/class-b4u-demo-next-recaptcha.php    reCAPTCHA v3 / v2 + siteverify
├── includes/class-b4u-demo-next-admin.php        settings, lead table, CSV export
├── includes/class-b4u-demo-next-styles.php       design presets and layout axes
├── assets/demo-next.css                  trigger, dialog, preview, demo site
├── assets/demo-next.js                   modal, form, request, site renderer
├── assets/img/                           bundled industry photography
└── tools/check-design.py                contrast + theme-isolation audit
```

## Install

1. Upload the **whole** `build4u-demo-next` folder — every PHP file, both
   assets files and `assets/img/` — into `wp-content/plugins/`. A partial upload
   is the one way to see a WordPress “critical error”; the plugin detects it,
   keeps the demo button off and lists the missing files in wp-admin.
2. Activate **Build4U Demo Next**. Activation creates
   `{prefix}b4u_demo_next_leads` and `{prefix}b4u_demo_next_picks`
   (`DB_VERSION` 1.0.0). Nothing from the older plugins is touched.
3. Open **Demo Next** in wp-admin to set the button label, floating toggle,
   dialog copy, notification email, phone rule, Zoho connection and
   reCAPTCHA.
4. The floating button appears site-wide. `[build4u_demo_next]` places an extra
   inline trigger anywhere; `[build4u_demo_next label="Try a demo"]` overrides
   the label.

## The form

The dialog asks for:

| Field | Behaviour |
| --- | --- |
| First name | Required. Stored separately in the lead row. |
| Last name | Optional. Stored separately; a one-word name is kept in `last_name` because Zoho requires `Last_Name`. |
| Work email | Required, validated in the browser and on the server. |
| Phone | `type="tel"`, normalised to `+` and digits. Required by default; **Demo Next → Phone number** turns the rule off. |
| Company or brand | Required. Used in the demo logo, footer and `{company}` placeholders. |
| City | Optional; adds a location row to the generated footer. |
| What do you sell? | Optional; appears as a focus line under the hero subhead. |
| Industry | One of fourteen chips; the selection chooses the demo blueprint. |

A hidden honeypot field rejects obvious bots. The endpoint is rate-limited to
8 requests per IP per 15 minutes.

## The generated demo

The preview is a stranger’s website, not the host theme: it carries its own
palette, type treatment, headline treatment, corner system and bundled
photography. The preview chrome (button, dialog, dock) follows the host theme’s
tokens so it belongs on the site; the generated page does not.

Fourteen industries ship with the plugin:

`SaaS / software / agency`, `fintech / payments / lending`,
`real estate / property`, `restaurant`, `medical`, `wellness / fitness / spa`,
`education`, `retail / D2C`, `logistics / transport`, `automotive / service`,
`construction / interiors`, `hospitality`, `CA / legal / consulting` and
`manufacturing / industrial supply`.

Each blueprint carries a tagline, headline, subhead, four credibility badges,
four commitment tiles, a four-step process, an about section, three industry
cards, three features, a quote, three sample plans and FAQs. Pricing is always
labelled *sample*; the copy avoids invented numbers.

The demo's own nav (Home, About, Solutions, Pricing, Contact) jumps between
those sections inside the preview; it does not leave the overlay or touch the
host page's URL.

The layout picker walks a large style × structure grid so consecutive leads get
different pages. `B4U_Demo_Next_Styles` exposes the palette, type, heading,
corner and navigation presets; `B4U_Demo_Next_Store::next_layout()` hands out
combinations in lead order and wraps once the grid is exhausted.

## Selecting a template

**Select this template** stores the full `.b4u-site` markup the visitor was
looking at, keyed to their lead, in `b4u_demo_next_picks`. Scripts, embedded
frames, `<style>`/`<link>` tags and `on*` event handlers are stripped before
storage; the admin screen lists every pick with a **View page** button that
renders that exact snapshot with the plugin's own stylesheet and sandboxing
headers, without the host theme around it.

## Zoho CRM

The Zoho class follows the same three-transport model as
`build4u-audit-engine`:

1. **Zoho CRM API (OAuth)** — create a *Server-based Application* in the Zoho
   API console for your data centre, copy the Client ID and Client Secret into
   **Demo Next → Zoho CRM**, and paste the redirect URI the panel prints. Press
   **Connect to Zoho**, approve lead creation, and the refresh token is stored
   server-side. Access tokens are cached for their lifetime minus a minute; a
   401 clears the cache and retries once.
2. **Webhook** — paste a Zoho Flow / Zapier / Make catch-hook URL. The same
   JSON record is posted, using the API field names from the mapping table.
3. **Web-to-Lead** — paste the `xnQsjsdp` (org) and `xmIwtLD` (form) values from
   a Zoho Web-to-Lead embed code.

**Automatic** picks the first configured transport in that order. The field
mapping table maps each logical value (first name, last name, email, phone,
company, city, lead source, description, layout code) to both the Zoho API field
name and the Web-to-Lead input name, so a renamed or Hindi-language field works
without editing PHP. Empty rows stop that value from being sent.

The lead row is written **before** the CRM call. A failed push never blocks the
demo or the visitor: the row records `zoho_status`, `zoho_ref` and
`zoho_error`, the table shows **sent + record id** or **failed + reason + Push
again**, and **Send a test lead** proves the connection without a real visitor.
The notification email reports the Zoho result.

## reCAPTCHA

**Demo Next → reCAPTCHA** offers:

- **Enable** — off by default.
- **Version** — v3 (invisible, score-based) or v2 (checkbox).
- **Site key** — public; the only key sent to the browser.
- **Secret key** — server-side only; used for one `siteverify` call.
- **v3 minimum score** — default 0.5, clamped to 0.1–0.9.

v3 fetches a fresh token at submit time (they expire after two minutes) and
sends it in the same REST or `admin-ajax` payload as the lead. v2 renders the
checkbox above the submit button and resets it after a failed submission. If
Google is unreachable, the submission is allowed through and the admin panel
records the reason, so an outage never costs a lead. With the toggle on but no
secret, verification is skipped and the panel says so.

## Lead storage

`{prefix}b4u_demo_next_leads`:

`id`, `first_name`, `last_name`, `name`, `email`, `phone`, `company`, `city`,
`focus`, `industry`, `layout_hash`, `zoho_status`, `zoho_ref`, `zoho_error`,
`created_at`.

The first and last names are stored as their own columns, not only folded into
one display string. `name` remains the full name used by the generated page,
the notification email and the CSV. The admin table shows the first and last
name separately (the latest 200 leads); the CSV export includes both plus the
full name and covers up to 5,000 rows. The schema is created on activation and
upgraded in place only when the stored `b4u_demo_next_db_version` is behind.

`{prefix}b4u_demo_next_picks` stores the selected template snapshot with the
same name fields, lead id, company, city, industry, layout hash and template id.

## Requests and safety

- REST route `POST /wp-json/build4u-demo-next/v1/generate`, with an
  `admin-ajax.php` fallback for sites where `wp-json` is blocked. The same
  server handler serves both.
- `POST /wp-json/build4u-demo-next/v1/select` (and the `b4u_demo_next_select`
  admin-ajax fallback) stores a selected template.
- Input is sanitised twice: client-side for immediate feedback, server-side as
  the source of truth. First name, email and company are validated; industry is
  whitelisted against the blueprint keys.
- The honeypot is checked before any validation or storage.
- reCAPTCHA is verified server-side; the secret never reaches the browser.
- Client Secret, refresh token, access token and reCAPTCHA secret never enter
  `wp_localize_script` or any REST response.
- The OAuth `state` token is single-use, tied to the logged-in admin and expires
  after ten minutes. Connect and disconnect links are nonce-protected and
  require `manage_options`.
- The admin-ajax fallback has no nonce by design (page caching would invalidate
  it); it relies on validation, the honeypot, the rate limit and CAPTCHA.
- The demo payload is rendered with `textContent` only, so a company name
  containing markup is displayed as text, never as HTML.

## Customising

Add an industry with the `b4u_demo_next_blueprints` filter:

```php
add_filter( 'b4u_demo_next_blueprints', function ( $all ) {
	$all['agritech'] = array(
		'label'    => 'Agri-business and farm supply',
		'tagline'  => '...',
		'headline' => '...',
		'subhead'  => '{company} ...',
		'cta'      => 'Request a farm walkthrough',
		'badges'   => array( /* four: value + label */ ),
		'bento'    => array( /* four: badge, title, desc */ ),
		'process'  => array( /* four: title, desc */ ),
		'about'    => array( 'title' => '...', 'body' => '{company} ...', 'tag' => 'Who we are', 'points' => array( /* three */ ) ),
		'industries' => array( /* three: tag, title, desc */ ),
		'features' => array( /* three: title, desc */ ),
		'proof'    => array( 'quote' => '...', 'author' => '...', 'role' => '...' ),
		'pricing'  => array( /* three: name, price, period, popular, features[] */ ),
		'faqs'     => array( /* two or more: q, a */ ),
	);
	return $all;
} );
```

`{company}` is replaced in every string, including nested arrays. Add a matching
glyph/photo pool in `assets/demo-next.js` if you want the generated page to use
a specific icon or photo set; otherwise it falls back to the SaaS pool and the
gradient artwork.

Design presets can be extended with `b4u_demo_next_style_presets` (and the
matching `[data-palette]`, `[data-type]`, `[data-heading]`, `[data-shape]` or
`[data-nav]` blocks in `assets/demo-next.css`); layout axes can be extended with
`b4u_demo_next_layout_axes`.

Run the design audit without WordPress:

```sh
python3 tools/check-design.py
```

It checks contrast across all palettes, confirms that `.b4u-site` rules never
read host theme tokens, and verifies that every shell element shipped hidden
has a `[hidden]` guard.

## Privacy

Leads are stored in the site’s database and, when configured, sent to Zoho CRM.
Every message — lead notifications, template-selection notices and the admin test
— goes out through `wp_mail()` with a `From` address on the notification
mailbox’s domain (falling back to the site’s own domain, never `wordpress@`) and
a `Reply-To` set to the notification address. A mail failure never blocks the
demo or the CRM push; the lead is already saved and the admin panel shows why
the last attempt failed.
