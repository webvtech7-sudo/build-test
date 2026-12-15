<?php
/**
 * Plugin Name:       Build4U Demo Builder
 * Plugin URI:        https://build4u.in/
 * Description:       Floating “preview a free demo” trigger that captures a lead with a phone number, builds a nine-section industry demo in a full-screen preview with its own palette, headline treatment, fonts and bundled photography, and can put reCAPTCHA in front of the form. Fresh install with its own settings, tables and leads. No CDN, no framework, no external requests unless you switch reCAPTCHA on.
 * Version:           2.0.3
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-demo-builder
 */

defined( 'ABSPATH' ) || exit;

/*
 * This plugin is completely independent.
 *
 * Every class, function, option key, table, transient, REST route and hook
 * carries its own b4u_db_* prefix, so it can be activated next to any other
 * Build4U demo plugin (or after deleting one) without sharing a byte of data.
 * A fresh install starts with empty settings and empty lead tables — nothing
 * is imported from anywhere.
 *
 * The guard below only protects against this same file being loaded twice.
 */
if ( defined( 'B4U_DB_VERSION' ) ) {
	return;
}

define( 'B4U_DB_VERSION', '2.0.3' );
define( 'B4U_DB_FILE', __FILE__ );
define( 'B4U_DB_DIR', plugin_dir_path( __FILE__ ) );
define( 'B4U_DB_URL', plugin_dir_url( __FILE__ ) );

/*
 * Load the classes defensively. A half-uploaded plugin folder used to mean a
 * site-wide fatal ("critical error") with no explanation; now a missing file
 * stops this plugin only and tells the admin what to re-upload.
 */
$b4u_db_files = array(
	'includes/class-b4udb-blueprints.php' => 'B4U_DB_Blueprints',
	'includes/class-b4udb-styles.php'     => 'B4U_DB_Styles',
	'includes/class-b4udb-store.php'      => 'B4U_DB_Store',
	'includes/class-b4udb-recaptcha.php'  => 'B4U_DB_Recaptcha',
	'includes/class-b4udb-admin.php'      => 'B4U_DB_Admin',
);

$b4u_db_missing = array();
foreach ( $b4u_db_files as $b4u_db_file => $b4u_db_class ) {
	$b4u_db_path = B4U_DB_DIR . $b4u_db_file;
	if ( ! is_readable( $b4u_db_path ) ) {
		$b4u_db_missing[] = $b4u_db_file;
		continue;
	}
	require_once $b4u_db_path;
	if ( ! class_exists( $b4u_db_class, false ) ) {
		$b4u_db_missing[] = $b4u_db_file;
	}
}

if ( ! empty( $b4u_db_missing ) ) {
	add_action(
		'admin_notices',
		static function () use ( $b4u_db_missing ) {
			printf(
				'<div class="notice notice-error"><p><strong>Build4U Demo Builder:</strong> %s %s missing or unreadable. Re-upload the whole <code>build4u-demo-builder</code> folder — the demo button stays off until then.</p></div>',
				esc_html( implode( ', ', $b4u_db_missing ) ),
				count( $b4u_db_missing ) > 1 ? 'are' : 'is'
			);
		}
	);
	return;
}

unset( $b4u_db_files, $b4u_db_missing, $b4u_db_file, $b4u_db_class, $b4u_db_path );

/**
 * Bootstrap.
 */
final class B4U_DB_Plugin {

	/** Options group for the general settings form. */
	const GROUP = 'b4u_db_group';

	/** Options group for the reCAPTCHA form. */
	const CAPTCHA_GROUP = 'b4u_db_captcha';

	/**
	 * Singleton.
	 *
	 * @var B4U_DB_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Assets already printed.
	 *
	 * @var bool
	 */
	private $enqueued = false;

	/**
	 * Asset rows missing from this upload.
	 *
	 * @var array<int,string>
	 */
	private $assets_missing = array();

	/**
	 * Caches purged on this request, if any.
	 *
	 * @var array<int,string>
	 */
	private $last_purge = array();

	/**
	 * Instance.
	 *
	 * @return B4U_DB_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'register_shortcode' ) );
		if ( method_exists( 'B4U_DB_Store', 'maybe_upgrade' ) ) {
			add_action( 'plugins_loaded', array( 'B4U_DB_Store', 'maybe_upgrade' ) );
		}
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'wp_footer', array( $this, 'print_app' ), 5 );

		add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );
		add_action( 'wp_ajax_b4u_db_generate', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_db_generate', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_b4u_db_select', array( $this, 'handle_select_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_db_select', array( $this, 'handle_select_ajax' ) );

		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_b4u_db_export', array( $this, 'export_csv' ) );
		add_action( 'admin_post_b4u_db_snapshot', array( $this, 'view_snapshot' ) );
		add_action( 'admin_post_b4u_db_mailtest', array( $this, 'send_test_mail' ) );
		add_action( 'wp_mail_failed', array( $this, 'log_mail_failure' ) );
		add_action( 'admin_notices', array( $this, 'asset_notice' ) );
		add_action( 'admin_post_b4u_db_selftest', array( $this, 'self_test' ) );
		add_action( 'admin_post_b4u_db_purge', array( $this, 'purge_now' ) );
		add_action( 'init', array( $this, 'maybe_purge_caches' ) );

		// Unauthenticated breadcrumb: demo.js reports that it started and how
		// far a submission got, so "nothing happens" can be read from wp-admin
		// instead of guessed from a screenshot.
		add_action( 'wp_ajax_b4u_db_ping', array( $this, 'handle_ping' ) );
		add_action( 'wp_ajax_nopriv_b4u_db_ping', array( $this, 'handle_ping' ) );
	}

	/* ------------------------------------------------------------------
	 * Options
	 * --------------------------------------------------------------- */

	/**
	 * Read an option.
	 *
	 * @param string $key Option key without prefix.
	 * @return string
	 */
	public static function opt( $key ) {
		$defaults = array(
			'notify_email' => get_option( 'admin_email' ),
			'button_label' => 'Preview a free demo',
			'show_float'   => '1',
			'headline'     => 'See your own website before you pay for one',
			'subline'      => 'Three details, one industry, and an eleven-section demo built from real copy for your business.',
			'require_phone' => '1',
			'from_email'   => '',
			'captcha_enabled'    => '0',
			'captcha_version'    => 'v3',
			'captcha_site_key'   => '',
			'captcha_secret'     => '',
			'captcha_threshold'  => '0.5',
		);

		$value = get_option( 'b4u_db_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
		return (string) $value;
	}

	/**
	 * Register settings.
	 */
	public function register_settings() {
		register_setting( self::GROUP, 'b4u_db_notify_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => get_option( 'admin_email' ) ) );
		register_setting( self::GROUP, 'b4u_db_button_label', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Preview a free demo' ) );
		register_setting( self::GROUP, 'b4u_db_show_float', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( self::GROUP, 'b4u_db_headline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'See your own website before you pay for one' ) );
		register_setting( self::GROUP, 'b4u_db_from_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => '' ) );
		register_setting( self::GROUP, 'b4u_db_require_phone', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( self::GROUP, 'b4u_db_subline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Three details, one industry, and an eleven-section demo built from real copy for your business.' ) );

		register_setting( self::CAPTCHA_GROUP, 'b4u_db_captcha_enabled', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '0' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_db_captcha_version', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_captcha_version' ), 'default' => 'v3' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_db_captcha_site_key', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_db_captcha_secret', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_secret' ), 'default' => '' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_db_captcha_threshold', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_threshold' ), 'default' => '0.5' ) );
	}

	/**
	 * Checkbox sanitiser.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_flag( $value ) {
		return ( '1' === (string) $value || 1 === $value || true === $value ) ? '1' : '0';
	}

	/**
	 * A secret that survives a round trip through the browser.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_secret( $value ) {
		$value = trim( (string) $value );
		$value = preg_replace( '/[\x00-\x1F\x7F]/', '', $value );

		return substr( (string) $value, 0, 400 );
	}

	/**
	 * v3 or v2 only.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_captcha_version( $value ) {
		return 'v2' === (string) $value ? 'v2' : 'v3';
	}

	/**
	 * v3 score threshold, clamped to 0.1 – 0.9.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_threshold( $value ) {
		$value = (float) $value;

		if ( $value < 0.1 || $value > 0.9 ) {
			$value = 0.5;
		}

		return (string) round( $value, 2 );
	}

	/* ------------------------------------------------------------------
	 * Admin menu
	 * --------------------------------------------------------------- */

	/**
	 * Menu entry.
	 */

	/**
	 * Record one breadcrumb from the front end.
	 *
	 * Stores only the last event: which page, which build, how far it got.
	 * Never blocks and never returns anything the visitor sees.
	 */
	public function handle_ping() {
		// The breadcrumb arrives as a POST from sendBeacon or as a GET image
		// ping, depending on what the browser supports.
		$event   = isset( $_REQUEST['ev'] ) ? sanitize_key( wp_unslash( $_REQUEST['ev'] ) ) : 'boot';
		$message = isset( $_REQUEST['msg'] ) ? substr( sanitize_text_field( wp_unslash( $_REQUEST['msg'] ) ), 0, 200 ) : '';
		$url     = isset( $_REQUEST['url'] ) ? esc_url_raw( wp_unslash( $_REQUEST['url'] ) ) : '';

		$last  = get_option( 'b4u_db_boot_log', array() );
		$since = is_array( $last ) && ! empty( $last['t'] ) ? time() - (int) $last['t'] : PHP_INT_MAX;

		// A page load should cost at most one write per ten seconds.
		if ( 'boot' === $event && $since < 10 ) {
			wp_die( '1', '', array( 'response' => 200 ) );
		}

		update_option(
			'b4u_db_boot_log',
			array(
				't'   => time(),
				'ev'  => '' !== $event ? $event : 'boot',
				'msg' => $message,
				'url' => $url,
				'ver' => B4U_DB_VERSION,
			),
			false
		);

		update_option( 'b4u_db_boot_count', (int) get_option( 'b4u_db_boot_count', 0 ) + 1, false );

		wp_die( '1', '', array( 'response' => 200 ) );
	}

	/**
	 * Ask every known cache to start over.
	 *
	 * A page cache stores the whole HTML, footer shell included. After an
	 * update it keeps serving yesterday's copy to visitors (while the logged-in
	 * admin, who bypasses the cache, sees the new one) — which looks exactly
	 * like "the demo works for me and not for anyone else".
	 *
	 * @return array<int,string> Caches that were told to purge.
	 */
	public static function purge_caches() {
		$done = array();

		if ( has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
			$done[] = 'LiteSpeed';
		}
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
			$done[] = 'WP Rocket';
		}
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
			$done[] = 'W3 Total Cache';
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
			$done[] = 'WP Super Cache';
		}
		if ( function_exists( 'wpfc_clear_all_cache' ) ) {
			wpfc_clear_all_cache( true );
			$done[] = 'WP Fastest Cache';
		}
		if ( function_exists( 'wp_cache_flush' ) ) {
			wp_cache_flush();
			$done[] = 'object cache';
		}

		update_option( 'b4u_db_last_purge', time(), false );

		return $done;
	}

	/**
	 * Purge once per build, automatically.
	 *
	 * The version check means a fresh upload cannot leave a stale cached page
	 * in front of visitors — the first request after the update does it.
	 */
	public function maybe_purge_caches() {
		$seen = (string) get_option( 'b4u_db_asset_version', '' );

		if ( B4U_DB_VERSION === $seen ) {
			return;
		}

		update_option( 'b4u_db_asset_version', B4U_DB_VERSION, false );
		$this->last_purge = self::purge_caches();
	}

	/**
	 * Admin action: purge every cache now.
	 */
	public function purge_now() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-builder' ) );
		}

		check_admin_referer( 'b4u_db_purge' );

		$done = self::purge_caches();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'        => 'build4u-demo-builder',
					'b4u_purged'  => rawurlencode( $done ? implode( ', ', $done ) : 'nothing to purge' ),
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Admin warning when the asset files are not in the upload.
	 */
	public function asset_notice() {
		$missing = array();
		foreach ( array( 'assets/demo.css', 'assets/demo.js' ) as $asset ) {
			if ( ! is_readable( B4U_DB_DIR . $asset ) ) {
				$missing[] = $asset;
			}
		}

		if ( ! $missing ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p><strong>Build4U Demo Builder:</strong> %s %s missing or unreadable. Re-upload the whole <code>build4u-demo-builder</code> folder — the demo button cannot work without them.</p></div>',
			esc_html( implode( ', ', $missing ) ),
			count( $missing ) > 1 ? 'are' : 'is'
		);
	}

	/**
	 * Plain-text health check: everything that decides whether the demo can
	 * open, on one screen, so "the button does nothing" can be answered
	 * without a browser console.
	 */
	public function self_test() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}

		check_admin_referer( 'b4u_db_selftest' );
		nocache_headers();

		global $wpdb;

		$lines = array();
		$add   = static function ( $label, $value ) use ( &$lines ) {
			$lines[] = str_pad( $label, 30 ) . ': ' . ( '' === (string) $value ? '—' : $value );
		};

		$add( 'plugin', 'Build4U Demo Builder ' . B4U_DB_VERSION );
		$add( 'wordpress', get_bloginfo( 'version' ) );
		$add( 'php', PHP_VERSION );
		$add( 'theme', wp_get_theme()->get( 'Name' ) );
		$add( 'home', home_url() );
		$add( 'rest url', rest_url( 'build4u-demo-builder/v1/generate' ) );

		$files = array( 'assets/demo.css', 'assets/demo.js' );
		foreach ( $files as $file ) {
			$path = B4U_DB_DIR . $file;
			$add(
				$file,
				is_readable( $path ) ? size_format( (int) filesize( $path ) ) . ' · ' . gmdate( 'Y-m-d H:i', (int) filemtime( $path ) ) . ' UTC' : 'MISSING'
			);
		}

		$images = glob( B4U_DB_DIR . 'assets/img/*.{jpg,jpeg,png,webp}', GLOB_BRACE );
		$add( 'assets/img', is_array( $images ) ? count( $images ) . ' photos' : 'not readable' );

		// wp-admin never fires wp_enqueue_scripts, so the handles cannot be
		// registered here — the real question is answered by the page probe
		// below and by the boot log.
		$add( 'asset handles', wp_script_is( 'build4u-demo-builder', 'registered' ) ? 'registered' : 'registered on the front end only (normal here)' );
		$add( 'floating button', '1' === self::opt( 'show_float' ) ? 'on' : 'off' );
		$add( 'phone required', '1' === self::opt( 'require_phone' ) ? 'yes' : 'no' );
		$add( 'shortcode', '[build4u_builder]' );
		$add( 'ajax action', has_action( 'wp_ajax_nopriv_b4u_db_generate' ) ? 'hooked' : 'not hooked' );

		$routes = array_keys( (array) rest_get_server()->get_routes() );
		$found  = array();
		foreach ( $routes as $route ) {
			if ( false !== strpos( (string) $route, '/build4u-demo-builder/v1' ) ) {
				$found[] = (string) $route;
			}
		}
		$add( 'rest routes', $found ? implode( ', ', $found ) : 'NOT REGISTERED' );

		// ---- what a visitor actually receives ----------------------------
		$add( '--- front page probe ---', '' );
		$page = wp_remote_get(
			home_url( '/' ),
			array(
				'timeout'     => 20,
				'sslverify'   => false,
				'redirection' => 3,
				'headers'     => array(
					'Cache-Control' => 'no-cache',
					'Pragma'        => 'no-cache',
				),
			)
		);

		if ( is_wp_error( $page ) ) {
			$add( 'home page', 'FETCH FAILED: ' . $page->get_error_message() );
		} else {
			$body = (string) wp_remote_retrieve_body( $page );
			$code = (int) wp_remote_retrieve_response_code( $page );
			$tag  = (string) wp_remote_retrieve_header( $page, 'x-litespeed-cache' );
			if ( '' === $tag ) {
				$tag = (string) wp_remote_retrieve_header( $page, 'x-cache' );
			}

			$age  = (string) wp_remote_retrieve_header( $page, 'age' );
			$ours = false !== strpos( $body, '/build4u-demo-builder/assets/demo.js' );
			$shell = false !== strpos( $body, 'data-b4udb-boot' );

			$add( 'home page', $code . ' · ' . size_format( strlen( $body ) ) . ( '' !== $tag ? ' · cache: ' . $tag : '' ) . ( '' !== $age ? ' · age: ' . $age . 's' : '' ) );
			$add( 'our demo.js in that page', $ours ? 'yes' : 'NO — this copy does not carry our script' );
			$add( 'demo markup in that page', $shell ? 'yes' : 'NO — the footer shell is missing' );
			$add( 'floating button in page', false !== strpos( $body, 'b4udb-fab' ) ? 'yes' : 'NO' );

			$others = array();
			foreach ( array( 'build4u-demo-suite' => 'Suite', 'build4u-demo-studio' => 'Studio', 'build4u-audit-engine' => 'Audit engine' ) as $slug => $label ) {
				if ( false !== strpos( $body, '/' . $slug . '/assets/' ) ) {
					$others[] = $label;
				}
			}
			$add( 'other demo scripts in page', $others ? implode( ', ', $others ) . ' — an old page cache' : 'none' );

			$add( 'cache plugin rewrote it', false !== strpos( $body, 'data-no-optimize' ) ? 'no (our attributes survived)' : 'YES — a cache plugin stripped our attributes' );

			if ( 'hit' === strtolower( trim( $tag ) ) && ( ! $ours || ! $shell ) ) {
				$add( 'verdict', 'STALE PAGE CACHE — visitors are getting this old copy. Purge LiteSpeed (or press Purge every cache), then run this again.' );
			} elseif ( ! $ours ) {
				$add( 'verdict', 'the plugin is not printing anything on this page — check the floating toggle and the shortcode' );
			} elseif ( ! $shell ) {
				$add( 'verdict', 'the script is there but the shell is not — re-upload the folder' );
			} else {
				$add( 'verdict', 'the page carries the current build' );
			}
		}

		// ---- proof that demo.js ran, and where it stopped ---------------
		$boot = get_option( 'b4u_db_boot_log', array() );
		$count = (int) get_option( 'b4u_db_boot_count', 0 );

		$add( '--- demo.js on the page ---', '' );
		if ( is_array( $boot ) && ! empty( $boot['t'] ) ) {
			$event = isset( $boot['ev'] ) ? (string) $boot['ev'] : '?';

			$add( 'last event', '[' . $event . '] ' . human_time_diff( (int) $boot['t'], time() ) . ' ago' );
			$add( 'on page', ( isset( $boot['url'] ) ? $boot['url'] : '-' ) . ' \n' . str_repeat( ' ', 32 ) . 'build ' . ( isset( $boot['ver'] ) ? $boot['ver'] : '?' ) );
			if ( ! empty( $boot['msg'] ) ) {
				$add( 'detail', (string) $boot['msg'] );
			}

			$verdicts = array(
				'rendered'        => 'the demo was drawn and measured on screen (box, viewport and topmost element in detail)',
				'not-visible'     => 'the demo was drawn but the box was not on screen — the numbers in detail say why',
				'closed-early'    => 'the demo opened and was closed again within three seconds',
				'boot'            => 'the script is running; no form has been submitted since',
				'submit'          => 'a form was submitted and the request has not answered yet',
				'request-failed'  => 'the request did not complete — network, timeout or a security plugin',
				'form-error'      => 'the form was refused (captcha, phone, or the server said no)',
				'fatal'           => 'the script threw an error — detail has the message',
			);

			$add( 'verdict', isset( $verdicts[ $event ] ) ? $verdicts[ $event ] : 'unknown event' );
		} else {
			$add( 'last event', 'NEVER — demo.js has not started since this build was installed' );
			$add( 'what that means', 'open the site in a normal browser tab, then run this again' );
		}
		$add( 'events recorded', $count );

		$leads = B4U_DB_Store::table();
		$picks = B4U_DB_Store::picks_table();
		$has   = (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $leads ) );

		$add( 'leads table', $has ? $leads . ' · ' . (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$leads}" ) . ' rows' : 'MISSING (' . $leads . ')' );
		$add( 'picks table', (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $picks ) ) ? $picks : 'MISSING (' . $picks . ')' );

		$add( 'recaptcha', '1' === self::opt( 'captcha_enabled' ) ? 'on (' . self::opt( 'captcha_version' ) . ')' : 'off' );

		$cache = array();
		$known = array(
			'LiteSpeed'        => 'LSCWP_V',
			'WP Rocket'        => 'WP_ROCKET_VERSION',
			'Autoptimize'      => 'AUTOPTIMIZE_PLUGIN_VERSION',
			'WP Fastest Cache' => 'WPFC_MAIN_PATH',
			'NitroPack'        => 'NITROPACK_VERSION',
			'Perfmatters'      => 'PERFMATTERS_VERSION',
			'Cloudflare'       => 'CLOUDFLARE_PLUGIN_DIR',
			'WP Super Cache'   => 'WPCACHECONFIGURL',
		);
		foreach ( $known as $name => $constant ) {
			if ( defined( $constant ) ) {
				$cache[] = $name;
			}
		}
		if ( function_exists( 'wp_cache_get' ) || defined( 'W3TC' ) ) {
			$cache[] = defined( 'W3TC' ) ? 'W3 Total Cache' : '';
		}
		$cache = array_filter( $cache );
		$add( 'cache plugins', $cache ? implode( ', ', $cache ) : 'none detected' );
		$add( 'object cache', wp_using_ext_object_cache() ? 'external' : 'database' );
		$add( 'last mail error', isset( $GLOBALS['b4u_db_last_mail_error'] ) ? $GLOBALS['b4u_db_last_mail_error'] : 'none' );

		$plugins = (array) get_option( 'active_plugins', array() );
		if ( is_multisite() ) {
			$plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
		}
		$lines[] = '';
		$lines[] = 'active plugins:';
		foreach ( $plugins as $plugin ) {
			$lines[] = '  - ' . $plugin;
		}

		header( 'Content-Type: text/plain; charset=utf-8' );
		echo "Build4U Demo Builder — health check\n";
		echo gmdate( 'Y-m-d H:i:s' ) . " UTC\n";
		echo str_repeat( '=', 60 ) . "\n";
		echo implode( "\n", $lines ) . "\n";
		echo str_repeat( '=', 60 ) . "\n";
		echo "If demo.js says MISSING, re-upload the folder. If the rest routes are missing,\n";
		echo "another plugin is filtering them. If a cache plugin is listed, purge it and\n";
		echo "reload the page before testing again.\n";
		exit;
	}

	public function admin_menu() {
		add_menu_page(
			'Demo Builder',
			'Demo Builder',
			'manage_options',
			'build4u-demo-builder',
			array( 'B4U_DB_Admin', 'render' ),
			'dashicons-layout',
			57
		);
	}

	/**
	 * CSV export handler.
	 */
	/**
	 * Show a stored page snapshot on its own, stylesheet included.
	 */
	public function view_snapshot() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-builder' ) );
		}
		check_admin_referer( 'b4u_db_snapshot' );

		$id   = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		$pick = B4U_DB_Store::pick( $id );

		if ( ! $pick ) {
			wp_die( esc_html__( 'That snapshot no longer exists.', 'build4u-demo-builder' ) );
		}

		$html = $this->clean_snapshot( $pick->snapshot );
		$css  = B4U_DB_URL . 'assets/demo.css?ver=' . B4U_DB_VERSION;

		header( 'Content-Type: text/html; charset=utf-8' );
		header( "Content-Security-Policy: default-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; base-uri 'none'; form-action 'none'" );

		echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
		echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
		echo '<title>Snapshot #' . esc_html( (string) $pick->id ) . '</title>';
		echo '<link rel="stylesheet" href="' . esc_url( $css ) . '">';
		echo '<style>html,body{margin:0;padding:0;background:#0b1017}.b4u-site{border-radius:0;border:0;min-height:100vh}.b4u-site-nav{position:static}</style>';
		echo '</head><body>' . $html . '</body></html>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised at write time and again above.
		exit;
	}

	public function export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-builder' ) );
		}
		check_admin_referer( 'b4u_db_export' );

		$rows = B4U_DB_Store::all( 5000 );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=build4u-demo-builder-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'ID', 'Name', 'Email', 'Phone', 'Company', 'City', 'Focus', 'Industry', 'Layout', 'Created' ) );
		foreach ( $rows as $row ) {
			fputcsv(
				$out,
				array(
					$row->id,
					$row->name,
					$row->email,
					isset( $row->phone ) ? $row->phone : '',
					$row->company,
					$row->city,
					$row->focus,
					$row->industry,
					$row->layout_hash,
					$row->created_at,
				)
			);
		}
		fclose( $out );
		exit;
	}

	/* ------------------------------------------------------------------
	 * Assets + markup
	 * --------------------------------------------------------------- */

	/**
	 * Register assets on every front-end page (the floating button can appear
	 * anywhere) but keep them cheap: one CSS file, one JS file, no CDN.
	 */
	public function register_assets() {
		wp_register_style( 'build4u-demo-builder', B4U_DB_URL . 'assets/demo.css', array(), B4U_DB_VERSION );
		wp_register_script( 'build4u-demo-builder', B4U_DB_URL . 'assets/demo.js', array(), B4U_DB_VERSION, true );

		// Cache plugins (LiteSpeed, WP Rocket, Autoptimize) combine, move and
		// delay scripts. A delayed or re-ordered copy of this file is the one
		// thing that silently breaks the demo, so both files ask to be left
		// alone. LiteSpeed reads data-no-optimize / data-no-defer /
		// data-no-delay, the others skip anything with data-no-optimize.
		add_filter( 'script_loader_tag', array( $this, 'protect_script' ), 10, 2 );
		add_filter( 'style_loader_tag', array( $this, 'protect_style' ), 10, 2 );

		$show = '1' === self::opt( 'show_float' );
		if ( $show || is_singular() ) {
			$post = is_singular() ? get_post() : null;
			$has  = $post instanceof WP_Post && has_shortcode( (string) $post->post_content, 'build4u_builder' );
			if ( $show || $has ) {
				$this->enqueue();
			}
		}
	}

	/**
	 * Enqueue and localise.
	 */
	private function enqueue() {
		if ( $this->enqueued || $this->assets_missing ) {
			return;
		}

		// A partial upload is the commonest reason a button "does nothing":
		// the PHP files land, the two asset files do not. The script is what
		// opens the dialog, so without it the page is a perfectly normal
		// website that ignores every click. Look before enqueueing.
		foreach ( array( 'assets/demo.css', 'assets/demo.js' ) as $b4u_asset ) {
			if ( ! is_readable( B4U_DB_DIR . $b4u_asset ) ) {
				$this->assets_missing[] = $b4u_asset;
			}
		}

		if ( $this->assets_missing ) {
			return;
		}

		$this->enqueued = true;

		wp_enqueue_style( 'build4u-demo-builder' );
		wp_enqueue_script( 'build4u-demo-builder' );

		if ( class_exists( 'B4U_DB_Recaptcha' ) ) {
			B4U_DB_Recaptcha::enqueue();
		}

		$industries = array();
		foreach ( B4U_DB_Blueprints::industries() as $key => $label ) {
			$industries[] = array(
				'key'   => $key,
				'label' => $label,
			);
		}

		wp_localize_script(
			'build4u-demo-builder',
			'B4U_DB_CONFIG',
			array(
				'restUrl'      => esc_url_raw( rest_url( 'build4u-demo-builder/v1/generate' ) ),
				'selectUrl'    => esc_url_raw( rest_url( 'build4u-demo-builder/v1/select' ) ),
				'requirePhone' => '1' === self::opt( 'require_phone' ),
				'version'      => B4U_DB_VERSION,
				'ajaxUrl'    => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
				'industries' => $industries,
				'imgBase'    => esc_url_raw( B4U_DB_URL . 'assets/img/' ),
				'path'       => wp_parse_url( home_url(), PHP_URL_PATH ) ? wp_parse_url( home_url(), PHP_URL_PATH ) : '/',
				'captcha'    => class_exists( 'B4U_DB_Recaptcha' ) ? B4U_DB_Recaptcha::client_config() : array( 'enabled' => false ),
			)
		);
	}

	/**
	 * Shortcode: an inline trigger.
	 *
	 * @param array<string,string> $atts Attributes.
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		$this->enqueue();

		$atts  = shortcode_atts( array( 'label' => '' ), $atts, 'build4u_builder' );
		$label = '' !== $atts['label'] ? $atts['label'] : self::opt( 'button_label' );

		return sprintf(
			'<button type="button" class="b4udb-inline" data-b4udb-open>%s</button>',
			esc_html( $label )
		);
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'build4u_builder', array( $this, 'render_shortcode' ) );
	}

	/**
	 * App shell in the footer: trigger, dialog and the preview overlay.
	 */
	public function print_app() {
		$show = '1' === self::opt( 'show_float' );

		if ( ! $show && ! $this->enqueued ) {
			return;
		}
		if ( ! $this->enqueued ) {
			$this->enqueue();
		}

		if ( $this->assets_missing ) {
			printf(
				'<p role="alert" style="position:fixed;left:12px;bottom:12px;z-index:2147483002;max-width:min(460px,calc(100vw - 24px));margin:0;padding:10px 13px;border-radius:10px;background:#b3261e;color:#fff;font:500 12px/1.5 system-ui,-apple-system,Segoe UI,sans-serif">Build4U Demo Builder: %s %s missing from the plugin folder. Re-upload the whole folder — the demo cannot open without the script.</p>',
				esc_html( implode( ', ', $this->assets_missing ) ),
				count( $this->assets_missing ) > 1 ? 'are' : 'is'
			);
			return;
		}
		?>
		<?php /* Printed before the shell and removed by demo.js the moment it runs. If
		    the script never starts, this line becomes visible and names the file to
		    open — the difference between a bug and a mystery. */ ?>
		<style>@keyframes b4udb-boot-wait{to{opacity:1}}</style>
		<p class="b4udb-boot" data-b4udb-boot role="alert" style="position:fixed;left:12px;bottom:12px;z-index:2147483002;max-width:min(460px,calc(100vw - 24px));margin:0;padding:10px 13px;border-radius:10px;background:#b3261e;color:#fff;font:500 12px/1.5 system-ui,-apple-system,Segoe UI,sans-serif;box-shadow:0 12px 30px rgba(0,0,0,.3);opacity:0;animation:b4udb-boot-wait .01s linear 3s forwards">
			<strong>Demo code did not start.</strong> Build <?php echo esc_html( B4U_DB_VERSION ); ?> — open
			<a href="<?php echo esc_url( B4U_DB_URL . 'assets/demo.js' ); ?>" target="_blank" rel="noopener" style="color:#fff">assets/demo.js</a>
			in a new tab. A 404 or an error page means the upload is incomplete; a minified or rewritten file means a cache plugin touched it.
		</p>
		<div class="b4udb">
			<?php if ( $show ) : ?>
				<button type="button" class="b4udb-fab" data-b4udb-open aria-haspopup="dialog" aria-controls="b4udb-dialog">
					<span class="b4udb-fab-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( self::opt( 'button_label' ) ); ?></span>
				</button>
			<?php endif; ?>

			<div class="b4udb-scrim" data-b4udb-scrim hidden></div>

			<div class="b4udb-dialog" id="b4udb-dialog" role="dialog" aria-modal="true" aria-labelledby="b4udb-title" data-lenis-prevent="true" hidden>
				<button type="button" class="b4udb-close" data-b4udb-close aria-label="Close">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
				</button>

				<div class="b4udb-body" data-b4udb-form-wrap>
					<span class="b4udb-eyebrow">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"></path></svg>
						Instant demo
					</span>
					<h2 class="b4udb-title" id="b4udb-title"><?php echo esc_html( self::opt( 'headline' ) ); ?></h2>
					<p class="b4udb-sub"><?php echo esc_html( self::opt( 'subline' ) ); ?></p>

					<form class="b4udb-form" data-b4udb-form novalidate onsubmit="return false">
						<div class="b4udb-field">
							<label for="b4udb-first">First name</label>
							<input type="text" id="b4udb-first" name="firstName" required autocomplete="given-name" placeholder="Rahul" />
						</div>
						<div class="b4udb-field">
							<label for="b4udb-last">Last name <span class="b4udb-opt">optional</span></label>
							<input type="text" id="b4udb-last" name="lastName" autocomplete="family-name" placeholder="Sharma" />
						</div>
						<div class="b4udb-field">
							<label for="b4udb-email">Work email</label>
							<input type="email" id="b4udb-email" name="email" required autocomplete="email" placeholder="rahul@company.com" />
						</div>
						<div class="b4udb-field">
							<label for="b4udb-phone">Phone number<?php echo '1' === self::opt( 'require_phone' ) ? '' : ' <span class="b4udb-opt">optional</span>'; ?></label>
							<input type="tel" id="b4udb-phone" name="phone" inputmode="tel" autocomplete="tel" maxlength="20"
								<?php echo '1' === self::opt( 'require_phone' ) ? 'required' : ''; ?> placeholder="+91 98765 43210" />
						</div>
						<div class="b4udb-field is-wide">
							<label for="b4udb-company">Company or brand</label>
							<input type="text" id="b4udb-company" name="company" required autocomplete="organization" placeholder="Skyline Logistics" />
						</div>
						<div class="b4udb-field is-wide">
							<label for="b4udb-city">City <span class="b4udb-opt">optional</span></label>
							<input type="text" id="b4udb-city" name="city" autocomplete="address-level2" maxlength="80" placeholder="Kanpur" />
						</div>
						<div class="b4udb-field is-wide">
							<label for="b4udb-focus">What do you sell? <span class="b4udb-opt">optional</span></label>
							<input type="text" id="b4udb-focus" name="focus" maxlength="160" placeholder="Polymer raw material distribution" />
						</div>

						<fieldset class="b4udb-field b4udb-industries">
							<legend>Industry</legend>
							<div class="b4udb-chips" data-b4udb-industries></div>
						</fieldset>

						<input type="text" name="b4u_hp" class="b4udb-hp" tabindex="-1" autocomplete="off" aria-hidden="true" />

					<?php if ( class_exists( 'B4U_DB_Recaptcha' ) && B4U_DB_Recaptcha::on_frontend() && 'v2' === B4U_DB_Recaptcha::version() ) : ?>
						<div class="b4udb-captcha" data-b4udb-captcha></div>
					<?php endif; ?>

						<p class="b4udb-error" data-b4udb-error role="alert" hidden></p>

						<button type="submit" class="b4udb-submit">
							<span>Build my demo</span>
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
						</button>
						<p class="b4udb-fine">Sample copy, built from your industry. No payment, no obligation.</p>
						<p class="b4udb-build" data-b4udb-build></p>
					</form>
				</div>

				<div class="b4udb-loading" data-b4udb-loading hidden>
					<span class="b4udb-spinner" aria-hidden="true"></span>
					<p>Assembling your demo page…</p>
				</div>

			<div class="b4udb-preview" id="b4udb-preview" data-lenis-prevent="true" role="dialog" aria-modal="true" aria-label="Demo preview" popover="manual" hidden>
				<div class="b4udb-dock">
					<div class="b4udb-dock-left">
						<span class="b4udb-tag">Layout <strong data-b4udb-layout>—</strong></span>
						<span class="b4udb-tag is-style" data-b4udb-style hidden>—</span>
						<span class="b4udb-dock-name">Preview for <strong data-b4udb-company>—</strong></span>
					</div>
					<div class="b4udb-dock-right">
						<div class="b4udb-device" role="group" aria-label="Preview width">
							<button type="button" class="is-active" data-b4udb-device="desktop">Desktop</button>
							<button type="button" data-b4udb-device="mobile">Mobile</button>
						</div>
						<button type="button" class="b4udb-select" data-b4udb-select>
							<span>Select this template</span>
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12.5 9 17.5 20 6.5"></path></svg>
						</button>
						<button type="button" class="b4udb-exit" data-b4udb-exit>
							Close preview
						</button>
					</div>
				</div>
				<div class="b4udb-scroll" data-b4udb-scroll data-lenis-prevent="true">
					<div class="b4udb-canvas" data-b4udb-canvas></div>
				</div>
				<div class="b4udb-thanks" data-b4udb-thanks hidden>
					<div class="b4udb-thanks-card" role="dialog" aria-live="polite" aria-label="Template selected">
						<span class="b4udb-thanks-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M4 12.5 9 17.5 20 6.5"></path></svg>
						</span>
						<p class="b4udb-thanks-title" data-b4udb-thanks-title>Great! Our team will get back to you soon.</p>
						<p class="b4udb-thanks-note" data-b4udb-thanks-note>We saved this exact page with your details.</p>
						<button type="button" class="b4udb-thanks-close" data-b4udb-thanks-close>Back to the preview</button>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------
	 * Lead intake
	 * --------------------------------------------------------------- */

	/**
	 * REST route.
	 */
	public function register_rest_route() {
		register_rest_route(
			'build4u-demo-builder/v1',
			'/generate',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_generate' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'build4u-demo-builder/v1',
			'/select',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_select' ),
				'permission_callback' => '__return_true',
			)
		);
	}



	/**
	 * Remember why a wp_mail() call failed, for the diagnostics panel.
	 *
	 * @param WP_Error $error Failure object.
	 */
	public function log_mail_failure( $error ) {
		if ( is_object( $error ) && method_exists( $error, 'get_error_message' ) ) {
			$GLOBALS['b4u_db_last_mail_error'] = (string) $error->get_error_message();
		}
	}

	/**
	 * Where the demo mail is sent from: the site's own domain, never wordpress@.
	 *
	 * @return string
	 */
	private function mail_from() {
		$override = (string) self::opt( 'from_email' );
		if ( is_email( $override ) ) {
			return $override;
		}

		// The studio mailbox first: its domain is the one with SPF and DKIM.
		$notify = (string) self::opt( 'notify_email' );
		$domain = $this->address_domain( $notify );
		if ( '' !== $domain && ! $this->is_temp_host( $domain ) ) {
			return 'noreply@' . $domain;
		}

		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		$host = $host ? preg_replace( '/^www\./i', '', (string) $host ) : '';
		if ( '' !== $host && ! $this->is_temp_host( $host ) ) {
			return 'noreply@' . $host;
		}

		$admin  = (string) get_option( 'admin_email' );
		$domain = $this->address_domain( $admin );
		if ( '' !== $domain && ! $this->is_temp_host( $domain ) ) {
			return 'noreply@' . $domain;
		}

		return is_email( $admin ) ? $admin : 'noreply@example.com';
	}

	/**
	 * The From address the admin screen should show, without sending anything.
	 *
	 * @return string
	 */
	public static function mail_from_preview() {
		try {
			return self::instance()->mail_from();
		} catch ( \Throwable $e ) {
			return '';
		}
	}

	/**
	 * Domain part of an address, lower-cased, or '' when there is none.
	 *
	 * @param string $email Address.
	 * @return string
	 */
	private function address_domain( $email ) {
		$at = strrpos( (string) $email, '@' );

		return ( false === $at ) ? '' : strtolower( substr( (string) $email, $at + 1 ) );
	}

	/**
	 * Is this a throwaway build host (Hostinger preview, WP Engine, localhost,
	 * an IP)? Mail sent From such a domain has no SPF, so Gmail bins it.
	 *
	 * @param string $host Host name.
	 * @return bool
	 */
	private function is_temp_host( $host ) {
		$host = strtolower( trim( (string) $host ) );

		if ( '' === $host || 'localhost' === $host || false === strpos( $host, '.' ) ) {
			return true;
		}

		if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
			return true;
		}

		$known = apply_filters(
			'build4u_db_temp_hosts',
			array(
				'hostingersite.com',
				'hostinger.site',
				'myftpupload.com',
				'wpengine.com',
				'kinsta.cloud',
				'pantheonsite.io',
				'flywheelsites.com',
				'elementor.cloud',
				'litespeed.cloud',
				'wpcomstaging.com',
				'tempurl.com',
				'ngrok.io',
				'test',
				'local',
				'invalid',
				'example.com',
			)
		);

		foreach ( (array) $known as $needle ) {
			$needle = strtolower( (string) $needle );
			if ( '' === $needle ) {
				continue;
			}
			if ( $host === $needle || substr( $host, -( strlen( $needle ) + 1 ) ) === '.' . $needle ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Ring buffer of the last mail attempts, shown in wp-admin.
	 *
	 * @param array<string,mixed> $entry Entry.
	 */
	private function log_mail( array $entry ) {
		$log = get_option( 'b4u_db_mail_log', array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		array_unshift( $log, $entry );
		update_option( 'b4u_db_mail_log', array_slice( $log, 0, 8 ), false );
	}

	/**
	 * Every plugin mail goes through here: domain-matched From, plain text,
	 * Reply-To the studio, and a log entry whether it worked or not.
	 *
	 * @param string $to      Recipient.
	 * @param string $subject Subject.
	 * @param string $body    Plain-text body.
	 * @param string $context Short label for the log ('code', 'lead', 'test').
	 * @return bool
	 */
	private function send_mail( $to, $subject, $body, $context = '' ) {
		$from = $this->mail_from();
		$name = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$name = $name ? preg_replace( '/^www\./i', '', $name ) : 'Build4U Demo';
		$notify = (string) self::opt( 'notify_email' );

		$from_cb = static function () use ( $from ) {
			return $from;
		};
		$name_cb = static function () use ( $name ) {
			return $name;
		};
		$type_cb = static function () {
			return 'text/plain';
		};

		add_filter( 'wp_mail_from', $from_cb, 99 );
		add_filter( 'wp_mail_from_name', $name_cb, 99 );
		add_filter( 'wp_mail_content_type', $type_cb, 99 );

		$headers = array();
		if ( is_email( $notify ) ) {
			$headers[] = 'Reply-To: ' . $notify;
		}

		$GLOBALS['b4u_db_last_mail_error'] = '';
		$sent = wp_mail( $to, $subject, $body, $headers );
		$error = isset( $GLOBALS['b4u_db_last_mail_error'] ) ? (string) $GLOBALS['b4u_db_last_mail_error'] : '';

		remove_filter( 'wp_mail_from', $from_cb, 99 );
		remove_filter( 'wp_mail_from_name', $name_cb, 99 );
		remove_filter( 'wp_mail_content_type', $type_cb, 99 );

		$this->log_mail(
			array(
				'at'      => current_time( 'mysql' ),
				'to'      => $to,
				'context' => $context,
				'ok'      => (bool) $sent,
				'error'   => $error,
				'from'    => $from,
			)
		);

		return (bool) $sent;
	}

	/**
	 * Admin action: send one test message and report what happened.
	 */
	public function send_test_mail() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-builder' ) );
		}
		check_admin_referer( 'b4u_db_mailtest' );

		$to = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
		if ( ! is_email( $to ) ) {
			$to = (string) self::opt( 'notify_email' );
		}
		if ( ! is_email( $to ) ) {
			$to = (string) get_option( 'admin_email' );
		}

		$sent  = $this->send_mail(
			$to,
			'Build4U Demo Builder: test message',
			"This is a test from Build4U Demo Builder.\n\nIf you can read this, the site can send mail, so lead notifications will reach your inbox.\n\nSent from " . home_url(),
			'test'
		);
		$error = isset( $GLOBALS['b4u_db_last_mail_error'] ) ? (string) $GLOBALS['b4u_db_last_mail_error'] : '';

		$args = array(
			'page'        => 'build4u-demo-builder',
			'b4u_mail'    => $sent ? 'ok' : 'fail',
			'b4u_mail_to' => rawurlencode( $to ),
		);
		if ( $error ) {
			$args['b4u_mail_err'] = rawurlencode( wp_strip_all_tags( $error ) );
		}

		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Keep a phone number in one predictable shape: an optional plus and up
	 * to fifteen digits.
	 *
	 * @param string $raw Raw input.
	 * @return string
	 */
	private static function clean_phone( $raw ) {
		$raw    = trim( (string) $raw );
		$plus   = ( '' !== $raw && '+' === substr( $raw, 0, 1 ) ) ? '+' : '';
		$digits = preg_replace( '/[^0-9]/', '', $raw );

		return $plus . substr( (string) $digits, 0, 15 );
	}

	/**
	 * REST handler for "Select this template".
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_select( WP_REST_Request $request ) {
		$result = $this->process_select(
			array(
				'lead_id'     => $request->get_param( 'lead_id' ),
				'name'        => $request->get_param( 'name' ),
				'email'       => $request->get_param( 'email' ),
				'company'     => $request->get_param( 'company' ),
				'city'        => $request->get_param( 'city' ),
				'industry'    => $request->get_param( 'industry' ),
				'layout_hash' => $request->get_param( 'layout_hash' ),
				'template_id' => $request->get_param( 'template_id' ),
				'snapshot'    => $request->get_param( 'snapshot' ),
			)
		);

		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		return new WP_REST_Response( $result, $status );
	}

	/**
	 * admin-ajax fallback for the select button.
	 */
	public function handle_select_ajax() {
		$raw     = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$decoded = json_decode( (string) $raw, true );

		if ( ! is_array( $decoded ) ) {
			wp_send_json( array( 'ok' => false, 'message' => 'Malformed request.' ), 400 );
		}

		$result = $this->process_select( $decoded );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		wp_send_json( $result, $status );
	}

	/**
	 * Keep a page snapshot safe to store and re-serve.
	 *
	 * @param string $html Raw markup.
	 * @return string
	 */
	private function clean_snapshot( $html ) {
		$html = (string) $html;

		if ( '' === trim( $html ) || strlen( $html ) > 700000 ) {
			return '';
		}

		$html = preg_replace( '#<(script|iframe|object|embed|style|link|meta)\b[^>]*>.*?</\1>#is', '', $html );
		$html = preg_replace( '#</?(script|iframe|object|embed|style|link|meta)\b[^>]*>#i', '', (string) $html );
		$html = preg_replace( "#\son[a-z]+\s*=\s*(?:\"[^\"]*\"|'[^']*'|[^\s>]+)#i", '', (string) $html );
		$html = preg_replace( '#(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2#i', '$1="#placeholder"', (string) $html );

		return trim( (string) $html );
	}

	/**
	 * Store a selected template plus the page snapshot the visitor saw.
	 *
	 * @param array<string,mixed> $params Raw parameters.
	 * @return array<string,mixed>
	 */
	private function process_select( array $params ) {
		$snapshot = $this->clean_snapshot( isset( $params['snapshot'] ) ? $params['snapshot'] : '' );

		if ( '' === $snapshot ) {
			return array( 'ok' => false, 'message' => 'The preview was empty. Reload the page and try again.', 'status' => 400 );
		}

		$company  = isset( $params['company'] ) ? sanitize_text_field( (string) $params['company'] ) : '';
		$name     = isset( $params['name'] ) ? sanitize_text_field( (string) $params['name'] ) : '';
		$email    = isset( $params['email'] ) ? sanitize_email( (string) $params['email'] ) : '';
		$city     = isset( $params['city'] ) ? sanitize_text_field( (string) $params['city'] ) : '';
		$industry = isset( $params['industry'] ) ? sanitize_key( (string) $params['industry'] ) : '';
		$hash     = isset( $params['layout_hash'] ) ? sanitize_text_field( (string) $params['layout_hash'] ) : '';
		$tpl      = isset( $params['template_id'] ) ? sanitize_text_field( (string) $params['template_id'] ) : '';
		$lead_id  = isset( $params['lead_id'] ) ? absint( $params['lead_id'] ) : 0;

		if ( strlen( $hash ) > 80 ) {
			$hash = substr( $hash, 0, 80 );
		}
		if ( strlen( $tpl ) > 40 ) {
			$tpl = substr( $tpl, 0, 40 );
		}

		$throttle = 'b4u_db_pick_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli' );
		$hits     = (int) get_transient( $throttle );

		if ( $hits > 20 ) {
			return array( 'ok' => false, 'message' => 'Too many attempts just now. Please try again in a few minutes.', 'status' => 429 );
		}

		set_transient( $throttle, $hits + 1, 15 * MINUTE_IN_SECONDS );

		$id = B4U_DB_Store::insert_pick(
			array(
				'lead_id'     => $lead_id,
				'name'        => $name,
				'email'       => $email,
				'company'     => $company,
				'city'        => $city,
				'industry'    => $industry,
				'layout_hash' => $hash,
				'template_id' => $tpl,
				'snapshot'    => $snapshot,
			)
		);

		if ( ! $id ) {
			return array( 'ok' => false, 'message' => 'We could not save that just now. Please try again.', 'status' => 500 );
		}

		$notify = (string) self::opt( 'notify_email' );
		if ( is_email( $notify ) ) {
			$link = admin_url( 'admin.php?page=build4u-demo-builder#b4udb-picks' );
			$this->send_mail(
				$notify,
				'Template selected: ' . ( '' !== $company ? $company : ( '' !== $name ? $name : 'demo visitor' ) ),
				"Someone picked a demo template.\n\nName: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nIndustry: {$industry}\nTemplate: {$tpl}\nLayout: {$hash}\n\nThe full page snapshot is saved in Demo Builder:\n{$link}",
				'select'
			);
		}

		return array(
			'ok'      => true,
			'id'      => (int) $id,
			'message' => 'Great! Our team will get back to you soon.',
		);
	}

	/**
	 * REST handler.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_generate( WP_REST_Request $request ) {
		$params = array(
			'name'      => $request->get_param( 'name' ),
			'firstName' => $request->get_param( 'firstName' ),
			'lastName'  => $request->get_param( 'lastName' ),
			'email'    => $request->get_param( 'email' ),
			'company'  => $request->get_param( 'company' ),
			'phone'    => $request->get_param( 'phone' ),
			'city'     => $request->get_param( 'city' ),
			'focus'    => $request->get_param( 'focus' ),
			'industry' => $request->get_param( 'industry' ),
			'hp'       => $request->get_param( 'b4u_hp' ),
			'captchaToken' => $request->get_param( 'captchaToken' ),
		);

		$result = $this->process( $params );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		return new WP_REST_Response( $result, $status );
	}

	/**
	 * admin-ajax fallback.
	 */
	public function handle_ajax() {
		$raw     = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$decoded = json_decode( (string) $raw, true );

		if ( ! is_array( $decoded ) ) {
			wp_send_json( array( 'ok' => false, 'message' => 'Malformed request.' ), 400 );
		}

		$result = $this->process( $decoded );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		wp_send_json( $result, $status );
	}

	/** @var callable[] Work that must never delay the demo response. */
	private $later = array();

	/**
	 * Keep the demo script out of cache plugins' optimisers.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Registered handle.
	 * @return string
	 */
	public function protect_script( $tag, $handle ) {
		if ( 'build4u-demo-builder' !== $handle || false !== strpos( $tag, 'data-no-optimize' ) ) {
			return $tag;
		}

		return str_replace( ' src=', ' data-no-optimize="1" data-no-defer="1" data-no-delay="1" src=', $tag );
	}

	/**
	 * Keep the demo stylesheet out of cache plugins' optimisers.
	 *
	 * @param string $tag    Style tag.
	 * @param string $handle Registered handle.
	 * @return string
	 */
	public function protect_style( $tag, $handle ) {
		if ( 'build4u-demo-builder' !== $handle || false !== strpos( $tag, 'data-no-optimize' ) ) {
			return $tag;
		}

		return str_replace( ' href=', ' data-no-optimize="1" href=', $tag );
	}

	/**
	 * Queue work for after the response has been handed to the browser.
	 *
	 * The notification email used to run before the JSON was returned, so a
	 * slow mailbox kept the visitor on a spinner (and could hit the host's
	 * execution limit, which looked like "the demo never appears"). The lead
	 * row is already saved when this is queued, so nothing is lost if the job
	 * never completes.
	 *
	 * @param callable $job Work to run at shutdown.
	 * @return void
	 */
	private function defer( callable $job ) {
		$this->later[] = $job;

		if ( ! has_action( 'shutdown', array( $this, 'run_later' ) ) ) {
			add_action( 'shutdown', array( $this, 'run_later' ), 1 );
		}
	}

	/**
	 * Run queued work, after flushing the response where the SAPI allows it.
	 *
	 * @return void
	 */
	public function run_later() {
		if ( ! $this->later ) {
			return;
		}

		$jobs       = $this->later;
		$this->later = array();

		// PHP-FPM only: the JSON is on its way to the browser from here on.
		if ( function_exists( 'fastcgi_finish_request' ) ) {
			fastcgi_finish_request();
		}

		if ( function_exists( 'ignore_user_abort' ) ) {
			ignore_user_abort( true );
		}

		$limit = (int) ini_get( 'max_execution_time' );
		if ( $limit > 0 && $limit < 60 && function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 60 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}

		foreach ( $jobs as $job ) {
			try {
				$job();
			} catch ( \Throwable $e ) {
				// A CRM or mail failure must never break the page.
			}
		}
	}

	/**
	 * Trim a string to a character limit without requiring mbstring.
	 *
	 * Some shared hosts run PHP without the mbstring extension; an
	 * unconditional mb_substr() there turns the demo form into a fatal error.
	 *
	 * @param mixed $value Raw value.
	 * @param int   $limit Maximum characters.
	 * @return string
	 */
	private static function clip( $value, $limit ) {
		$value = (string) $value;
		$limit = max( 0, (int) $limit );

		if ( function_exists( 'mb_substr' ) ) {
			return mb_substr( $value, 0, $limit );
		}

		if ( preg_match( '/^.{0,' . $limit . '}/us', $value, $match ) ) {
			return $match[0];
		}

		return substr( $value, 0, $limit );
	}

	/**
	 * Character count with a plain-PHP fallback.
	 *
	 * @param mixed $value Raw value.
	 * @return int
	 */
	private static function length( $value ) {
		$value = (string) $value;

		if ( function_exists( 'mb_strlen' ) ) {
			return mb_strlen( $value );
		}

		$count = preg_match_all( '/./us', $value );

		return false === $count ? strlen( $value ) : $count;
	}

	/**
	 * Validate, store, notify and build the demo payload.
	 *
	 * @param array<string,mixed> $p Raw values.
	 * @return array<string,mixed>
	 */
	private function process( array $p ) {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'b4u_db_rate_' . md5( $ip );
		$hit = (int) get_transient( $key );

		if ( $hit >= 8 ) {
			return array(
				'ok'      => false,
				'message' => 'Too many demo requests from this connection. Please try again later.',
				'status'  => 429,
			);
		}
		set_transient( $key, $hit + 1, 15 * MINUTE_IN_SECONDS );

		if ( ! empty( $p['hp'] ) ) {
			return array(
				'ok'      => false,
				'message' => 'Request rejected.',
				'status'  => 400,
			);
		}

		$captcha = class_exists( 'B4U_DB_Recaptcha' )
			? B4U_DB_Recaptcha::verify( isset( $p['captchaToken'] ) ? (string) $p['captchaToken'] : '', $ip )
			: true;

		if ( is_wp_error( $captcha ) ) {
			return array(
				'ok'      => false,
				'code'    => 'captcha',
				'mode'    => 'captcha',
				'message' => $captcha->get_error_message(),
				'status'  => 403,
			);
		}

		$first    = sanitize_text_field( (string) ( $p['firstName'] ?? '' ) );
		$last     = sanitize_text_field( (string) ( $p['lastName'] ?? '' ) );
		$first    = self::clip( $first, 60 );
		$last     = self::clip( $last, 60 );

		// Older clients only send one `name` field; keep accepting it.
		$fallback = sanitize_text_field( (string) ( $p['name'] ?? '' ) );
		if ( '' === $first && '' !== $fallback ) {
			$words = preg_split( '/\s+/', trim( $fallback ), 2 );
			$first = isset( $words[0] ) ? (string) $words[0] : '';
			$last  = isset( $words[1] ) ? (string) $words[1] : $last;
		}

		$name     = trim( $first . ' ' . $last );
		$email    = sanitize_email( (string) ( $p['email'] ?? '' ) );
		$company  = sanitize_text_field( (string) ( $p['company'] ?? '' ) );
		$industry = sanitize_key( (string) ( $p['industry'] ?? 'saas' ) );

		$allowed = array_keys( B4U_DB_Blueprints::industries() );
		if ( ! in_array( $industry, $allowed, true ) ) {
			$industry = 'saas';
		}

		$city  = isset( $p['city'] ) ? sanitize_text_field( (string) $p['city'] ) : '';
		$focus = isset( $p['focus'] ) ? sanitize_text_field( (string) $p['focus'] ) : '';
		$city  = self::clip( $city, 80 );
		$focus = self::clip( $focus, 160 );
		$phone = self::clean_phone( isset( $p['phone'] ) ? (string) $p['phone'] : '' );

		if ( self::length( $first ) < 2 || ! is_email( $email ) || self::length( $company ) < 2 ) {
			return array(
				'ok'      => false,
				'code'    => 'name',
				'message' => 'Please check your first name, email and company name.',
				'status'  => 400,
			);
		}

		if ( '1' === self::opt( 'require_phone' ) && strlen( (string) preg_replace( '/[^0-9]/', '', $phone ) ) < 7 ) {
			return array(
				'ok'      => false,
				'code'    => 'phone',
				'message' => 'Please add a phone number with its country code, for example +91 98765 43210.',
				'status'  => 400,
			);
		}

		$layout = B4U_DB_Store::next_layout();
		$id     = B4U_DB_Store::insert(
			array(
				'name'        => $name,
				'email'       => $email,
				'company'     => $company,
				'industry'    => $industry,
				'city'        => $city,
				'focus'       => $focus,
				'phone'       => $phone,
				'layout_hash' => $layout['hash'],
			)
		);

		// The notification email stays behind the response, as before.
		$this->defer(
			function () use ( $name, $email, $phone, $company, $city, $focus, $industry, $layout ) {
				$notify = (string) self::opt( 'notify_email' );
				if ( is_email( $notify ) ) {
					$hash = isset( $layout['hash'] ) ? $layout['hash'] : '';
					$this->send_mail(
						$notify,
						'New demo request: ' . $company,
						"Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nCompany: {$company}\nCity: {$city}\nDoes: {$focus}\nIndustry: {$industry}\nLayout: {$hash}\n\nOpen Demo Builder in wp-admin for the full list.",
						'lead'
					);
				}
			}
		);

		return array(
			'ok'       => true,
			'id'       => (int) $id,
			'name'     => $name,
			'email'    => $email,
			'phone'    => $phone,
			'company'  => $company,
			'industry' => $industry,
			'layout'   => array(
				'h'    => (int) $layout['h'],
				't'    => (int) $layout['t'],
				'hash' => $layout['hash'],
				'id'   => isset( $layout['layout_id'] ) ? (string) $layout['layout_id'] : '',
			),
			'style'    => isset( $layout['style'] ) ? $layout['style'] : array(),
			'profile'  => array(
				'name'    => $name,
				'city'    => $city,
				'focus'   => $focus,
				'company' => $company,
			),
			'blueprint' => B4U_DB_Blueprints::build( $industry, $company ),
		);
	}
}

/**
 * Activation: create the leads table.
 */
function b4u_db_activate() {
	if ( ! class_exists( 'B4U_DB_Store' ) ) {
		return;
	}

	// The activation is the moment the cached HTML becomes wrong.
	if ( class_exists( 'B4U_DB_Plugin' ) ) {
		B4U_DB_Plugin::purge_caches();
		update_option( 'b4u_db_asset_version', B4U_DB_VERSION, false );
	}

	try {
		B4U_DB_Store::install();
	} catch ( \Throwable $e ) {
		update_option(
			'b4u_db_install_error',
			array(
				'message' => $e->getMessage(),
				'file'    => $e->getFile(),
				'line'    => $e->getLine(),
			)
		);
	}
}
register_activation_hook( __FILE__, 'b4u_db_activate' );

/**
 * Uninstall: drop options and the table.
 */
function b4u_db_uninstall() {
	global $wpdb;

	foreach ( array( 'notify_email', 'button_label', 'show_float', 'headline', 'subline', 'require_phone', 'from_email', 'captcha_enabled', 'captcha_version', 'captcha_site_key', 'captcha_secret', 'captcha_threshold' ) as $key ) {
		delete_option( 'b4u_db_' . $key );
	}
	delete_option( 'b4u_db_db_version' );

	delete_option( 'b4u_db_boot_log' );
	delete_option( 'b4u_db_boot_count' );

	$table = $wpdb->prefix . 'b4u_db_leads';
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}
register_uninstall_hook( __FILE__, 'b4u_db_uninstall' );

if ( class_exists( 'B4U_DB_Plugin' ) ) {
	try {
		B4U_DB_Plugin::instance();
	} catch ( \Throwable $e ) {
		// A runtime error used to white-screen the whole site. Record it and
		// show it to the admin instead.
		update_option(
			'b4u_db_boot_error',
			array(
				'message' => $e->getMessage(),
				'file'    => $e->getFile(),
				'line'    => $e->getLine(),
			)
		);
	}
}

/*
 * Surface any captured boot/activation error to the admin, then clear it so it
 * does not linger after the cause is fixed.
 */
add_action(
	'admin_notices',
	static function () {
		foreach ( array( 'b4u_boot_error' => 'b4u_db_boot_error', 'b4u_install_error' => 'b4u_db_install_error' ) as $notice => $option ) {
			$error = get_option( $option );
			if ( empty( $error ) ) {
				continue;
			}
			$message = is_array( $error ) ? ( isset( $error['message'] ) ? $error['message'] : '' ) : (string) $error;
			$where   = is_array( $error ) && ! empty( $error['file'] ) ? ' in ' . $error['file'] . ':' . (int) $error['line'] : '';
			printf(
				'<div class="notice notice-error"><p><strong>Build4U Demo Builder:</strong> %s%s</p></div>',
				esc_html( $message ),
				esc_html( $where )
			);
			delete_option( $option );
		}
	}
);
