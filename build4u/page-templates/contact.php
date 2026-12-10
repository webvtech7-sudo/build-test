<?php
/**
 * Template Name: Build4U: Contact
 * Template Post Type: page
 *
 * Build4U page template for /contact/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/contact.css. Page script: js/contact.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'contact' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero contact-hero">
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
              <span aria-current="page">Contact</span></li></ol></nav>
        <span class="eyebrow">Contact</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">Let’s</span> <span class="ph-word" style="--i: 1;">talk</span> <span class="ph-word" style="--i: 2;">about</span> <span class="ph-word" style="--i: 3;">your</span> <span class="ph-word" style="--i: 4;">business</span></h1>
        <p class="lead">Tell us a little about your business. We review your requirement and reply the way you prefer.</p></div>
      <div class="page-aside">
        <div class="banner-dash contact-panel" role="region" aria-label="Explore Build4U">
          <div class="bd-window">
            <div class="bd-bar" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
              <b>Explore Build4U</b></div>
            <ul class="contact-panel-list">
              <li>
                <a href="/services/crm4u/">
                  <span class="channel-ico">
                    <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                      <circle cx="9" cy="7" r="4"></circle>
                      <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                  <span>
                    <strong>CRM4U</strong>
                    <small>Every Lead in One Pipeline</small></span></a></li>
              <li>
                <a href="/services/website4u/">
                  <span class="channel-ico">
                    <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <circle cx="12" cy="12" r="10"></circle>
                      <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></span>
                  <span>
                    <strong>Website4U</strong>
                    <small>Fast, Secure, Connected Websites</small></span></a></li>
              <li>
                <a href="/services/seo4u/">
                  <span class="channel-ico">
                    <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <circle cx="11" cy="11" r="7"></circle>
                      <path d="m21 21-4.3-4.3"></path></svg></span>
                  <span>
                    <strong>SEO4U</strong>
                    <small>Rank on Real Search Behaviour</small></span></a></li>
              <li>
                <a href="/services/whatsapp4u/">
                  <span class="channel-ico">
                    <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
                  <span>
                    <strong>WhatsApp4U</strong>
                    <small>Conversations That Convert</small></span></a></li>
              <li>
                <a href="/pricing/">
                  <span class="channel-ico">
                    <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
                  <span>
                    <strong>Pricing</strong>
                    <small>Plans scoped to your business</small></span></a></li></ul>
            <p class="contact-panel-hours">
              <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 6v6l4 2"></path></svg> Not sure yet? Start with a free digital presence assessment.</p></div></div></div></div></section>
  <section class="section contact-section">
    <div class="container contact-layout">
      <div class="reveal in" style="transition-delay: 0ms;">
        <div class="contact-info">
          <span class="eyebrow">Reach us directly</span>
          <h2 class="h3">Pick the channel that suits you</h2>
          <div class="channel-list">
            <a class="channel" href="https://wa.me/917007607191?text=Hello%2C%20I'd%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">
              <span class="channel-ico">
                <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg></span>
              <span>
                <strong>WhatsApp</strong>
                <small>Chat with our team</small></span></a>
            <a class="channel" href="tel:+917007607191">
              <span class="channel-ico">
                <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg></span>
              <span>
                <strong>Call</strong>
                <small>+91 700 760 7191</small></span></a>
            <a class="channel" href="mailto:support@build4u.in">
              <span class="channel-ico">
                <svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 6-10 7L2 6"></path></svg></span>
              <span>
                <strong>Email</strong>
                <small>support@build4u.in</small></span></a></div>
          <div class="channel-address">
            <svg class="icon " width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
              <circle cx="12" cy="10" r="3"></circle></svg>
            <span>MIG-49, Barra-6, Kanpur (UP) 208027, India</span></div>
          <p class="channel-hours">
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <circle cx="12" cy="12" r="10"></circle>
              <path d="M12 6v6l4 2"></path></svg> Replies within working hours, Monday to Saturday</p></div></div>
      <div class="reveal in" style="transition-delay: 100ms;">
        <form class="form-card">
          <h2 class="h3">Request consultation</h2>
          <div class="form-grid">
            <div class="field">
              <label for="c-name">Your name</label>
              <input id="c-name" required="" autocomplete="name" placeholder="e.g. Rahul Sharma" value=""></div>
            <div class="field">
              <label for="c-business">Business name</label>
              <input id="c-business" autocomplete="organization" placeholder="Your company" value=""></div>
            <div class="field">
              <label for="c-phone">WhatsApp / phone</label>
              <input id="c-phone" type="tel" required="" autocomplete="tel" placeholder="+91 98765 43210" value=""></div>
            <div class="field">
              <label for="c-email">Email</label>
              <input id="c-email" type="email" autocomplete="email" placeholder="you@company.com" value=""></div>
            <div class="field full">
              <label for="c-service">Service you are interested in</label>
              <select id="c-service">
                <option>Not sure yet</option>
                <option>CRM4U – CRM Solution &amp; Integration</option>
                <option>Website4U – Website Development</option>
                <option>SEO4U – Search Engine Optimisation</option>
                <option>WhatsApp4U – WhatsApp Business API</option>
                <option>SMO4U – Social Media Optimisation</option>
                <option>Marketing4U – Email Marketing</option></select></div>
            <div class="field">
              <label for="c-method">Preferred contact</label>
              <select id="c-method">
                <option>WhatsApp</option>
                <option>Phone call</option>
                <option>Email</option></select></div>
            <div class="field full">
              <label for="c-message">Message (optional)</label>
              <textarea id="c-message" rows="4" placeholder="Tell us about your goals"></textarea></div></div>
          <button type="submit" class="btn btn-primary btn-block">Send enquiry on WhatsApp <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
          <p class="fine">We use these details only to respond to your enquiry.</p></form></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
