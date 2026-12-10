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
    <div class="hero-spotlight" aria-hidden="true">
    </div>
    <div class="hero-glow a" aria-hidden="true">
    </div>
    <div class="hero-glow b" aria-hidden="true">
    </div>
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="hero-kicker"><span class="pulse" aria-hidden="true"></span>Website · WhatsApp · SEO · Social · Email</span>
        <h1 class="hero-title">
          Build. Connect. Get Found. Engage.<!-- --> <span class="underline-wrap"><em>Grow.</em><svg viewBox="0 0 200 14" preserveAspectRatio="none" aria-hidden="true"><path d="M2 10 C 50 2, 150 2, 198 9"></path></svg></span>
        </h1>
        <p class="hero-desc">
          One digital partner for your website, WhatsApp communication, search visibility, social presence and email marketing.
        </p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Get free consultation<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="#services" class="btn btn-line">Explore our services<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"></path></svg></a>
        </div>
        <div class="hero-ctas secondary">
          <a href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">Chat on WhatsApp<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a><a href="#live-demo" class="btn btn-line">Try live bot demo<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"></path></svg></a>
        </div>
        <ul class="trust-list">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Free digital presence assessment
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Website &amp; SEO audits on request
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Plans sized for SMEs and startups
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Ongoing support after launch
          </li>
        </ul>
      </div>
      <div class="hero-visual">
        <div class="crm" aria-label="Build4U CRM dashboard preview">
          <div class="crm-top">
            <span class="crm-dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="crm-title">Build4U CRM · Growth overview</span><span class="crm-live"><span aria-hidden="true"></span>Live</span>
          </div>
          <div class="crm-kpis">
            <div class="kpi">
              <small>Leads today</small><b><span class="">0</span></b><em>▲ 24%</em>
            </div>
            <div class="kpi">
              <small>Pipeline value</small><b>₹4.2L</b><em>▲ 18%</em>
            </div>
            <div class="kpi">
              <small>Conversion</small><b><span class="">0.0<!-- -->%</span></b><em>▲ 1.2x</em>
            </div>
          </div>
          <div class="crm-block">
            <div class="crm-block-head">
              <span>Leads trend</span><span>Last 14 days</span>
            </div>
            <svg class="line-chart" viewBox="0 0 600 96" role="img" aria-label="Leads trend over the last 14 days"><defs><linearGradient id="leadFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#00D2FF" stop-opacity="0.35"></stop><stop offset="100%" stop-color="#00D2FF" stop-opacity="0"></stop></linearGradient></defs><line class="grid-line" x1="0" x2="600" y1="24" y2="24"></line><line class="grid-line" x1="0" x2="600" y1="48" y2="48"></line><line class="grid-line" x1="0" x2="600" y1="72" y2="72"></line><path class="area" d="M12.0 64.0 L56.3 59.6 L100.6 62.9 L144.9 54.1 L189.2 49.6 L233.5 51.9 L277.8 44.1 L322.2 46.3 L366.5 38.6 L410.8 40.8 L455.1 31.9 L499.4 26.4 L543.7 29.7 L588.0 19.7 L588.0 96 L12 96 Z" fill="url(#leadFill)"></path><path class="stroke" d="M12.0 64.0 L56.3 59.6 L100.6 62.9 L144.9 54.1 L189.2 49.6 L233.5 51.9 L277.8 44.1 L322.2 46.3 L366.5 38.6 L410.8 40.8 L455.1 31.9 L499.4 26.4 L543.7 29.7 L588.0 19.7" pathLength="1" fill="none"></path><circle class="dot" cx="588" cy="19.714285714285722" r="5"></circle></svg>
          </div>
          <div class="crm-row">
            <div class="crm-block">
              <div class="crm-block-head">
                <span>Lead sources</span>
              </div>
              <div class="donut-wrap">
                <svg class="donut" width="96" height="96" viewBox="0 0 96 96" role="img" aria-label="Lead sources breakdown"><g transform="rotate(-90 48 48)"><circle cx="48" cy="48" r="42" fill="none" stroke="rgba(148,163,184,0.12)" stroke-width="12"></circle><circle cx="48" cy="48" r="42" fill="none" stroke="#00D2FF" stroke-width="12" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="0" class="donut-seg" style="transition-delay:0ms"></circle><circle cx="48" cy="48" r="42" fill="none" stroke="#38BDF8" stroke-width="12" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="-46" class="donut-seg" style="transition-delay:180ms"></circle><circle cx="48" cy="48" r="42" fill="none" stroke="#0284C7" stroke-width="12" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="-70" class="donut-seg" style="transition-delay:360ms"></circle><circle cx="48" cy="48" r="42" fill="none" stroke="#1E40AF" stroke-width="12" pathLength="100" stroke-dasharray="0 100" stroke-dashoffset="-88" class="donut-seg" style="transition-delay:540ms"></circle></g></svg>
                <ul class="legend">
                  <li>
                    <i style="background:#00D2FF"></i>WhatsApp<b>46<!-- -->%</b>
                  </li>
                  <li>
                    <i style="background:#38BDF8"></i>Website<b>24<!-- -->%</b>
                  </li>
                  <li>
                    <i style="background:#0284C7"></i>Google Maps<b>18<!-- -->%</b>
                  </li>
                  <li>
                    <i style="background:#1E40AF"></i>Meta Ads<b>12<!-- -->%</b>
                  </li>
                </ul>
              </div>
            </div>
            <div class="crm-block">
              <div class="crm-block-head">
                <span>Funnel</span><span>This month</span>
              </div>
              <div class="funnel">
                <div class="funnel-row">
                  <span class="funnel-label">Visitors</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width:0%;transition-delay:0ms">
                    </div>
                  </div>
                  <span class="funnel-val">6,000</span>
                </div>
                <div class="funnel-row">
                  <span class="funnel-label">WhatsApp chats</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width:0%;transition-delay:120ms">
                    </div>
                  </div>
                  <span class="funnel-val">1,140</span>
                </div>
                <div class="funnel-row">
                  <span class="funnel-label">Qualified leads</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width:0%;transition-delay:240ms">
                    </div>
                  </div>
                  <span class="funnel-val">222</span>
                </div>
                <div class="funnel-row">
                  <span class="funnel-label">Consults booked</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width:0%;transition-delay:360ms">
                    </div>
                  </div>
                  <span class="funnel-val">96</span>
                </div>
                <div class="funnel-row">
                  <span class="funnel-label">Deals won</span>
                  <div class="funnel-track">
                    <div class="funnel-fill" style="width:0%;transition-delay:480ms">
                    </div>
                  </div>
                  <span class="funnel-val">31</span>
                </div>
              </div>
            </div>
          </div>
          <div class="crm-block">
            <div class="crm-block-head">
              <span>Incoming qualified leads</span><span>Auto-scored</span>
            </div>
            <div class="feed-list">
              <div class="feed-item">
                <span class="avatar">AV</span>
                <div class="feed-meta">
                  <b>Ananya Verma</b><small>Lucknow<!-- --> · <!-- -->Website redesign</small>
                </div>
                <span class="score">92</span>
              </div>
              <div class="feed-item">
                <span class="avatar">RG</span>
                <div class="feed-meta">
                  <b>Rohit Gupta</b><small>Kanpur<!-- --> · <!-- -->WhatsApp API</small>
                </div>
                <span class="score">88</span>
              </div>
              <div class="feed-item">
                <span class="avatar">PS</span>
                <div class="feed-meta">
                  <b>Priya Singh</b><small>Noida<!-- --> · <!-- -->Google Maps SEO</small>
                </div>
                <span class="score">81</span>
              </div>
            </div>
          </div>
          <p class="crm-note">
            Demo data for illustration
          </p>
        </div>
        <div class="float-badge top">
          <span class="pulse" aria-hidden="true"></span>
          <div>
            <b>Official WhatsApp Business Platform</b><small>Opt-in, template-based messaging</small>
          </div>
        </div>
        <button type="button" class="float-badge bottom"><span class="play-disc"><svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></span>
        <div>
          <b>Get a free consultation</b><small>Tailored to your business</small>
        </div>
        </button>
      </div>
    </div>
  </section>
  <section class="marquee-band" aria-label="Our five services">
    <div class="marquee">
      <div class="marquee-track">
        <div class="marquee-set">
          <a href="/services/website4u/" class="marquee-pill"><span class="marquee-dot" aria-hidden="true"></span><span>Website4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/whatsapp4u/" class="marquee-pill"><span class="marquee-dot" aria-hidden="true"></span><span>WhatsApp4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/seo4u/" class="marquee-pill"><span class="marquee-dot" aria-hidden="true"></span><span>SEO4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/smo4u/" class="marquee-pill"><span class="marquee-dot" aria-hidden="true"></span><span>SMO4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/marketing4u/" class="marquee-pill"><span class="marquee-dot" aria-hidden="true"></span><span>Marketing4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
        </div>
        <div class="marquee-set" aria-hidden="true">
          <a href="/services/website4u/" class="marquee-pill" tabindex="-1"><span class="marquee-dot" aria-hidden="true"></span><span>Website4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/whatsapp4u/" class="marquee-pill" tabindex="-1"><span class="marquee-dot" aria-hidden="true"></span><span>WhatsApp4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/seo4u/" class="marquee-pill" tabindex="-1"><span class="marquee-dot" aria-hidden="true"></span><span>SEO4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/smo4u/" class="marquee-pill" tabindex="-1"><span class="marquee-dot" aria-hidden="true"></span><span>SMO4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="/services/marketing4u/" class="marquee-pill" tabindex="-1"><span class="marquee-dot" aria-hidden="true"></span><span>Marketing4U</span><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
        </div>
      </div>
    </div>
  </section>
  <section id="services" class="section">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">Five ways to grow</span>
        <h2 class="h2">
          One ecosystem. Five ways to grow.
        </h2>
        <p>
          Start with one service or combine them. Each is built to work with the others.
        </p>
      </div>
      <div class="svc-grid">
        <div class="reveal col" style="transition-delay:0ms">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span><span class="svc-cat">Website Development</span>
              <h3 class="h3">
                Website4U
              </h3>
              <p class="svc-short">
                Build Your Digital Foundation
              </p>
              <p>
                Professional websites designed to attract visitors and convert them into enquiries.
              </p>
            </div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Build My Website<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="/services/website4u/" class="link-arrow">Learn more about <!-- -->Website4U<!-- --> <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:0ms">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span><span class="svc-cat">WhatsApp Business API</span>
              <h3 class="h3">
                WhatsApp4U
              </h3>
              <p class="svc-short">
                Turn Conversations Into Business
              </p>
              <p>
                Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform.
              </p>
            </div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Explore WhatsApp4U<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="/services/whatsapp4u/" class="link-arrow">Learn more about <!-- -->WhatsApp4U<!-- --> <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:0ms">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path></svg></span><span class="svc-cat">Search Engine Optimisation</span>
              <h3 class="h3">
                SEO4U
              </h3>
              <p class="svc-short">
                Get Found When Customers Search
              </p>
              <p>
                Build sustainable organic visibility and attract qualified search traffic.
              </p>
            </div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Get My SEO Audit<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="/services/seo4u/" class="link-arrow">Learn more about <!-- -->SEO4U<!-- --> <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>
          </article>
        </div>
        <div class="reveal col span3" style="transition-delay:0ms">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span><span class="svc-cat">Social Media Optimisation</span>
              <h3 class="h3">
                SMO4U
              </h3>
              <p class="svc-short">
                Strengthen Your Social Presence
              </p>
              <p>
                Improve your brand presence, content consistency and engagement across social channels.
              </p>
            </div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Improve My Social Presence<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="/services/smo4u/" class="link-arrow">Learn more about <!-- -->SMO4U<!-- --> <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>
          </article>
        </div>
        <div class="reveal col span3" style="transition-delay:0ms">
          <article class="bento-card svc-card">
            <div>
              <span class="bento-ico"><svg class="icon " width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span><span class="svc-cat">Email Marketing</span>
              <h3 class="h3">
                Marketing4U
              </h3>
              <p class="svc-short">
                Nurture Leads Into Customers
              </p>
              <p>
                Use targeted and automated email communication to engage prospects and existing customers.
              </p>
            </div>
            <div class="svc-actions">
              <button type="button" class="btn btn-primary">Start Email Marketing<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="/services/marketing4u/" class="link-arrow">Learn more about <!-- -->Marketing4U<!-- --> <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>
  <section class="section tight">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">At a glance</span>
        <h2 class="h2">
          Our offer, at a glance
        </h2>
        <p>
          Counts from our current offer: services, plans, process steps and common questions.
        </p>
      </div>
      <div class="count-band">
        <div class="count-tile">
          <b>0</b><span>Digital services</span>
        </div>
        <div class="count-tile">
          <b>0</b><span>Plans to choose from</span>
        </div>
        <div class="count-tile">
          <b>0</b><span>Steps in our process</span>
        </div>
        <div class="count-tile">
          <b>0</b><span>Common questions answered</span>
        </div>
      </div>
    </div>
  </section>
  <section id="live-demo" class="section featured-demo">
    <div class="demo-glow" aria-hidden="true">
    </div>
    <div class="container split demo-split">
      <div class="reveal" style="transition-delay:0ms">
        <span class="eyebrow">02 · Live demonstration</span>
        <h2 class="h2">
          Test how our WhatsApp bot converts incoming leads
        </h2>
        <p class="lead">
          Three quick questions qualify a lead and book a consultation in seconds. Try it below: tap an option to start the conversation.
        </p>
        <ul class="demo-points">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg> Runs on the official WhatsApp Business Platform
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg> Qualifies budget, requirement and timing
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg> Hands warm leads to your sales team
          </li>
        </ul>
        <button type="button" class="btn btn-primary">Deploy this on your number<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
      </div>
      <div class="reveal" style="transition-delay:120ms">
        <div class="demo-frame">
          <span class="live-tag"><span class="pulse" aria-hidden="true"></span>LIVE</span>
          <div class="chat">
            <div class="chat-head">
              <div class="chat-avatar">
                B
              </div>
              <div>
                <b>Build4U Growth Assistant</b><small>Official WhatsApp Business Platform · Online</small>
              </div>
            </div>
            <div class="chat-body" aria-live="polite">
              <div class="bubble bot">
                Welcome to Build4U. What is your primary digital growth objective this quarter?
              </div>
              <div class="chat-options">
                <button type="button" class="chat-option">Website &amp; SEO</button><button type="button" class="chat-option">WhatsApp Business API</button><button type="button" class="chat-option">Social &amp; email marketing</button>
              </div>
            </div>
            <div class="chat-foot">
              <span>Demo conversation · 3 quick questions</span><button type="button" class="restart">Restart</button>
            </div>
          </div>
        </div>
        <p class="demo-hint">
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"></path></svg> Tap an option to try it
        </p>
      </div>
    </div>
  </section>
  <section id="solutions" class="section">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">Solutions</span>
        <h2 class="h2">
          Solutions built around business goals
        </h2>
        <p>
          Choose the outcome you want. We combine the right services to get there.
        </p>
      </div>
      <div class="goal-grid">
        <div class="reveal col" style="transition-delay:0ms">
          <article class="goal-card">
            <h3 class="h3">
              Generate More Leads
            </h3>
            <div class="chip-row">
              <span class="chip">Website4U</span><span class="chip">SEO4U</span><span class="chip">WhatsApp4U</span>
            </div>
            <p>
              Get found in search, convert visitors on a fast website and continue the conversation instantly on WhatsApp.
            </p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:70ms">
          <article class="goal-card">
            <h3 class="h3">
              Improve Customer Communication
            </h3>
            <div class="chip-row">
              <span class="chip">WhatsApp4U</span><span class="chip">Marketing4U</span>
            </div>
            <p>
              Reach customers on the channel they prefer, with timely updates and organised follow-up.
            </p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:140ms">
          <article class="goal-card">
            <h3 class="h3">
              Build Online Presence
            </h3>
            <div class="chip-row">
              <span class="chip">Website4U</span><span class="chip">SEO4U</span><span class="chip">SMO4U</span>
            </div>
            <p>
              A credible website, visibility in search and a consistent social profile that reinforce each other.
            </p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:210ms">
          <article class="goal-card">
            <h3 class="h3">
              Grow B2B Sales
            </h3>
            <div class="chip-row">
              <span class="chip">Website4U</span><span class="chip">SMO4U</span><span class="chip">SEO4U</span><span class="chip">WhatsApp4U</span>
            </div>
            <p>
              A B2B website, a LinkedIn-focused social presence, search visibility and quick WhatsApp follow-up for decision-makers.
            </p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:280ms">
          <article class="goal-card">
            <h3 class="h3">
              Customer Retention
            </h3>
            <div class="chip-row">
              <span class="chip">WhatsApp4U</span><span class="chip">Marketing4U</span>
            </div>
            <p>
              Keep customers informed and engaged after the first sale, encouraging repeat orders.
            </p>
            <button type="button" class="btn btn-ghost btn-sm">Discuss this goal <svg class="icon " width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </article>
        </div>
      </div>
      <div class="center-cta">
        <a href="/solutions/" class="btn btn-line">See all solutions and industries<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
      </div>
    </div>
  </section>
  <section class="section alt">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">Why businesses choose us</span>
        <h2 class="h2">
          One partner. Planned together.
        </h2>
        <p>
          Built to make every channel work for the others, with clear reporting throughout.
        </p>
      </div>
      <div class="why-grid">
        <div class="reveal col" style="transition-delay:0ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              One partner, fewer handoffs
            </h3>
            <p>
              Website, WhatsApp, search, social and email are planned together, so your channels support each other instead of competing.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:60ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              Built around business goals
            </h3>
            <p>
              We start from enquiry, sales and retention targets, then choose the services that move them.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:120ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              Designed to capture leads
            </h3>
            <p>
              Clear calls to action, short forms and WhatsApp entry points on every important page.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:180ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              Mobile-first and search-friendly
            </h3>
            <p>
              Fast pages and a clean structure that work for customers on phones and for search engines.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:240ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              Integration and automation
            </h3>
            <p>
              Connect forms, WhatsApp, email and CRM so follow-up happens without manual copying.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:300ms">
          <article class="why-card">
            <span class="why-ico"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg></span>
            <h3 class="h3">
              Transparent, scalable delivery
            </h3>
            <p>
              A clear process, agreed milestones and ongoing support that grows with your business.
            </p>
          </article>
        </div>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">How it works</span>
        <h2 class="h2">
          From first call to steady growth
        </h2>
        <p>
          A clear four-step process with agreed milestones and plain-language reporting.
        </p>
      </div>
      <div class="steps">
        <div class="reveal col" style="transition-delay:0ms">
          <div class="step">
            <div class="step-top">
              <span class="step-num">01</span>
            </div>
            <h3>
              Discover
            </h3>
            <p>
              Understand your business, audience, problems and growth objectives.
            </p>
          </div>
        </div>
        <div class="reveal col" style="transition-delay:100ms">
          <div class="step">
            <div class="step-top">
              <span class="step-num">02</span>
            </div>
            <h3>
              Plan
            </h3>
            <p>
              Create the website, communication and marketing strategy.
            </p>
          </div>
        </div>
        <div class="reveal col" style="transition-delay:200ms">
          <div class="step">
            <div class="step-top">
              <span class="step-num">03</span>
            </div>
            <h3>
              Build &amp; Launch
            </h3>
            <p>
              Design, develop, integrate, test and deploy the required solutions.
            </p>
          </div>
        </div>
        <div class="reveal col" style="transition-delay:300ms">
          <div class="step">
            <div class="step-top">
              <span class="step-num">04</span>
            </div>
            <h3>
              Optimise &amp; Grow
            </h3>
            <p>
              Measure results and continuously improve campaigns, content and conversion.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="section alt">
    <div class="container">
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">Flexible plans</span>
        <h2 class="h2">
          Predictable packages, quoted to your scope
        </h2>
        <p>
          Every business is different, so every plan is quoted to your scope. No lock-in.
        </p>
      </div>
      <div class="pricing-grid">
        <div class="reveal col" style="transition-delay:0ms">
          <div class="price">
            <h3>
              Starter
            </h3>
            <p class="price-desc">
              For small businesses establishing their digital presence.
            </p>
            <div class="price-cost custom">
              Custom quote
            </div>
            <p class="price-note">
              Scoped to your business
            </p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Business website or landing page
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Google Business Profile setup
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>WhatsApp chat button
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Basic analytics
              </li>
            </ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </div>
        </div>
        <div class="reveal col" style="transition-delay:100ms">
          <div class="price hot">
            <span class="hot-pill">Recommended</span>
            <h3>
              Growth
            </h3>
            <p class="price-desc">
              For businesses actively generating and nurturing leads.
            </p>
            <div class="price-cost custom">
              Custom quote
            </div>
            <p class="price-note">
              Scoped to your business
            </p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Everything in Starter
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Ongoing SEO
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Social media optimisation
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Email newsletters and nurture
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>WhatsApp Business Platform setup
              </li>
            </ul>
            <button type="button" class="btn btn-primary btn-block">Get custom quote<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </div>
        </div>
        <div class="reveal col" style="transition-delay:200ms">
          <div class="price">
            <h3>
              Scale
            </h3>
            <p class="price-desc">
              For businesses needing higher automation, integrations and ongoing optimisation.
            </p>
            <div class="price-cost custom">
              Custom quote
            </div>
            <p class="price-note">
              Scoped to your business
            </p>
            <ul>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Everything in Growth
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>CRM and automation integrations
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Multi-user WhatsApp workflows
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Advanced segmentation
              </li>
              <li>
                <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Conversion optimisation
              </li>
            </ul>
            <button type="button" class="btn btn-ghost btn-block">Get custom quote<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          </div>
        </div>
      </div>
      <div class="center-cta">
        <a href="/pricing/" class="btn btn-line">Compare plans in detail<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="reveal notice" style="transition-delay:0ms">
        <div>
          <span class="eyebrow">Case studies</span>
          <h2 class="h2 sm">
            Verified results only
          </h2>
          <p>
            We publish case studies with client approval and verified numbers. Our first approved case studies will appear here once clients have signed off on them.
          </p>
        </div>
        <div class="btns">
          <a href="/case-studies/" class="btn btn-line">View case studies<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><button type="button" class="btn btn-ghost">Discuss a similar project<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
        </div>
      </div>
    </div>
  </section>
  <section class="section tight">
    <div class="container">
      <div class="reveal ready-card" style="transition-delay:0ms">
        <div class="ready-copy">
          <span class="eyebrow">Free checklist</span>
          <h2>
            Not ready to start yet?
          </h2>
          <p>
            Get your free digital presence checklist and see where you stand today.
          </p>
          <div class="hero-ctas">
            <a href="/resources/" class="btn btn-primary">Open the checklist<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a><a href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">Chat on WhatsApp<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a>
          </div>
        </div>
        <ul class="ready-list" aria-label="Checklist preview">
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Website loads quickly on mobile phones
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Homepage clearly says what you do and who you serve
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Phone number and WhatsApp button visible on every page
          </li>
          <li>
            <svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"></path></svg>Google Business Profile claimed and up to date
          </li>
          <li class="more">
            + <!-- -->8<!-- --> more checks in the full checklist
          </li>
        </ul>
      </div>
    </div>
  </section>
  <section id="faq" class="section">
    <div class="container faq-split">
      <div class="reveal faq-aside" style="transition-delay:0ms">
        <span class="eyebrow">Frequently asked questions</span>
        <h2>
          Got questions? We have answers.
        </h2>
        <p>
          Everything about our services, onboarding and how we work with you.
        </p>
        <div class="faq-contact">
          <h3 class="h3">
            Still need help? Contact us
          </h3>
          <ul>
            <li>
              <a href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg> WhatsApp us</a>
            </li>
            <li>
              <a href="tel:+917007607191"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> <!-- -->+91 700 760 7191</a>
            </li>
            <li>
              <a href="mailto:support@build4u.in"><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 6-10 7L2 6"></path></svg> <!-- -->support@build4u.in</a>
            </li>
            <li>
              <span><svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> <!-- -->MIG-49, Barra-6, Kanpur (UP) 208027, India</span>
            </li>
          </ul>
        </div>
        <button type="button" class="btn btn-ghost">Request a consultation<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
      </div>
      <div class="reveal" style="transition-delay:120ms">
        <div class="faq-list">
          <div class="faq open">
            <button type="button" class="faq-q" aria-expanded="true"><span>What digital services do you provide?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Website development (Website4U), WhatsApp Business API setup (WhatsApp4U), search engine optimisation (SEO4U), social media optimisation (SMO4U) and email marketing (Marketing4U).
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>Can I choose only one service?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Yes. Start with one service or combine them. Each is built to work with the others.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>Can you manage my website and digital marketing together?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Yes. We plan the website, communication and marketing together so your channels support each other.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>How do I know which service my business needs?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Start with a free digital presence assessment. We review where you are today and recommend what to do first.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>Do you work with small businesses?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Yes. Our plans are sized for SMEs, MSMEs and startups, as well as larger businesses with more complex needs.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>What information do you need before starting?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Your business details, goals, target customers, any existing website or social accounts, and brand assets such as logos and photos.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>How do project timelines work?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Each project has agreed milestones set out in the proposal. You approve each milestone before we move on.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>Do you provide ongoing support?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Yes. Support continues after launch, and recurring plans cover SEO, social, email, maintenance and reporting.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>Can existing websites be redesigned or optimised?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Yes. We can redesign a site or optimise the one you have, keeping what already works.
              </div>
            </div>
          </div>
          <div class="faq">
            <button type="button" class="faq-q" aria-expanded="false"><span>How can I request a proposal?</span><span class="faq-ico" aria-hidden="true"><i></i><i></i></span></button>
            <div class="faq-a">
              <div>
                Use the contact form, WhatsApp or email. We reply with a clear recommendation and quote.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="contact" class="section">
    <div class="container">
      <div class="reveal talk-card" style="transition-delay:0ms">
        <div class="talk-main">
          <span class="eyebrow">Let’s talk about your business</span>
          <h2>
            Get a clear recommendation and quote
          </h2>
          <ol class="talk-steps">
            <li>
              <span class="talk-num" aria-hidden="true">01</span><span>We review your requirement</span>
            </li>
            <li>
              <span class="talk-num" aria-hidden="true">02</span><span>We contact you the way you prefer</span>
            </li>
            <li>
              <span class="talk-num" aria-hidden="true">03</span><span>You receive a clear recommendation and quote</span>
            </li>
          </ol>
          <div class="hero-ctas">
            <button type="button" class="btn btn-primary">Request consultation<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><a href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">WhatsApp us<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a>
          </div>
        </div>
        <aside class="talk-side">
          <svg class="icon " width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <h3>
            Honest advice, always
          </h3>
          <p>
            We will tell you what your business needs, including when a smaller first step makes more sense. We do not make guaranteed-ranking promises.
          </p>
        </aside>
      </div>
    </div>
  </section>
</main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
