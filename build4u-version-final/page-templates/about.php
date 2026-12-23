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
     HERO: About Build4U (.tech-hero)
     ========================================================================== -->
<section class="tech-hero" aria-labelledby="tech-title">
    <div class="container tech-hero-grid">
      <div class="tech-hero-copy">
        <span class="eyebrow eyebrow--light reveal">About Build4U</span>
        <h1 class="tech-title reveal" id="tech-title" style="--delay:60ms"><span>Your website, your CRM,</span><span>your data.</span><span class="gradient">Built to stay yours.</span></h1>
        <p class="reveal" style="--delay:120ms">Build4U is a CRM solution and digital engineering partner for Indian businesses. We connect your website, forms, WhatsApp chats and campaigns into one pipeline — so every enquiry becomes a lead with its source attached, and follow-up is tracked instead of remembered.</p>
        <div class="tech-hero-actions reveal" style="--delay:180ms"><a class="btn btn-primary" href="/contact/">Talk to us <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a></div>
        <ul class="tech-hero-points reveal" style="--delay:240ms">
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>100% client-owned — no vendor lock-in</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Six connected services, one pipeline</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Custom plugins. No plugin bloat.</li>
        </ul>
      </div>

      <div class="tech-stage reveal" id="dashboard" style="--delay:140ms" aria-label="Illustrative Build4U company console">
        <div class="tech-console">
          <div class="console-bar"><span></span><span></span><span></span><strong>Build4U · Company Console</strong><span class="console-live"><i></i>Client-owned · live</span></div>
          <div class="console-body">
            <div class="console-head"><strong>Company at a glance</strong><span>Illustrative data</span></div>
            <div class="console-metrics">
              <div class="console-metric"><span>Client ownership</span><strong>100%</strong><small>Accounts, data &amp; code</small></div>
              <div class="console-metric"><span>Connected services</span><strong>6</strong><small>One CRM4U pipeline</small></div>
              <div class="console-metric"><span>Vendor lock-in</span><strong>Zero</strong><small>No plugin bloat</small></div>
            </div>
            <div class="console-grid">
              <div class="console-panel">
                <div class="console-panel-head">Services connected <span>Live sample</span></div>
                <div class="console-chart"><svg viewBox="0 0 360 138" preserveAspectRatio="none" role="img" aria-label="Services connected">
                  <defs><linearGradient id="techChartGradient" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#0096C7"/><stop offset=".55" stop-color="#00D2FF"/><stop offset="1" stop-color="#00D2FF"/></linearGradient><linearGradient id="techAreaGradient" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#00D2FF" stop-opacity=".3"/><stop offset="1" stop-color="#00D2FF" stop-opacity="0"/></linearGradient></defs>
                  <path class="tech-chart-grid" d="M0 24H360M0 56H360M0 88H360M0 120H360"/>
                  <path class="tech-chart-area" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16V138H0Z" fill="url(#techAreaGradient)"/>
                  <path class="tech-chart-line" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16" stroke="url(#techChartGradient)"/>
                  <circle class="tech-chart-dot" cx="360" cy="16" r="5"/>
                </svg></div>
              </div>
              <div class="console-panel console-panel--list">
                <div class="console-panel-head">Connected features <span>Sample</span></div>
                <div class="console-list">
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-chart"/></svg></span><span class="console-list-copy"><strong>CRM4U Pipeline</strong>Every lead, one place</span><span class="console-list-time">now</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="console-list-copy"><strong>Website4U</strong>Forms that look like you</span><span class="console-list-time">2m</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="console-list-copy"><strong>WhatsApp4U</strong>Shared team inbox</span><span class="console-list-time">5m</span></div>
                </div>
                <div class="console-bars" style="margin-top:16px;height:64px"><span class="console-bar-item" style="height:38%;--bar-delay:.1s"></span><span class="console-bar-item" style="height:58%;--bar-delay:.2s"></span><span class="console-bar-item" style="height:46%;--bar-delay:.3s"></span><span class="console-bar-item" style="height:72%;--bar-delay:.4s"></span><span class="console-bar-item" style="height:62%;--bar-delay:.5s"></span><span class="console-bar-item" style="height:88%;--bar-delay:.6s"></span></div>
              </div>
            </div>
          </div>
        </div>
        <div class="tech-float tech-float--seo"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-users"/></svg>Based in Kanpur, India</div><div class="tech-float-value">ASRSBot Technology <small>parent</small></div><div class="tech-float-spark"><span style="height:28%"></span><span style="height:44%"></span><span style="height:36%"></span><span style="height:62%"></span><span style="height:54%"></span><span style="height:82%"></span><span style="height:100%"></span></div></div>
        <div class="tech-float tech-float--whatsapp"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-mail"/></svg>support@build4u.in</div><div class="tech-float-value">+91 70076 07191 <small>WhatsApp</small></div></div>
        <div class="tech-sample"><span></span>Illustrative Build4U sample · not actual business performance</div>
        <button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false"><svg aria-hidden="true"><use href="#i-pause"/></svg><span>Pause animation</span></button>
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
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-craft.jpg' ) ); ?>" width="960" height="720" alt="Web designers collaborating on a business website." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Connected Pipeline</strong><small>Capture · Owners · Follow-Ups</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · Who we are</span>
      <h2 class="section-title" id="split-craft-title">A digital engineering partner, not another <span class="text-gradient">template vendor.</span></h2>
      <p class="section-copy">Most businesses do not have a traffic problem. They have a follow-up problem — enquiries arrive on a website form, a WhatsApp chat and a campaign, and nobody can see the whole picture. Build4U fixes that at the source: we set up the CRM and connect every channel to it.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Forms that look like your website.</strong><p>Your own theme, fonts and buttons. Visitors never leave the page — the CRM receives the lead in the background.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Custom, not bloated.</strong><p>We develop our own small, purpose-built plugins for forms, payments and CRM sync. Rarely market plugins — they load twenty features when you need three.</p></div>
      </div>
      <a class="btn btn-secondary" href="/contact/" style="margin-top:24px">Start a conversation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: Six connected services (.w4u-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="stack-bento" aria-labelledby="bento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">02 · What we do</span>
        <h2 class="section-title" id="bento-title">Six services. <span class="text-gradient">One connected system.</span></h2>
      </div>
      <p class="section-copy">Each service works on its own — and together they feed a single CRM4U pipeline, so marketing is judged by deals, not traffic.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">01 · The core</span><span class="w4u-bento-pill">Connected</span>
          </div>
          <h3>CRM4U — the pipeline everything feeds</h3>
          <p>Connect your website and sales workflows with CRM4U: custom CRM integration, automated lead capture, API connections and sales automation.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Website CRM Integration</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:94%"></b></i><small>Connect native enquiry forms.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Centralized Lead Management</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:96%"></b></i><small>Organize customer information.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Sales Workflow Automation</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Assign owners and reminders.</small></div></div><div class="w4u-bento-tags"><span>WhatsApp CRM Integration</span><span>CRM Analytics &amp; Reporting</span><a href="/services/crm4u/">Explore CRM4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">02 · Websites</span>
          </div>
          <h3>Website4U</h3>
          <p>Professional, responsive and SEO-friendly websites with custom web development, modern design and powerful business websites.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Your own domain, hosting &amp; payment keys</span><strong>✓ Included</strong></div><div><span>Clean code any developer can read and extend</span><strong>✓</strong></div></div>
          <div class="w4u-bento-tags"><a href="/services/website4u/">Explore Website4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">03 · Search</span>
          </div>
          <h3>SEO4U</h3>
          <p>Improve organic search visibility with technical SEO, keyword research, on-page optimisation and professional SEO services.</p>
          <div class="w4u-bento-tags"><a href="/services/seo4u/">Explore SEO4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">04 · Conversations</span>
          </div>
          <h3>WhatsApp4U</h3>
          <p>Manage customer chats on the official WhatsApp Business API — advanced WhatsApp Business CRM, automated messaging, shared inboxes and sales management.</p>
          <div class="w4u-bento-tags"><a href="/services/whatsapp4u/">Explore WhatsApp4U</a></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">05 · Social</span>
          </div>
          <h3>SMO4U</h3>
          <p>Build a stronger social presence with professional social media optimisation, content planning, profile management and engagement strategies.</p>
          <div class="w4u-bento-tags"><a href="/services/smo4u/">Explore SMO4U</a></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: How it connects (.w4u-split--reverse)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · How it connects</span>
      <h2 class="section-title" id="split-scale-title">Every enquiry lands in <span class="text-gradient">one pipeline.</span></h2>
      <p class="section-copy">No matter where a lead starts, it arrives in CRM4U with its source attached — and follow-up is tracked, not remembered. Marketing4U closes the loop: consent-based email sequences sync clicks back to the CRM, so every campaign is judged by deals.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>01 · Website enquiry</strong><p>A form on your own website — your theme, your fonts, your buttons.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>02 · WhatsApp chat</strong><p>Shared team inbox on your verified number, with approved templates.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>03 · Campaign follow-up</strong><p>Consent-based email sequences that sync clicks back to the CRM.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>04 · One CRM4U pipeline</strong><p>Source-tagged leads, owners and reminders in a single view.</p></div>
      </div>
      <a class="btn btn-secondary" href="/services/marketing4u/" style="margin-top:24px">Explore Marketing4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Developers reviewing a website on a large screen." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>One Pipeline</strong><small>Website · WhatsApp · Email · CRM</small></div>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ==========================================================================
     SECTION 04: Craft & Standards (.w4u-standards)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">04 · Craft &amp; Standards</span>
        <h2 class="section-title section-title--light" id="standards-title">Built for better follow-up, connected data, <span class="w4u-cyan-grad">and client ownership.</span></h2>
      </div>
      <p class="section-copy">Principles we build on, every time — tap any card to see the standard.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · 100% Ownership</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Your accounts, your data</h3>
        <p class="w4u-std-summary">Your domain, hosting, payment keys, CRM account, WABA, Search Console and social handles — registered in your name.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your own domain, hosting &amp; payment gateway keys.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your own WABA, number &amp; Meta Business Manager.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your own Search Console &amp; GA4 accounts.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · No Vendor Lock-In</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clean code, open handover</h3>
        <p class="w4u-std-summary">Clean code any developer can read and extend. You are never locked to a page builder, a form vendor, or us.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Code built to be extended, not re-built.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Automations, reports &amp; exports documented.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Field mappings &amp; API documentation handed over.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · Consent-Aware</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Opt-in only, always</h3>
        <p class="w4u-std-summary">We never use purchased email lists or bought contacts. Segments are built from real opt-ins.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent-based lists with unsubscribe control.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Approved templates and consent-aware messaging.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Documented sequences, DNS &amp; guardrails.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">04 · Honest Reporting</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Transparent, not promised</h3>
        <p class="w4u-std-summary">SEO movement usually appears from six to twelve weeks and compounds after that. We commit to research, content and transparency.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>We explain every change we make.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Raw ranking &amp; traffic data exportable anytime.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>No guaranteed rankings — nobody controls search results.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">05 · Custom, Not Bloated</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Purpose-built plugins</h3>
        <p class="w4u-std-summary">Small purpose-built plugins load only what matters — faster pages, less attack surface, no twenty-feature plugins.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Forms, payments and CRM sync built in-house.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Payments connected directly — no WooCommerce store to maintain.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Visitors never leave the page to submit a form.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">06 · Documented Handover</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Your team can run it</h3>
        <p class="w4u-std-summary">Every engagement ends with documentation — so your team can run, extend and audit everything we build.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Template libraries &amp; routing rules documented.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content &amp; schema files handed over in full.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Duplicate handling &amp; error logs you control.</li>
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
        <span class="eyebrow">05 · What you own</span>
        <h2 class="section-title" id="own-title">When we hand over, <span class="text-gradient">it is yours.</span></h2>
      </div>
      <p class="section-copy">Every engagement ends with the same promise: the accounts, the data and the documentation live with you — not with us.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">Your website</span>
          </div>
          <h3>Domain, hosting &amp; payments</h3>
          <p>Your own domain, hosting &amp; payment gateway keys. Search Console &amp; analytics in your own name.</p>
          <div class="w4u-bento-tags"><span>301-safe URLs</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">Your CRM4U workspace</span>
          </div>
          <h3>Account, users &amp; pipelines</h3>
          <p>Your own account, users &amp; pipelines. Documented automations, reports &amp; exports.</p>
          <div class="w4u-bento-tags"><span>API documentation</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">Your WhatsApp channel</span>
          </div>
          <h3>WABA, number &amp; approvals</h3>
          <p>Your own WABA, number &amp; Meta Business Manager. Template approvals &amp; quality rating in your name.</p>
          <div class="w4u-bento-tags"><span>Agent roles</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-seo"/></svg></span>
            <span class="w4u-bento-kicker">Your search data</span>
          </div>
          <h3>Search Console &amp; GA4</h3>
          <p>Your own Search Console &amp; GA4 accounts. Raw ranking &amp; traffic data exportable anytime.</p>
          <div class="w4u-bento-tags"><span>Schema &amp; link map</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">Your social presence</span>
          </div>
          <h3>Handles, logins &amp; audience</h3>
          <p>Your own handles, logins &amp; audience data. Editable source brand templates &amp; calendars.</p>
          <div class="w4u-bento-tags"><span>Calendar approval</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">Your email programme</span>
          </div>
          <h3>ESP workspace &amp; lists</h3>
          <p>Your own ESP workspace, lists &amp; templates. Documented sequences, DNS &amp; guardrails.</p>
          <div class="w4u-bento-tags"><span>Consent control</span></div>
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
      <span class="eyebrow">06 · Questions</span>
      <h2 class="section-title" id="faq-title">Answers to the questions we hear <span class="text-gradient">most.</span></h2>
      <p class="section-copy">Something else on your mind? We answer every enquiry personally.</p>
      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>Build4U desk online</div>
        <strong>Kanpur · Uttar Pradesh</strong>
        <p>support@build4u.in · +91 70076 07191</p>
      </div>
      <div class="w4u-pfaq-actions">
        <a class="btn btn-primary" href="/contact/">Ask a question <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-ghost" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>WhatsApp us</a>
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
            <p>Build4U is a CRM solution and digital engineering partner for Indian businesses. We connect websites to CRMs and build websites, custom plugins, SEO, WhatsApp, social and email — so forms, chats and campaigns land in one pipeline.</p>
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
            <p>We are based in Kanpur, Uttar Pradesh, India (MIG-49, Barra-6, 208027), and we serve businesses across India. Reach us at support@build4u.in or +91 70076 07191.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Who owns my website, CRM and data?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>You do — 100%. Your domain, hosting and payment gateway keys, your CRM4U account and pipelines, your WhatsApp number and Meta Business Manager, your Search Console and GA4 accounts, your social handles and your email workspace are all registered in your name, with documentation handed over.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">What services do you offer?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Six connected services: CRM4U for CRM integration and automation, Website4U for websites, SEO4U for search visibility, WhatsApp4U for WhatsApp Business CRM and automation, SMO4U for social media, and Marketing4U for email and marketing automation.</p>
          </div>
        </div>
      </article>
      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="abt-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">How do I get started?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="abt-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Book a free digital presence assessment. We review your website, enquiries and search visibility, then tell you what to fix first — including when a smaller first step makes more sense. Message us on WhatsApp at +91 70076 07191 or email support@build4u.in.</p>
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
