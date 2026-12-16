<?php
/**
 * Demo Studio admin screen: settings and captured leads.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin UI.
 */
final class B4U_Demo_Admin {

	/**
	 * Zoho CRM hand-off and reCAPTCHA settings.
	 *
	 * Kept in its own form (its own option group) so saving the demo copy never
	 * wipes the credentials, and the other way round.
	 */
	public static function integrations() {
		$zoho    = class_exists( 'B4U_Demo_Zoho' );
		$captcha = class_exists( 'B4U_Demo_Recaptcha' );
		$mode    = $zoho ? B4U_Demo_Zoho::mode() : 'none';
		$map     = $zoho ? B4U_Demo_Zoho::map( 'api' ) : array();
		$labels  = array(
			'first_name'  => 'First name',
			'last_name'   => 'Last name',
			'email'       => 'Email',
			'phone'       => 'Phone',
			'company'     => 'Company',
			'lead_source' => 'Lead source',
			'industry'    => 'Industry',
		);
		$last_zoho    = (string) get_option( 'b4u_demo_zoho_last_error', '' );
		$last_note    = (string) get_option( 'b4u_demo_zoho_last_note', '' );
		$last_captcha = (string) get_option( 'b4u_demo_captcha_last_error', '' );
		?>
		<h2 style="margin-top:28px;display:flex;align-items:center;gap:10px">
			<span class="dashicons dashicons-cloud" style="font-size:22px;width:22px;height:22px;color:#0096c7"></span>
			Zoho CRM &amp; reCAPTCHA
		</h2>

		<p style="max-width:760px;color:#646970">
			Every demo request stays in the leads table exactly as before. On top of that, a
			background job hands <strong>only the contact details</strong> — first name, last
			name, email, phone and company — to Zoho. Industry, city, what the visitor does,
			the layout code and the demo itself never leave this site.
		</p>

		<table class="widefat striped" style="max-width:760px;margin:10px 0 18px">
			<tbody>
				<tr>
					<td style="width:190px"><strong>Delivery</strong></td>
					<td>
						<?php echo esc_html( $zoho ? B4U_Demo_Zoho::mode_label() : 'Zoho class missing' ); ?>
						<?php if ( 'none' === $mode ) : ?>
							<span style="color:#b32d2e"> — not configured yet, leads stay local</span>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>OAuth</strong></td>
					<td>
						<?php if ( ! $zoho ) : ?>
							—
						<?php elseif ( ! B4U_Demo_Zoho::has_client() ) : ?>
							Add a Client ID and Client Secret, then press Connect.
						<?php elseif ( B4U_Demo_Zoho::is_connected() ) : ?>
							<span style="color:#007017">Connected</span>
							<?php $at = (int) get_option( 'b4u_demo_zoho_connected_at', 0 ); ?>
							<?php if ( $at ) : ?>
								<span style="color:#646970">since <?php echo esc_html( gmdate( 'd M Y H:i', $at ) ); ?> UTC</span>
							<?php endif; ?>
						<?php else : ?>
							Client saved, not connected yet.
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<td><strong>Redirect URI</strong></td>
					<td>
						<code style="user-select:all"><?php echo esc_html( $zoho ? B4U_Demo_Zoho::redirect_uri() : '' ); ?></code>
						<?php if ( $zoho && ! B4U_Demo_Zoho::redirect_is_local() ) : ?>
							<p class="description" style="color:#b32d2e;margin-top:4px">
								This URL points at another host, so Zoho's redirect will never come back here. Clear the override below unless that host really runs this site.
							</p>
						<?php endif; ?>
						<p class="description" style="margin-top:4px">
							Paste this into the Zoho API console, character for character — <strong>both</strong> in the consent request and in the console's “Authorized Redirect URIs”.
							Site: <code><?php echo esc_html( home_url() ); ?></code>
						</p>
					</td>
				</tr>
				<tr>
					<td><strong>Callback entry point</strong></td>
					<td>
						<?php if ( $zoho ) : ?>
							<code><?php echo esc_html( 'admin' === B4U_Demo_Zoho::redirect_mode() ? 'Demo Studio page (admin.php)' : 'admin-post.php' ); ?></code>
							<p class="description" style="margin-top:2px">Switch this if your host answers <code>admin-post.php</code> with 403 / a blank page.</p>
						<?php endif; ?>
					</td>
				</tr>
				<?php if ( '' !== $last_zoho ) : ?>
					<tr><td><strong>Last Zoho error</strong></td><td style="color:#b32d2e"><?php echo esc_html( $last_zoho ); ?></td></tr>
				<?php endif; ?>
				<?php if ( '' !== $last_note ) : ?>
					<tr><td><strong>Last Zoho note</strong></td><td><?php echo esc_html( $last_note ); ?></td></tr>
				<?php endif; ?>
				<?php if ( '' !== $last_captcha ) : ?>
					<tr><td><strong>Last reCAPTCHA note</strong></td><td style="color:#b32d2e"><?php echo esc_html( $last_captcha ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>

		<form method="post" action="options.php">
			<?php settings_fields( 'b4u_demo_integrations' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_datacenter">Zoho data centre</label></th>
					<td>
						<select id="b4u_demo_zoho_datacenter" name="b4u_demo_zoho_datacenter">
							<?php foreach ( array( 'in' => 'India (zoho.in)', 'com' => 'United States (zoho.com)', 'eu' => 'Europe (zoho.eu)', 'com.au' => 'Australia (zoho.com.au)', 'jp' => 'Japan (zoho.jp)' ) as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( (string) get_option( 'b4u_demo_zoho_datacenter', 'in' ), $code ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_delivery">How to send</label></th>
					<td>
						<select id="b4u_demo_zoho_delivery" name="b4u_demo_zoho_delivery">
							<?php
							$delivery = (string) get_option( 'b4u_demo_zoho_delivery', 'auto' );
							$options  = array(
								'auto'    => 'Automatic (API if connected, then webhook, then webform)',
								'api'     => 'CRM API (needs Connect)',
								'webhook' => 'Webhook / Zoho Flow',
								'webform' => 'Web-to-Lead form (Org ID + Form ID)',
							);
							foreach ( $options as $value => $label ) :
								?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $delivery, $value ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_client_id">Client ID</label></th>
					<td><input type="text" class="regular-text" id="b4u_demo_zoho_client_id" name="b4u_demo_zoho_client_id" value="<?php echo esc_attr( (string) get_option( 'b4u_demo_zoho_client_id', '' ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_client_secret">Client secret</label></th>
					<td>
						<input type="password" class="regular-text" id="b4u_demo_zoho_client_secret" name="b4u_demo_zoho_client_secret" value="" autocomplete="new-password" placeholder="<?php echo '' !== (string) get_option( 'b4u_demo_zoho_client_secret', '' ) ? 'Saved — leave empty to keep it' : 'Paste the secret'; ?>" />
						<p class="description">Stored on the server only. It never travels back to the browser.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Callback URL</th>
					<td>
						<?php $rmode = (string) get_option( 'b4u_demo_zoho_redirect_mode', 'admin-post' ); ?>
						<label style="display:block;margin-bottom:6px">
							<input type="radio" name="b4u_demo_zoho_redirect_mode" value="admin-post" <?php checked( $rmode, 'admin-post' ); ?> />
							<code>admin-post.php?action=b4u_demo_zoho_callback</code> — default, works almost everywhere
						</label>
						<label style="display:block">
							<input type="radio" name="b4u_demo_zoho_redirect_mode" value="admin" <?php checked( $rmode, 'admin' ); ?> />
							<code>admin.php?page=build4u-demo&amp;b4u_demo_zoho=callback</code> — use this if your host blocks admin-post.php
						</label>
						<p style="margin:12px 0 4px"><label for="b4u_demo_zoho_redirect_uri"><strong>Override (advanced)</strong></label></p>
						<input type="url" class="regular-text" id="b4u_demo_zoho_redirect_uri" name="b4u_demo_zoho_redirect_uri"
							value="<?php echo esc_attr( (string) get_option( 'b4u_demo_zoho_redirect_uri', '' ) ); ?>"
							placeholder="<?php echo esc_attr( B4U_Demo_Zoho::redirect_uri() ); ?>" />
						<p class="description">
							Whatever is in the Zoho console wins. Paste the exact URI from there into this box and the plugin uses that string for the consent
							request and for the token exchange, so the two always match. Leave it empty to use the option above.
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_webhook">Webhook URL</label></th>
					<td><input type="url" class="regular-text" id="b4u_demo_zoho_webhook" name="b4u_demo_zoho_webhook" value="<?php echo esc_attr( (string) get_option( 'b4u_demo_zoho_webhook', '' ) ); ?>" placeholder="https://flow.zoho.in/…" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_org_id">Web-to-Lead Org ID</label></th>
					<td><input type="text" class="regular-text" id="b4u_demo_zoho_org_id" name="b4u_demo_zoho_org_id" value="<?php echo esc_attr( (string) get_option( 'b4u_demo_zoho_org_id', '' ) ); ?>" placeholder="xnQsjsdp value" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_zoho_form_id">Web-to-Lead Form ID</label></th>
					<td><input type="text" class="regular-text" id="b4u_demo_zoho_form_id" name="b4u_demo_zoho_form_id" value="<?php echo esc_attr( (string) get_option( 'b4u_demo_zoho_form_id', '' ) ); ?>" placeholder="xmIwtLD value" /></td>
				</tr>
				<tr>
					<th scope="row">Field mapping</th>
					<td>
						<table class="widefat striped" style="max-width:520px">
							<thead>
								<tr><th style="width:140px">Demo form field</th><th>Zoho API name</th></tr>
							</thead>
							<tbody>
								<?php foreach ( $labels as $key => $label ) : ?>
									<tr>
										<td><?php echo esc_html( $label ); ?></td>
										<td>
											<input type="text" class="regular-text" name="b4u_demo_map_api[<?php echo esc_attr( $key ); ?>]"
												value="<?php echo esc_attr( isset( $map[ $key ] ) ? $map[ $key ] : '' ); ?>"
												placeholder="<?php echo esc_attr( isset( B4U_Demo_Zoho::DEFAULT_API_MAP[ $key ] ) ? B4U_Demo_Zoho::DEFAULT_API_MAP[ $key ] : '' ); ?>" />
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
						<p class="description">Only these fields are ever sent. Leave a box empty to skip that field. The industry goes to Zoho's <code>Industry</code> picklist as a short label ("Manufacturing", "Finance &amp; CA"). If your picklist has no such value, the lead is re-sent with the label in <code>Description</code> instead — it is never dropped. Point the box at <code>Description</code> to always use that.</p>
						<p style="margin:12px 0 4px"><label for="b4u_demo_zoho_lead_source"><strong>Lead source value</strong></label></p>
						<input type="text" class="regular-text" id="b4u_demo_zoho_lead_source" name="b4u_demo_zoho_lead_source"
							value="<?php echo esc_attr( '' !== (string) get_option( 'b4u_demo_zoho_lead_source', '' ) ? (string) get_option( 'b4u_demo_zoho_lead_source', '' ) : B4U_Demo_Zoho::DEFAULT_LEAD_SOURCE ); ?>" />
						<p class="description">A fixed label, not visitor input — this is what every demo lead is tagged with in Zoho.</p>
					</td>
				</tr>
			</table>

			<h3 style="margin:22px 0 6px">reCAPTCHA</h3>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">On the demo form</th>
					<td>
						<input type="hidden" name="b4u_demo_captcha_enabled" value="0" />
						<label>
							<input type="checkbox" name="b4u_demo_captcha_enabled" value="1" <?php checked( '1', (string) get_option( 'b4u_demo_captcha_enabled', '0' ) ); ?> />
							Require a reCAPTCHA check before a lead is saved
						</label>
						<p class="description">Needs both keys. Without the secret the form keeps working rather than blocking every visitor.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_captcha_version">Version</label></th>
					<td>
						<select id="b4u_demo_captcha_version" name="b4u_demo_captcha_version">
							<option value="v3" <?php selected( 'v2' !== (string) get_option( 'b4u_demo_captcha_version', 'v3' ) ); ?>>v3 — invisible score</option>
							<option value="v2" <?php selected( 'v2' === (string) get_option( 'b4u_demo_captcha_version', 'v3' ) ); ?>>v2 — “I'm not a robot” checkbox</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_captcha_site_key">Site key</label></th>
					<td><input type="text" class="regular-text" id="b4u_demo_captcha_site_key" name="b4u_demo_captcha_site_key" value="<?php echo esc_attr( (string) get_option( 'b4u_demo_captcha_site_key', '' ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_captcha_secret">Secret key</label></th>
					<td>
						<input type="password" class="regular-text" id="b4u_demo_captcha_secret" name="b4u_demo_captcha_secret" value="" autocomplete="new-password" placeholder="<?php echo '' !== (string) get_option( 'b4u_demo_captcha_secret', '' ) ? 'Saved — leave empty to keep it' : 'Paste the secret'; ?>" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u_demo_captcha_threshold">v3 score floor</label></th>
					<td>
						<input type="number" step="0.1" min="0.1" max="1" class="small-text" id="b4u_demo_captcha_threshold" name="b4u_demo_captcha_threshold" value="<?php echo esc_attr( '' !== (string) get_option( 'b4u_demo_captcha_threshold', '' ) ? (string) get_option( 'b4u_demo_captcha_threshold', '' ) : '0.5' ); ?>" />
						<p class="description">0.5 is a sensible start. Lower it if real visitors are being asked to retry.</p>
					</td>
				</tr>
			</table>

			<?php submit_button( 'Save integrations' ); ?>
		</form>

		<?php if ( $zoho ) : ?>
			<?php
			$connect    = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_connect' ), 'b4u_demo_zoho_connect' );
			$disconnect = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_disconnect' ), 'b4u_demo_zoho_disconnect' );
			$test       = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_test' ), 'b4u_demo_zoho_test' );
			?>
			<p style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">
				<?php if ( B4U_Demo_Zoho::has_client() && ! B4U_Demo_Zoho::is_connected() ) : ?>
					<a class="button button-primary" href="<?php echo esc_url( $connect ); ?>">Connect Zoho</a>
				<?php endif; ?>
				<a class="button" href="<?php echo esc_url( $test ); ?>" <?php disabled( 'none' === $mode ); ?>>Send a test contact</a>
				<?php if ( B4U_Demo_Zoho::is_connected() ) : ?>
					<a class="button" href="<?php echo esc_url( $disconnect ); ?>">Disconnect</a>
				<?php endif; ?>
			</p>
			<p class="description" style="max-width:760px">
				The hand-off runs in the background, right after the lead is stored: the visitor gets the demo without waiting for Zoho.
				Each lead's result is shown in the leads table, where a failed one can be pushed again.
			</p>

			<?php if ( B4U_Demo_Zoho::has_client() && ! B4U_Demo_Zoho::is_connected() ) : ?>
				<h3 style="margin:22px 0 6px">Connect with a code</h3>
				<p class="description" style="max-width:760px;margin-top:0">
					If pressing <strong>Connect Zoho</strong> lands on an error page, or the browser never comes back, open the connect URL anyway, approve
					the app, then copy the address of the page Zoho sends you to and paste it here. It contains the <code>code</code>.
				</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:8px">
					<input type="hidden" name="action" value="b4u_demo_zoho_code" />
					<?php wp_nonce_field( 'b4u_demo_zoho_code' ); ?>
					<input type="text" class="large-text" name="b4u_demo_code" placeholder="https://…/wp-admin/admin-post.php?action=b4u_demo_zoho_callback&amp;code=1000.xxxxx" />
					<p><button type="submit" class="button">Finish connection with this code</button></p>
				</form>
			<?php endif; ?>
		<?php endif; ?>
		<?php
	}

	/**
	 * Render the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'build4u-demo' ) );
		}

		$leads   = B4U_Demo_Store::all( 200 );
		$total   = B4U_Demo_Store::total();
		$picks   = B4U_Demo_Store::picks( 50 );
		$picked  = B4U_Demo_Store::picks_total();
		$export  = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_export' ), 'b4u_demo_export' );
		$float   = '1' === B4U_Demo_Plugin::opt( 'show_float' );
		?>
		<div class="wrap" style="max-width:1100px">
			<h1 style="display:flex;align-items:center;gap:10px">
				<span class="dashicons dashicons-layout" style="font-size:26px;width:26px;height:26px;color:#0096c7"></span>
				Demo Studio
			</h1>
			<p style="color:#646970;max-width:720px">
				The floating button opens a three-field form, saves the lead here, and builds a long demos page from the visitor's industry. The preview carries its own colours, fonts and layout — it never inherits this theme.
			</p>

			<h2 style="margin-top:24px">Settings</h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'b4u_demo_group' ); ?>
				<table class="form-table" role="presentation">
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

			<?php self::integrations(); ?>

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
						<th style="width:120px">City</th>
						<th style="width:150px">Industry</th>
						<th style="width:110px">Layout</th>
						<th style="width:170px">When</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $leads ) ) : ?>
						<tr><td colspan="9">No demo requests yet. The table appears once the first visitor submits the form.</td></tr>
					<?php else : ?>
						<?php foreach ( $leads as $lead ) : ?>
							<tr>
								<td><?php echo esc_html( (string) $lead->id ); ?></td>
								<td>
									<strong><?php echo esc_html( $lead->name ); ?></strong>
									<?php
									$zoho_status = isset( $lead->zoho_status ) ? (string) $lead->zoho_status : '';
									if ( 'sent' === $zoho_status ) :
										?>
										<br /><span style="color:#007017;font-size:11px" title="<?php echo esc_attr( (string) ( isset( $lead->zoho_ref ) ? $lead->zoho_ref : '' ) ); ?>">Zoho ✓</span>
									<?php elseif ( 'failed' === $zoho_status ) : ?>
										<?php $retry = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_zoho_push&lead=' . (int) $lead->id ), 'b4u_demo_zoho_push' ); ?>
										<br /><span style="color:#b32d2e;font-size:11px">Zoho ✗</span>
										<a href="<?php echo esc_url( $retry ); ?>" style="font-size:11px">retry</a>
									<?php elseif ( 'skipped' === $zoho_status ) : ?>
										<br /><span style="color:#8c8f94;font-size:11px">Zoho —</span>
									<?php endif; ?>
								</td>
								<td><a href="mailto:<?php echo esc_attr( $lead->email ); ?>"><?php echo esc_html( $lead->email ); ?></a></td>
								<td>
									<?php if ( '' !== (string) ( isset( $lead->phone ) ? $lead->phone : '' ) ) : ?>
										<a href="tel:<?php echo esc_attr( $lead->phone ); ?>"><?php echo esc_html( $lead->phone ); ?></a>
									<?php else : ?>
										<span style="color:#8c8f94">—</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( $lead->company ); ?></td>
								<td><?php echo esc_html( isset( $lead->city ) ? (string) $lead->city : '' ); ?></td>
								<td><?php echo esc_html( $lead->industry ); ?></td>
								<td><code><?php echo esc_html( $lead->layout_hash ); ?></code></td>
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

			<hr />
			<h2>How the demo varies</h2>
			<p style="max-width:720px;color:#646970">
				Eighteen palettes × seven type treatments × three corner shapes × three header arrangements × three navs = 3,402 style combinations, and 1,399,680 structural layouts on top of that, so no two leads ever see the same page. The store hands out the first combination nobody has received, then the least-used one, so no two leads see the same design. Palette varies fastest, so consecutive demos never repeat a colour. The demo carries its own colours and fonts — it never inherits the site theme.
			</p>
			<p><code>[build4u_demo]</code> places an extra trigger wherever you need one. <code>[build4u_demo label="Try a demo"]</code> overrides the label.</p>
		</div>
		<?php
	}
}
