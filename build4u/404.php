<?php
/**
 * 404 template: the Build4U 404 page. Header and footer are shared (header.php, footer.php).
 * Page styles: css/pages/404.css. Page script: js/404.js.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( '404' );
get_header();
ob_start();
?>
<main id="main">
  <section class="page-hero">
    <span class="ph-shape s1" data-depth="0.12" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <span class="ph-shape s2" data-depth="0.22" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <span class="ph-shape s3" data-depth="0.35" aria-hidden="true" style="transform: translate3d(0, 0.0px, 0);"></span>
    <div class="page-hero-glow" aria-hidden="true"></div>
    <div class="container page-hero-grid single">
      <div class="page-hero-copy">
        <h1 class="page-title">
          <span class="ph-word" style="--i: 0;">Page</span> <span class="ph-word" style="--i: 1;">not</span> <span class="ph-word" style="--i: 2;">found</span></h1>
        <p class="lead">The page you are looking for does not exist or has moved. Try one of our services or go back to the homepage.</p>
        <div class="hero-ctas">
          <a href="/" class="btn btn-primary">Back to homepage
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
          <a href="/services/" class="btn btn-line">Browse services
            <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
              <path d="M5 12h14M13 6l6 6-6 6"></path></svg></a></div></div></div></section></main>

<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
