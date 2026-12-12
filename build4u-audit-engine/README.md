# Build4U Digital Audit & Lead Engine

A self-contained WordPress plugin: a six-service diagnostic wizard that scores a visitor's setup and pushes the lead into Zoho CRM.

The form carries **no colours of its own**. Every surface, border, text tone, radius and font reads the active Build4U theme tokens, so it looks native in both the light and the dark theme.

```
build4u-audit-engine/
├── build4u-audit-engine.php        bootstrap, options, shortcode, REST + admin-ajax bridge
├── includes/
│   ├── class-b4u-zoho.php          OAuth, token cache, API / webform / webhook delivery
│   ├── class-b4u-recaptcha.php     v3 and v2 verification
│   └── class-b4u-admin.php         Connection · Field mapping · reCAPTCHA screens
├── assets/audit.css                theme-token styling, light and dark
├── assets/audit.js                 wizard, six trees, scoring, submission, CAPTCHA
└── README.md
```

## Install

1. Copy the `build4u-audit-engine` folder into `wp-content/plugins/`.
2. Activate **Build4U Digital Audit & Lead Engine**.
3. Open **Build4U Audit** and work through the three tabs.
4. Put `[build4u_audit]` on any page.

---

## 1. Connect Zoho through the API (recommended)

This is the path where **no credential ever reaches the browser**.

### In Zoho

1. Go to `api-console.zoho.in` (or `.com`, `.eu`, `.com.au`, `.jp` — same region as the CRM).
2. **Add Client → Server-based Applications**.
3. Client name: `Build4U website`. Homepage: your site.
4. **Authorized Redirect URIs** — paste exactly what the plugin shows on the Connection tab:

   ```
   https://your-site.com/wp-admin/admin-post.php?action=b4u_zoho_callback
   ```

5. Copy the **Client ID** and **Client Secret**. Scope needed: `ZohoCRM.modules.leads.CREATE` (the plugin requests it for you).

### In WordPress

1. **Build4U Audit → Connection**: pick the data centre, paste Client ID and Client Secret, Save.
2. Click **Connect to Zoho** → Zoho asks for consent → you land back on the settings screen with *Zoho connected*.
3. The refresh token is stored in `wp_options` with `autoload = false`. The browser receives only the REST URL — never the secret, the refresh token, or an access token.

### How a lead travels

```
browser ──POST JSON──► /wp-json/build4u/v1/lead      (or /wp-admin/admin-ajax.php)
                            │  rate limit → CAPTCHA → validate
                            └─► accounts.zoho.X/oauth/v2/token   (refresh, cached)
                                └─► www.zohoapis.X/crm/v8/Leads  (create)
```

* Access tokens are cached for their lifetime minus 60 seconds, so the refresh call does not run per lead.
* A 401 clears the cache and retries once.
* If `wp-json` is blocked by a security plugin or the host, the wizard falls back to `admin-ajax.php` automatically — the same server-side handler, so nothing is exposed either way.

### Buttons

* **Disconnect** deletes the refresh token and the cached access token.
* Uninstalling the plugin removes every option (`b4u_zoho_*`, `b4u_map_*`, `b4u_captcha_*`).

---

## 2. Field mapping

**Build4U Audit → Field mapping.** One row per value the audit produces, two columns:

| Audit value | API field (Zoho CRM) | Webform input name |
| --- | --- | --- |
| First name | `First_Name` | `First Name` |
| Last name | `Last_Name` | `Last Name` |
| Company | `Company` | `Company` |
| Phone / WhatsApp | `Phone` | `Phone` |
| Email | `Email` | `Email` |
| Lead source | `Lead_Source` | `Lead Source` |
| Audit JSON | `Description` | `Description` |
| Audit score | *(blank = don't send)* | *(blank)* |

* **API field** is the Zoho API name — Setup → Modules and Fields → Leads → hover a field. It is used by the OAuth API and by the webhook.
* **Webform input name** is the `name=""` inside the Web-to-Lead embed code.
* Clearing a cell stops that value from being sent; placeholders show the default.
* The score (0–16) has no home by default. Create a number field in Zoho (for example `Audit_Score`) and type its API name in that row.
* Input is cleaned to `A-Z a-z 0-9 _ - space`; unknown rows are dropped on save.

The `Description` field receives:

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

### Module

`Leads`. No custom module is created. `Last_Name` is required by Zoho; the plugin refuses to send a record that has no last name and maps the failure back to the visitor.

---

## 3. Fallbacks: webhook or Web-to-Lead form

If you prefer not to create an API client:

* **Web-to-Lead form** — Setup → Developer Space → Webforms → module **Leads**. Add Last Name, First Name, Company, Phone, Email, **Lead Source** and **Description** to the form (Zoho silently drops fields that are not in the form layout), turn CAPTCHA **off** (the plugin verifies visitors itself), save, then copy `xnQsjsdp` and `xmIwtLD` into the Connection tab.
* **Webhook** — Zoho Flow or Zapier incoming webhook; the JSON body uses the same API field names, so map them once in the Flow "Create Lead" action.

Delivery order can be pinned on the Connection tab (`Automatic` prefers API → webhook → webform).

---

## 4. reCAPTCHA

**Build4U Audit → reCAPTCHA.**

| Setting | Notes |
| --- | --- |
| Enable | Off by default |
| Version | **v3** (invisible, score based) or **v2** (checkbox) |
| Site key | Public — the only key that reaches the page |
| Secret key | Server-side only; used for one `siteverify` call |
| v3 minimum score | 0.5 default, clamped to 0.1 – 0.9 |

* v3: the token is fetched at submit time (they expire in two minutes), action `b4u_audit`, and the score is checked server-side.
* v2: the widget is rendered into the lead step and reset if the submission fails.
* If Google is unreachable, the lead is allowed through and the note is stored (`b4u_captcha_last_error`), so an outage on Google's side never costs a lead.
* If the secret is missing the widget still loads but verification is skipped, and the status chip says `(no secret)`.

---

## Security notes

* Client Secret, refresh token, access token and the reCAPTCHA secret never enter `wp_localize_script` or any REST response.
* Secrets are stored with `autoload = false`; the client secret and CAPTCHA secret fields are `type="password"`.
* OAuth uses a single-use `state` token tied to the logged-in admin and a 10-minute TTL; both the connect and disconnect links are `wp_nonce_url` + `manage_options`.
* Lead input is sanitised twice (client intent, server truth): `sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`, `absint`, and re-validated before any remote call.
* Rate limit: 12 submissions per IP per 15 minutes.
* The admin-ajax fallback has no nonce by design (page caching would invalidate it); it relies on CAPTCHA, validation and the rate limit.

## Design notes

* Every colour, radius and font in `audit.css` reads a theme token (`--surface`, `--card-bg`, `--line`, `--text`, `--muted`, `--accent`, `--on-accent`, `--radius-lg`, `--shadow-card`, `--glow`, `--font-body`, `--font-mono`) with fallbacks.
* Accent tints use `color-mix()` where supported, so they follow the accent token instead of a hard-coded cyan.
* The theme ships `.rd button { box-shadow: none !important }`, so rings use borders and `outline`.
* SVG strokes and gradient stops are painted from CSS — presentation attributes cannot read `var()`.
* No emoji, no icon font, no third-party CSS.

## Behaviour

* Six trees — Website4U, CRM4U, SEO4U, WhatsApp4U, SMO4U, Marketing4U — three questions deep with branching.
* Free-text escape on every question (worth 2 points).
* 16-point score, live readiness percentage, curve and checklist.
* Back, skip and service switching reset the score honestly.
* Success screen shows the service, company and a WhatsApp hand-off.
