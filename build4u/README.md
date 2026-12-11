# Build4U WordPress theme

Build4U pages are WordPress pages. Each page uses its own page template from `page-templates/`, which holds that page's HTML. The shared header and footer are the same on every page. The full markup is in `header.php` (top bar, navigation, mobile menu) and `footer.php` (footer, mobile bar, contact popup). Their links come from the menus (see below).

## Install

1. **Appearance → Themes → Add New → Upload Theme**, upload `build4u-theme.zip`, then activate **Build4U**.
2. WordPress must be installed at the domain root, because the Build4U page links are root paths (for example `/services/`, `/contact/`).
3. Remove the static site files from the WordPress root (`index.html`, `about/`, `services/`, `assets/`, etc.). The web server serves those files before WordPress.
4. **Settings → Permalinks** → select **Post name** → **Save Changes**.

## Create the pages

For each page: **Pages → Add New**, set the title and slug, then choose the template in **Page Attributes → Template** and publish.

| Page title | Slug | Parent | Template |
|---|---|---|---|
| Home | (any, e.g. home) | - | Build4U: Home |
| Services | services | - | Build4U: Services |
| CRM4U | crm4u | Services | Build4U: Service: CRM4U |
| Website4U | website4u | Services | Build4U: Service: Website4U |
| WhatsApp4U | whatsapp4u | Services | Build4U: Service: WhatsApp4U |
| SEO4U | seo4u | Services | Build4U: Service: SEO4U |
| SMO4U | smo4u | Services | Build4U: Service: SMO4U |
| Marketing4U | marketing4u | Services | Build4U: Service: Marketing4U |
| Solutions | solutions | - | Build4U: Solutions |
| Case Studies | case-studies | - | Build4U: Case Studies |
| Pricing | pricing | - | Build4U: Pricing |
| Resources | resources | - | Build4U: Resources |
| About | about | - | Build4U: About |
| Contact | contact | - | Build4U: Contact |
| Privacy Policy | privacy-policy | - | Build4U: Privacy Policy |
| Terms | terms | - | Build4U: Terms |

- **Home page:** go to **Settings → Reading → A static page**, and set **Homepage** to the Home page.
- **404 page:** no setup needed. The theme shows the Build4U 404 page automatically.
- **Other pages and posts:** use the simple fallback layout.

## Menus (managed in WordPress)

Links in the header and footer are managed in **Appearance → Menus**. Assign a menu to each location in the **Manage Locations** tab:

| Location | Where it shows |
|---|---|
| Header menu (Build4U) | Desktop navigation and the mobile menu. A top-level item with children becomes the **Services** dropdown. |
| Footer: Services column (Build4U) | Footer column "Services" |
| Footer: Company column (Build4U) | Footer column "Company" |
| Footer: Resources column (Build4U) | Footer column "Resources" |
| Footer: bottom links (Build4U) | Privacy Policy, Terms and WhatsApp links at the bottom of the footer |

- **Services mega menu:** a top-level item with children is rendered as the premium services mega menu (two-column service grid plus a consultation column). Add or reorder the child items to change it. The icon of each entry is picked from its URL (`/services/crm4u/`, `/services/website4u/`, `/services/seo4u/`, `/services/whatsapp4u/`, `/services/smo4u/`, `/services/marketing4u/`), so a new service needs one line in `build4u_service_icon()` in `inc/menus.php`.
- **Services sub-links:** add them as child items under the Services item in the Header menu. The **Description** field of a child item (turn it on under **Screen Options**) is the short line under the service name in the dropdown and in the mobile menu.
- **Mobile menu:** uses the Header menu. The top-level items without children are listed under "Explore". The "Live demo" link is part of the mobile menu.
- **No menu assigned:** the built-in links are shown, so the site looks the same until the menus are set up.
- The Live demo button, the Free consultation button, the WhatsApp and Call buttons and the contact details in the footer are not menus. They are edited in `header.php` and `footer.php`.

## SEO fields (per page)

Every page has a **Build4U SEO** box in the editor:

- **SEO title:** the `<title>` and og/twitter title. Empty means the default title.
- **Meta description:** the description, og and twitter description. Empty means the default.
- **Schema (JSON-LD):** paste one JSON object. It is checked on save, and invalid JSON is not saved. Empty means the default schema of that page.

## CSS and JavaScript per page

Each page loads its own files, named after the page key:

- `css/common.css`: shared styles and components (loaded on every Build4U page).
- `css/header.css`: header styles (top bar, navigation, dropdown, mobile menu). Loaded on every Build4U page.
- `css/footer.css`: footer styles (footer columns, newsletter, bottom bar, mobile bar). Loaded on every Build4U page.
- `css/pages/<key>.css`: styles for one page, for example `css/pages/pricing.css`. Shared rules that the page needs after its own rules are repeated here, so the cascade stays the same as the design.
- `js/<key>.js`: the script entry for one page, for example `js/pricing.js`.
- `js/chunks/`: code shared by several pages (the site runtime and the components they use). Each page loads only the chunks it needs.

To change one page's styles, edit its `css/pages/<key>.css` and its markup in `page-templates/<key>.php`. Chunks are generated, so changes to them need a new build.

## Editing page content

The page HTML lives in `page-templates/<key>.php` (the `<main>` of the page). Text is not edited in the WordPress admin.

The pages hydrate React (`js/<key>.js`), so the `<main>` markup in the template must match what the page script renders. Change the content in the page script (or in the shared data in `js/chunks/client.js`) and regenerate the markup:

```bash
cd tools && npm install     # once: jsdom
node render_page_html.mjs              # regenerate every page template
node render_page_html.mjs home         # regenerate one page
node render_page_html.mjs --check      # report templates that are out of date
node render_page_html.mjs --preview    # + write a static preview to .preview/
python3 tools/preview_server.py          # view the preview on :8000 (caching disabled)
```

### Where the content lives

- `js/chunks/client.js`: the shared data used across pages — services (`CRM4U`, `Website4U`, `SEO4U`, `WhatsApp4U`, `SMO4U`, `Marketing4U`), the home FAQs and USPs, the solutions, the plans, page titles and descriptions (`Xp`, which must stay in sync with `data/pages.json`), the footer, the contact popup options and the desktop navigation with the services mega menu.
- `js/chunks/Reach.js`: the problem statements, the website-to-CRM flow, the "no plugin bloat" comparison, the SEO research timeline and the automation blocks. `ServiceProblems`, `ServiceUsps` and `ServiceDetails` render the per-service `problems`, `usps` and `details` arrays from `client.js`.
- `js/home.js` and `js/services.js`: the order of the sections on the home page and the services index.
- `data/pages.json`: the `<title>`, meta description, schema (JSON-LD) and the stylesheet/script list of each page.
- `css/common.css`: the shared blocks for the CRM-first sections (problem cards, flow, comparison table, timeline, automation, USP and detail lists). The mega menu styles are in `css/header.css` and repeated at the end of every `css/pages/<key>.css`, because those files repeat the header rules.

### Interactive blocks on the home page

The home and services pages load one extra pair of files, listed in `data/pages.json` (`home.head_assets` and `services.head_assets`):

- `js/eco-blocks.js` inserts the blocks into `<main>` after the page has loaded. The `LAYOUTS` map in the file decides what goes where: the home page gets all four (builder after `#services`, lead demo after `#crm-connection`, comparison after `#solutions`, estimator before `#faq`), the services index gets the builder (before `#problems`) and the comparison (after `#automation`), and each single service page gets the comparison (before `#faq`) and the builder (before the closing `.section.tight` CTA). Blocks: a **stack builder** (switch services on, see the hand-offs between them), a **lead-flow demo** (six steps, step by step), an **old way vs Build4U** comparison and a small **revenue estimator**. To add another block to another page, add the pair to that page's `head_assets` in `data/pages.json` and a matching entry to `LAYOUTS`. It is plain DOM code, not React, so it never touches the hydrated markup; everything is built from the theme's existing classes and tokens.
- `css/eco-blocks.css` styles those blocks with the current tokens only (`--surface`, `--line`, `--accent`, `--radius-lg`, `--shadow-card`). Rings on buttons use `outline` because `.rd button` flattens `box-shadow` and borders are made transparent outside `.hero`.

Copy, numbers and step text live at the top of `js/eco-blocks.js` in the `SERVICES`, `HANDOFFS`, `STEPS`, `OLD_WAY` and `NEW_WAY` arrays. Edit them there; the markup is generated from those arrays. Bump nothing else - the file is versioned by `build4u_head_assets()`.

### Theme

Light is the default theme. It is set in `data/pages.json` (`htmlAttrs` carries `data-theme="light"` on `<html>`), and `header.php` restores an explicit visitor choice from `localStorage['build4u-theme']` before the first paint, so the toggle sticks across pages without a flash. The toggle itself writes that key.

## Files

- `style.css`: theme header and fallback layout styles.
- `functions.php`: setup, and loads `inc/pages.php`, `inc/seo.php`, `inc/admin-bar.php` and `inc/menus.php`.
- `inc/pages.php`: page data, content and per-page assets.
- `inc/seo.php`: SEO meta box, saving and output.
- `inc/admin-bar.php`: "Edit This Page Template" in the admin bar on Build4U pages (opens the template file in the Theme File Editor).
- `header.php`: document head, opening body tag and the full site header (top bar, navigation, mobile menu). On Build4U pages.
- `footer.php`: the full site footer, mobile bar and contact popup, then the closing body and html tags. On Build4U pages.
- `inc/menus.php`: menu locations, and the code that prints the header and footer links from the menus (with the built-in fallback links).
- `page-templates/<key>.php`: one template per Build4U page, with that page's HTML.
- `404.php`: Build4U 404 page (its HTML, same structure as the page templates).
- `index.php`, `page.php`, `single.php`, `archive.php`, `search.php`: fallback templates.
- `template-parts/content.php`: post summary used in lists.
- `data/pages.json`: titles, descriptions, schema and the script list for each page.
- `css/common.css` and `css/pages/`: shared and page-only CSS.
- `js/` and `js/chunks/`: page scripts and shared chunks.
- `tools/build_theme.py` and `tools/classify_css.py` (in the source project): generate the templates, CSS and JS from the static build.
- `tools/render_page_html.mjs`: regenerates the `<main>` markup of every page template from the React build (and writes a static preview). Development only; needs `npm install` in `tools/`.
