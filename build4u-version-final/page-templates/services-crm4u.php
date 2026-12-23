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
        <span class="eyebrow eyebrow--light reveal">CRM4U · Zoho-Powered Pipeline for Indian Teams</span>
        <h1 class="tech-title reveal" id="tech-title" style="--delay:60ms"><span>Every Lead, Every Deal,</span><span>One Clear</span><span class="gradient">Pipeline.</span></h1>
        <p class="reveal" style="--delay:120ms">One CRM for website, WhatsApp, ads, calls and walk-ins — with owners, stages, follow-up SLAs and source attribution, so no enquiry ever falls through the cracks.</p>
        <div class="tech-hero-actions reveal" style="--delay:180ms"><a class="btn btn-primary" href="#contact">Plan My CRM Setup <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-outline-light" href="#dashboard">Explore the Console <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a></div>
        <ul class="tech-hero-points reveal" style="--delay:240ms">
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Every source captured automatically</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Owners, stages &amp; follow-up SLAs</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Your data, exportable — zero lock-in</li>
        </ul>
      </div>

      <div class="tech-stage reveal" id="dashboard" style="--delay:140ms" aria-label="Illustrative CRM pipeline console">
        <div class="tech-console">
          <div class="console-bar"><span></span><span></span><span></span><strong>CRM4U · Pipeline Console</strong><span class="console-live"><i></i>Zoho-powered · live</span></div>
          <div class="console-body">
            <div class="console-head"><strong>Pipeline command centre</strong><span>Illustrative data</span></div>
            <div class="console-metrics">
              <div class="console-metric"><span>Leads captured</span><strong>1,284</strong><small>+12.6%</small></div>
              <div class="console-metric"><span>Pipeline value</span><strong>₹84.6L</strong><small>+18.4%</small></div>
              <div class="console-metric"><span>Follow-ups on time</span><strong>96.2%</strong><small>+4.1 pts</small></div>
            </div>
            <div class="console-grid">
              <div class="console-panel">
                <div class="console-panel-head">Pipeline value growth <span>Last 90 days</span></div>
                <div class="console-chart"><svg viewBox="0 0 360 138" preserveAspectRatio="none" role="img" aria-label="Pipeline value growth">
                  <defs><linearGradient id="crmChartGradient" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#4F46E5"/><stop offset=".55" stop-color="#6366F1"/><stop offset="1" stop-color="#22D3EE"/></linearGradient><linearGradient id="crmAreaGradient" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#6366F1" stop-opacity=".3"/><stop offset="1" stop-color="#6366F1" stop-opacity="0"/></linearGradient></defs>
                  <path class="tech-chart-grid" d="M0 24H360M0 56H360M0 88H360M0 120H360"/>
                  <path class="tech-chart-area" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16V138H0Z" fill="url(#crmAreaGradient)"/>
                  <path class="tech-chart-line" d="M0 112C24 112 30 93 54 98S88 112 112 84 148 92 172 66 208 82 232 52 270 62 292 34 330 40 360 16" stroke="url(#crmChartGradient)"/>
                  <circle class="tech-chart-dot" cx="360" cy="16" r="5"/>
                </svg></div>
              </div>
              <div class="console-panel console-panel--list">
                <div class="console-panel-head">Live signals <span>Sample</span></div>
                <div class="console-list">
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="console-list-copy"><strong>Website lead</strong>Assigned → Priya · Lucknow</span><span class="console-list-time">now</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="console-list-copy"><strong>WhatsApp lead</strong>Deal created · CRM sync</span><span class="console-list-time">2m</span></div>
                  <div class="console-list-item"><span class="console-list-icon"><svg aria-hidden="true"><use href="#i-mail"/></svg></span><span class="console-list-copy"><strong>Email click</strong>Deal stage bumped · hot</span><span class="console-list-time">5m</span></div>
                </div>
                <div class="console-bars" style="margin-top:16px;height:64px"><span class="console-bar-item" style="height:38%;--bar-delay:.1s"></span><span class="console-bar-item" style="height:58%;--bar-delay:.2s"></span><span class="console-bar-item" style="height:46%;--bar-delay:.3s"></span><span class="console-bar-item" style="height:72%;--bar-delay:.4s"></span><span class="console-bar-item" style="height:62%;--bar-delay:.5s"></span><span class="console-bar-item" style="height:88%;--bar-delay:.6s"></span></div>
              </div>
            </div>
          </div>
        </div>
        <div class="tech-float tech-float--seo"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-users"/></svg>Leads captured</div><div class="tech-float-value">1,284 <small>+12.6%</small></div><div class="tech-float-spark"><span style="height:28%"></span><span style="height:44%"></span><span style="height:36%"></span><span style="height:62%"></span><span style="height:54%"></span><span style="height:82%"></span><span style="height:100%"></span></div></div>
        <div class="tech-float tech-float--whatsapp"><div class="tech-float-label"><svg aria-hidden="true"><use href="#i-chart"/></svg>Pipeline value</div><div class="tech-float-value">₹84.6L <small>+18.4%</small></div></div>
        <div class="tech-sample"><span></span>Illustrative CRM4U sample · not actual business performance</div>
        <button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false"><svg aria-hidden="true"><use href="#i-pause"/></svg><span>Pause animation</span></button>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 01: One Source of Truth — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-craft.svg' ) ); ?>" width="960" height="720" alt="CRM pipeline board with new, qualified and won deal columns" loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Single Pipeline</strong><small>Web · WhatsApp · Ads · Calls</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · One Source of Truth</span>
      <h2 class="section-title" id="split-craft-title">Stop hunting leads across five tools. <span class="text-gradient">One pipeline. Every source.</span></h2>
      <p class="section-copy">Website forms, WhatsApp chats, ads, calls and walk-ins all land in one CRM4U pipeline — enriched, deduplicated and scored before a human even sees them.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Capture, not chaos</strong><p>Every enquiry arrives with source, campaign and context attached — no more leads living in personal phones and spreadsheets.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Deduplicated &amp; scored</strong><p>Duplicates merge automatically and intent scoring puts hot leads first, so reps work the pipeline in the right order.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Unify My Leads <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Lead pipeline:&lt;/strong&gt; Hover or tap any stage above — every enquiry moves from automatic capture and scoring into owned, staged deals with timed follow-up and either a close-ready brief or a nurture journey.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">02 · End-to-End Lead Flowchart</span>
      <h2 class="section-title" id="connected-title">Step by step: from first enquiry to <span class="text-gradient">close-ready deal.</span></h2>
      <p class="section-copy">Follow one lead from capture through enrichment, ownership and timed follow-up — into a close-ready brief or a nurture journey that keeps it warm.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step CRM4U flowchart: 01 Capture from Every Source leads to 02 Enrich Deduplicate and Score, then 03 Assign Owner and Stage, then 04 Follow-Up Tasks and SLA, then 05A Close-Ready Deal Brief and 05B Nurture Journey">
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
            <!-- Arrow: Capture -->
            <g class="w4u-fc-edge" data-fc-edge="0">
              <rect class="w4u-fc-edge-pill" x="225" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="253" y="191.5" text-anchor="middle">Capture</text>
              <path class="w4u-fc-wire-base" d="M 222 210 H 274"/>
              <path id="w4u-fc-wire-1" class="w4u-fc-wire-glow" d="M 222 210 H 274" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="272,204.5 283,210 272,215.5"/>
            </g>

            <!-- Arrow: Score -->
            <g class="w4u-fc-edge" data-fc-edge="1">
              <rect class="w4u-fc-edge-pill" x="493" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="521" y="191.5" text-anchor="middle">Score</text>
              <path class="w4u-fc-wire-base" d="M 490 210 H 542"/>
              <path id="w4u-fc-wire-2" class="w4u-fc-wire-glow" d="M 490 210 H 542" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="540,204.5 551,210 540,215.5"/>
            </g>

            <!-- Arrow: Assign -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">Assign</text>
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

          <!-- STAGE 01: CAPTURE -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Capture from Every Source:&lt;/strong&gt; Forms, WhatsApp chats, ad leads and calls enter one pipeline with source and campaign context attached." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <rect x="34" y="114" width="111" height="22" rx="11" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="90" y="128.5" text-anchor="middle">01 · CAPTURE</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#EEF2FF"/>
            <use href="#i-web" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Capture Every Lead</text>
            <text class="w4u-fc-desc" x="34" y="243">Website, WhatsApp, ads,</text>
            <text class="w4u-fc-desc" x="34" y="260">calls &amp; walk-ins — one door</text>
            <rect x="34" y="280" width="170" height="26" rx="8" fill="#E7F7EF"/>
            <text class="w4u-fc-tag w4u-fc-tag--green" x="44" y="297">✓ 1,284 Captured</text>
            
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: ENRICH &amp; SCORE -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Enrich, Deduplicate &amp;amp; Score:&lt;/strong&gt; Records merge automatically and intent scoring surfaces hot leads first, so reps work in the right order." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <rect x="302" y="114" width="163" height="22" rx="11" fill="#ECFEFF"/>
            <text class="w4u-fc-badge w4u-fc-badge--cyan" x="384" y="128.5" text-anchor="middle">02 · ENRICH &amp; SCORE</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#ECFEFF"/>
            <use href="#i-target" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Enrich &amp; Score</text>
            <text class="w4u-fc-desc" x="302" y="243">Duplicates merge, intent</text>
            <text class="w4u-fc-desc" x="302" y="260">scoring prioritises hot leads</text>
            <rect x="302" y="280" width="170" height="26" rx="8" fill="#F4F8FD"/>
            <text class="w4u-fc-tag" x="312" y="297">✓ 0 Duplicates</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: OWNER &amp; STAGE -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Assign to Owner &amp;amp; Stage:&lt;/strong&gt; Routing rules by city, service and workload give every deal a named owner and a clear stage." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <rect x="570" y="114" width="155" height="22" rx="11" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="648" y="128.5" text-anchor="middle">03 · OWNER &amp; STAGE</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#EEF2FF"/>
            <use href="#i-users" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Owner &amp; Stage</text>
            <text class="w4u-fc-desc" x="570" y="243">Named owner and pipeline</text>
            <text class="w4u-fc-desc" x="570" y="260">stage for every deal</text>
            <rect x="570" y="280" width="170" height="26" rx="8" fill="#F4F8FD"/>
            <text class="w4u-fc-tag" x="580" y="297">✓ Owned</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: FOLLOW-UP SLA -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Timed Follow-Up Tasks &amp;amp; SLA:&lt;/strong&gt; Reminders and escalations fire automatically — unanswered leads surface instead of disappearing." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <rect x="838" y="114" width="155" height="22" rx="11" fill="#ECFEFF"/>
            <text class="w4u-fc-badge w4u-fc-badge--deep" x="916" y="128.5" text-anchor="middle">04 · FOLLOW-UP SLA</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#ECFEFF"/>
            <use href="#i-bell" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">Follow-Up &amp; SLA</text>
            <text class="w4u-fc-desc" x="838" y="243">Timed tasks and SLA timers</text>
            <text class="w4u-fc-desc" x="838" y="260">keep follow-up automatic</text>
            <rect x="838" y="280" width="170" height="26" rx="8" fill="#E7F7EF"/>
            <text class="w4u-fc-tag w4u-fc-tag--green" x="848" y="297">✓ 96.2% On Time</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Close-Ready Deal Brief:&lt;/strong&gt; The rep opens a complete brief — history, source, proof and next step — and closes without re-asking anything." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="248" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="244" height="132" rx="20"/>
            <rect x="1118" y="53" width="148" height="20" rx="10" fill="#E7F7EF"/>
            <text class="w4u-fc-badge w4u-fc-badge--green" x="1192" y="66.5" text-anchor="middle">05A · CLOSE-READY</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-check" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Close-Ready Brief</text>
            <text class="w4u-fc-desc" x="1172" y="119">Full history, proof and next</text>
            <text class="w4u-fc-desc" x="1172" y="135">step — ready to close</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Nurture Journey:&lt;/strong&gt; Not-ready leads enter a consent-first Marketing4U journey, and clicks bump the deal stage back into the pipeline." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="248" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="244" height="132" rx="20"/>
            <rect x="1118" y="265" width="118" height="20" rx="10" fill="#EEF2FF"/>
            <text class="w4u-fc-badge w4u-fc-badge--blue" x="1177" y="278.5" text-anchor="middle">05B · NURTURE</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#EEF2FF"/>
            <use href="#i-mail" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Nurture Journey</text>
            <text class="w4u-fc-desc" x="1172" y="331">Not ready? Marketing4U keeps</text>
            <text class="w4u-fc-desc" x="1172" y="347">them warm until they are</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step CRM4U lead flowchart">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Capture from Every Source:&lt;/strong&gt; Forms, WhatsApp chats, ad leads and calls enter one pipeline with source and campaign context attached.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--blue">01 · CAPTURE</span>
            <span class="w4u-mfc-check w4u-mfc-check--green">✓ 1,284 Captured</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <div><strong>Capture Every Lead</strong><small>Website, WhatsApp, ads, calls &amp; walk-ins — one door</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Capture</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Enrich, Deduplicate &amp;amp; Score:&lt;/strong&gt; Records merge automatically and intent scoring surfaces hot leads first, so reps work in the right order.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--cyan">02 · ENRICH &amp; SCORE</span>
            <span class="w4u-mfc-check">✓ 0 Duplicates</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
            <div><strong>Enrich &amp; Score</strong><small>Duplicates merge, intent scoring prioritises hot leads</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Score</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Assign to Owner &amp;amp; Stage:&lt;/strong&gt; Routing rules by city, service and workload give every deal a named owner and a clear stage.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--blue">03 · OWNER &amp; STAGE</span>
            <span class="w4u-mfc-check">✓ Owned</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <div><strong>Owner &amp; Stage</strong><small>Named owner and pipeline stage for every deal</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Assign</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Timed Follow-Up Tasks &amp;amp; SLA:&lt;/strong&gt; Reminders and escalations fire automatically — unanswered leads surface instead of disappearing.">
          <div class="w4u-mfc-top">
            <span class="w4u-mfc-pill w4u-mfc-pill--deep">04 · FOLLOW-UP SLA</span>
            <span class="w4u-mfc-check w4u-mfc-check--green">✓ 96.2% On Time</span>
          </div>
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-bell"/></svg></span>
            <div><strong>Follow-Up &amp; SLA</strong><small>Timed tasks and SLA timers keep follow-up automatic</small></div>
          </div>
        </div>

        <div class="w4u-mfc-fork" aria-hidden="true">
          <span class="w4u-mfc-stem"></span>
          <div class="w4u-mfc-hub">
            <span class="w4u-mfc-diamond"><svg><use href="#i-bolt"/></svg></span>
            <span class="w4u-mfc-label">Parallel buyer outcomes</span>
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
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Close-Ready Deal Brief:&lt;/strong&gt; The rep opens a complete brief — history, source, proof and next step — and closes without re-asking anything.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-top"><span class="w4u-mfc-pill w4u-mfc-pill--green">05A · CLOSE-READY</span></div>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Close-Ready Brief</strong><small>Full history, proof and next step — ready to close</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Nurture Journey:&lt;/strong&gt; Not-ready leads enter a consent-first Marketing4U journey, and clicks bump the deal stage back into the pipeline.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-top"><span class="w4u-mfc-pill w4u-mfc-pill--blue">05B · NURTURE</span></div>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
              <div><strong>Nurture Journey</strong><small>Not ready? Marketing4U keeps them warm until they are</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Lead pipeline:</strong> Hover or tap any stage above — every enquiry moves from automatic capture and scoring into owned, staged deals with timed follow-up and either a close-ready brief or a nurture journey.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: Follow-Up Discipline — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · Follow-Up Discipline</span>
      <h2 class="section-title" id="split-scale-title">Deals don't die from bad products. <span class="text-gradient">They die from missed follow-ups.</span></h2>
      <p class="section-copy">Timed tasks, SLA timers and owner accountability make follow-up automatic — reminders fire, escalations surface, and every rep knows exactly what is due today.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>SLA timers on every deal</strong><p>Unanswered leads escalate instead of disappearing. Supervisors see workload, reps see only their own queue.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Activity on every record</strong><p>Calls, messages, emails and notes stay attached to the deal — the next rep picks up with full context.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Build Follow-Up Discipline <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-scale.svg' ) ); ?>" width="960" height="720" alt="CRM dashboard with pipeline revenue, rep performance and a live activity feed" loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Follow-Up Engine</strong><small>Tasks · SLAs · Activity</small></div>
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
        <span class="eyebrow">04 · CRM System Bento Matrix</span>
        <h2 class="section-title" id="bento-title">A pipeline your team <span class="text-gradient">actually uses.</span></h2>
      </div>
      <p class="section-copy">Deal board, attribution integrity, qualification scoring and SLA discipline — CRM4U is built for Indian sales teams, on Zoho, owned by you.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">01 · Deal Board</span><span class="w4u-bento-pill">₹84.6L Pipeline</span>
          </div>
          <h3>See every deal. Miss none.</h3>
          <p>A drag-and-drop pipeline by stage and owner, with value, cycle time and win rate always visible — the board your morning stand-up actually runs on.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Pipeline value</span><strong>₹84.6L</strong></div><i class="w4u-bvital-bar"><b style="--bw:94%"></b></i><small>+18.4% vs last month</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Win rate</span><strong>34%</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:96%"></b></i><small>Qualified leads only</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Avg. sales cycle</span><strong>21 days</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>-6 days vs spreadsheets</small></div></div><div class="w4u-bento-tags"><span>Kanban Board</span><span>Stages &amp; Owners</span><span>Forecast</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
            <span class="w4u-bento-kicker">02 · Attribution</span>
          </div>
          <h3>Know which source sells</h3>
          <p>UTM, landing page and campaign survive into the deal record, so marketing spend is judged on revenue — not clicks.</p>
          <div class="w4u-bento-shields" aria-hidden="true"><div class="w4u-bshield"><span>01</span><strong>UTM integrity preserved</strong><em>Active</em></div><div class="w4u-bshield"><span>02</span><strong>Source → deal linkage</strong><em>Live</em></div><div class="w4u-bshield"><span>03</span><strong>Campaign reporting</strong><em>Monthly</em></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <span class="w4u-bento-kicker">03 · Qualification</span>
          </div>
          <h3>Lead scoring &amp; qualification</h3>
          <p>Intent signals — service asked, budget band, response speed — score leads automatically so reps chase the right ones first.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Intent scoring</span><strong>✓ Live</strong></div><div><span>Duplicate merge</span><strong>✓ Auto</strong></div><div><span>Hot-lead flags</span><strong>✓ Daily</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bell"/></svg></span>
            <span class="w4u-bento-kicker">04 · Tasks &amp; SLA</span>
          </div>
          <h3>Tasks, reminders &amp; SLA</h3>
          <p>Follow-up tasks, call reminders and SLA escalation keep every deal moving — with workload balancing across the team.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Follow-up tasks</span><strong>✓ Timed</strong></div><div><span>SLA escalation</span><strong>✓ Active</strong></div><div><span>Workload balancing</span><strong>✓ Fair</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">05 · Sync Payload</span>
          </div>
          <h3>Full-context sync payload</h3>
          <p>Website, WhatsApp, SEO and email leads sync with source, campaign and owner — follow-up starts with context, not a blank name.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>lead_id: CRM-4821</code><code>source_channel: whatsapp</code><code>assigned_owner: priya</code></div>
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
        <h2 class="section-title" id="cases-title">10 CRM deployments <span class="text-gradient">one pipeline, zero leaks.</span></h2>
      </div>
      <p class="section-copy">Explore 10 real CRM4U deployments — clinic pipelines, unified real-estate leads, multi-city branches and distributor CRM — each on Zoho and owned by the client.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-1.svg' ) ); ?>" width="800" height="500" alt="Clinic lead pipeline board with owner and stage metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">CLINIC · LEAD PIPELINE</span>
          <h3>A clinic pipeline that stops no-shows and lost enquiries</h3>
          <p>Enquiries from Google, walk-ins and WhatsApp landed in one pipeline with owners and reminder tasks — booking conversion rose without more ads.</p>
          <div class="w4u-case-tags">
            <span>Lead Pipeline</span>
            <span>Owners</span>
            <span>Reminders</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Enquiries lived in five places and follow-up depended on memory.<br><strong>Solution:</strong> One CRM pipeline with owners, stages and timed reminders.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-2.svg' ) ); ?>" width="800" height="500" alt="Real estate lead browser with source metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">REAL ESTATE · UNIFIED LEADS</span>
          <h3>Ad, website and WhatsApp leads, unified</h3>
          <p>Property enquiries from ads, website and WhatsApp merged into one deal record with source and budget band, so reps never re-asked.</p>
          <div class="w4u-case-tags">
            <span>Unified Leads</span>
            <span>Deduplication</span>
            <span>Budget Bands</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> The same buyer appeared three times in three tools.<br><strong>Solution:</strong> Deduplicated capture with source and budget context.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-3.svg' ) ); ?>" width="800" height="500" alt="SaaS trial pipeline dashboard with conversion metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">SAAS · TRIAL AUTOMATION</span>
          <h3>Trial-to-demo automation that converts</h3>
          <p>Trial signups triggered onboarding, scoring and demo tasks automatically — sales saw only qualified, warm trials.</p>
          <div class="w4u-case-tags">
            <span>Trial Automation</span>
            <span>Scoring</span>
            <span>Demo Tasks</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Trials went cold while sales worked a spreadsheet.<br><strong>Solution:</strong> Scored trial pipeline with timed demo tasks.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Branch pipeline map with city owner metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HEALTHCARE · BRANCHES</span>
          <h3>Multi-city branch tracking without chaos</h3>
          <p>Ten branches ran one pipeline with city owners and SLA timers — headquarters finally saw every branch's performance in one view.</p>
          <div class="w4u-case-tags">
            <span>Multi-City</span>
            <span>Branch Owners</span>
            <span>SLA</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Each branch kept its own register; HQ saw nothing.<br><strong>Solution:</strong> City-routed pipeline with SLA escalation.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Admissions follow-up calendar with counsellor tasks" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">EDUCATION · ADMISSIONS</span>
          <h3>An admissions board that fills batches</h3>
          <p>Course, city and exam-date routing put every enquiry with the right counsellor, with fee reminders and follow-up tasks until enrolment.</p>
          <div class="w4u-case-tags">
            <span>Admissions Board</span>
            <span>Counsellor Routing</span>
            <span>Fee Reminders</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Peak-season enquiries queued for days.<br><strong>Solution:</strong> Routed admissions pipeline with timed follow-ups.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Distributor reorder pipeline board" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">B2B · DISTRIBUTOR CRM</span>
          <h3>Distributor reorders with one record</h3>
          <p>Dealer reorders, stock promises and margins lived in one CRM record per distributor — no more phone-and-email guesswork.</p>
          <div class="w4u-case-tags">
            <span>Distributor CRM</span>
            <span>Reorders</span>
            <span>Margin Context</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Reorders arrived by phone with no audit trail.<br><strong>Solution:</strong> Guided reorder capture synced to the distributor record.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Service booking calendar with history metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">AUTOMOBILE · SERVICE CRM</span>
          <h3>Service history that sells the next service</h3>
          <p>Vehicle history, service records and reminders in one CRM made repeat bookings automatic and upsells effortless.</p>
          <div class="w4u-case-tags">
            <span>Service CRM</span>
            <span>History</span>
            <span>Reminders</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Service records were paper registers; repeats depended on memory.<br><strong>Solution:</strong> Vehicle-linked pipeline with reminder journeys.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Report delivery dashboard with follow-up metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">DIAGNOSTICS · REPORT CRM</span>
          <h3>Report follow-ups that never slip</h3>
          <p>Report delivery, read receipts and follow-up nudges tracked per patient, with pending reports escalated by SLA.</p>
          <div class="w4u-case-tags">
            <span>Report Tracking</span>
            <span>Read Receipts</span>
            <span>SLA</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Unread reports meant repeated calls and complaints.<br><strong>Solution:</strong> Report-linked pipeline with follow-up nudges.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">09 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-9.svg' ) ); ?>" width="800" height="500" alt="Compliance deadline dashboard with associate metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">CA &amp; ADVISORY · COMPLIANCE</span>
          <h3>A compliance ledger for every client</h3>
          <p>Filing deadlines, document checklists and associate tasks in one ledger — no client deadline ever missed again.</p>
          <div class="w4u-case-tags">
            <span>Compliance Ledger</span>
            <span>Checklists</span>
            <span>Deadlines</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Deadlines were tracked in spreadsheets and memory.<br><strong>Solution:</strong> Client-linked compliance pipeline with escalations.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">10 / 10</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/crm4u-case-10.svg' ) ); ?>" width="800" height="500" alt="Guest booking pipeline board with return metrics" loading="eager" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HOSPITALITY · GUEST CRM</span>
          <h3>A guest pipeline that returns guests</h3>
          <p>Enquiries, bookings and stay history in one guest record — seasonal offers reached exactly the right past guests.</p>
          <div class="w4u-case-tags">
            <span>Guest CRM</span>
            <span>Bookings</span>
            <span>Seasonal Offers</span>
          </div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>Architecture breakdown <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Challenge:</strong> Guest history was scattered across booking platforms.<br><strong>Solution:</strong> Unified guest pipeline with seasonal journeys.</p>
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
      <a class="btn btn-primary" href="#contact">Scope Similar CRM Pipeline <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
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
        <h2 class="section-title section-title--light" id="standards-title">One source of truth — <span class="w4u-cyan-grad">and your data stays yours.</span></h2>
      </div>
      <p class="section-copy">Every CRM4U deployment follows three standards. Flip any card to inspect the checklist behind it.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · SINGLE SOURCE OF TRUTH</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>One record, always current</h3>
        <p class="w4u-std-summary">Every lead has one master record — enriched, deduplicated and owned. No more conflicting versions across tools.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>One master record per lead and deal</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Automatic duplicate detection and merge</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Source and campaign preserved on every record</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · PRIVACY &amp; CONSENT</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Privacy &amp; consent, recorded</h3>
        <p class="w4u-std-summary">Contact consent, data access and exports are handled with DPDP-aware records and role-based permissions.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent timestamps on every lead</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Role-based access for agents and managers</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>One-click export — your data, always portable</li>
        </ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · FOLLOW-UP DISCIPLINE</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Follow-up, enforced by the system</h3>
        <p class="w4u-std-summary">Tasks, reminders and SLA escalation make follow-up automatic — the system nags, so your team doesn't have to.</p>
        <ul class="w4u-std-list" hidden>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Timed tasks on every stage change</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>SLA timers with supervisor escalation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Activity log on every record, forever</li>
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
        <span class="eyebrow">07 · Architecture &amp; Ownership Bento</span>
        <h2 class="section-title" id="hbento-title">Built on Zoho — <span class="text-gradient">and handed over 100% yours.</span></h2>
      </div>
      <p class="section-copy">A transparent look at how a lead moves from any source into an owned, staged deal — while your Zoho workspace, data and automations stay in your own name.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">01 · Full Ownership</span>
          </div>
          <h3>Your Zoho CRM workspace &amp; data — 100% yours</h3>
          <p>Your CRM4U workspace, users, pipelines and data belong to you — registered under your own Zoho account, with every automation and report documented.</p>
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
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="13" font-weight="700">Pipeline Core</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">CRM4U · Zoho Powered</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#6366F1"/>
                <circle cx="394" cy="150" r="3.2" fill="#6366F1"/><circle cx="394" cy="168" r="3.4" fill="#22D3EE"/><circle cx="394" cy="186" r="3.2" fill="#22D3EE"/>
              </g>

              <!-- Node: Deal Board -->
              <g>
                <rect x="460" y="38" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="56" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-chart" x="485" y="66" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12.5" font-weight="700">Deal Board</text>
                <text x="525" y="89" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">Stages · Owners · Value</text>
                <circle cx="460" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="460" cy="75" r="3" fill="#6366F1"/>
              </g>

              <!-- Node: Team Task Desk -->
              <g>
                <rect x="460" y="131" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="149" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-bell" x="485" y="159" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12.5" font-weight="700">Team Task Desk</text>
                <text x="525" y="182" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">Tasks · SLA · Reminders</text>
                <circle cx="460" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="460" cy="168" r="3" fill="#22D3EE"/>
              </g>

              <!-- Node: Marketing4U Nurture Sync -->
              <g>
                <rect x="460" y="224" width="198" height="74" rx="18" fill="#102545"/>
                <rect x="475" y="242" width="38" height="38" rx="12" fill="#1B1B45"/>
                <use href="#i-mail" x="485" y="252" width="18" height="18" color="#C7D2FE"/>
                <text x="525" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12.5" font-weight="700">Marketing4U Nurture Sync</text>
                <text x="525" y="275" fill="#A5B4FC" font-family="Inter,sans-serif" font-size="10.5">journey · click · stage bump</text>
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
          <h3>Migration from spreadsheets &amp; tools</h3>
          <p>Leads, deals and history imported cleanly from Excel, Google Sheets or your old CRM — deduplicated, mapped and verified before go-live.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Clean Import</span><i>→</i><b>Verified Mapping</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">03 · Team Access</span>
          </div>
          <h3>Role-based team access</h3>
          <p>Agents see their own pipeline, supervisors see all branches, admins manage automations — with workload balancing built in.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Roles &amp; Permissions</span><i>→</i><b>Workload Balancing</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">04 · Reporting</span>
          </div>
          <h3>Reporting &amp; data export</h3>
          <p>Pipeline, win-rate and follow-up reports your team actually reads — and one-click export of every record, whenever you want it.</p>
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
      <h2 class="section-title" id="faq-title">Five clear answers <span class="text-gradient">before your pipeline goes live.</span></h2>
      <p class="section-copy">Platform, migration, sources, data and follow-up — the questions every team asks before moving to CRM4U.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>CRM desk online</div>
        <strong>Leads scattered across phones and sheets?</strong>
        <p>Tell us where enquiries land today and we will map one pipeline — sources, owners, stages and SLAs — before anything is built.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Plan My CRM Setup <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20CRM4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="crm-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">Is CRM4U Zoho, or a custom-built CRM?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-1" aria-hidden="false">
          <div>
            <p>CRM4U is built on Zoho CRM — the battle-tested platform behind the CRM, with automations, pipelines and reports configured for your sales process. You get Zoho's reliability plus Build4U's setup, integrations and training, without the blank-canvas learning curve.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Can you migrate us from Excel, Google Sheets or another CRM?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Yes. We import leads, deals and history with field mapping, deduplication and verification before go-live — and keep your old data readable during transition. Most SME migrations run in days, not months.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Do website, WhatsApp and ad leads enter automatically?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Yes — website forms, WhatsApp chats via WhatsApp4U, ad leads and SEO enquiries sync automatically with source, campaign and context. Reps pick up owned, staged deals instead of hunting across tools.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Do I own my data, and can I export it?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>100%. Your Zoho workspace, users and data are registered in your name, and every record exports with one click. No lock-in: if you ever move, your pipeline moves with you.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="crm-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">How does CRM4U stop follow-ups from slipping?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="crm-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Stage changes create timed tasks, SLA timers escalate unanswered leads to supervisors, and workload balancing keeps queues fair. The system nags automatically, so follow-up stops depending on memory.</p>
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
        <h2>One pipeline. Every lead. Zero leaks.</h2>
        <p>Capture, score, own and follow up — on Zoho, in your name, with every automation documented and exportable.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Plan My CRM Setup <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20CRM4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
