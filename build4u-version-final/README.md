# Build4U Final Version Two

A standalone WordPress theme build for the two requested page templates only:

- **Home** — `page-templates/home.php`
- **Website4U** — `page-templates/services-website4u.php`

This version keeps the agreed brand palette and IBM Plex Sans/Inter pairing while adding an independently loaded `css/version-two.css` layer after the page and shared premium styles.

## Responsive behavior

- **Wide desktop (above 1100px):** retain the sequential sticky/overlapping service-card stack on Home.
- **Tablet and mobile (1100px and below):** service cards return to normal document flow; no sticky overlap is applied.
- **Mobile (760px and below):** content gutters are 20px per side.
- **Wide monitors:** page content uses a fluid gutter with a 1560px maximum, reducing excessive empty side margins.
- **Header:** the top notice bar is removed on these two page templates. Desktop keeps a light pill navigation over the hero; mobile uses a full-width light sticky bar (not a floating pill).
- **Section alignment:** mobile content keeps 20px side gutters, while headings and body copy use the full inner section width instead of additional character-width caps.

## Install / preview

Install this directory as a separate WordPress theme. Assign the Home and Website4U templates from the page editor. Do not rename or replace the existing `build4u-version-final` theme while comparing this build.

The repository environment does not include PHP or a running WordPress instance, so PHP execution and actual browser rendering still need verification in WordPress at desktop, tablet, and mobile sizes.
