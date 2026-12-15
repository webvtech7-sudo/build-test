<?php
/**
 * Plugin Name:       Build4U Demo Suite
 * Plugin URI:        https://build4u.in/
 * Description:       Refined release of the Build4U demo button — floating “preview a free demo” trigger that captures a lead with a phone number, builds a nine-section industry demo in a full-screen preview with its own palette, headline treatment, fonts and bundled photography, pushes every lead to Zoho CRM, and can put reCAPTCHA in front of the form. No CDN of its own, no framework, no external requests unless you switch reCAPTCHA on.
 * Version:           3.0.5
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-demo-suite
 */

defined( 'ABSPATH' ) || exit;

/*
 * One demo plugin per site.
 *
 * This plugin is a refined rebuild of Build4U Demo Studio and deliberately
 * reuses the same classes, tables and option keys, so a site can switch
 * between the two without losing a single setting, the Zoho connection or a
 * saved lead. The flip side is that only one of them may be active: loading
 * both would redeclare the same classes and white-screen the site, so this
 * copy steps aside with a plain explanation instead.
 *
 * The check has to be a constant: PHP early-binds plain classes, so
 * `class_exists( 'B4U_Demo_Plugin' )` is already true inside this very file.
 * B4U_DEMO_VERSION, on the other hand, is only set by whichever plugin file
 * has actually run — and WordPress loads the plugins alphabetically, so the
 * studio copy has always run first when both are active.
 */
if ( defined( 'B4U_DEMO_VERSION' ) ) {
	add_action(
		'admin_notices',
		static function () {
			echo '<div class="notice notice-error"><p><strong>Build4U Demo Suite:</strong> Build4U Demo Studio is still active. Deactivate it to use this plugin — your settings, Zoho connection and saved leads carry over unchanged.</p></div>';
		}
	);

	return;
}

define( 'B4U_DEMO_VERSION', '3.0.5' );
define( 'B4U_DEMO_FILE', __FILE__ );
define( 'B4U_DEMO_DIR', plugin_dir_path( __FILE__ ) );
define( 'B4U_DEMO_URL', plugin_dir_url( __FILE__ ) );

/*
 * Load the classes defensively. A half-uploaded plugin folder used to mean a
 * site-wide fatal ("critical error") with no explanation; now a missing file
 * stops this plugin only and tells the admin what to re-upload.
 */
$b4u_demo_files = array(
	'includes/class-b4u-demo-blueprints.php' => 'B4U_Demo_Blueprints',
	'includes/class-b4u-demo-styles.php'     => 'B4U_Demo_Styles',
	'includes/class-b4u-demo-store.php'      => 'B4U_Demo_Store',
	'includes/class-b4u-demo-zoho.php'       => 'B4U_Demo_Zoho',
	'includes/class-b4u-demo-recaptcha.php'  => 'B4U_Demo_Recaptcha',
	'includes/class-b4u-demo-admin.php'      => 'B4U_Demo_Admin',
);

$b4u_demo_missing = array();
foreach ( $b4u_demo_files as $b4u_demo_file => $b4u_demo_class ) {
	$b4u_demo_path = B4U_DEMO_DIR . $b4u_demo_file;
	if ( ! is_readable( $b4u_demo_path ) ) {
		$b4u_demo_missing[] = $b4u_demo_file;
		continue;
	}
	require_once $b4u_demo_path;
	if ( ! class_exists( $b4u_demo_class, false ) ) {
		$b4u_demo_missing[] = $b4u_demo_file;
	}
}

if ( ! empty( $b4u_demo_missing ) ) {
	add_action(
		'admin_notices',
		static function () use ( $b4u_demo_missing ) {
			printf(
				'<div class="notice notice-error"><p><strong>Build4U Demo Suite:</strong> %s %s missing or unreadable. Re-upload the whole <code>build4u-demo-suite</code> folder — the demo button stays off until then.</p></div>',
				esc_html( implode( ', ', $b4u_demo_missing ) ),
				count( $b4u_demo_missing ) > 1 ? 'are' : 'is'
			);
		}
	);
	return;
}

unset( $b4u_demo_files, $b4u_demo_missing, $b4u_demo_file, $b4u_demo_class, $b4u_demo_path );

/**
 * Bootstrap.
 */
final class B4U_Demo_Plugin {

	/** Options group for the general settings form. */
	const GROUP = 'b4u_demo_group';

	/** Options group for the Zoho connection form. */
	const ZOHO_GROUP = 'b4u_demo_zoho';

	/** Options group for the field-mapping form. */
	const MAP_GROUP = 'b4u_demo_map';

	/** Options group for the reCAPTCHA form. */
	const CAPTCHA_GROUP = 'b4u_demo_captcha';

	/**
	 * Cron hook that pushes one stored lead to Zoho.
	 */
	const PUSH_HOOK = 'b4u_demo_push_lead';

	/**
	 * Seconds a lead waits in the table before the CRM push is attempted.
	 */
	const PUSH_DELAY = 180;

	/**
	 * Singleton.
	 *
	 * @var B4U_Demo_Plugin|null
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
	 * Instance.
	 *
	 * @return B4U_Demo_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'register_shortcode' ) );
		if ( method_exists( 'B4U_Demo_Store', 'maybe_upgrade' ) ) {
			add_action( 'plugins_loaded', array( 'B4U_Demo_Store', 'maybe_upgrade' ) );
		}
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'wp_footer', array( $this, 'print_app' ), 5 );

		add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );
		add_action( 'wp_ajax_b4u_demo_generate', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_demo_generate', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_b4u_demo_select', array( $this, 'handle_select_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_demo_select', array( $this, 'handle_select_ajax' ) );
		add_action( 'admin_post_b4u_demo_zoho_connect', array( $this, 'zoho_connect' ) );
		add_action( 'admin_post_b4u_demo_zoho_callback', array( $this, 'zoho_callback' ) );
		add_action( 'admin_post_b4u_demo_zoho_code', array( $this, 'zoho_code' ) );
		add_action( 'admin_post_b4u_demo_zoho_disconnect', array( $this, 'zoho_disconnect' ) );
		add_action( 'admin_post_b4u_demo_zoho_push', array( $this, 'zoho_push' ) );
		add_action( self::PUSH_HOOK, array( $this, 'push_lead_job' ) );
		add_action( 'admin_init', array( $this, 'maybe_push_queued' ) );
		add_action( 'admin_post_b4u_demo_zoho_test', array( $this, 'zoho_test' ) );

		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_b4u_demo_export', array( $this, 'export_csv' ) );
		add_action( 'admin_post_b4u_demo_snapshot', array( $this, 'view_snapshot' ) );
		add_action( 'admin_post_b4u_demo_mailtest', array( $this, 'send_test_mail' ) );
		add_action( 'wp_mail_failed', array( $this, 'log_mail_failure' ) );
		add_action( 'admin_notices', array( $this, 'asset_notice' ) );
		add_action( 'admin_post_b4u_demo_selftest', array( $this, 'self_test' ) );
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
			'zoho_datacenter'    => 'in',
			'zoho_delivery'      => 'auto',
			'zoho_client_id'     => '',
			'zoho_client_secret' => '',
			'zoho_org_id'        => '',
			'zoho_form_id'       => '',
			'zoho_webhook'       => '',
			'captcha_enabled'    => '0',
			'captcha_version'    => 'v3',
			'captcha_site_key'   => '',
			'captcha_secret'     => '',
			'captcha_threshold'  => '0.5',
		);

		$value = get_option( 'b4u_demo_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
		return (string) $value;
	}

	/**
	 * Register settings.
	 */
	public function register_settings() {
		register_setting( self::GROUP, 'b4u_demo_notify_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => get_option( 'admin_email' ) ) );
		register_setting( self::GROUP, 'b4u_demo_button_label', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Preview a free demo' ) );
		register_setting( self::GROUP, 'b4u_demo_show_float', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( self::GROUP, 'b4u_demo_headline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'See your own website before you pay for one' ) );
		register_setting( self::GROUP, 'b4u_demo_from_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => '' ) );
		register_setting( self::GROUP, 'b4u_demo_require_phone', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( self::GROUP, 'b4u_demo_subline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Three details, one industry, and an eleven-section demo built from real copy for your business.' ) );

		// Each form gets its own option group, so saving the field map never blanks the credentials.
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_datacenter', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_datacenter' ), 'default' => 'in' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_delivery', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_delivery' ), 'default' => 'auto' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_client_id', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_client_secret', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_secret' ), 'default' => '' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_org_id', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_form_id', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( self::ZOHO_GROUP, 'b4u_demo_zoho_webhook', array( 'type' => 'string', 'sanitize_callback' => 'esc_url_raw', 'default' => '' ) );

		register_setting( self::MAP_GROUP, 'b4u_demo_map_api', array( 'type' => 'array', 'sanitize_callback' => array( $this, 'sanitize_map' ), 'default' => array() ) );
		register_setting( self::MAP_GROUP, 'b4u_demo_map_webform', array( 'type' => 'array', 'sanitize_callback' => array( $this, 'sanitize_map' ), 'default' => array() ) );

		register_setting( self::CAPTCHA_GROUP, 'b4u_demo_captcha_enabled', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '0' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_demo_captcha_version', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_captcha_version' ), 'default' => 'v3' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_demo_captcha_site_key', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_demo_captcha_secret', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_secret' ), 'default' => '' ) );
		register_setting( self::CAPTCHA_GROUP, 'b4u_demo_captcha_threshold', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_threshold' ), 'default' => '0.5' ) );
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
	 * Keep known Zoho data centre codes.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_datacenter( $value ) {
		$value = sanitize_key( (string) $value );

		return isset( B4U_Demo_Zoho::HOSTS[ $value ] ) ? $value : 'in';
	}

	/**
	 * Keep known delivery modes.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_delivery( $value ) {
		$value = sanitize_key( (string) $value );

		return in_array( $value, array( 'auto', 'api', 'webhook', 'webform' ), true ) ? $value : 'auto';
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

	/**
	 * Field-mapping array: logical key => Zoho field name.
	 *
	 * @param mixed $value Raw.
	 * @return array<string,string>
	 */
	public function sanitize_map( $value ) {
		$clean = array();

		if ( ! is_array( $value ) ) {
			return $clean;
		}

		$allowed = class_exists( 'B4U_Demo_Zoho' ) ? array_keys( B4U_Demo_Zoho::DEFAULT_API_MAP ) : array();

		foreach ( $value as $key => $field ) {
			$key = sanitize_key( (string) $key );
			if ( '' === $key || ( $allowed && ! in_array( $key, $allowed, true ) ) ) {
				continue;
			}
			$field = preg_replace( '/[^A-Za-z0-9_\- ]/', '', (string) $field );
			$clean[ $key ] = trim( substr( (string) $field, 0, 60 ) );
		}

		return $clean;
	}

	/* ------------------------------------------------------------------
	 * Admin menu
	 * --------------------------------------------------------------- */

	/**
	 * Menu entry.
	 */

	/**
	 * Admin warning when the asset files are not in the upload.
	 */
	public function asset_notice() {
		$missing = array();
		foreach ( array( 'assets/demo.css', 'assets/demo.js' ) as $asset ) {
			if ( ! is_readable( B4U_DEMO_DIR . $asset ) ) {
				$missing[] = $asset;
			}
		}

		if ( ! $missing ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p><strong>Build4U Demo Suite:</strong> %s %s missing or unreadable. Re-upload the whole <code>build4u-demo-suite</code> folder — the demo button cannot work without them.</p></div>',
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

		check_admin_referer( 'b4u_demo_selftest' );
		nocache_headers();

		global $wpdb;

		$lines = array();
		$add   = static function ( $label, $value ) use ( &$lines ) {
			$lines[] = str_pad( $label, 30 ) . ': ' . ( '' === (string) $value ? '—' : $value );
		};

		$add( 'plugin', 'Build4U Demo Suite ' . B4U_DEMO_VERSION );
		$add( 'wordpress', get_bloginfo( 'version' ) );
		$add( 'php', PHP_VERSION );
		$add( 'theme', wp_get_theme()->get( 'Name' ) );
		$add( 'home', home_url() );
		$add( 'rest url', rest_url( 'build4u-demo-suite/v1/generate' ) );

		$files = array( 'assets/demo.css', 'assets/demo.js' );
		foreach ( $files as $file ) {
			$path = B4U_DEMO_DIR . $file;
			$add(
				$file,
				is_readable( $path ) ? size_format( (int) filesize( $path ) ) . ' · ' . gmdate( 'Y-m-d H:i', (int) filemtime( $path ) ) . ' UTC' : 'MISSING'
			);
		}

		$images = glob( B4U_DEMO_DIR . 'assets/img/*.{jpg,jpeg,png,webp}', GLOB_BRACE );
		$add( 'assets/img', is_array( $images ) ? count( $images ) . ' photos' : 'not readable' );

		$add( 'script registered', wp_script_is( 'build4u-demo-suite', 'registered' ) ? 'yes' : 'no' );
		$add( 'style registered', wp_style_is( 'build4u-demo-suite', 'registered' ) ? 'yes' : 'no' );
		$add( 'floating button', '1' === self::opt( 'show_float' ) ? 'on' : 'off' );
		$add( 'phone required', '1' === self::opt( 'require_phone' ) ? 'yes' : 'no' );
		$add( 'shortcode', '[build4u_db]' );
		$add( 'ajax action', has_action( 'wp_ajax_nopriv_b4u_demo_generate' ) ? 'hooked' : 'not hooked' );

		$routes = array_keys( (array) rest_get_server()->get_routes() );
		$found  = array();
		foreach ( $routes as $route ) {
			if ( false !== strpos( (string) $route, '/build4u-demo-suite/v1' ) ) {
				$found[] = (string) $route;
			}
		}
		$add( 'rest routes', $found ? implode( ', ', $found ) : 'NOT REGISTERED' );

		$leads = B4U_Demo_Store::table();
		$picks = B4U_Demo_Store::picks_table();
		$has   = (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $leads ) );

		$add( 'leads table', $has ? $leads . ' · ' . (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$leads}" ) . ' rows' : 'MISSING (' . $leads . ')' );
		$add( 'picks table', (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $picks ) ) ? $picks : 'MISSING (' . $picks . ')' );

		if ( $has ) {
			$status = $wpdb->get_results( "SELECT zoho_status, COUNT(*) AS n FROM {$leads} GROUP BY zoho_status", ARRAY_A );
			$parts  = array();
			foreach ( (array) $status as $row ) {
				$parts[] = ( '' === (string) $row['zoho_status'] ? 'not queued' : $row['zoho_status'] ) . '=' . (int) $row['n'];
			}
			$add( 'zoho queue', $parts ? implode( ' ', $parts ) : 'empty' );
		}

		$add( 'zoho api', ( '' !== self::opt( 'zoho_client_id' ) && '' !== self::opt( 'zoho_client_secret' ) ) ? 'credentials saved' : 'not configured' );
		$add( 'zoho web-to-lead', '' !== self::opt( 'zoho_form_id' ) ? 'form id saved' : 'not configured' );
		$add( 'recaptcha', '1' === self::opt( 'captcha_enabled' ) ? 'on (' . self::opt( 'captcha_version' ) . ')' : 'off' );
		$add( 'cron hook', wp_next_scheduled( self::PUSH_HOOK ) ? 'scheduled' : 'waiting for the next lead' );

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
		$add( 'last mail error', isset( $GLOBALS['b4u_demo_last_mail_error'] ) ? $GLOBALS['b4u_demo_last_mail_error'] : 'none' );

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
		echo "Build4U Demo Suite — health check\n";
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
			'Demo Suite',
			'Demo Suite',
			'manage_options',
			'build4u-demo-suite',
			array( 'B4U_Demo_Admin', 'render' ),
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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_snapshot' );

		$id   = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		$pick = B4U_Demo_Store::pick( $id );

		if ( ! $pick ) {
			wp_die( esc_html__( 'That snapshot no longer exists.', 'build4u-demo-suite' ) );
		}

		$html = $this->clean_snapshot( $pick->snapshot );
		$css  = B4U_DEMO_URL . 'assets/demo.css?ver=' . B4U_DEMO_VERSION;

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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_export' );

		$rows = B4U_Demo_Store::all( 5000 );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=build4u-demo-suite-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'ID', 'Name', 'Email', 'Phone', 'Company', 'City', 'Focus', 'Industry', 'Layout', 'Zoho', 'Created' ) );
		foreach ( $rows as $row ) {
			$zoho = '';
			if ( isset( $row->zoho_status ) && 'sent' === $row->zoho_status ) {
				$zoho = ( isset( $row->zoho_ref ) && '' !== $row->zoho_ref ) ? 'sent (' . $row->zoho_ref . ')' : 'sent';
			} elseif ( isset( $row->zoho_status ) && 'failed' === $row->zoho_status ) {
				$zoho = 'failed';
			}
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
					$zoho,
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
		wp_register_style( 'build4u-demo-suite', B4U_DEMO_URL . 'assets/demo.css', array(), B4U_DEMO_VERSION );
		wp_register_script( 'build4u-demo-suite', B4U_DEMO_URL . 'assets/demo.js', array(), B4U_DEMO_VERSION, true );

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
			$has  = $post instanceof WP_Post && has_shortcode( (string) $post->post_content, 'build4u_demo' );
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
			if ( ! is_readable( B4U_DEMO_DIR . $b4u_asset ) ) {
				$this->assets_missing[] = $b4u_asset;
			}
		}

		if ( $this->assets_missing ) {
			return;
		}

		$this->enqueued = true;

		wp_enqueue_style( 'build4u-demo-suite' );
		wp_enqueue_script( 'build4u-demo-suite' );

		if ( class_exists( 'B4U_Demo_Recaptcha' ) ) {
			B4U_Demo_Recaptcha::enqueue();
		}

		$industries = array();
		foreach ( B4U_Demo_Blueprints::industries() as $key => $label ) {
			$industries[] = array(
				'key'   => $key,
				'label' => $label,
			);
		}

		wp_localize_script(
			'build4u-demo-suite',
			'B4U_DEMO_CONFIG',
			array(
				'restUrl'      => esc_url_raw( rest_url( 'build4u-demo-suite/v1/generate' ) ),
				'selectUrl'    => esc_url_raw( rest_url( 'build4u-demo-suite/v1/select' ) ),
				'requirePhone' => '1' === self::opt( 'require_phone' ),
				'version'      => B4U_DEMO_VERSION,
				'ajaxUrl'    => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
				'industries' => $industries,
				'imgBase'    => esc_url_raw( B4U_DEMO_URL . 'assets/img/' ),
				'path'       => wp_parse_url( home_url(), PHP_URL_PATH ) ? wp_parse_url( home_url(), PHP_URL_PATH ) : '/',
				'captcha'    => class_exists( 'B4U_Demo_Recaptcha' ) ? B4U_Demo_Recaptcha::client_config() : array( 'enabled' => false ),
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

		$atts  = shortcode_atts( array( 'label' => '' ), $atts, 'build4u_demo' );
		$label = '' !== $atts['label'] ? $atts['label'] : self::opt( 'button_label' );

		return sprintf(
			'<button type="button" class="b4u-demo-inline" data-b4u-demo-open>%s</button>',
			esc_html( $label )
		);
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'build4u_demo', array( $this, 'render_shortcode' ) );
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
				'<p role="alert" style="position:fixed;left:12px;bottom:12px;z-index:2147483002;max-width:min(460px,calc(100vw - 24px));margin:0;padding:10px 13px;border-radius:10px;background:#b3261e;color:#fff;font:500 12px/1.5 system-ui,-apple-system,Segoe UI,sans-serif">Build4U Demo Suite: %s %s missing from the plugin folder. Re-upload the whole folder — the demo cannot open without the script.</p>',
				esc_html( implode( ', ', $this->assets_missing ) ),
				count( $this->assets_missing ) > 1 ? 'are' : 'is'
			);
			return;
		}
		?>
		<?php /* Printed before the shell and removed by demo.js the moment it runs. If
		    the script never starts, this line becomes visible and names the file to
		    open — the difference between a bug and a mystery. */ ?>
		<style>@keyframes b4u-demo-boot-wait{to{opacity:1}}</style>
		<p class="b4u-demo-boot" data-b4u-demo-boot role="alert" style="position:fixed;left:12px;bottom:12px;z-index:2147483002;max-width:min(460px,calc(100vw - 24px));margin:0;padding:10px 13px;border-radius:10px;background:#b3261e;color:#fff;font:500 12px/1.5 system-ui,-apple-system,Segoe UI,sans-serif;box-shadow:0 12px 30px rgba(0,0,0,.3);opacity:0;animation:b4u-demo-boot-wait .01s linear 3s forwards">
			<strong>Demo code did not start.</strong> Build <?php echo esc_html( B4U_DEMO_VERSION ); ?> — open
			<a href="<?php echo esc_url( B4U_DEMO_URL . 'assets/demo.js' ); ?>" target="_blank" rel="noopener" style="color:#fff">assets/demo.js</a>
			in a new tab. A 404 or an error page means the upload is incomplete; a minified or rewritten file means a cache plugin touched it.
		</p>
		<div class="b4u-demo">
			<?php if ( $show ) : ?>
				<button type="button" class="b4u-demo-fab" data-b4u-demo-open aria-haspopup="dialog" aria-controls="b4u-demo-dialog">
					<span class="b4u-demo-fab-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( self::opt( 'button_label' ) ); ?></span>
				</button>
			<?php endif; ?>

			<div class="b4u-demo-scrim" data-b4u-demo-scrim hidden></div>

			<div class="b4u-demo-dialog" id="b4u-demo-dialog" role="dialog" aria-modal="true" aria-labelledby="b4u-demo-title" data-lenis-prevent="true" hidden>
				<button type="button" class="b4u-demo-close" data-b4u-demo-close aria-label="Close">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M18 6L6 18M6 6l12 12"></path></svg>
				</button>

				<div class="b4u-demo-body" data-b4u-demo-form-wrap>
					<span class="b4u-demo-eyebrow">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"></path></svg>
						Instant demo
					</span>
					<h2 class="b4u-demo-title" id="b4u-demo-title"><?php echo esc_html( self::opt( 'headline' ) ); ?></h2>
					<p class="b4u-demo-sub"><?php echo esc_html( self::opt( 'subline' ) ); ?></p>

					<form class="b4u-demo-form" data-b4u-demo-form novalidate onsubmit="return false">
						<div class="b4u-demo-field">
							<label for="b4u-demo-first">First name</label>
							<input type="text" id="b4u-demo-first" name="firstName" required autocomplete="given-name" placeholder="Rahul" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-last">Last name <span class="b4u-demo-opt">optional</span></label>
							<input type="text" id="b4u-demo-last" name="lastName" autocomplete="family-name" placeholder="Sharma" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-email">Work email</label>
							<input type="email" id="b4u-demo-email" name="email" required autocomplete="email" placeholder="rahul@company.com" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-phone">Phone number<?php echo '1' === self::opt( 'require_phone' ) ? '' : ' <span class="b4u-demo-opt">optional</span>'; ?></label>
							<input type="tel" id="b4u-demo-phone" name="phone" inputmode="tel" autocomplete="tel" maxlength="20"
								<?php echo '1' === self::opt( 'require_phone' ) ? 'required' : ''; ?> placeholder="+91 98765 43210" />
						</div>
						<div class="b4u-demo-field is-wide">
							<label for="b4u-demo-company">Company or brand</label>
							<input type="text" id="b4u-demo-company" name="company" required autocomplete="organization" placeholder="Skyline Logistics" />
						</div>
						<div class="b4u-demo-field is-wide">
							<label for="b4u-demo-city">City <span class="b4u-demo-opt">optional</span></label>
							<input type="text" id="b4u-demo-city" name="city" autocomplete="address-level2" maxlength="80" placeholder="Kanpur" />
						</div>
						<div class="b4u-demo-field is-wide">
							<label for="b4u-demo-focus">What do you sell? <span class="b4u-demo-opt">optional</span></label>
							<input type="text" id="b4u-demo-focus" name="focus" maxlength="160" placeholder="Polymer raw material distribution" />
						</div>

						<fieldset class="b4u-demo-field b4u-demo-industries">
							<legend>Industry</legend>
							<div class="b4u-demo-chips" data-b4u-demo-industries></div>
						</fieldset>

						<input type="text" name="b4u_hp" class="b4u-demo-hp" tabindex="-1" autocomplete="off" aria-hidden="true" />

					<?php if ( class_exists( 'B4U_Demo_Recaptcha' ) && B4U_Demo_Recaptcha::on_frontend() && 'v2' === B4U_Demo_Recaptcha::version() ) : ?>
						<div class="b4u-demo-captcha" data-b4u-demo-captcha></div>
					<?php endif; ?>

						<p class="b4u-demo-error" data-b4u-demo-error role="alert" hidden></p>

						<button type="submit" class="b4u-demo-submit">
							<span>Build my demo</span>
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
						</button>
						<p class="b4u-demo-fine">Sample copy, built from your industry. No payment, no obligation.</p>
						<p class="b4u-demo-build" data-b4u-demo-build></p>
					</form>
				</div>

				<div class="b4u-demo-loading" data-b4u-demo-loading hidden>
					<span class="b4u-demo-spinner" aria-hidden="true"></span>
					<p>Assembling your demo page…</p>
				</div>

			<div class="b4u-demo-preview" id="b4u-demo-preview" data-lenis-prevent="true" role="dialog" aria-modal="true" aria-label="Demo preview" popover="manual" hidden>
				<div class="b4u-demo-dock">
					<div class="b4u-demo-dock-left">
						<span class="b4u-demo-tag">Layout <strong data-b4u-demo-layout>—</strong></span>
						<span class="b4u-demo-tag is-style" data-b4u-demo-style hidden>—</span>
						<span class="b4u-demo-dock-name">Preview for <strong data-b4u-demo-company>—</strong></span>
					</div>
					<div class="b4u-demo-dock-right">
						<div class="b4u-demo-device" role="group" aria-label="Preview width">
							<button type="button" class="is-active" data-b4u-demo-device="desktop">Desktop</button>
							<button type="button" data-b4u-demo-device="mobile">Mobile</button>
						</div>
						<button type="button" class="b4u-demo-select" data-b4u-demo-select>
							<span>Select this template</span>
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12.5 9 17.5 20 6.5"></path></svg>
						</button>
						<button type="button" class="b4u-demo-exit" data-b4u-demo-exit>
							Close preview
						</button>
					</div>
				</div>
				<div class="b4u-demo-scroll" data-b4u-demo-scroll data-lenis-prevent="true">
					<div class="b4u-demo-canvas" data-b4u-demo-canvas></div>
				</div>
				<div class="b4u-demo-thanks" data-b4u-demo-thanks hidden>
					<div class="b4u-demo-thanks-card" role="dialog" aria-live="polite" aria-label="Template selected">
						<span class="b4u-demo-thanks-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M4 12.5 9 17.5 20 6.5"></path></svg>
						</span>
						<p class="b4u-demo-thanks-title" data-b4u-demo-thanks-title>Great! Our team will get back to you soon.</p>
						<p class="b4u-demo-thanks-note" data-b4u-demo-thanks-note>We saved this exact page with your details.</p>
						<button type="button" class="b4u-demo-thanks-close" data-b4u-demo-thanks-close>Back to the preview</button>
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
			'build4u-demo-suite/v1',
			'/generate',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_generate' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'build4u-demo-suite/v1',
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
			$GLOBALS['b4u_demo_last_mail_error'] = (string) $error->get_error_message();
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
			'build4u_demo_temp_hosts',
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
		$log = get_option( 'b4u_demo_mail_log', array() );
		if ( ! is_array( $log ) ) {
			$log = array();
		}
		array_unshift( $log, $entry );
		update_option( 'b4u_demo_mail_log', array_slice( $log, 0, 8 ), false );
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

		$GLOBALS['b4u_demo_last_mail_error'] = '';
		$sent = wp_mail( $to, $subject, $body, $headers );
		$error = isset( $GLOBALS['b4u_demo_last_mail_error'] ) ? (string) $GLOBALS['b4u_demo_last_mail_error'] : '';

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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_mailtest' );

		$to = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
		if ( ! is_email( $to ) ) {
			$to = (string) self::opt( 'notify_email' );
		}
		if ( ! is_email( $to ) ) {
			$to = (string) get_option( 'admin_email' );
		}

		$sent  = $this->send_mail(
			$to,
			'Build4U Demo Suite: test message',
			"This is a test from Build4U Demo Suite.\n\nIf you can read this, the site can send mail, so lead notifications will reach your inbox.\n\nSent from " . home_url(),
			'test'
		);
		$error = isset( $GLOBALS['b4u_demo_last_mail_error'] ) ? (string) $GLOBALS['b4u_demo_last_mail_error'] : '';

		$args = array(
			'page'        => 'build4u-demo-suite',
			'b4u_mail'    => $sent ? 'ok' : 'fail',
			'b4u_mail_to' => rawurlencode( $to ),
		);
		if ( $error ) {
			$args['b4u_mail_err'] = rawurlencode( wp_strip_all_tags( $error ) );
		}

		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}

	/* ------------------------------------------------------------------
	 * Zoho CRM
	 * --------------------------------------------------------------- */

	/**
	 * Admin action: send the browser to Zoho's consent screen.
	 */
	public function zoho_connect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_connect' );

		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			$this->zoho_redirect( 'denied', 'The Zoho class file is missing. Upload the whole plugin folder.' );
		}

		$url = B4U_Demo_Zoho::connect_url();

		if ( is_wp_error( $url ) ) {
			$this->zoho_redirect( 'denied', $url->get_error_message() );
		}

		wp_redirect( esc_url_raw( $url ) ); // phpcs:ignore WordPress.Security.SafeRedirect -- Zoho's own consent host.
		exit;
	}

	/**
	 * Admin action: Zoho sends the browser back here with the authorisation code.
	 */
	public function zoho_callback() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}

		$notice = 'denied';
		$code   = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		$state  = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		$error  = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : '';

		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			$this->zoho_redirect( 'denied', 'The Zoho class file is missing. Upload the whole plugin folder.' );
		}

		if ( '' !== $error ) {
			$this->zoho_redirect( 'denied', 'Zoho returned: ' . $error );
		}

		if ( '' !== $code && B4U_Demo_Zoho::check_state( $state ) ) {
			$result = B4U_Demo_Zoho::exchange_code( $code );
			$notice = is_wp_error( $result ) ? 'denied' : 'connected';
			$extra  = is_wp_error( $result ) ? $result->get_error_message() : '';
		} elseif ( '' !== $state ) {
			$notice = 'state';
			$extra  = 'The OAuth state check failed. Press Connect again.';
		} else {
			$extra = 'Zoho did not return an authorisation code. Check that the redirect URI matches character for character.';
		}

		$this->zoho_redirect( $notice, $extra );
	}

	/**
	 * Admin action: connect with a grant code from the API console's Self Client tab.
	 *
	 * This path sends no redirect URI at all, so it works when OAuth keeps
	 * answering "Invalid Redirect Uri" because the console entry and this site
	 * do not match.
	 */
	public function zoho_code() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_code' );

		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			$this->zoho_redirect( 'denied', 'The Zoho class file is missing. Upload the whole plugin folder.' );
		}

		$raw  = isset( $_POST['code'] ) ? sanitize_text_field( wp_unslash( $_POST['code'] ) ) : '';
		$code = method_exists( 'B4U_Demo_Zoho', 'clean_code' ) ? B4U_Demo_Zoho::clean_code( $raw ) : trim( $raw );

		if ( '' === $code ) {
			$this->zoho_redirect( 'denied', 'Paste the grant code from the API console first.' );
		}

		if ( '' === (string) B4U_Demo_Plugin::opt( 'zoho_client_id' ) || '' === (string) B4U_Demo_Plugin::opt( 'zoho_client_secret' ) ) {
			$this->zoho_redirect( 'denied', 'Save the Client ID and Client Secret, then generate a new grant code — the old one expires in 10 minutes.' );
		}

		$result = B4U_Demo_Zoho::exchange_code( $code, true );

		if ( is_wp_error( $result ) ) {
			$this->zoho_redirect( 'denied', $result->get_error_message() );
		}

		$this->zoho_redirect( 'connected', 'Connected with a grant code — no redirect URI needed.' );
	}

	/**
	 * Admin action: forget the stored refresh token.
	 */
	public function zoho_disconnect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_disconnect' );

		if ( class_exists( 'B4U_Demo_Zoho' ) ) {
			B4U_Demo_Zoho::disconnect();
		}

		$this->zoho_redirect( 'disconnected', 'Zoho disconnected and the stored token was removed. Leads stay in the table below.' );
	}

	/**
	 * Admin action: push one stored lead to Zoho again.
	 */
	public function zoho_push() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_push' );

		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;

		if ( ! $id || ! class_exists( 'B4U_Demo_Store' ) ) {
			$this->zoho_redirect( 'error', 'That lead no longer exists.' );
		}

		$lead = B4U_Demo_Store::lead( $id );

		if ( ! $lead ) {
			$this->zoho_redirect( 'error', 'That lead no longer exists.' );
		}

		$note = $this->push_to_zoho( $id, $this->contact_values( $lead ) );

		$this->zoho_redirect( 0 === strpos( $note, 'failed' ) ? 'error' : 'sent', 'Lead #' . $id . ': ' . $note );
	}

	/**
	 * Cron / safety-net job: push one stored lead to Zoho.
	 *
	 * Runs without a visitor waiting, which is why the form no longer touches
	 * the CRM at all.
	 *
	 * @param int $id Lead id.
	 * @return void
	 */
	public function push_lead_job( $id = 0 ) {
		$id = (int) $id;

		if ( ! $id || ! class_exists( 'B4U_Demo_Store' ) || ! class_exists( 'B4U_Demo_Zoho' ) ) {
			return;
		}

		$lead = B4U_Demo_Store::lead( $id );

		if ( ! $lead ) {
			return;
		}

		$this->push_to_zoho( $id, $this->contact_values( $lead ) );
	}

	/**
	 * Safety net for hosts where WP-Cron is switched off.
	 *
	 * One due lead is pushed when an admin opens wp-admin, at most once a
	 * minute. The lead table also has a Push button for every row.
	 *
	 * @return void
	 */
	public function maybe_push_queued() {
		if ( ! current_user_can( 'manage_options' ) || ! class_exists( 'B4U_Demo_Store' ) || ! class_exists( 'B4U_Demo_Zoho' ) ) {
			return;
		}

		if ( 'none' === B4U_Demo_Zoho::mode() || get_transient( 'b4u_demo_queue_lock' ) ) {
			return;
		}

		try {
			$rows = B4U_Demo_Store::queued( 1, $this->push_delay() );
		} catch ( \Throwable $e ) {
			return;
		}

		if ( ! $rows ) {
			return;
		}

		set_transient( 'b4u_demo_queue_lock', 1, MINUTE_IN_SECONDS );

		foreach ( $rows as $row ) {
			$this->push_lead_job( (int) $row->id );
		}
	}

	/**
	 * How long a lead waits before the CRM push, in seconds.
	 *
	 * @return int
	 */
	public function push_delay() {
		return max( 0, (int) apply_filters( 'b4u_demo_zoho_delay', self::PUSH_DELAY ) );
	}

	/**
	 * Admin action: send one sample lead to Zoho and report the answer.
	 */
	public function zoho_test() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo-suite' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_test' );

		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			$this->zoho_redirect( 'error', 'The Zoho class file is missing. Upload the whole plugin folder.' );
		}

		$sample = array(
			'name'       => 'Demo Suite Test',
			'first_name' => 'Demo Suite',
			'last_name'  => 'Test',
			'email'      => (string) ( is_email( (string) self::opt( 'notify_email' ) ) ? self::opt( 'notify_email' ) : get_option( 'admin_email' ) ),
			'phone'      => '+919876543210',
			'company'    => 'Build4U test lead',
			'city'       => 'Lucknow',
			'focus'      => 'Test lead from Demo Suite',
			'industry'   => 'saas',
			'layout'     => 'TEST',
		);

		$result = $this->deliver_to_zoho( $sample );

		$this->zoho_redirect(
			! empty( $result['ok'] ) ? 'sent' : 'error',
			isset( $result['message'] ) ? (string) $result['message'] : 'Zoho did not answer.'
		);
	}

	/**
	 * The contact details that go to Zoho — and nothing else.
	 *
	 * Demo details (industry, city, focus, template/layout, lead source and the
	 * free-text description) stay in this database. The CRM receives a plain
	 * contact record: first name, last name, email, phone, company. Fewer
	 * fields means fewer mappings Zoho can reject, and no demo internals leak
	 * into the CRM.
	 *
	 * Return the extra fields with the `b4u_demo_zoho_send_template_details`
	 * filter if you ever want them back.
	 *
	 * @param object $lead Stored lead row.
	 * @return array<string,string>
	 */
	private function contact_values( $lead ) {
		$parts = B4U_Demo_Zoho::split_name( (string) $lead->name );

		$values = array(
			'name'       => (string) $lead->name,
			'first_name' => $parts['first'],
			'last_name'  => $parts['last'],
			'email'      => (string) $lead->email,
			'phone'      => isset( $lead->phone ) ? (string) $lead->phone : '',
			'company'    => (string) $lead->company,
		);

		if ( apply_filters( 'b4u_demo_zoho_send_template_details', false ) ) {
			$values['city']     = isset( $lead->city ) ? (string) $lead->city : '';
			$values['focus']    = isset( $lead->focus ) ? (string) $lead->focus : '';
			$values['industry'] = isset( $lead->industry ) ? (string) $lead->industry : '';
			$values['layout']   = isset( $lead->layout_hash ) ? (string) $lead->layout_hash : '';
		}

		return $values;
	}

	/**
	 * Send one lead to Zoho and remember the outcome on the lead row.
	 *
	 * @param int                  $lead_id Stored lead id (0 when nothing is stored).
	 * @param array<string,string> $lead    Lead values.
	 * @return string Short status for the notification email.
	 */
	private function push_to_zoho( $lead_id, array $lead ) {
		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			return 'plugin file missing';
		}

		if ( 'none' === B4U_Demo_Zoho::mode() ) {
			return 'not configured';
		}

		$result = $this->deliver_to_zoho( $lead );
		$ok     = ! empty( $result['ok'] );
		$ref    = isset( $result['ref'] ) ? (string) $result['ref'] : '';

		if ( $lead_id && class_exists( 'B4U_Demo_Store' ) ) {
			B4U_Demo_Store::set_zoho(
				(int) $lead_id,
				$ok ? 'sent' : 'failed',
				$ref,
				$ok ? '' : ( isset( $result['message'] ) ? (string) $result['message'] : '' )
			);
		}

		if ( $ok ) {
			return ( '' !== $ref ) ? 'sent (' . $ref . ')' : 'sent';
		}

		return 'failed: ' . ( isset( $result['message'] ) ? (string) $result['message'] : 'unknown' );
	}

	/**
	 * Turn a demo lead into the logical values the Zoho field map expects,
	 * then hand it to whichever transport is configured.
	 *
	 * @param array<string,string> $lead Lead values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	private function deliver_to_zoho( array $lead ) {
		$first = isset( $lead['first_name'] ) ? trim( (string) $lead['first_name'] ) : '';
		$last  = isset( $lead['last_name'] ) ? trim( (string) $lead['last_name'] ) : '';

		if ( '' === $first && '' === $last ) {
			$split = B4U_Demo_Zoho::split_name( isset( $lead['name'] ) ? $lead['name'] : '' );
			$first = $split['first'];
			$last  = $split['last'];
		}

		// Zoho refuses a lead without Last_Name; a one-word name lives there.
		if ( '' === $last ) {
			$last  = $first;
			$first = '';
		}

		$values = array(
			'first_name' => $first,
			'last_name'  => $last,
			'email'      => isset( $lead['email'] ) ? (string) $lead['email'] : '',
			'phone'      => self::clean_phone( isset( $lead['phone'] ) ? $lead['phone'] : '' ),
			'company'    => isset( $lead['company'] ) ? (string) $lead['company'] : '',
		);

		// Contact details only. The demo side (industry, city, focus, template,
		// lead source, free text) stays in this database unless the site opts
		// back in with the filter — every field we add is one more mapping Zoho
		// can reject, and the CRM does not need the demo description.
		if ( apply_filters( 'b4u_demo_zoho_send_template_details', false ) ) {
			$values['city']        = isset( $lead['city'] ) ? (string) $lead['city'] : '';
			$values['lead_source'] = 'Demo Suite';
			$values['description'] = $this->zoho_description( $lead );
			$values['layout']      = isset( $lead['layout'] ) ? (string) $lead['layout'] : '';
		}

		return B4U_Demo_Zoho::deliver( $values );
	}

	/**
	 * The Zoho Description field: everything the demo used, in plain lines.
	 *
	 * @param array<string,string> $lead Lead values.
	 * @return string
	 */
	private function zoho_description( array $lead ) {
		$lines = array( 'Free demo requested at ' . home_url( '/' ) . '.' );

		$industry = isset( $lead['industry'] ) ? (string) $lead['industry'] : '';
		$labels   = class_exists( 'B4U_Demo_Blueprints' ) ? B4U_Demo_Blueprints::industries() : array();
		if ( '' !== $industry && isset( $labels[ $industry ] ) ) {
			$lines[] = 'Industry: ' . $labels[ $industry ];
		}

		if ( ! empty( $lead['focus'] ) ) {
			$lines[] = 'What they sell: ' . $lead['focus'];
		}
		if ( ! empty( $lead['layout'] ) ) {
			$lines[] = 'Demo layout: ' . $lead['layout'];
		}

		return implode( "\n", $lines );
	}

	/**
	 * Keep a phone number in the one shape Zoho always accepts: optional plus,
	 * digits only, at most fifteen of them.
	 *
	 * @param string $raw Whatever the visitor typed.
	 * @return string
	 */
	private static function clean_phone( $raw ) {
		$raw    = trim( (string) $raw );
		$plus   = ( '' !== $raw && '+' === substr( $raw, 0, 1 ) ) ? '+' : '';
		$digits = preg_replace( '/[^0-9]/', '', $raw );
		$digits = substr( (string) $digits, 0, 15 );

		return $plus . $digits;
	}

	/**
	 * Back to the Demo Suite screen with a notice.
	 *
	 * @param string $notice connected|disconnected|state|denied|sent|error.
	 * @param string $message Human sentence.
	 */
	private function zoho_redirect( $notice, $message = '' ) {
		$args = array(
			'page'       => 'build4u-demo-suite',
			'b4u_notice' => sanitize_key( $notice ),
		);

		if ( '' !== $message ) {
			$args['b4u_notice_msg'] = rawurlencode( wp_strip_all_tags( $message ) );
		}

		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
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

		$throttle = 'b4u_demo_pick_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli' );
		$hits     = (int) get_transient( $throttle );

		if ( $hits > 20 ) {
			return array( 'ok' => false, 'message' => 'Too many attempts just now. Please try again in a few minutes.', 'status' => 429 );
		}

		set_transient( $throttle, $hits + 1, 15 * MINUTE_IN_SECONDS );

		$id = B4U_Demo_Store::insert_pick(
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
			$link = admin_url( 'admin.php?page=build4u-demo-suite#b4u-demo-picks' );
			$this->send_mail(
				$notify,
				'Template selected: ' . ( '' !== $company ? $company : ( '' !== $name ? $name : 'demo visitor' ) ),
				"Someone picked a demo template.\n\nName: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nIndustry: {$industry}\nTemplate: {$tpl}\nLayout: {$hash}\n\nThe full page snapshot is saved in Demo Suite:\n{$link}",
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
		if ( 'build4u-demo-suite' !== $handle || false !== strpos( $tag, 'data-no-optimize' ) ) {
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
		if ( 'build4u-demo-suite' !== $handle || false !== strpos( $tag, 'data-no-optimize' ) ) {
			return $tag;
		}

		return str_replace( ' href=', ' data-no-optimize="1" href=', $tag );
	}

	/**
	 * Queue work for after the response has been handed to the browser.
	 *
	 * Zoho and the notification email used to run before the JSON was
	 * returned, so a slow or blocked outbound connection kept the visitor on
	 * a spinner (and could hit the host's execution limit, which looked like
	 * "the demo never appears"). The lead row is already saved when this is
	 * queued, so nothing is lost if the job never completes.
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
		$key = 'b4u_demo_rate_' . md5( $ip );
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

		$captcha = class_exists( 'B4U_Demo_Recaptcha' )
			? B4U_Demo_Recaptcha::verify( isset( $p['captchaToken'] ) ? (string) $p['captchaToken'] : '', $ip )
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
			$split = B4U_Demo_Zoho::split_name( $fallback );
			// A one-word name is a first name here; Zoho gets it as Last_Name.
			$first = '' !== $split['first'] ? $split['first'] : $split['last'];
			$last  = '' !== $split['first'] && '' === $last ? $split['last'] : $last;
		}

		$name     = trim( $first . ' ' . $last );
		$email    = sanitize_email( (string) ( $p['email'] ?? '' ) );
		$company  = sanitize_text_field( (string) ( $p['company'] ?? '' ) );
		$industry = sanitize_key( (string) ( $p['industry'] ?? 'saas' ) );

		$allowed = array_keys( B4U_Demo_Blueprints::industries() );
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

		$zoho_mode = class_exists( 'B4U_Demo_Zoho' ) ? B4U_Demo_Zoho::mode() : 'none';

		$layout = B4U_Demo_Store::next_layout();
		$id     = B4U_Demo_Store::insert(
			array(
				'name'        => $name,
				'email'       => $email,
				'company'     => $company,
				'industry'    => $industry,
				'city'        => $city,
				'focus'       => $focus,
				'phone'       => $phone,
				'layout_hash' => $layout['hash'],
				// The row says out loud that a push is still coming, so the
				// lead table never shows a silent blank for three minutes.
				'zoho_status' => 'none' === $zoho_mode ? '' : 'queued',
			)
		);

		// Nothing at all runs against Zoho while the visitor is waiting: the
		// lead is stored, the demo is returned, and the CRM push is handed to a
		// cron event a few minutes later. That is the whole point — a slow or
		// firewalled CRM can no longer sit between the form and the demo.
		$zoho_note = 'queued';

		if ( 'none' !== $zoho_mode && $id ) {
			$delay = $this->push_delay();
			$args  = array( (int) $id );

			if ( ! wp_next_scheduled( self::PUSH_HOOK, $args ) ) {
				wp_schedule_single_event( time() + $delay, self::PUSH_HOOK, $args );
			}

			// Kick the runner once, after the response is out, so a busy site
			// does not wait for the next unrelated page view.
			$this->defer(
				static function () {
					if ( function_exists( 'spawn_cron' ) ) {
						spawn_cron();
					}
				}
			);
		}

		// The notification email stays behind the response, as before.
		$this->defer(
			function () use ( $name, $email, $phone, $company, $city, $focus, $industry, $layout ) {
				$notify = (string) self::opt( 'notify_email' );
				if ( is_email( $notify ) ) {
					$hash = isset( $layout['hash'] ) ? $layout['hash'] : '';
					$note = 'queued, pushed to Zoho a few minutes later';
					$this->send_mail(
						$notify,
						'New demo request: ' . $company,
						"Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nCompany: {$company}\nCity: {$city}\nDoes: {$focus}\nIndustry: {$industry}\nLayout: {$hash}\nZoho: {$note}\n\nOpen Demo Suite in wp-admin for the full list.",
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
			'zoho'     => $zoho_note,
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
			'blueprint' => B4U_Demo_Blueprints::build( $industry, $company ),
		);
	}
}

/**
 * Activation: create the leads table.
 */
function b4u_demo_activate() {
	if ( ! class_exists( 'B4U_Demo_Store' ) ) {
		return;
	}

	try {
		B4U_Demo_Store::install();
	} catch ( \Throwable $e ) {
		update_option(
			'b4u_demo_install_error',
			array(
				'message' => $e->getMessage(),
				'file'    => $e->getFile(),
				'line'    => $e->getLine(),
			)
		);
	}
}
register_activation_hook( __FILE__, 'b4u_demo_activate' );

/**
 * Uninstall: drop options and the table.
 */
function b4u_demo_uninstall() {
	global $wpdb;

	foreach ( array( 'notify_email', 'button_label', 'show_float', 'headline', 'subline', 'require_phone', 'from_email', 'zoho_datacenter', 'zoho_delivery', 'zoho_client_id', 'zoho_client_secret', 'zoho_org_id', 'zoho_form_id', 'zoho_webhook', 'map_api', 'map_webform', 'captcha_enabled', 'captcha_version', 'captcha_site_key', 'captcha_secret', 'captcha_threshold' ) as $key ) {
		delete_option( 'b4u_demo_' . $key );
	}
	delete_option( 'b4u_demo_db_version' );

	foreach ( array( 'refresh_token', 'api_domain', 'connected_at', 'last_error' ) as $zoho ) {
		delete_option( 'b4u_demo_zoho_' . $zoho );
	}
	delete_transient( 'b4u_demo_zoho_token' );

	$table = $wpdb->prefix . 'b4u_demo_leads';
	$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}
register_uninstall_hook( __FILE__, 'b4u_demo_uninstall' );

if ( class_exists( 'B4U_Demo_Plugin' ) ) {
	try {
		B4U_Demo_Plugin::instance();
	} catch ( \Throwable $e ) {
		// A runtime error used to white-screen the whole site. Record it and
		// show it to the admin instead.
		update_option(
			'b4u_demo_boot_error',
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
		foreach ( array( 'b4u_boot_error' => 'b4u_demo_boot_error', 'b4u_install_error' => 'b4u_demo_install_error' ) as $notice => $option ) {
			$error = get_option( $option );
			if ( empty( $error ) ) {
				continue;
			}
			$message = is_array( $error ) ? ( isset( $error['message'] ) ? $error['message'] : '' ) : (string) $error;
			$where   = is_array( $error ) && ! empty( $error['file'] ) ? ' in ' . $error['file'] . ':' . (int) $error['line'] : '';
			printf(
				'<div class="notice notice-error"><p><strong>Build4U Demo Suite:</strong> %s%s</p></div>',
				esc_html( $message ),
				esc_html( $where )
			);
			delete_option( $option );
		}
	}
);
