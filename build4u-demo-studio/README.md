# Build4U Demo Studio

A floating **“Preview a free demo”** button. A visitor gives three details and picks an industry; the plugin saves the lead, mails you, and builds a nine-section demo site in a full-screen preview that uses **your theme's own colours and fonts**.

No React, no Tailwind, no CDN, no external images. One CSS file and one JS file, both scoped under `.b4u-demo`.

```
build4u-demo-studio/
├── build4u-demo-studio.php              bootstrap, options, REST + admin-ajax, footer shell
├── includes/class-b4u-demo-blueprints.php   five industry content sets
├── includes/class-b4u-demo-store.php        leads table + non-repeating layout picker
├── includes/class-b4u-demo-admin.php        settings, lead table, CSV export
├── assets/demo.css                      trigger, dialog, preview, demo site
├── assets/demo.js                       modal, form, request, site renderer
└── README.md
```

## Install

1. Copy `build4u-demo-studio/` into `wp-content/plugins/`.
2. Activate **Build4U Demo Studio**. The leads table is created on activation.
3. Open **Demo Studio** in wp-admin to set the button label, floating toggle, dialog copy and notification email.
4. The floating button appears site-wide; `[build4u_demo]` places an extra inline trigger anywhere.

## What the visitor gets

| Step | What happens |
| --- | --- |
| Click | A dialog opens with three fields and an industry picker. Focus moves into the dialog, Escape and backdrop close it, body scroll is locked. |
| Submit | The lead is stored, you get one email, and the demo payload comes back. |
| Preview | A full-screen overlay renders the demo with a desktop/mobile toggle, layout hash in the dock, and a close button. |

## Layout variety without colour roulette

Three hero treatments × three section orders = **nine layouts**, handed out by `B4U_Demo_Store::next_layout()`: the first combination nobody has received, otherwise the least-used one. Colour never changes — every demo uses the theme accent, because changing brand colour per visitor is the fastest way to look untrustworthy.

| Hero | Treatment |
| --- | --- |
| 1 | Centred copy, dashboard panel below |
| 2 | Split: copy left, panel right |
| 3 | Editorial: large left-aligned headline, panel below |

Section orders rotate bento → features → proof → pricing → FAQ.

## Content

Five industries ship with the plugin: **SaaS/agency, real estate, restaurant, medical, education**. Each has a tagline, headline, subhead, four credibility badges, four bento tiles, three features, a quote, three plans and FAQs.

Two deliberate content rules:

* **No invented numbers.** Badges read “Same day”, “Fixed scope”, “Title first” — commitments you can keep — instead of fake “₹4.8M pipeline” and “1,200+ workspaces” claims.
* **Pricing is labelled sample.** The preview says so in the section head, so a prospect never mistakes placeholder amounts for a quote.

Add your own industry:

```php
add_filter( 'build4u_demo_blueprints', function ( $all ) {
	$all['logistics'] = array(
		'label'    => 'Logistics & transport',
		'tagline'  => 'Dispatch, tracking and proof of delivery',
		'headline' => 'Every truck accounted for',
		'subhead'  => '{company} runs dispatch and delivery proof in one board.',
		'cta'      => 'Book a dispatch walkthrough',
		'badges'   => array( /* four */ ),
		'bento'    => array( /* four */ ),
		'features' => array( /* three */ ),
		'proof'    => array( 'quote' => '…', 'author' => '…', 'role' => '…' ),
		'pricing'  => array( /* three */ ),
		'faqs'     => array( /* two or more */ ),
	);
	return $all;
} );
```

`{company}` in any string is replaced with the visitor's company name.

## Lead storage

* Table `{prefix}b4u_demo_leads`: name, email, company, industry, layout hash, created at.
* Admin screen shows the latest 200 with a total count; **Export CSV** pulls up to 5,000 rows.
* One notification email per request, sent to the address on the settings screen.

## Requests and safety

* REST route `POST /wp-json/build4u-demo/v1/generate`, with an `admin-ajax.php` fallback for sites where `wp-json` is blocked. Same server handler either way.
* Name, email and company are validated on both sides; industry is whitelisted against the blueprint keys.
* Hidden honeypot field — bots that fill it get a 400.
* Rate limit: 8 requests per IP per 15 minutes.
* The blueprints are rendered with `textContent` only; a company name containing `<img onerror=…>` or `<script>` shows up as text, never as markup (covered by a test).

## Design notes

* Every colour, radius, font and shadow reads a theme token (`--accent`, `--on-accent`, `--text`, `--muted`, `--line`, `--surface`, `--surface-2`, `--card-bg`, `--radius-lg`, `--shadow-card`, `--glow`, `--font-body`, `--font-mono`), with fallbacks.
* Accent tints use `color-mix()` where supported.
* Dialog inputs are scoped with `#b4u-demo-dialog` so the theme's global field styling does not fight the local one.
* The theme flattens `<button>` shadows with `!important`, so states rely on borders, background and `outline`.
* Single-file CSS/JS: no build step, no dependencies, nothing requests a third-party host.
* Reduced-motion preference disables the pulse and spinner animations.
