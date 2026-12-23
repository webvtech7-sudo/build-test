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
<html <?php language_attributes(); ?> class="rd" data-theme="light">
<?php endif; ?>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="color-scheme" content="light">
<link rel="icon" type="image/png" href="<?php echo esc_url( build4u_theme_asset_url( 'assets/brand/icon.png' ) ); ?>">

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
<link rel="stylesheet" href="<?php echo esc_url( add_query_arg( 'v', build4u_asset_version( get_stylesheet_directory() . '/style.css' ), get_stylesheet_uri() ) ); ?>">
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
<body <?php body_class( 'rd' ); ?>>
<?php endif; ?>
<?php wp_body_open(); ?>
<?php if ( $build4u_data ) : ?>
<?php
// Keep template indentation out of the rendered header.
ob_start();
?>
    
<div id="root">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="topbar">
    <span class="pulse" aria-hidden="true"></span><span><strong>Free CRM &amp; website assessment</strong> for SMEs, MSMEs and startups.</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get yours →</a>
  </div>
  <header class="site-header">
    <div class="container nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="Build4U home"><?php echo build4u_brand_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
      <nav class="nav-links" aria-label="Primary">
        <?php build4u_render_desktop_nav(); ?></nav>
      <div class="nav-actions">
        <a href="<?php echo esc_url( home_url( '/#commandZone' ) ); ?>" class="nav-demo"><span class="pulse" aria-hidden="true"></span>Live demo</a><button type="button" class="btn btn-ghost btn-sm nav-cta-desktop">Free consultation<svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button><button type="button" class="icon-btn" aria-label="Open menu" aria-expanded="false" aria-controls="build4u-drawer"><svg class="icon " width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"></path></svg></button>
      </div>
    </div>
    <?php build4u_render_desktop_panels(); ?>
  </header>
  <div class="drawer-backdrop" aria-hidden="true">
  </div>
  <aside id="build4u-drawer" class="drawer" aria-hidden="true" aria-label="Mobile menu" data-lenis-prevent="true" inert>
    <div class="drawer-head">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="Build4U home"><?php echo build4u_brand_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a><button type="button" class="icon-btn" aria-label="Close menu"><svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    </div>
    <div class="drawer-promo"><span class="drawer-promo-icon"><?php echo build4u_navigation_icon( 'rocket', 29 ); ?></span><span><strong>Build Smarter. Grow Faster.</strong><small>End-to-end digital solutions for your business.</small></span></div>
    <nav class="drawer-nav" aria-label="Mobile navigation">
      <?php build4u_render_drawer_nav(); ?></nav>
    <div class="drawer-footer">
      <div class="drawer-help"><span class="drawer-help-icon"><?php echo build4u_navigation_icon( 'headset', 27 ); ?></span><span class="drawer-help-copy"><strong>Need Help?</strong><small>Our team is here to assist you.</small></span><a class="drawer-chat" href="https://wa.me/917007607191?text=Hello%2C%20I&#x27;d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer" aria-label="Live Chat on WhatsApp">Live Chat <?php echo build4u_navigation_icon( 'chevron-right', 12 ); ?></a></div>
      <a class="drawer-start" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo build4u_navigation_icon( 'rocket', 18 ); ?>Get Started</a>
    </div>
  </aside>
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>
<?php endif; ?>
