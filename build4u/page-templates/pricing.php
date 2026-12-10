<?php
/**
 * Template Name: Build4U: Pricing
 * Template Post Type: page
 *
 * Build4U page template for /pricing/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/pricing.css. Page script: js/pricing.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'pricing' );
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
              <span aria-current="page">Pricing</span></li></ol></nav>
        <span class="eyebrow">Pricing</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">Flexible</span> <span class="ph-word" style="--i: 1;">plans,</span> <span class="ph-word" style="--i: 2;">quoted</span> <span class="ph-word" style="--i: 3;">to</span> <span class="ph-word" style="--i: 4;">your</span> <span class="ph-word" style="--i: 5;">scope</span></h1>
        <p class="lead">Every business is different, so every plan is quoted to your scope. No lock-in.</p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Get custom quote
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
      <div class="page-aside">
        <div class="banner-dash" role="region" aria-label="Plan overview">
          <div class="bd-window">
            <div class="bd-bar" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
              <b>Plan overview</b></div>
            <div class="bd-tiles">
              <div class="bd-tile">
                <small>Plans</small>
                <strong>3</strong></div>
              <div class="bd-tile">
                <small>Quote parts</small>
                <strong>4</strong></div>
              <div class="bd-tile">
                <small>Lock-in</small>
                <strong>None</strong></div></div>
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
                <span class="bd-dot" aria-hidden="true"></span>One-time implementation</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Recurring service</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Third-party platform</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Optional add-ons</li></ul></div>
          <div class="bd-chip">
            <small>Pricing</small>
            <strong>Quoted to scope</strong></div>
          <p class="bd-note">Illustrative dashboard, not actual business performance.</p></div></div></div></section>
  <section class="section">
    <div class="container">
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
                <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div></div></section>
  <section class="section alt">
    <div class="container">
      <div class="reveal in section-head" style="transition-delay: 0ms;">
        <span class="eyebrow">What a quote can include</span>
        <h2 class="h2">Transparent cost components</h2></div>
      <div class="benefit-grid">
        <div class="reveal in col" style="transition-delay: 0ms;">
          <article class="benefit">
            <h3 class="h3">One-time implementation</h3>
            <p>Website, CRM connection, forms, payment gateway and integrations.</p></article></div>
        <div class="reveal in col" style="transition-delay: 60ms;">
          <article class="benefit">
            <h3 class="h3">Recurring service</h3>
            <p>SEO research and content, social automation, email follow-up, maintenance and support.</p></article></div>
        <div class="reveal in col" style="transition-delay: 120ms;">
          <article class="benefit">
            <h3 class="h3">Third-party platform</h3>
            <p>Domain, hosting, WhatsApp messaging and email sending, billed by the provider.</p></article></div>
        <div class="reveal in col" style="transition-delay: 180ms;">
          <article class="benefit">
            <h3 class="h3">Optional add-ons</h3>
            <p>Content writing, photography, paid ads management and extra integrations.</p></article></div></div>
      <p class="fine center">Specific prices are not listed because each quote is scoped to your business.</p></div></section>
  <section class="section tight">
    <div class="container">
      <div class="reveal in cta" style="transition-delay: 0ms;">
        <div>
          <h2>Get a custom quote</h2>
          <p>Share your goals and we will send a clear, itemised quote.</p></div>
        <div class="cta-actions">
          <button type="button" class="btn btn-primary">Get custom quote
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
