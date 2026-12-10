<?php
/**
 * Template Name: Build4U: Home
 * Template Post Type: page
 *
 * Build4U page template for /. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/home.css. Page script: js/home.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'home' );
get_header();
ob_start();
?>
<main id="main">
  <section class="hero">
    <div class="hero-spotlight" aria-hidden="true"></div>
    <div class="hero-glow a" aria-hidden="true"></div>
    <div class="hero-glow b" aria-hidden="true"></div>
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="hero-kicker">
          <span class="pulse" aria-hidden="true"></span>CRM · Websites · Organic Search · Automation</span>
        <h1 class="hero-title">Built for leads. Wired to your <span class="underline-wrap">
            <em>CRM.</em>
            <svg viewBox="0 0 200 14" preserveAspectRatio="none" aria-hidden="true">
              <path d="M2 10 C 50 2, 150 2, 198 9"></path></svg></span></h1>
        <p class="hero-desc">We provide the CRM solution and connect it to your website. Forms in your own theme create CRM leads, pages load fast without plugin bloat, and organic search and automation bring the next customer in.</p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Get free CRM consultation
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          <a href="#crm-connection" class="btn btn-line">See how the CRM connects
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="m6 9 6 6 6-6"></path></svg></a></div>
        <div class="hero-ctas secondary">
          <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">Chat on WhatsApp
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a>
          <a href="#problems" class="btn btn-line">See the problems we fix
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="m6 9 6 6 6-6"></path></svg></a></div>
        <ul class="trust-list">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>CRM connected to your website</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Our own plugins, not market plugins</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Payments without WooCommerce</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Transparent reporting, no lock-in</li></ul></div>
      <div class="hero-visual">
        <div class="crm" aria-label="Build4U CRM dashboard preview">
          <div class="crm-top">
            <span class="crm-dots" aria-hidden="true">
              <i></i>
              <i></i>
              <i></i></span>
            <span class="crm-title">Build4U CRM · Growth overview</span>
            <span class="crm-live">
              <span aria-hidden="true"></span>Live</span></div>
          <div class="crm-kpis">
            <div class="kpi">
              <small>Leads today</small>
              <b>
                <span class="">128</span></b>
              <em>▲ 24%</em></div>
            <div class="kpi">
              <small>Pipeline value</small>
              <b>₹4.2L</b>
              <em>▲ 18%</em></div>
            <div class="kpi">
              <small>Conversion</small>
              <b>
                <span class="">3.7%</span></b>
              <em>▲ 1.2x</em></div></div>
          <div class="crm-block">
            <div class="crm-block-head">
              <span>Leads trend</span>
              <span>Last 14 days</span></div>
            <svg class="line-chart" viewBox="0 0 600 96" role="img" aria-label="Leads trend over the last 14 days">
              <defs>
                <linearGradient id="leadFill" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%" stop-color="#00D2FF" stop-opacity="0.35"></stop>
                  <stop offset="100%" stop-color="#00D2FF" stop-opacity="0"></stop></linearGradient></defs>
              <line class="grid-line" x1="0" x2="600" y1="24" y2="24"></line>
              <line class="grid-line" x1="0" x2="600" y1="48" y2="48"></line>
              <line class="grid-line" x1="0" x2="600" y1="72" y2="72"></line>
              <path class="area in" d="M12.0 64.0 L56.3 59.6 L100.6 62.9 L144.9 54.1 L189.2 49.6 L233.5 51.9 L277.8 44.1 L322.2 46.3 L366.5 38.6 L410.8 40.8 L455.1 31.9 L499.4 26.4 L543.7 29.7 L588.0 19.7 L588.0 96 L12 96 Z" fill="url(#leadFill)"></path>
              <path class="stroke in" d="M12.0 64.0 L56.3 59.6 L100.6 62.9 L144.9 54.1 L189.2 49.6 L233.5 51.9 L277.8 44.1 L322.2 46.3 L366.5 38.6 L410.8 40.8 L455.1 31.9 L499.4 26.4 L543.7 29.7 L588.0 19.7" pathLength="1" fill="none"></path>
              <circle class="dot in" cx="588" cy="19.714285714285722" r="5"></circle></svg></div>
          <div class="crm-row">
            <div class="crm-block">
              <div class="crm-block-head">
                <span>Lead sources</span></div>
              <div class="donut-wrap">
                <svg class="donut" width="96" height="96" viewBox="0 0 96 96" role="img" aria-label="Lead sources breakdown">
                  <g transform="rotate(-90 48 48)">
                    <circle cx="48" cy="48" r="42" fill="none" stroke="rgba(148,163,184,0.12)" stroke-width="12"></circle>
                    <circle cx="48" cy="48" r="42" fill="none" stroke="#00D2FF" stroke-width="12" pathLength="100" stroke-dasharray="46 54" stroke-dashoffset="0" class="donut-seg" style="transition-delay: 0ms;"></circle>
                    <circle cx="48" cy="48" r="42" fill="none" stroke="#38BDF8" stroke-width="12" pathLength="100" stroke-dasharray="24 76" stroke-dashoffset="-46" class="donut-seg" style="transition-delay: 180ms;"></circle>
                    <circle cx="48" cy="48" r="42" fill="none" stroke="#0284C7" stroke-width="12" pathLength="100" stroke-dasharray="18 82" stroke-dashoffset="-70" class="donut-seg" style="transition-delay: 360ms;"></circle>
                    <circle cx="48" cy="48" r="42" fill="none" stroke="#1E40AF" stroke-width="12" pathLength="100" stroke-dasharray="12 88" stroke-dashoffset="-88" class="donut-seg" style="transition-delay: 540ms;"></circle></g></svg>
                <ul class="legend">
                  <li>
                    <i style="background: rgb(0, 210, 255);"></i>WhatsApp
                    <b>46%</b></li>
                  <li>
                    <i style="background: rgb(56, 189, 248);"></i>Website
                    <b>24%</b></li>
                  <li>
                    <i style="background: rgb(2, 132, 199);"></i>Google Maps
                    <b>18%</b></li>
                  <li>
                    <i style="background: rgb(30, 64, 175);"></i>Meta Ads
                    <b>12%</b></li></ul></div></div>
            <div class="crm-block">
              <div class="crm-block-head">
                <span>Funnel</span>
                <span>This month</span></div>
              <div class="funnel">
                <div class="funnel-row">
                  <span class="funnel-label">Visitors</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width: 100%; transition-delay: 0ms;"></div></div>
                  <span class="funnel-val">6,000</span></div>
                <div class="funnel-row">
                  <span class="funnel-label">WhatsApp chats</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width: 62%; transition-delay: 120ms;"></div></div>
                  <span class="funnel-val">1,140</span></div>
                <div class="funnel-row">
                  <span class="funnel-label">Qualified leads</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width: 38%; transition-delay: 240ms;"></div></div>
                  <span class="funnel-val">222</span></div>
                <div class="funnel-row">
                  <span class="funnel-label">Consults booked</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width: 18%; transition-delay: 360ms;"></div></div>
                  <span class="funnel-val">96</span></div>
                <div class="funnel-row">
                  <span class="funnel-label">Deals won</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width: 8%; transition-delay: 480ms;"></div></div>
                  <span class="funnel-val">31</span></div></div></div></div>
          <div class="crm-block">
            <div class="crm-block-head">
              <span>Incoming qualified leads</span>
              <span>Auto-scored</span></div>
            <div class="feed-list">
              <div class="feed-item">
                <span class="avatar">AV</span>
                <div class="feed-meta">
                  <b>Ananya Verma</b>
                  <small>Lucknow · Website redesign</small></div>
                <span class="score">92</span></div>
              <div class="feed-item">
                <span class="avatar">RG</span>
                <div class="feed-meta">
                  <b>Rohit Gupta</b>
                  <small>Kanpur · WhatsApp API</small></div>
                <span class="score">88</span></div>
              <div class="feed-item">
                <span class="avatar">PS</span>
                <div class="feed-meta">
                  <b>Priya Singh</b>
                  <small>Noida · Google Maps SEO</small></div>
                <span class="score">81</span></div></div></div>
          <p class="crm-note">Demo data for illustration</p></div>
        <div class="float-badge top">
          <span class="pulse" aria-hidden="true"></span>
          <div>
            <b>Official WhatsApp Business Platform</b>
            <small>Opt-in, template-based messaging</small></div></div>
        <button type="button" class="float-badge bottom">
          <span class="play-disc">
            <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
          <div>
            <b>Get a free CRM consultation</b>
            <small>Forms, leads and follow-up</small></div></button></div></div></section>
  <section class="marquee-band" aria-label="Our services">
    <div class="marquee">
      <div class="marquee-track">
        <div class="marquee-set">
          <a href="/services/crm4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>CRM4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/website4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Website4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/seo4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SEO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/whatsapp4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>WhatsApp4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/smo4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SMO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/marketing4u/" class="marquee-pill">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Marketing4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div>
        <div class="marquee-set" aria-hidden="true">
          <a href="/services/crm4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>CRM4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/website4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Website4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/seo4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SEO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/whatsapp4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>WhatsApp4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/smo4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>SMO4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/marketing4u/" class="marquee-pill" tabindex="-1">
            <span class="marquee-dot" aria-hidden="true"></span>
            <span>Marketing4U</span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></div></section>
  <section id="problems" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">The real problems</span>
        <h2 class="h2">The problems we are called in to fix</h2>
        <p>These are not hypothetical. They are the requests that arrive every week from businesses that already have a website, a CRM or an agency.</p></div>
      <div class="problem-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="problem-card">
            <span class="problem-tag">Lost leads</span>
            <h3 class="h3">Enquiries arrive and then vanish</h3>
            <p>A form lands in an inbox, a chat arrives on a staff phone, a call request is written on paper. By Friday nobody can say which enquiries were answered.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Every enquiry becomes a CRM lead with its source attached.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="problem-card">
            <span class="problem-tag">CRM branded forms</span>
            <h3 class="h3">The CRM sends customers to its own page</h3>
            <p>Most CRMs give you a hosted form with their URL and their branding. A visitor who was ready to enquire now has to leave your website to fill it in.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Forms are built in your theme. The CRM receives the lead behind the scenes.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="problem-card">
            <span class="problem-tag">Plugin bloat</span>
            <h3 class="h3">One plugin, twenty features, three used</h3>
            <p>A single marketplace plugin can ship sliders, pop-ups, forms, analytics and a builder. You use a fraction, but every visitor downloads all of it.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>A small plugin we write for your exact requirement.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="problem-card">
            <span class="problem-tag">WooCommerce</span>
            <h3 class="h3">A whole store just to take a payment</h3>
            <p>You wanted one gateway for a deposit or a subscription, and the answer was WooCommerce: products, carts, checkout templates and add-ons to maintain.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>The gateway is connected to your page. No store required.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 240ms;">
          <article class="problem-card">
            <span class="problem-tag">SEO promises</span>
            <h3 class="h3">“Page one in fifteen days”</h3>
            <p>Rankings that appear that fast are borrowed or bought. They fade quickly, and the domain carries the damage long after the invoice is paid.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>Research first, then content, with honest timelines.</span></p></article></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <article class="problem-card">
            <span class="problem-tag">No follow-up</span>
            <h3 class="h3">Marketing spends, memory forgets</h3>
            <p>There is no reminder, no owner and no stage. The lead that was not closed this week is quietly forgotten next week, and the campaign gets blamed.</p>
            <p class="problem-fix">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>
              <span>CRM automation owns the follow-up, not a person's memory.</span></p></article></div></div></div></section>
  <section id="services" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">What we do</span>
        <h2 class="h2">Six services. One connected system.</h2>
        <p>CRM first, then the website, organic search, WhatsApp, social and email that feed it. Start with one service or combine them.</p></div>
      <div class="svc-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
              <span class="svc-cat">CRM Solution &amp; Integration</span>
              <h3 class="h3">CRM4U</h3>
              <p class="svc-short">Every Lead in One Pipeline</p>
              <p>We provide the CRM solution and connect it to your website, so every form, WhatsApp chat and campaign reply becomes a lead your team can actually work.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Connect My CRM
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/crm4u/" class="link-arrow">Learn more about CRM4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
              <span class="svc-cat">Website Development</span>
              <h3 class="h3">Website4U</h3>
              <p class="svc-short">Fast, Secure, Connected Websites</p>
              <p>Business websites built on our own code and plugins, connected to your CRM, with payment gateways that do not need WooCommerce.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Build My Website
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/website4u/" class="link-arrow">Learn more about Website4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="11" cy="11" r="7"></circle>
                  <path d="m21 21-4.3-4.3"></path></svg></span>
              <span class="svc-cat">Search Engine Optimisation</span>
              <h3 class="h3">SEO4U</h3>
              <p class="svc-short">Rank on Real Search Behaviour</p>
              <p>Research-based SEO: we study what your buyers actually search, then build the pages, content and blogs that can rank for it.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Get My Keyword Research
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/seo4u/" class="link-arrow">Learn more about SEO4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
              <span class="svc-cat">WhatsApp Business API</span>
              <h3 class="h3">WhatsApp4U</h3>
              <p class="svc-short">Conversations That Convert</p>
              <p>The official WhatsApp Business Platform, connected to your website and CRM, with automation, approved templates and a shared team inbox.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Explore WhatsApp4U
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/whatsapp4u/" class="link-arrow">Learn more about WhatsApp4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="18" cy="5" r="3"></circle>
                  <circle cx="6" cy="12" r="3"></circle>
                  <circle cx="18" cy="19" r="3"></circle>
                  <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span>
              <span class="svc-cat">Social Media Optimisation</span>
              <h3 class="h3">SMO4U</h3>
              <p class="svc-short">Organic Social, Automated</p>
              <p>Organic social with automation behind it: a planned calendar, scheduled posting, reply automation and leads captured into your CRM.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Automate My Social Presence
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/smo4u/" class="link-arrow">Learn more about SMO4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div>
        <div class="reveal in col span3" style="transition-delay: 0ms;">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico">
                <svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span>
              <span class="svc-cat">Email &amp; Marketing Automation</span>
              <h3 class="h3">Marketing4U</h3>
              <p class="svc-short">Follow-Up That Never Forgets</p>
              <p>Consent-based email and marketing automation connected to your CRM, so every lead is nurtured until it is ready to buy.</p></div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Start Marketing Automation
                <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
              <a href="/services/marketing4u/" class="link-arrow">Learn more about Marketing4U <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></article></div></div></div></section>
  <section id="crm-connection" class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">CRM connection</span>
        <h2 class="h2">Your website keeps its theme. Your leads go to the CRM.</h2>
        <p>We do not give you a CRM form page. We connect your website to the CRM, so the form looks like your business and the lead still lands where your team works.</p></div>
      <ol class="flow">
        <li class="reveal in flow-step" style="transition-delay: 0ms;">
          <span class="flow-num">01</span>
          <h3>Visitor sends the form</h3>
          <p>A form, quote request or pop-up on your own page, in your own design, on your own domain.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 70ms;">
          <span class="flow-num">02</span>
          <h3>A lead is created</h3>
          <p>The CRM gets the lead with source, page, campaign and time attached. No email digging, no retyping.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 140ms;">
          <span class="flow-num">03</span>
          <h3>Automation takes over</h3>
          <p>Scoring, owner assignment, an instant acknowledgement and the first follow-up task, sent within seconds.</p></li>
        <li class="reveal in flow-step" style="transition-delay: 210ms;">
          <span class="flow-num">04</span>
          <h3>Your team sells</h3>
          <p>Calls, notes, quotes and stages live on one record, so reporting reflects what really happened.</p></li></ol>
      <div class="crm-split">
        <article class="crm-panel">
          <span class="crm-panel-label">What we connect</span>
          <h3 class="h3">Everything that produces a lead</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Website forms and landing pages</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp chats and enquiry buttons</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Call requests and brochure downloads</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Campaign replies from email and social</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Existing leads imported from Excel or an old CRM</li></ul></article>
        <article class="crm-panel is-accent">
          <span class="crm-panel-label">What stays yours</span>
          <h3 class="h3">Your design, your domain, your data</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Your fonts, colours, spacing and buttons</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No CRM-branded form page or redirect</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No iframe, no login wall, no third-party widget</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Consent text and privacy links you control</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Fast pages: the connection adds no heavy scripts</li></ul></article></div></div></section>
  <section id="no-plugins" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">No plugin bloat</span>
        <h2 class="h2">We write our own plugins. You load only what you use.</h2>
        <p>Market plugins are built for everybody's requirements, which is why they arrive with features you will never switch on. Every one of those features is code that runs, slows the site and can be exploited.</p></div>
      <div class="reveal in cmp-wrap table-wrap" style="transition-delay: 0ms;">
        <table>
          <caption class="sr-only">A market plugin compared with a plugin we develop</caption>
          <thead>
            <tr>
              <th scope="col">What it means for your site</th>
              <th scope="col" class="col-old">A market plugin</th>
              <th scope="col" class="col-new">Our own plugin</th></tr></thead>
          <tbody>
            <tr>
              <td class="first">Features shipped</td>
              <td class="bad">20+ features, most switched off</td>
              <td class="new good">Only the features your business uses</td></tr>
            <tr>
              <td class="first">Page weight</td>
              <td class="bad">Every visitor downloads all of it</td>
              <td class="new good">A few KB, loaded only where it is needed</td></tr>
            <tr>
              <td class="first">Security</td>
              <td class="bad">Public code, a known target, patched on the vendor's schedule</td>
              <td class="new good">Small, purpose-built code, ours to patch immediately</td></tr>
            <tr>
              <td class="first">Cost</td>
              <td class="bad">A licence per site, renewed every year</td>
              <td class="new good">One build you own, with the source</td></tr>
            <tr>
              <td class="first">Dependencies</td>
              <td class="bad">Must match a theme, builder or plugin version</td>
              <td class="new good">Written for your website only</td></tr></tbody></table></div>
      <div class="pay-grid">
        <article class="pay-card">
          <span class="pay-flag">The usual answer</span>
          <h3 class="h3">You want a payment gateway, so install WooCommerce</h3>
          <ul class="minus-list">
            <li>A product catalogue, cart and checkout you did not ask for</li>
            <li>Checkout templates and tax rules to configure</li>
            <li>Add-ons for the things the store does not do</li>
            <li>Another platform to update, back up and monitor</li></ul></article>
        <article class="pay-card is-accent">
          <span class="pay-flag">Our answer</span>
          <h3 class="h3">We connect the gateway directly to your website</h3>
          <ul class="tick-list">
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>Payments, deposits and subscriptions on your own page</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>The gateway confirms by webhook, so orders and CRM records are created automatically</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>No store platform, no cart, no checkout plugin</li>
            <li>
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg>WooCommerce only if you genuinely sell a catalogue</li></ul></article></div></div></section>
  <section id="seo-reality" class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Organic search</span>
        <h2 class="h2">SEO is research, not a one-day magic trick</h2>
        <p>It is not a fifteen-day fix and it is not a monthly switch. We analyse the website, study the searches your buyers actually type, and then earn the ranking with pages and content.</p></div>
      <div class="seo-split">
        <ol class="track">
          <li class="reveal in track-row" style="transition-delay: 0ms;">
            <span class="track-phase">Weeks 1–2</span>
            <div class="track-body">
              <h3>Analysis</h3>
              <p>Your website, competitors and the queries that already bring impressions. Nothing is written before this.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 70ms;">
            <span class="track-phase">Weeks 3–6</span>
            <div class="track-body">
              <h3>Structure and content</h3>
              <p>Technical fixes, page structure, titles, internal links and the first content cluster published.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 140ms;">
            <span class="track-phase">Months 2–4</span>
            <div class="track-body">
              <h3>Traction</h3>
              <p>Pages start earning impressions and clicks for lower-competition, high-intent searches.</p></div></li>
          <li class="reveal in track-row" style="transition-delay: 210ms;">
            <span class="track-phase">Month 4 onward</span>
            <div class="track-body">
              <h3>Compounding</h3>
              <p>Content and links accumulate, competitive terms move, and pages are refreshed rather than abandoned.</p></div></li></ol>
        <div class="reveal in kw-card" style="transition-delay: 0ms;">
          <span class="eyebrow">What we research</span>
          <h3 class="h3">The queries your buyers type</h3>
          <div class="kw-cloud">
            <span class="kw-chip">crm software for small business</span>
            <span class="kw-chip">crm integration with website</span>
            <span class="kw-chip">wordpress plugin development company</span>
            <span class="kw-chip">payment gateway integration without woocommerce</span>
            <span class="kw-chip">whatsapp business api provider</span>
            <span class="kw-chip">seo agency for manufacturers</span>
            <span class="kw-chip">google business profile optimisation</span>
            <span class="kw-chip">how to get more leads from website</span></div>
          <p class="fine">Sample research themes. Your own list is built from your market, your Search Console data and the questions your sales team answers.</p></div></div>
      <div class="reveal in seo-note" style="transition-delay: 0ms;">
        <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M12 6v6l4 2"></path></svg>
        <p>
          <strong>Honest expectation:</strong> first movement usually appears after six to twelve weeks of consistent work, and compounds for months after that. Anyone promising page one in fifteen days is selling a trick you will pay for twice.</p></div></div></section>
  <section id="automation" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Automation</span>
        <h2 class="h2">The repetitive work runs itself</h2>
        <p>Social posting, replies, follow-ups and reminders can be automated. Judgement, pricing and closing a deal cannot, so we automate the first and leave the second to your team.</p></div>
      <div class="auto-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="18" cy="5" r="3"></circle>
                <circle cx="6" cy="12" r="3"></circle>
                <circle cx="18" cy="19" r="3"></circle>
                <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span>
            <h3 class="h3">Social posting on schedule</h3>
            <p>One approved calendar, published automatically across your channels, so the profile never goes quiet in a busy month.</p></article></div>
        <div class="reveal in col" style="transition-delay: 50ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
            <h3 class="h3">Replies and DM capture</h3>
            <p>Common questions answered instantly, and real enquiries captured as CRM leads with the channel attached.</p></article></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span>
            <h3 class="h3">Email journeys</h3>
            <p>Welcome, quote follow-up, reminder and re-engagement sequences triggered by the CRM stage, not by memory.</p></article></div>
        <div class="reveal in col" style="transition-delay: 150ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
            <h3 class="h3">Lead routing and tasks</h3>
            <p>New leads assigned to the right person with a first-response task, so nobody waits for a Monday meeting.</p></article></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M3 3v18h18"></path>
                <path d="m7 14 4-4 3 3 5-6"></path></svg></span>
            <h3 class="h3">Reporting digests</h3>
            <p>A weekly summary of leads by source, unanswered conversations and campaigns worth repeating.</p></article></div>
        <div class="reveal in col" style="transition-delay: 250ms;">
          <article class="auto-card">
            <span class="auto-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></span>
            <h3 class="h3">Backups and update routine</h3>
            <p>Scheduled backups, monitored updates and a security review on a fixed cycle, not when something breaks.</p></article></div></div></div></section>
  <section class="section tight">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">At a glance</span>
        <h2 class="h2">Our offer, at a glance</h2>
        <p>Real counts from our current offer: services, plans, process steps and common questions.</p></div>
      <div class="count-band">
        <div class="count-tile">
          <b>6</b>
          <span>Digital services</span></div>
        <div class="count-tile">
          <b>3</b>
          <span>Plans to choose from</span></div>
        <div class="count-tile">
          <b>4</b>
          <span>Steps in our process</span></div>
        <div class="count-tile">
          <b>10</b>
          <span>Common questions answered</span></div></div></div></section>
  <section id="live-demo" class="section featured-demo">
    <div class="demo-glow" aria-hidden="true"></div>
    <div class="container split demo-split">
      <div class="reveal in" style="transition-delay: 0ms;">
        <span class="eyebrow">02 · Live demonstration</span>
        <h2 class="h2">Test how our WhatsApp bot converts incoming leads</h2>
        <p class="lead">Three quick questions qualify a lead and book a consultation in seconds. Try it below: tap an option to start the conversation.</p>
        <ul class="demo-points">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Runs on the official WhatsApp Business Platform</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Qualifies budget, requirement and timing</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg> Hands warm leads to your sales team</li></ul>
        <button type="button" class="btn btn-primary">Deploy this on your number
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div>
      <div class="reveal in" style="transition-delay: 120ms;">
        <div class="demo-frame">
          <span class="live-tag">
            <span class="pulse" aria-hidden="true"></span>LIVE</span>
          <div class="chat">
            <div class="chat-head">
              <div class="chat-avatar">B</div>
              <div>
                <b>Build4U Growth Assistant</b>
                <small>Official WhatsApp Business Platform · Online</small></div></div>
            <div class="chat-body" aria-live="polite">
              <div class="bubble bot">Welcome to Build4U. What is your primary digital growth objective this quarter?</div>
              <div class="chat-options">
                <button type="button" class="chat-option">Website &amp; SEO</button>
                <button type="button" class="chat-option">WhatsApp Business API</button>
                <button type="button" class="chat-option">CRM &amp; lead follow-up</button>
                <button type="button" class="chat-option">Social &amp; email marketing</button></div></div>
            <div class="chat-foot">
              <span>Demo conversation · 3 quick questions</span>
              <button type="button" class="restart">Restart</button></div></div></div>
        <p class="demo-hint">
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="m6 9 6 6 6-6"></path></svg> Tap an option to try it</p></div></div></section>
  <section id="solutions" class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Solutions</span>
        <h2 class="h2">Solutions built around business goals</h2>
        <p>Choose the outcome you want. We combine the right services to get there.</p></div>
      <div class="goal-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="goal-card">
            <h3 class="h3">Capture Every Lead</h3>
            <div class="chip-row">
              <span class="chip">CRM4U</span>
              <span class="chip">Website4U</span>
              <span class="chip">WhatsApp4U</span></div>
            <p>Forms, chats and calls become CRM leads with their source attached, so nothing is lost between the website, WhatsApp and the sales team.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 70ms;">
          <article class="goal-card">
            <h3 class="h3">Get Found by Buyers</h3>
            <div class="chip-row">
              <span class="chip">SEO4U</span>
              <span class="chip">Website4U</span></div>
            <p>Query research, technical fixes and content that earns rankings for the searches your customers actually type.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 140ms;">
          <article class="goal-card">
            <h3 class="h3">Follow Up Automatically</h3>
            <div class="chip-row">
              <span class="chip">CRM4U</span>
              <span class="chip">Marketing4U</span>
              <span class="chip">WhatsApp4U</span></div>
            <p>Instant acknowledgement, reminders, quote follow-up and re-engagement, triggered by the CRM instead of somebody's memory.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 210ms;">
          <article class="goal-card">
            <h3 class="h3">Sell Online Without WooCommerce</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span></div>
            <p>A gateway connected directly to your pages for payments, deposits and subscriptions, with orders and customers tracked in the CRM.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 280ms;">
          <article class="goal-card">
            <h3 class="h3">Grow B2B Sales</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span>
              <span class="chip">SEO4U</span>
              <span class="chip">SMO4U</span></div>
            <p>A credible B2B website, LinkedIn presence, search visibility and a pipeline that keeps decision-makers followed up.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div>
        <div class="reveal in col" style="transition-delay: 350ms;">
          <article class="goal-card">
            <h3 class="h3">Cut Plugin Risk</h3>
            <div class="chip-row">
              <span class="chip">Website4U</span>
              <span class="chip">CRM4U</span></div>
            <p>Replace stacked market plugins with small, purpose-built code: faster pages, fewer vulnerabilities and a clear update routine.</p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></article></div></div>
      <div class="center-cta">
        <a href="/solutions/" class="btn btn-line">See all solutions and industries
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></section>
  <section class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Why businesses choose us</span>
        <h2 class="h2">Why teams move their website and CRM to us</h2>
        <p>Less third-party code, fewer lost leads, and one team responsible for the website, the CRM and the follow-up in between.</p></div>
      <div class="why-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Our own plugins, not market plugins</h3>
            <p>We build lightweight plugins for the exact features you need. No twenty-feature plugin carrying code you never use, and no unknown update path.</p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Smaller attack surface, fewer vulnerabilities</h3>
            <p>Most WordPress incidents start in an outdated or bloated third-party plugin. Less foreign code means fewer doors, and everything we ship is ours to patch.</p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Your design, your CRM</h3>
            <p>Forms and lead capture follow your website's theme. The CRM receives the lead behind the scenes, so your visitors never see someone else's branding.</p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Independent of third-party tools</h3>
            <p>No page builder, no form vendor, no store platform required. If a vendor changes its pricing or shutters a product, your website keeps working.</p></article></div>
        <div class="reveal in col" style="transition-delay: 240ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">Payments without WooCommerce</h3>
            <p>If you need a gateway, we connect the gateway. You do not install a store, products and a shelf of add-ons to accept one payment.</p></article></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <article class="why-card">
            <span class="why-ico">
              <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">SEO built on research, not promises</h3>
            <p>We study real search behaviour, map the queries to pages and produce the content. Honest timelines, no guaranteed rankings, reporting tied to enquiries.</p></article></div></div></div></section>
  <section class="section">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">How it works</span>
        <h2 class="h2">From first call to steady growth</h2>
        <p>A clear four-step process with agreed milestones and plain-language reporting.</p></div>
      <div class="steps">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">01</span></div>
            <h3>Discover</h3>
            <p>Understand your business, audience, problems and growth objectives.</p></div></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">02</span></div>
            <h3>Plan</h3>
            <p>Create the website, communication and marketing strategy.</p></div></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">03</span></div>
            <h3>Build &amp; Launch</h3>
            <p>Design, develop, integrate, test and deploy the required solutions.</p></div></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <div class="step">
            <div class="step-top">
              <span class="step-num">04</span></div>
            <h3>Optimise &amp; Grow</h3>
            <p>Measure results and continuously improve campaigns, content and conversion.</p></div></div></div></div></section>
  <section class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">Flexible plans</span>
        <h2 class="h2">Predictable packages, quoted to your scope</h2>
        <p>Every business is different, so every plan is quoted to your scope. No lock-in, and no surprise licence fees for plugins.</p></div>
      <div class="pricing-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <div class="price">
            <h3>Starter</h3>
            <p class="price-desc">For small businesses putting their presence and lead capture in place.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Business website or landing page</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Theme-native enquiry forms connected to your CRM</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Google Business Profile setup</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp chat button with lead logging</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Analytics and conversion tracking</li></ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
        <div class="reveal in col" style="transition-delay: 100ms;">
          <div class="price hot">
            <span class="hot-pill">Recommended</span>
            <h3>Growth</h3>
            <p class="price-desc">For businesses actively generating, capturing and nurturing leads.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Everything in Starter</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>CRM pipeline, lead scoring and follow-up automation</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Research-based SEO: keyword map, pages and content</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Social media automation and scheduling</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Email nurture sequences connected to the CRM</li></ul>
            <button type="button" class="btn btn-primary btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
        <div class="reveal in col" style="transition-delay: 200ms;">
          <div class="price">
            <h3>Scale</h3>
            <p class="price-desc">For businesses that need deeper automation, integrations and ongoing optimisation.</p>
            <div class="price-cost custom">Custom quote</div>
            <p class="price-note">Scoped to your business</p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Everything in Growth</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>WhatsApp Business Platform with automation</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Custom plugin development for your workflows</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Payment gateway and billing integrations</li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M20 6 9 17l-5-5"></path></svg>Conversion optimisation and reporting dashboards</li></ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div>
      <div class="center-cta">
        <a href="/pricing/" class="btn btn-line">Compare plans in detail
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></section>
  <section class="section">
    <div class="container">
      <div class="reveal in notice" style="transition-delay: 0ms;">
        <div>
          <span class="eyebrow">Case studies</span>
          <h2 class="h2 sm">Verified results only</h2>
          <p>We publish case studies with client approval and verified numbers. Our first approved case studies will appear here once clients have signed off on them.</p></div>
        <div class="btns">
          <a href="/case-studies/" class="btn btn-line">View case studies
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <button type="button" class="btn btn-ghost">Discuss a similar project
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div></section>
  <section class="section tight">
    <div class="container">
      <div class="reveal in ready-card" style="transition-delay: 0ms;">
        <div class="ready-copy">
          <span class="eyebrow">Free checklist</span>
          <h2>Not ready to start yet?</h2>
          <p>Get your free digital presence checklist and see where you stand today.</p>
          <div class="hero-ctas">
            <a href="/resources/" class="btn btn-primary">Open the checklist
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">Chat on WhatsApp
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a></div></div>
        <ul class="ready-list" aria-label="Checklist preview">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Website loads quickly on mobile phones</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Homepage clearly says what you do and who you serve</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Enquiry form matches your website theme, not a third-party page</li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M20 6 9 17l-5-5"></path></svg>Website forms create a lead in your CRM automatically</li>
          <li class="more">+ 12 more checks in the full checklist</li></ul></div></div></section>
  <section id="faq" class="section">
    <div class="container faq-split">
      <div class="reveal in faq-aside" style="transition-delay: 0ms;">
        <span class="eyebrow">Frequently asked questions</span>
        <h2>Got questions? We have answers.</h2>
        <p>Everything about our services, onboarding and how we work with you.</p>
        <div class="faq-contact">
          <h3 class="h3">Still need help? Contact us</h3>
          <ul>
            <li>
              <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg> WhatsApp us</a></li>
            <li>
              <a href="tel:+917007607191">
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> +91 700 760 7191</a></li>
            <li>
              <a href="mailto:support@build4u.in">
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 6-10 7L2 6"></path></svg> support@build4u.in</a></li>
            <li>
              <span>
                <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                  <circle cx="12" cy="10" r="3"></circle></svg> MIG-49, Barra-6, Kanpur (UP) 208027, India</span></li></ul></div>
        <button type="button" class="btn btn-ghost">Request a consultation
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div>
      <div class="reveal in" style="transition-delay: 120ms;">
        <div class="faq-list">
          <div class="faq open">
            <button type="button" class="faq-q" aria-expanded="true">
              <span>What do you mean by a CRM solution?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>We set up a CRM and connect your website, forms, WhatsApp and campaigns to it. Enquiries become leads with their source attached, and follow-up is tracked instead of remembered. We also connect the CRM you already use.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Will the forms on my website look like my website or like the CRM?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Like your website. Forms are built with your own theme, fonts and buttons, and visitors never leave the page. The CRM receives the lead in the background, so there is no CRM-branded form page.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you use WordPress plugins?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Rarely. We develop our own plugins for forms, payments, CRM sync and similar jobs, because a market plugin usually carries features you do not need, extra scripts, and a long history of vulnerabilities.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>You said you do not need WooCommerce for payments. How?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>WooCommerce is a store platform. If you only need a payment, deposit or subscription, we connect the gateway directly to your own page. A payment then becomes an order, a receipt and a CRM activity without a store to maintain.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Why not use one big plugin that does everything?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Because you pay for it on every page view. A plugin with twenty features, when you use three, loads code you never asked for, slows the site down and adds attack surface. A small purpose-built plugin loads only what matters.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>How long does SEO take?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>SEO is research-based work and it takes time. We spend the first weeks analysing your website, competitors and the queries your buyers type, then produce the pages and blogs. Movement usually appears from six to twelve weeks and compounds after that. It is not a one-day solution or a fifteen-day fix.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you guarantee first-page rankings?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>No. Nobody controls search results. We commit to the research, the content and transparent reporting, and we explain every change we make.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Do you automate social media?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Yes. We plan the content and then automate scheduling, publishing, replies to common questions, comment and DM flows and lead capture into your CRM. Real conversations are handed to a person.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>Are we dependent on third-party tools after this?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>As little as possible. Your website runs on code you own, your CRM holds your data, and integrations are documented. You are not locked to a page builder, a form vendor or us.</div></div></div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false">
              <span>How do I start?</span>
              <span class="faq-ico" aria-hidden="true">
                <i></i>
                <i></i></span></button>
            <div class="faq-a">
              <div>Book a free digital presence assessment. We review your website, enquiries and search visibility, then tell you what to fix first, including when a smaller first step makes more sense.</div></div></div></div></div></div></section>
  <section id="contact" class="section">
    <div class="container">
      <div class="reveal in talk-card" style="transition-delay: 0ms;">
        <div class="talk-main">
          <span class="eyebrow">Let’s talk about your business</span>
          <h2>Get a clear recommendation and quote</h2>
          <ol class="talk-steps">
            <li>
              <span class="talk-num" aria-hidden="true">01</span>
              <span>We review your requirement</span></li>
            <li>
              <span class="talk-num" aria-hidden="true">02</span>
              <span>We contact you the way you prefer</span></li>
            <li>
              <span class="talk-num" aria-hidden="true">03</span>
              <span>You receive a clear recommendation and quote</span></li></ol>
          <div class="hero-ctas">
            <button type="button" class="btn btn-primary">Request consultation
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
            <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">WhatsApp us
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a></div></div>
        <aside class="talk-side">
          <svg class="icon " width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <h3>Honest advice, always</h3>
          <p>We will tell you what your business needs, including when a smaller first step makes more sense. We do not make guaranteed-ranking promises.</p></aside></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
