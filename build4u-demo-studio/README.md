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
| Preview | A full-screen overlay renders the demo with a desktop/mobile toggle, layout hash in the dock, and a close button. The demo scrolls inside its own container — the page behind it is locked. |

## The generated site

Nine sections plus a footer, in the order a buyer actually reads them:

| # | Section | Content |
| --- | --- | --- |
| 01 | Nav | Company name, five links, the industry CTA |
| 02 | Hero | Headline, subhead, two buttons, live-workspace panel with four commitments |
| 03 | Process | Four numbered steps (`01`–`04`) from enquiry to handover |
| 04 | Who we are | Media panel with tag and a small card, heading, paragraph, five checklist points |
| 05 | Commitments | Four icon cards — the promises a buyer checks first |
| 06 | Industries | Three cards with a glyph, a tag chip and a one-line description |
| 07 | Quote | One customer line with author and role |
| 08 | Pricing | Three plans, clearly labelled *sample* |
| 09 | FAQ | Accordion, one open by default |
| 10 | Closing | Call to action with the honest "this is a sample" line |
| 11 | Footer | Brand and blurb, three contact rows, two link columns, a quote card, and a legal bar |

Sections 03 and 04 are fixed (they explain the business). Sections 05–09 are the part that rotates with the layout: three orders, so the same content reads differently for each lead.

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
* Section visuals are gradient and grid compositions with inline SVG glyphs — no stock photos, no external images, nothing to license. Swap `.b4u-site-media` for a real photo when the site goes live.
* No emoji anywhere: icons are inline SVG using `currentColor`.

## Scrolling (important)

The Build4U theme runs Lenis for smooth page scroll, and Lenis cancels native wheel events at the window. A fixed overlay with its own scroll container therefore appears frozen — the demo looked correct and refused to scroll.

Three defences, all in place:

1. `data-lenis-prevent="true"` on the scroll container, the dialog and the preview shell, which is Lenis's own documented opt-out (the theme already uses it on the mobile drawer).
2. A capture-phase `wheel` / `touchstart` / `touchmove` listener on the container that stops propagation, so a page-level scroll handler never sees the event.
3. `min-height: 0` on the flex child, so the container can actually shrink below its content height and produce an overflow.

`touch-action: pan-y` and `overscroll-behavior: contain` finish the job on mobile.
