<?php
/**
 * Template Name: Build4U About
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'about' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     HERO: About Build4U
     ========================================================================== -->
<section class="abt-hero" aria-labelledby="abt-title">
  <div class="container abt-hero-grid">
    <div class="abt-hero-copy">
      <span class="abt-eyebrow abt-eyebrow--light reveal">About Build4U</span>
      <h1 class="abt-title reveal" id="abt-title" style="--delay:60ms">Your website, your CRM, your data.<br><span class="abt-gradient">Built to stay yours.</span></h1>
      <p class="abt-hero-lead reveal" style="--delay:120ms">Build4U is a CRM solution and digital engineering partner for Indian businesses. We connect your website, forms, WhatsApp chats and campaigns into one pipeline — so every enquiry becomes a lead with its source attached, and follow-up is tracked instead of remembered.</p>
      <div class="abt-hero-actions reveal" style="--delay:180ms">
        <a class="btn btn-primary" href="/contact/">Talk to us <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
      <ul class="abt-hero-points reveal" style="--delay:240ms">
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>100% client-owned — no vendor lock-in</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Six connected services, one pipeline</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Custom plugins. No plugin bloat.</li>
      </ul>
    </div>

    <aside class="abt-factcard reveal" style="--delay:140ms" aria-label="Build4U at a glance">
      <div class="abt-factcard-head"><span class="abt-factcard-mark"><svg aria-hidden="true"><use href="#i-globe"/></svg></span><div><strong>Build4U</strong><span>by ASRSBot Technology</span></div></div>
      <dl class="abt-factlist">
        <div><dt><svg aria-hidden="true"><use href="#i-pin"/></svg>Based in</dt><dd>Kanpur, Uttar Pradesh, India</dd></div>
        <div><dt><svg aria-hidden="true"><use href="#i-mail"/></svg>Email</dt><dd><a href="mailto:support@build4u.in">support@build4u.in</a></dd></div>
        <div><dt><svg aria-hidden="true"><use href="#i-phone"/></svg>Phone / WhatsApp</dt><dd><a href="https://wa.me/917007607191">+91 70076 07191</a></dd></div>
        <div><dt><svg aria-hidden="true"><use href="#i-layers"/></svg>What we build</dt><dd>Websites, CRM, SEO, WhatsApp, social &amp; email</dd></div>
        <div><dt><svg aria-hidden="true"><use href="#i-shield"/></svg>Ownership</dt><dd>Your domain, accounts &amp; data — 100% yours</dd></div>
      </dl>
      <div class="abt-factcard-foot"><strong>6</strong><span>connected services<br>for Indian SMEs &amp; B2B</span></div>
    </aside>
  </div>
</section>

<!-- ==========================================================================
     01 · WHO WE ARE
     ========================================================================== -->
<section class="abt-section" aria-labelledby="abt-who-title">
  <div class="container abt-split">
    <div class="reveal">
      <span class="abt-eyebrow">01 · Who we are</span>
      <h2 class="abt-section-title" id="abt-who-title">A digital engineering partner,<br>not another <span class="abt-gradient">template vendor.</span></h2>
      <p class="abt-body">Most businesses do not have a traffic problem. They have a follow-up problem — enquiries arrive on a website form, a WhatsApp chat and a campaign, and nobody can see the whole picture. Build4U fixes that at the source: we set up the CRM and connect every channel to it.</p>
      <p class="abt-body">We build your website with your own theme, fonts and buttons, and develop our own small, purpose-built plugins for forms, payments and CRM sync. Rarely do we use market plugins — they load twenty features when you need three, and carry years of vulnerabilities with them. If you only need a payment, deposit or subscription, we connect the gateway directly to your own page. No WooCommerce store to maintain.</p>
      <p class="abt-body">Everything we build is registered under your accounts and handed over with documentation — so you are not locked to a page builder, a form vendor, or us.</p>
    </div>
    <div class="abt-checkcard reveal" style="--delay:100ms">
      <h3>What this means for you</h3>
      <ul>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg><span><strong>Forms that look like your website.</strong> Visitors never leave the page; the CRM receives the lead in the background.</span></li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg><span><strong>Every lead keeps its source.</strong> Landing page, campaign and owner travel with the enquiry.</span></li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg><span><strong>Clean code any developer can read.</strong> Built to be extended, not re-built.</span></li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg><span><strong>Honest, transparent reporting.</strong> We explain every change — and never promise what no one controls.</span></li>
      </ul>
    </div>
  </div>
</section>

<!-- ==========================================================================
     02 · SIX CONNECTED SERVICES
     ========================================================================== -->
<section class="abt-section abt-section--alt" aria-labelledby="abt-services-title">
  <div class="container">
    <header class="abt-head reveal">
      <span class="abt-eyebrow">02 · What we do</span>
      <h2 class="abt-section-title" id="abt-services-title">Six services. <span class="abt-gradient">One connected system.</span></h2>
      <p class="abt-lead">Each service works on its own — and together they feed a single CRM4U pipeline, so marketing is judged by deals, not traffic.</p>
    </header>
    <div class="abt-services">
      <article class="abt-service reveal">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
        <h3>CRM4U</h3>
        <p>Connect your website and sales workflows. Custom CRM integration, automated lead capture, API connections and sales automation.</p>
        <a href="/services/crm4u/">Explore CRM4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
      <article class="abt-service reveal" style="--delay:60ms">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
        <h3>Website4U</h3>
        <p>Professional, responsive and SEO-friendly websites with custom web development, modern design and powerful business websites.</p>
        <a href="/services/website4u/">Explore Website4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
      <article class="abt-service reveal" style="--delay:120ms">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
        <h3>SEO4U</h3>
        <p>Improve organic search visibility with technical SEO, keyword research, on-page optimisation and professional SEO services.</p>
        <a href="/services/seo4u/">Explore SEO4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
      <article class="abt-service reveal">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
        <h3>WhatsApp4U</h3>
        <p>Manage customer chats on the official WhatsApp Business API — advanced WhatsApp Business CRM, automated messaging, shared inboxes and sales management.</p>
        <a href="/services/whatsapp4u/">Explore WhatsApp4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
      <article class="abt-service reveal" style="--delay:60ms">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
        <h3>SMO4U</h3>
        <p>Build a stronger social presence with professional social media optimisation, content planning, profile management and engagement strategies.</p>
        <a href="/services/smo4u/">Explore SMO4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
      <article class="abt-service reveal" style="--delay:120ms">
        <span class="abt-service-icon"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
        <h3>Marketing4U</h3>
        <p>Grow your business with professional digital marketing, performance campaigns, lead generation and advanced marketing automation.</p>
        <a href="/services/marketing4u/">Explore Marketing4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     03 · HOW IT CONNECTS
     ========================================================================== -->
<section class="abt-section" aria-labelledby="abt-flow-title">
  <div class="container">
    <header class="abt-head reveal">
      <span class="abt-eyebrow">03 · How it connects</span>
      <h2 class="abt-section-title" id="abt-flow-title">Every enquiry lands in <span class="abt-gradient">one pipeline.</span></h2>
      <p class="abt-lead">No matter where a lead starts, it arrives in CRM4U with its source attached — and follow-up is tracked, not remembered.</p>
    </header>
    <ol class="abt-flow reveal">
      <li>
        <span class="abt-flow-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
        <span class="abt-flow-num">Step 01</span>
        <h3>Website enquiry</h3>
        <p>A form on your own website — your theme, your fonts, your buttons.</p>
      </li>
      <li>
        <span class="abt-flow-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
        <span class="abt-flow-num">Step 02</span>
        <h3>WhatsApp chat</h3>
        <p>Shared team inbox on your verified number, with approved templates.</p>
      </li>
      <li>
        <span class="abt-flow-icon"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
        <span class="abt-flow-num">Step 03</span>
        <h3>Campaign follow-up</h3>
        <p>Consent-based email sequences that sync clicks back to the CRM.</p>
      </li>
      <li>
        <span class="abt-flow-icon"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
        <span class="abt-flow-num">Step 04</span>
        <h3>One CRM4U pipeline</h3>
        <p>Source-tagged leads, owners and reminders in a single view.</p>
      </li>
    </ol>
  </div>
</section>

<!-- ==========================================================================
     04 · HOW WE WORK
     ========================================================================== -->
<section class="abt-section abt-section--alt" aria-labelledby="abt-work-title">
  <div class="container">
    <header class="abt-head reveal">
      <span class="abt-eyebrow">04 · How we work</span>
      <h2 class="abt-section-title" id="abt-work-title">Principles we build <span class="abt-gradient">on, every time.</span></h2>
    </header>
    <div class="abt-principles">
      <article class="abt-principle reveal">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
        <h3>100% ownership</h3>
        <p>Your domain, hosting, payment keys, accounts and data — registered in your name, documented, and handed over in full.</p>
      </article>
      <article class="abt-principle reveal" style="--delay:60ms">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
        <h3>No vendor lock-in</h3>
        <p>Clean code any developer can read and extend. You are never locked to a page builder, a form vendor, or us.</p>
      </article>
      <article class="abt-principle reveal" style="--delay:120ms">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-code"/></svg></span>
        <h3>Custom, not bloated</h3>
        <p>Small purpose-built plugins load only what matters — faster pages, less attack surface, no twenty-feature plugins for three features.</p>
      </article>
      <article class="abt-principle reveal">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
        <h3>Consent-aware</h3>
        <p>We never use purchased email lists or bought contacts. Segments are built from real opt-ins, with unsubscribe control in your hands.</p>
      </article>
      <article class="abt-principle reveal" style="--delay:60ms">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
        <h3>Honest reporting</h3>
        <p>SEO movement usually appears from six to twelve weeks and compounds after that. We commit to research, content and transparency — never guaranteed rankings.</p>
      </article>
      <article class="abt-principle reveal" style="--delay:120ms">
        <span class="abt-principle-icon"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
        <h3>Documented handover</h3>
        <p>Automations, reports, exports, field mappings and API documentation — everything handed over so your team can run it.</p>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     05 · WHAT YOU OWN
     ========================================================================== -->
<section class="abt-section" aria-labelledby="abt-own-title">
  <div class="container">
    <header class="abt-head reveal">
      <span class="abt-eyebrow">05 · What you own</span>
      <h2 class="abt-section-title" id="abt-own-title">When we hand over, <span class="abt-gradient">it is yours.</span></h2>
      <p class="abt-lead">Every engagement ends with the same promise: the accounts, the data and the documentation live with you — not with us.</p>
    </header>
    <div class="abt-own-grid">
      <div class="abt-own reveal">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
        <div><h3>Your website</h3><p>Your own domain, hosting &amp; payment gateway keys. Search Console &amp; analytics in your own name.</p></div>
      </div>
      <div class="abt-own reveal" style="--delay:60ms">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
        <div><h3>Your CRM4U workspace</h3><p>Your own account, users &amp; pipelines. Documented automations, reports &amp; exports.</p></div>
      </div>
      <div class="abt-own reveal" style="--delay:120ms">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
        <div><h3>Your WhatsApp channel</h3><p>Your own WABA, number &amp; Meta Business Manager. Template approvals &amp; quality rating in your name.</p></div>
      </div>
      <div class="abt-own reveal">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
        <div><h3>Your search data</h3><p>Your own Search Console &amp; GA4 accounts. Raw ranking &amp; traffic data exportable anytime.</p></div>
      </div>
      <div class="abt-own reveal" style="--delay:60ms">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
        <div><h3>Your social presence</h3><p>Your own handles, logins &amp; audience data. Editable source brand templates &amp; calendars.</p></div>
      </div>
      <div class="abt-own reveal" style="--delay:120ms">
        <span class="abt-own-icon"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
        <div><h3>Your email programme</h3><p>Your own ESP workspace, lists &amp; templates. Documented sequences, DNS &amp; guardrails.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     06 · BY THE NUMBERS
     ========================================================================== -->
<section class="abt-section abt-section--navy" aria-labelledby="abt-stats-title">
  <div class="container">
    <header class="abt-head reveal">
      <span class="abt-eyebrow abt-eyebrow--light">06 · By the numbers</span>
      <h2 class="abt-section-title abt-title--light" id="abt-stats-title">The facts, <span class="abt-gradient">plainly.</span></h2>
    </header>
    <div class="abt-stats reveal">
      <div class="abt-stat"><strong>6</strong><span>connected services<br>CRM4U · Website4U · SEO4U<br>WhatsApp4U · SMO4U · Marketing4U</span></div>
      <div class="abt-stat"><strong>1</strong><span>unified pipeline<br>every enquiry, one place</span></div>
      <div class="abt-stat"><strong>100%</strong><span>client ownership<br>accounts, data &amp; code</span></div>
      <div class="abt-stat"><strong>Zero</strong><span>vendor lock-in<br>no plugin bloat, no lock-in</span></div>
      <div class="abt-stat"><strong>₹999–₹9,999</strong><span>per month<br>WhatsApp4U (WACRM) plans</span></div>
      <div class="abt-stat"><strong>Kanpur</strong><span>Uttar Pradesh, India<br>serving businesses across India</span></div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     07 · FAQ
     ========================================================================== -->
<section class="abt-section abt-faq-section" id="faq" aria-labelledby="abt-faq-title">
  <div class="container abt-faq-grid">
    <aside class="abt-faq-aside reveal">
      <span class="abt-eyebrow">07 · Questions</span>
      <h2 class="abt-section-title" id="abt-faq-title">Answers to the questions we hear <span class="abt-gradient">most.</span></h2>
      <p class="abt-lead">Something else on your mind? We answer every enquiry personally.</p>
      <div class="abt-faq-actions">
        <a class="btn btn-primary" href="/contact/">Ask a question <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-ghost" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp us</a>
      </div>
    </aside>
    <div class="abt-faq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq abt-faq-item open">
        <h3><button class="faq-q abt-faq-q" type="button" aria-expanded="true" aria-controls="abt-faq-answer-1"><span class="abt-faq-num">01</span><span class="abt-faq-question">What is Build4U?</span><span class="abt-faq-orb" aria-hidden="true"><svg><use href="#i-chevron-down"/></svg></span></button></h3>
        <div class="faq-a abt-faq-a" id="abt-faq-answer-1" aria-hidden="false"><div><p>Build4U is a CRM solution and digital engineering partner for Indian businesses. We connect websites to CRMs and build websites, custom plugins, SEO, WhatsApp, social and email — so forms, chats and campaigns land in one pipeline.</p></div></div>
      </article>
      <article class="faq abt-faq-item">
        <h3><button class="faq-q abt-faq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-2"><span class="abt-faq-num">02</span><span class="abt-faq-question">Where is Build4U based?</span><span class="abt-faq-orb" aria-hidden="true"><svg><use href="#i-chevron-down"/></svg></span></button></h3>
        <div class="faq-a abt-faq-a" id="abt-faq-answer-2" aria-hidden="true" inert><div><p>We are based in Kanpur, Uttar Pradesh, India (MIG-49, Barra-6, 208027), and we serve businesses across India. Reach us at support@build4u.in or +91 70076 07191.</p></div></div>
      </article>
      <article class="faq abt-faq-item">
        <h3><button class="faq-q abt-faq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-3"><span class="abt-faq-num">03</span><span class="abt-faq-question">Who owns my website, CRM and data?</span><span class="abt-faq-orb" aria-hidden="true"><svg><use href="#i-chevron-down"/></svg></span></button></h3>
        <div class="faq-a abt-faq-a" id="abt-faq-answer-3" aria-hidden="true" inert><div><p>You do — 100%. Your domain, hosting and payment gateway keys, your CRM4U account and pipelines, your WhatsApp number and Meta Business Manager, your Search Console and GA4 accounts, your social handles and your email workspace are all registered in your name, with documentation handed over.</p></div></div>
      </article>
      <article class="faq abt-faq-item">
        <h3><button class="faq-q abt-faq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-4"><span class="abt-faq-num">04</span><span class="abt-faq-question">What services do you offer?</span><span class="abt-faq-orb" aria-hidden="true"><svg><use href="#i-chevron-down"/></svg></span></button></h3>
        <div class="faq-a abt-faq-a" id="abt-faq-answer-4" aria-hidden="true" inert><div><p>Six connected services: CRM4U for CRM integration and automation, Website4U for websites, SEO4U for search visibility, WhatsApp4U for WhatsApp Business CRM and automation, SMO4U for social media, and Marketing4U for email and marketing automation.</p></div></div>
      </article>
      <article class="faq abt-faq-item">
        <h3><button class="faq-q abt-faq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-5"><span class="abt-faq-num">05</span><span class="abt-faq-question">How do I get started?</span><span class="abt-faq-orb" aria-hidden="true"><svg><use href="#i-chevron-down"/></svg></span></button></h3>
        <div class="faq-a abt-faq-a" id="abt-faq-answer-5" aria-hidden="true" inert><div><p>Book a free digital presence assessment. We review your website, enquiries and search visibility, then tell you what to fix first — including when a smaller first step makes more sense. Message us on WhatsApp at +91 70076 07191 or email support@build4u.in.</p></div></div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     FINAL CTA
     ========================================================================== -->
<section class="abt-section abt-cta-section" aria-labelledby="abt-cta-title">
  <div class="container reveal">
    <div class="abt-cta">
      <div class="abt-cta-copy">
        <span class="abt-eyebrow abt-eyebrow--light">Ready when you are</span>
        <h2 id="abt-cta-title">Let's build something that's <span class="abt-gradient">truly yours.</span></h2>
        <p>Tell us where your enquiries get lost. We will show you how to bring them into one pipeline — owned by you, from day one.</p>
      </div>
      <div class="abt-cta-actions">
        <a class="btn btn-primary" href="/contact/">Start my project <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
