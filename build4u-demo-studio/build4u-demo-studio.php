<?php
/**
 * Plugin Name:       Build4U Demo Studio
 * Plugin URI:        https://build4u.in/
 * Description:       Floating “preview a free demo” button that captures a lead and builds a nine-section industry demo in a full-screen preview with its own palette, headline treatment, fonts and bundled photography. No CDN, no framework, no external requests. No CDN, no framework, no external requests.
 * Version:           1.9.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-demo
 */

defined( 'ABSPATH' ) || exit;

define( 'B4U_DEMO_VERSION', '1.9.0' );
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
		add_action( 'wp_ajax_b4u_demo_select', array( $this, 'handle_select_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_demo_select', array( $this, 'handle_select_ajax' ) );
		add_action( 'wp_ajax_b4u_demo_otp', array( $this, 'handle_otp_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_demo_otp', array( $this, 'handle_otp_ajax' ) );
		add_action( 'wp_ajax_b4u_demo_verify', array( $this, 'handle_verify_ajax' ) );
		add_action( 'wp_ajax_nopriv_b4u_demo_verify', array( $this, 'handle_verify_ajax' ) );

		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_b4u_demo_export', array( $this, 'export_csv' ) );
		add_action( 'admin_post_b4u_demo_snapshot', array( $this, 'view_snapshot' ) );
		add_action( 'admin_post_b4u_demo_mailtest', array( $this, 'send_test_mail' ) );
		add_action( 'wp_mail_failed', array( $this, 'log_mail_failure' ) );
		add_action( 'phpmailer_init', array( $this, 'configure_phpmailer' ) );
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
			'require_otp'  => '1',
			'from_email'   => '',
			'smtp_enabled' => '0',
			'smtp_host'    => '',
			'smtp_port'    => '465',
			'smtp_user'    => '',
			'smtp_pass'    => '',
			'smtp_enc'     => 'ssl',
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
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_enabled', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '0' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_host', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'smtp.hostinger.com' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_port', array( 'type' => 'string', 'sanitize_callback' => 'absint', 'default' => '465' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_user', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_pass', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_smtp_enc', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_key', 'default' => 'ssl' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_from_email', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => '' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_require_otp', array( 'type' => 'string', 'sanitize_callback' => array( $this, 'sanitize_flag' ), 'default' => '1' ) );
		register_setting( 'b4u_demo_group', 'b4u_demo_subline', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => 'Three details, one industry, and an eleven-section demo built from real copy for your business.' ) );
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
				'selectUrl'  => esc_url_raw( rest_url( 'build4u-demo/v1/select' ) ),
				'otpUrl'     => esc_url_raw( rest_url( 'build4u-demo/v1/otp' ) ),
				'verifyUrl'  => esc_url_raw( rest_url( 'build4u-demo/v1/verify' ) ),
				'requireOtp' => '1' === self::opt( 'require_otp' ),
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
					<p>Assembling your demo page…</p>
				</div>

				<div class="b4u-demo-otp" data-b4u-demo-otp hidden>
					<span class="b4u-demo-otp-badge" aria-hidden="true">
						<svg viewBox="0 0 24 24" focusable="false"><path d="M3 7.5 12 13l9-5.5"></path><rect x="3" y="5" width="18" height="14" rx="2.5"></rect></svg>
					</span>
					<p class="b4u-demo-otp-title">Check your inbox</p>
					<p class="b4u-demo-otp-note">
						We sent a six-digit code to <strong data-b4u-demo-otp-mail>your email</strong>.
						It expires in ten minutes.
					</p>
					<label class="b4u-demo-otp-label" for="b4u-demo-otp-code">Six-digit code</label>
					<input
						id="b4u-demo-otp-code"
						class="b4u-demo-otp-input"
						data-b4u-demo-otp-input
						type="text"
						inputmode="numeric"
						autocomplete="one-time-code"
						pattern="[0-9]*"
						maxlength="6"
						placeholder="123456"
					/>
					<p class="b4u-demo-error" data-b4u-demo-otp-error role="alert" hidden></p>
					<button type="button" class="b4u-demo-submit" data-b4u-demo-otp-verify>
						<span>Verify and build my demo</span>
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12.5 9 17.5 20 6.5"></path></svg>
					</button>
					<div class="b4u-demo-otp-actions">
						<button type="button" class="b4u-demo-otp-link" data-b4u-demo-otp-resend disabled>Resend code</button>
						<button type="button" class="b4u-demo-otp-link" data-b4u-demo-otp-back>Change details</button>
					</div>
					<p class="b4u-demo-fine">Not there yet? Check the spam folder first, then press Resend. Use <strong>Change details</strong> if the address was mistyped.</p>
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
			'/otp',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_otp' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'build4u-demo/v1',
			'/verify',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'handle_verify' ),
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
	 * Is the built-in SMTP path switched on and configured?
	 *
	 * @return bool
	 */
	private function smtp_ready() {
		return '1' === self::opt( 'smtp_enabled' ) && '' !== trim( (string) self::opt( 'smtp_host' ) );
	}

	/**
	 * Point WordPress's bundled PHPMailer at a real mailbox, so mail leaves
	 * through an authenticated server instead of PHP mail(), which shared
	 * hosts silently drop for outside recipients. No extra plugin involved.
	 *
	 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer Mailer instance.
	 */
	public function configure_phpmailer( $phpmailer ) {
		if ( ! $this->smtp_ready() || ! is_object( $phpmailer ) ) {
			return;
		}

		$host = trim( (string) self::opt( 'smtp_host' ) );
		$port = (int) self::opt( 'smtp_port' );
		$user = trim( (string) self::opt( 'smtp_user' ) );
		$pass = (string) self::opt( 'smtp_pass' );
		$enc  = strtolower( (string) self::opt( 'smtp_enc' ) );

		$phpmailer->isSMTP();
		$phpmailer->Host    = $host;
		$phpmailer->Port    = $port > 0 ? $port : 465;
		$phpmailer->SMTPAuth = '' !== $user;
		$phpmailer->Username = $user;
		$phpmailer->Password = $pass;

		if ( 'ssl' === $enc ) {
			$phpmailer->SMTPSecure = 'ssl';
			$phpmailer->SMTPAutoTLS = false;
		} elseif ( 'tls' === $enc ) {
			$phpmailer->SMTPSecure = 'tls';
			$phpmailer->SMTPAutoTLS = true;
		} else {
			$phpmailer->SMTPSecure  = '';
			$phpmailer->SMTPAutoTLS = false;
		}

		// The authenticated mailbox is the one with SPF behind it.
		if ( is_email( $user ) && '' === (string) self::opt( 'from_email' ) ) {
			$phpmailer->setFrom( $user, (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
			$phpmailer->clearReplyTos();
			$phpmailer->addReplyTo( $user );
		}
	}

	/**
	 * The From address the admin screen should show, without sending anything.
	 *
	 * @return string
	 */
	public static function mail_from_preview() {
		try {
			$plugin = self::instance();

			if ( $plugin->smtp_ready() && is_email( (string) self::opt( 'smtp_user' ) ) && '' === (string) self::opt( 'from_email' ) ) {
				return (string) self::opt( 'smtp_user' );
			}

			return $plugin->mail_from();
		} catch ( \Throwable $e ) {
			return '';
		}
	}

	/**
	 * Short description of the mail path, for the diagnostics panel.
	 *
	 * @return string
	 */
	public static function mail_path_preview() {
		try {
			$plugin = self::instance();
			if ( $plugin->smtp_ready() ) {
				return 'SMTP ' . self::opt( 'smtp_host' ) . ':' . (int) self::opt( 'smtp_port' ) . ' (' . strtoupper( (string) self::opt( 'smtp_enc' ) ) . ')';
			}
		} catch ( \Throwable $e ) {
			return 'wp_mail()';
		}

		return 'wp_mail() (PHP mail)';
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
			wp_die( esc_html__( 'Not allowed.', 'build4u-demo' ) );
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
			'Build4U Demo Studio: test message',
			"This is a test from Build4U Demo Studio.\n\nIf you can read this, the site can send mail and the six-digit codes will reach your visitors.\n\nSent from " . home_url(),
			'test'
		);
		$error = isset( $GLOBALS['b4u_demo_last_mail_error'] ) ? (string) $GLOBALS['b4u_demo_last_mail_error'] : '';

		$args = array(
			'page'        => 'build4u-demo',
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
	 * REST handler: send a verification code.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_otp( WP_REST_Request $request ) {
		$result = $this->process_otp(
			array(
				'name'     => $request->get_param( 'name' ),
				'email'    => $request->get_param( 'email' ),
				'company'  => $request->get_param( 'company' ),
				'industry' => $request->get_param( 'industry' ),
				'city'     => $request->get_param( 'city' ),
				'focus'    => $request->get_param( 'focus' ),
				'hp'       => $request->get_param( 'b4u_hp' ),
			)
		);

		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		return new WP_REST_Response( $result, $status );
	}

	/**
	 * REST handler: check the code and hand back a ticket.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_verify( WP_REST_Request $request ) {
		$result = $this->process_verify(
			(string) $request->get_param( 'email' ),
			(string) $request->get_param( 'code' )
		);

		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		return new WP_REST_Response( $result, $status );
	}

	/**
	 * admin-ajax fallback for the code request.
	 */
	public function handle_otp_ajax() {
		$raw     = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$decoded = json_decode( (string) $raw, true );

		if ( ! is_array( $decoded ) ) {
			wp_send_json( array( 'ok' => false, 'message' => 'Malformed request.' ), 400 );
		}

		$result = $this->process_otp( $decoded );
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		wp_send_json( $result, $status );
	}

	/**
	 * admin-ajax fallback for the code check.
	 */
	public function handle_verify_ajax() {
		$raw     = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
		$decoded = json_decode( (string) $raw, true );

		if ( ! is_array( $decoded ) ) {
			wp_send_json( array( 'ok' => false, 'message' => 'Malformed request.' ), 400 );
		}

		$result = $this->process_verify(
			isset( $decoded['email'] ) ? (string) $decoded['email'] : '',
			isset( $decoded['code'] ) ? (string) $decoded['code'] : ''
		);
		$status = isset( $result['status'] ) ? (int) $result['status'] : 200;
		unset( $result['status'] );

		wp_send_json( $result, $status );
	}

	/**
	 * Hide most of an address when echoing it back to the browser.
	 *
	 * @param string $email Address.
	 * @return string
	 */
	private function mask_email( $email ) {
		$parts = explode( '@', (string) $email );
		if ( 2 !== count( $parts ) ) {
			return '';
		}
		$local = $parts[0];
		$head  = substr( $local, 0, 1 );

		return $head . str_repeat( '*', max( 2, strlen( $local ) - 1 ) ) . '@' . $parts[1];
	}

	/**
	 * True when this host can actually resolve DNS. Hosts that block outbound
	 * DNS answers "no records" for everything, and must not reject every
	 * visitor, so a dead resolver turns the domain check off.
	 *
	 * @return bool
	 */
	private function resolver_works() {
		static $works = null;

		if ( null !== $works ) {
			return $works;
		}

		$works = false;

		if ( function_exists( 'dns_get_record' ) && defined( 'DNS_MX' ) ) {
			$probe = @dns_get_record( 'example.com', DNS_MX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			$works = is_array( $probe ) && ! empty( $probe );
			return $works;
		}

		if ( function_exists( 'checkdnsrr' ) ) {
			$works = (bool) @checkdnsrr( 'example.com', 'MX' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}

		return $works;
	}

	/**
	 * Reject domains that cannot receive mail at all (a typo like gmial.com).
	 * Unknown DNS is treated as "allowed" — a wrong reject blocks a real lead.
	 *
	 * @param string $email Address.
	 * @return bool
	 */
	private function domain_accepts_mail( $email ) {
		$at = strrpos( (string) $email, '@' );
		if ( false === $at ) {
			return false;
		}

		$domain = strtolower( substr( (string) $email, $at + 1 ) );
		if ( '' === $domain ) {
			return false;
		}

		if ( ! $this->resolver_works() ) {
			return true;
		}

		if ( function_exists( 'dns_get_record' ) && defined( 'DNS_MX' ) ) {
			$mx = @dns_get_record( $domain, DNS_MX ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
			if ( ! empty( $mx ) ) {
				return true;
			}
			if ( defined( 'DNS_A' ) ) {
				$address = @dns_get_record( $domain, DNS_A ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
				return ! empty( $address );
			}
			return true;
		}

		if ( function_exists( 'checkdnsrr' ) ) {
			if ( @checkdnsrr( $domain, 'MX' ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
				return true;
			}
			return (bool) @checkdnsrr( $domain, 'A' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}

		return true;
	}

	/**
	 * Throttle key for one IP address.
	 *
	 * @param string $bucket Bucket name.
	 * @return string
	 */
	private function throttle_key( $bucket ) {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli';

		return 'b4u_demo_' . $bucket . '_' . md5( $ip );
	}

	/**
	 * Send a six-digit code, rate limited per address and per inbox.
	 *
	 * @param array<string,mixed> $params Raw parameters.
	 * @return array<string,mixed>
	 */
	private function process_otp( array $params ) {
		$email = isset( $params['email'] ) ? sanitize_email( (string) $params['email'] ) : '';

		if ( ! is_email( $email ) || strlen( $email ) > 160 ) {
			return array( 'ok' => false, 'code' => 'email', 'message' => 'Please enter a working email address.', 'status' => 400 );
		}

		if ( ! empty( $params['hp'] ) ) {
			return array( 'ok' => false, 'code' => 'hp', 'message' => 'That request looked automated. Please reload the page.', 'status' => 400 );
		}

		if ( ! $this->domain_accepts_mail( $email ) ) {
			$this->log_mail(
				array(
					'at'      => current_time( 'mysql' ),
					'to'      => $email,
					'context' => 'code-blocked',
					'ok'      => false,
					'error'   => 'Domain has no MX or A record',
					'from'    => $this->mail_from(),
				)
			);

			return array(
				'ok'      => false,
				'code'    => 'domain',
				'message' => 'That email domain cannot receive mail. Please check the spelling.',
				'status'  => 400,
			);
		}

		$ip_key    = $this->throttle_key( 'otp' );
		$inbox_key = 'b4u_demo_inbox_' . md5( strtolower( $email ) );
		$ip_hits   = (int) get_transient( $ip_key );
		$inbox     = (int) get_transient( $inbox_key );

		if ( $ip_hits >= 8 || $inbox >= 4 ) {
			$this->log_mail(
				array(
					'at'      => current_time( 'mysql' ),
					'to'      => $email,
					'context' => 'code-blocked',
					'ok'      => false,
					'error'   => 'Rate limit: ' . $ip_hits . ' from this connection, ' . $inbox . ' to this inbox',
					'from'    => $this->mail_from(),
				)
			);

			return array(
				'ok'      => false,
				'code'    => 'throttled',
				'message' => $inbox >= 4
					? 'We already sent a few codes to that address. Please wait a few minutes.'
					: 'Too many codes from this connection. Please try again later.',
				'status'  => 429,
			);
		}

		$code      = (string) wp_rand( 100000, 999999 );
		$code_key  = 'b4u_demo_otp_' . md5( strtolower( $email ) );
		$ttl       = 10 * MINUTE_IN_SECONDS;

		set_transient(
			$code_key,
			array(
				'hash'   => wp_hash( $code . '|' . strtolower( $email ) ),
				'tries'  => 0,
				'issued' => time(),
			),
			$ttl
		);

		set_transient( $ip_key, $ip_hits + 1, HOUR_IN_SECONDS );
		set_transient( $inbox_key, $inbox + 1, 10 * MINUTE_IN_SECONDS );

		$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$body = "Your demo verification code is {$code}.

"
			. "Enter it on {$site} to build your demo. The code expires in 10 minutes.
"
			. "If you did not ask for a demo, you can ignore this mail.";

		$sent = $this->send_mail( $email, 'Your demo code: ' . $code, $body, 'code' );

		if ( ! $sent ) {
			delete_transient( $code_key );
			return array(
				'ok'      => false,
				'code'    => 'mail',
				'message' => 'We could not send the code to that address. Please check the spelling or try another email.',
				'status'  => 500,
			);
		}

		return array(
			'ok'        => true,
			'step'      => 'otp',
			'email'     => $this->mask_email( $email ),
			'ttl'       => $ttl,
			'resend'    => 45,
			'message'   => 'We sent a six-digit code to ' . $this->mask_email( $email ) . '.',
		);
	}

	/**
	 * Check a code and issue a single-use ticket for the build request.
	 *
	 * @param string $email Address the code went to.
	 * @param string $code  Six digits the visitor typed.
	 * @return array<string,mixed>
	 */
	private function process_verify( $email, $code ) {
		$email = sanitize_email( (string) $email );
		$code  = preg_replace( '/\D+/', '', (string) $code );

		if ( ! is_email( $email ) ) {
			return array( 'ok' => false, 'code' => 'email', 'message' => 'Please enter a working email address.', 'status' => 400 );
		}

		if ( 6 !== strlen( $code ) ) {
			return array( 'ok' => false, 'code' => 'format', 'message' => 'Enter the six digits from the email.', 'status' => 400 );
		}

		$code_key = 'b4u_demo_otp_' . md5( strtolower( $email ) );
		$stored   = get_transient( $code_key );

		if ( ! is_array( $stored ) || empty( $stored['hash'] ) ) {
			return array( 'ok' => false, 'code' => 'expired', 'message' => 'That code has expired. Send a new one.', 'status' => 410 );
		}

		if ( isset( $stored['tries'] ) && (int) $stored['tries'] >= 5 ) {
			delete_transient( $code_key );
			return array( 'ok' => false, 'code' => 'locked', 'message' => 'Too many wrong codes. Send a new one.', 'status' => 429 );
		}

		$expected = wp_hash( $code . '|' . strtolower( $email ) );

		if ( ! hash_equals( (string) $stored['hash'], (string) $expected ) ) {
			$stored['tries'] = isset( $stored['tries'] ) ? (int) $stored['tries'] + 1 : 1;
			set_transient( $code_key, $stored, 10 * MINUTE_IN_SECONDS );

			return array(
				'ok'      => false,
				'code'    => 'mismatch',
				'message' => 'That code does not match. Check the email and try again.',
				'status'  => 400,
				'tries'   => $stored['tries'],
			);
		}

		delete_transient( $code_key );

		$ticket = wp_generate_password( 32, false, false );
		set_transient(
			'b4u_demo_ticket_' . md5( $ticket ),
			array( 'email' => strtolower( $email ), 'at' => time() ),
			30 * MINUTE_IN_SECONDS
		);

		return array(
			'ok'      => true,
			'ticket'  => $ticket,
			'message' => 'Email verified.',
		);
	}

	/**
	 * Spend a ticket issued by process_verify(), if the visitor has one.
	 *
	 * @param string $ticket Ticket string from the browser.
	 * @param string $email  Address being submitted.
	 * @return bool
	 */
	private function use_ticket( $ticket, $email ) {
		$ticket = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $ticket );

		if ( '' === $ticket || ! is_email( $email ) ) {
			return false;
		}

		$key    = 'b4u_demo_ticket_' . md5( $ticket );
		$stored = get_transient( $key );

		if ( ! is_array( $stored ) || ! isset( $stored['email'] ) ) {
			return false;
		}

		if ( strtolower( (string) $stored['email'] ) !== strtolower( (string) $email ) ) {
			return false;
		}

		delete_transient( $key );

		return true;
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
			$this->send_mail(
				$notify,
				'Template selected: ' . ( '' !== $company ? $company : ( '' !== $name ? $name : 'demo visitor' ) ),
				"Someone picked a demo template.\n\nName: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nIndustry: {$industry}\nTemplate: {$tpl}\nLayout: {$hash}\n\nThe full page snapshot is saved in Demo Studio:\n{$link}",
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
			'name'     => $request->get_param( 'name' ),
			'email'    => $request->get_param( 'email' ),
			'company'  => $request->get_param( 'company' ),
			'city'     => $request->get_param( 'city' ),
			'focus'    => $request->get_param( 'focus' ),
			'industry' => $request->get_param( 'industry' ),
			'hp'       => $request->get_param( 'b4u_hp' ),
			'ticket'   => $request->get_param( 'ticket' ),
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

		// A demo is only built for an address the visitor proved they own.
		if ( '1' === self::opt( 'require_otp' ) ) {
			$ticket = isset( $p['ticket'] ) ? (string) $p['ticket'] : '';

			if ( ! $this->use_ticket( $ticket, $email ) ) {
				return array(
					'ok'      => false,
					'code'    => 'otp-required',
					'message' => 'Please verify your email before the demo is built.',
					'status'  => 403,
				);
			}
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
			$this->send_mail(
				$notify,
				'New demo request: ' . $company,
				"Name: {$name}\nEmail: {$email}\nCompany: {$company}\nCity: {$city}\nDoes: {$focus}\nIndustry: {$industry}\nLayout: {$layout['hash']}\n\nOpen Demo Studio in wp-admin for the full list.",
				'lead'
			);
		}

		return array(
			'ok'       => true,
			'id'       => (int) $id,
			'name'     => $name,
			'email'    => $email,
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

	foreach ( array( 'notify_email', 'button_label', 'show_float', 'headline', 'subline', 'require_otp', 'from_email', 'smtp_enabled', 'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_enc' ) as $key ) {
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
