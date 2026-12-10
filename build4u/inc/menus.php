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
 * Inline SVG for a service icon. Matches the icon markup React renders, so the
 * prerendered header hydrates without a mismatch.
 *
 * @param string $name  Icon name: users, globe, search, message, share, send, target, arrow, check, clock.
 * @param int    $size  Width and height in pixels.
 * @param string $class Extra class names.
 * @return string
 */
function build4u_icon_svg( $name, $size = 20, $class = '' ) {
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
		'whatsapp4u'  => 'message',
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
 * Desktop navigation links: the Services mega menu and the plain links.
 * Printed inside <nav class="nav-links">.
 */
function build4u_render_desktop_nav() {
	foreach ( build4u_menu_tree( 'primary' ) as $item ) {
		if ( ! empty( $item['children'] ) ) {
			echo '<div class="nav-dd">';
			printf(
				'<a href="%1$s" class="nav-link nav-link-dd">%2$s %3$s</a>',
				esc_url( $item['url'] ),
				esc_html( $item['title'] ),
				build4u_icon_svg( 'chevron', 14 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
			echo '<div class="nav-menu mega-panel"><div class="mega-grid">';
			foreach ( $item['children'] as $child ) {
				$desc = trim( $child['desc'] );
				echo '<a href="' . esc_url( $child['url'] ) . '" class="mega-item">';
				echo '<span class="mega-ico">' . build4u_icon_svg( build4u_service_icon( $child['url'] ), 20 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '<span class="mega-txt"><strong>' . esc_html( $child['title'] ) . '</strong>';
				if ( '' !== $desc ) {
					echo '<small>' . esc_html( $desc ) . '</small>';
				}
				echo '</span>';
				echo build4u_icon_svg( 'arrow', 14, 'mega-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</a>';
			}
			echo '</div>';
			echo '<div class="mega-side">';
			echo '<span class="mega-eyebrow">Not sure where to start?</span>';
			echo '<p class="mega-note">Get a free CRM and website assessment. We review your forms, leads and search visibility, then tell you what to fix first.</p>';
			echo '<a href="/contact/" class="mega-cta">Book a free consultation' . build4u_icon_svg( 'arrow', 14 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<ul class="mega-points"><li>Our own plugins, no bloat</li><li>Forms connect to your CRM</li><li>SEO built on research</li></ul>';
			echo '</div></div></div>';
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
 * Mobile drawer links. Services is a label with its services under it; the other
 * top-level items are listed under "Explore". Printed inside <nav class="drawer-nav">.
 */
function build4u_render_drawer_nav() {
	$explore = false;
	foreach ( build4u_menu_tree( 'primary' ) as $item ) {
		if ( ! empty( $item['children'] ) ) {
			printf( '<span class="drawer-label">%s</span>', esc_html( $item['title'] ) );
			foreach ( $item['children'] as $child ) {
				printf(
					'<a href="%1$s" class="drawer-sub">%2$s<!-- --> %3$s</a>',
					esc_url( $child['url'] ),
					esc_html( $child['title'] ),
					'' === trim( $child['desc'] ) ? '' : '<small>' . esc_html( $child['desc'] ) . '</small>'
				);
			}
			continue;
		}
		if ( ! $explore ) {
			echo '<span class="drawer-label">Explore</span>';
			$explore = true;
		}
		printf( '<a href="%1$s">%2$s</a>', esc_url( $item['url'] ), esc_html( $item['title'] ) );
	}
	echo '<a href="/#live-demo">Live demo</a>';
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
