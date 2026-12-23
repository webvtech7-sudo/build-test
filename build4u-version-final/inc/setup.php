<?php
/**
 * Provision the WordPress pages that use the Build4U templates.
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;

/** Current setup revision. Bump only when provisioning rules change. */
const BUILD4U_PAGES_SETUP_VERSION = '4';

/**
 * The title shown in Pages; service labels in the data include a prefix.
 *
 * @param array $data Page data.
 * @return string
 */
function build4u_setup_page_title( $data ) {
	return 0 === strpos( $data['key'], 'services-' ) ? substr( $data['label'], 9 ) : $data['label'];
}

/**
 * Locate a route, including a previously created top-level service page when safe.
 *
 * @param string $key  Page key.
 * @param array  $data Page data.
 * @return WP_Post|null
 */
function build4u_setup_find_page( $key, $data ) {
	$path = 'home' === $key ? 'home' : trim( $data['path'], '/' );
	$page = get_page_by_path( $path, OBJECT, 'page' );

	if ( 'home' === $key && 'page' === get_option( 'show_on_front' ) ) {
		$front = (int) get_option( 'page_on_front' );
		$front_page = $front ? get_post( $front ) : null;
		if ( $front_page && 'page' === $front_page->post_type && 'trash' !== $front_page->post_status && $data['template'] === get_page_template_slug( $front_page ) ) {
			return $front_page;
		}
	}

	if ( ! $page && false !== strpos( $path, '/' ) ) {
		$slug = basename( $path );
		$candidate = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $candidate && 0 === (int) $candidate->post_parent && ( $data['template'] === get_page_template_slug( $candidate ) || $key === get_post_meta( $candidate->ID, '_build4u_page_key', true ) ) ) {
			$page = $candidate;
		}
	}

	return $page ? $page : null;
}

/**
 * Create missing pages and reuse matching pages without overwriting their content.
 *
 * @param bool $force True on activation; false for the already-active migration.
 * @return bool True when all routes were available or safely reused.
 */
function build4u_provision_pages( $force = false ) {
	if ( function_exists( 'wp_installing' ) && wp_installing() ) {
		return false;
	}

	static $running = false;
	if ( $running ) {
		return false;
	}
	if ( ! $force && BUILD4U_PAGES_SETUP_VERSION === (string) get_option( 'build4u_pages_setup_version', '' ) ) {
		return true;
	}
	$running = true;

	$pages = build4u_pages_data();
	$routes = array();
	foreach ( $pages as $key => $data ) {
		if ( empty( $data['path'] ) || empty( $data['template'] ) || ! file_exists( get_template_directory() . '/' . $data['template'] ) ) {
			continue;
		}
		$routes[ $key ] = $data;
	}
	// Parents must exist before their children, regardless of the JSON order.
	uasort( $routes, static function ( $a, $b ) {
		return substr_count( trim( $a['path'], '/' ), '/' ) <=> substr_count( trim( $b['path'], '/' ), '/' );
	} );

	$ids = array();
	$warnings = array();
	$failed = false;
	$changed = false;
	$order = 0;
	foreach ( $routes as $key => $data ) {
		$path = 'home' === $key ? 'home' : trim( $data['path'], '/' );
		$parts = explode( '/', $path );
		$slug = array_pop( $parts );
		$parent = $parts ? ( isset( $ids[ implode( '-', $parts ) ] ) ? $ids[ implode( '-', $parts ) ] : 0 ) : 0;
		$page = build4u_setup_find_page( $key, $data );
		$template = $data['template'];

		if ( $page && 'trash' === $page->post_status ) {
			if ( $key === get_post_meta( $page->ID, '_build4u_page_key', true ) && $force ) {
				$restored = wp_untrash_post( $page->ID );
				if ( $restored ) {
					$page = get_post( $page->ID );
					$changed = true;
				}
			} else {
				$page = null;
			}
		}

		if ( $page ) {
			$existing_template = get_page_template_slug( $page );
			$managed = $key === get_post_meta( $page->ID, '_build4u_page_key', true );
			if ( '' === $existing_template || 'default' === $existing_template || $template === $existing_template || $managed ) {
				if ( $template !== $existing_template ) {
					update_post_meta( $page->ID, '_wp_page_template', $template );
					$changed = true;
				}
				if ( ! $managed ) {
					update_post_meta( $page->ID, '_build4u_page_key', $key );
				}
				if ( $parent && 0 === (int) $page->post_parent ) {
					$updated = wp_update_post( array( 'ID' => $page->ID, 'post_parent' => $parent ), true );
					if ( ! is_wp_error( $updated ) && $updated ) {
						$changed = true;
					}
				}
			} else {
				$warnings[] = sprintf( __( '%s already uses another template; it was left unchanged.', 'build4u' ), build4u_setup_page_title( $data ) );
			}
			// WordPress installs a draft Privacy Policy with default text. Publish it only
			// when it is still the untouched core draft; never publish a user's custom draft.
			if ( 'privacy-policy' === $key && 'draft' === $page->post_status && (int) get_option( 'wp_page_for_privacy_policy', 0 ) === (int) $page->ID && ( '' === $existing_template || 'default' === $existing_template || $template === $existing_template ) ) {
				if ( ! class_exists( 'WP_Privacy_Policy_Content' ) ) {
					require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
				}
				$default_content = WP_Privacy_Policy_Content::get_default_content();
				if ( $page->post_date_gmt === $page->post_modified_gmt && ( '' === trim( $page->post_content ) || trim( $default_content ) === trim( $page->post_content ) ) ) {
					$published = wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ), true );
					if ( ! is_wp_error( $published ) && $published ) {
						$page = get_post( $page->ID );
						$changed = true;
					}
				}
			}
			if ( ! in_array( $page->post_status, array( 'publish', 'private' ), true ) ) {
				$warnings[] = sprintf( __( '%s already exists but is not published; its status was left unchanged.', 'build4u' ), build4u_setup_page_title( $data ) );
			}
			$ids[ $key ] = (int) $page->ID;
			continue;
		}

		$args = array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => build4u_setup_page_title( $data ),
			'post_name'     => $slug,
			'post_parent'   => $parent,
			'post_content'  => '',
			'comment_status' => 'closed',
			'ping_status'   => 'closed',
			'menu_order'    => $order++,
			'meta_input'    => array( '_wp_page_template' => $template, '_build4u_page_key' => $key ),
		);
		$author = get_current_user_id();
		if ( $author ) {
			$args['post_author'] = $author;
		}
		$id = wp_insert_post( $args, true );
		if ( is_wp_error( $id ) || ! $id ) {
			$failed = true;
			$warnings[] = sprintf( __( 'Could not create %s.', 'build4u' ), build4u_setup_page_title( $data ) );
			continue;
		}
		$ids[ $key ] = (int) $id;
		$changed = true;
	}

	if ( ! empty( $ids['home'] ) ) {
		$front_id = (int) get_option( 'page_on_front', 0 );
		$front = $front_id ? get_post( $front_id ) : null;
		$home = get_post( $ids['home'] );
		if ( ( 'page' !== get_option( 'show_on_front' ) || ! $front || 'page' !== $front->post_type || 'trash' === $front->post_status ) && $home && 'publish' === $home->post_status ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['home'] );
			$changed = true;
		}
	}

	if ( '' === (string) get_option( 'permalink_structure', '' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$changed = true;
	}
	if ( $changed || $force ) {
		flush_rewrite_rules();
	}
	if ( ! $failed ) {
		update_option( 'build4u_pages_setup_version', BUILD4U_PAGES_SETUP_VERSION );
	}
	if ( $warnings ) {
		update_option( 'build4u_pages_setup_warnings', array_values( array_unique( $warnings ) ), false );
	} else {
		delete_option( 'build4u_pages_setup_warnings' );
	}
	$running = false;
	return ! $failed;
}

/** Run immediately when the theme is activated. */
function build4u_activate_pages() {
	build4u_provision_pages( true );
}
add_action( 'after_switch_theme', 'build4u_activate_pages' );

/** Migrate sites where this version is deployed while Build4U is already active. */
function build4u_maybe_provision_pages() {
	if ( ( is_admin() || current_user_can( 'manage_options' ) ) && BUILD4U_PAGES_SETUP_VERSION !== (string) get_option( 'build4u_pages_setup_version', '' ) ) {
		build4u_provision_pages();
	}
}
add_action( 'init', 'build4u_maybe_provision_pages', 20 );

/** Show actionable warnings to administrators without affecting visitors. */
function build4u_page_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$warnings = get_option( 'build4u_pages_setup_warnings', array() );
	if ( ! is_array( $warnings ) || ! $warnings ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Build4U page setup', 'build4u' ) . '</strong></p><ul>';
	foreach ( $warnings as $warning ) {
		echo '<li>' . esc_html( $warning ) . '</li>';
	}
	echo '</ul></div>';
}
add_action( 'admin_notices', 'build4u_page_setup_notice' );
