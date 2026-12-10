<?php
/**
 * Template Name: Build4U: Terms
 * Template Post Type: page
 *
 * Build4U page template for /terms/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/terms.css. Page script: js/terms.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'terms' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero">
    <span class="ph-shape s1" data-depth="0.12" aria-hidden="true"></span><span class="ph-shape s2" data-depth="0.22" aria-hidden="true"></span><span class="ph-shape s3" data-depth="0.35" aria-hidden="true"></span>
    <div class="page-hero-glow" aria-hidden="true">
    </div>
    <div class="container page-hero-grid single">
      <div class="page-hero-copy">
        <nav class="crumbs" aria-label="Breadcrumb">
          <ol>
            <li>
              <a href="/">Home</a><span class="crumb-sep" aria-hidden="true"><svg class="icon " width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"></path></svg></span>
            </li>
            <li>
              <span aria-current="page">Terms &amp; Conditions</span>
            </li>
          </ol>
        </nav>
        <span class="eyebrow">Legal</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i:0">Terms</span> <span class="ph-word" style="--i:1">&amp;</span> <span class="ph-word" style="--i:2">Conditions</span>
        </h1>
        <p class="lead">
          The terms for using the Build4U website and engaging our services.
        </p>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container narrow legal">
      <p class="fine">
        Last updated: <!-- -->7 December 2026
      </p>
      <div>
        <h2>
          Using this website
        </h2>
        <p>
          The website provides information about our services. It does not create a contract on its own.
        </p>
      </div>
      <div>
        <h2>
          Quotes and scope
        </h2>
        <p>
          Each engagement is quoted to your scope and delivered against the milestones agreed in the proposal.
        </p>
      </div>
      <div>
        <h2>
          Results
        </h2>
        <p>
          We give honest advice and do not guarantee specific rankings, traffic, sales or message outcomes.
        </p>
      </div>
      <div>
        <h2>
          Third-party platforms
        </h2>
        <p>
          Domain, hosting, WhatsApp/Meta messaging and email sending tools are provided by third parties and billed and governed by their providers.
        </p>
      </div>
      <div>
        <h2>
          Content
        </h2>
        <p>
          Content on this website belongs to Build4U unless stated otherwise. Please do not copy it without permission.
        </p>
      </div>
      <div>
        <h2>
          Governing law
        </h2>
        <p>
          These terms are governed by the laws of India.
        </p>
      </div>
      <p class="draft-note">
        Draft for review. Have your legal advisor check this text before publishing.
      </p>
    </div>
  </section>
</main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
