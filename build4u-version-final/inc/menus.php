<?php
/**
 * Navigation menus for the Build4U header and footer.
 *
 * The links are managed in Appearance > Menus. Each location below is a menu slot:
 *   primary            Header menu. Top-level items with children become the Services dropdown,
 *                      and the same menu feeds the mobile drawer. The item description (Description
 *                      field, shown in Screen Options) is the small line under each service.
 *   footer-services    Footer column "Services".
 *   footer-company     Footer column "Company".
 *   footer-resources   Footer column "Resources".
 *   footer-legal       Footer bottom links (Privacy Policy, Terms, WhatsApp).
 *
 * When a location has no menu assigned, the built-in links below are shown, so the site
 * looks the same before the menus are set up.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'build4u_register_menus' );

/**
 * Register the menu locations.
 */
function build4u_register_menus() {
	register_nav_menus(
		array(
			'primary'          => __( 'Header menu (Build4U)', 'build4u' ),
			'footer-services'  => __( 'Footer: Services column (Build4U)', 'build4u' ),
			'footer-company'   => __( 'Footer: Company column (Build4U)', 'build4u' ),
			'footer-resources' => __( 'Footer: Resources column (Build4U)', 'build4u' ),
			'footer-legal'     => __( 'Footer: bottom links (Build4U)', 'build4u' ),
		)
	);
}

/**
 * One menu entry in the tree used by the renderers.
 *
 * @param string $title    Link text.
 * @param string $url      Link address.
 * @param string $desc     Short line under the title (optional).
 * @param array  $children Child entries.
 * @return array
 */
function build4u_menu_node( $title, $url, $desc = '', $children = array() ) {
	if ( 0 === strpos( $url, '/' ) ) {
		$url = home_url( $url );
	}
	return array(
		'title'    => $title,
		'url'      => $url,
		'desc'     => $desc,
		'children' => $children,
	);
}

/**
 * Built-in links for each location. Used when the location has no menu.
 *
 * @param string $location Menu location.
 * @return array
 */
function build4u_menu_fallback( $location ) {
	$services = array(
		build4u_menu_node( 'CRM4U', '/services/crm4u/', 'Every Lead in One Pipeline' ),
		build4u_menu_node( 'Website4U', '/services/website4u/', 'Fast, Secure, Connected Websites' ),
		build4u_menu_node( 'SEO4U', '/services/seo4u/', 'Rank on Real Search Behaviour' ),
		build4u_menu_node( 'WhatsApp4U', '/services/whatsapp4u/', 'Conversations That Convert' ),
		build4u_menu_node( 'SMO4U', '/services/smo4u/', 'Organic Social, Automated' ),
		build4u_menu_node( 'Marketing4U', '/services/marketing4u/', 'Follow-Up That Never Forgets' ),
	);

	$fallbacks = array(
		'primary'          => array(
			build4u_menu_node( 'Services', '/services/', '', $services ),
			build4u_menu_node( 'Solutions', '/solutions/' ),
			build4u_menu_node( 'Case Studies', '/case-studies/' ),
			build4u_menu_node( 'Pricing', '/pricing/' ),
			build4u_menu_node( 'Resources', '/resources/' ),
			build4u_menu_node( 'About', '/about/' ),
			build4u_menu_node( 'Contact us', '/contact/' ),
		),
		'footer-services'  => array(
			build4u_menu_node( 'CRM4U', '/services/crm4u/' ),
			build4u_menu_node( 'Website4U', '/services/website4u/' ),
			build4u_menu_node( 'SEO4U', '/services/seo4u/' ),
			build4u_menu_node( 'WhatsApp4U', '/services/whatsapp4u/' ),
			build4u_menu_node( 'SMO4U', '/services/smo4u/' ),
			build4u_menu_node( 'Marketing4U', '/services/marketing4u/' ),
		),
		'footer-company'   => array(
			build4u_menu_node( 'About', '/about/' ),
			build4u_menu_node( 'Case Studies', '/case-studies/' ),
			build4u_menu_node( 'Contact', '/contact/' ),
		),
		'footer-resources' => array(
			build4u_menu_node( 'Digital presence checklist', '/resources/' ),
			build4u_menu_node( 'FAQs', '/#faq' ),
			build4u_menu_node( 'Pricing', '/pricing/' ),
			build4u_menu_node( 'Solutions', '/solutions/' ),
		),
		'footer-legal'     => array(
			build4u_menu_node( 'Privacy Policy', '/privacy-policy/' ),
			build4u_menu_node( 'Terms & Conditions', '/terms/' ),
			build4u_menu_node( 'WhatsApp', 'https://wa.me/917007607191?text=Hello%2C%20I\'d%20like%20to%20discuss%20digital%20services%20for%20my%20business.' ),
		),
	);

	return isset( $fallbacks[ $location ] ) ? $fallbacks[ $location ] : array();
}

/**
 * The menu of a location as a tree (top-level items, each with its children).
 * Falls back to the built-in links when no menu is assigned to the location.
 *
 * @param string $location Menu location.
 * @return array
 */
function build4u_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;
	$items     = $menu_id ? wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) ) : false;

	if ( empty( $items ) ) {
		return build4u_menu_fallback( $location );
	}

	$nodes = array();
	foreach ( $items as $item ) {
		$nodes[ (int) $item->ID ] = array(
			'title'    => $item->title,
			'url'      => $item->url,
			'desc'     => isset( $item->description ) ? (string) $item->description : '',
			'parent'   => (int) $item->menu_item_parent,
			'children' => array(),
		);
	}

	$top = array();
	foreach ( $nodes as $id => $node ) {
		if ( $node['parent'] && isset( $nodes[ $node['parent'] ] ) ) {
			$nodes[ $node['parent'] ]['children'][] = $id;
		} elseif ( ! $node['parent'] ) {
			$top[] = $id;
		}
	}

	$tree = array();
	foreach ( $top as $id ) {
		$children = array();
		foreach ( $nodes[ $id ]['children'] as $child_id ) {
			$children[] = build4u_menu_node( $nodes[ $child_id ]['title'], $nodes[ $child_id ]['url'], $nodes[ $child_id ]['desc'] );
		}
		$tree[] = build4u_menu_node( $nodes[ $id ]['title'], $nodes[ $id ]['url'], $nodes[ $id ]['desc'], $children );
	}

	return $tree;
}

/**
 * Inline SVG for navigation and service icons.
 *
 * @param string $name  Icon name: users, globe, search, message, share, send, target, arrow, check, clock.
 * @param int    $size  Width and height in pixels.
 * @param string $class Extra class names.
 * @return string
 */
function build4u_icon_svg( $name, $size = 20, $class = '' ) {
	if ( 'whatsapp' === $name ) {
		return build4u_whatsapp_icon( $size, $class );
	}
	$paths = array(
		'users'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
		'globe'   => '<circle cx="12" cy="12" r="10"></circle><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>',
		'search'  => '<circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path>',
		'message' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>',
		'share'   => '<circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"></path>',
		'send'    => '<path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"></path>',
		'target'  => '<circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle>',
		'check'   => '<path d="M20 6 9 17l-5-5"></path>',
		'clock'   => '<circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path>',
		'file'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h6"></path>',
		'tag'     => '<path d="M20 13 11 22 2 13V3h10l8 8a2 2 0 0 1 0 2Z"></path><circle cx="7" cy="8" r="1"></circle>',
		'play'    => '<circle cx="12" cy="12" r="10"></circle><path d="m10 8 6 4-6 4z"></path>',
		'info'    => '<circle cx="12" cy="12" r="10"></circle><path d="M12 11v6M12 7h.01"></path>',
		'mail'    => '<rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 6-10 7L2 6"></path>',
		'chevron' => '<path d="m6 9 6 6 6-6"></path>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"></path>',
	);
	$shape = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['target'];
	$class = '' === $class ? '' : ' ' . $class;

	return sprintf(
		'<svg class="icon%s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		$class,
		$size,
		$shape
	);
}

/**
 * Icons used by the reference navigation. Solid marks are deliberately separate
 * from the generic outline icons so the desktop and mobile treatments can differ.
 *
 * @param string $name  Icon name.
 * @param int    $size  Width and height in pixels.
 * @param string $class Extra class names.
 * @return string
 */
function build4u_navigation_icon( $name, $size = 24, $class = '' ) {
	$shapes = array(
		'code'      => '<path d="m8 5-6 7 6 7m8-14 6 7-6 7M14 3l-4 18" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"/>',
		'globe-solid' => '<circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M2 12h20M12 2c-3 3-4 6-4 10s1 7 4 10c3-3 4-6 4-10s-1-7-4-10Z" fill="none" stroke="#f1f8ff" stroke-width="1.65"/>',
		'search-solid' => '<circle cx="10.5" cy="10.5" r="7" fill="none" stroke="currentColor" stroke-width="3.2"/><path d="m16 16 5 5" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round"/>',
		'whatsapp-solid' => '<path d="M12 2a10 10 0 0 0-8.7 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z" fill="currentColor"/><path d="M8.1 6.8c.2-.3.4-.4.7-.4h.6c.2 0 .3.1.4.3l1 2.2c.1.2.1.4 0 .6l-.7.8c-.1.2-.1.3 0 .5.6 1.1 1.5 2 2.7 2.6.2.1.4.1.5-.1l.9-1c.2-.2.4-.3.6-.2l2.2 1c.2.1.3.2.3.4 0 .3 0 .7-.1 1-.4 1-1.1 1.5-2.2 1.4-3.1-.4-6.6-3.9-7.3-6.9-.2-.8 0-1.6.4-2.2Z" fill="#f1f8ff"/>',
		'whatsapp-outline' => '<path d="M20.5 11.7a8.4 8.4 0 0 1-8.4 8.4 8.3 8.3 0 0 1-3.8-.9L4 20.4l1.2-4.1a8.4 8.4 0 1 1 15.3-4.6Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 8.5c.2-.3.4-.4.6-.4h.5c.1 0 .3.1.3.2l.8 1.8c.1.2.1.3 0 .5l-.6.7c.5 1 1.3 1.7 2.3 2.2l.7-.8c.1-.1.3-.2.5-.1l1.8.8c.2.1.3.2.3.4 0 .3 0 .6-.1.8-.3.8-1 1.2-1.8 1.1-2.5-.3-5.3-3.1-5.8-5.5-.2-.6 0-1.2.3-1.7Z" fill="currentColor"/>',
		'share-solid' => '<path d="m6 12 12-7M6 12l12 7" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/><circle cx="5" cy="12" r="3.4" fill="currentColor"/><circle cx="18" cy="4.5" r="3.4" fill="currentColor"/><circle cx="18" cy="19.5" r="3.4" fill="currentColor"/>',
		'chart'     => '<path d="M3 15h4v6H3zm7-5h4v11h-4zm7-4h4v15h-4z" fill="currentColor"/><path d="m3 10 7-6 4 3 6-5m-4 0h4v4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
		'bolt'      => '<path d="M13.2 2 4 13h6l-.7 9 10-13h-6l.9-7Z" fill="currentColor" stroke="currentColor" stroke-width=".7" stroke-linejoin="round"/>',
		'badge'     => '<path d="m12 1 11 11-11 11L1 12 12 1Z" fill="currentColor"/><path d="m8 12 3 3 5-6" fill="none" stroke="#f1f8ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'check-circle' => '<circle cx="12" cy="12" r="10" fill="currentColor"/><path d="m7.5 12 3 3 6-6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'rocket'    => '<path d="M14.2 3.6C17 2 20 2 22 2c0 2 0 5-1.6 7.8-1.2 2.1-3 3.8-5.4 5.2l-4-4c1.4-2.4 3.1-4.2 5.2-5.4Z" fill="currentColor"/><path d="m10.6 9.5-4.8.7L3 13l4.8.8m6.7-.6-.7 4.8L11 21l-.8-4.8M6.2 16.2l-2 2m3.5-.5-1.8 1.8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="17.5" cy="6.5" r="1.6" fill="#fff"/>',
		'headset'   => '<path d="M3 13v-2a9 9 0 0 1 18 0v2M5 12H4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2Zm14 0h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2ZM20 18c0 2-2 3-5 3h-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M11 21h3" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/>',
		'grid'      => '<rect x="3" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="3" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="7" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="9" y="2" width="6" height="4" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M9 12h6m-6 4h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'tag'       => '<path d="M20 13 11 22 2 13V3h10l8 8a2 2 0 0 1 0 2Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="7" cy="8" r="1.3" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'file'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6M8 13h8M8 17h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m3 6 9 7 9-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'megaphone' => '<path d="M3 10v4l5 1 10 4V5L8 9l-5 1Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m8 15 1 5h3l-1-4M21 9v6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'arrow'     => '<path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron-right' => '<path d="m9 5 7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
	);
	$shape = isset( $shapes[ $name ] ) ? $shapes[ $name ] : '';
	if ( '' === $shape ) {
		return build4u_icon_svg( $name, $size, $class );
	}
	return sprintf( '<svg class="icon%s" width="%2$d" height="%2$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%3$s</svg>', '' === $class ? '' : ' ' . esc_attr( $class ), absint( $size ), $shape );
}

/**
 * The service slug, when a menu link points to one of the six core services.
 *
 * @param string $url Service URL.
 * @return string
 */
function build4u_service_slug( $url ) {
	foreach ( array( 'crm4u', 'website4u', 'seo4u', 'whatsapp4u', 'smo4u', 'marketing4u' ) as $slug ) {
		if ( false !== strpos( $url, '/' . $slug . '/' ) || false !== strpos( $url, '/' . $slug ) ) {
			return $slug;
		}
	}
	return '';
}

/**
 * Desktop copy from the supplied reference; custom menu descriptions still win.
 *
 * @param array $child Menu item.
 * @return string
 */
function build4u_desktop_service_description( $child ) {
	$desktop = array(
		'crm4u' => 'Smart CRM Solutions for Your Business',
		'website4u' => 'Modern, Fast & Responsive Websites',
		'seo4u' => 'Rank Higher, Get More Traffic',
		'whatsapp4u' => 'Automate Conversations and Engage Customers',
		'smo4u' => 'Grow Your Social Presence',
		'marketing4u' => 'Data-Driven Digital Marketing',
	);
	$fallback = array(
		'crm4u' => 'Every Lead in One Pipeline',
		'website4u' => 'Fast, Secure, Connected Websites',
		'seo4u' => 'Rank on Real Search Behaviour',
		'whatsapp4u' => 'Conversations That Convert',
		'smo4u' => 'Organic Social, Automated',
		'marketing4u' => 'Follow-Up That Never Forgets',
	);
	$slug = build4u_service_slug( $child['url'] );
	$desc = trim( $child['desc'] );
	if ( $slug && isset( $desktop[ $slug ] ) && ( '' === $desc || $desc === $fallback[ $slug ] ) ) {
		return $desktop[ $slug ];
	}
	return $desc;
}

/**
 * Escape desktop copy while keeping the supplied reference line breaks.
 *
 * @param string $description Service description.
 * @return string
 */
function build4u_desktop_description_markup( $description ) {
	$lines = array(
		'Smart CRM Solutions for Your Business' => array( 'Smart CRM Solutions for', 'Your Business' ),
		'Modern, Fast & Responsive Websites' => array( 'Modern, Fast & Responsive', 'Websites' ),
		'Automate Conversations and Engage Customers' => array( 'Automate Conversations', 'and Engage Customers' ),
	);
	if ( ! isset( $lines[ $description ] ) ) {
		return esc_html( $description );
	}
	return implode( '<br>', array_map( 'esc_html', $lines[ $description ] ) );
}

/**
 * Breadcrumb-style helper: the icon name for a service URL.
 *
 * @param string $url Service URL.
 * @return string
 */
function build4u_service_icon( $url ) {
	$map = array(
		'crm4u'       => 'users',
		'website4u'   => 'globe',
		'seo4u'       => 'search',
		'whatsapp4u'  => 'whatsapp',
		'smo4u'       => 'share',
		'marketing4u' => 'send',
	);
	foreach ( $map as $slug => $icon ) {
		if ( false !== strpos( $url, '/' . $slug . '/' ) ) {
			return $icon;
		}
	}

	return 'target';
}

/**
 * Stable ID shared by a desktop trigger and its panel.
 *
 * @param array $item Menu item.
 * @return string
 */
function build4u_menu_panel_id( $item ) {
	return 'build4u-' . sanitize_title( $item['title'] ) . '-menu';
}

/**
 * Desktop navigation links: the Services trigger and the plain links.
 * Printed inside <nav class="nav-links">.
 */
function build4u_render_desktop_nav() {
	foreach ( build4u_menu_tree( 'primary' ) as $item ) {
		if ( ! empty( $item['children'] ) ) {
			echo '<div class="nav-dd" data-services-menu>';
			printf(
				'<a href="%1$s" class="nav-link nav-link-dd" data-menu-trigger aria-haspopup="true" aria-expanded="false" aria-controls="%2$s">%3$s %4$s</a>',
				esc_url( $item['url'] ),
				esc_attr( build4u_menu_panel_id( $item ) ),
				esc_html( $item['title'] ),
				build4u_icon_svg( 'chevron', 14 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
			echo '</div>';
		} else {
			printf(
				'<a href="%1$s" class="nav-link">%2$s</a>',
				esc_url( $item['url'] ),
				esc_html( $item['title'] )
			);
		}
	}
}

/**
 * Render mega panels directly under the header so the pill's backdrop filter
 * cannot become their containing block. Triggers and panels share aria-controls.
 */
function build4u_render_desktop_panels() {
	foreach ( build4u_menu_tree( 'primary' ) as $item ) {
		if ( empty( $item['children'] ) ) {
			continue;
		}
		$panel_id = build4u_menu_panel_id( $item );
		printf( '<div id="%s" class="nav-menu mega-panel" role="region" aria-label="%s" aria-hidden="true" inert>', esc_attr( $panel_id ), esc_attr( $item['title'] ) );
		echo '<div class="mega-content"><div class="mega-promo">';
		echo '<span class="mega-eyebrow">' . build4u_navigation_icon( 'bolt', 24 ) . 'Our Services</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<h2 class="mega-title">Build Smarter.<br><span>Grow Faster.</span></h2>';
		echo '<p class="mega-note">End-to-end digital solutions to scale your business with innovation and trust.</p>';
		echo '<a href="' . esc_url( $item['url'] ) . '" class="mega-cta mega-explore">Explore Our Services ' . build4u_navigation_icon( 'arrow', 19 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<svg class="mega-wave mega-wave-left" viewBox="0 0 370 115" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs><linearGradient id="mega-left-wave" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#08baf0"/><stop offset="1" stop-color="#8edcff"/></linearGradient></defs><path d="M0 35C55 42 100 78 145 100c65 30 145 18 225 15v28H0Z" fill="#89dfff" opacity=".68"/><path d="M0 42C45 48 80 70 120 90c65 32 155 25 250 25v28H0Z" fill="url(#mega-left-wave)"/></svg>';
		echo '</div><div class="mega-grid">';
		$solid = array( 'crm4u' => 'code', 'website4u' => 'globe-solid', 'seo4u' => 'search-solid', 'whatsapp4u' => 'whatsapp-solid', 'smo4u' => 'share-solid', 'marketing4u' => 'chart' );
		foreach ( $item['children'] as $child ) {
			$slug = build4u_service_slug( $child['url'] );
			$icon = isset( $solid[ $slug ] ) ? $solid[ $slug ] : build4u_service_icon( $child['url'] );
			$desc = build4u_desktop_service_description( $child );
			echo '<a href="' . esc_url( $child['url'] ) . '" class="mega-item">';
			echo '<span class="mega-ico">' . build4u_navigation_icon( $icon, 42 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<span class="mega-txt"><strong>' . esc_html( $child['title'] ) . '</strong> ';
			if ( '' !== $desc ) {
				echo '<small>' . build4u_desktop_description_markup( $desc ) . '</small>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</span>';
			echo '<span class="mega-arrow">' . build4u_navigation_icon( 'arrow', 18 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
		}
		echo '</div><div class="mega-side">';
		echo '<span class="mega-eyebrow">' . build4u_navigation_icon( 'badge', 24 ) . 'Why Choose Build4U?</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<h2 class="mega-title mega-side-title">Your <span>Growth</span><br>Our Priority</h2>';
		echo '<ul class="mega-points"><li>' . build4u_navigation_icon( 'check-circle', 19 ) . 'Scalable &amp; Reliable Solutions</li><li>' . build4u_navigation_icon( 'check-circle', 19 ) . 'Expert Team Support</li><li>' . build4u_navigation_icon( 'check-circle', 19 ) . '24/7 Assistance</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<a href="' . esc_url( home_url( '/contact/' ) ) . '" class="mega-cta mega-project">Start Your Project ' . build4u_navigation_icon( 'arrow', 20 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<img class="mega-art" src="' . esc_url( build4u_theme_asset_url( 'assets/navigation/growth.png' ) ) . '" width="286" height="310" alt="" decoding="async">';
		echo '<svg class="mega-wave mega-wave-right" viewBox="0 0 400 120" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs><linearGradient id="mega-right-wave" x1="0" y1="1" x2="1" y2="0"><stop stop-color="#039ee8"/><stop offset="1" stop-color="#16c7f1"/></linearGradient></defs><path d="M0 120C110 115 180 90 260 65c60-18 105-20 140-40v95H0Z" fill="#8edfff" opacity=".72"/><path d="M0 120C100 120 180 85 240 70c65-18 110-24 160-42v92H0Z" fill="url(#mega-right-wave)"/></svg>';
		echo '</div></div></div>';
	}
}

/**
 * The supplied Build4U wordmark, shared by the header, drawer and footer.
 * The surrounding link provides the accessible name.
 *
 * @return string
 */
function build4u_brand_logo() {
	return sprintf(
		'<img class="brand-logo" src="%s" width="253" height="60" alt="" decoding="async">',
		esc_url( build4u_theme_asset_url( 'assets/brand/logo.png' ) )
	);
}

/**
 * A simple icon for a non-service drawer link.
 *
 * @param string $url Link URL.
 * @return string
 */
function build4u_drawer_icon( $url ) {
	$map = array( 'solutions' => 'grid', 'case-studies' => 'clipboard', 'pricing' => 'tag', 'resources' => 'file', 'about' => 'info', 'contact' => 'mail', 'live-demo' => 'play' );
	foreach ( $map as $slug => $icon ) {
		if ( false !== strpos( $url, '/' . $slug ) ) {
			return $icon;
		}
	}
	return 'arrow';
}

/**
 * Mobile drawer links: explicit grid cells keep all titles and descriptions aligned.
 */
function build4u_render_drawer_nav() {
	$explore = false;
	foreach ( build4u_menu_tree( 'primary' ) as $item ) {
		if ( ! empty( $item['children'] ) ) {
			printf( '<span class="drawer-label">%s</span>', esc_html( 'Our Services' ) );
			foreach ( $item['children'] as $child ) {
				$desc = trim( $child['desc'] );
				$slug = build4u_service_slug( $child['url'] );
				$icon = build4u_service_icon( $child['url'] );
				if ( 'whatsapp4u' === $slug ) { $icon = 'whatsapp-outline'; }
				if ( 'marketing4u' === $slug ) { $icon = 'megaphone'; }
				printf(
					'<a href="%1$s" class="drawer-sub"><span class="drawer-link-icon" aria-hidden="true">%2$s</span><span class="drawer-link-copy"><strong>%3$s</strong>%4$s</span><span class="drawer-link-arrow" aria-hidden="true">%5$s</span></a>',
					esc_url( $child['url'] ),
					build4u_navigation_icon( $icon, 20 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					esc_html( $child['title'] ),
					'' === $desc ? '' : ' <small>' . esc_html( $desc ) . '</small>',
					build4u_navigation_icon( 'chevron-right', 13 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				);
			}
			continue;
		}
		if ( false !== strpos( $item['url'], '/about' ) || false !== strpos( $item['url'], '/#live-demo' ) ) {
			continue;
		}
		if ( ! $explore ) {
			echo '<span class="drawer-label">Quick Links</span>';
			$explore = true;
		}
		$title = 'contact us' === strtolower( $item['title'] ) ? 'Contact Us' : $item['title'];
		printf(
			'<a href="%1$s" class="drawer-link"><span class="drawer-link-icon" aria-hidden="true">%2$s</span><span class="drawer-link-copy"><strong>%3$s</strong></span><span class="drawer-link-arrow" aria-hidden="true">%4$s</span></a>',
			esc_url( $item['url'] ),
			build4u_navigation_icon( build4u_drawer_icon( $item['url'] ), 20 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $title ),
			build4u_navigation_icon( 'chevron-right', 13 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}

/**
 * A footer menu. As a list (<ul><li>) for the columns, or as plain links for the bottom bar.
 *
 * @param string $location Menu location.
 * @param bool   $as_list  True for <ul><li> markup, false for plain links.
 */
function build4u_render_footer_menu( $location, $as_list = true ) {
	if ( $as_list ) {
		echo '<ul>';
	}
	foreach ( build4u_menu_tree( $location ) as $item ) {
		$external = 0 === strpos( $item['url'], 'http' ) && false === strpos( $item['url'], home_url() );
		$attrs    = $external ? ' target="_blank" rel="noopener noreferrer"' : '';
		if ( $as_list ) {
			echo '<li>';
		}
		printf( '<a href="%1$s"%2$s>%3$s</a>', esc_url( $item['url'] ), $attrs, esc_html( $item['title'] ) );
		if ( $as_list ) {
			echo '</li>';
		}
	}
	if ( $as_list ) {
		echo '</ul>';
	}
}
