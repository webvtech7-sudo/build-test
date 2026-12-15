<?php
/**
 * Demo Suite admin screen: settings and captured leads.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin UI.
 */
final class B4U_Demo_Admin {

	/**
	 * Logical lead value => label and hint, for the mapping table.
	 *
	 * @return array<string,array{label:string,hint:string}>
	 */
	private static function fields() {
		return array(
			'first_name'  => array( 'label' => 'First name', 'hint' => 'Everything before the last word of the name' ),
			'last_name'   => array( 'label' => 'Last name', 'hint' => 'Required by Zoho — a one-word name lands here' ),
			'email'       => array( 'label' => 'Email', 'hint' => 'The visitor\'s work email' ),
			'phone'       => array( 'label' => 'Phone', 'hint' => 'Digits with country code, e.g. +919876543210' ),
			'company'     => array( 'label' => 'Company', 'hint' => 'Company or brand they typed' ),
			'city'        => array( 'label' => 'City', 'hint' => 'Optional field on the form' ),
			'lead_source' => array( 'label' => 'Lead source', 'hint' => 'Always "Demo Suite"' ),
			'description' => array( 'label' => 'Description', 'hint' => 'Page URL, industry, what they sell, demo layout' ),
			'layout'      => array( 'label' => 'Demo layout code', 'hint' => 'Optional: only if you made a custom field for it' ),
		);
	}

	/**
	 * Render the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'build4u-demo-suite' ) );
		}

		$leads   = B4U_Demo_Store::all( 200 );
		$total   = B4U_Demo_Store::total();
		$picks   = B4U_Demo_Store::picks( 50 );
		$picked  = B4U_Demo_Store::picks_total();
		$export  = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_export' ), 'b4u_demo_export' );
		$float    = '1' === B4U_Demo_Plugin::opt( 'show_float' );
		$phone_on = '1' === B4U_Demo_Plugin::opt( 'require_phone' );
		$zoho_ok     = class_exists( 'B4U_Demo_Zoho' ) && B4U_Demo_Zoho::is_connected();
		$zoho_mode   = class_exists( 'B4U_Demo_Zoho' ) ? B4U_Demo_Zoho::mode() : 'none';
		$zoho_uri    = class_exists( 'B4U_Demo_Zoho' ) ? B4U_Demo_Zoho::redirect_uri() : '';
		$zoho_scope  = class_exists( 'B4U_Demo_Zoho' ) ? B4U_Demo_Zoho::scope() : '';
		$zoho_when   = (int) get_option( 'b4u_demo_zoho_connected_at', 0 );
		$zoho_err    = (string) get_option( 'b4u_demo_zoho_last_error', '' );
		$notice      = isset( $_GET['b4u_notice'] ) ? sanitize_key( wp_unslash( $_GET['b4u_notice'] ) ) : '';
		$notice_msg  = isset( $_GET['b4u_notice_msg'] ) ? sanitize_text_field( wp_unslash( urldecode( (string) $_GET['b4u_notice_msg'] ) ) ) : '';
		$cap_on    = class_exists( 'B4U_Demo_Recaptcha' ) && B4U_Demo_Recaptcha::enabled();
		$cap_ver   = class_exists( 'B4U_Demo_Recaptcha' ) ? B4U_Demo_Recaptcha::version() : 'v3';
		$cap_thr   = class_exists( 'B4U_Demo_Recaptcha' ) ? B4U_Demo_Recaptcha::threshold() : 0.5;
		$cap_err   = class_exists( 'B4U_Demo_Recaptcha' ) ? B4U_Demo_Recaptcha::last_error() : '';
		$cap_live  = class_exists( 'B4U_Demo_Recaptcha' ) && B4U_Demo_Recaptcha::on_server();
		$zoho_connect = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_connect' ), 'b4u_demo_zoho_connect' );
		$zoho_off     = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_disconnect' ), 'b4u_demo_zoho_disconnect' );
		$zoho_try     = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_test' ), 'b4u_demo_zoho_test' );
		$zoho_post    = admin_url( 'admin-post.php' );
		$mailtest = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_mailtest' ), 'b4u_demo_mailtest' );
		$site_host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$temp_site = ( false !== strpos( $site_host, 'hostingersite' ) || false !== strpos( $site_host, 'wpengine' )
			|| false !== strpos( $site_host, 'localhost' ) || false !== strpos( $site_host, '127.0.0.1' )
			|| false !== strpos( $site_host, '.test' ) || false !== strpos( $site_host, '.local' )
			|| (bool) preg_match( '/^\d{1,3}(\.\d{1,3}){3}$/', $site_host ) );
		$from_addr = B4U_Demo_Plugin::mail_from_preview();
		$from_host = (string) substr( (string) $from_addr, (int) strrpos( (string) $from_addr, '@' ) + 1 );
		$temp_from = false !== strpos( $from_host, 'hostingersite' ) || false !== strpos( $from_host, 'wpengine' ) || false !== strpos( $from_host, 'localhost' );
		$log      = get_option( 'b4u_demo_mail_log', array() );
		$log      = is_array( $log ) ? $log : array();
		$mail_flag = isset( $_GET['b4u_mail'] ) ? sanitize_key( wp_unslash( $_GET['b4u_mail'] ) ) : '';
		$mail_err  = isset( $_GET['b4u_mail_err'] ) ? sanitize_text_field( wp_unslash( $_GET['b4u_mail_err'] ) ) : '';
		$mail_to   = isset( $_GET['b4u_mail_to'] ) ? sanitize_text_field( wp_unslash( urldecode( (string) $_GET['b4u_mail_to'] ) ) ) : '';
		?>
		<div class="wrap" style="max-width:1100px">
			<h1 style="display:flex;align-items:center;gap:10px">
				<span class="dashicons dashicons-layout" style="font-size:26px;width:26px;height:26px;color:#0096c7"></span>
				Demo Suite
			</h1>
			<p style="color:#646970;max-width:720px">
				The floating button opens a short form, saves the lead here with a phone number, pushes it to Zoho CRM, and builds a long demo page from the visitor's industry. The preview carries its own colours, fonts and layout — it never inherits this theme.
			</p>

			<?php if ( defined( 'LSCWP_V' ) || class_exists( '\\LiteSpeed\\Core' ) ) : ?>
				<div class="notice notice-info inline" style="margin:14px 0 0;max-width:820px">
					<p>
						<strong>LiteSpeed Cache is active on this site.</strong>
						After every plugin update, cached pages keep pointing at the old files until you purge:
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=litespeed-toolbox' ) ); ?>">LiteSpeed Cache → Toolbox → Purge All</a>.
						This plugin's stylesheet and script are marked <code>data-no-optimize</code> / <code>data-no-defer</code> / <code>data-no-delay</code>, so LiteSpeed will not combine, move or delay them.
					</p>
				</div>
			<?php endif; ?>

			<h2 style="margin-top:24px">Settings</h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'b4u_demo_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_demo_from_email">From address</label></th>
						<td>
							<input type="email" class="regular-text" id="b4u_demo_from_email" name="b4u_demo_from_email"
								value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'from_email' ) ); ?>"
								placeholder="noreply@yourdomain.com" />
							<p class="description">
								Leave empty to use <code>noreply@</code> on your notification address's domain (currently <code><?php echo esc_html( $from_addr ); ?></code>).
								A temporary build host such as <code>*.hostingersite.com</code> is never used, because Gmail bins mail from a domain with no SPF record.
								Use a real mailbox on your own domain and add SPF/DKIM at your DNS provider.
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_button_label">Button label</label></th>
						<td>
							<input type="text" class="regular-text" id="b4u_demo_button_label" name="b4u_demo_button_label"
								value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'button_label' ) ); ?>" />
							<p class="description">Used by the floating button and by <code>[build4u_demo]</code> when no label is passed.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Floating button</th>
						<td>
							<input type="hidden" name="b4u_demo_show_float" value="0" />
							<label>
								<input type="checkbox" name="b4u_demo_show_float" value="1" <?php checked( $float ); ?> />
								Show the trigger on every page
							</label>
							<p class="description">Turn this off to place <code>[build4u_demo]</code> only where you want it.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Phone number</th>
						<td>
							<input type="hidden" name="b4u_demo_require_phone" value="0" />
							<label>
								<input type="checkbox" name="b4u_demo_require_phone" value="1" <?php checked( $phone_on ); ?> />
								Make the phone number required
							</label>
							<p class="description">
								The form always shows a phone field; this only decides whether a demo can be built without one.
								Numbers are stored as <code>+91</code>-style digits, which is the shape Zoho CRM expects.
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_headline">Dialog headline</label></th>
						<td><input type="text" class="large-text" id="b4u_demo_headline" name="b4u_demo_headline"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'headline' ) ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_subline">Dialog subline</label></th>
						<td><input type="text" class="large-text" id="b4u_demo_subline" name="b4u_demo_subline"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'subline' ) ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_notify_email">Notification email</label></th>
						<td>
							<input type="email" class="regular-text" id="b4u_demo_notify_email" name="b4u_demo_notify_email"
								value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'notify_email' ) ); ?>" />
							<p class="description">One mail per demo request. Leave the site admin address if you are unsure.</p>
						</td>
					</tr>
				</table>
				<?php submit_button( 'Save settings' ); ?>
			</form>

			<h2 style="margin-top:28px">Zoho CRM</h2>

			<?php if ( 'connected' === $notice ) : ?>
				<div class="notice notice-success is-dismissible"><p><strong>Zoho connected.</strong> The refresh token is stored on this server; new demo leads now go straight into the Leads module.<?php echo '' !== $notice_msg ? ' ' . esc_html( $notice_msg ) : ''; ?></p></div>
			<?php elseif ( 'disconnected' === $notice ) : ?>
				<div class="notice notice-warning is-dismissible"><p>Zoho disconnected and the stored token was removed.</p></div>
			<?php elseif ( 'state' === $notice ) : ?>
				<div class="notice notice-error"><p>The OAuth state check failed. Press <strong>Connect to Zoho</strong> again from this screen.</p></div>
			<?php elseif ( 'denied' === $notice ) : ?>
				<div class="notice notice-error"><p>Zoho did not return an authorisation code (access denied or redirect URI mismatch).<?php echo '' !== $notice_msg ? ' ' . esc_html( $notice_msg ) : ''; ?></p>
					<p>Most often the redirect URI in the API console is not byte-identical to the one above, or the Client ID belongs to a different data centre. Use <strong>Connect with a grant code</strong> below to skip the redirect entirely.</p></div>
			<?php elseif ( 'sent' === $notice ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( '' !== $notice_msg ? $notice_msg : 'Zoho accepted the test lead.' ); ?></p></div>
			<?php elseif ( 'error' === $notice ) : ?>
				<div class="notice notice-error"><p><strong>Zoho said no.</strong> <?php echo esc_html( '' !== $notice_msg ? $notice_msg : 'Unknown error.' ); ?></p></div>
			<?php endif; ?>

			<?php if ( '' !== $zoho_err ) : ?>
				<div class="notice notice-error"><p><strong>Last Zoho error:</strong> <?php echo esc_html( $zoho_err ); ?></p></div>
			<?php endif; ?>

			<p style="max-width:760px;color:#646970">
				Every stored lead is pushed to Zoho CRM the moment the form is submitted. Delivery now goes through <strong><?php echo esc_html( B4U_Demo_Zoho::mode_label() ); ?></strong>.
				A failed push never blocks the visitor: the lead is already saved below and can be pushed again from its row.
			</p>

			<form method="post" action="options.php" style="margin-top:18px">
				<?php settings_fields( B4U_Demo_Plugin::ZOHO_GROUP ); ?>

				<h2 style="margin-bottom:4px">1. Account</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_datacenter">Zoho data centre</label></th>
						<td>
							<?php $dc = B4U_Demo_Plugin::opt( 'zoho_datacenter' ); ?>
							<select name="b4u_demo_zoho_datacenter" id="b4u_demo_zoho_datacenter">
								<?php foreach ( B4U_Demo_Zoho::HOSTS as $code => $hosts ) : ?>
									<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $dc, $code ); ?>>
										<?php echo esc_html( '.' . $code . ' — ' . $hosts['crm'] ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="description">Where the CRM account lives. India accounts use <code>.in</code>.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_delivery">Send leads by</label></th>
						<td>
							<?php $delivery = B4U_Demo_Plugin::opt( 'zoho_delivery' ); ?>
							<select name="b4u_demo_zoho_delivery" id="b4u_demo_zoho_delivery">
								<option value="auto" <?php selected( $delivery, 'auto' ); ?>>Automatic (API → webhook → webform)</option>
								<option value="api" <?php selected( $delivery, 'api' ); ?>>Zoho CRM API (OAuth)</option>
								<option value="webhook" <?php selected( $delivery, 'webhook' ); ?>>Webhook only</option>
								<option value="webform" <?php selected( $delivery, 'webform' ); ?>>Web-to-Lead form only</option>
							</select>
							<p class="description">Automatic uses whichever method is configured, in that order.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">When the push happens</th>
						<td>
							<p class="description" style="max-width:700px">
								<strong>Three minutes after the visitor submits</strong> — never while they are waiting. The lead is saved immediately and the demo opens at once;
								a cron event (<code>b4u_demo_push_lead</code>) pushes it to Zoho <?php echo esc_html( (string) (int) B4U_Demo_Plugin::PUSH_DELAY ); ?> seconds later.
								Until then the lead row reads <em>queued</em>. If WP-Cron is disabled on this host, the first wp-admin page load after the delay pushes one queued lead,
								and every row in the lead table has its own <strong>Push</strong> button.
								Change the delay with the <code>b4u_demo_zoho_delay</code> filter (seconds, <code>0</code> = next cron run).
							</p>
						</td>
					</tr>
				</table>

				<h2 style="margin-bottom:4px">2. Zoho CRM API (OAuth)</h2>
				<p class="description" style="max-width:760px">
					Create a <strong>Server-based Application</strong> in the Zoho API console for this data centre, add the redirect URI below exactly as written, and copy the Client ID and Client Secret here. The secret and the refresh token stay in this database — the browser never sees them.
				</p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_client_id">Client ID</label></th>
						<td><input type="text" class="regular-text" id="b4u_demo_zoho_client_id" name="b4u_demo_zoho_client_id"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'zoho_client_id' ) ); ?>" placeholder="1000.XXXXXXXXXXXXXXXXXXXX" autocomplete="off" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_client_secret">Client Secret</label></th>
						<td>
							<input type="password" class="regular-text" id="b4u_demo_zoho_client_secret" name="b4u_demo_zoho_client_secret"
								value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'zoho_client_secret' ) ); ?>" autocomplete="new-password" />
							<p class="description">Stored server-side. Never localised to the page or the JS config.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Redirect URI</th>
						<td>
							<div style="display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap">
								<input type="text" readonly="readonly" id="b4u_demo_zoho_redirect_uri" class="large-text code"
									style="max-width:520px;background:#f6f7f7" value="<?php echo esc_attr( $zoho_uri ); ?>"
									onfocus="this.select();" />
								<button type="button" class="button" data-b4u-copy="<?php echo esc_attr( $zoho_uri ); ?>">Copy</button>
							</div>
							<p class="description" style="max-width:640px">
								Paste this into the Zoho API console (<strong>Server-based Application</strong>) as the authorised redirect URI, using the console's green <em>Add</em> button, then click <em>Update</em>.
								Zoho compares the two strings character for character: no trailing slash, keep <code>https://</code>, keep <code>?action=b4u_demo_zoho_callback</code>.
							</p>
							<?php if ( $temp_site ) : ?>
								<div class="notice notice-warning inline" style="margin:10px 0 0;max-width:680px">
									<p>
										<strong>This site runs on a temporary host: <code><?php echo esc_html( $site_host ); ?></code></strong><br />
										If your Zoho client was created for your real domain, its redirect URI does not match this one and Zoho answers
										<em>Invalid Redirect Uri</em> before the consent screen ever appears. Either add the URI above to that same client,
										or create the client while this host is live — and re-add the URI when you move to the real domain.
									</p>
								</div>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row">Status</th>
						<td>
							<?php if ( $zoho_ok ) : ?>
								<p style="margin:0 0 8px;color:#065f46"><strong>Connected.</strong>
									<?php if ( $zoho_when ) : ?>
										Token stored <?php echo esc_html( human_time_diff( $zoho_when, time() ) ); ?> ago.
									<?php endif; ?>
								</p>
								<a class="button" href="<?php echo esc_url( $zoho_off ); ?>">Disconnect</a>
								<a class="button" href="<?php echo esc_url( $zoho_try ); ?>">Send a test lead</a>
							<?php else : ?>
								<p style="margin:0 0 8px;color:#92400e">Not connected. Save the Client ID and Secret first, then connect.</p>
								<a class="button button-primary" href="<?php echo esc_url( $zoho_connect ); ?>">Connect to Zoho</a>
								<?php if ( '' !== B4U_Demo_Plugin::opt( 'zoho_webhook' ) || '' !== B4U_Demo_Plugin::opt( 'zoho_form_id' ) ) : ?>
									<a class="button" href="<?php echo esc_url( $zoho_try ); ?>">Send a test lead</a>
								<?php endif; ?>
							<?php endif; ?>
							<p class="description">Scope requested: <code><?php echo esc_html( $zoho_scope ); ?></code></p>
						</td>
					</tr>
				</table>

				<h2 style="margin-bottom:4px">3. Web-to-Lead form (fallback)</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_org_id">Org ID (xnQsjsdp)</label></th>
						<td><input type="text" class="regular-text" id="b4u_demo_zoho_org_id" name="b4u_demo_zoho_org_id"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'zoho_org_id' ) ); ?>" placeholder="60012345678" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_form_id">Form ID (xmIwtLD)</label></th>
						<td><input type="text" class="regular-text" id="b4u_demo_zoho_form_id" name="b4u_demo_zoho_form_id"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'zoho_form_id' ) ); ?>" placeholder="98a3b8cd92ef…" />
							<p class="description">Developer Space → Webforms → module Leads → copy both hidden values from the embed code.</p>
						</td>
					</tr>
				</table>

				<h2 style="margin-bottom:4px">4. Webhook (optional)</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_demo_zoho_webhook">Webhook URL</label></th>
						<td><input type="url" class="large-text" id="b4u_demo_zoho_webhook" name="b4u_demo_zoho_webhook"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'zoho_webhook' ) ); ?>" placeholder="https://flow.zoho.in/…" />
							<p class="description">Zoho Flow or Zapier incoming webhook. JSON body with the same field names as the API map.</p>
						</td>
					</tr>
				</table>

				<?php submit_button( 'Save connection settings' ); ?>
			</form>

			<h2 style="margin:24px 0 4px">Trouble connecting?</h2>
			<p class="description" style="max-width:680px">
				The consent screen only appears when the redirect URI above is registered on the <em>same</em> client and the <em>same</em> data centre
				as the Client ID. If Zoho shows <em>Invalid Redirect Uri</em> or <em>invalid url</em>, skip OAuth and use a grant code instead — it needs no redirect URI at all:
			</p>
			<ol style="max-width:680px;color:#646970;font-size:13px;margin:0 0 10px 18px">
				<li>Open <a href="https://api-console.zoho.<?php echo esc_html( B4U_Demo_Zoho::dc() ); ?>" target="_blank" rel="noopener noreferrer">the Zoho API console</a> → your client → <strong>Self Client</strong> tab.</li>
				<li>Scope: <code><?php echo esc_html( $zoho_scope ); ?></code>, time duration <strong>10 minutes</strong> → <em>Generate Code</em>.</li>
				<li>Paste the code below within the 10 minutes and submit — it works once.</li>
			</ol>
			<form method="post" action="<?php echo esc_url( $zoho_post ); ?>" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
				<input type="hidden" name="action" value="b4u_demo_zoho_code" />
				<?php wp_nonce_field( 'b4u_demo_zoho_code' ); ?>
				<input type="text" class="large-text code" style="max-width:420px" name="code" id="b4u_demo_zoho_code"
					placeholder="1000.abc123…" autocomplete="off" />
				<button type="submit" class="button">Connect with a grant code</button>
			</form>

			<h2 style="margin-top:28px">Field mapping</h2>
			<form method="post" action="options.php" style="margin-top:18px">
				<?php settings_fields( B4U_Demo_Plugin::MAP_GROUP ); ?>
				<p class="description" style="max-width:780px;margin-bottom:12px">
					<strong>Only the contact rows go to Zoho</strong> — first name, last name, email, phone and company. Industry, city, focus, the template/layout code, lead source and the free-text description stay in this database (turn them back on with the <code>b4u_demo_zoho_send_template_details</code> filter).<br />
					Left column is what the demo produces. <strong>API field</strong> is the Zoho CRM field API name (Setup → Modules and Fields → Leads → hover a field → API name) — used by the OAuth API and the webhook. <strong>Webform field</strong> is the input name inside the Web-to-Lead embed code. Leave a row empty to stop sending that value.
				</p>
				<table class="widefat striped" style="max-width:900px">
					<thead>
						<tr>
							<th style="width:22%">Demo value</th>
							<th style="width:34%">API field (Zoho CRM)</th>
							<th style="width:34%">Webform input name</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$map_api = B4U_Demo_Zoho::map( 'api' );
						$map_wf  = B4U_Demo_Zoho::map( 'webform' );
						foreach ( self::fields() as $key => $meta ) :
							?>
							<tr>
								<td>
									<strong><?php echo esc_html( $meta['label'] ); ?></strong><br />
									<span style="color:#646970;font-size:12px"><?php echo esc_html( $meta['hint'] ); ?></span>
								</td>
								<td>
									<input type="text" class="regular-text" style="width:100%"
										name="b4u_demo_map_api[<?php echo esc_attr( $key ); ?>]"
										value="<?php echo esc_attr( isset( $map_api[ $key ] ) ? $map_api[ $key ] : '' ); ?>"
										placeholder="<?php echo esc_attr( B4U_Demo_Zoho::DEFAULT_API_MAP[ $key ] ); ?>" />
								</td>
								<td>
									<input type="text" class="regular-text" style="width:100%"
										name="b4u_demo_map_webform[<?php echo esc_attr( $key ); ?>]"
										value="<?php echo esc_attr( isset( $map_wf[ $key ] ) ? $map_wf[ $key ] : '' ); ?>"
										placeholder="<?php echo esc_attr( B4U_Demo_Zoho::DEFAULT_WEBFORM_MAP[ $key ] ); ?>" />
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p class="description" style="max-width:780px">
					Zoho rejects a lead without <code>Last_Name</code>, so that row must stay filled in. The API map is also what the webhook sends, so one mapping covers both paths.
				</p>
				<?php submit_button( 'Save field mapping' ); ?>
			</form>

			<h2 style="margin-top:28px">reCAPTCHA</h2>
			<p style="max-width:760px;color:#646970;margin-top:4px">
				Stops bots from filling the demo form. Only the public site key reaches the browser; the secret is used for one server-side check.
				<?php if ( $cap_on && ! $cap_live ) : ?>
					<strong>Switched on but the secret is empty, so submissions are not being verified yet.</strong>
				<?php endif; ?>
			</p>
			<form method="post" action="options.php" style="margin-top:14px">
				<?php settings_fields( B4U_Demo_Plugin::CAPTCHA_GROUP ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Enable reCAPTCHA</th>
						<td>
							<input type="hidden" name="b4u_demo_captcha_enabled" value="0" />
							<label>
								<input type="checkbox" name="b4u_demo_captcha_enabled" value="1" <?php checked( $cap_on ); ?> />
								Verify every demo submission with Google
							</label>
							<p class="description">The hidden field lets "off" be saved; without it WordPress would keep the old value.</p>
							<p class="description">A visitor is never turned away by our own problem: if Google cannot be reached, the demo is still built.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_captcha_version">Version</label></th>
						<td>
							<select name="b4u_demo_captcha_version" id="b4u_demo_captcha_version">
								<option value="v3" <?php selected( $cap_ver, 'v3' ); ?>>v3 — invisible, score based</option>
								<option value="v2" <?php selected( $cap_ver, 'v2' ); ?>>v2 — "I'm not a robot" checkbox</option>
							</select>
							<p class="description">v3 shows no checkbox at all and grades the submit in the background. v2 shows one checkbox above the button.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_captcha_site_key">Site key</label></th>
						<td><input type="text" class="regular-text" id="b4u_demo_captcha_site_key" name="b4u_demo_captcha_site_key"
							value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'captcha_site_key' ) ); ?>" placeholder="6Lc…" autocomplete="off" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_captcha_secret">Secret key</label></th>
						<td>
							<input type="password" class="regular-text" id="b4u_demo_captcha_secret" name="b4u_demo_captcha_secret"
								value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'captcha_secret' ) ); ?>" autocomplete="new-password" />
							<p class="description">Stored server-side. Never localised to the page or to the JS config.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_demo_captcha_threshold">v3 minimum score</label></th>
						<td>
							<input type="number" step="0.1" min="0.1" max="0.9" class="small-text" id="b4u_demo_captcha_threshold" name="b4u_demo_captcha_threshold"
								value="<?php echo esc_attr( (string) $cap_thr ); ?>" />
							<p class="description">0.5 is Google's default. Raise it if you get spam, lower it if real leads are being blocked.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Getting keys</th>
						<td>
							<p class="description">Create a site at <code>google.com/recaptcha/admin</code>. v2 needs a <em>v2</em> key pair — a v3 key will not render the checkbox. Add your domain to the allowed list, or the widget will not load.</p>
						</td>
					</tr>
				</table>

				<?php if ( '' !== $cap_err ) : ?>
					<div class="notice notice-warning inline"><p><strong>Last reCAPTCHA note:</strong> <?php echo esc_html( $cap_err ); ?></p></div>
				<?php endif; ?>

				<?php submit_button( 'Save reCAPTCHA settings' ); ?>
			</form>

			<hr />

			<h2 style="display:flex;align-items:center;gap:12px">
				Captured leads
				<span style="font-size:13px;font-weight:400;color:#646970"><?php echo esc_html( (string) $total ); ?> total</span>
				<a class="button" href="<?php echo esc_url( $export ); ?>" style="margin-left:auto">Export CSV</a>
			</h2>

			<table class="widefat fixed striped" style="margin-top:12px">
				<thead>
					<tr>
						<th style="width:60px">ID</th>
						<th>Name</th>
						<th>Email</th>
						<th style="width:140px">Phone</th>
						<th>Company</th>
						<th style="width:110px">City</th>
						<th style="width:130px">Industry</th>
						<th style="width:120px">Zoho</th>
						<th style="width:170px">When</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $leads ) ) : ?>
						<tr><td colspan="10">No demo requests yet. The table appears once the first visitor submits the form.</td></tr>
					<?php else : ?>
						<?php foreach ( $leads as $lead ) : ?>
							<?php
							$lead_phone  = isset( $lead->phone ) ? (string) $lead->phone : '';
							$zoho_state  = isset( $lead->zoho_status ) ? (string) $lead->zoho_status : '';
							$zoho_ref    = isset( $lead->zoho_ref ) ? (string) $lead->zoho_ref : '';
							$zoho_reason = isset( $lead->zoho_error ) ? (string) $lead->zoho_error : '';
							$retry       = wp_nonce_url(
								admin_url( 'admin-post.php?action=b4u_demo_zoho_push&id=' . (int) $lead->id ),
								'b4u_demo_zoho_push'
							);
							?>
							<tr>
								<td><?php echo esc_html( (string) $lead->id ); ?></td>
								<td><strong><?php echo esc_html( $lead->name ); ?></strong></td>
								<td><a href="mailto:<?php echo esc_attr( $lead->email ); ?>"><?php echo esc_html( $lead->email ); ?></a></td>
								<td>
									<?php if ( '' !== $lead_phone ) : ?>
										<a href="tel:<?php echo esc_attr( $lead_phone ); ?>"><?php echo esc_html( $lead_phone ); ?></a>
									<?php else : ?>
										<span style="color:#8c8f94">—</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( $lead->company ); ?></td>
								<td><?php echo esc_html( isset( $lead->city ) ? (string) $lead->city : '' ); ?></td>
								<td><?php echo esc_html( $lead->industry ); ?></td>
								<td>
									<?php if ( 'sent' === $zoho_state ) : ?>
										<span style="color:#1a7f37">sent</span>
										<?php if ( '' !== $zoho_ref ) : ?>
											<br /><code style="font-size:11px"><?php echo esc_html( $zoho_ref ); ?></code>
										<?php endif; ?>
									<?php elseif ( 'failed' === $zoho_state ) : ?>
										<span style="color:#b32d2e">failed</span>
										<?php if ( '' !== $zoho_reason ) : ?>
											<br /><span class="description" style="font-size:11px"><?php echo esc_html( $zoho_reason ); ?></span>
										<?php endif; ?>
										<br /><a href="<?php echo esc_url( $retry ); ?>" style="font-size:11px">Push again</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $retry ); ?>" style="font-size:11px">Push to Zoho</a>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( $lead->created_at ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<p class="description" style="margin-top:10px">Showing the latest 200. The CSV export includes up to 5,000 rows.</p>

			<h2 id="b4u-demo-picks" style="margin-top:28px;display:flex;align-items:center;gap:10px">
				Selected templates
				<span style="font-size:13px;font-weight:400;color:#646970"><?php echo esc_html( (string) $picked ); ?> total</span>
			</h2>
			<p class="description" style="max-width:760px;margin-top:4px">
				Every time a visitor presses <strong>Select this template</strong> in the preview, the page they were looking at is stored here as a full HTML snapshot, next to their lead details.
			</p>

			<table class="widefat fixed striped" style="margin-top:12px">
				<thead>
					<tr>
						<th style="width:60px">ID</th>
						<th>Who</th>
						<th>Company</th>
						<th style="width:120px">City</th>
						<th style="width:150px">Industry</th>
						<th style="width:140px">Template</th>
						<th style="width:170px">When</th>
						<th style="width:110px">Snapshot</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $picks ) ) : ?>
						<tr><td colspan="8">No template picked yet. The snapshot lands here the first time a visitor presses the select button.</td></tr>
					<?php else : ?>
						<?php
						foreach ( $picks as $pick ) :
							$view = wp_nonce_url(
								admin_url( 'admin-post.php?action=b4u_demo_snapshot&id=' . (int) $pick->id ),
								'b4u_demo_snapshot'
							);
							?>
							<tr>
								<td><?php echo esc_html( (string) $pick->id ); ?></td>
								<td>
									<strong><?php echo esc_html( isset( $pick->name ) ? (string) $pick->name : '' ); ?></strong>
									<?php if ( ! empty( $pick->email ) ) : ?>
										<br /><a href="mailto:<?php echo esc_attr( $pick->email ); ?>"><?php echo esc_html( $pick->email ); ?></a>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( isset( $pick->company ) ? (string) $pick->company : '' ); ?></td>
								<td><?php echo esc_html( isset( $pick->city ) ? (string) $pick->city : '' ); ?></td>
								<td><?php echo esc_html( isset( $pick->industry ) ? (string) $pick->industry : '' ); ?></td>
								<td><code><?php echo esc_html( ! empty( $pick->template_id ) ? (string) $pick->template_id : ( isset( $pick->layout_hash ) ? (string) $pick->layout_hash : '' ) ); ?></code></td>
								<td><?php echo esc_html( isset( $pick->created_at ) ? (string) $pick->created_at : '' ); ?></td>
								<td><a class="button button-small" href="<?php echo esc_url( $view ); ?>" target="_blank" rel="noopener">View page</a></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>


			<h2 style="margin-top:28px">Email delivery</h2>
			<?php if ( 'ok' === $mail_flag ) : ?>
				<div class="notice notice-success inline" style="margin:8px 0 0"><p><strong>Test message accepted.</strong> Check <code><?php echo esc_html( $mail_to ); ?></code> — including the spam folder. If it never arrives, the host is dropping mail after WordPress hands it over — set a real mailbox on your domain with your host, or send notifications to an address on the same domain.</p></div>
			<?php elseif ( 'fail' === $mail_flag ) : ?>
				<div class="notice notice-error inline" style="margin:8px 0 0"><p><strong>Test message failed.</strong> <?php echo esc_html( '' !== $mail_err ? $mail_err : 'WordPress could not hand the message to the server.' ); ?></p></div>
			<?php endif; ?>
			<p style="max-width:760px;color:#646970;margin-top:4px">
				Lead notifications go out with <code>wp_mail()</code> as <code><?php echo esc_html( $from_addr ); ?></code>, with <code>Reply-To</code> set to your notification address.
				If one does not arrive, this panel shows why the last attempt failed. Mail is a convenience here — the lead is stored and sent to Zoho before any message is attempted.
			</p>
			<?php if ( $temp_from ) : ?>
				<div class="notice notice-warning inline" style="margin:10px 0 0">
					<p>
						<strong>This site is still on a temporary host.</strong> Mail is going out from <code><?php echo esc_html( $from_host ); ?></code>, which has no SPF record — Gmail and Outlook routinely bin it while a test to your own mailbox still looks fine.
						Set a <strong>From address</strong> on your real domain above — the preview host has no SPF record, so Gmail and Outlook bin its mail while a test to your own mailbox still looks fine.
						This only affects the notification email; every lead is already stored and sent to Zoho regardless.
					</p>
				</div>
			<?php endif; ?>
			<table class="widefat fixed striped" style="margin-top:10px">
				<thead>
					<tr>
						<th style="width:170px">When</th>
						<th>To</th>
						<th style="width:100px">Kind</th>
						<th style="width:110px">Result</th>
						<th>Error</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $log ) ) : ?>
						<tr><td colspan="5">No mail sent yet. Press the test button below to check the site's mail path.</td></tr>
					<?php else : ?>
						<?php foreach ( $log as $entry ) : ?>
							<tr>
								<td><?php echo esc_html( isset( $entry['at'] ) ? (string) $entry['at'] : '' ); ?></td>
								<td><?php echo esc_html( isset( $entry['to'] ) ? (string) $entry['to'] : '' ); ?></td>
								<td><?php echo esc_html( isset( $entry['context'] ) ? (string) $entry['context'] : '' ); ?></td>
								<td>
									<?php if ( ! empty( $entry['ok'] ) ) : ?>
										<span style="color:#1a7f37">handed over</span>
									<?php else : ?>
										<span style="color:#b32d2e">failed</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( isset( $entry['error'] ) ? (string) $entry['error'] : '' ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
				<input type="hidden" name="action" value="b4u_demo_mailtest" />
				<?php wp_nonce_field( 'b4u_demo_mailtest' ); ?>
				<input type="email" class="regular-text" name="to" value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'notify_email' ) ); ?>" placeholder="you@gmail.com" />
				<button type="submit" class="button button-primary">Send a test email</button>
				<span class="description">Try a Gmail or Outlook address too — that is what your visitors use.</span>
			</form>
			<p class="description" style="max-width:760px">
				If the log says <em>handed over</em> but nothing arrives, WordPress did its part: the host or the receiving mailbox dropped it. That is a hosting matter, not a plugin one.
				A mail failure never blocks a visitor: the lead is saved and pushed to Zoho first, so a broken mailbox costs you only the notification.
			</p>

			<hr />
			<h2>Demo health check</h2>
			<p style="max-width:760px;color:#646970">
				If the button does nothing, or the preview stays empty, run this before anything else and keep the text it prints. It reports the two asset files, the REST routes, the tables, the cron event and every cache plugin on the site — the five things that decide whether a demo can open. The page itself also says so: a red strip appears if <code>demo.js</code> never starts.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" target="_blank">
				<input type="hidden" name="action" value="b4u_demo_selftest" />
				<?php wp_nonce_field( 'b4u_demo_selftest' ); ?>
				<button type="submit" class="button">Run the health check</button>
				<span class="description">Opens in a new tab. It changes nothing.</span>
			</form>

			<hr />
			<h2>How the demo varies</h2>
			<p style="max-width:720px;color:#646970">
				Eighteen palettes × seven type treatments × three corner shapes × three header arrangements × three navs = 3,402 style combinations, and 1,399,680 structural layouts on top of that, so no two leads ever see the same page. The store hands out the first combination nobody has received, then the least-used one, so no two leads see the same design. Palette varies fastest, so consecutive demos never repeat a colour. The demo carries its own colours and fonts — it never inherits the site theme.
			</p>
			<p><code>[build4u_demo]</code> places an extra trigger wherever you need one. <code>[build4u_demo label="Try a demo"]</code> overrides the label.</p>
		</div>
		<script>
			( function () {
				var buttons = document.querySelectorAll( '[data-b4u-copy]' );
				Array.prototype.forEach.call( buttons, function ( button ) {
					button.addEventListener( 'click', function () {
						var value = button.getAttribute( 'data-b4u-copy' ) || '';
						var label = button.textContent;
						var done  = function () {
							button.textContent = 'Copied';
							window.setTimeout( function () { button.textContent = label; }, 1500 );
						};
						var fallback = function () { window.prompt( 'Copy this value:', value ); };
						if ( navigator.clipboard && navigator.clipboard.writeText ) {
							navigator.clipboard.writeText( value ).then( done, fallback );
						} else {
							fallback();
						}
					} );
				} );
			}() );
		</script>
		<?php
	}
}
