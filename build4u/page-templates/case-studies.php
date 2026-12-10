<?php
/**
 * Template Name: Build4U: Case Studies
 * Template Post Type: page
 *
 * Build4U page template for /case-studies/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/case-studies.css. Page script: js/case-studies.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'case-studies' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero plain-hero">
    <span class="ph-shape s1" data-depth="0.12" aria-hidden="true"></span><span class="ph-shape s2" data-depth="0.22" aria-hidden="true"></span><span class="ph-shape s3" data-depth="0.35" aria-hidden="true"></span>
    <div class="page-hero-glow" aria-hidden="true">
    </div>
    <div class="container page-hero-grid">
      <div class="page-hero-copy">
        <nav class="crumbs" aria-label="Breadcrumb">
          <ol>
            <li>
              <a href="/">Home</a><span class="crumb-sep" aria-hidden="true"><svg class="icon " width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"></path></svg></span>
            </li>
            <li>
              <span aria-current="page">Case Studies</span>
            </li>
          </ol>
        </nav>
        <span class="eyebrow">Case studies</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i:0">Verified</span> <span class="ph-word" style="--i:1">results,</span> <span class="ph-word" style="--i:2">published</span> <span class="ph-word" style="--i:3">with</span> <span class="ph-word" style="--i:4">client</span> <span class="ph-word" style="--i:5">approval</span>
        </h1>
        <p class="lead">
          We publish case studies only with client approval and verified numbers.
        </p>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary">Discuss a similar project<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
        </div>
      </div>
      <div class="page-aside">
        <div class="banner-dash" role="region" aria-label="Case study structure">
          <div class="bd-window">
            <div class="bd-bar" aria-hidden="true">
              <span></span><span></span><span></span><b>Case study structure</b>
            </div>
            <div class="bd-tiles">
              <div class="bd-tile">
                <small>Sections per case</small><strong>4</strong>
              </div>
              <div class="bd-tile">
                <small>Published</small><strong>Soon</strong>
              </div>
              <div class="bd-tile">
                <small>Approval</small><strong>Client first</strong>
              </div>
            </div>
            <div class="bd-chart" aria-hidden="true">
              <svg viewBox="0 0 400 120" preserveAspectRatio="none"><defs><linearGradient id="bdFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--accent);stop-opacity:0.35"></stop><stop offset="1" style="stop-color:var(--accent);stop-opacity:0"></stop></linearGradient></defs><path d="M0 92 C60 80 90 60 140 66 S230 40 280 44 S360 18 400 12 L400 120 L0 120 Z" fill="url(#bdFill)"></path><path d="M0 92 C60 80 90 60 140 66 S230 40 280 44 S360 18 400 12" fill="none" stroke-width="2.5" style="stroke:var(--accent)"></path></svg>
            </div>
            <ul class="bd-signals">
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Challenge
              </li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Approach
              </li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Verified results
              </li>
              <li>
                <span class="bd-dot" aria-hidden="true"></span>Client approval
              </li>
            </ul>
          </div>
          <div class="bd-chip">
            <small>Verified results</small><strong>Client approved</strong>
          </div>
          <p class="bd-note">
            Illustrative dashboard, not actual business performance.
          </p>
        </div>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="reveal notice" style="transition-delay:0ms">
        <div>
          <span class="eyebrow">Coming soon</span>
          <h2 class="h2 sm">
            Verified results only
          </h2>
          <p>
            Our first approved case studies will be published here. Each one will show the challenge, the approach, the verified results and the client’s approval.
          </p>
        </div>
      </div>
      <div class="reveal section-head" style="transition-delay:0ms">
        <span class="eyebrow">Case study structure</span>
        <h2 class="h2">
          What every case study covers
        </h2>
      </div>
      <div class="benefit-grid">
        <div class="reveal col" style="transition-delay:0ms">
          <article class="benefit">
            <h3 class="h3">
              Challenge
            </h3>
            <p>
              What the business was struggling with.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:70ms">
          <article class="benefit">
            <h3 class="h3">
              Approach
            </h3>
            <p>
              Which services were combined, and why.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:140ms">
          <article class="benefit">
            <h3 class="h3">
              Verified results
            </h3>
            <p>
              Numbers confirmed with the client.
            </p>
          </article>
        </div>
        <div class="reveal col" style="transition-delay:210ms">
          <article class="benefit">
            <h3 class="h3">
              Client approval
            </h3>
            <p>
              Published only with the client’s permission.
            </p>
          </article>
        </div>
      </div>
    </div>
  </section>
  <section class="section tight">
    <div class="container">
      <div class="reveal cta" style="transition-delay:0ms">
        <div>
          <h2>
            Discuss a similar project
          </h2>
          <p>
            Tell us about your business and we will show you what a similar project could look like.
          </p>
        </div>
        <div class="cta-actions">
          <button type="button" class="btn btn-primary">Discuss a similar project<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
