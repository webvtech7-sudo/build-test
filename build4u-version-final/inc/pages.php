<?php
/**
 * Build4U page data and per-page assets.
 *
 * Each Build4U page is a WordPress page that uses a page template in
 * page-templates/. The template calls build4u_use_page(), get_header(), its
 * own <main> markup, and get_footer().
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;

/**
 * All page data from data/pages.json.
 *
 * @return array
 */
function build4u_pages_data() {
	static $pages = null;

	if ( null === $pages ) {
		$file  = get_template_directory() . '/data/pages.json';
		$pages = array();
		if ( file_exists( $file ) ) {
			$decoded = json_decode( (string) file_get_contents( $file ), true );
			if ( is_array( $decoded ) ) {
				$pages = $decoded;
			}
		}
	}

	return $pages;
}

/**
 * Data for one page key (for example 'about' or 'services-seo4u').
 *
 * @param string $key Page key.
 * @return array|null
 */
function build4u_page_data( $key ) {
	$pages = build4u_pages_data();

	return isset( $pages[ $key ] ) ? $pages[ $key ] : null;
}

/**
 * Set the current Build4U page. Call it at the top of a page template.
 *
 * @param string $key Page key.
 */
function build4u_use_page( $key ) {
	$GLOBALS['build4u_page'] = $key;
}

/**
 * Current Build4U page key, or null on WordPress pages and posts.
 *
 * @return string|null
 */
function build4u_current_page() {
	return isset( $GLOBALS['build4u_page'] ) ? $GLOBALS['build4u_page'] : null;
}

/**
 * Remove template indentation without changing meaningful text or spaces.
 *
 * @param string $html Markup captured with ob_start().
 * @return string
 */
function build4u_compact( $html ) {
	return preg_replace( '/\s*\n\s*/', '', (string) $html );
}

/**
 * Content-based version for a local asset, including fallback style.css.
 *
 * Hashes are cached for this request only: edits are visible even when a deployment
 * preserves file timestamps or multiple edits happen in the same second.
 *
 * @param string $path Absolute theme file path.
 * @return string
 */
function build4u_asset_version( $path ) {
	static $versions = array();
	if ( ! is_file( $path ) || ! is_readable( $path ) ) {
		return BUILD4U_VERSION;
	}
	if ( ! isset( $versions[ $path ] ) ) {
		$hash = @hash_file( 'sha256', $path );
		$versions[ $path ] = BUILD4U_VERSION . '-' . ( $hash ? substr( $hash, 0, 12 ) : (string) @filemtime( $path ) );
	}
	return $versions[ $path ];
}

/**
 * Version a theme-relative asset URL (for example assets/photos/team.webp).
 *
 * @param string $relative Theme-relative path, with or without a leading slash.
 * @return string
 */
function build4u_theme_asset_url( $relative ) {
	$relative = ltrim( $relative, '/' );
	$path = get_template_directory() . '/' . $relative;
	$url = get_template_directory_uri() . '/' . $relative;
	return is_file( $path ) ? add_query_arg( 'v', build4u_asset_version( $path ), $url ) : $url;
}

/**
 * Point static asset paths ({{THEME}} and /assets/) at this theme.
 *
 * @param string $html HTML fragment.
 * @return string
 */
function build4u_asset_url( $html ) {
	$uri = get_template_directory_uri();

	return str_replace(
		array( '{{THEME}}', '/assets/' ),
		array( $uri, $uri . '/assets/' ),
		$html
	);
}

/**
 * Print the scripts and preloads this page needs (its own list).
 *
 * @param array $data Page data.
 */
function build4u_head_assets( $data ) {
	if ( empty( $data['head_assets'] ) ) {
		return;
	}

	$uri = get_template_directory_uri();
	$dir = get_template_directory();
	foreach ( $data['head_assets'] as $tag ) {
		$tag = build4u_asset_url( $tag );
		// Version every local stylesheet and script by its contents, not just mtime.
		$tag = preg_replace_callback(
			'/(href|src)="([^"?]+\.(?:css|js))"/',
			static function ( $matches ) use ( $uri, $dir ) {
				$path = str_replace( $uri, $dir, $matches[2] );
				if ( is_file( $path ) ) {
					return $matches[1] . '="' . esc_url( add_query_arg( 'v', build4u_asset_version( $path ), $matches[2] ) ) . '"';
				}
				return $matches[0];
			},
			$tag
		);
		echo $tag . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Print the page-only stylesheet css/pages/<key>.css if it exists.
 *
 * @param string|null $key Page key.
 */
function build4u_page_css( $key ) {
	if ( $key ) {
		$path = get_template_directory() . '/css/pages/' . $key . '.css';
		if ( file_exists( $path ) ) {
			$url = build4u_theme_asset_url( 'css/pages/' . $key . '.css' );
			printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
		}
	}

	// Shared enhancements must follow page styles, which repeat older shell rules.
	$premium = get_template_directory() . '/css/premium.css';
	if ( file_exists( $premium ) ) {
		$url = build4u_theme_asset_url( 'css/premium.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}

	// Final Version Two responsive layout and breakpoint refinements.
	$v2 = get_template_directory() . '/css/version-two.css';
	if ( file_exists( $v2 ) ) {
		$url = build4u_theme_asset_url( 'css/version-two.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}
}

/**
 * Print the header and footer stylesheets (css/header.css, css/footer.css) on Build4U pages.
 *
 * @param bool $enabled True on Build4U pages.
 */
function build4u_shell_css( $enabled ) {
	if ( ! $enabled ) {
		return;
	}

	foreach ( array( 'header', 'footer' ) as $name ) {
		$path = get_template_directory() . '/css/' . $name . '.css';
		if ( ! file_exists( $path ) ) {
			continue;
		}
		$url = build4u_theme_asset_url( 'css/' . $name . '.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}
}
