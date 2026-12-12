# Build4U Digital Audit & Lead Engine

A self-contained WordPress plugin: a six-service diagnostic wizard that scores a visitor's setup and pushes the lead into Zoho CRM — First Name, Last Name, Company, Phone, Email, Lead Source, plus every question and answer as JSON in the `Description` field.

The form carries **no colours of its own**. Every surface, border, text tone, radius and font comes from the active Build4U theme tokens, so it looks native in both the light and the dark theme.

## Install

1. Copy the `build4u-audit-engine` folder into `wp-content/plugins/`.
2. Activate **Build4U Digital Audit & Lead Engine** under Plugins.
3. Open **Build4U Audit** in the admin menu and fill in the Zoho details.
4. Put `[build4u_audit]` on any page.

## Settings

| Field | Where to find it | Notes |
| --- | --- | --- |
| Data centre | Your Zoho account region | `.in`, `.com`, `.eu`, `.com.au`, `.jp` |
| Org ID (`xnQsjsdp`) | Zoho CRM → Setup → Developer Space → Webforms → form HTML | Hidden input in the embed code |
| Form ID (`xmIwtLD`) | Same embed code | Leave empty when using a webhook |
| Webhook URL | Zoho Flow / Zapier incoming webhook | Takes priority over the form IDs |
| WhatsApp number | Your business number | Digits with country code, no `+` |

The settings screen always states which delivery path is live, so there is no guessing whether a lead will reach the CRM.

## How a lead travels

```
browser wizard ──POST JSON──► /wp-json/build4u/v1/lead  (this plugin, server side)
                                    │
                                    ├── webhook set  → wp_remote_post JSON   → Zoho Flow
                                    └── form IDs set → wp_remote_post fields → crm.zoho.X/crm/WebToLeadForm
```

The REST bridge exists because browser-to-Zoho posts are cross-origin and unreliable: the response cannot be read, credentials sit in the page source, and ad blockers strip the request. Going through WordPress means the lead is posted server-side, the plugin knows whether Zoho accepted it, and the browser never sees the credentials.

If the REST route is unavailable (for example the site blocks `wp-json`), the wizard falls back to the original direct webform or webhook post, so nothing breaks.

## Zoho field mapping

**Module: `Leads`.** No custom module, no custom fields. Each submission creates one Lead (`actionType=Lead` on the webform path).

| Zoho label | API name | Webform input name | Value |
| --- | --- | --- | --- |
| First Name | `First_Name` | `First Name` | lead first name |
| Last Name | `Last_Name` | `Last Name` | lead last name (Zoho requires it) |
| Company | `Company` | `Company` | company |
| Phone | `Phone` | `Phone` | phone / WhatsApp number |
| Email | `Email` | `Email` | work email |
| Lead Source | `Lead_Source` | `Lead Source` | `Build4U Audit - <service>` |
| Description | `Description` | `Description` | JSON below |

`Description` carries the full audit:

```json
{
  "audit_score": "9 of 16",
  "readiness": "56% ready",
  "selected_service": "Website4U",
  "submitted_at": "2026-01-14T09:12:44+00:00",
  "client_notes": "Need a revamp within 3 weeks",
  "assessment_answers": [
    { "step": 1, "category": "Digital footprint", "question": "…", "answer": "…", "points": 2 }
  ]
}
```

**Web-to-Lead only writes fields that exist on the saved Zoho form.** If `Description` or `Lead Source` is not in the form layout, Zoho silently drops it. Add both fields to the form in Setup → Developer Space → Webforms, save, then copy the new `xnQsjsdp` / `xmIwtLD` back into the settings.

Field names can be remapped without touching the plugin:

```php
add_filter( 'build4u_audit_webform_fields', function ( $f ) {
	$f['phone'] = 'Mobile';       // use the Mobile field instead of Phone
	return $f;
} );

add_filter( 'build4u_audit_webhook_fields', function ( $f ) {
	$f['description'] = 'Audit_JSON';   // your own API field name
	return $f;
} );
```

On the webhook path the same values travel as JSON keys `First_Name`, `Last_Name`, `Company`, `Phone`, `Email`, `Lead_Source`, `Description`; map them once inside the Zoho Flow "Create Lead" action.

## Design notes

- `assets/audit.css` reads `--bg`, `--surface`, `--surface-2`, `--card-bg`, `--line`, `--text`, `--text-soft`, `--muted`, `--accent`, `--accent-text`, `--on-accent`, `--track`, `--radius-lg`, `--shadow-card`, `--glow`, `--font-body`, `--font-mono` — every one with a fallback for non-Build4U themes.
- Accent tints use `color-mix()` where supported so they follow the accent token instead of a hard-coded cyan.
- The theme ships `.rd button { box-shadow: none !important }`, so button rings are drawn with borders and `outline`, never `box-shadow`.
- SVG strokes and gradient stops are painted from CSS (presentation attributes cannot read `var()`).
- No emoji, no icon font, no external request — icons are inline Lucide-style strokes.

## Behaviour

- Six trees — Website4U, CRM4U, SEO4U, WhatsApp4U, SMO4U, Marketing4U — each three questions deep, with branching (for example "no website yet" leads to a different roadblock question).
- A free-text escape hatch on every question ("or describe your own situation"), worth 2 points.
- 16-point score, live readiness percentage, curve and checklist in the side panel.
- Back, skip, and service switching all reset the score honestly.
- Lead form validates name, phone and email; every field is escaped on output and sanitised again server-side.

## Files

```
build4u-audit-engine/
├── build4u-audit-engine.php   settings, shortcode, asset loading, REST bridge
├── assets/audit.css           theme-token styling, light and dark
├── assets/audit.js            wizard, six trees, scoring, submission
└── README.md
```
