# Implementation Plan — Remaining 4 Build4U Service Pages (`WhatsApp4U`, `SEO4U`, `SMO4U`, `Marketing4U`)

> [!IMPORTANT]
> **Completed Immediately in This Turn Before Planning:**
> 1. Removed `01 · Under the Hood — Three capabilities. Hover next to inspect each build.` (`#architecture-morph`) from `page-templates/services-website4u.php` and renumbered all Website4U eyebrows cleanly (`01` through `08`).
> 2. Added clear section-identification banner comments (`<!-- === SECTION XX: ... === -->` and `/* === SECTION XX: ... === */`) before every section in `page-templates/services-website4u.php`, `page-templates/home.php`, and `css/pages/services-website4u.css`.

---

## 1. Scope — The Remaining 4 Service Pages

Following the completed **Home** (`/`) and **Website4U** (`/services/website4u/`) templates, this plan builds the remaining **4 pages** of the Build4U 5-in-1 ecosystem:

| # | Service Page | URL Route | WordPress Template | Page Stylesheet | Signature Accent Palette |
|---|---|---|---|---|---|
| **1** | **WhatsApp4U** | `/services/whatsapp4u/` | `page-templates/services-whatsapp4u.php` | `css/pages/services-whatsapp4u.css` | Official WhatsApp Emerald (`#25D366` / `#128C7E`) + Deep Navy (`#0B1626`) |
| **2** | **SEO4U** | `/services/seo4u/` | `page-templates/services-seo4u.php` | `css/pages/services-seo4u.css` | Search Sapphire & Cyan (`#155EEA` / `#0096C7` / `#00D2FF`) + Deep Navy |
| **3** | **SMO4U** | `/services/smo4u/` | `page-templates/services-smo4u.php` | `css/pages/services-smo4u.css` | Social Cobalt & Teal (`#2477FF` / `#00B4FF` / `#14B8A6`) + Deep Navy |
| **4** | **Marketing4U** | `/services/marketing4u/` | `page-templates/services-marketing4u.php` | `css/pages/services-marketing4u.css` | Lifecycle Violet & Cyan (`#6D4AFF` / `#8B5CF6` / `#0096C7`) + Deep Navy |

*(Note: If you also want a standalone 6th service page for `/services/crm4u/` from the Mega Menu after these 4 pillar pages, the same modular engine will support adding it seamlessly.)*

---

## 2. Non-Negotiable Visual, Motion & Code Standards (Applied to All 4 Pages)

Every page will strictly follow the finalized Website4U engineering rules:

1. **Clear Section Comments Everywhere:** Every `<section>` in all `.php` templates and every section block in all `.css` files will begin with a prominent `==== SECTION XX: Title (#id) ====` banner comment so any developer can jump straight to a section in seconds.
2. **Borderless Soft-3D Cards (Zero `1px` Card Outlines):** No `border: 1px solid ...` and no `inset 0 0 0 1px` card border rings — depth comes purely from layered soft-3D elevation shadows + subtle `inset 0 1.5px 0 #FFFFFF` top specular highlight + 60fps cursor-following spotlight (`.w4u-spot`).
3. **10 Case Studies per Page in Infinite 3D Cover Flow (`1.5s` Viewport Autoplay):**
   - **Desktop & Tablet (`> 768px`):** `95%` width (`95vw`, with `2.5vw` left and `2.5vw` right), showing **5 cards at once** — **1 center card sharp** + **2 left and 2 right cards softly blurred**, scrolling **infinitely** in both directions.
   - **Mobile (`<= 768px`):** `95%` active card width (`95vw`) + `2.5%` left and `2.5%` right peeking neighbors, **completely shadowless on mobile (`box-shadow: none !important`)**, eager-loaded visuals, and 1:1 zero-lag GPU touch dragging.
   - **Autoplay:** Advances smoothly every **`1.5 seconds` (`1500ms`)** when the user scrolls to `#case-studies`, pausing cleanly during touch drag, mouse hover, or an open `"Architecture breakdown"` drawer.
4. **Always-On Animations (Even in OS Power-Saving Mode):** Zero `@media (prefers-reduced-motion: reduce)` CSS blocks or JS `prefers-reduced-motion` animation killers anywhere.
5. **Aligned SVG Graphics & Horizontal Wires:** Every SVG `<linearGradient>` and `<radialGradient>` on horizontal or curved connector wires will explicitly declare `gradientUnits="userSpaceOnUse"` with symmetrical coordinate math and zero internal card overlap.
6. **Mobile Responsive Precision:** `20px` safe mobile gutters on standard sections, dual-strand animated SVG fork feeding side-by-side (`2-column`) `05A` & `05B` boxes in every mobile workflow section, and zero horizontal overflow (`360px`–`1560px+`).

---

## 3. Unified 9-Block Page Architecture (Customized Uniquely Per Service)

```mermaid
flowchart TD
    H["HERO BANNER (.tech-hero) — Domain Headline + Live Interactive Console"] --> S1["SECTION 01 (#split-craft) — Split Editorial Showcase #1"]
    S1 --> S2["SECTION 02 (#connected) — Interactive 5-Stage End-to-End Flowchart + Mobile Dual-Strand Fork"]
    S2 --> S3["SECTION 03 (#split-scale) — Reverse Split Editorial Showcase #2"]
    S3 --> S4["SECTION 04 (#stack-bento) — 12-Col System Bento Matrix #1 (5 Spotlight Cards)"]
    S4 --> S5["SECTION 05 (#case-studies) — 10 Industry Case Studies (5-Card / 95% Infinite 1.5s Cover Flow)"]
    S5 --> S6["SECTION 06 (#device-lab) — 3 Expandable Craft & Compliance Standard Cards"]
    S6 --> S7["SECTION 07 (#handover-bento) — Bento Grid #2 (Row 1 Info + Bespoke SVG Blueprint, Row 2 Three Cards)"]
    S7 --> S8["SECTION 08 (#faq & #launch-cta) — 5 Executive FAQs + Sticky Concierge + 3D Launchpad CTA"]
```

---

## 4. Page-by-Page Domain Blueprint

### Page 1: `WhatsApp4U` (`page-templates/services-whatsapp4u.php`)
- **Hero & Live Console:** *"Official WhatsApp Business Workflows That Turn Chats Into Tracked Revenue."* Live WhatsApp API Console showing `< 1.8 min` median response, `98.6%` verified delivery, `42` active routed threads, real-time template performance chart, and incoming WhatsApp → CRM4U live signal feed.
- **Section 01 (`01 · Instant Buyer Entry` — `#split-craft`):** Click-to-WhatsApp ads, website chat triggers, and QR entry points that capture buyer context automatically instead of dropping leads into an unmonitored phone.
- **Section 02 (`02 · End-to-End Conversation Flowchart` — `#connected`):**
  `01 Entry Trigger (Website / Ad / QR)` → `02 Official Meta API Greeting & Quick-Replies` → `03 Intent & Opt-In Tagging` → `04 Multi-Agent / City Owner Routing` → Decision Fork to **`05A Instant Buyer Reply / Booking Link`** & **`05B CRM4U Deal + Rep Inbox Alert`** (with dual-strand mobile fork + side-by-side `05A`/`05B`).
- **Section 03 (`03 · Shared Team Inbox & Governance` — `#split-scale`):** Multi-salesperson shared number access, SLA timers, conversation ownership, and full message history attached to the CRM deal.
- **Section 04 (`04 · WhatsApp System Bento Matrix` — `#stack-bento`):**
  1. *`span-7` Hero Card:* Official Meta Cloud API Reliability & Sub-2s Delivery Vitals (`98.6%` Delivered · `1.4s` Webhook · `0` Number-Ban Scrapers).
  2. *`span-5` Card:* Consent & Meta Template Guardrails (Opt-in timestamps, Utility vs Marketing category compliance, 24-hour session window rules).
  3. *`span-4` Card:* Interactive Buttons, List Menus & Media Catalogues.
  4. *`span-4` Card:* Payment Links, Appointment Reminders & Order Updates.
  5. *`span-4` Accent Card:* Full-Context CRM4U / Zoho Deal Sync Payload (`wa_id`, `utm_campaign`, `assigned_owner`).
- **Section 05 (`05 · Case Studies & Deployments` — `#case-studies`):** **10 bespoke WhatsApp4U deployments** (Multi-specialty clinic appointment reminders, real-estate brochure & site-visit pass bot, D2C COD-to-prepaid verification, B2B distributor reorder desk, coaching admissions counsellor routing, automobile service booking desk, diagnostic lab PDF report delivery, CA/advisory document checklist flow, hospitality direct room-reservation concierge, wholesale catalogue quote flow) — each with a bespoke `800×500` SVG visual (`assets/images/whatsapp4u-case-1.svg`..`10.svg`).
- **Section 06 (`06 · Craft & Compliance Standards` — `#device-lab`):** `01 · OFFICIAL META API` (Zero grey-market browser bots), `02 · CONSENT & QUALITY RATING` (High green quality score & opt-out respect), `03 · HUMAN HAND-OFF` (Bot qualifies, real salesperson closes).
- **Section 07 (`07 · Architecture & Ownership Bento` — `#handover-bento`):**
  - *Row 1 Left (`span-5`):* Your Own Verified WABA & Business Phone Number (`100%` Client-owned WABA · `Official` Meta Cloud API · `Zero` Lock-in).
  - *Row 1 Right (`span-7`):* **Bespoke SVG Blueprint** — Mobile WhatsApp Chat UI (`Verified Green Check` + Quick-Reply pills) → Central `WhatsApp4U Routing Core` → `Meta Template Engine`, `Multi-Agent Sales Desk`, and `CRM4U / Zoho Deal Sync`.
  - *Row 2 (`3 × span-4`):* Number Migration & Green-Tick Guidance · Role-Based Team Access · Template Library & Playbook Handover.
- **Section 08 (`08 · Frequently Asked Questions` — `#faq` & `#launch-cta`):** 5 executive FAQs (Official WhatsApp Business API vs normal WhatsApp Business app; keeping your existing phone number; preventing number bans through consent-aware templates; multi-salesperson shared inbox; CRM4U/Zoho integration & transparent Meta conversation billing).

---

### Page 2: `SEO4U` (`page-templates/services-seo4u.php`)
- **Hero & Live Console:** *"Research-Led Technical SEO Built for Real Buyer Search — and AI Discovery."* Live Search & AI Visibility Console showing compounding non-brand organic clicks, Top-3 high-intent query growth, `98/100` technical crawl health, and live Google SERP + AI Overview citation signals.
- **Section 01 (`01 · Intent Over Vanity Traffic` — `#split-craft`):** Researching the exact commercial queries Indian buyers type before requesting a quote — structuring service, industry, and city pages that convert into real enquiries.
- **Section 02 (`02 · End-to-End Search Growth Flowchart` — `#connected`):**
  `01 Technical & Crawl Audit` → `02 Buyer-Intent Keyword & Entity Map` → `03 Authority Service Pages & JSON-LD` → `04 Google SERP + AI Overview Indexing` → Decision Fork to **`05A High-Intent Buyer Landing`** & **`05B Source-Tagged CRM Enquiry`**.
- **Section 03 (`03 · Honest Compounding SEO` — `#split-scale`):** Zero fake "15-day #1 ranking" promises — transparent technical fixes, clean internal linking, local map-pack authority, and plain-English monthly reporting tied to enquiries.
- **Section 04 (`04 · Search Engineering Bento Matrix` — `#stack-bento`):**
  1. *`span-7` Hero Card:* Technical Crawlability & Core Web Vitals Health (`98/100` Crawl Score · `1.1s` LCP · Zero Orphan/Duplicate Traps).
  2. *`span-5` Card:* Google + AI Answer Engine Schema Graph (`@Organization`, `@Service`, `@FAQPage`, `@LocalBusiness` entity clarity).
  3. *`span-4` Card:* Commercial & Local Map-Pack Visibility (Google Business Profile + city/region landing architecture).
  4. *`span-4` Card:* Topic Clusters & Internal Authority Flow (Hub-and-spoke service + buyer-guide interlinking).
  5. *`span-4` Accent Card:* Search-to-CRM Revenue Attribution (`landing_page`, `query_cluster`, `organic_deal_id`).
- **Section 05 (`05 · Case Studies & Deployments` — `#case-studies`):** **10 bespoke SEO4U deployments** (B2B industrial machinery spec rankings, multi-city clinic local map-pack growth, SaaS/IT services commercial comparison pages, real-estate micro-market locality guides, legal & CA practice authority hubs, legacy site migration with 100% 301 ranking preservation, e-commerce category taxonomy cleanup, education institute admissions search capture, logistics corridor query pages, export manufacturer global buyer visibility) — with bespoke `800×500` visuals (`assets/images/seo4u-case-1.svg`..`10.svg`).
- **Section 06 (`06 · Craft & Standards` — `#device-lab`):** `01 · TECHNICAL HEALTH` (Clean canonicals, sitemaps, H1–H3 & CWV), `02 · WHITE-HAT CONTENT` (Original buyer-helpful pages, zero spam backlinks), `03 · HONEST REPORTING` (Search Console clicks, rankings & CRM leads — no vanity fluff).
- **Section 07 (`07 · Search Architecture & Ownership Bento` — `#handover-bento`):**
  - *Row 1 Left (`span-5`):* 100% Client-Owned Search Console, Analytics & Content Assets (`100%` GSC/GA4 Ownership · `Zero` Toxic Link Schemes · `6–12 wk` Honest Momentum Window).
  - *Row 1 Right (`span-7`):* **Bespoke SVG Blueprint** — Clean Site URL & Semantic HTML Frame → Central `SEO4U Entity & Crawl Core` → `Google SERP #1 Rich Snippet`, `AI Overview Citation Graph`, and `CRM4U Attributed Organic Deal`.
  - *Row 2 (`3 × span-4`):* 301-Safe Migration Protocol · Local GBP Ownership · Monthly Action & Enquiry Ledger.
- **Section 08 (`08 · Frequently Asked Questions` — `#faq` & `#launch-cta`):** 5 executive FAQs (Realistic 6–12 week compounding timeline; why nobody honest guarantees #1 rankings; how SEO4U optimizes for AI assistants like ChatGPT/Gemini/Google AI Overviews; local city/Google Business Profile SEO; how organic visitors are tracked into CRM deals).

---

### Page 3: `SMO4U` (`page-templates/services-smo4u.php`)
- **Hero & Live Console:** *"Consistent, Business-Led Social Presence — Planned Creatively, Connected to Your Pipeline."* Live Social Studio Console showing multi-channel reach & saves trend, weekly publishing cadence health, profile-to-website visits, and automated comment/DM enquiry capture signals.
- **Section 01 (`01 · Authority Over Random Posting` — `#split-craft`):** Replacing last-minute festival graphics with structured brand pillars — proof carousels, short-form reels, founder/industry insights, and clear profile conversion paths.
- **Section 02 (`02 · End-to-End Social Conversion Flowchart` — `#connected`):**
  `01 Brand Pillars & Monthly Calendar` → `02 Multi-Channel Carousel / Reel Publish` → `03 Audience Save, Comment or DM Trigger` → `04 Smart Auto-Reply & Intent Filter` → Decision Fork to **`05A Instant DM Guide / Link Delivery`** & **`05B Human Sales Hand-Off + CRM4U Lead`**.
- **Section 03 (`03 · Cross-Channel Brand Cohesion` — `#split-scale`):** Tailored native formats across Instagram, LinkedIn, Facebook, and YouTube Shorts with locked visual typography, tone of voice, and approval workflows.
- **Section 04 (`04 · Social Studio Bento Matrix` — `#stack-bento`):**
  1. *`span-7` Hero Card:* Multi-Channel Content Engine & Pillar Mix (`Proof & Case Studies` · `Educational Carousels` · `Short-Form Reels`).
  2. *`span-5` Card:* Official API Scheduling & Comment/DM Automation (Instant keyword replies + seamless human takeover).
  3. *`span-4` Card:* Profile & Bio Funnel Optimization (High-clarity positioning, highlights, and UTM link routing).
  4. *`span-4` Card:* Visual Design System & Brand Kit Consistency.
  5. *`span-4` Accent Card:* Social-to-CRM Attribution Packet (`channel: instagram_dm`, `post_pillar`, `crm_owner`).
- **Section 05 (`05 · Case Studies & Deployments` — `#case-studies`):** **10 bespoke SMO4U deployments** (B2B founder & company LinkedIn authority engine, architecture & interior design portfolio carousels, healthcare specialist educational reel series, D2C product launch & comment-to-DM funnel, real-estate walkthrough & locality spotlight reels, hospitality & dining visual storytelling calendar, coaching & ed-tech student outcome series, industrial manufacturer factory-proof LinkedIn presence, professional CA/advisory clarity carousels, retail multi-store local community growth) — with bespoke `800×500` visuals (`assets/images/smo4u-case-1.svg`..`10.svg`).
- **Section 06 (`06 · Craft & Standards` — `#device-lab`):** `01 · BRAND CONSISTENCY` (Cohesive typography, grid rhythm & tone), `02 · SAFE OFFICIAL AUTOMATION` (Official Meta/LinkedIn APIs, zero fake followers/pods), `03 · HUMAN CONVERSATION` (Automated first response, real person for real buyer questions).
- **Section 07 (`07 · Studio Handover & Ownership Bento` — `#handover-bento`):**
  - *Row 1 Left (`span-5`):* 100% Ownership of Your Social Handles, Creatives & Audience (`100%` Handle & Asset Ownership · `4` Core Platforms · `Pre-Approved` Monthly Calendars).
  - *Row 1 Right (`span-7`):* **Bespoke SVG Blueprint** — Brand Content Calendar & Carousel Canvas → Central `SMO4U Publishing & DM Hub` → `Instagram & Reels`, `LinkedIn B2B Authority`, and `CRM4U Lead & Human Hand-Off`.
  - *Row 2 (`3 × span-4`):* Frictionless Calendar Approval Desk · Editable Source Brand Templates · Meaningful Engagement & Visit Reporting.
- **Section 08 (`08 · Frequently Asked Questions` — `#faq` & `#launch-cta`):** 5 executive FAQs (Which platforms SMO4U covers and how we pick the right ones; how monthly content calendars & client approvals work; how comment/DM automation hands real buyers to a human; organic SMO vs paid ads; full ownership of accounts and creative assets).

---

### Page 4: `Marketing4U` (`page-templates/services-marketing4u.php`)
- **Hero & Live Console:** *"Consent-Based Email & Lifecycle Automation That Nurtures Leads Without Manual Chasing."* Live Lifecycle Marketing Console showing `99.4%` authenticated delivery, segmented open-to-click progression, active nurture journeys, and CRM deal reactivation signals.
- **Section 01 (`01 · Relevance Over Inbox Spam` — `#split-craft`):** Clean, mobile-readable emails sent only to opted-in prospects and customers — segmented by what they actually enquired about on your website or CRM.
- **Section 02 (`02 · End-to-End Nurture Flowchart` — `#connected`):**
  `01 CRM Segment & Consent Trigger` → `02 Authenticated Send (SPF / DKIM / DMARC)` → `03 Timed Value & Case-Proof Sequence` → `04 High-Intent Link Click & Engagement Score` → Decision Fork to **`05A Tailored Booking / Offer Page`** & **`05B CRM4U Deal Activity + Sales Call Task`**.
- **Section 03 (`03 · Retention & Repeat Business` — `#split-scale`):** Onboarding sequences, renewal reminders, post-purchase check-ins, and dormant-lead reactivation that compound customer lifetime value automatically.
- **Section 04 (`04 · Lifecycle Marketing Bento Matrix` — `#stack-bento`):**
  1. *`span-7` Hero Card:* Deliverability & Domain Reputation Engineering (`SPF + DKIM + DMARC Aligned` · `99.4%` Inbox Delivery · `< 0.05%` Bounce Hygiene).
  2. *`span-5` Card:* Smart CRM Audience Segmentation (By service interest, deal stage, city, and past purchase).
  3. *`span-4` Card:* Automated Multi-Step Drip Timelines (`Day 0 Welcome` → `Day 3 Proof` → `Day 7 Consultation`).
  4. *`span-4` Card:* Mobile-First Dark-Mode-Safe Email Templates.
  5. *`span-4` Accent Card:* Closed-Loop CRM Engagement Sync (`email_clicked`, `deal_stage_bumped`, `rep_alerted`).
- **Section 05 (`05 · Case Studies & Deployments` — `#case-studies`):** **10 bespoke Marketing4U deployments** (B2B long-cycle quote follow-up sequence, SaaS trial-to-demo onboarding drip, real-estate investor milestone & inventory digest, healthcare annual checkup & recall reminders, education admissions deadline & scholarship sequence, advisory/CA compliance calendar newsletter, D2C repeat-order & VIP retention flow, dormant CRM pipeline reactivation campaign, industrial trade-show lead follow-up automation, hospitality seasonal guest return invitations) — with bespoke `800×500` visuals (`assets/images/marketing4u-case-1.svg`..`10.svg`).
- **Section 06 (`06 · Craft & Standards` — `#device-lab`):** `01 · INBOX DELIVERABILITY` (DNS authentication, list warming & bounce pruning), `02 · CONSENT & PRIVACY` (Zero purchased lists, 1-click unsubscribe & DPDP-aware records), `03 · PIPELINE ATTRIBUTION` (Measuring replies, bookings & repeat orders, not vanity opens alone).
- **Section 07 (`07 · Architecture & Ownership Bento` — `#handover-bento`):**
  - *Row 1 Left (`span-5`):* Your Domain Reputation, Subscriber Lists & Templates Stay 100% Yours (`100%` List & ESP Ownership · `Zero` Purchased Lists · `2-Way` CRM Sync).
  - *Row 1 Right (`span-7`):* **Bespoke SVG Blueprint** — Segmented CRM Contact Card → Central `Marketing4U Authenticated Drip Engine` → `Day 0 / Day 3 / Day 7 Inbox Journey`, `Consent & Reputation Guard`, and `CRM4U Hot-Lead Sales Alert`.
  - *Row 2 (`3 × span-4`):* Domain DNS & Postmaster Setup · Reusable Modular Email System · Clear Conversion & Hygiene Reports.
- **Section 08 (`08 · Frequently Asked Questions` — `#faq` & `#launch-cta`):** 5 executive FAQs (Why we never use purchased email lists and how we build clean opt-in segments; how SPF/DKIM/DMARC keep emails out of spam; how email clicks sync back to Zoho/CRM4U for sales follow-up; what types of automated sequences work best for Indian SMEs/B2B; full ownership of subscriber data and templates).

---

## 5. WordPress Integration, Assets & Verification Plan

1. **Shared + Per-Page CSS & JS Wiring:**
   - Extend `js/website4u.js` so `#connected` reads per-page stage captions cleanly via `data-fc-default` and `data-fc-step-caption` attributes on each page's flowchart nodes (keeping Website4U 100% intact while powering all 4 new pages with zero code duplication!).
   - Create `css/pages/services-whatsapp4u.css`, `css/pages/services-seo4u.css`, `css/pages/services-smo4u.css`, and `css/pages/services-marketing4u.css` (auto-loaded by `build4u_page_css( $key )` in `inc/pages.php`) with clearly commented section headers and each service's accent palette.
2. **Bespoke Visual Assets (`assets/images/`):**
   - Create crisp editorial SVG artwork for each page's two Split Showcases (`8` split visuals) + **40 bespoke `800×500` (`16:10`) case-study visuals** (`10` per service page: `whatsapp4u-case-1..10.svg`, `seo4u-case-1..10.svg`, `smo4u-case-1..10.svg`, `marketing4u-case-1..10.svg`).
3. **WordPress Routing, SEO Schema & Auto-Provisioning (`data/pages.json`, `inc/setup.php`, `page-templates/home.php`):**
   - Register `services-whatsapp4u`, `services-seo4u`, `services-smo4u`, and `services-marketing4u` in `data/pages.json` with tailored `<title>`, `<meta name="description">`, canonical URLs, `BreadcrumbList`, `Service`, and 5-item `FAQPage` JSON-LD schema, plus `head_assets`.
   - Bump `BUILD4U_PAGES_SETUP_VERSION` in `inc/setup.php` to `'2'` (resolving existing `/services/` parent page when present) so WordPress automatically provisions and assigns templates to all 4 new pages.
   - Update the two SMO4U hero diagram links in `page-templates/home.php` (lines 136 & 170) from `/services/marketing4u/` to `/services/smo4u/` so all 5 Home pillars route directly to their own dedicated service page.
4. **Automated Verification Suite (`verify-pages.mjs` + `audit-css-dom.mjs`):**
   - Validate all 6 templates (`home.php` + all 5 `services-*.php`), all CSS files, and all JS files for balanced tags/braces, zero duplicate HTML/SVG IDs, 100% valid `<use href="#...">` and `url(#...)` references, section-header comments before every `<section>`, borderless soft-3D rules, shadowless mobile Cover Flow, `95%`/`2.5%` Cover Flow geometry, `1.5s` viewport autoplay, 10 eager-loaded case studies per page, 5 executive FAQs per page, and zero `prefers-reduced-motion` blockers.
