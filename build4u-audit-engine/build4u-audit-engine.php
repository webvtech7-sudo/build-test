<?php
/**
 * Plugin Name:       Build4U Digital Audit & Lead Engine
 * Plugin URI:        https://build4u.in/
 * Description:       Interactive multi-step diagnostic audit with adaptive branching, scored readiness report and direct Zoho CRM lead mapping. Drop [build4u_audit] on any page. Styling is inherited from the active Build4U theme tokens, so light and dark both match the site.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Build4U Engineering
 * Author URI:        https://build4u.in/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u-audit
 */

defined( 'ABSPATH' ) || exit;

define( 'B4U_AUDIT_VERSION', '1.0.0' );
define( 'B4U_AUDIT_FILE', __FILE__ );
define( 'B4U_AUDIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'B4U_AUDIT_URL', plugin_dir_url( __FILE__ ) );

/**
 * The audit engine.
 */
final class Build4U_Audit_Engine {

	const OPTION_GROUP = 'build4u_audit_group';

	/**
	 * Option name => default value.
	 *
	 * @var array<string,string>
	 */
	private static $options = array(
		'b4u_zoho_datacenter' => 'in',
		'b4u_zoho_org_id'     => '',
		'b4u_zoho_form_id'    => '',
		'b4u_zoho_webhook'    => '',
		'b4u_whatsapp_number' => '917007607191',
	);

	/**
	 * Singleton instance.
	 *
	 * @var Build4U_Audit_Engine|null
	 */
	private static $instance = null;

	/**
	 * Assets already enqueued for this request.
	 *
	 * @var bool
	 */
	private $enqueued = false;

	/**
	 * Get the single instance.
	 *
	 * @return Build4U_Audit_Engine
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
	}

	/* ---------------------------------------------------------------------
	 * Settings
	 * ------------------------------------------------------------------ */

	/**
	 * Read one option with its default.
	 *
	 * @param string $key Option key.
	 * @return string
	 */
	private function get( $key ) {
		$default = isset( self::$options[ $key ] ) ? self::$options[ $key ] : '';
		return (string) get_option( $key, $default );
	}

	/**
	 * Data centre code => base URL.
	 *
	 * @return array<string,string>
	 */
	private function datacenters() {
		return array(
			'in'     => 'crm.zoho.in',
			'com'    => 'crm.zoho.com',
			'eu'     => 'crm.zoho.eu',
			'com.au' => 'crm.zoho.com.au',
			'jp'     => 'crm.zoho.jp',
		);
	}

	/**
	 * Register the admin menu.
	 */
	public function admin_menu() {
		add_menu_page(
			__( 'Build4U Audit', 'build4u-audit' ),
			__( 'Build4U Audit', 'build4u-audit' ),
			'manage_options',
			'build4u-audit',
			array( $this, 'render_settings_page' ),
			'dashicons-chart-area',
			58
		);
	}

	/**
	 * Register the five settings with sanitising callbacks.
	 */
	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			'b4u_zoho_datacenter',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_datacenter' ),
				'default'           => 'in',
			)
		);
		register_setting(
			self::OPTION_GROUP,
			'b4u_zoho_org_id',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
		register_setting(
			self::OPTION_GROUP,
			'b4u_zoho_form_id',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
				'default'           => '',
			)
		);
		register_setting(
			self::OPTION_GROUP,
			'b4u_zoho_webhook',
			array(
				'type'              => 'string',
				'sanitize_callback' => 'esc_url_raw',
				'default'           => '',
			)
		);
		register_setting(
			self::OPTION_GROUP,
			'b4u_whatsapp_number',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, 'sanitize_whatsapp' ),
				'default'           => '917007607191',
			)
		);
	}

	/**
	 * Keep only known data centre codes.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_datacenter( $value ) {
		$value = sanitize_text_field( (string) $value );
		return array_key_exists( $value, $this->datacenters() ) ? $value : 'in';
	}

	/**
	 * Digits only, country code included.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public function sanitize_whatsapp( $value ) {
		return preg_replace( '/[^0-9]/', '', (string) $value );
	}

	/**
	 * Field names used by the Zoho Web-to-Lead form.
	 *
	 * Zoho writes a field only when that field is part of the saved webform,
	 * so these must match the names in the embed code exactly. Adjust them
	 * with the `build4u_audit_webform_fields` filter if a form uses others.
	 *
	 * @return array<string,string>
	 */
	public function webform_fields() {
		return apply_filters(
			'build4u_audit_webform_fields',
			array(
				'first'       => 'First Name',
				'last'        => 'Last Name',
				'company'     => 'Company',
				'phone'       => 'Phone',
				'email'       => 'Email',
				'lead_source' => 'Lead Source',
				'description' => 'Description',
			)
		);
	}

	/**
	 * Field names used by the JSON webhook payload (Zoho API names).
	 *
	 * Zoho Flow / Zoho's own webhook trigger reads the API names, not the
	 * labels. Change them with the `build4u_audit_webhook_fields` filter.
	 *
	 * @return array<string,string>
	 */
	public function webhook_fields() {
		return apply_filters(
			'build4u_audit_webhook_fields',
			array(
				'first'       => 'First_Name',
				'last'        => 'Last_Name',
				'company'     => 'Company',
				'phone'       => 'Phone',
				'email'       => 'Email',
				'lead_source' => 'Lead_Source',
				'description' => 'Description',
			)
		);
	}

	/**
	 * Which delivery method the saved credentials will use.
	 *
	 * @return string webhook|form|none
	 */
	private function delivery_mode() {
		if ( '' !== $this->get( 'b4u_zoho_webhook' ) ) {
			return 'webhook';
		}
		if ( '' !== $this->get( 'b4u_zoho_org_id' ) && '' !== $this->get( 'b4u_zoho_form_id' ) ) {
			return 'form';
		}
		return 'none';
	}

	/**
	 * Admin settings screen.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'build4u-audit' ) );
		}

		$dc      = $this->get( 'b4u_zoho_datacenter' );
		$mode    = $this->delivery_mode();
		$hosts   = $this->datacenters();
		$host    = isset( $hosts[ $dc ] ) ? $hosts[ $dc ] : 'crm.zoho.in';
		$labels  = array(
			'webhook' => __( 'Zoho Flow / Zapier webhook', 'build4u-audit' ),
			'form'    => __( 'Zoho Web-to-Lead form', 'build4u-audit' ),
			'none'    => __( 'Not configured yet', 'build4u-audit' ),
		);
		$tone    = 'none' === $mode ? '#b45309' : '#047857';
		$bg      = 'none' === $mode ? '#fef3c7' : '#ecfdf5';
		?>
		<div class="wrap" style="max-width:900px">
			<h1 style="display:flex;align-items:center;gap:10px">
				<span class="dashicons dashicons-chart-area" style="font-size:26px;width:26px;height:26px;color:#0096c7"></span>
				<?php esc_html_e( 'Build4U Audit', 'build4u-audit' ); ?>
			</h1>
			<p style="color:#646970;max-width:640px">
				<?php esc_html_e( 'The audit form inherits your theme colours and fonts automatically. Configure the Zoho destination below and place the shortcode on any page.', 'build4u-audit' ); ?>
			</p>

			<div style="margin:18px 0;padding:14px 18px;border-radius:8px;border:1px solid;background:<?php echo esc_attr( $bg ); ?>;border-color:<?php echo esc_attr( $tone ); ?>33;color:<?php echo esc_attr( $tone ); ?>">
				<strong><?php esc_html_e( 'Current delivery:', 'build4u-audit' ); ?></strong>
				<?php echo esc_html( $labels[ $mode ] ); ?>
				<?php if ( 'form' === $mode ) : ?>
					&mdash; <code><?php echo esc_html( $host ); ?>/crm/WebToLeadForm</code>
				<?php endif; ?>
			</div>

			<form method="post" action="options.php">
				<?php settings_fields( self::OPTION_GROUP ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_zoho_datacenter"><?php esc_html_e( 'Zoho data centre', 'build4u-audit' ); ?></label></th>
						<td>
							<select name="b4u_zoho_datacenter" id="b4u_zoho_datacenter">
								<?php foreach ( $hosts as $code => $domain ) : ?>
									<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $dc, $code ); ?>>
										<?php echo esc_html( '.' . $code . ' — ' . $domain ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Where your Zoho CRM account lives. India accounts use .in.', 'build4u-audit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_zoho_org_id"><?php esc_html_e( 'Org ID (xnQsjsdp)', 'build4u-audit' ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="b4u_zoho_org_id" name="b4u_zoho_org_id"
								value="<?php echo esc_attr( $this->get( 'b4u_zoho_org_id' ) ); ?>" placeholder="60012345678" />
							<p class="description"><?php esc_html_e( 'Zoho CRM > Setup > Developer Space > Webforms — inside the form HTML, the xnQsjsdp value.', 'build4u-audit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_zoho_form_id"><?php esc_html_e( 'Form ID (xmIwtLD)', 'build4u-audit' ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="b4u_zoho_form_id" name="b4u_zoho_form_id"
								value="<?php echo esc_attr( $this->get( 'b4u_zoho_form_id' ) ); ?>" placeholder="98a3b8cd92ef…" />
							<p class="description"><?php esc_html_e( 'Same webform HTML, the xmIwtLD value. Leave empty if you use a webhook instead.', 'build4u-audit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_zoho_webhook"><?php esc_html_e( 'Webhook URL (optional)', 'build4u-audit' ); ?></label></th>
						<td>
							<input type="url" class="large-text" id="b4u_zoho_webhook" name="b4u_zoho_webhook"
								value="<?php echo esc_attr( $this->get( 'b4u_zoho_webhook' ) ); ?>" placeholder="https://flow.zoho.in/…" />
							<p class="description"><?php esc_html_e( 'When this is filled it takes priority over the form IDs. Leads are POSTed as JSON from your server, so no CORS issues.', 'build4u-audit' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_whatsapp_number"><?php esc_html_e( 'WhatsApp number', 'build4u-audit' ); ?></label></th>
						<td>
							<input type="text" class="regular-text" id="b4u_whatsapp_number" name="b4u_whatsapp_number"
								value="<?php echo esc_attr( $this->get( 'b4u_whatsapp_number' ) ); ?>" placeholder="917007607191" />
							<p class="description"><?php esc_html_e( 'Digits with country code, no plus sign. Used by the button on the confirmation screen.', 'build4u-audit' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save settings', 'build4u-audit' ) ); ?>
			</form>

			<hr />
			<h2><?php esc_html_e( 'Where the lead goes', 'build4u-audit' ); ?></h2>
			<table class="widefat striped" style="max-width:760px">
				<thead>
					<tr>
						<th style="width:34%"><?php esc_html_e( 'Zoho field', 'build4u-audit' ); ?></th>
						<th><?php esc_html_e( 'Value', 'build4u-audit' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr><td><code>Leads</code> <?php esc_html_e( '(module)', 'build4u-audit' ); ?></td><td><?php esc_html_e( 'Every submission creates a Lead. No custom module and no custom fields are required.', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>First_Name</code> &mdash; First Name</td><td><?php esc_html_e( 'First name from the lead form', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>Last_Name</code> &mdash; Last Name</td><td><?php esc_html_e( 'Last name (Zoho requires it on Leads)', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>Company</code> &mdash; Company</td><td><?php esc_html_e( 'Company name', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>Phone</code> &mdash; Phone</td><td><?php esc_html_e( 'Phone or WhatsApp number', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>Email</code> &mdash; Email</td><td><?php esc_html_e( 'Work email', 'build4u-audit' ); ?></td></tr>
					<tr><td><code>Lead_Source</code> &mdash; Lead Source</td><td><code>Build4U Audit - Website4U</code> (<?php esc_html_e( 'the audited service is appended', 'build4u-audit' ); ?>)</td></tr>
					<tr><td><code>Description</code> &mdash; Description</td><td><?php esc_html_e( 'The whole audit as JSON: score, readiness, service, timestamp, client notes and every question with the chosen answer and its points.', 'build4u-audit' ); ?></td></tr>
				</tbody>
			</table>
			<p class="description" style="max-width:760px">
				<?php esc_html_e( 'Web-to-Lead only writes fields that exist on the saved Zoho form. Open the form in Developer Space, add Description and Lead Source to it, save, then copy the new xnQsjsdp and xmIwtLD back here. Field names can be remapped with the build4u_audit_webform_fields and build4u_audit_webhook_fields filters.', 'build4u-audit' ); ?>
			</p>

			<hr />
			<h2><?php esc_html_e( 'Shortcode', 'build4u-audit' ); ?></h2>
			<p>
				<?php esc_html_e( 'Place the audit on any page or post:', 'build4u-audit' ); ?>
				<code style="font-size:14px">[build4u_audit]</code>
			</p>
			<p class="description">
				<?php esc_html_e( 'The lead lands in Zoho with First Name, Last Name, Company, Phone, Email and Lead Source, and the full audit (score, readiness, every question and answer) is written as JSON into the Description field.', 'build4u-audit' ); ?>
			</p>
		</div>
		<?php
	}

	/* ---------------------------------------------------------------------
	 * Assets + shortcode
	 * ------------------------------------------------------------------ */

	/**
	 * Register the assets, and enqueue them early when this page carries the
	 * shortcode, so the stylesheet lands in <head> instead of the footer.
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
	 * Pull the assets in and hand the wizard its configuration.
	 */
	private function enqueue() {
		if ( $this->enqueued ) {
			return;
		}
		$this->enqueued = true;

		wp_enqueue_style( 'build4u-audit' );
		wp_enqueue_script( 'build4u-audit' );

		$dc    = $this->get( 'b4u_zoho_datacenter' );
		$hosts = $this->datacenters();
		$host  = isset( $hosts[ $dc ] ) ? $hosts[ $dc ] : 'crm.zoho.in';

		wp_localize_script(
			'build4u-audit',
			'B4U_AUDIT_CONFIG',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'build4u/v1/lead' ) ),
				'mode'      => $this->delivery_mode(),
				'endpoint'  => 'https://' . $host . '/crm/WebToLeadForm',
				'orgId'     => $this->get( 'b4u_zoho_org_id' ),
				'formId'    => $this->get( 'b4u_zoho_form_id' ),
				'webhook'   => $this->get( 'b4u_zoho_webhook' ),
				'whatsapp'  => $this->get( 'b4u_whatsapp_number' ),
				'brandName' => 'Build4U',
			)
		);
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'build4u_audit', array( $this, 'render_shortcode' ) );
	}

	/**
	 * Wrapper around the markup so WordPress does not autop it.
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
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"></path>
					</svg>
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
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.3 7.6L3 21l1.9-5.7A8.5 8.5 0 1 1 21 11.5z"></path><path d="M8.5 9.5c0 3 2.5 5.5 5.5 5.5"></path></svg>
					<span class="b4u-tab-name">WhatsApp4U</span>
					<span class="b4u-tab-note">API automation</span>
				</button>
				<button type="button" class="b4u-tab" role="tab" data-service="smo" aria-selected="false">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="3.6"></circle><path d="M17 6.8h.01"></path></svg>
					<span class="b4u-tab-name">SMO4U</span>
					<span class="b4u-tab-note">Social growth</span>
				</button>
				<button type="button" class="b4u-tab" role="tab" data-service="marketing" aria-selected="false">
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

	/* ---------------------------------------------------------------------
	 * REST bridge to Zoho
	 * ------------------------------------------------------------------ */

	/**
	 * Register POST /wp-json/build4u/v1/lead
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
	 * Take the audit payload, validate it, and push it into Zoho server-side.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function handle_lead( WP_REST_Request $request ) {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key = 'b4u_audit_rate_' . md5( $ip );
		$hit = (int) get_transient( $key );

		if ( $hit >= 12 ) {
			return new WP_REST_Response(
				array(
					'ok'      => false,
					'message' => 'Too many submissions from this connection. Please try again later.',
				),
				429
			);
		}
		set_transient( $key, $hit + 1, 15 * MINUTE_IN_SECONDS );

		$first   = sanitize_text_field( (string) $request->get_param( 'firstName' ) );
		$last    = sanitize_text_field( (string) $request->get_param( 'lastName' ) );
		$company = sanitize_text_field( (string) $request->get_param( 'company' ) );
		$phone   = sanitize_text_field( (string) $request->get_param( 'phone' ) );
		$email   = sanitize_email( (string) $request->get_param( 'email' ) );
		$service = sanitize_text_field( (string) $request->get_param( 'service' ) );
		$notes   = sanitize_textarea_field( (string) $request->get_param( 'notes' ) );
		$score   = absint( $request->get_param( 'score' ) );
		$ready   = sanitize_text_field( (string) $request->get_param( 'readiness' ) );

		if ( '' === $first || '' === $phone || ! is_email( $email ) ) {
			return new WP_REST_Response(
				array(
					'ok'      => false,
					'message' => 'Please check your name, phone and email.',
				),
				400
			);
		}

		$answers = array();
		$raw     = $request->get_param( 'answers' );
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
				'audit_score'         => $score . ' of 16',
				'readiness'           => $ready,
				'selected_service'    => $service,
				'submitted_at'        => gmdate( 'c' ),
				'client_notes'        => '' !== $notes ? $notes : 'No specific notes provided',
				'assessment_answers'  => $answers,
			),
			JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		);

		$source = 'Build4U Audit - ' . $service;
		$values = array(
			'first'       => $first,
			'last'        => $last,
			'company'     => $company,
			'phone'       => $phone,
			'email'       => $email,
			'lead_source' => $source,
			'description' => $description,
		);

		$lead = array();
		foreach ( $this->webform_fields() as $key => $field ) {
			if ( isset( $values[ $key ] ) ) {
				$lead[ $field ] = $values[ $key ];
			}
		}

		$webhook_body = array();
		foreach ( $this->webhook_fields() as $key => $field ) {
			if ( isset( $values[ $key ] ) ) {
				$webhook_body[ $field ] = $values[ $key ];
			}
		}

		$mode   = $this->delivery_mode();
		$result = array(
			'ok'      => false,
			'mode'    => $mode,
			'message' => 'Zoho credentials are not configured yet.',
		);

		if ( 'webhook' === $mode ) {
			$response = wp_remote_post(
				$this->get( 'b4u_zoho_webhook' ),
				array(
					'timeout' => 15,
					'headers' => array( 'Content-Type' => 'application/json' ),
					'body'    => wp_json_encode( $webhook_body ),
				)
			);
			$valid    = ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) < 400;
			$result   = array(
				'ok'      => $valid,
				'mode'    => 'webhook',
				'message' => $valid ? 'Lead pushed to the Zoho webhook.' : 'The webhook rejected the lead.',
			);
		} elseif ( 'form' === $mode ) {
			$hosts    = $this->datacenters();
			$dc       = $this->get( 'b4u_zoho_datacenter' );
			$host     = isset( $hosts[ $dc ] ) ? $hosts[ $dc ] : 'crm.zoho.in';
			$response = wp_remote_post(
				'https://' . $host . '/crm/WebToLeadForm',
				array(
					'timeout' => 15,
					'body'    => array_merge(
						$lead,
						array(
							'xnQsjsdp'   => $this->get( 'b4u_zoho_org_id' ),
							'xmIwtLD'    => $this->get( 'b4u_zoho_form_id' ),
							'actionType' => apply_filters( 'build4u_audit_action_type', 'Leads' ),
							'returnURL'  => home_url( '/' ),
						)
					),
				)
			);
			$code     = is_wp_error( $response ) ? 500 : (int) wp_remote_retrieve_response_code( $response );
			$valid    = $code > 0 && $code < 400;
			$result   = array(
				'ok'      => $valid,
				'mode'    => 'form',
				'message' => $valid ? 'Lead created with the Zoho webform.' : 'Zoho did not accept the webform post.',
			);
		}

		return new WP_REST_Response( $result, 200 );
	}

	/**
	 * Remove saved options on uninstall.
	 */
	public static function uninstall() {
		foreach ( array_keys( self::$options ) as $key ) {
			delete_option( $key );
		}
	}
}

register_uninstall_hook( __FILE__, array( 'Build4U_Audit_Engine', 'uninstall' ) );

Build4U_Audit_Engine::instance();
