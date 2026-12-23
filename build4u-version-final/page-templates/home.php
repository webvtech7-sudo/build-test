<?php
/**
 * Template Name: Build4U Home
 * Template Post Type: page
 */
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'home' );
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
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.2V9H7v4h3v8h4Z" fill="currentColor"/></symbol>
  <symbol id="i-arrow-r" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-d" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-orbit" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.3" fill="currentColor"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(-32 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(32 12 12)"/><circle cx="19.1" cy="7.4" r="1.3" fill="currentColor"/></symbol>
  <symbol id="i-mega" viewBox="0 0 24 24"><path d="M3 10v4h3l10 4V6L6 10H3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 14 2 5h3l-2-4M19 9.5a4 4 0 0 1 0 5M21 7a7 7 0 0 1 0 10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l1.9-5.3a8.5 8.5 0 1 1 15.6-4.2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-zap" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-user-check" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 20v-1a6 6 0 0 1 6-6h2M15 17l2 2 4-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     SECTION 01 (HERO BANNER): Home Hero & Connected 5-in-1 Ecosystem Diagram (#top)
     ========================================================================== -->
<section class="hero" id="top">
        <div class="hero-glow hero-glow--tl" aria-hidden="true"></div>
        <div class="hero-glow hero-glow--br" aria-hidden="true"></div>
        <div class="container">
          <div class="hero-head">
            <span class="chip" data-hero
              >Websites • SEO • Marketing • WhatsApp • CRM</span
            >

<h1 data-hero>
  Your business is ready for the next level.
  <span class="grad-word">We build the website, tools, and growth</span>
  to get you there.
</h1>

            <p class="lead" data-hero>
              Build4U builds your website, ranks it, markets it, automates your
              WhatsApp, and captures every lead in one CRM — so nothing slips
              through the cracks.
            </p>
            <div class="hero-ctas" data-hero>
              <a href="#contact" class="btn btn-primary magnetic"
                >Get Your Free Growth Audit
                <svg aria-hidden="true"><use href="#i-arrow-r" /></svg
              ></a>
              <a href="#pillars-title" class="btn btn-ghost"
                >See How It Connects
                <svg aria-hidden="true"><use href="#i-arrow-d" /></svg
              ></a>
            </div>
          </div>

          <div class="command-zone" id="commandZone">
  <div class="diagram-col">
    <div class="diagram-wrap" id="diagramWrap">
      <div class="diagram" id="diagram">
        <svg viewBox="0 0 1100 420" role="img" aria-label="Website4U, SEO4U, Marketing4U, WhatsApp4U and SMO4U connected with the Build4U CRM">
          <defs>
            <linearGradient id="gLine" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0" stop-color="#0096C7"/><stop offset="1" stop-color="#00D2FF"/></linearGradient>
            <radialGradient id="gGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#00D2FF" stop-opacity=".3"/><stop offset="1" stop-color="#00D2FF" stop-opacity="0"/></radialGradient>
            <filter id="fGlow" x="-200%" y="-200%" width="400%" height="400%"><feGaussianBlur stdDeviation="4" result="blur"/><feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
          </defs>
          <g class="layer-back" aria-hidden="true">
            <path id="conn-seo" class="conn" d="M440 230 C390 230 340 190 290 190"/>
            <path id="conn-smo" class="conn" d="M440 278 C390 278 340 338 290 338"/>
            <path id="conn-mkt" class="conn" d="M660 230 C710 230 760 190 810 190"/>
            <path id="conn-wa" class="conn" d="M660 278 C710 278 760 338 810 338"/>
            <path id="conn-web" class="conn conn--vertical" d="M550 200 L550 154"/>
            <path id="conn-suite" class="conn conn--vertical" d="M550 310 L550 356"/>
            <circle class="pulse-dot" r="4" data-path="conn-seo"/><circle class="pulse-dot" r="4" data-path="conn-smo"/>
            <circle class="pulse-dot" r="4" data-path="conn-mkt"/><circle class="pulse-dot" r="4" data-path="conn-wa"/>
            <circle class="pulse-dot" r="4" data-path="conn-web"/><circle class="pulse-dot" r="4" data-path="conn-suite"/>
          </g>
          <g class="layer-particles" id="particleLayer" aria-hidden="true"></g>
          <circle class="hub-glow" cx="550" cy="255" r="132" fill="url(#gGlow)"/>
          <g class="node node--top" data-node="web" tabindex="0" role="button" aria-label="Website4U: high-converting digital presence" data-title="Website4U" data-detail="A fast, mobile-first website that makes your value clear and turns visits into enquiries." data-link="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" data-cta="Explore Website4U">
            <rect x="440" y="88" width="220" height="66" rx="18"/><rect class="node-icon-bg" x="454" y="96" width="48" height="48" rx="14"/><use href="#i-web" x="466" y="108" width="24" height="24" class="node-icon"/><text class="node-label" x="514" y="116">Website4U</text><text class="node-desc" x="514" y="136">high-converting website</text>
          </g>
          <g class="layer-hub">
            <rect class="hub-rect" x="440" y="200" width="220" height="110" rx="22"/>
            <g id="hubIcon"><rect x="527" y="224" width="11" height="20" rx="3" fill="#007BFF"/><rect x="543" y="216" width="11" height="28" rx="3" fill="#168BFA"/><rect x="559" y="207" width="11" height="37" rx="3" fill="#00A8E8"/></g>
            <text class="hub-title" x="550" y="269">YOUR BUSINESS</text>
            <text class="hub-sub" x="550" y="291">every lead, one brain</text>
          </g>
          <g class="node node--service" data-node="seo" tabindex="0" role="button" aria-label="SEO4U: organic search and rankings" data-title="SEO4U" data-detail="Grow sustainable organic visibility with technical SEO and useful content." data-link="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" data-cta="Explore SEO4U">
            <rect x="70" y="154" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="86" y="164" width="52" height="52" rx="15"/><use href="#i-search" x="99" y="177" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="154" y="177">SEO4U</text><text class="node-desc" x="154" y="197">organic search &amp;</text><text class="node-desc" x="154" y="211">rankings</text>
          </g>
          <g class="node node--service" data-node="smo" tabindex="0" role="button" aria-label="SMO4U: social media optimization" data-title="SMO4U" data-detail="Build a consistent social presence that keeps your brand visible and memorable." data-link="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" data-cta="Explore social growth">
            <rect x="70" y="302" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="86" y="312" width="52" height="52" rx="15"/><use href="#i-social" x="99" y="325" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="154" y="325">SMO4U</text><text class="node-desc" x="154" y="345">social media &amp;</text><text class="node-desc" x="154" y="360">brand visibility</text>
          </g>
          <g class="node node--service" data-node="mkt" tabindex="0" role="button" aria-label="Marketing4U: smarter campaigns and better results" data-title="Marketing4U" data-detail="Create smarter, consent-aware campaigns that nurture prospects and customers." data-link="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" data-cta="Explore Marketing4U">
            <rect x="810" y="154" width="220" height="72" rx="17"/><rect class="node-icon-bg node-icon-bg--green" x="826" y="164" width="52" height="52" rx="15"/><use href="#i-target" x="839" y="177" width="26" height="26" class="node-icon"/>
            <text class="node-title" x="894" y="177">MARKETING4U</text><text class="node-desc" x="894" y="197">smarter campaigns,</text><text class="node-desc" x="894" y="211">better results</text>
          </g>
          <g class="node node--service" data-node="wa" tabindex="0" role="button" aria-label="WhatsApp4U: automated chat and leads" data-title="WhatsApp4U" data-detail="Organize customer conversations and make lead follow-up faster on WhatsApp." data-link="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" data-cta="Explore WhatsApp4U">
            <rect x="810" y="302" width="220" height="72" rx="17"/><rect class="node-icon-bg" x="826" y="312" width="52" height="52" rx="15"/><use href="#i-chat" x="839" y="325" width="26" height="26" class="node-icon node-icon--whatsapp"/>
            <text class="node-title" x="894" y="325">WHATSAPP4U</text><text class="node-desc" x="894" y="345">automated chat &amp;</text><text class="node-desc" x="894" y="360">leads</text>
          </g>
          <g class="node node--bottom" data-node="suite" tabindex="0" role="button" aria-label="Five in one connected solution" data-title="One connected ecosystem" data-detail="Web, SEO, marketing, WhatsApp and CRM work together to keep every lead moving." data-link="#pillars-title" data-cta="See all five services">
            <rect x="435" y="356" width="230" height="64" rx="16"/><rect class="node-icon-bg" x="449" y="364" width="46" height="46" rx="13"/><use href="#i-web" x="460" y="375" width="24" height="24" class="node-icon"/>
            <text class="node-title node-title--small" x="505" y="375">5 IN 1 SOLUTION</text><text class="node-desc" x="505" y="392">all connected in one</text><text class="node-desc" x="505" y="406">unified ecosystem</text>
          </g>
        </svg>
      </div>
      <div class="diagram-mobile" aria-label="Five connected Build4U services">
        <svg class="mobile-flow-lines" viewBox="0 0 360 430" preserveAspectRatio="none" aria-hidden="true">
          <path id="mobile-smo-flow" d="M180 40V74"/><path id="mobile-seo-flow" d="M165 148C135 174 92 178 86 195"/><path id="mobile-mkt-flow" d="M195 148C225 174 268 178 274 195"/>
          <path id="mobile-web-flow" d="M165 148C130 218 92 265 86 286"/><path id="mobile-wa-flow" d="M195 148C230 218 268 265 274 286"/><path id="mobile-suite-flow" d="M180 148V365"/>
          <circle r="4"><animateMotion dur="2.8s" repeatCount="indefinite"><mpath href="#mobile-smo-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.3s" begin="-.8s" repeatCount="indefinite"><mpath href="#mobile-seo-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.5s" begin="-1.3s" repeatCount="indefinite"><mpath href="#mobile-mkt-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.7s" begin="-1.8s" repeatCount="indefinite"><mpath href="#mobile-web-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="4s" begin="-2.2s" repeatCount="indefinite"><mpath href="#mobile-wa-flow"/></animateMotion></circle>
          <circle r="4"><animateMotion dur="3.2s" begin="-.5s" repeatCount="indefinite"><mpath href="#mobile-suite-flow"/></animateMotion></circle>
        </svg>
        <a class="mobile-system-pill" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" aria-label="Explore Website4U"><svg aria-hidden="true"><use href="#i-web"/></svg><span><strong>Website4U</strong><small>high-converting website</small></span></a>
        <a class="mobile-system-hub" href="#pillars-title" aria-label="Explore all Build4U services"><svg aria-hidden="true"><use href="#i-chart"/></svg><span><strong>Your Business</strong><small>every lead, one brain</small></span></a>
        <div class="mobile-system-services">
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" aria-label="Explore SEO4U"><span><svg aria-hidden="true"><use href="#i-search"/></svg></span><b>SEO4U</b><small>organic search &amp; rankings</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore Marketing4U"><span><svg aria-hidden="true"><use href="#i-target"/></svg></span><b>Marketing4U</b><small>smarter campaigns, better results</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore SMO4U social media optimization"><span><svg aria-hidden="true"><use href="#i-social"/></svg></span><b>SMO4U</b><small>social media &amp; brand visibility</small></a>
          <a class="mobile-service-node" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" aria-label="Explore WhatsApp4U"><span><svg aria-hidden="true"><use href="#i-chat"/></svg></span><b>WhatsApp4U</b><small>automated chat &amp; leads</small></a>
        </div>
        <a class="mobile-system-suite" href="#pillars-title" aria-label="See all five connected services"><span class="mobile-suite-icons"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span><strong>5 IN 1 SOLUTION</strong><small>all connected in one unified ecosystem</small></span></a>
      </div>
      <div class="diagram-tip" id="diagramTip" role="status" aria-live="polite" aria-hidden="true">
        <span class="diagram-tip-kicker">BUILD4U SERVICE</span>
        <strong class="diagram-tip-title"></strong>
        <span class="diagram-tip-copy"></span>
        <a class="diagram-tip-link" href="#"><span></span><svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      </div>
    </div>
    <!--<div class="card ticker" aria-live="polite"><span class="ticker-dot" aria-hidden="true"></span><span class="ticker-msg" id="tickerMsg"><svg aria-hidden="true"><use href="#i-zap" id="tickerIconUse"/></svg><span class="ticker-text" id="tickerText">New lead from Website4U → CRM</span></span></div>-->
  </div>
</div>
        </div>
      </section>

<!-- ==========================================================================
     SECTION 02: The Build4U Technology Pillars — 5 Connected Pillar Cards (.tech-pillars)
     ========================================================================== -->
<section class="tech-pillars" aria-labelledby="pillars-title">
    <div class="container">
      <div class="section-head section-head--center reveal"><span class="eyebrow eyebrow--center">The Build4U technology pillars</span><h2 class="section-title" id="pillars-title">Practical technology, connected to business outcomes.</h2><p class="section-copy">We use maintainable tools and official platforms to create clearer customer journeys — then measure the signals that matter.</p></div>
      <div class="tech-pillar-grid">
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/website4u/' ) ); ?>" aria-label="Explore WEBSITE4U service"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="tech-pillar-number">01</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Website4U</h3><span class="tech-pillar-badge">Performance &amp; conversion</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpWebCta" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#2477FF"/><stop offset="1" stop-color="#00C6FF"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><path d="M15 5h86a11 11 0 0 1 11 11v4H4v-4A11 11 0 0 1 15 5Z" fill="#EAF3FF"/><circle cx="13" cy="12.5" r="2.2" fill="#FF7B8B"/><circle cx="20" cy="12.5" r="2.2" fill="#FFD166"/><circle cx="27" cy="12.5" r="2.2" fill="#3DDC97"/><rect x="36" y="10" width="44" height="5" rx="2.5" fill="#D5E6FA"/><rect x="13" y="27" width="38" height="6" rx="3" fill="#1849A9"/><rect x="13" y="36" width="29" height="4.5" rx="2.25" fill="#90B4E8"/><rect x="13" y="43.5" width="34" height="4.5" rx="2.25" fill="#C4D9F5"/><rect x="13" y="53" width="30" height="9" rx="4.5" fill="url(#tpWebCta)"/><circle cx="84" cy="44" r="16.5" stroke="#E2EEFC" stroke-width="4.2"/><circle cx="84" cy="44" r="16.5" stroke="url(#tpWebCta)" stroke-width="4.2" stroke-linecap="round" stroke-dasharray="96 110" transform="rotate(-90 84 44)"/><text x="84" y="44" dominant-baseline="central" text-anchor="middle" fill="#0B1F44" font-family="IBM Plex Sans,sans-serif" font-size="11.5" font-weight="700">99</text></svg></span></div><p>A fast, mobile-first website that makes your value clear and customer enquiries easy.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: speed, visits, enquiry actions</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar tech-pillar--green reveal" href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" aria-label="Explore WHATSAPP4U service" style="--delay:60ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><span class="tech-pillar-number">02</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>WhatsApp4U</h3><span class="tech-pillar-badge tech-pillar-badge--green">Communication &amp; follow-up</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpWaGrad" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#25D366"/><stop offset="1" stop-color="#128C7E"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F6FCF9" stroke="#D1EEE2" stroke-width="1.6"/><path d="M15 5h86a11 11 0 0 1 11 11v5H4v-5A11 11 0 0 1 15 5Z" fill="url(#tpWaGrad)"/><circle cx="15" cy="13" r="4" fill="#E6FFF5"/><rect x="23" y="10.5" width="36" height="5" rx="2.5" fill="#D5FBEA"/><rect x="86" y="9.5" width="19" height="7" rx="3.5" fill="rgba(255,255,255,.24)"/><rect x="12" y="26" width="56" height="14" rx="6" fill="#E6F1FB"/><rect x="18" y="31" width="38" height="4" rx="2" fill="#6E93BC"/><rect x="38" y="45" width="66" height="16" rx="7" fill="url(#tpWaGrad)"/><rect x="45" y="51" width="36" height="4" rx="2" fill="#E9FFF6"/><path d="m88 53 2.6 2.6 5-5.2m-3.2 5.2 2.6 2.6 5-5.2" stroke="#E9FFF6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div><p>Organised customer conversations through the WhatsApp Business Platform.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: replies, response, resolution</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/seo4u/' ) ); ?>" aria-label="Explore SEO4U service" style="--delay:120ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><span class="tech-pillar-number">03</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SEO4U</h3><span class="tech-pillar-badge">Visibility &amp; demand</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpSeoBar" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#00C6FF"/><stop offset="1" stop-color="#155EEA"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><rect x="11" y="11" width="94" height="13" rx="6.5" fill="#EAF3FF"/><circle cx="19" cy="17.5" r="3.2" stroke="#155EEA" stroke-width="1.6"/><path d="m21.5 20 2.3 2.3" stroke="#155EEA" stroke-width="1.6" stroke-linecap="round"/><rect x="28" y="15.5" width="46" height="4" rx="2" fill="#8FB3E5"/><rect x="11" y="29" width="56" height="20" rx="6" fill="#E8F2FF"/><rect x="15" y="33" width="15" height="12" rx="3.5" fill="#155EEA"/><text x="22.5" y="39" dominant-baseline="central" text-anchor="middle" fill="#FFF" font-family="IBM Plex Sans,sans-serif" font-size="8.5" font-weight="700">#1</text><rect x="34" y="34.5" width="27" height="4" rx="2" fill="#1849A9"/><rect x="34" y="41" width="20" height="3.5" rx="1.75" fill="#7EA5DC"/><rect x="11" y="53" width="56" height="9" rx="4.5" fill="#EEF4FC"/><rect x="74" y="49" width="6.5" height="13" rx="2.5" fill="#C2D9F8"/><rect x="83" y="42" width="6.5" height="20" rx="2.5" fill="#8AB8F4"/><rect x="92" y="34" width="6.5" height="28" rx="2.5" fill="url(#tpSeoBar)"/><rect x="101" y="27" width="6.5" height="35" rx="2.5" fill="url(#tpSeoBar)"/></svg></span></div><p>Sustainable organic visibility built on technical health and useful content.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: visibility, clicks, enquiries</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar reveal" href="<?php echo esc_url( home_url( '/services/smo4u/' ) ); ?>" aria-label="Explore SMO4U service" style="--delay:180ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-social"/></svg></span><span class="tech-pillar-number">04</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SMO4U</h3><span class="tech-pillar-badge">Engagement &amp; trust</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpSmoArt" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#2477FF"/><stop offset=".55" stop-color="#00B4FF"/><stop offset="1" stop-color="#5CE1E6"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><rect x="11" y="12" width="52" height="50" rx="8" fill="#FFF" stroke="#E3ECF9" stroke-width="1.3"/><rect x="15" y="16" width="44" height="27" rx="5.5" fill="url(#tpSmoArt)"/><circle cx="27" cy="27" r="6" fill="rgba(255,255,255,.32)"/><circle cx="45" cy="33" r="4" fill="rgba(255,255,255,.45)"/><rect x="15" y="47" width="32" height="4" rx="2" fill="#3B66A8"/><rect x="15" y="53.5" width="22" height="3.5" rx="1.75" fill="#A9C3E8"/><circle cx="86" cy="32" r="15.5" stroke="#E3EEFC" stroke-width="4"/><circle cx="86" cy="32" r="15.5" stroke="#2477FF" stroke-width="4" stroke-linecap="round" stroke-dasharray="73 100" transform="rotate(-90 86 32)"/><text x="86" y="32" dominant-baseline="central" text-anchor="middle" fill="#0B1F44" font-family="IBM Plex Sans,sans-serif" font-size="9.5" font-weight="700">74%</text><rect x="69" y="52" width="34" height="11" rx="5.5" fill="#EAF3FF"/><path d="M77.8 55.7a1.9 1.9 0 0 0-2.7 0l-.4.4-.4-.4a1.9 1.9 0 0 0-2.7 2.7l3.1 3.1 3.1-3.1a1.9 1.9 0 0 0 0-2.7Z" fill="#2477FF"/><rect x="82" y="55.8" width="15" height="3.6" rx="1.8" fill="#4A79C0"/></svg></span></div><p>A consistent social presence that keeps your brand visible and recognisable.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: reach, engagement, profile visits</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
        <a class="tech-pillar tech-pillar--violet reveal" href="<?php echo esc_url( home_url( '/services/marketing4u/' ) ); ?>" aria-label="Explore MARKETING4U service" style="--delay:240ms"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-email"/></svg></span><span class="tech-pillar-number">05</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Marketing4U</h3><span class="tech-pillar-badge tech-pillar-badge--violet">Nurture &amp; retention</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpMktGrad" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#9B84FF"/><stop offset="1" stop-color="#6D4AFF"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#FAF8FF" stroke="#E5DDFC" stroke-width="1.6"/><rect x="11" y="13" width="32" height="23" rx="6" fill="url(#tpMktGrad)"/><path d="m15 18 12 8.5L39 18" stroke="#FFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="49" y="14" width="55" height="8" rx="4" fill="#E9E3FF"/><rect x="49" y="14" width="55" height="8" rx="4" fill="url(#tpMktGrad)"/><rect x="49" y="26" width="55" height="8" rx="4" fill="#ECE7FE"/><rect x="49" y="26" width="40" height="8" rx="4" fill="#8C75FF"/><rect x="49" y="38" width="55" height="8" rx="4" fill="#E7F6F0"/><rect x="49" y="38" width="28" height="8" rx="4" fill="#18B98A"/><rect x="11" y="51" width="93" height="11" rx="5.5" fill="#F1ECFF"/><circle cx="19" cy="56.5" r="3" fill="#6D4AFF"/><rect x="26" y="54.8" width="44" height="3.5" rx="1.75" fill="#7E69D6"/><text x="93" y="56.5" dominant-baseline="central" text-anchor="middle" fill="#12966E" font-family="IBM Plex Sans,sans-serif" font-size="8.2" font-weight="700">+62%</text></svg></span></div><p>Relevant, consent-based email communication for prospects and existing customers.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: opens, clicks, conversions</span></div><span class="tech-pillar-visit" aria-hidden="true"><svg><use href="#i-arrow-up-right"/></svg></span></a>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03: Five Connected Services Stack Deck (.stack-section)
     ========================================================================== -->
<section class="stack-section" aria-label="Our five services"><div class="stack-deck">

<!-- ==========================================================================
     SECTION 03A: Service 01 — Website4U (#website4u)
     ========================================================================== -->
<section class="service-section" id="website4u" aria-labelledby="website4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 01 / Digital foundation</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-web"/></svg></span><h2 id="website4u-title">Website4U</h2></div>
        <span class="service-tagline">Websites built for business growth.</span>
        <p class="service-description">Fast, mobile-first websites that explain what you do, earn trust quickly and make it easy for the right customers to contact you.</p>
        <h3 class="capability-title">What’s included</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Business &amp; corporate websites</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Landing pages</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>E-commerce websites</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website redesign</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Mobile-responsive development</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Analytics integration</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead-generation forms</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>WhatsApp integration</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>SEO-ready architecture</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website maintenance</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Domain &amp; hosting guidance</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-target"/></svg><span><strong>Business benefit:</strong> stronger credibility, a better mobile experience, faster enquiries and a stronger foundation for search visibility.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Build My Website <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Website Quote</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-web" role="img" aria-label="Website4U live browser architecture blueprint showing fast 4G layout, native enquiry form, 99 Core Web Vitals score, and direct webhook sync to CRM4U">
          <div class="b4u-dweb-browser">
            <div class="b4u-dweb-chrome">
              <span class="b4u-dweb-dots"><i></i><i></i><i></i></span>
              <span class="b4u-dweb-url"><svg aria-hidden="true"><use href="#i-shield"/></svg>yourbusiness.in</span>
              <span class="b4u-dweb-vitals"><i></i>99 Vitals</span>
            </div>
            <div class="b4u-dweb-stage">
              <div class="b4u-dweb-hero">
                <span class="b4u-dweb-kicker">Mobile-First Web Core</span>
                <strong>Clear value that turns visits into enquiries.</strong>
                <p>Lean custom code · 4G-optimised media · Schema-ready pages</p>
                <div class="b4u-dweb-badges">
                  <span><b>0.8s</b> LCP Speed</span>
                  <span><b>UPI / Card</b> Direct</span>
                </div>
              </div>
              <div class="b4u-dweb-form">
                <span class="b4u-dweb-form-head">Native Lead Form</span>
                <div class="b4u-dweb-field"><small>Name</small><span>Rahul Sharma</span></div>
                <div class="b4u-dweb-field"><small>WhatsApp</small><span>+91 98765 •••••</span></div>
                <div class="b4u-dweb-submit"><svg aria-hidden="true"><use href="#i-check"/></svg>Enquiry Captured</div>
              </div>
            </div>
          </div>
          <div class="b4u-dweb-dock">
            <div class="b4u-dweb-ring"><strong>99</strong><small>Score</small></div>
            <div class="b4u-dweb-pipe">
              <div class="b4u-dweb-pipe-head"><span>Webhook Pipeline</span><em>Synced in 0.8s</em></div>
              <div class="b4u-dweb-pipe-nodes">
                <span class="b4u-dweb-node"><i class="b4u-dico"><svg aria-hidden="true"><use href="#i-code"/></svg></i>Form</span>
                <span class="b4u-dweb-wire"><i></i></span>
                <span class="b4u-dweb-node b4u-dweb-node--crm"><i class="b4u-dico"><svg aria-hidden="true"><use href="#i-chart"/></svg></i>CRM4U Deal</span>
                <span class="b4u-dweb-wire"><i></i></span>
                <span class="b4u-dweb-node b4u-dweb-node--wa"><i class="b4u-dico b4u-dico--wa"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></i>Sales Alert</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03B: Service 02 — WhatsApp4U (#whatsapp4u)
     ========================================================================== -->
<section class="service-section service-section--reverse" id="whatsapp4u" aria-labelledby="whatsapp4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 02 / Customer conversation</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span><h2 id="whatsapp4u-title">WhatsApp4U</h2></div>
        <span class="service-tagline">Turn conversations into business.</span>
        <p class="service-description">Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform — with organised follow-up instead of scattered chats.</p>
        <h3 class="capability-title">What we can set up</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>WhatsApp Business Platform setup</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Enquiry entry points</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Customer notifications</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Sales &amp; support conversations</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Multi-user workflows</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>CRM &amp; form integrations</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent-aware messaging</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-message"/></svg><span><strong>Business benefit:</strong> faster responses, clearer ownership of enquiries and a more convenient channel for customers.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Explore WhatsApp4U <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request WhatsApp Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-wa" role="img" aria-label="WhatsApp4U official WhatsApp Business API chat interface with interactive quick-reply buttons and live team inbox routing">
          <div class="b4u-dwa-top">
            <span class="b4u-dwa-emblem"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <div class="b4u-dwa-profile">
              <strong>Build4U Conversations <i>✓</i></strong>
              <small>Official WhatsApp Business API · Online</small>
            </div>
            <span class="b4u-dwa-sla">&lt; 2m reply</span>
          </div>
          <div class="b4u-dwa-canvas">
            <div class="b4u-dwa-bubble b4u-dwa-bubble--in">
              <p>Hi! We need a business website and organised WhatsApp enquiry handling for our sales team.</p>
              <time>10:24 AM</time>
            </div>
            <div class="b4u-dwa-bubble b4u-dwa-bubble--out">
              <p>Hello! Your enquiry is logged. Pick an option below and we’ll connect your assigned specialist:</p>
              <time>10:24 AM ✓✓</time>
            </div>
            <div class="b4u-dwa-replies">
              <span>Book Discovery Call</span>
              <span>Get Custom Quote</span>
              <span>Talk to Sales</span>
            </div>
          </div>
          <div class="b4u-dwa-routing">
            <div class="b4u-dwa-route-step">
              <span class="b4u-dwa-dot"></span>
              <div><b>Context Captured</b><small>Consent &amp; source tagged</small></div>
            </div>
            <div class="b4u-dwa-route-step">
              <span class="b4u-dwa-dot"></span>
              <div><b>Owner: Riya (Sales)</b><small>Shared multi-user inbox</small></div>
            </div>
            <div class="b4u-dwa-route-step">
              <span class="b4u-dwa-dot b4u-dwa-dot--crm"></span>
              <div><b>CRM4U Synced</b><small>Full thread on deal</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03C: Service 03 — SEO4U (#seo4u)
     ========================================================================== -->
<section class="service-section" id="seo4u" aria-labelledby="seo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 03 / Organic discovery</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><h2 id="seo4u-title">SEO4U</h2></div>
        <span class="service-tagline">Get found when customers search.</span>
        <p class="service-description">Build sustainable organic visibility and attract qualified search traffic through technical improvements, useful content and a search-ready website.</p>
        <h3 class="capability-title">What we focus on</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website &amp; SEO audits</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Keyword &amp; intent research</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Technical SEO</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>On-page optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content structure</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Local search visibility</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Internal linking</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance &amp; reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-shield"/></svg><span><strong>Our promise:</strong> honest SEO work and clear reporting — never a guaranteed ranking or search result.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Get My SEO Audit <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Discuss SEO Goals</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-seo" role="img" aria-label="SEO4U Google search ranking board with centered 1, 2, 3 rank badges, rich schema sitelinks, technical health scorecard, and ascending organic traffic curve">
          <div class="b4u-dseo-search">
            <svg aria-hidden="true"><use href="#i-search"/></svg>
            <span>industrial &amp; business solutions india</span>
            <em>Buyer Intent</em>
          </div>
          <div class="b4u-dseo-serp">
            <div class="b4u-dseo-row b4u-dseo-row--featured">
              <span class="b4u-dseo-rank">1</span>
              <div class="b4u-dseo-copy">
                <span class="b4u-dseo-cite">yourbusiness.in › services <i>JSON-LD ✓</i></span>
                <strong>Your Business — Official Solutions &amp; Direct Enquiry</strong>
                <div class="b4u-dseo-sitelinks"><span>Capabilities</span><span>Case Studies</span><span>Request Quote</span></div>
              </div>
            </div>
            <div class="b4u-dseo-row">
              <span class="b4u-dseo-rank">2</span>
              <div class="b4u-dseo-copy">
                <strong>Regional Industry Directory Listing</strong>
                <small>Generic category directory &amp; basic address</small>
              </div>
            </div>
            <div class="b4u-dseo-row">
              <span class="b4u-dseo-rank">3</span>
              <div class="b4u-dseo-copy">
                <strong>General Supplier Comparison Article</strong>
                <small>Third-party informational blog guide</small>
              </div>
            </div>
          </div>
          <div class="b4u-dseo-analytics">
            <div class="b4u-dseo-health">
              <span class="b4u-dseo-sub">Technical Foundation</span>
              <ul>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>98/100 Crawl &amp; Vitals</li>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>Clean H1–H3 &amp; Schema</li>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>Local &amp; AI Search Ready</li>
              </ul>
            </div>
            <div class="b4u-dseo-trend">
              <div class="b4u-dseo-trend-head"><span>Organic Clicks</span><strong>Compounding</strong></div>
              <svg viewBox="0 0 180 64" fill="none" aria-hidden="true">
                <defs>
                  <linearGradient id="dseoCurveFill" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#155EEA" stop-opacity=".28"/><stop offset="1" stop-color="#155EEA" stop-opacity="0"/></linearGradient>
                  <linearGradient id="dseoCurveLine" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#155EEA"/><stop offset="1" stop-color="#00B4D8"/></linearGradient>
                </defs>
                <path d="M4 54C28 52 42 45 64 42C88 38 104 28 128 21C146 16 160 9 174 6V62H4Z" fill="url(#dseoCurveFill)"/>
                <path d="M4 54C28 52 42 45 64 42C88 38 104 28 128 21C146 16 160 9 174 6" stroke="url(#dseoCurveLine)" stroke-width="2.8" stroke-linecap="round"/>
                <circle cx="174" cy="6" r="4.2" fill="#00B4D8" stroke="#FFFFFF" stroke-width="1.8"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03D: Service 04 — SMO4U (#smo4u)
     ========================================================================== -->
<section class="service-section service-section--reverse" id="smo4u" aria-labelledby="smo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 04 / Brand engagement</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-social"/></svg></span><h2 id="smo4u-title">SMO4U</h2></div>
        <span class="service-tagline">Strengthen your social presence.</span>
        <p class="service-description">Improve your brand presence, content consistency and engagement across social channels with a planned, business-led approach.</p>
        <h3 class="capability-title">What we can manage</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Social media strategy</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Profile optimisation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content planning</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content calendar</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Brand consistency</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Community engagement</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance reporting</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ongoing optimisation</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-heart"/></svg><span><strong>Business benefit:</strong> a more recognisable brand, a consistent presence and more opportunities for meaningful engagement.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Improve My Social Presence <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Social Media Review</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-smo" role="img" aria-label="SMO4U social brand studio showing a visual carousel post card, Instagram LinkedIn and Facebook publishing channels, and a weekly content calendar">
          <div class="b4u-dsmo-bento">
            <div class="b4u-dsmo-post">
              <div class="b4u-dsmo-post-head">
                <span class="b4u-dsmo-avatar"><svg aria-hidden="true"><use href="#i-spark"/></svg></span>
                <div><strong>Your Brand Studio</strong><small>Carousel · 1 / 4</small></div>
              </div>
              <div class="b4u-dsmo-canvas">
                <span>Brand Pillar · Proof</span>
                <strong>Consistent story across every channel.</strong>
              </div>
              <div class="b4u-dsmo-engage">
                <span><svg aria-hidden="true"><use href="#i-heart"/></svg>1.4k</span>
                <span><svg aria-hidden="true"><use href="#i-message"/></svg>184</span>
                <span><svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>316 Visits</span>
              </div>
            </div>
            <div class="b4u-dsmo-channels">
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--ig"><svg aria-hidden="true"><use href="#i-instagram"/></svg></i>
                <div><b>Instagram</b><small>Reels &amp; Carousels</small></div>
                <em>Active</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--in"><svg aria-hidden="true"><use href="#i-linkedin"/></svg></i>
                <div><b>LinkedIn</b><small>B2B Authority</small></div>
                <em>Scheduled</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--fb"><svg aria-hidden="true"><use href="#i-facebook"/></svg></i>
                <div><b>Facebook</b><small>Community Reach</small></div>
                <em>Active</em>
              </div>
            </div>
          </div>
          <div class="b4u-dsmo-cadence">
            <span class="b4u-dsmo-cal-label">Weekly Cadence</span>
            <div class="b4u-dsmo-days">
              <b class="is-on">Mon</b><b>Tue</b><b class="is-on">Wed</b><b>Thu</b><b class="is-on">Fri</b><b class="is-on">Sat</b>
            </div>
            <span class="b4u-dsmo-outcome">Profile → Website</span>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03E: Service 05 — Marketing4U (#marketing4u)
     ========================================================================== -->
<section class="service-section" id="marketing4u" aria-labelledby="marketing4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
       <!-- <div class="service-index">Service 05 / Lead nurture</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-email"/></svg></span><h2 id="marketing4u-title">Marketing4U</h2></div>
        <span class="service-tagline">Nurture leads into customers.</span>
        <p class="service-description">Use targeted and automated email communication to engage prospects and existing customers — with consent, relevance and clear reporting.</p>
        <h3 class="capability-title">What we can deliver</h3>
        <ul class="capability-list">
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Email strategy</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Newsletter campaigns</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead nurture sequences</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Audience segmentation</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Email template design</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Automation workflows</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Consent management</li>
          <li><svg aria-hidden="true"><use href="#i-check"/></svg>Campaign reporting</li>
        </ul>
        <div class="service-benefit"><svg aria-hidden="true"><use href="#i-users"/></svg><span><strong>Business benefit:</strong> stay top-of-mind, nurture interest and encourage repeat business without manual follow-up.</span></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Start Email Marketing <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="#contact">Request Marketing Consultation</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-mkt" role="img" aria-label="Marketing4U automated email drip timeline showing Day 0, Day 3, and Day 7 consent-based nurture emails with horizontal delivery, open, and CRM engagement funnel bars">
          <div class="b4u-dmkt-trigger">
            <i class="b4u-dico b4u-dico--violet"><svg aria-hidden="true"><use href="#i-users"/></svg></i>
            <div><strong>Trigger: Segmented CRM Lead / Customer</strong><small>100% Consent-Verified · Unsubscribe Safe</small></div>
            <span>Auto-Flow</span>
          </div>
          <div class="b4u-dmkt-timeline">
            <div class="b4u-dmkt-item">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-email"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 0 · Instant</b><em>Sent 99.4%</em></div>
                <strong>Welcome &amp; Capability Overview</strong>
              </div>
            </div>
            <div class="b4u-dmkt-item">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 3 · Case Proof</b><em>Opened 64%</em></div>
                <strong>Industry Case Study Matched to Interest</strong>
              </div>
            </div>
            <div class="b4u-dmkt-item b4u-dmkt-item--goal">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-user-check"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 7 · Conversion</b><em>CRM Synced ✓</em></div>
                <strong>Consultation Invite &amp; Deal Activity Logged</strong>
              </div>
            </div>
          </div>
          <div class="b4u-dmkt-funnel">
            <div class="b4u-dmkt-bar"><span>Delivered</span><i><b style="--w:99%"></b></i><strong>99.4%</strong></div>
            <div class="b4u-dmkt-bar"><span>Opened</span><i><b style="--w:66%"></b></i><strong>64.2%</strong></div>
            <div class="b4u-dmkt-bar b4u-dmkt-bar--ok"><span>CRM Engaged</span><i><b style="--w:38%"></b></i><strong>28.5%</strong></div>
          </div>
        </div>
      </div>
    </div>
  </section></div></section>
</main>
<?php get_footer(); ?>