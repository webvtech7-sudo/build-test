<?php
/**
 * Plugin Name:       Build4U Digital Audit & Lead Engine
 * Plugin URI:        https://build4u.in/
 * Description:       Interactive multi-step diagnostic audit with adaptive branching, scored readiness report and Zoho CRM lead mapping through the OAuth API, a webhook or a Web-to-Lead form. Optional Google reCAPTCHA v2/v3. Drop [build4u_audit] on any page — styling follows the active theme tokens, so light and dark both match the site.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-audit
 */

defined( 'ABSPATH' ) || exit;

define( 'B4U_AUDIT_VERSION', '1.1.0' );
define( 'B4U_AUDIT_FILE', __FILE__ );
define( 'B4U_AUDIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'B4U_AUDIT_URL', plugin_dir_url( __FILE__ ) );

require_once B4U_AUDIT_DIR . 'includes/class-b4u-zoho.php';
require_once B4U_AUDIT_DIR . 'includes/class-b4u-recaptcha.php';
require_once B4U_AUDIT_DIR . 'includes/class-b4u-admin.php';

/**
 * Plugin bootstrap: options, settings, shortcode, REST bridge, OAuth callbacks.
 */
final class B4U_Audit_Plugin {

	const GROUP = 'build4u_audit_group';

	/**
	 * Logical key => array( option name, default ).
	 *
	 * @var array<string,array{0:string,1:string}>
	 */
	private static $keys = array(
		'datacenter'        => array( 'b4u_zoho_datacenter', 'in' ),
		'delivery'          => array( 'b4u_zoho_delivery', 'auto' ),
		'org_id'            => array( 'b4u_zoho_org_id', '' ),
		'form_id'           => array( 'b4u_zoho_form_id', '' ),
		'webhook'           => array( 'b4u_zoho_webhook', '' ),
		'whatsapp_number'   => array( 'b4u_whatsapp_number', '917007607191' ),
		'client_id'         => array( 'b4u_zoho_client_id', '' ),
		'client_secret'     => array( 'b4u_zoho_client_secret', '' ),
		'refresh_token'     => array( 'b4u_zoho_refresh_token', '' ),
		'captcha_enabled'   => array( 'b4u_captcha_enabled', '0' ),
		'captcha_version'   => array( 'b4u_captcha_version', 'v3' ),
		'captcha_site_key'  => array( 'b4u_captcha_site_key', '' ),
		'captcha_secret'    => array( 'b4u_captcha_secret', '' ),
		'captcha_threshold' => array( 'b4u_captcha_threshold', '0.5' ),
	);

	/**
	 * Option names that must never be autoloaded.
	 *
	 * @var string[]
	 */
	private static $secret_options = array( 'b4u_zoho_client_secret', 'b4u_zoho_refresh_token', 'b4u_captcha_secret' );

	/**
	 * Singleton.
	 *
	 * @var B4U_Audit_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Assets already pulled in.
	 *
	 * @var bool
	 */
	private $enqueued = false;

	/**
	 * Instance.
	 *
	 * @return B4U_Audit_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );

		add_action( 'init', array( $this, 'register_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'rest_api_init', array( $this, 'register_rest_route' ) );

		add_action( 'wp_ajax_b4u_lead', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_lead', array( $this, 'handle_ajax' ) );

		add_action( 'admin_post_b4u_zoho_connect', array( $this, 'handle_connect' ) );
		add_action( 'admin_post_b4u_zoho_callback', array( $this, 'handle_callback' ) );
		add_action( 'admin_post_b4u_zoho_disconnect', array( $this, 'handle_disconnect' ) );
	}

	/* ------------------------------------------------------------------
	 * Options
	 * --------------------------------------------------------------- */

	/**
	 * Read one option through the logical map.
	 *
	 * @param string $key Logical key.
	 * @return string
	 */
	public static function opt( $key ) {
		if ( ! isset( self::$keys[ $key ] ) ) {
			return '';
		}
		return (string) get_option( self::$keys[ $key ][0], self::$keys[ $key ][1] );
	}

	/**
	 * Register every setting with a sanitiser.
	 */
	public function register_settings() {
		$text = array(
			'b4u_zoho_org_id',
			'b4u_zoho_form_id',
			'b4u_zoho_client_id',
			'b4u_captcha_site_key',
		);
		foreach ( $text as $name ) {
			register_setting(
				self::GROUP,
				$name,
				array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
					'default'           => '',
				)
			);
		}

		register_setting( self::GROUP, 'b4u_zoho_client_secret', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_secret' ), 'default' => '' ) );
		register_setting( self::GROUP, 'b4u_captcha_secret', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_secret' ), 'default' => '' ) );
		register_setting( self::GROUP, 'b4u_zoho_webhook', array( 'type' => 'string', 'sanitize_callback' => 'esc_url_raw', 'default' => '' ) );
		register_setting( self::GROUP, 'b4u_whatsapp_number', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_digits' ), 'default' => '917007607191' ) );
		register_setting( self::GROUP, 'b4u_zoho_datacenter', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_datacenter' ), 'default' => 'in' ) );
		register_setting( self::GROUP, 'b4u_zoho_delivery', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_delivery' ), 'default' => 'auto' ) );
		register_setting( self::GROUP, 'b4u_map_api', array( 'type' => 'array', 'sanitize_callback' => array( $this, 'sanitize_map' ), 'default' => array() ) );
		register_setting( self::GROUP, 'b4u_map_webform', array( 'type' => 'array', 'sanitize_callback' => array( $this, 'sanitize_map' ), 'default' => array() ) );
		register_setting( self::GROUP, 'b4u_captcha_enabled', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '0' ) );
		register_setting( self::GROUP, 'b4u_captcha_version', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_version' ), 'default' => 'v3' ) );
		register_setting( self::GROUP, 'b4u_captcha_threshold', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_threshold' ), 'default' => '0.5' ) );
	}

	/**
	 * Keep known data centre codes.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_datacenter( $value ) {
		$value = sanitize_text_field( (string) $value );
		return array_key_exists( $value, B4U_Zoho::HOSTS ) ? $value : 'in';
	}

	/**
	 * Delivery selector.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_delivery( $value ) {
		$value = sanitize_key( (string) $value );
		return in_array( $value, array( 'auto', 'api', 'webhook', 'webform' ), true ) ? $value : 'auto';
	}

	/**
	 * Digits only.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_digits( $value ) {
		return preg_replace( '/[^0-9]/', '', (string) $value );
	}

	/**
	 * Secrets: trim, strip control characters, never log.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_secret( $value ) {
		$value = trim( (string) $value );
		$value = preg_replace( '/[\x00-\x1F\x7F]/', '', $value );
		return substr( $value, 0, 400 );
	}

	/**
	 * On/off checkbox stored as 1 or 0.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public function sanitize_flag( $value ) {
		return ( '1' === (string) $value || 1 === $value || true === $value ) ? '1' : '0';
	}

	/**
	 * reCAPTCHA version.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_version( $value ) {
		return 'v2' === (string) $value ? 'v2' : 'v3';
	}

	/**
	 * v3 score threshold, clamped to 0.1 – 0.9.
	 *
	 * @param mixed $value Raw value.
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
	 * Field map: keep known keys, allow only API-safe characters.
	 *
	 * @param mixed $value Raw value.
	 * @return array<string,string>
	 */
	public function sanitize_map( $value ) {
		$allowed = array_keys( B4U_Zoho::DEFAULT_API_MAP );
		$clean   = array();

		if ( ! is_array( $value ) ) {
			return $clean;
		}

		foreach ( $value as $key => $field ) {
			$key = sanitize_key( (string) $key );
			if ( ! in_array( $key, $allowed, true ) ) {
				continue;
			}
			$field = preg_replace( '/[^A-Za-z0-9_\- ]/', '', (string) $field );
			$field = trim( substr( (string) $field, 0, 60 ) );
			$clean[ $key ] = $field;
		}

		return $clean;
	}

	/* ------------------------------------------------------------------
	 * Admin
	 * --------------------------------------------------------------- */

	/**
	 * Menu entry.
	 */
	public function admin_menu() {
		add_menu_page(
			'Build4U Audit',
			'Build4U Audit',
			'manage_options',
			'build4u-audit',
			array( 'B4U_Admin', 'render' ),
			'dashicons-chart-area',
			58
		);
	}

	/**
	 * Send the visitor to Zoho's consent screen.
	 */
	public function handle_connect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-audit' ) );
		}
		check_admin_referer( 'b4u_zoho_connect' );

		$url = B4U_Zoho::connect_url();
		if ( is_wp_error( $url ) ) {
			wp_die( esc_html( $url->get_error_message() ) );
		}

		wp_redirect( esc_url_raw( $url ) );
		exit;
	}

	/**
	 * Zoho redirects back here with the authorisation code.
	 */
	public function handle_callback() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-audit' ) );
		}

		$notice = 'denied';
		$code   = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		$state  = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';

		if ( '' !== $code && B4U_Zoho::check_state( $state ) ) {
			$result = B4U_Zoho::exchange_code( $code );
			$notice = is_wp_error( $result ) ? 'denied' : 'connected';
		} elseif ( '' !== $state ) {
			$notice = 'state';
		}

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'       => 'build4u-audit',
					'tab'        => 'connection',
					'b4u_notice' => $notice,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Drop the stored token.
	 */
	public function handle_disconnect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-audit' ) );
		}
		check_admin_referer( 'b4u_zoho_disconnect' );

		B4U_Zoho::disconnect();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'       => 'build4u-audit',
					'tab'        => 'connection',
					'b4u_notice' => 'disconnected',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/* ------------------------------------------------------------------
	 * Assets + shortcode
	 * --------------------------------------------------------------- */

	/**
	 * Register assets and pull them in early when the page has the shortcode.
	 */
	public function register_assets() {
		wp_register_style( 'build4u-audit', B4U_AUDIT_URL . 'assets/audit.css', array(), B4U_AUDIT_VERSION );
		wp_register_script( 'build4u-audit', B4U_AUDIT_URL . 'assets/audit.js', array(), B4U_AUDIT_VERSION, true );

		if ( is_singular() ) {
			$post = get_post();
			if ( $post instanceof WP_Post && has_shortcode( (string) $post->post_content, 'build4u_audit' ) ) {
				$this->enqueue();
			}
		}
	}

	/**
	 * Enqueue assets, the CAPTCHA script and the client config.
	 */
	private function enqueue() {
		if ( $this->enqueued ) {
			return;
		}
		$this->enqueued = true;

		wp_enqueue_style( 'build4u-audit' );
		wp_enqueue_script( 'build4u-audit' );

		B4U_Recaptcha::enqueue();

		wp_localize_script(
			'build4u-audit',
			'B4U_AUDIT_CONFIG',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'build4u/v1/lead' ) ),
				'ajaxUrl'   => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
				'mode'      => B4U_Zoho::mode(),
				'whatsapp'  => B4U_Audit_Plugin::opt( 'whatsapp_number' ),
				'brandName' => 'Build4U',
				'captcha'   => B4U_Recaptcha::client_config(),
			)
		);
	}

	/**
	 * Shortcode registration.
	 */
	public function register_shortcode() {
		add_shortcode( 'build4u_audit', array( $this, 'render_shortcode' ) );
	}

	/**
	 * Shortcode output.
	 *
	 * @return string
	 */
	public function render_shortcode() {
		$this->enqueue();

		ob_start();
		?>
		<div id="b4u-audit" class="b4u-audit" data-total="16">
			<div class="b4u-head">
				<span class="b4u-eyebrow">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"></path></svg>
					Free digital audit
				</span>
				<h2 class="b4u-title">Free digital presence checklist for SMEs</h2>
				<p class="b4u-sub">Pick your service, answer a few questions about what you actually run today, and we score your setup. The full breakdown lands in our CRM and a specialist calls you with the gaps that cost you leads.</p>
			</div>

			<div class="b4u-tabs" role="tablist" aria-label="Choose the service to audit">
				<button type="button" class="b4u-tab" role="tab" data-service="crm" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9.5" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.9"></path><path d="M16 3.1a4 4 0 0 1 0 7.8"></path></svg>
					<span class="b4u-tab-name">CRM4U</span>
					<span class="b4u-tab-note">Pipeline engine</span>
				</button>
				<button type="button" class="b4u-tab is-active" role="tab" data-service="website" aria-selected="true">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18"></path><path d="M12 3a15 15 0 0 1 4 9 15 15 0 0 1-4 9 15 15 0 0 1-4-9 15 15 0 0 1 4-9z"></path></svg>
					<span class="b4u-tab-name">Website4U</span>
					<span class="b4u-tab-note">High speed web</span>
				</button>
				<button type="button" class="b4u-tab" role="tab" data-service="seo" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path><path d="M11 8.5v5M8.5 11h5"></path></svg>
					<span class="b4u-tab-name">SEO4U</span>
					<span class="b4u-tab-note">Google organic</span>
				</button>
				<button type="button" class="b4u-tab" role="tab" data-service="whatsapp" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.3 7.6L3 21l1.9-5.7A8.5 8.5 0 0 1 21 11.5z"></path><path d="M8.5 9.5c0 3 2.5 5.5 5.5 5.5"></path></svg>
					<span class="b4u-tab-name">WhatsApp4U</span>
					<span class="b4u-tab-note">API automation</span>
				</button>
				<button type="button" class="b4u-tab" role="tab" data-service="smo" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="3.6"></circle><path d="M17 6.8h.01"></path></svg>
					<span class="b4u-tab-name">SMO4U</span>
					<span class="b4u-tab-note">Social growth</span>
				</button>
				<button type="button" class="b4u-tab" data-service="marketing" role="tab" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 12h-4l-3 8-5-16-3 8H3"></path></svg>
					<span class="b4u-tab-name">Marketing4U</span>
					<span class="b4u-tab-note">Auto follow-up</span>
				</button>
			</div>

			<div class="b4u-grid">
				<div class="b4u-card">
					<div class="b4u-topbar">
						<div class="b4u-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="25" aria-label="Audit progress">
							<span class="b4u-fill" id="b4u-fill" style="width:25%"></span>
						</div>
						<span class="b4u-step" id="b4u-step">Step 1 of 4 &middot; digital footprint</span>
						<h3 class="b4u-q" id="b4u-q" aria-live="polite">Loading question&hellip;</h3>
						<p class="b4u-hint" id="b4u-hint"></p>
					</div>
					<div class="b4u-content" id="b4u-content"></div>
				</div>

				<aside class="b4u-dash" aria-label="Audit dashboard">
					<div class="b4u-dash-head">
						<span class="b4u-dash-title">Readiness</span>
						<span class="b4u-score" id="b4u-score">0 of 16</span>
					</div>
					<div class="b4u-dash-body">
						<div class="b4u-stats">
							<div class="b4u-stat">
								<span class="b4u-stat-val">16</span>
								<span class="b4u-stat-lbl">Items</span>
							</div>
							<div class="b4u-stat">
								<span class="b4u-stat-val is-good" id="b4u-inplace">0</span>
								<span class="b4u-stat-lbl">In place</span>
							</div>
							<div class="b4u-stat">
								<span class="b4u-stat-val is-warn" id="b4u-left">16</span>
								<span class="b4u-stat-lbl">Left to do</span>
							</div>
						</div>

						<div class="b4u-graph">
							<div class="b4u-graph-head">
								<span>Readiness curve</span>
								<span class="b4u-graph-pct" id="b4u-pct">0% ready</span>
							</div>
							<svg viewBox="0 0 340 70" preserveAspectRatio="none" aria-hidden="true" focusable="false">
								<defs>
									<linearGradient id="b4u-grad" x1="0" y1="0" x2="0" y2="1">
										<stop class="b4u-stop-top" offset="0%"></stop>
										<stop class="b4u-stop-bottom" offset="100%"></stop>
									</linearGradient>
								</defs>
								<path id="b4u-graph-fill" d="M0,65 Q85,65 170,65 T340,65 L340,70 L0,70 Z" fill="url(#b4u-grad)"></path>
								<path id="b4u-graph-line" d="M0,65 Q85,65 170,65 T340,65" fill="none" stroke-width="2.5" stroke-linecap="round"></path>
							</svg>
						</div>

						<p class="b4u-check-title">Audit checklist</p>
						<ul class="b4u-check-list">
							<li class="b4u-check" id="b4u-chk-1">Primary digital infrastructure</li>
							<li class="b4u-check" id="b4u-chk-2">Conversion architecture and flow</li>
							<li class="b4u-check" id="b4u-chk-3">Tracking, retention and pipeline</li>
							<li class="b4u-check" id="b4u-chk-4">CRM lead dispatch sync</li>
						</ul>
					</div>
				</aside>
			</div>

			<noscript><p class="b4u-noscript">This audit needs JavaScript. Please enable it, or WhatsApp us on the number in the footer and we will run it with you.</p></noscript>
		</div>
		<?php
		return ob_get_clean();
	}

	/* ------------------------------------------------------------------
	 * REST bridge
	 * --------------------------------------------------------------- */

	/**
	 * POST /wp-json/build4u/v1/lead
	 */
	public function register_rest_route() {
		register_rest_route(
			'build4u/v1',
			'/lead',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_lead' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * Validate, verify CAPTCHA, then hand the lead to Zoho.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_lead( WP_REST_Request $request ) {
		$params = array(
			'firstName'    => $request->get_param( 'firstName' ),
			'lastName'     => $request->get_param( 'lastName' ),
			'company'      => $request->get_param( 'company' ),
			'phone'        => $request->get_param( 'phone' ),
			'email'        => $request->get_param( 'email' ),
			'service'      => $request->get_param( 'service' ),
			'notes'        => $request->get_param( 'notes' ),
			'score'        => $request->get_param( 'score' ),
			'readiness'    => $request->get_param( 'readiness' ),
			'answers'      => $request->get_param( 'answers' ),
			'captchaToken' => $request->get_param( 'captchaToken' ),
		);

		$result = $this->process_lead( $params );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		return new WP_REST_Response( $result, $status );
	}

	/**
	 * admin-ajax fallback for sites where wp-json is blocked or filtered.
	 */
	public function handle_ajax() {
		$raw     = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$decoded = json_decode( (string) $raw, true );

		if ( ! is_array( $decoded ) ) {
			wp_send_json( array( 'ok' => false, 'mode' => 'none', 'message' => 'Malformed request.' ), 400 );
		}

		$result = $this->process_lead( $decoded );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		wp_send_json( $result, $status );
	}

	/**
	 * Shared lead pipeline: rate limit → CAPTCHA → validate → Zoho.
	 *
	 * @param array<string,mixed> $p Raw parameters.
	 * @return array<string,mixed>
	 */
	private function process_lead( array $p ) {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'b4u_audit_rate_' . md5( $ip );
		$hit = (int) get_transient( $key );

		if ( $hit >= 12 ) {
			return array(
				'ok'      => false,
				'mode'    => 'none',
				'message' => 'Too many submissions from this connection. Please try again later.',
				'status'  => 429,
			);
		}
		set_transient( $key, $hit + 1, 15 * MINUTE_IN_SECONDS );

		$token   = isset( $p['captchaToken'] ) ? (string) $p['captchaToken'] : '';
		$captcha = B4U_Recaptcha::verify( $token, $ip );
		if ( is_wp_error( $captcha ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'captcha',
				'message' => $captcha->get_error_message(),
				'status'  => 403,
			);
		}

		$first   = sanitize_text_field( (string) ( $p['firstName'] ?? '' ) );
		$last    = sanitize_text_field( (string) ( $p['lastName'] ?? '' ) );
		$company = sanitize_text_field( (string) ( $p['company'] ?? '' ) );
		$phone   = sanitize_text_field( (string) ( $p['phone'] ?? '' ) );
		$email   = sanitize_email( (string) ( $p['email'] ?? '' ) );
		$service = sanitize_text_field( (string) ( $p['service'] ?? '' ) );
		$notes   = sanitize_textarea_field( (string) ( $p['notes'] ?? '' ) );
		$score   = absint( $p['score'] ?? 0 );
		$ready   = sanitize_text_field( (string) ( $p['readiness'] ?? '' ) );

		if ( '' === $first || '' === $phone || ! is_email( $email ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'none',
				'message' => 'Please check your first name, phone and email.',
				'status'  => 400,
			);
		}

		$answers = array();
		$raw     = isset( $p['answers'] ) ? $p['answers'] : array();
		if ( is_array( $raw ) ) {
			foreach ( array_slice( $raw, 0, 15 ) as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$answers[] = array(
					'step'     => isset( $row['step'] ) ? absint( $row['step'] ) : 0,
					'category' => isset( $row['category'] ) ? sanitize_text_field( (string) $row['category'] ) : '',
					'question' => isset( $row['question'] ) ? sanitize_text_field( (string) $row['question'] ) : '',
					'answer'   => isset( $row['answer'] ) ? sanitize_text_field( (string) $row['answer'] ) : '',
					'points'   => isset( $row['points'] ) ? absint( $row['points'] ) : 0,
				);
			}
		}

		$description = wp_json_encode(
			array(
				'audit_score'        => $score . ' of 16',
				'readiness'          => $ready,
				'selected_service'   => $service,
				'submitted_at'       => gmdate( 'c' ),
				'client_notes'       => '' !== $notes ? $notes : 'No specific notes provided',
				'assessment_answers' => $answers,
			),
			JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		);

		$result = B4U_Zoho::deliver(
			array(
				'first_name'  => $first,
				'last_name'   => $last,
				'company'     => $company,
				'phone'       => $phone,
				'email'       => $email,
				'lead_source' => 'Build4U Audit - ' . $service,
				'description' => $description,
				'score'       => $score,
			)
		);

		$result['status'] = 200;
		return $result;
	}
}

/**
 * Clean up on uninstall.
 */
function b4u_audit_uninstall() {
	$options = array(
		'b4u_zoho_datacenter',
		'b4u_zoho_delivery',
		'b4u_zoho_org_id',
		'b4u_zoho_form_id',
		'b4u_zoho_webhook',
		'b4u_zoho_client_id',
		'b4u_zoho_client_secret',
		'b4u_zoho_refresh_token',
		'b4u_zoho_api_domain',
		'b4u_zoho_connected_at',
		'b4u_zoho_last_error',
		'b4u_map_api',
		'b4u_map_webform',
		'b4u_captcha_enabled',
		'b4u_captcha_version',
		'b4u_captcha_site_key',
		'b4u_captcha_secret',
		'b4u_captcha_threshold',
		'b4u_captcha_last_error',
		'b4u_whatsapp_number',
	);

	foreach ( $options as $option ) {
		delete_option( $option );
	}

	delete_transient( 'b4u_zoho_token' );
}

register_uninstall_hook( __FILE__, 'b4u_audit_uninstall' );

B4U_Audit_Plugin::instance();
