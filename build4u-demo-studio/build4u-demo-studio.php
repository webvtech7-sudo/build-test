<?php
/**
 * Plugin Name:       Build4U Demo Studio
 * Plugin URI:        https://build4u.in/
 * Description:       Floating “preview a free demo” button that captures a lead with a phone number and builds an eleven-section industry demo in a full-screen preview with its own palette, headline treatment, fonts and bundled photography. Hands the contact details and the chosen industry to Zoho CRM in the background and can put reCAPTCHA v2/v3 in front of the form. No CDN of its own, no framework, no external request unless you switch Zoho or reCAPTCHA on.
 * Version:           1.15.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-demo
 */

defined( 'ABSPATH' ) || exit;

define( 'B4U_DEMO_VERSION', '1.15.0' );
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
				'<div class="notice notice-error"><p><strong>Build4U Demo Studio:</strong> %s %s missing or unreadable. Re-upload the whole <code>build4u-demo-studio</code> folder — the demo button stays off until then.</p></div>',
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

		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_b4u_demo_export', array( $this, 'export_csv' ) );
		add_action( 'admin_post_b4u_demo_snapshot', array( $this, 'view_snapshot' ) );

		// Zoho pipeline: one queued hand-off per lead, plus the connect/test
		// buttons on the admin screen.
		add_action( 'b4u_demo_zoho_send', array( $this, 'zoho_send_lead' ) );
		add_action( 'admin_post_b4u_demo_zoho_connect', array( $this, 'zoho_connect' ) );
		add_action( 'admin_post_b4u_demo_zoho_callback', array( $this, 'zoho_callback' ) );
		add_action( 'admin_init', array( $this, 'zoho_maybe_callback' ) );
		add_action( 'admin_post_b4u_demo_zoho_code', array( $this, 'zoho_code' ) );
		add_action( 'admin_post_b4u_demo_zoho_disconnect', array( $this, 'zoho_disconnect' ) );
		add_action( 'admin_post_b4u_demo_zoho_test', array( $this, 'zoho_test' ) );
		add_action( 'admin_post_b4u_demo_zoho_push', array( $this, 'zoho_push' ) );
		add_action( 'admin_notices', array( $this, 'zoho_notice' ) );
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
			'subline'      => 'Three details, one industry, and a nine-section demo built from real copy for your business.',
		);

		$value = get_option( 'b4u_demo_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
		return (string) $value;
	}

	/**
	 * Register settings.
	 */
	public function register_settings() {
		register_setting( 'b4u_demo_group', 'b4u_demo_notify_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => get_option( 'admin_email' ) ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_button_label', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Preview a free demo' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_show_float', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_headline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'See your own website before you pay for one' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_subline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Three details, one industry, and a nine-section demo built from real copy for your business.' ) );

		// Zoho + reCAPTCHA. Their own group so the main Settings form and the
		// Integrations form cannot overwrite each other.
		$zoho = array(
			'b4u_demo_zoho_datacenter'    => array( $this, 'sanitize_datacenter' ),
			'b4u_demo_zoho_delivery'      => array( $this, 'sanitize_delivery' ),
			'b4u_demo_zoho_client_id'     => 'sanitize_text_field',
			'b4u_demo_zoho_client_secret' => array( $this, 'sanitize_zoho_secret' ),
			'b4u_demo_zoho_org_id'        => 'sanitize_text_field',
			'b4u_demo_zoho_form_id'       => 'sanitize_text_field',
			'b4u_demo_zoho_webhook'       => 'esc_url_raw',
			'b4u_demo_zoho_redirect_mode' => array( $this, 'sanitize_redirect_mode' ),
			'b4u_demo_zoho_redirect_uri'  => array( $this, 'sanitize_redirect_uri' ),
			'b4u_demo_zoho_lead_source'   => 'sanitize_text_field',
			'b4u_demo_map_api'            => array( $this, 'sanitize_map' ),
			'b4u_demo_map_webform'        => array( $this, 'sanitize_map' ),
			'b4u_demo_captcha_enabled'    => array( $this, 'sanitize_flag' ),
			'b4u_demo_captcha_version'    => array( $this, 'sanitize_captcha_version' ),
			'b4u_demo_captcha_site_key'   => 'sanitize_text_field',
			'b4u_demo_captcha_secret'     => array( $this, 'sanitize_captcha_secret' ),
			'b4u_demo_captcha_threshold'  => array( $this, 'sanitize_threshold' ),
		);
		foreach ( $zoho as $name => $callback ) {
			register_setting(
				'b4u_demo_integrations',
				$name,
				array(
					'type'              => in_array( $name, array( 'b4u_demo_map_api', 'b4u_demo_map_webform' ), true ) ? 'array' : 'string',
					'sanitize_callback' => $callback,
					'default'           => in_array( $name, array( 'b4u_demo_map_api', 'b4u_demo_map_webform' ), true ) ? array() : '',
				)
			);
		}
	}

	/**
	 * Keep known Zoho data centre codes.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_datacenter( $value ) {
		$value = (string) $value;
		return isset( B4U_Demo_Zoho::HOSTS[ $value ] ) ? $value : 'in';
	}

	/**
	 * Keep a known delivery mode.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_delivery( $value ) {
		$value = (string) $value;
		return in_array( $value, array( 'auto', 'api', 'webform', 'webhook' ), true ) ? $value : 'auto';
	}

	/**
	 * Keep the two callback entry points we actually handle.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_redirect_mode( $value ) {
		return 'admin' === (string) $value ? 'admin' : 'admin-post';
	}

	/**
	 * An override is only kept when it is a plain http(s) URL.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_redirect_uri( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}

		return preg_match( '#^https?://[^\s]+$#i', $value ) ? $value : '';
	}

	/**
	 * Keep v2 or v3.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_captcha_version( $value ) {
		return 'v2' === (string) $value ? 'v2' : 'v3';
	}

	/**
	 * v3 score between 0 and 1.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_threshold( $value ) {
		$value = (float) $value;
		if ( $value <= 0 || $value > 1 ) {
			$value = 0.5;
		}
		return (string) round( $value, 2 );
	}

	/**
	 * Keep the stored Zoho client secret when the field is left empty.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_zoho_secret( $value ) {
		return $this->keep_secret( $value, 'b4u_demo_zoho_client_secret' );
	}

	/**
	 * Keep the stored reCAPTCHA secret when the field is left empty.
	 *
	 * @param mixed $value Raw.
	 * @return string
	 */
	public function sanitize_captcha_secret( $value ) {
		return $this->keep_secret( $value, 'b4u_demo_captcha_secret' );
	}

	/**
	 * A secret is written once and left alone afterwards.
	 *
	 * Both password inputs render empty, so the stored value never travels back
	 * to the browser; an empty submit therefore means "keep it".
	 *
	 * @param mixed  $value  Raw.
	 * @param string $option Option name holding the current value.
	 * @return string
	 */
	private function keep_secret( $value, $option ) {
		$value = trim( (string) $value );
		if ( '' !== $value ) {
			return $value;
		}

		return (string) get_option( $option, '' );
	}

	/**
	 * Field map: only the five contact keys, trimmed and non-empty.
	 *
	 * @param mixed $value Raw.
	 * @return array<string,string>
	 */
	public function sanitize_map( $value ) {
		$keys = array_keys( B4U_Demo_Zoho::DEFAULT_API_MAP );
		$out  = array();
		foreach ( $keys as $key ) {
			$field = isset( $value[ $key ] ) ? sanitize_text_field( (string) $value[ $key ] ) : '';
			if ( '' !== $field ) {
				$out[ $key ] = $field;
			}
		}
		return $out;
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

	/* ------------------------------------------------------------------
	 * Admin menu
	 * --------------------------------------------------------------- */

	/**
	 * Menu entry.
	 */
	public function admin_menu() {
		add_menu_page(
			'Demo Studio',
			'Demo Studio',
			'manage_options',
			'build4u-demo',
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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_snapshot' );

		$id   = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		$pick = B4U_Demo_Store::pick( $id );

		if ( ! $pick ) {
			wp_die( esc_html__( 'That snapshot no longer exists.', 'build4u-demo' ) );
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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_export' );

		$rows = B4U_Demo_Store::all( 5000 );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=build4u-demo-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'ID', 'First name', 'Last name', 'Name', 'Email', 'Phone', 'Company', 'City', 'Focus', 'Industry', 'Layout', 'Zoho', 'Created' ) );
		foreach ( $rows as $row ) {
			fputcsv(
				$out,
				array( $row->id, isset( $row->first_name ) ? $row->first_name : '', isset( $row->last_name ) ? $row->last_name : '', $row->name, $row->email, isset( $row->phone ) ? $row->phone : '', $row->company, $row->city, $row->focus, $row->industry, $row->layout_hash, ( isset( $row->zoho_status ) && '' !== $row->zoho_status ? $row->zoho_status : '' ), $row->created_at )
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
		wp_register_style( 'build4u-demo', B4U_DEMO_URL . 'assets/demo.css', array(), B4U_DEMO_VERSION );
		wp_register_script( 'build4u-demo', B4U_DEMO_URL . 'assets/demo.js', array(), B4U_DEMO_VERSION, true );

		$show = '1' === self::opt( 'show_float' );

		// A link from anywhere in the site — /any-page/?b4u_demo=1 — needs the
		// app on a page that has neither the floating button nor the shortcode.
		$linked = isset( $_GET['b4u_demo'] ) || isset( $_GET['b4u_debug'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( $show || $linked || is_singular() ) {
			$post = is_singular() ? get_post() : null;
			$has  = $post instanceof WP_Post && has_shortcode( (string) $post->post_content, 'build4u_demo' );
			if ( $show || $linked || $has ) {
				$this->enqueue();
			}
		}
	}

	/**
	 * Enqueue and localise.
	 */
	private function enqueue() {
		if ( $this->enqueued ) {
			return;
		}
		$this->enqueued = true;

		wp_enqueue_style( 'build4u-demo' );
		wp_enqueue_script( 'build4u-demo' );

		if ( class_exists( 'B4U_Demo_Recaptcha' ) ) {
			B4U_Demo_Recaptcha::enqueue();
		}

		$short      = B4U_Demo_Blueprints::short_labels();
		$industries = array();
		foreach ( B4U_Demo_Blueprints::industries() as $key => $label ) {
			$industries[] = array(
				'key'   => $key,
				'label' => $label,
				'short' => isset( $short[ $key ] ) ? $short[ $key ] : $label,
			);
		}

		wp_localize_script(
			'build4u-demo',
			'B4U_DEMO_CONFIG',
			array(
				'restUrl'    => esc_url_raw( rest_url( 'build4u-demo/v1/generate' ) ),
				'selectUrl'  => esc_url_raw( rest_url( 'build4u-demo/v1/select' ) ),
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
		?>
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

					<form class="b4u-demo-form" data-b4u-demo-form novalidate>
						<div class="b4u-demo-field">
							<label for="b4u-demo-first-name">First name<span class="b4u-demo-req" aria-hidden="true">*</span></label>
							<input type="text" id="b4u-demo-first-name" name="firstName" required autocomplete="given-name" placeholder="Rahul" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-last-name">Last name<span class="b4u-demo-req" aria-hidden="true">*</span></label>
							<input type="text" id="b4u-demo-last-name" name="lastName" required autocomplete="family-name" placeholder="Sharma" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-email">Work email<span class="b4u-demo-req" aria-hidden="true">*</span></label>
							<input type="email" id="b4u-demo-email" name="email" required autocomplete="email" placeholder="rahul@company.com" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-phone">Phone number<span class="b4u-demo-req" aria-hidden="true">*</span></label>
							<input type="tel" id="b4u-demo-phone" name="phone" required inputmode="tel" autocomplete="tel" placeholder="+91 98765 43210" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-company">Company or brand<span class="b4u-demo-req" aria-hidden="true">*</span></label>
							<input type="text" id="b4u-demo-company" name="company" required autocomplete="organization" placeholder="Skyline Logistics" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-city">City <span class="b4u-demo-opt">optional</span></label>
							<input type="text" id="b4u-demo-city" name="city" autocomplete="address-level2" maxlength="80" placeholder="Kanpur" />
						</div>
						<div class="b4u-demo-field is-wide">
							<label for="b4u-demo-focus">What do you sell? <span class="b4u-demo-opt">optional</span></label>
							<input type="text" id="b4u-demo-focus" name="focus" maxlength="160" placeholder="Polymer raw material distribution" />
						</div>

						<fieldset class="b4u-demo-field b4u-demo-industries">
							<legend>Industry</legend>
							<p class="b4u-demo-hint">Pick the closest match — the whole demo is written for it.</p>
							<div class="b4u-demo-chips" data-b4u-demo-industries role="group" aria-label="Industry"></div>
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
					</form>
				</div>

				<div class="b4u-demo-loading" data-b4u-demo-loading hidden>
					<span class="b4u-demo-spinner" aria-hidden="true"></span>
					<p>Assembling your demo page…</p>
				</div>
			</div>

			<div class="b4u-demo-preview" id="b4u-demo-preview" data-lenis-prevent="true" role="dialog" aria-modal="true" aria-label="Demo preview" hidden>
				<div class="b4u-demo-dock">
					<div class="b4u-demo-dock-left">
						<span class="b4u-demo-tag" data-b4u-demo-layout-tag hidden>Layout <strong data-b4u-demo-layout>—</strong></span>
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
						<div class="b4u-demo-thanks-actions">
							<button type="button" class="b4u-demo-thanks-close" data-b4u-demo-thanks-close>Back to the preview</button>
							<button type="button" class="b4u-demo-thanks-home" data-b4u-demo-thanks-home>Back to home</button>
						</div>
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
			'build4u-demo/v1',
			'/generate',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_generate' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'build4u-demo/v1',
			'/select',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_select' ),
				'permission_callback' => '__return_true',
			)
		);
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
			$link = admin_url( 'admin.php?page=build4u-demo#b4u-demo-picks' );
			wp_mail(
				$notify,
				'Template selected: ' . ( '' !== $company ? $company : ( '' !== $name ? $name : 'demo visitor' ) ),
				"Someone picked a demo template.\n\nName: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nIndustry: {$industry}\nTemplate: {$tpl}\nLayout: {$hash}\n\nThe full page snapshot is saved in Demo Studio:\n{$link}"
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
			'captcha'  => $request->get_param( 'captcha' ),
			'hp'       => $request->get_param( 'b4u_hp' ),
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

	/* ------------------------------------------------------------------
	 * Zoho pipeline
	 * --------------------------------------------------------------- */

	/**
	 * Queue one contact hand-off for a stored lead.
	 *
	 * The demo answer never waits for Zoho: the job is a single cron event
	 * fired straight away, and spawn_cron() pokes WordPress on a separate
	 * request. A host with cron disabled simply keeps the event until the next
	 * page load, and the admin screen can push it by hand.
	 *
	 * @param int $lead_id Lead id.
	 */
	private static function queue_zoho( $lead_id ) {
		$lead_id = (int) $lead_id;

		if ( $lead_id < 1 || ! class_exists( 'B4U_Demo_Zoho' ) || 'none' === B4U_Demo_Zoho::mode() ) {
			return;
		}

		if ( ! wp_next_scheduled( 'b4u_demo_zoho_send', array( $lead_id ) ) ) {
			wp_schedule_single_event( time(), 'b4u_demo_zoho_send', array( $lead_id ) );
		}

		if ( function_exists( 'spawn_cron' ) ) {
			spawn_cron();
		}
	}

	/**
	 * Cron callback: send the contact details of one lead to Zoho.
	 *
	 * @param int $lead_id Lead id.
	 */
	public function zoho_send_lead( $lead_id ) {
		$lead = B4U_Demo_Store::find( (int) $lead_id );

		if ( ! $lead || ! class_exists( 'B4U_Demo_Zoho' ) ) {
			return;
		}

		if ( 'none' === B4U_Demo_Zoho::mode() ) {
			B4U_Demo_Store::set_zoho( (int) $lead_id, 'skipped' );
			return;
		}

		$values = B4U_Demo_Zoho::contact_values(
			array(
				'name'       => isset( $lead->name ) ? $lead->name : '',
				'first_name' => isset( $lead->first_name ) ? $lead->first_name : '',
				'last_name'  => isset( $lead->last_name ) ? $lead->last_name : '',
				'email'      => isset( $lead->email ) ? $lead->email : '',
				'phone'      => isset( $lead->phone ) ? $lead->phone : '',
				'company'    => isset( $lead->company ) ? $lead->company : '',
				'industry'   => isset( $lead->industry ) ? $lead->industry : '',
			)
		);

		$result = B4U_Demo_Zoho::deliver( $values );
		B4U_Demo_Store::set_zoho(
			(int) $lead_id,
			! empty( $result['ok'] ) ? 'sent' : 'failed',
			isset( $result['ref'] ) ? (string) $result['ref'] : ''
		);
	}

	/**
	 * Admin-post: start the OAuth dance.
	 */
	public function zoho_connect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_connect' );

		if ( ! class_exists( 'B4U_Demo_Zoho' ) ) {
			$this->zoho_redirect( 'error', 'The Zoho class file is missing. Upload the whole plugin folder.' );
		}

		$url = B4U_Demo_Zoho::connect_url();
		if ( is_wp_error( $url ) ) {
			$this->zoho_redirect( 'error', $url->get_error_message() );
		}

		// Zoho lives on another host, and wp_safe_redirect() silently rewrites
		// external URLs back to wp-admin — the button looked like it did
		// nothing at all. A plain redirect is the only thing that leaves the site.
		if ( ! headers_sent() ) {
			wp_redirect( $url ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
			exit;
		}

		printf(
			'<div class="wrap"><h1>Connect Zoho</h1><p>%s</p><p><a class="button" href="%s">Continue to Zoho</a></p></div>',
			esc_html__( 'Your server sent its headers early, so the redirect has to be clicked.', 'build4u-demo' ),
			esc_url( $url )
		);
		exit;
	}

	/**
	 * Admin-post: Zoho sends the admin back here with a code.
	 */
	public function zoho_callback() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}

		$state = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		$code  = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		$error = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : '';

		if ( '' !== $error ) {
			$this->zoho_redirect( 'error', 'Zoho returned: ' . $error );
		}

		if ( ! B4U_Demo_Zoho::check_state( $state ) ) {
			$this->zoho_redirect( 'error', 'The Zoho state token did not match. Start the connection again.' );
		}

		if ( '' === $code ) {
			$this->zoho_redirect( 'error', 'Zoho did not send an authorisation code.' );
		}

		$result = B4U_Demo_Zoho::exchange_code( $code );
		if ( is_wp_error( $result ) ) {
			$this->zoho_redirect( 'error', $result->get_error_message() );
		}

		$this->zoho_redirect( 'connected', 'Zoho is connected. New demo requests will land in CRM as leads.' );
	}

	/**
	 * Receive the OAuth redirect on the admin page instead of admin-post.php.
	 *
	 * A host that blocks admin-post.php with a WAF gets the same result this
	 * way: Zoho sends the browser to Demo Studio itself.
	 */
	public function zoho_maybe_callback() {
		if ( ! isset( $_GET['b4u_demo_zoho'] ) || 'callback' !== sanitize_key( wp_unslash( $_GET['b4u_demo_zoho'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$this->zoho_callback();
	}

	/**
	 * Admin-post: finish the connection with a pasted authorisation code.
	 *
	 * For the cases where the browser never comes back — a closed tab, a host
	 * that mangles the query string — the admin can copy the whole redirect URL
	 * out of Zoho and paste it here.
	 */
	public function zoho_code() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_code' );

		$raw  = isset( $_POST['b4u_demo_code'] ) ? (string) wp_unslash( $_POST['b4u_demo_code'] ) : '';
		$code = B4U_Demo_Zoho::parse_code( $raw );

		if ( '' === $code ) {
			$this->zoho_redirect( 'error', 'Paste the whole redirect URL Zoho sent you — it contains the code.' );
		}

		$result = B4U_Demo_Zoho::exchange_code( $code );
		if ( is_wp_error( $result ) ) {
			$this->zoho_redirect( 'error', $result->get_error_message() );
		}

		$this->zoho_redirect( 'connected', 'Zoho is connected. New demo requests will land in CRM as leads.' );
	}

	/**
	 * Admin-post: forget the stored tokens.
	 */
	public function zoho_disconnect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_disconnect' );

		B4U_Demo_Zoho::disconnect();
		$this->zoho_redirect( 'disconnected', 'Zoho is disconnected. Leads stay in the local table.' );
	}

	/**
	 * Admin-post: send a test contact through the active path.
	 */
	public function zoho_test() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_test' );

		$user = wp_get_current_user();
		$name = trim( (string) $user->display_name );
		if ( '' === $name ) {
			$name = 'Demo Studio';
		}

		$values = B4U_Demo_Zoho::contact_values(
			array(
				'name'    => $name,
				'email'   => (string) $user->user_email,
				'phone'   => '+910000000000',
				'company' => get_bloginfo( 'name' ),
			)
		);

		$result  = B4U_Demo_Zoho::deliver( $values );
		$message = isset( $result['message'] ) ? $result['message'] : 'No answer from Zoho.';
		$this->zoho_redirect( ! empty( $result['ok'] ) ? 'test-ok' : 'error', $message );
	}

	/**
	 * Admin-post: retry one lead from the leads table.
	 */
	public function zoho_push() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_zoho_push' );

		$id = isset( $_GET['lead'] ) ? absint( $_GET['lead'] ) : 0;
		if ( $id < 1 ) {
			$this->zoho_redirect( 'error', 'That lead does not exist.' );
		}

		$this->zoho_send_lead( $id );
		$lead = B4U_Demo_Store::find( $id );
		$sent = $lead && isset( $lead->zoho_status ) && 'sent' === $lead->zoho_status;

		$this->zoho_redirect( $sent ? 'test-ok' : 'error', $sent ? 'Contact sent to Zoho.' : ( (string) get_option( 'b4u_demo_zoho_last_error', 'Zoho did not accept the contact.' ) ) );
	}

	/**
	 * Bounce back to the admin screen with one short message.
	 *
	 * @param string $kind    Message kind.
	 * @param string $message Text.
	 */
	private function zoho_redirect( $kind, $message ) {
		set_transient( 'b4u_demo_notice_' . get_current_user_id(), array( 'kind' => $kind, 'message' => $message ), 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'admin.php?page=build4u-demo' ) );
		exit;
	}

	/**
	 * Show and clear the one-shot notice.
	 */
	public function zoho_notice() {
		$key    = 'b4u_demo_notice_' . get_current_user_id();
		$notice = get_transient( $key );
		if ( ! is_array( $notice ) || empty( $notice['message'] ) ) {
			return;
		}
		delete_transient( $key );

		$bad = in_array( isset( $notice['kind'] ) ? $notice['kind'] : '', array( 'error' ), true );
		printf(
			'<div class="notice %s is-dismissible"><p>%s</p></div>',
			$bad ? 'notice-error' : 'notice-success',
			esc_html( (string) $notice['message'] )
		);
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
	 * One predictable phone shape: an optional plus and up to fifteen digits.
	 *
	 * @param string $raw Raw input.
	 * @return string
	 */
	private static function clean_phone( $raw ) {
		$raw = trim( preg_replace( '/[\r\n\t]+/', ' ', (string) $raw ) );

		// Keep the number as the visitor wrote it — +91 98765 43210, (020)
		// 7946 0958, 98765-43210 — and only bound the length for the column.
		return self::clip( $raw, 24 );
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

		$first    = sanitize_text_field( (string) ( $p['firstName'] ?? $p['first_name'] ?? '' ) );
		$last     = sanitize_text_field( (string) ( $p['lastName'] ?? $p['last_name'] ?? '' ) );
		$name     = trim( $first . ' ' . $last );

		// Older forms (and the API) send one name field; keep splitting it so
		// nothing that already talks to this endpoint breaks.
		if ( '' === $name && ! empty( $p['name'] ) ) {
			$whole = sanitize_text_field( (string) $p['name'] );
			$parts = preg_split( '/\s+/u', trim( $whole ), -1, PREG_SPLIT_NO_EMPTY );
			$parts = is_array( $parts ) ? $parts : array();
			if ( count( $parts ) > 1 ) {
				$last  = (string) array_pop( $parts );
				$first = implode( ' ', $parts );
			} else {
				$first = $parts ? (string) $parts[0] : '';
				$last  = '';
			}
			$name = trim( $first . ' ' . $last );
		}

		$email    = sanitize_email( (string) ( $p['email'] ?? '' ) );
		$company  = sanitize_text_field( (string) ( $p['company'] ?? '' ) );
		$industry = sanitize_key( (string) ( $p['industry'] ?? 'saas' ) );

		$allowed = array_keys( B4U_Demo_Blueprints::industries() );
		if ( ! in_array( $industry, $allowed, true ) ) {
			$industry = 'saas';
		}

		$city  = isset( $p['city'] ) ? sanitize_text_field( (string) $p['city'] ) : '';
		$focus = isset( $p['focus'] ) ? sanitize_text_field( (string) $p['focus'] ) : '';
		$phone = self::clean_phone( isset( $p['phone'] ) ? (string) $p['phone'] : '' );
		$city  = self::clip( $city, 80 );
		$focus = self::clip( $focus, 160 );

		if ( self::length( $first ) < 1 || self::length( $last ) < 1 ) {
			return array(
				'ok'      => false,
				'message' => 'Please add your first and last name.',
				'status'  => 400,
			);
		}

		if ( ! is_email( $email ) || self::length( $company ) < 2 ) {
			return array(
				'ok'      => false,
				'message' => 'Please check your email and company name.',
				'status'  => 400,
			);
		}

		// Required, not policed: no digit counting, no country-code rule. If the
		// visitor typed something, it is their number and it is kept as typed.
		if ( '' === $phone ) {
			return array(
				'ok'      => false,
				'message' => 'Please add your phone number.',
				'status'  => 400,
			);
		}

		// reCAPTCHA sits in front of the database: a real visitor never sees
		// it, a scripted POST without a token stops here.
		if ( class_exists( 'B4U_Demo_Recaptcha' ) ) {
			$captcha = isset( $p['captcha'] ) ? (string) $p['captcha'] : '';
			$checked = B4U_Demo_Recaptcha::verify( $captcha, $ip );
			if ( is_wp_error( $checked ) ) {
				return array(
					'ok'      => false,
					'message' => $checked->get_error_message(),
					'status'  => 400,
				);
			}
		}

		$layout = B4U_Demo_Store::next_layout();
		$id     = B4U_Demo_Store::insert(
			array(
				'name'        => $name,
				'first_name'  => $first,
				'last_name'   => $last,
				'email'       => $email,
				'company'     => $company,
				'industry'    => $industry,
				'phone'       => $phone,
				'city'        => $city,
				'focus'       => $focus,
				'layout_hash' => $layout['hash'],
			)
		);

		self::queue_zoho( (int) $id );

		$notify = (string) self::opt( 'notify_email' );
		if ( is_email( $notify ) ) {
			wp_mail(
				$notify,
				'New demo request: ' . $company,
				"First name: {$first}\nLast name: {$last}\nEmail: {$email}\nPhone: {$phone}\nCompany: {$company}\nCity: {$city}\nDoes: {$focus}\nIndustry: {$industry}\nLayout: {$layout['hash']}\n\nOpen Demo Studio in wp-admin for the full list."
			);
		}

		return array(
			'ok'       => true,
			'id'        => (int) $id,
			'name'      => $name,
			'firstName' => $first,
			'lastName'  => $last,
			'email'    => $email,
			'company'  => $company,
			'phone'    => $phone,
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
 * Drop any queued Zoho hand-offs when the plugin is switched off.
 */
register_deactivation_hook(
	__FILE__,
	static function () {
		if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
			wp_clear_scheduled_hook( 'b4u_demo_zoho_send' );
		}
	}
);

/**
 * Uninstall: drop options and the table.
 */
function b4u_demo_uninstall() {
	global $wpdb;

	foreach ( array( 'notify_email', 'button_label', 'show_float', 'headline', 'subline' ) as $key ) {
		delete_option( 'b4u_demo_' . $key );
	}
	delete_option( 'b4u_demo_db_version' );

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
				'<div class="notice notice-error"><p><strong>Build4U Demo Studio:</strong> %s%s</p></div>',
				esc_html( $message ),
				esc_html( $where )
			);
			delete_option( $option );
		}
	}
);
