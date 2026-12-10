<?php
/**
 * Template Name: Build4U: Services
 * Template Post Type: page
 *
 * Build4U page template for /services/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/services.css. Page script: js/services.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'services' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero services-hero">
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
              <span aria-current="page">Services</span></li></ol></nav>
        <span class="eyebrow">Digital services</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">CRM,</span> <span class="ph-word" style="--i: 1;">website,</span> <span class="ph-word" style="--i: 2;">organic</span> <span class="ph-word" style="--i: 3;">search,</span> <span class="ph-word" style="--i: 4;">WhatsApp,</span> <span class="ph-word" style="--i: 5;">social</span> <span class="ph-word" style="--i: 6;">and</span> <span class="ph-word" style="--i: 7;">email,</span> <span class="ph-word" style="--i: 8;">built</span> <span class="ph-word" style="--i: 9;">as</span> <span class="ph-word" style="--i: 10;">one</span> <span class="ph-word" style="--i: 11;">system</span></h1>
        <p class="lead">We provide the CRM solution and connect it to your website, then build the channels that feed it. Start with one service or combine them.</p></div>
      <div class="page-aside">
        <nav class="svc-index" aria-label="Our services">
          <a href="/services/crm4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
            <span class="svc-index-text">
              <strong>CRM4U</strong>
              <small>Every Lead in One Pipeline</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/website4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
            <span class="svc-index-text">
              <strong>Website4U</strong>
              <small>Fast, Secure, Connected Websites</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/seo4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m21 21-4.3-4.3"></path></svg></span>
            <span class="svc-index-text">
              <strong>SEO4U</strong>
              <small>Rank on Real Search Behaviour</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/whatsapp4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
            <span class="svc-index-text">
              <strong>WhatsApp4U</strong>
              <small>Conversations That Convert</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/smo4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="18" cy="5" r="3"></circle>
                <circle cx="6" cy="12" r="3"></circle>
                <circle cx="18" cy="19" r="3"></circle>
                <path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path></svg></span>
            <span class="svc-index-text">
              <strong>SMO4U</strong>
              <small>Organic Social, Automated</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/marketing4u/" class="svc-index-row">
            <span class="bento-ico">
              <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path></svg></span>
            <span class="svc-index-text">
              <strong>Marketing4U</strong>
              <small>Follow-Up That Never Forgets</small></span>
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></nav></div></div></section>
  <section class="section tight">
    <div class="container">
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
      <div class="reveal in cta" style="transition-delay: 0ms;">
        <div>
          <h2>Not sure which service you need?</h2>
          <p>Our free digital presence assessment shows where to start, and what to fix first.</p></div>
        <div class="cta-actions">
          <button type="button" class="btn btn-primary">Get free consultation
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
