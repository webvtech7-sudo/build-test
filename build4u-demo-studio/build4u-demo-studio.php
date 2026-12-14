<?php
/**
 * Plugin Name:       Build4U Demo Studio
 * Plugin URI:        https://build4u.in/
 * Description:       Floating “preview a free demo” button that captures a lead and builds a nine-section industry demo in a full-screen preview with its own palette, headline treatment, fonts and bundled photography. No CDN, no framework, no external requests. No CDN, no framework, no external requests.
 * Version:           1.5.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-demo
 */

defined( 'ABSPATH' ) || exit;

define( 'B4U_DEMO_VERSION', '1.5.0' );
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

		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_b4u_demo_export', array( $this, 'export_csv' ) );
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
	public function export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo' ) );
		}
		check_admin_referer( 'b4u_demo_export' );

		$rows = B4U_Demo_Store::all( 5000 );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=build4u-demo-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'ID', 'Name', 'Email', 'Company', 'City', 'Focus', 'Industry', 'Layout', 'Created' ) );
		foreach ( $rows as $row ) {
			fputcsv(
				$out,
				array( $row->id, $row->name, $row->email, $row->company, $row->city, $row->focus, $row->industry, $row->layout_hash, $row->created_at )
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
		if ( $this->enqueued ) {
			return;
		}
		$this->enqueued = true;

		wp_enqueue_style( 'build4u-demo' );
		wp_enqueue_script( 'build4u-demo' );

		$industries = array();
		foreach ( B4U_Demo_Blueprints::industries() as $key => $label ) {
			$industries[] = array(
				'key'   => $key,
				'label' => $label,
			);
		}

		wp_localize_script(
			'build4u-demo',
			'B4U_DEMO_CONFIG',
			array(
				'restUrl'    => esc_url_raw( rest_url( 'build4u-demo/v1/generate' ) ),
				'ajaxUrl'    => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
				'industries' => $industries,
				'imgBase'    => esc_url_raw( B4U_DEMO_URL . 'assets/img/' ),
				'path'       => wp_parse_url( home_url(), PHP_URL_PATH ) ? wp_parse_url( home_url(), PHP_URL_PATH ) : '/',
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
							<label for="b4u-demo-name">Your name</label>
							<input type="text" id="b4u-demo-name" name="name" required autocomplete="name" placeholder="Rahul Sharma" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-email">Work email</label>
							<input type="email" id="b4u-demo-email" name="email" required autocomplete="email" placeholder="rahul@company.com" />
						</div>
						<div class="b4u-demo-field">
							<label for="b4u-demo-company">Company or brand</label>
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
							<div class="b4u-demo-chips" data-b4u-demo-industries></div>
						</fieldset>

						<input type="text" name="b4u_hp" class="b4u-demo-hp" tabindex="-1" autocomplete="off" aria-hidden="true" />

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
					<p>Assembling your nine-section demo…</p>
				</div>
			</div>

			<div class="b4u-demo-preview" id="b4u-demo-preview" data-lenis-prevent="true" role="dialog" aria-modal="true" aria-label="Demo preview" hidden>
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
						<button type="button" class="b4u-demo-exit" data-b4u-demo-exit>
							Close preview
						</button>
					</div>
				</div>
				<div class="b4u-demo-scroll" data-b4u-demo-scroll data-lenis-prevent="true">
					<div class="b4u-demo-canvas" data-b4u-demo-canvas></div>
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
	}

	/**
	 * REST handler.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_generate( WP_REST_Request $request ) {
		$params = array(
			'name'     => $request->get_param( 'name' ),
			'email'    => $request->get_param( 'email' ),
			'company'  => $request->get_param( 'company' ),
			'city'     => $request->get_param( 'city' ),
			'focus'    => $request->get_param( 'focus' ),
			'industry' => $request->get_param( 'industry' ),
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

		$name     = sanitize_text_field( (string) ( $p['name'] ?? '' ) );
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

		if ( self::length( $name ) < 2 || ! is_email( $email ) || self::length( $company ) < 2 ) {
			return array(
				'ok'      => false,
				'message' => 'Please check your name, email and company name.',
				'status'  => 400,
			);
		}

		$layout = B4U_Demo_Store::next_layout();
		$id     = B4U_Demo_Store::insert(
			array(
				'name'        => $name,
				'email'       => $email,
				'company'     => $company,
				'industry'    => $industry,
				'city'        => $city,
				'focus'       => $focus,
				'layout_hash' => $layout['hash'],
			)
		);

		$notify = (string) self::opt( 'notify_email' );
		if ( is_email( $notify ) ) {
			wp_mail(
				$notify,
				'New demo request: ' . $company,
				"Name: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nDoes: {$focus}\nIndustry: {$industry}\nLayout: {$layout['hash']}\n\nOpen Demo Studio in wp-admin for the full list."
			);
		}

		return array(
			'ok'       => true,
			'id'       => (int) $id,
			'name'     => $name,
			'company'  => $company,
			'industry' => $industry,
			'layout'   => array(
				'h'    => (int) $layout['h'],
				't'    => (int) $layout['t'],
				'hash' => $layout['hash'],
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
