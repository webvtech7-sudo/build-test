<?php
/**
 * Admin screen: connection, field mapping, reCAPTCHA.
 *
 * @package Build4U_Audit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the Build4U Audit settings page.
 */
final class B4U_Admin {

	/**
	 * Logical field labels used by the mapping table.
	 *
	 * @return array<string,array{label:string,hint:string}>
	 */
	private static function fields() {
		return array(
			'first_name'  => array( 'label' => 'First name', 'hint' => 'Leads → First_Name' ),
			'last_name'   => array( 'label' => 'Last name', 'hint' => 'Required by Zoho' ),
			'company'     => array( 'label' => 'Company', 'hint' => 'Leads → Company' ),
			'phone'       => array( 'label' => 'Phone / WhatsApp', 'hint' => 'Use Mobile if you prefer' ),
			'email'       => array( 'label' => 'Email', 'hint' => 'Leads → Email' ),
			'lead_source' => array( 'label' => 'Lead source', 'hint' => 'Picklist: add the values or leave blank' ),
			'description' => array( 'label' => 'Audit JSON', 'hint' => 'Multi-line field' ),
			'score'       => array( 'label' => 'Audit score', 'hint' => 'Optional number field, leave blank to skip' ),
		);
	}

	/**
	 * Current tab.
	 *
	 * @return string
	 */
	private static function tab() {
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'connection';
		return in_array( $tab, array( 'connection', 'mapping', 'captcha' ), true ) ? $tab : 'connection';
	}

	/**
	 * URL helper.
	 *
	 * @param string $tab Tab slug.
	 * @return string
	 */
	private static function tab_url( $tab ) {
		return add_query_arg(
			array(
				'page' => 'build4u-audit',
				'tab'  => $tab,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Human label for a delivery mode.
	 *
	 * @param string $mode Mode.
	 * @return string
	 */
	private static function mode_label( $mode ) {
		$labels = array(
			'api'     => 'Zoho CRM API (OAuth)',
			'webhook' => 'Zoho Flow / Zapier webhook',
			'webform' => 'Zoho Web-to-Lead form',
			'none'    => 'Not configured yet',
		);
		return isset( $labels[ $mode ] ) ? $labels[ $mode ] : $mode;
	}

	/**
	 * Render the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'build4u-audit' ) );
		}

		$tab      = self::tab();
		$mode     = B4U_Zoho::mode();
		$captcha  = B4U_Recaptcha::enabled();
		$last_err = (string) get_option( 'b4u_zoho_last_error', '' );
		$connected = B4U_Zoho::is_connected();
		$notice   = isset( $_GET['b4u_notice'] ) ? sanitize_key( wp_unslash( $_GET['b4u_notice'] ) ) : '';
		?>
		<div class="wrap" style="max-width:1000px">
			<h1 style="display:flex;align-items:center;gap:10px">
				<span class="dashicons dashicons-chart-area" style="font-size:26px;width:26px;height:26px;color:#0096c7"></span>
				Build4U Audit
			</h1>
			<p style="color:#646970;max-width:680px">
				The audit inherits your theme colours and fonts. Configure how leads reach Zoho here, then place <code>[build4u_audit]</code> on a page.
			</p>

			<?php if ( 'connected' === $notice ) : ?>
				<div class="notice notice-success is-dismissible"><p><strong>Zoho connected.</strong> The refresh token is stored on this server; new audit leads now go straight into the Leads module.</p></div>
			<?php elseif ( 'disconnected' === $notice ) : ?>
				<div class="notice notice-warning is-dismissible"><p>Zoho disconnected and the stored token was removed.</p></div>
			<?php elseif ( 'state' === $notice ) : ?>
				<div class="notice notice-error"><p>The OAuth state check failed. Try connecting again from this screen.</p></div>
			<?php elseif ( 'denied' === $notice ) : ?>
				<div class="notice notice-error"><p>Zoho did not return an authorisation code (access denied or redirect URI mismatch).</p></div>
			<?php endif; ?>

			<div style="display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 18px">
				<span style="padding:5px 12px;border-radius:999px;font-family:monospace;font-size:12px;background:<?php echo 'none' === $mode ? '#fef3c7' : '#ecfdf5'; ?>;color:<?php echo 'none' === $mode ? '#92400e' : '#065f46'; ?>">
					Delivery: <?php echo esc_html( self::mode_label( $mode ) ); ?>
				</span>
				<span style="padding:5px 12px;border-radius:999px;font-family:monospace;font-size:12px;background:<?php echo $connected ? '#e0f2fe' : '#f1f5f9'; ?>;color:<?php echo $connected ? '#075985' : '#475569'; ?>">
					API: <?php echo $connected ? 'connected' : 'not connected'; ?>
				</span>
				<span style="padding:5px 12px;border-radius:999px;font-family:monospace;font-size:12px;background:<?php echo $captcha ? '#e0f2fe' : '#f1f5f9'; ?>;color:<?php echo $captcha ? '#075985' : '#475569'; ?>">
					reCAPTCHA: <?php echo $captcha ? esc_html( B4U_Recaptcha::version() . ( B4U_Recaptcha::on_server() ? '' : ' (no secret)' ) ) : 'off'; ?>
				</span>
			</div>

			<?php if ( '' !== $last_err && 'connection' !== $tab ) : ?>
				<div class="notice notice-error"><p><strong>Last Zoho error:</strong> <?php echo esc_html( $last_err ); ?></p></div>
			<?php endif; ?>

			<h2 class="nav-tab-wrapper">
				<a href="<?php echo esc_url( self::tab_url( 'connection' ) ); ?>" class="nav-tab <?php echo 'connection' === $tab ? 'nav-tab-active' : ''; ?>">Connection</a>
				<a href="<?php echo esc_url( self::tab_url( 'mapping' ) ); ?>" class="nav-tab <?php echo 'mapping' === $tab ? 'nav-tab-active' : ''; ?>">Field mapping</a>
				<a href="<?php echo esc_url( self::tab_url( 'captcha' ) ); ?>" class="nav-tab <?php echo 'captcha' === $tab ? 'nav-tab-active' : ''; ?>">reCAPTCHA</a>
			</h2>

			<?php
			if ( 'mapping' === $tab ) {
				self::tab_mapping();
			} elseif ( 'captcha' === $tab ) {
				self::tab_captcha();
			} else {
				self::tab_connection();
			}
			?>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------ */

	/**
	 * Connection tab.
	 */
	private static function tab_connection() {
		$dc        = B4U_Zoho::dc();
		$connected = B4U_Zoho::is_connected();
		$delivery  = (string) B4U_Audit_Plugin::opt( 'delivery' );
		$connected_at = (int) get_option( 'b4u_zoho_connected_at', 0 );
		$connect   = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_zoho_connect' ), 'b4u_zoho_connect' );
		$disconnect = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_zoho_disconnect' ), 'b4u_zoho_disconnect' );
		?>
		<form method="post" action="options.php" style="margin-top:18px">
			<?php settings_fields( B4U_Audit_Plugin::GROUP ); ?>
			<input type="hidden" name="b4u_tab" value="connection" />

			<h2 style="margin-bottom:4px">1. Account</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u_zoho_datacenter">Zoho data centre</label></th>
					<td>
						<select name="b4u_zoho_datacenter" id="b4u_zoho_datacenter">
							<?php foreach ( B4U_Zoho::HOSTS as $code => $hosts ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $dc, $code ); ?>>
									<?php echo esc_html( '.' . $code . ' — ' . $hosts['crm'] ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description">Where the CRM account lives. India accounts use <code>.in</code>.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_zoho_delivery">Send leads by</label></th>
					<td>
						<select name="b4u_zoho_delivery" id="b4u_zoho_delivery">
							<option value="auto" <?php selected( $delivery, 'auto' ); ?>>Automatic (API → webhook → webform)</option>
							<option value="api" <?php selected( $delivery, 'api' ); ?>>Zoho CRM API (OAuth)</option>
							<option value="webhook" <?php selected( $delivery, 'webhook' ); ?>>Webhook only</option>
							<option value="webform" <?php selected( $delivery, 'webform' ); ?>>Web-to-Lead form only</option>
						</select>
						<p class="description">Automatic uses whichever method is configured, in that order.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_whatsapp_number">WhatsApp number</label></th>
					<td>
						<input type="text" class="regular-text" id="b4u_whatsapp_number" name="b4u_whatsapp_number"
							value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'whatsapp_number' ) ); ?>" placeholder="917007607191" />
						<p class="description">Digits with country code, no plus. Used by the button on the confirmation screen.</p>
					</td>
				</tr>
			</table>

			<h2 style="margin-bottom:4px">2. Zoho CRM API (OAuth)</h2>
			<p class="description" style="max-width:720px">
				Create a <strong>Server-based Application</strong> in the Zoho API console for this data centre, add the redirect URI below exactly as written, and copy the Client ID and Client Secret here. The secret and the refresh token stay in this database — the browser never sees them.
			</p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u_zoho_client_id">Client ID</label></th>
					<td><input type="text" class="regular-text" id="b4u_zoho_client_id" name="b4u_zoho_client_id"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'client_id' ) ); ?>" placeholder="1000.XXXXXXXXXXXXXXXXXXXX" autocomplete="off" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_zoho_client_secret">Client Secret</label></th>
					<td>
						<input type="password" class="regular-text" id="b4u_zoho_client_secret" name="b4u_zoho_client_secret"
							value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'client_secret' ) ); ?>" autocomplete="new-password" />
						<p class="description">Stored server-side. Never localised to the page or the JS config.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Redirect URI</th>
					<td>
						<code style="display:inline-block;padding:6px 10px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:4px"><?php echo esc_html( B4U_Zoho::redirect_uri() ); ?></code>
						<p class="description">Paste this into the Zoho API console as the authorised redirect URI. It must match character for character.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Status</th>
					<td>
						<?php if ( $connected ) : ?>
							<p style="margin:0 0 8px;color:#065f46"><strong>Connected.</strong>
								<?php if ( $connected_at ) : ?>
									Token stored <?php echo esc_html( human_time_diff( $connected_at, time() ) ); ?> ago.
								<?php endif; ?>
							</p>
							<a class="button" href="<?php echo esc_url( $disconnect ); ?>">Disconnect</a>
						<?php else : ?>
							<p style="margin:0 0 8px;color:#92400e">Not connected. Save the Client ID and Secret first, then connect.</p>
							<a class="button button-primary" href="<?php echo esc_url( $connect ); ?>">Connect to Zoho</a>
						<?php endif; ?>
						<p class="description">Scope requested: <code><?php echo esc_html( B4U_Zoho::scope() ); ?></code></p>
					</td>
				</tr>
			</table>

			<h2 style="margin-bottom:4px">3. Web-to-Lead form (fallback)</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u_zoho_org_id">Org ID (xnQsjsdp)</label></th>
					<td><input type="text" class="regular-text" id="b4u_zoho_org_id" name="b4u_zoho_org_id"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'org_id' ) ); ?>" placeholder="60012345678" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_zoho_form_id">Form ID (xmIwtLD)</label></th>
					<td><input type="text" class="regular-text" id="b4u_zoho_form_id" name="b4u_zoho_form_id"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'form_id' ) ); ?>" placeholder="98a3b8cd92ef…" />
						<p class="description">Developer Space → Webforms → module Leads → copy both hidden values from the embed code.</p>
					</td>
				</tr>
			</table>

			<h2 style="margin-bottom:4px">4. Webhook (optional)</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u_zoho_webhook">Webhook URL</label></th>
					<td><input type="url" class="large-text" id="b4u_zoho_webhook" name="b4u_zoho_webhook"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'webhook' ) ); ?>" placeholder="https://flow.zoho.in/…" />
						<p class="description">Zoho Flow or Zapier incoming webhook. JSON body with the same field names as the API map.</p>
					</td>
				</tr>
			</table>

			<?php submit_button( 'Save connection settings' ); ?>
		</form>
		<?php
	}

	/**
	 * Field mapping tab.
	 */
	private static function tab_mapping() {
		$api = B4U_Zoho::map( 'api' );
		$wf  = B4U_Zoho::map( 'webform' );
		?>
		<form method="post" action="options.php" style="margin-top:18px">
			<?php settings_fields( B4U_Audit_Plugin::GROUP ); ?>
			<input type="hidden" name="b4u_tab" value="mapping" />

			<p class="description" style="max-width:760px;margin-bottom:14px">
				Left column is what the audit produces. <strong>API field</strong> is the Zoho CRM field API name (Setup → Modules and Fields → Leads → hover a field → API name) — used by the OAuth API and the webhook. <strong>Webform field</strong> is the input name inside the Web-to-Lead embed code. Leave a row empty to stop sending that value.
			</p>

			<table class="widefat striped" style="max-width:900px">
				<thead>
					<tr>
						<th style="width:22%">Audit value</th>
						<th style="width:34%">API field (Zoho CRM)</th>
						<th style="width:34%">Webform input name</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( self::fields() as $key => $meta ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $meta['label'] ); ?></strong><br />
								<span style="color:#646970;font-size:12px"><?php echo esc_html( $meta['hint'] ); ?></span>
							</td>
							<td>
								<input type="text" class="regular-text" style="width:100%"
									name="b4u_map_api[<?php echo esc_attr( $key ); ?>]"
									value="<?php echo esc_attr( isset( $api[ $key ] ) ? $api[ $key ] : '' ); ?>"
									placeholder="<?php echo esc_attr( B4U_Zoho::DEFAULT_API_MAP[ $key ] ); ?>" />
							</td>
							<td>
								<input type="text" class="regular-text" style="width:100%"
									name="b4u_map_webform[<?php echo esc_attr( $key ); ?>]"
									value="<?php echo esc_attr( isset( $wf[ $key ] ) ? $wf[ $key ] : '' ); ?>"
									placeholder="<?php echo esc_attr( B4U_Zoho::DEFAULT_WEBFORM_MAP[ $key ] ); ?>" />
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p class="description" style="max-width:760px">
				The audit JSON always goes into a multi-line field. If you want the 0–16 score in its own number field, create it in Zoho (for example <code>Audit_Score</code>) and type that API name in the last row.
			</p>

			<?php submit_button( 'Save field mapping' ); ?>
		</form>
		<?php
	}

	/**
	 * reCAPTCHA tab.
	 */
	private static function tab_captcha() {
		$enabled   = B4U_Recaptcha::enabled();
		$version   = B4U_Recaptcha::version();
		$threshold = B4U_Recaptcha::threshold();
		$err       = (string) get_option( 'b4u_captcha_last_error', '' );
		?>
		<form method="post" action="options.php" style="margin-top:18px">
			<?php settings_fields( B4U_Audit_Plugin::GROUP ); ?>
			<input type="hidden" name="b4u_tab" value="captcha" />

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Enable reCAPTCHA</th>
					<td>
						<input type="hidden" name="b4u_captcha_enabled" value="0" />
						<label>
							<input type="checkbox" name="b4u_captcha_enabled" value="1" <?php checked( $enabled ); ?> />
							Verify every audit submission with Google
						</label>
						<p class="description">The hidden field lets "off" be saved; without it WordPress would keep the old value.</p>
						<p class="description">Only the public site key reaches the browser. The secret is used for one server-side check.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_captcha_version">Version</label></th>
					<td>
						<select name="b4u_captcha_version" id="b4u_captcha_version">
							<option value="v3" <?php selected( $version, 'v3' ); ?>>v3 — invisible, score based</option>
							<option value="v2" <?php selected( $version, 'v2' ); ?>>v2 — "I'm not a robot" checkbox</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_captcha_site_key">Site key</label></th>
					<td><input type="text" class="regular-text" id="b4u_captcha_site_key" name="b4u_captcha_site_key"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'captcha_site_key' ) ); ?>" placeholder="6Lc…" autocomplete="off" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_captcha_secret">Secret key</label></th>
					<td><input type="password" class="regular-text" id="b4u_captcha_secret" name="b4u_captcha_secret"
						value="<?php echo esc_attr( B4U_Audit_Plugin::opt( 'captcha_secret' ) ); ?>" autocomplete="new-password" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_captcha_threshold">v3 minimum score</label></th>
					<td>
						<input type="number" step="0.1" min="0.1" max="0.9" class="small-text" id="b4u_captcha_threshold" name="b4u_captcha_threshold"
							value="<?php echo esc_attr( (string) $threshold ); ?>" />
						<p class="description">0.5 is Google's default. Raise it if you get spam, lower it if real leads are being blocked.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">v2 keys</th>
					<td>
						<p class="description">v2 needs a <em>v2</em> key pair — a v3 key will not render the checkbox. Get both from <code>google.com/recaptcha/admin</code>.</p>
					</td>
				</tr>
			</table>

			<?php if ( '' !== $err ) : ?>
				<div class="notice notice-warning inline"><p><strong>Last reCAPTCHA note:</strong> <?php echo esc_html( $err ); ?></p></div>
			<?php endif; ?>

			<?php submit_button( 'Save reCAPTCHA settings' ); ?>
		</form>
		<?php
	}
}
