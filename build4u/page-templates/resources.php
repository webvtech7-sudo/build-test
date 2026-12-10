<?php
/**
 * Template Name: Build4U: Resources
 * Template Post Type: page
 *
 * Build4U page template for /resources/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/resources.css. Page script: js/resources.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'resources' );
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
              <span aria-current="page">Resources</span></li></ol></nav>
        <span class="eyebrow">Free resource</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">Free</span> <span class="ph-word" style="--i: 1;">digital</span> <span class="ph-word" style="--i: 2;">presence</span> <span class="ph-word" style="--i: 3;">checklist</span> <span class="ph-word" style="--i: 4;">for</span> <span class="ph-word" style="--i: 5;">SMEs</span></h1>
        <p class="lead">Tick what is already in place. Your score shows where to start.</p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Get a free review
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button></div></div>
      <div class="page-aside">
        <div class="banner-dash" role="region" aria-label="Your checklist">
          <div class="bd-window">
            <div class="bd-bar" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
              <b>Your checklist</b></div>
            <div class="bd-tiles">
              <div class="bd-tile">
                <small>Items</small>
                <strong>16</strong></div>
              <div class="bd-tile">
                <small>In place</small>
                <strong>0</strong></div>
              <div class="bd-tile">
                <small>Left to do</small>
                <strong>16</strong></div></div>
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
                <span class="bd-dot" aria-hidden="true"></span>Website loads quickly on mobile phones</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Homepage clearly says what you do and who you serve</li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Enquiry form matches your website theme, not a third-party page</li></ul></div>
          <div class="bd-chip">
            <small>Score</small>
            <strong>0 of 16</strong></div>
          <p class="bd-note">Illustrative dashboard, not actual business performance.</p></div></div></div></section>
  <section class="section">
    <div class="container narrow">
      <div class="score-card" aria-live="polite">
        <span class="score-label">In place</span>
        <span class="score-big">0
          <small> of 16</small></span>
        <div class="meter" aria-hidden="true">
          <i style="width: 0%;"></i></div></div>
      <ul class="check-list">
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Website loads quickly on mobile phones</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Homepage clearly says what you do and who you serve</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Enquiry form matches your website theme, not a third-party page</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Website forms create a lead in your CRM automatically</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Phone number and WhatsApp button visible on every page</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Every WhatsApp enquiry is logged as a lead, not left on a phone</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Google Business Profile claimed and up to date</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Business listed in relevant directories with the same name, address and phone</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Active on at least one social channel with a complete profile</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Social posting scheduled in advance, not done in bursts</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Service or product pages for your main offerings</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Customer reviews collected and shown on your site</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Email sign-up form that asks for consent</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Automated welcome or enquiry follow-up message</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Analytics installed to track visitors and enquiries</span></label></li>
        <li>
          <label class="check-item">
            <input type="checkbox">
            <span>Privacy policy and terms published</span></label></li></ul>
      <div class="btns center">
        <button type="button" class="btn btn-primary">Get help with my gaps <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
        <a href="/contact/" class="btn btn-line">Request website audit
          <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
