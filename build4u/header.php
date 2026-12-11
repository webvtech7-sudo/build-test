<?php
/**
 * Document head, opening body tag and (on Build4U pages) the shared site header:
 * top bar, navigation (from the Header menu) and the mobile drawer.
 *
 * Header styles: css/header.css. Page styles and scripts are added in the head too.
 * Used by every page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

$build4u_key   = build4u_current_page();
$build4u_data  = $build4u_key ? build4u_page_data( $build4u_key ) : null;
$build4u_base  = $build4u_data ? $build4u_data : build4u_page_data( '_fallback' );
$build4u_base  = $build4u_base ? $build4u_base : array();
$build4u_title = build4u_seo_title( $build4u_data );
$build4u_desc  = build4u_seo_description( $build4u_data );
?>
<?php if ( $build4u_data ) : ?>
<!doctype html>
<html <?php echo $build4u_data['htmlAttrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
<?php else : ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<?php endif; ?>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<script>
// Light is the default theme (set on <html> above). Restore an explicit choice
// before the first paint so a returning visitor never sees the other theme flash.
try {
	var b4uTheme = localStorage.getItem('build4u-theme');
	if (b4uTheme === 'light' || b4uTheme === 'dark') {
		document.documentElement.setAttribute('data-theme', b4uTheme);
	}
} catch (e) {}
</script>
<title><?php echo esc_html( $build4u_title ); ?></title>
<?php if ( '' !== $build4u_desc ) : ?>
<meta name="description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<meta property="og:title" content="<?php echo esc_attr( $build4u_title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<meta name="twitter:title" content="<?php echo esc_attr( $build4u_title ); ?>">
<meta name="twitter:description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<?php endif; ?>
<?php echo isset( $build4u_base['head_extra'] ) ? $build4u_base['head_extra'] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php build4u_seo_schema_output( $build4u_data ); ?>
<?php build4u_head_assets( $build4u_base ); ?>
<?php build4u_shell_css( $build4u_data ? true : false ); ?>
<?php build4u_page_css( $build4u_key ); ?>
<?php if ( ! $build4u_data ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
<?php endif; ?>
<?php if ( is_admin_bar_showing() ) : ?>
<style id="build4u-admin-bar">
body.admin-bar .site-header { top: 46px; }
@media (min-width: 783px) { body.admin-bar .site-header { top: 32px; } }
</style>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<?php if ( $build4u_data ) : ?>
<body <?php echo $build4u_data['bodyAttrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo is_admin_bar_showing() ? ' class="admin-bar"' : ''; ?>>
<?php else : ?>
<body <?php body_class(); ?>>
<?php endif; ?>
<?php wp_body_open(); ?>
<?php if ( $build4u_data ) : ?>
<?php
// The header is printed compact (no line breaks between tags): React hydrates
// #root and expects its exact markup. Source formatting stays here for readability.
ob_start();
?>
    
<div id="root">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="topbar">
    <span class="pulse" aria-hidden="true"></span><span><strong>Free CRM &amp; website assessment</strong> for SMEs, MSMEs and startups.</span><a href="/contact/">Get yours →</a>
  </div>
  <header class="site-header">
    <div class="container nav-inner">
      <a href="/" class="logo" aria-label="Build4U home"><span class="logo-mark"><svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="13" fill="#0b1322"></rect><rect x="10" y="27" width="6" height="11" rx="3" fill="#00d2ff" opacity="0.4"></rect><rect x="18" y="21" width="6" height="17" rx="3" fill="#00d2ff" opacity="0.65"></rect><rect x="26" y="15" width="6" height="23" rx="3" fill="#00d2ff" opacity="0.85"></rect><rect x="34" y="8" width="6" height="30" rx="3" fill="#00d2ff"></rect></svg></span>Build4U</a>
      <nav class="nav-links" aria-label="Primary">
        <?php build4u_render_desktop_nav(); ?></nav>
      <div class="nav-actions">
        <a href="/#live-demo" class="nav-demo"><span class="pulse" aria-hidden="true"></span>Live demo</a><button type="button" class="theme-toggle" aria-label="Switch to dark theme" title="Switch to dark theme"><svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg><span>Dark</span></button><button type="button" class="btn btn-ghost btn-sm nav-cta-desktop">Free consultation<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><button class="icon-btn" aria-label="Open menu" aria-expanded="false"><svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"></path></svg></button>
      </div>
    </div>
  </header>
  <div class="drawer-backdrop" aria-hidden="true">
  </div>
  <aside class="drawer" aria-hidden="true" aria-label="Mobile menu" data-lenis-prevent="true">
    <div class="drawer-head">
      <span class="logo"><span class="logo-mark"><svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="13" fill="#0b1322"></rect><rect x="10" y="27" width="6" height="11" rx="3" fill="#00d2ff" opacity="0.4"></rect><rect x="18" y="21" width="6" height="17" rx="3" fill="#00d2ff" opacity="0.65"></rect><rect x="26" y="15" width="6" height="23" rx="3" fill="#00d2ff" opacity="0.85"></rect><rect x="34" y="8" width="6" height="30" rx="3" fill="#00d2ff"></rect></svg></span>Build4U</span><button class="icon-btn" aria-label="Close menu"><svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    </div>
    <nav class="drawer-nav">
      <?php build4u_render_drawer_nav(); ?></nav>
    <button type="button" class="theme-toggle" aria-label="Switch to dark theme" title="Switch to dark theme"><svg class="icon " width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg><span>Dark</span></button><a class="btn btn-primary btn-block" href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">Chat on WhatsApp <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
  </aside>
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
<?php endif; ?>
