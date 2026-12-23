<?php
/**
 * Template Name: Build4U Contact
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'contact' );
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
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     HERO: Contact Build4U — unique banner
     ========================================================================== -->
<section class="ctu2-hero" aria-labelledby="ctu2-title">
  <div class="container ctu2-hero-inner">
    <span class="ctu2-eyebrow reveal">Contact Build4U</span>
    <h1 class="ctu2-title reveal" id="ctu2-title" style="--delay:60ms">Tell us where your<br><span class="ctu2-gradient">enquiries get lost.</span></h1>
    <p class="ctu2-lead reveal" style="--delay:120ms">Share your business details and goals. We review your website, enquiries and search visibility, then tell you what to fix first — including when a smaller first step makes more sense. We answer every enquiry personally.</p>
    <div class="ctu2-actions reveal" style="--delay:180ms">
      <a class="btn btn-primary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      <a class="btn btn-outline-light" href="mailto:support@build4u.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>Email us</a>
    </div>
    <div class="ctu2-contactbar reveal" style="--delay:240ms">
      <span><svg aria-hidden="true"><use href="#i-pin"/></svg>Kanpur, Uttar Pradesh, India</span>
      <a href="mailto:support@build4u.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>support@build4u.in</a>
      <a href="https://wa.me/917007607191"><svg aria-hidden="true"><use href="#i-phone"/></svg>+91 70076 07191</a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     01 · CONTACT CHANNELS (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="contact-channels" aria-labelledby="channels-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">01 · Reach us</span>
        <h2 class="section-title" id="channels-title">Four ways in. <span class="text-gradient">One team answers.</span></h2>
      </div>
      <p class="section-copy">Pick whichever is easiest — WhatsApp is fastest, email is best for longer briefs.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">Fastest reply</span><span class="w4u-bento-pill">Recommended</span>
          </div>
          <h3>WhatsApp — talk to a real person</h3>
          <p>Message us on WhatsApp and tell us about your business. We reply personally — no bots, no ticket queues.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Number</span><strong>+91 70076 07191</strong></div><i class="w4u-bvital-bar"><b style="--bw:96%"></b></i><small>wa.me/917007607191</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Best for</span><strong>Quick questions</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:92%"></b></i><small>New projects &amp; follow-ups</small></div></div>
          <div class="w4u-bento-tags"><a href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">Email</span>
          </div>
          <h3>support@build4u.in</h3>
          <p>Best for longer briefs — attach screenshots, links and documents.</p>
          <div class="w4u-bento-tags"><a href="mailto:support@build4u.in">Send an email</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-phone"/></svg></span>
            <span class="w4u-bento-kicker">Phone</span>
          </div>
          <h3>+91 70076 07191</h3>
          <p>Call us to discuss your website, CRM or marketing project.</p>
          <div class="w4u-bento-tags"><a href="tel:+917007607191">Call now</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-pin"/></svg></span>
            <span class="w4u-bento-kicker">Visit / HQ</span>
          </div>
          <h3>Kanpur, Uttar Pradesh</h3>
          <p>MIG-49, Barra-6, Kanpur — 208027, India. Serving businesses across India.</p>
          <div class="w4u-bento-tags"><span>India-wide service</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">Free first step</span>
          </div>
          <h3>Free digital presence assessment</h3>
          <p>We review your website, enquiries and search visibility, then tell you what to fix first.</p>
          <div class="w4u-bento-tags"><a href="#contact-form">Book my free assessment</a></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     02 · CONTACT FORM
     ========================================================================== -->
<section class="w4u-section" id="contact-form" aria-labelledby="form-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">02 · Send an enquiry</span>
        <h2 class="section-title" id="form-title">Tell us about your <span class="text-gradient">business.</span></h2>
      </div>
      <p class="section-copy">Fill this in and it opens in WhatsApp, ready to send — nothing is stored on this site.</p>
    </header>

    <div class="ctu-form-grid">
      <div class="ctu-form-card reveal">
        <h3>Start a project enquiry</h3>
        <p>Fields marked <i style="color:var(--blue-600);font-style:normal">*</i> are required. We reply personally.</p>
        <form class="ctu-form" id="ctu-form" novalidate>
          <div class="ctu-field">
            <label for="ctu-name">Your name <i>*</i></label>
            <input type="text" id="ctu-name" name="name" autocomplete="name" placeholder="e.g. Priya Sharma" required>
          </div>
          <div class="ctu-field">
            <label for="ctu-phone">Phone / WhatsApp <i>*</i></label>
            <input type="tel" id="ctu-phone" name="phone" autocomplete="tel" placeholder="e.g. 98XXX XXXXX" required>
          </div>
          <div class="ctu-field">
            <label for="ctu-email">Email</label>
            <input type="email" id="ctu-email" name="email" autocomplete="email" placeholder="you@company.com">
          </div>
          <div class="ctu-field">
            <label for="ctu-service">I am interested in <i>*</i></label>
            <select id="ctu-service" name="service" required>
              <option value="">Choose a service…</option>
              <option>CRM4U — CRM Integration</option>
              <option>Website4U — Website Development</option>
              <option>SEO4U — Search Optimization</option>
              <option>WhatsApp4U — WhatsApp Business CRM</option>
              <option>SMO4U — Social Media Optimization</option>
              <option>Marketing4U — Digital Marketing</option>
              <option>General enquiry</option>
            </select>
          </div>
          <div class="ctu-field ctu-field--wide">
            <label for="ctu-message">Your message <i>*</i></label>
            <textarea id="ctu-message" name="message" placeholder="Tell us about your business, current website (if any) and what you want to achieve…" required></textarea>
          </div>
          <div class="ctu-submit">
            <button class="btn btn-primary" type="submit"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Send via WhatsApp</button>
            <p class="ctu-form-note">Prefer email? <a href="mailto:support@build4u.in">support@build4u.in</a></p>
          </div>
          <p class="ctu-form-success" id="ctu-form-success" role="status">Opening WhatsApp with your enquiry… If it did not open, message us at +91 70076 07191.</p>
        </form>
      </div>

      <div class="ctu-side reveal" style="--delay:100ms">
        <div class="ctu-side-card">
          <h3>What to share with us</h3>
          <ul>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your business name and what you do.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your existing website details, if you have one.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your goals — more enquiries, better follow-up, higher rankings.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Any CRM or tools you already use.</span></li>
          </ul>
        </div>
        <div class="ctu-side-card">
          <h3>What happens next?</h3>
          <p>We review your enquiry and reply personally with honest next steps — including when a smaller first step makes more sense. Your details stay private and are never shared.</p>
        </div>
        <div class="ctu-side-card">
          <h3>Build4U</h3>
          <p>Kanpur, Uttar Pradesh, India<br><a href="mailto:support@build4u.in">support@build4u.in</a><br><a href="https://wa.me/917007607191">+91 70076 07191</a> (WhatsApp)</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     03 · CHOOSE YOUR SERVICE (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="choose-service" aria-labelledby="choose-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">03 · Not sure where to start?</span>
        <h2 class="section-title" id="choose-title">One service, or <span class="text-gradient">the full system.</span></h2>
      </div>
      <p class="section-copy">Every service works on its own — and together they feed one CRM4U pipeline.</p>
    </header>
    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span><span class="w4u-bento-kicker">CRM Integration</span></div>
          <h3>CRM4U</h3><p>Connect your website and sales workflows. Custom CRM integration, automated lead capture and sales automation.</p>
          <div class="w4u-bento-tags"><a href="/services/crm4u/">Explore CRM4U</a></div>
        </div>
      </article>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="w4u-bento-kicker">Websites</span></div>
          <h3>Website4U</h3><p>Professional, responsive and SEO-friendly websites built around your business.</p>
          <div class="w4u-bento-tags"><a href="/services/website4u/">Explore Website4U</a></div>
        </div>
      </article>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><span class="w4u-bento-kicker">Search</span></div>
          <h3>SEO4U</h3><p>Technical SEO, keyword research and on-page optimisation for organic visibility.</p>
          <div class="w4u-bento-tags"><a href="/services/seo4u/">Explore SEO4U</a></div>
        </div>
      </article>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="w4u-bento-kicker">Conversations</span></div>
          <h3>WhatsApp4U</h3><p>Official WhatsApp Business API — shared inboxes, approved templates and sales management.</p>
          <div class="w4u-bento-tags"><a href="/services/whatsapp4u/">Explore WhatsApp4U</a></div>
        </div>
      </article>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span><span class="w4u-bento-kicker">Social</span></div>
          <h3>SMO4U</h3><p>Social media optimisation, content planning, profile management and engagement.</p>
          <div class="w4u-bento-tags"><a href="/services/smo4u/">Explore SMO4U</a></div>
        </div>
      </article>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top"><span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span><span class="w4u-bento-kicker">Marketing</span></div>
          <h3>Marketing4U</h3><p>Digital marketing, performance campaigns, lead generation and automation.</p>
          <div class="w4u-bento-tags"><a href="/services/marketing4u/">Explore Marketing4U</a></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     04 · FAQ (#faq)
     ========================================================================== -->
<section class="w4u-section w4u-pfaq" id="faq" aria-labelledby="faq-title">
  <div class="container w4u-pfaq-grid">
    <aside class="w4u-pfaq-aside reveal">
      <span class="eyebrow">04 · Questions</span>
      <h2 class="section-title" id="faq-title">Before you reach out — <span class="text-gradient">quick answers.</span></h2>
      <p class="section-copy">Something else on your mind? We answer every enquiry personally.</p>
      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>Build4U desk online</div>
        <strong>Talk to us directly</strong>
        <p>Kanpur, Uttar Pradesh · <a href="mailto:support@build4u.in">support@build4u.in</a> · <a href="https://wa.me/917007607191">+91 70076 07191</a></p>
      </div>
      <div class="w4u-pfaq-actions">
        <a class="btn btn-primary" href="#contact-form">Send an enquiry <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-ghost" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp us</a>
      </div>
    </aside>
    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="ctu-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">How do I contact Build4U?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="ctu-faq-answer-1" aria-hidden="false">
          <div>
            <p>Message us on WhatsApp at +91 70076 07191, email support@build4u.in, or use the enquiry form on this page. We answer every enquiry personally.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="ctu-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">What should I share when I contact you?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="ctu-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Your business requirements, existing website details, and your goals. That is enough for us to review your needs and discuss suitable website, CRM or marketing solutions.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="ctu-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Do you offer a free consultation?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="ctu-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Yes — book a free digital presence assessment. We review your website, enquiries and search visibility, then tell you what to fix first, including when a smaller first step makes more sense.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="ctu-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Where is Build4U based?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="ctu-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>We are based in Kanpur, Uttar Pradesh, India (MIG-49, Barra-6, 208027), and we serve businesses across India.</p>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>
</main>
<script>
(function () {
  var form = document.getElementById('ctu-form');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var data = new FormData(form);
    var name = (data.get('name') || '').toString().trim();
    var phone = (data.get('phone') || '').toString().trim();
    var email = (data.get('email') || '').toString().trim();
    var service = (data.get('service') || '').toString().trim();
    var message = (data.get('message') || '').toString().trim();
    if (!name || !phone || !service || !message) {
      form.reportValidity();
      return;
    }
    var lines = ['Hello Build4U team,', '', 'Name: ' + name, 'Phone: ' + phone];
    if (email) lines.push('Email: ' + email);
    lines.push('Interested in: ' + service, '', 'Message:', message);
    window.open('https://wa.me/917007607191?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
    document.getElementById('ctu-form-success').classList.add('is-visible');
  });
})();
</script>
<?php get_footer(); ?>
