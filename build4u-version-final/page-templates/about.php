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
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     HERO: About Build4U — unique banner (centered, orbit of services)
     ========================================================================== -->
<section class="abt2-hero" aria-labelledby="abt2-title">
  <div class="container abt2-hero-inner">
    <span class="abt2-eyebrow reveal">About Build4U · by ASRSBot Technology</span>
    <h1 class="abt2-title reveal" id="abt2-title" style="--delay:60ms">Your Website. Your CRM.<br><span class="abt2-gradient">Your Business Growth.</span></h1>
    <p class="abt2-lead reveal" style="--delay:120ms">Build4U is a professional digital engineering and CRM integration partner. We connect websites, WhatsApp, marketing campaigns, and customer enquiries into one powerful system that helps businesses manage leads, automate follow-ups, and grow smarter.</p>
    <div class="abt2-actions reveal" style="--delay:180ms">
      <a class="btn btn-primary" href="#stack-bento">Explore Our Solutions <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>

    <div class="abt2-orbit reveal" style="--delay:240ms" aria-label="Build4U · CRM4U · Website4U · SEO4U · WhatsApp4U · SMO4U · Marketing4U">
      <span class="abt2-orbit-core">Build4U</span>
      <span class="abt2-orbit-chip" style="--float:0s"><svg aria-hidden="true"><use href="#i-chart"/></svg>CRM4U</span>
      <span class="abt2-orbit-chip" style="--float:.35s"><svg aria-hidden="true"><use href="#i-web"/></svg>Website4U</span>
      <span class="abt2-orbit-chip" style="--float:.7s"><svg aria-hidden="true"><use href="#i-seo"/></svg>SEO4U</span>
      <span class="abt2-orbit-chip" style="--float:1.05s"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp4U</span>
      <span class="abt2-orbit-chip" style="--float:1.4s"><svg aria-hidden="true"><use href="#i-social"/></svg>SMO4U</span>
      <span class="abt2-orbit-chip" style="--float:1.75s"><svg aria-hidden="true"><use href="#i-mail"/></svg>Marketing4U</span>
    </div>
    <p class="abt2-illustration reveal" style="--delay:280ms"><strong>Connected Business Pipeline</strong><span>Leads · Automation · Sales Growth</span></p>

    <div class="abt2-contactbar reveal" style="--delay:320ms">
      <span><svg aria-hidden="true"><use href="#i-pin"/></svg>Kanpur, Uttar Pradesh</span>
      <a href="mailto:support@build4u.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>support@build4u.in</a>
      <a href="https://wa.me/917007607191"><svg aria-hidden="true"><use href="#i-phone"/></svg>+91 70076 07191</a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 01: Who we are (.w4u-split)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-craft.jpg' ) ); ?>" width="960" height="720" alt="A professional development team working on connected website and CRM dashboards." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Connected Business System</strong><small>Websites · CRM · Automation</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · Who We Are</span>
      <h2 class="section-title" id="split-craft-title">Your Professional Digital Engineering &amp; CRM Integration <span class="text-gradient">Partner.</span></h2>
      <p class="section-copy">Build4U helps businesses create modern websites, connect customer enquiries, and automate sales workflows. We combine advanced web development, CRM integration, and digital marketing solutions to build connected systems that simplify daily operations.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Websites Built Around Your Brand</strong><p>Your website keeps its own design, fonts, and identity. We connect enquiry forms directly to your CRM without unnecessary redirects or external branding.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Clean Code, Powerful Performance</strong><p>We develop lightweight, purpose-built solutions that focus on essential functionality, website performance, and long-term flexibility.</p></div>
      </div>
      <a class="btn btn-secondary" href="/contact/" style="margin-top:24px">Start a Conversation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: Six powerful services (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="stack-bento" aria-labelledby="bento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">02 · Our Professional Digital Services</span>
        <h2 class="section-title" id="bento-title">Six Powerful Services. <span class="text-gradient">One Connected Business System.</span></h2>
      </div>
      <p class="section-copy">From website development to CRM automation and digital marketing, Build4U provides professional solutions that help businesses attract customers, manage enquiries, and improve sales workflows.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">01 · CRM Integration &amp; Automation</span><span class="w4u-bento-pill">Connected</span>
          </div>
          <h3>Advanced CRM Integration for Smarter Business Growth.</h3>
          <p>Connect your website, customer enquiries, and sales activities through professional CRM integration services. Automate lead capture, organize customer data, and manage follow-ups in one powerful system.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Website CRM Integration</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:94%"></b></i><small>Connect website enquiry forms directly to your CRM.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Centralized Lead Management</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:96%"></b></i><small>Organize customer information and sales opportunities.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Sales Workflow Automation</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Automate lead assignments and follow-up reminders.</small></div></div><div class="w4u-bento-tags"><span>WhatsApp CRM Integration</span><span>CRM Analytics &amp; Reporting</span><a href="/services/crm4u/">Explore CRM4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">02 · Professional Website Development</span>
          </div>
          <h3>Modern Websites Built for Better Business Growth.</h3>
          <p>Create professional, responsive, and SEO-friendly websites with advanced web development solutions designed to improve user experience and support customer enquiries.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Custom Website Development</span><strong>✓</strong></div><div><span>Professional websites built around your business requirements.</span><strong>✓</strong></div><div><span>SEO-Friendly &amp; Responsive Design</span><strong>✓</strong></div><div><span>Modern layouts optimized for different devices.</span><strong>✓</strong></div></div>
          <div class="w4u-bento-tags"><a href="/services/website4u/">Explore Website4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">03 · Search Engine Optimization</span>
          </div>
          <h3>Advanced SEO Strategies for Better Search Visibility.</h3>
          <p>Improve your website's organic search presence with professional SEO services, technical optimization, keyword research, and content strategies based on industry best practices.</p>
          <div class="w4u-bento-tags"><a href="/services/seo4u/">Explore SEO4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">04 · WhatsApp Business CRM</span>
          </div>
          <h3>Powerful WhatsApp Automation for Better Customer Engagement.</h3>
          <p>Manage customer conversations, automate supported messaging workflows, and organize sales activities with advanced WhatsApp Business CRM solutions.</p>
          <div class="w4u-bento-tags"><a href="/services/whatsapp4u/">Explore WhatsApp4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">05 · Social Media Optimization</span>
          </div>
          <h3>Professional Social Media Strategies for Stronger Branding.</h3>
          <p>Build a powerful social media presence with advanced profile optimization, engaging content strategies, and audience-focused social media solutions.</p>
          <div class="w4u-bento-tags"><a href="/services/smo4u/">Explore SMO4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-spot" style="grid-column:1 / -1">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">06 · Digital Marketing &amp; Automation</span>
          </div>
          <h3>Smarter Marketing Campaigns for Better Business Growth.</h3>
          <p>Reach relevant audiences, generate business enquiries, and improve customer engagement with professional digital marketing, lead generation, and marketing automation solutions.</p>
          <div class="w4u-bento-tags"><a href="/services/marketing4u/">Explore Marketing4U</a></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: How our services connect (.w4u-split--reverse)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · How Our Digital Solutions Work Together</span>
      <h2 class="section-title" id="split-scale-title">Every Customer Enquiry. <span class="text-gradient">One Powerful CRM Pipeline.</span></h2>
      <p class="section-copy">Build4U connects your website, WhatsApp conversations, and marketing channels with CRM4U. Customer enquiries are organized with available source information, assigned to your team, and managed through structured follow-up workflows.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Step 1: Website Enquiries</strong><p>Capture customer enquiries through professional website forms that match your existing design.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 2: WhatsApp Conversations</strong><p>Manage customer chats and supported WhatsApp Business Platform interactions through a shared workspace.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 3: Marketing Automation</strong><p>Connect consent-based email campaigns and supported marketing activities with CRM workflows.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Step 4: Centralized CRM Pipeline</strong><p>Organize customer leads, assign responsibilities, track follow-ups, and monitor sales opportunities.</p></div>
      </div>
      <a class="btn btn-secondary" href="/services/marketing4u/" style="margin-top:24px">Explore Marketing4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Developers reviewing a website on a large screen." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>One Connected Business Pipeline</strong><small>Website · WhatsApp · Marketing · CRM</small></div>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ==========================================================================
     SECTION 04: Development standards (.w4u-standards)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">04 · Our Professional Development Standards</span>
        <h2 class="section-title section-title--light" id="standards-title">Built for Better Performance, Security, <span class="w4u-cyan-grad">and Business Ownership.</span></h2>
      </div>
      <p class="section-copy">We follow modern development principles and industry best practices to create professional digital solutions focused on transparency, flexibility, and long-term business value.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · Complete Business Ownership</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Your Accounts. Your Data. Your Control.</h3>
        <p class="w4u-std-summary">Your domain, hosting, CRM accounts, payment credentials, and connected business platforms remain under your ownership.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your domain and hosting remain under your ownership.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>CRM accounts and payment credentials remain yours.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connected business platforms remain under your ownership.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · Flexible Development</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clean Code Without Vendor Lock-In.</h3>
        <p class="w4u-std-summary">We build maintainable solutions designed for future improvements, integrations, and developer handovers.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Maintainable code designed for future improvements.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Built for integrations and developer handovers.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>No vendor lock-in — clean code, open handover.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · Consent-Based Marketing</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Responsible Customer Communication.</h3>
        <p class="w4u-std-summary">We prioritize permission-based messaging, appropriate consent management, and responsible customer data handling.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Permission-based messaging only.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Appropriate consent management.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Responsible customer data handling.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">04 · Transparent Reporting</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clear Insights. Honest Performance Tracking.</h3>
        <p class="w4u-std-summary">Monitor relevant website, SEO, marketing, and CRM performance indicators without unrealistic ranking or growth promises.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website, SEO, marketing and CRM indicators.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Honest performance tracking.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>No unrealistic ranking or growth promises.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">05 · Lightweight Custom Solutions</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Powerful Features Without Unnecessary Complexity.</h3>
        <p class="w4u-std-summary">We develop purpose-built integrations and plugins that focus on essential functionality and efficient performance.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Purpose-built integrations and plugins.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Focus on essential functionality.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Efficient performance, no unnecessary complexity.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">06 · Professional Documentation</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clear Handover. Better Long-Term Control.</h3>
        <p class="w4u-std-summary">We provide relevant technical documentation and implementation details to help your team manage and maintain connected systems.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Relevant technical documentation.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Implementation details for your team.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Manage and maintain connected systems long-term.</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 05: What you own (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="own-bento" aria-labelledby="own-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">05 · Your Business. Your Digital Assets.</span>
        <h2 class="section-title" id="own-title">Complete Ownership. <span class="text-gradient">Better Control. Long-Term Flexibility.</span></h2>
      </div>
      <p class="section-copy">Your website, customer information, and connected business accounts should remain under your control. Build4U focuses on transparent ownership and documented digital solutions.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">Your Website</span>
          </div>
          <h3>Domain, Hosting &amp; Website Access</h3>
          <p>Maintain control of your domain, hosting, website files, and supported payment integrations.</p>
          <div class="w4u-bento-tags"><span>Website Ownership</span><span>Hosting Access</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">Your CRM Workspace</span>
          </div>
          <h3>Customer Data, Pipelines &amp; Automation</h3>
          <p>Manage your CRM account, customer records, team access, and configured sales workflows.</p>
          <div class="w4u-bento-tags"><span>CRM Access</span><span>Data Management</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">Your WhatsApp Channel</span>
          </div>
          <h3>Business Number &amp; Messaging Access</h3>
          <p>Maintain control of your WhatsApp Business Account, messaging number, and supported platform settings.</p>
          <div class="w4u-bento-tags"><span>WhatsApp Business API</span><span>Team Access</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">Your SEO Data</span>
          </div>
          <h3>Search Console &amp; Website Analytics</h3>
          <p>Access your Google Search Console and Google Analytics 4 accounts to review organic search and website performance.</p>
          <div class="w4u-bento-tags"><span>SEO Analytics</span><span>Search Performance</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">Your Social Media Presence</span>
          </div>
          <h3>Social Accounts, Branding &amp; Content</h3>
          <p>Maintain ownership of your business profiles, published content, and available creative assets.</p>
          <div class="w4u-bento-tags"><span>Social Profiles</span><span>Brand Assets</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">Your Marketing Workspace</span>
          </div>
          <h3>Campaigns, Contacts &amp; Automation</h3>
          <p>Manage your marketing accounts, consent-based contact lists, campaign assets, and supported automation workflows.</p>
          <div class="w4u-bento-tags"><span>Marketing Automation</span><span>Customer Data</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 06: FAQ & Final Launchpad CTA (#faq & #launch-cta)
     ========================================================================== -->
<section class="w4u-section w4u-pfaq" id="faq" aria-labelledby="faq-title">
  <div class="container w4u-pfaq-grid">
    <aside class="w4u-pfaq-aside reveal">
      <span class="eyebrow">06 · Frequently Asked Questions</span>
      <h2 class="section-title" id="faq-title">Answers to Your Most Important Questions About <span class="text-gradient">Build4U.</span></h2>
      <p class="section-copy">Learn more about our professional digital services, CRM integration, website development, and connected business solutions.</p>
      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>Build4U desk online</div>
        <strong>Need Help Choosing the Right Solution?</strong>
        <p>Tell us about your business requirements. We can help you understand suitable website, CRM, and marketing solutions.<br>Kanpur, Uttar Pradesh · <a href="mailto:support@build4u.in">support@build4u.in</a> · <a href="https://wa.me/917007607191">+91 70076 07191</a></p>
      </div>
      <div class="w4u-pfaq-actions">
        <a class="btn btn-primary" href="/contact/">Ask a Question <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-ghost" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </aside>
    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="abt-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">What is Build4U?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-1" aria-hidden="false">
          <div>
            <p>Build4U is a digital engineering and CRM integration service brand by ASRSBot Technology. We provide professional website development, CRM integration, SEO, social media optimization, WhatsApp CRM, and digital marketing solutions designed to help businesses connect customer enquiries and improve workflows.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Where is Build4U based?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Build4U is based in Kanpur, Uttar Pradesh. We provide digital solutions for businesses looking to improve their websites, customer management, online visibility, and business automation.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Who owns my website, CRM, and business data?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Your business accounts and digital assets remain under your ownership. We focus on transparent access, documented integrations, and solutions that give you control over your website, CRM, and connected platforms.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">What professional digital services does Build4U offer?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Build4U offers six connected services: Website4U for website development, SEO4U for search optimization, SMO4U for social media optimization, Marketing4U for digital marketing, WhatsApp4U for WhatsApp CRM, and CRM4U for CRM integration and automation.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">How can I get started with Build4U?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Contact our team with your business requirements, existing website details, and goals. We can review your needs and discuss suitable digital development, CRM integration, or marketing solutions.</p>
          </div>
        </div>
      </article>
    </div>
  </div>

  <div class="container w4u-launchpad-wrap reveal" id="launch-cta" style="--delay:80ms">
    <div class="w4u-launchpad">
      <div class="w4u-launchpad-copy">
        <span class="eyebrow eyebrow--light">Ready when you are</span>
        <h2>Let's build something that's <span class="text-gradient">truly yours.</span></h2>
        <p>Tell us where your enquiries get lost. We will show you how to bring them into one pipeline — owned by you, from day one.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="/contact/">Start my project <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
