<?php
/**
 * Template Name: Build4U: About
 * Template Post Type: page
 *
 * Build4U page template for /about/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/about.css. Page script: js/about.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'about' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero plain-hero">
    <span class="ph-shape s1" data-depth="0.12" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <span class="ph-shape s2" data-depth="0.22" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <span class="ph-shape s3" data-depth="0.35" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <div class="page-hero-glow" aria-hidden="true"></div>
    <div class="container page-hero-grid">
      <div class="page-hero-copy">
        <nav class="crumbs" aria-label="Breadcrumb">
          <ol>
            <li>
              <a href="/">Home</a>
              <span class="crumb-sep" aria-hidden="true">
                <svg class="icon " width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="m6 9 6 6 6-6"></path></svg></span></li>
            <li>
              <span aria-current="page">About</span></li></ol></nav>
        <span class="eyebrow">Technology + CRM + Marketing + Automation</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">About</span> <span class="ph-word" style="--i: 1;">Build4U</span></h1>
        <p class="lead">Build4U.in is owned by ASRSBot Technology. We provide the CRM solution, connect it to your website, and build the search, WhatsApp and marketing that feed it. Our own plugins, not market plugins.</p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Request consultation
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">WhatsApp us
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a></div></div>
      <div class="page-aside">
        <div class="banner-dash" role="region" aria-label="Build4U at a glance">
          <div class="bd-window">
            <div class="bd-bar" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
              <b>Build4U at a glance</b></div>
            <div class="bd-tiles">
              <div class="bd-tile">
                <small>Services</small>
                <strong>6</strong></div>
              <div class="bd-tile">
                <small>Plans</small>
                <strong>3</strong></div>
              <div class="bd-tile">
                <small>Base</small>
                <strong>Kanpur</strong></div></div>
            <div class="bd-chart" aria-hidden="true">
              <svg viewBox="0 0 400 120" preserveAspectRatio="none">
                <defs>
                  <linearGradient id="bdFill" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0" style="stop-color: var(--accent); stop-opacity: 0.35;"></stop>
                    <stop offset="1" style="stop-color: var(--accent); stop-opacity: 0;"></stop></linearGradient></defs>
                <path d="M0 92 C60 80 90 60 140 66 S230 40 280 44 S360 18 400 12 L400 120 L0 120 Z" fill="url(#bdFill)"></path>
                <path d="M0 92 C60 80 90 60 140 66 S230 40 280 44 S360 18 400 12" fill="none" stroke-width="2.5" style="stroke: var(--accent);"></path></svg></div>
            <ul class="bd-signals">
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Who we are</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>What we do</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Who we help</li></ul></div>
          <div class="bd-chip">
            <small>Owned by</small>
            <strong>ASRSBot Technology</strong></div>
          <p class="bd-note">Illustrative dashboard, not actual business performance.</p></div></div></div></section>
  <section class="section">
    <div class="container">
      <div class="about-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="benefit">
            <h3 class="h3">Who we are</h3>
            <p>Build4U.in is owned by ASRSBot Technology. We are a CRM and digital engineering team based in Kanpur, Uttar Pradesh, working with businesses across India.</p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="benefit">
            <h3 class="h3">What we do</h3>
            <p>We provide the CRM solution and connect it to your website, then build the website, search visibility, WhatsApp channel, social presence and follow-up that feed it.</p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="benefit">
            <h3 class="h3">Who we help</h3>
            <p>Indian SMEs, MSMEs, startups, manufacturers, traders, exporters, professional firms, local businesses and e-commerce brands.</p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="benefit">
            <h3 class="h3">How we work</h3>
            <p>Discover, plan, build and optimise, with agreed milestones and plain-language reporting. Each phase ends with something you can check.</p></article></div>
        <div class="reveal in col" style="transition-delay: 240ms;">
          <article class="benefit">
            <h3 class="h3">Our principles</h3>
            <p>Honest advice, no guaranteed-ranking promises, consent-based data collection, plain pricing components, and no lock-in to tools we control.</p></article></div>
        <div class="reveal in col" style="transition-delay: 300ms;">
          <article class="benefit">
            <h3 class="h3">Technology approach</h3>
            <p>We develop our own plugins instead of installing everything from a marketplace. Less third-party code means fewer vulnerabilities, faster pages and an update path we own.</p></article></div></div></div></section>
  <section class="section tight">
    <div class="container">
      <div class="reveal in cta" style="transition-delay: 0ms;">
        <div>
          <h2>Let’s discuss your goals</h2>
          <p>Visit us in Kanpur, or reach us at support@build4u.in.</p></div>
        <div class="cta-actions">
          <button type="button" class="btn btn-primary">Request consultation
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          <a href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." class="btn btn-ghost" target="_blank" rel="noopener noreferrer">WhatsApp us
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></a></div></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
