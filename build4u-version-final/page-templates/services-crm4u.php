<?php
/**
 * Template Name: Build4U Service: CRM4U
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'services-crm4u' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-cursor" viewBox="0 0 24 24"><path d="m5 3 14 10-7 1-3 7L5 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="m8 5 11 7-11 7V5Z" fill="currentColor"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path d="M20.8 5.8a5.2 5.2 0 0 0-7.4 0L12 7.2l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 22l8.8-8.8a5.2 5.2 0 0 0 0-7.4Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-instagram" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></symbol>
  <symbol id="i-linkedin" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 10v7M7.5 7v.01M11.5 17v-7M11.5 13a3 3 0 0 1 6 0v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.2V9H7v4h3v8h4Z" fill="currentColor"/></symbol></defs></svg>
<!-- ==========================================================================
     HERO BANNER: CRM4U Hero & Live Pipeline Console (.tech-hero)
     ========================================================================== -->
<section class="tech-hero" aria-labelledby="tech-title">
    <div class="container tech-hero-grid">
      <div class="tech-hero-copy">
        <span class="eyebrow eyebrow--light reveal">PROFESSIONAL CRM INTEGRATION SERVICES</span>
        <h1 class="tech-title reveal" id="tech-title" style="--delay:60ms"><span>Powerful CRM Integration</span><span>for Smarter Business</span><span class="gradient">Growth.</span></h1>
        <p class="reveal" style="--delay:120ms">Connect your website, customer enquiries, WhatsApp conversations, and sales workflows with advanced CRM integration services. CRM4U helps businesses automate lead capture, organize sales pipelines, and simplify customer management.</p>
        <div class="tech-hero-actions reveal" style="--delay:180ms"><a class="btn btn-primary" href="#contact">Connect My CRM <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-outline-light" href="#connected">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div>
        <ul class="tech-hero-points reveal" style="--delay:240ms">
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Custom CRM API Integration</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Automated Lead Management</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Sales Pipeline Automation</li>
        </ul>
      </div>

      <div class="tech-stage reveal" id="dashboard" style="--delay:140ms" aria-label="Illustrative CRM pipeline console">
        <div class="tech-console">
          <div class="console-bar"><span></span><span></span><span></span><strong>CRM4U · Pipeline Console</strong><span class="console-live"><i></i>Zoho-powered · live</span></div>
          <div class="console-body">
            <div class="console-head"><strong>Pipeline command centre</strong><span>Illustrative data</span></div>
            <div class="console-metrics">
              <div class="console-metric"><span>Custom CRM API Integration</span><strong>✓ Built-in</strong><small>Connect compatible applications</small></div>
              <div class="console-metric"><span>Automated Lead Management</span><strong>✓ Built-in</strong><small>Capture enquiries automatically</small></div>
              <div class="console-metric"><span>Sales Pipeline Automation</span><strong>✓ Built-in</strong><small>Assign owners and reminders</small></div>
            </div>
            <div class="console-grid">
              <div class="console-panel">
                <div class="console-panel-head">Pipeline value growth <span>Live sample</span></div>
                <div class="console-chart"><svg viewBox="0 0 360 138" preserveAspectRatio="none" role="img" aria-label="Pipeline value growth">
                  <defs><linearGradient id="crmChartGradient" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#4F46E5"/><stop offset=".55" stop-color="#6366F1"/><stop offset="1" stop-color="#22D3EE"/></linearGradient><linearGradient id="crmAreaGradient" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#6366F1" stop-opacity=".3"/><stop offset="1" stop-color="#6366F1" stop-opacity="0"/></linearGradient></defs>
                  <path class="tech-chart-grid" d="M0 24H360M0 56H360M0 88H360M0 120H360"/>
                  <path class="tech-chart-area" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16V138H0Z" fill="url(#crmAreaGradient)"/>
                  <path class="tech-chart-line" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16" stroke="url(#crmChartGradient)"/>
                  <circle class="tech-chart-dot" cx="360" cy="16" r="5"/>
                </svg></div>
              </div>
              <div class="console-panel console-panel--list">
                <div class="console-panel-head">Connected features <span>Sample</span></div>
                <div class="console-list">
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-code"/></svg></span><span class="console-list-copy"><strong>Custom CRM API Integration</strong>Connect compatible applications</span><span class="console-list-time">now</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-users"/></svg></span><span class="console-list-copy"><strong>Centralized Lead Management</strong>Organize customer information</span><span class="console-list-time">2m</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span><span class="console-list-copy"><strong>Sales Workflow Automation</strong>Assign owners and reminders</span><span class="console-list-time">5m</span></div>
                </div>
                <div class="console-bars" style="margin-top:16px;height:64px"><span class="console-bar-item" style="height:38%;--bar-delay:.1s"></span><span class="console-bar-item" style="height:58%;--bar-delay:.2s"></span><span class="console-bar-item" style="height:46%;--bar-delay:.3s"></span><span class="console-bar-item" style="height:72%;--bar-delay:.4s"></span><span class="console-bar-item" style="height:62%;--bar-delay:.5s"></span><span class="console-bar-item" style="height:88%;--bar-delay:.6s"></span></div>
              </div>
            </div>
          </div>
        </div>
        <div class="tech-float tech-float--seo"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-users"/></svg>Custom CRM API Integration</div><div class="tech-float-value">✓ Included <small>built-in</small></div><div class="tech-float-spark"><span style="height:28%"></span><span style="height:44%"></span><span style="height:36%"></span><span style="height:62%"></span><span style="height:54%"></span><span style="height:82%"></span><span style="height:100%"></span></div></div>
        <div class="tech-float tech-float--whatsapp"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-chart"/></svg>Automated Lead Management</div><div class="tech-float-value">✓ Included <small>built-in</small></div></div>
        <div class="tech-sample"><span></span>Illustrative CRM4U sample · not actual business performance</div>
        <button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false"><svg aria-hidden="true"><use href="#i-pause"/></svg><span>Pause animation</span></button>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 01: CRM INTEGRATION FOR MODERN BUSINESSES — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-craft.svg' ) ); ?>" width="960" height="720" alt="Team reviewing customer enquiries and sales pipeline data." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Connected Pipeline</strong><small>Capture · Owners · Follow-Ups</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · CRM INTEGRATION FOR MODERN BUSINESSES</span>
      <h2 class="section-title" id="split-craft-title">Keep every customer enquiry <span class="text-gradient">connected to your sales pipeline.</span></h2>
      <p class="section-copy">The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Centralized Lead Management</strong><p>Capture website enquiries and supported communication leads directly in your CRM with relevant customer information.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Automated Sales Follow-Ups</strong><p>Assign lead owners, create reminders, and organize customer interactions through configurable CRM workflows.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Explore CRM Services <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Integration pipeline:&lt;/strong&gt; Our process combines CRM planning, API integration, automation, and testing.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">02 · OUR PROFESSIONAL CRM IMPLEMENTATION PROCESS</span>
      <h2 class="section-title" id="connected-title">From website enquiries to <span class="text-gradient">advanced CRM automation workflows.</span></h2>
      <p class="section-copy">Our process combines CRM planning, API integration, automation, and testing.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step CRM4U process: 01 Business Discovery leads to 02 CRM Planning, then 03 API Integration, then 04 Workflow Automation, then 05A Integration Testing and 05B CRM Optimization">
          <defs>
            <linearGradient id="crmFcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#4F46E5"/>
              <stop offset="100%" stop-color="#6366F1"/>
            </linearGradient>
            <linearGradient id="crmFcDiamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#4F46E5"/>
              <stop offset="100%" stop-color="#312E81"/>
            </linearGradient>
            <filter id="w4uFcOrbGlow" x="-200%" y="-200%" width="500%" height="500%">
              <feGaussianBlur stdDeviation="3.5" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="w4uFcHaloBlur" x="-25%" y="-25%" width="150%" height="150%"><feGaussianBlur stdDeviation="12"/></filter>
          </defs>

          <g class="w4u-fc-connectors" aria-hidden="true">
            <!-- Arrow: Plan -->
            <g class="w4u-fc-edge" data-fc-edge="0">
              <rect class="w4u-fc-edge-pill" x="225" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="253" y="191.5" text-anchor="middle">Plan</text>
              <path class="w4u-fc-wire-base" d="M 222 210 H 274"/>
              <path id="w4u-fc-wire-1" class="w4u-fc-wire-glow" d="M 222 210 H 274" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="272,204.5 283,210 272,215.5"/>
            </g>

            <!-- Arrow: Integrate -->
            <g class="w4u-fc-edge" data-fc-edge="1">
              <rect class="w4u-fc-edge-pill" x="493" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="521" y="191.5" text-anchor="middle">Integrate</text>
              <path class="w4u-fc-wire-base" d="M 490 210 H 542"/>
              <path id="w4u-fc-wire-2" class="w4u-fc-wire-glow" d="M 490 210 H 542" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="540,204.5 551,210 540,215.5"/>
            </g>

            <!-- Arrow: Automate -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">Automate</text>
              <path class="w4u-fc-wire-base" d="M 758 210 H 810"/>
              <path id="w4u-fc-wire-3" class="w4u-fc-wire-glow" d="M 758 210 H 810" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="808,204.5 819,210 808,215.5"/>
            </g>

            <!-- Decision Diamond & Orthogonal Fork -->
            <g class="w4u-fc-edge" data-fc-edge="3">
              <path class="w4u-fc-wire-base" d="M 1026 210 H 1060 V 118 Q 1060 104 1074 104 H 1090"/>
              <path class="w4u-fc-wire-base" d="M 1026 210 H 1060 V 302 Q 1060 316 1074 316 H 1090"/>
              <path id="w4u-fc-wire-4a" class="w4u-fc-wire-glow" d="M 1026 210 H 1060 V 118 Q 1060 104 1074 104 H 1090" opacity="0"/>
              <path id="w4u-fc-wire-4b" class="w4u-fc-wire-glow" d="M 1026 210 H 1060 V 302 Q 1060 316 1074 316 H 1090" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="1088,98.5 1099,104 1088,109.5"/>
              <polygon class="w4u-fc-arrow" points="1088,310.5 1099,316 1088,321.5"/>
            </g>

            <g id="w4uFcPacketA" class="w4u-fc-packet-group" opacity="0" transform="translate(222,210)">
              <circle r="9" fill="#6366F1" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>
            <g id="w4uFcPacketB" class="w4u-fc-packet-group" opacity="0" transform="translate(1026,210)">
              <circle r="9" fill="#6366F1" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>

            <g class="w4u-fc-diamond">
              <rect x="1044" y="194" width="32" height="32" rx="7" transform="rotate(45 1060 210)" fill="url(#crmFcDiamondGrad)"/>
              <use href="#i-bolt" x="1051" y="201" width="18" height="18" class="w4u-fc-diamond-ico"/>
            </g>
          </g>

          <!-- STAGE 01: DISCOVERY -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Business Discovery:&lt;/strong&gt; Understand your enquiry sources, sales stages, and CRM requirements." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <rect x="34" y="114" width="126" height="22" rx="11" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="97" y="128.5" text-anchor="middle">01 · DISCOVERY</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#EEF2FF"/>
            <use href="#i-search" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Discovery</text>
            <text class="w4u-fc-desc" x="34" y="240">Understand your enquiry</text>
            <text class="w4u-fc-desc" x="34" y="254">sources, sales stages,</text>
            <text class="w4u-fc-desc" x="34" y="268">and CRM requirements.</text>
            
            <rect x="34" y="296" width="170" height="26" rx="8" fill="#F4F8FD"/>
            <text class="w4u-fc-tag" x="44" y="313">✓ Discovery</text>
            
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: PLAN -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · CRM Planning:&lt;/strong&gt; Define customer fields, lead ownership, pipeline stages, and automation rules." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <rect x="302" y="114" width="89" height="22" rx="11" fill="#ECFEFF"/>
            <text class="w4u-fc-badge w4u-fc-badge--cyan" x="346" y="128.5" text-anchor="middle">02 · PLAN</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#ECFEFF"/>
            <use href="#i-layers" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Plan</text>
            <text class="w4u-fc-desc" x="302" y="240">Define customer fields, lead</text>
            <text class="w4u-fc-desc" x="302" y="254">ownership, pipeline stages,</text>
            <text class="w4u-fc-desc" x="302" y="268">and automation rules.</text>
            
            <rect x="302" y="296" width="170" height="26" rx="8" fill="#F4F8FD"/>
            <text class="w4u-fc-tag" x="312" y="313">✓ Plan</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: INTEGRATE -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · API Integration:&lt;/strong&gt; Connect website forms and supported applications through compatible CRM APIs." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <rect x="570" y="114" width="126" height="22" rx="11" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="633" y="128.5" text-anchor="middle">03 · INTEGRATE</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#EEF2FF"/>
            <use href="#i-code" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Integrate</text>
            <text class="w4u-fc-desc" x="570" y="240">Connect website forms</text>
            <text class="w4u-fc-desc" x="570" y="254">and supported applications</text>
            <text class="w4u-fc-desc" x="570" y="268">through compatible CRM APIs.</text>
            
            <rect x="570" y="296" width="170" height="26" rx="8" fill="#F4F8FD"/>
            <text class="w4u-fc-tag" x="580" y="313">✓ Integrate</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: AUTOMATE -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Workflow Automation:&lt;/strong&gt; Configure lead routing, follow-up reminders, and sales activity tracking." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <rect x="838" y="114" width="118" height="22" rx="11" fill="#ECFEFF"/>
            <text class="w4u-fc-badge w4u-fc-badge--deep" x="897" y="128.5" text-anchor="middle">04 · AUTOMATE</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#ECFEFF"/>
            <use href="#i-bolt" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">Automate</text>
            <text class="w4u-fc-desc" x="838" y="240">Configure lead routing,</text>
            <text class="w4u-fc-desc" x="838" y="254">follow-up reminders, and</text>
            <text class="w4u-fc-desc" x="838" y="268">sales activity tracking.</text>
            
            <rect x="838" y="296" width="170" height="26" rx="8" fill="#E7F7EF"/>
            <text class="w4u-fc-tag w4u-fc-tag--green" x="848" y="313">✓ Automate</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Integration Testing:&lt;/strong&gt; Validate submissions, field mapping, duplicate handling, and error scenarios." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="248" height="132" rx="20"/>
            <rect x="1118" y="53" width="96" height="20" rx="10" fill="#E7F7EF"/>
            <text class="w4u-fc-badge w4u-fc-badge--green" x="1166" y="66.5" text-anchor="middle">05A · TEST</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-check" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Test</text>
            <text class="w4u-fc-desc" x="1172" y="118">Validate submissions, field</text>
            <text class="w4u-fc-desc" x="1172" y="131">mapping, duplicate handling,</text>
            <text class="w4u-fc-desc" x="1172" y="144">and error scenarios.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · CRM Optimization:&lt;/strong&gt; Review lead management performance and improve workflows." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="248" height="132" rx="20"/>
            <rect x="1118" y="265" width="126" height="20" rx="10" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="1181" y="278.5" text-anchor="middle">05B · OPTIMIZE</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#EEF2FF"/>
            <use href="#i-cursor" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Optimize</text>
            <text class="w4u-fc-desc" x="1172" y="330">Review lead</text>
            <text class="w4u-fc-desc" x="1172" y="343">management performance</text>
            <text class="w4u-fc-desc" x="1172" y="356">and improve workflows.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step CRM4U integration process">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Business Discovery:&lt;/strong&gt; Understand your enquiry sources, sales stages, and CRM requirements.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--blue">01 · DISCOVERY</span>
            <span class="w4u-mfc-check">✓ Discovery</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <div><strong>Discovery</strong><small>Understand your enquiry sources, sales stages, and CRM requirements.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Plan</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · CRM Planning:&lt;/strong&gt; Define customer fields, lead ownership, pipeline stages, and automation rules.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--cyan">02 · PLAN</span>
            <span class="w4u-mfc-check">✓ Plan</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <div><strong>Plan</strong><small>Define customer fields, lead ownership, pipeline stages, and automation rules.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Integrate</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · API Integration:&lt;/strong&gt; Connect website forms and supported applications through compatible CRM APIs.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--blue">03 · INTEGRATE</span>
            <span class="w4u-mfc-check">✓ Integrate</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-code"/></svg></span>
            <div><strong>Integrate</strong><small>Connect website forms and supported applications through compatible CRM APIs.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Automate</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Workflow Automation:&lt;/strong&gt; Configure lead routing, follow-up reminders, and sales activity tracking.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--deep">04 · AUTOMATE</span>
            <span class="w4u-mfc-check w4u-mfc-check--green">✓ Automate</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <div><strong>Automate</strong><small>Configure lead routing, follow-up reminders, and sales activity tracking.</small></div>
          </div>
        </div>

        <div class="w4u-mfc-fork" aria-hidden="true">
          <span class="w4u-mfc-stem"></span>
          <div class="w4u-mfc-hub">
            <span class="w4u-mfc-diamond"><svg><use href="#i-bolt"/></svg></span>
            <span class="w4u-mfc-label">Final stages</span>
          </div>
          <svg class="w4u-mfc-strands" viewBox="0 0 360 58" fill="none">
            <defs>
              <linearGradient id="crmMfcStrandL" x1="180" y1="0" x2="87" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#4F46E5"/><stop offset="100%" stop-color="#6366F1"/>
              </linearGradient>
              <linearGradient id="crmMfcStrandR" x1="180" y1="0" x2="273" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#4F46E5"/><stop offset="100%" stop-color="#312E81"/>
              </linearGradient>
            </defs>
            <path d="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49" stroke="url(#crmMfcStrandL)" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49" stroke="url(#crmMfcStrandR)" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="180" cy="14" r="3.2" fill="#4F46E5"/>
            <polygon points="81.5,47 87,56 92.5,47" fill="#6366F1"/>
            <polygon points="267.5,47 273,56 278.5,47" fill="#312E81"/>
            <circle r="3.8" fill="#6366F1"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49"/></circle>
            <circle r="3.8" fill="#312E81"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49"/></circle>
          </svg>
        </div>

        <div class="w4u-mfc-branches">
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Integration Testing:&lt;/strong&gt; Validate submissions, field mapping, duplicate handling, and error scenarios.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-top"><span class="w4u-mfc-pill w4u-mfc-pill--green">05A · TEST</span></div>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Test</strong><small>Validate submissions, field mapping, duplicate handling, and error scenarios.</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · CRM Optimization:&lt;/strong&gt; Review lead management performance and improve workflows.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-top"><span class="w4u-mfc-pill w4u-mfc-pill--blue">05B · OPTIMIZE</span></div>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-cursor"/></svg></span>
              <div><strong>Optimize</strong><small>Review lead management performance and improve workflows.</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Integration pipeline:</strong> Our process combines CRM planning, API integration, automation, and testing.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: ADVANCED WEBSITE-TO-CRM INTEGRATION — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · ADVANCED WEBSITE-TO-CRM INTEGRATION</span>
      <h2 class="section-title" id="split-scale-title">Your website design stays yours. <span class="text-gradient">Your CRM works behind it.</span></h2>
      <p class="section-copy">CRM4U connects your existing website with compatible CRM systems without redirecting visitors to external CRM-branded forms. Your website maintains its professional design while enquiries flow into your sales pipeline.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Native Website Forms</strong><p>Keep your existing website's layout, branding, fonts, and form experience while connecting customer enquiries to your CRM.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Secure CRM API Connections</strong><p>Transfer validated customer information through compatible APIs with appropriate authentication and data-handling practices.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Explore CRM Integration <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-scale.svg' ) ); ?>" width="960" height="720" alt="Developers reviewing a website-to-CRM integration." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Native Integration</strong><small>Forms · APIs · Security</small></div>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ==========================================================================
     SECTION 04: System Bento Matrix — 5-Card Bento Grid #1 (#stack-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="stack-bento" aria-labelledby="bento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">04 · ADVANCED CRM INTEGRATION &amp; AUTOMATION</span>
        <h2 class="section-title" id="bento-title">Five powerful features. <span class="text-gradient">One connected sales management system.</span></h2>
      </div>
      <p class="section-copy">Organize customer enquiries and sales activities through professional CRM integration.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">01 · Connected Feature</span><span class="w4u-bento-pill">Connected</span>
          </div>
          <h3>Website CRM Integration</h3>
          <p>Connect native enquiry forms directly with compatible CRM platforms.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Website CRM Integration</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:94%"></b></i><small>Connect native enquiry forms.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Centralized Lead Management</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:96%"></b></i><small>Organize customer information.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Sales Workflow Automation</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Assign owners and reminders.</small></div></div><div class="w4u-bento-tags"><span>WhatsApp CRM Integration</span><span>CRM Analytics &amp; Reporting</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">02 · Connected Feature</span>
          </div>
          <h3>Centralized Lead Management</h3>
          <p>Organize customer information, enquiry history, and sales opportunities.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Centralized Lead Management</span><strong>✓ Included</strong></div><div><span>Organize customer information, enquiry history, and sales opportunities.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <span class="w4u-bento-kicker">03 · Connected Feature</span>
          </div>
          <h3>Sales Workflow Automation</h3>
          <p>Configure lead assignments, reminders, and supported follow-up processes.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Sales Workflow Automation</span><strong>✓ Included</strong></div><div><span>Configure lead assignments, reminders, and supported follow-up processes.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <span class="w4u-bento-kicker">04 · Connected Feature</span>
          </div>
          <h3>WhatsApp CRM Integration</h3>
          <p>Connect supported WhatsApp enquiries with customer records and sales workflows.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>WhatsApp CRM Integration</span><strong>✓ Included</strong></div><div><span>Connect supported WhatsApp enquiries with customer records and sales workflows.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">05 · Connected Feature</span>
          </div>
          <h3>CRM Analytics &amp; Reporting</h3>
          <p>Monitor lead sources, pipeline activities, and conversion opportunities.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>website_crm_integration: true</code><code>centralized_lead_management: true</code><code>sales_workflow_automation: true</code><code>crm_analytics_reporting: true</code></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 05: Case Studies & Deployments — 10-Card Infinite 3D Cover Flow (#case-studies)
     ========================================================================== -->
<section class="w4u-section w4u-cases" id="case-studies" aria-labelledby="cases-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">05 · Case Studies &amp; Deployments</span>
        <h2 class="section-title" id="cases-title">Professional CRM Integration Solutions <span class="text-gradient">Powerful CRM connections for better business operations.</span></h2>
      </div>
      <p class="section-copy">Connect important customer touchpoints with your CRM.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-1.svg' ) ); ?>" width="800" height="500" alt="Website-to-CRM Integration case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">PROFESSIONAL CRM INTEGRATION SOLUTIONS</span>
          <h3>Website-to-CRM Integration</h3>
          <p>Automatically capture website enquiries and relevant source information through secure CRM API connections.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Automatically capture website enquiries and relevant source information through secure CRM API connections.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-2.svg' ) ); ?>" width="800" height="500" alt="WhatsApp CRM Integration case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">PROFESSIONAL CRM INTEGRATION SOLUTIONS</span>
          <h3>WhatsApp CRM Integration</h3>
          <p>Connect supported WhatsApp Business Platform interactions with CRM contacts, enquiries, and follow-up activities.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Connect supported WhatsApp Business Platform interactions with CRM contacts, enquiries, and follow-up activities.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-3.svg' ) ); ?>" width="800" height="500" alt="Sales Pipeline Automation case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">PROFESSIONAL CRM INTEGRATION SOLUTIONS</span>
          <h3>Sales Pipeline Automation</h3>
          <p>Organize leads, quotations, sales stages, ownership, and customer follow-ups through configurable CRM workflows.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Organize leads, quotations, sales stages, ownership, and customer follow-ups through configurable CRM workflows.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Custom CRM API Integration case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">CRM API INTEGRATION &amp; WORKFLOW AUTOMATION</span>
          <h3>Custom CRM API Integration</h3>
          <p>Connect compatible CRM platforms with websites and supported business applications.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Connect compatible CRM platforms with websites and supported business applications.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Automated Lead Routing case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">CRM API INTEGRATION &amp; WORKFLOW AUTOMATION</span>
          <h3>Automated Lead Routing</h3>
          <p>Assign customer enquiries using configured rules, sales stages, and team responsibilities.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Assign customer enquiries using configured rules, sales stages, and team responsibilities.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Lead Source Tracking case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">CRM API INTEGRATION &amp; WORKFLOW AUTOMATION</span>
          <h3>Lead Source Tracking</h3>
          <p>Capture available page URLs, campaign parameters, and enquiry details for reporting.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Capture available page URLs, campaign parameters, and enquiry details for reporting.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Professional CRM integration designed for smarter business operations case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">WHY CHOOSE CRM4U</span>
          <h3>Professional CRM integration designed for smarter business operations.</h3>
          <p>CRM4U focuses on native website experiences, secure API connections, and practical sales automation to simplify customer relationship management.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> CRM4U focuses on native website experiences, secure API connections, and practical sales automation to simplify customer relationship management.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Website Design Stays Yours case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">WHY CHOOSE CRM4U</span>
          <h3>Website Design Stays Yours</h3>
          <p>Preserve your existing website appearance while connecting forms directly to your CRM.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Preserve your existing website appearance while connecting forms directly to your CRM.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">09 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-9.svg' ) ); ?>" width="800" height="500" alt="Advanced Lead Automation case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">WHY CHOOSE CRM4U</span>
          <h3>Advanced Lead Automation</h3>
          <p>Organize customer enquiries, lead assignments, and follow-up activities.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Organize customer enquiries, lead assignments, and follow-up activities.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">10 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-10.svg' ) ); ?>" width="800" height="500" alt="Connected CRM Insights case visual" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">WHY CHOOSE CRM4U</span>
          <h3>Connected CRM Insights</h3>
          <p>Monitor lead sources, sales pipeline performance, and customer interactions.</p>
          <div class="w4u-case-tags">
            <span>Custom CRM API Integration</span>
            <span>Automated Lead Management</span>
            <span>Sales Pipeline Automation</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The best CRM workflows bring customer information, lead ownership, and follow-up activities into one organized system. CRM4U connects your website directly with compatible CRM platforms to simplify sales management.<br><strong>Solution:</strong> Monitor lead sources, sales pipeline performance, and customer interactions.</p>
          </div>
        </div>
      </article>
    </div>

    <div class="w4u-cf-bar" data-cf-bar="cases" aria-label="Case studies slider controls">
      <div class="w4u-cf-controls">
        <button class="w4u-cf-nav" type="button" data-cf-prev aria-label="Previous case study"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
        <span class="w4u-cf-count" data-cf-count>01 / 10</span>
        <div class="w4u-cf-dots" data-cf-dots></div>
        <button class="w4u-cf-nav w4u-cf-nav--next" type="button" data-cf-next aria-label="Next case study"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
      </div>
      <span class="w4u-cf-swipe" aria-hidden="true"><i></i>Drag, swipe or click any side card to browse all 10 deployments</span>
    </div>

    <div class="w4u-cases-footer reveal" style="--delay:120ms">
      <a class="btn btn-primary" href="#contact">Explore CRM Services <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 06: Craft & Standards (#device-lab)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">06 · Craft &amp; Standards</span>
        <h2 class="section-title section-title--light" id="standards-title">Built for better lead tracking, connected data, <span class="w4u-cyan-grad">and sales efficiency.</span></h2>
      </div>
      <p class="section-copy">Improve customer management through secure connections and structured workflows.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · CRM API INTEGRATION</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Custom CRM API Integration</h3>
        <p class="w4u-std-summary">Connect compatible CRM platforms with websites and supported business applications.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connect native enquiry forms directly with compatible CRM platforms.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Organize customer information, enquiry history, and sales opportunities.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Configure lead assignments, reminders, and supported follow-up processes.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · AUTOMATED LEAD ROUTING</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Automated Lead Routing</h3>
        <p class="w4u-std-summary">Assign customer enquiries using configured rules, sales stages, and team responsibilities.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connect native enquiry forms directly with compatible CRM platforms.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Organize customer information, enquiry history, and sales opportunities.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Configure lead assignments, reminders, and supported follow-up processes.</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · LEAD SOURCE TRACKING</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Lead Source Tracking</h3>
        <p class="w4u-std-summary">Capture available page URLs, campaign parameters, and enquiry details for reporting.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connect native enquiry forms directly with compatible CRM platforms.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Organize customer information, enquiry history, and sales opportunities.</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Configure lead assignments, reminders, and supported follow-up processes.</li>
        </ul>
      </article>

    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 07: Architecture & Handover Bento — Bento Grid #2 with Live SVG Blueprint (#handover-bento)
     ========================================================================== -->
<section class="w4u-section w4u-hbento" id="handover-bento" aria-labelledby="hbento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">07 · Why Choose CRM4U</span>
        <h2 class="section-title" id="hbento-title">Build a connected sales system <span class="text-gradient">with advanced CRM integration.</span></h2>
      </div>
      <p class="section-copy">Professional CRM integration helps centralize customer information and reduce repetitive work.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">01 · Full Ownership</span>
          </div>
          <h3>CRM Integration That Supports Business Growth</h3>
          <p>Connect your website, enquiries, and sales activities through one organized CRM workflow.</p>
          <div class="w4u-hbento-metrics" aria-hidden="true">
            <div><strong>100%</strong><span>Client-Owned CRM</span></div><div><strong>Zoho</strong><span>Powered Platform</span></div><div><strong>Zero</strong><span>Lock-In</span></div>
          </div>
          <ul class="w4u-hbento-checks">
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your own Zoho account, users &amp; pipelines</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Documented automations, reports &amp; exports</li>
          </ul>
        </div>
      </article>

      <!-- Row 1, Right: Bespoke Architectural Graphic Illustration Card -->
      <article class="w4u-bento-card w4u-hbento-graphic w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner w4u-hbento-graphic-inner">
          <div class="w4u-hbento-ghead">
            <span class="w4u-hbento-gbadge"><i></i>Live Architecture Blueprint</span>
            <span class="w4u-hbento-gmeta">All Sources → CRM4U Pipeline Core → Deal Board &amp; Nurture</span>
          </div>
          <div class="w4u-hbento-art">
            <svg viewBox="-12 -6 704 348" role="img" aria-label="CRM4U architecture showing a mini pipeline board connected through the CRM4U Pipeline Core to the Deal Board, Team Task Desk and Marketing4U Nurture Sync">
              <defs>
                <linearGradient id="crmHbCore" x1="278" y1="110" x2="394" y2="226" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#818CF8"/><stop offset="100%" stop-color="#312E81"/>
                </linearGradient>
                <linearGradient id="crmHbWireIn" x1="206" y1="168" x2="278" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#C7D2FE" stop-opacity=".55"/><stop offset="100%" stop-color="#6366F1"/>
                </linearGradient>
                <linearGradient id="crmHbWireOut" x1="394" y1="168" x2="460" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#6366F1"/><stop offset="100%" stop-color="#22D3EE"/>
                </linearGradient>
                <radialGradient id="crmHbHalo" cx="336" cy="168" r="112" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#6366F1" stop-opacity=".32"/><stop offset="100%" stop-color="#6366F1" stop-opacity="0"/>
                </radialGradient>
              </defs>

              <g opacity=".08" stroke="#7DD3FC" stroke-width="1">
                <path d="M22 84H658M22 168H658M22 252H658"/>
                <path d="M206 28V308M336 28V308M460 28V308"/>
              </g>
              <circle cx="336" cy="168" r="110" fill="url(#crmHbHalo)"/>

              <g fill="none" stroke-linecap="round">
                <path d="M 206 168 H 278" stroke="#183B63" stroke-width="4"/>
                <path id="crmHbWireIn-path" d="M 206 168 H 278" stroke="url(#crmHbWireIn)" stroke-width="2.4"/>
                <path d="M 394 150 C 426 150, 428 75, 460 75" stroke="#183B63" stroke-width="4"/>
                <path id="crmHbWireOut-top" d="M 394 150 C 426 150, 428 75, 460 75" stroke="url(#crmHbWireOut)" stroke-width="2.3"/>
                <path d="M 394 168 H 460" stroke="#183B63" stroke-width="4"/>
                <path id="crmHbWireOut-mid" d="M 394 168 H 460" stroke="url(#crmHbWireOut)" stroke-width="2.4"/>
                <path d="M 394 186 C 426 186, 428 261, 460 261" stroke="#183B63" stroke-width="4"/>
                <path id="crmHbWireOut-bot" d="M 394 186 C 426 186, 428 261, 460 261" stroke="url(#crmHbWireOut)" stroke-width="2.3"/>
              </g>

              <circle r="4.2" fill="#C7D2FE"><animateMotion dur="1.9s" repeatCount="indefinite" path="M 206 168 H 278"/></circle>
              <circle r="4" fill="#C7D2FE"><animateMotion dur="2.2s" begin="0.15s" repeatCount="indefinite" path="M 394 150 C 426 150, 428 75, 460 75"/></circle>
              <circle r="4" fill="#22D3EE"><animateMotion dur="2.0s" begin="0.55s" repeatCount="indefinite" path="M 394 168 H 460"/></circle>
              <circle r="4" fill="#22D3EE"><animateMotion dur="2.3s" begin="0.95s" repeatCount="indefinite" path="M 394 186 C 426 186, 428 261, 460 261"/></circle>

              <!-- Left Zone: Mini Pipeline Board -->
              <g>
                <rect x="22" y="46" width="184" height="244" rx="20" fill="#151038"/>
                <rect x="22" y="46" width="184" height="32" rx="20" fill="#4F46E5"/>
                <rect x="22" y="62" width="184" height="16" fill="#4F46E5"/>
                <circle cx="40" cy="62" r="9" fill="#FFFFFF" opacity=".22"/>
                <rect x="55" y="56" width="74" height="12" rx="6" fill="#FFFFFF" opacity=".9"/>
                <text x="113" y="104" text-anchor="middle" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="9" font-weight="700">PIPELINE · THIS WEEK</text>
                <rect x="36" y="118" width="52" height="14" rx="7" fill="#6366F1"/>
                <rect x="96" y="118" width="52" height="14" rx="7" fill="#22D3EE"/>
                <rect x="156" y="118" width="34" height="14" rx="7" fill="#059669"/>
                <rect x="36" y="142" width="52" height="56" rx="10" fill="#1E1B4B"/>
                <rect x="46" y="152" width="32" height="7" rx="3.5" fill="#818CF8"/>
                <rect x="46" y="166" width="24" height="6" rx="3" fill="#4338CA"/>
                <rect x="96" y="142" width="52" height="56" rx="10" fill="#1E1B4B"/>
                <rect x="106" y="152" width="32" height="7" rx="3.5" fill="#22D3EE"/>
                <rect x="106" y="166" width="24" height="6" rx="3" fill="#0E7490"/>
                <rect x="156" y="142" width="34" height="56" rx="10" fill="#1E1B4B"/>
                <rect x="164" y="152" width="18" height="7" rx="3.5" fill="#34D399"/>
                <rect x="36" y="208" width="52" height="56" rx="10" fill="#1E1B4B"/>
                <rect x="46" y="218" width="32" height="7" rx="3.5" fill="#818CF8"/>
                <rect x="46" y="232" width="24" height="6" rx="3" fill="#4338CA"/>
                <rect x="96" y="208" width="52" height="56" rx="10" fill="#1E1B4B"/>
                <rect x="106" y="218" width="32" height="7" rx="3.5" fill="#22D3EE"/>
                <rect x="106" y="232" width="24" height="6" rx="3" fill="#0E7490"/>
                <rect x="36" y="276" width="154" height="12" rx="6" fill="#2B2770"/>
                <text x="113" y="322" text-anchor="middle" fill="#C7D2FE" font-family="Inter,sans-serif" font-size="9" font-weight="700">96.2% follow-ups on time</text>
                <circle cx="206" cy="168" r="5" fill="#0B1F3A"/>
                <circle cx="206" cy="168" r="3.2" fill="#6366F1"/>
              </g>

              <!-- Center Zone: Routing / Entity Core Hub -->
              <g>
                <rect x="270" y="102" width="132" height="132" rx="30" fill="#6366F1" fill-opacity=".09"/>
                <rect x="278" y="110" width="116" height="116" rx="26" fill="url(#crmHbCore)"/>
                <rect x="317" y="125" width="38" height="38" rx="12" fill="rgba(255,255,255,.2)"/>
                <use href="#i-users" x="326" y="134" width="20" height="20" color="#FFFFFF"/>
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Pipeline Core</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">CRM4U · Zoho Powered</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#6366F1"/>
                <circle cx="394" cy="150" r="3.2" fill="#6366F1"/><circle cx="394" cy="168" r="3.4" fill="#22D3EE"/><circle cx="394" cy="186" r="3.2" fill="#22D3EE"/>
              </g>

              <!-- Node: Deal Board -->
              <g>
                <rect x="460" y="38" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="56" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-chart" x="485" y="66" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Deal Board</text>
                <text x="525" y="89" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">Stages · Owners · Value</text>
                <circle cx="460" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="460" cy="75" r="3" fill="#6366F1"/>
              </g>

              <!-- Node: Team Task Desk -->
              <g>
                <rect x="460" y="131" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="149" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-bell" x="485" y="159" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Team Task Desk</text>
                <text x="525" y="182" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">Tasks · SLA · Reminders</text>
                <circle cx="460" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="460" cy="168" r="3" fill="#22D3EE"/>
              </g>

              <!-- Node: Nurture Sync -->
              <g>
                <rect x="460" y="224" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="242" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-mail" x="485" y="252" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Nurture Sync</text>
                <text x="525" y="275" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">Marketing4U · click → stage</text>
                <circle cx="460" cy="261" r="4.8" fill="#0A1E3A"/>
                <circle cx="460" cy="261" r="3" fill="#22D3EE"/>
              </g>
            </svg>
          </div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">02 · Migration</span>
          </div>
          <h3>Native Website Experience</h3>
          <p>Preserve existing website design.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Clean Import</span><i>→</i><b>Verified Mapping</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">03 · Team Access</span>
          </div>
          <h3>Advanced Lead Automation</h3>
          <p>Organize assignments and follow-ups.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Roles &amp; Permissions</span><i>→</i><b>Workload Balancing</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">04 · Reporting</span>
          </div>
          <h3>CRM Performance Insights</h3>
          <p>Track lead sources and sales activity.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Live Reports</span><i>→</i><b>One-Click Export</b></div>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 08: Executive 5-Question FAQ & Final Launchpad CTA (#faq & #launch-cta)
     ========================================================================== -->
<section class="w4u-section w4u-pfaq" id="faq" aria-labelledby="faq-title">
  <div class="container w4u-pfaq-grid">
    <aside class="w4u-pfaq-aside reveal">
      <span class="eyebrow">08 · Frequently Asked Questions</span>
      <h2 class="section-title" id="faq-title">Answers to your most important <span class="text-gradient">CRM questions.</span></h2>
      <p class="section-copy">Centralize customer information with professional CRM integration and advanced sales automation.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>CRM4U desk online</div>
        <strong>Your leads shouldn't get lost. Connect every enquiry to a smarter sales workflow.</strong>
        <p>Centralize customer information, automate lead management, and improve sales visibility with professional CRM integration services.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Connect My CRM <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20CRM4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="crm-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">What are professional CRM integration services?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-1" aria-hidden="false">
          <div>
            <p>CRM integration services connect websites, communication channels, and business applications with CRM platforms to centralize customer data and sales activities.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">What are the best practices for CRM integration?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Important practices include secure authentication, accurate field mapping, data validation, duplicate handling, and error monitoring.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Can CRM4U connect my existing website to a CRM?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Yes, where your website and chosen CRM support suitable integration methods.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Will CRM integration change my website's design?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>CRM4U prioritizes native website forms that preserve your existing branding and user experience.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Can CRM4U automate lead management?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Supported workflows can assign leads, create follow-up reminders, and organize sales activities.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">Can WhatsApp connect with CRM4U?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>Compatible WhatsApp Business Platform workflows can connect with supported CRM systems.</p>
          </div>
        </div>
      </article>

    </div>
  </div>

  <!-- ========================================================================
       FINAL LAUNCHPAD CTA BANNER (#launch-cta)
       ======================================================================== -->
  <div class="container w4u-launchpad-wrap reveal" id="launch-cta" style="--delay:80ms">
    <div class="w4u-launchpad">
      <div class="w4u-launchpad-copy">
        <span class="eyebrow eyebrow--light">Ready when you are</span>
        <h2>Your leads shouldn't get lost. Connect every enquiry to a smarter sales workflow.</h2>
        <p>Centralize customer information, automate lead management, and improve sales visibility with professional CRM integration services.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Start My CRM Project <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20CRM4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
