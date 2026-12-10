<?php
/**
 * Template Name: Build4U: Privacy Policy
 * Template Post Type: page
 *
 * Build4U page template for /privacy-policy/. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/privacy-policy.css. Page script: js/privacy-policy.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'privacy-policy' );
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
              <span aria-current="page">Privacy Policy</span>
            </li>
          </ol>
        </nav>
        <span class="eyebrow">Legal</span>
        <h1 class="page-title">
          <span class="ph-word" style="--i:0">Privacy</span> <span class="ph-word" style="--i:1">Policy</span>
        </h1>
        <p class="lead">
          How Build4U collects, uses and protects the details you share with us.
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
          Who we are
        </h2>
        <p>
          Build4U.in is owned by ASRSBot Technology, MIG-49, Barra-6, Kanpur (UP) 208027, India. Contact us at support@build4u.in.
        </p>
      </div>
      <div>
        <h2>
          What we collect
        </h2>
        <p>
          Details you choose to share through our forms or WhatsApp, such as your name, business name, phone number, email address and enquiry message.
        </p>
      </div>
      <div>
        <h2>
          How we use it
        </h2>
        <p>
          Only to respond to your enquiry, prepare a proposal and deliver the services you agree to. We do not sell personal data.
        </p>
      </div>
      <div>
        <h2>
          Consent
        </h2>
        <p>
          We collect details with your consent. You can withdraw consent at any time by emailing us.
        </p>
      </div>
      <div>
        <h2>
          Sharing
        </h2>
        <p>
          We share details only with service providers needed to deliver your service, such as email or messaging platforms, and only as necessary.
        </p>
      </div>
      <div>
        <h2>
          Retention and your rights
        </h2>
        <p>
          We keep details only as long as needed for the purpose. You can ask us to access, correct or delete your details by emailing us.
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
