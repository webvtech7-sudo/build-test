<?php
/**
 * Demo Builder admin screen: settings and captured leads.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin UI.
 */
final class B4U_DB_Admin {

	/**
	 * Render the page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to view this page.', 'build4u-demo-builder' ) );
		}

		$leads   = B4U_DB_Store::all( 200 );
		$total   = B4U_DB_Store::total();
		$picks   = B4U_DB_Store::picks( 50 );
		$picked  = B4U_DB_Store::picks_total();
		$export  = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_db_export' ), 'b4u_db_export' );
		$float    = '1' === B4U_DB_Plugin::opt( 'show_float' );
		$phone_on = '1' === B4U_DB_Plugin::opt( 'require_phone' );
		$cap_on    = class_exists( 'B4U_DB_Recaptcha' ) && B4U_DB_Recaptcha::enabled();
		$cap_ver   = class_exists( 'B4U_DB_Recaptcha' ) ? B4U_DB_Recaptcha::version() : 'v3';
		$cap_thr   = class_exists( 'B4U_DB_Recaptcha' ) ? B4U_DB_Recaptcha::threshold() : 0.5;
		$cap_err   = class_exists( 'B4U_DB_Recaptcha' ) ? B4U_DB_Recaptcha::last_error() : '';
		$cap_live  = class_exists( 'B4U_DB_Recaptcha' ) && B4U_DB_Recaptcha::on_server();
		$mailtest = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_db_mailtest' ), 'b4u_db_mailtest' );
		$site_host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$temp_site = ( false !== strpos( $site_host, 'hostingersite' ) || false !== strpos( $site_host, 'wpengine' )
			|| false !== strpos( $site_host, 'localhost' ) || false !== strpos( $site_host, '127.0.0.1' )
			|| false !== strpos( $site_host, '.test' ) || false !== strpos( $site_host, '.local' )
			|| (bool) preg_match( '/^\d{1,3}(\.\d{1,3}){3}$/', $site_host ) );
		$from_addr = B4U_DB_Plugin::mail_from_preview();
		$from_host = (string) substr( (string) $from_addr, (int) strrpos( (string) $from_addr, '@' ) + 1 );
		$temp_from = false !== strpos( $from_host, 'hostingersite' ) || false !== strpos( $from_host, 'wpengine' ) || false !== strpos( $from_host, 'localhost' );
		$log      = get_option( 'b4u_db_mail_log', array() );
		$log      = is_array( $log ) ? $log : array();
		$mail_flag = isset( $_GET['b4u_mail'] ) ? sanitize_key( wp_unslash( $_GET['b4u_mail'] ) ) : '';
		$mail_err  = isset( $_GET['b4u_mail_err'] ) ? sanitize_text_field( wp_unslash( $_GET['b4u_mail_err'] ) ) : '';
		$mail_to   = isset( $_GET['b4u_mail_to'] ) ? sanitize_text_field( wp_unslash( urldecode( (string) $_GET['b4u_mail_to'] ) ) ) : '';
		?>
		<div class="wrap" style="max-width:1100px">
			<h1 style="display:flex;align-items:center;gap:10px">
				<span class="dashicons dashicons-layout" style="font-size:26px;width:26px;height:26px;color:#0096c7"></span>
				Demo Builder
			</h1>
			<p style="color:#646970;max-width:720px">
				The floating button opens a short form, saves the lead here with a phone number, and builds a long demo page from the visitor's industry. Every lead stays in this database and in the notification email — nothing is sent to an outside CRM. The preview carries its own colours, fonts and layout — it never inherits this theme.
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
				<?php settings_fields( 'b4u_db_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="b4u_db_from_email">From address</label></th>
						<td>
							<input type="email" class="regular-text" id="b4u_db_from_email" name="b4u_db_from_email"
								value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'from_email' ) ); ?>"
								placeholder="noreply@yourdomain.com" />
							<p class="description">
								Leave empty to use <code>noreply@</code> on your notification address's domain (currently <code><?php echo esc_html( $from_addr ); ?></code>).
								A temporary build host such as <code>*.hostingersite.com</code> is never used, because Gmail bins mail from a domain with no SPF record.
								Use a real mailbox on your own domain and add SPF/DKIM at your DNS provider.
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_button_label">Button label</label></th>
						<td>
							<input type="text" class="regular-text" id="b4u_db_button_label" name="b4u_db_button_label"
								value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'button_label' ) ); ?>" />
							<p class="description">Used by the floating button and by <code>[build4u_builder]</code> when no label is passed.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Floating button</th>
						<td>
							<input type="hidden" name="b4u_db_show_float" value="0" />
							<label>
								<input type="checkbox" name="b4u_db_show_float" value="1" <?php checked( $float ); ?> />
								Show the trigger on every page
							</label>
							<p class="description">Turn this off to place <code>[build4u_builder]</code> only where you want it.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Phone number</th>
						<td>
							<input type="hidden" name="b4u_db_require_phone" value="0" />
							<label>
								<input type="checkbox" name="b4u_db_require_phone" value="1" <?php checked( $phone_on ); ?> />
								Make the phone number required
							</label>
							<p class="description">
								The form always shows a phone field; this only decides whether a demo can be built without one.
								Numbers are stored as <code>+91</code>-style digits, so they can be dialled straight from the lead table.
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_headline">Dialog headline</label></th>
						<td><input type="text" class="large-text" id="b4u_db_headline" name="b4u_db_headline"
							value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'headline' ) ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_subline">Dialog subline</label></th>
						<td><input type="text" class="large-text" id="b4u_db_subline" name="b4u_db_subline"
							value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'subline' ) ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_notify_email">Notification email</label></th>
						<td>
							<input type="email" class="regular-text" id="b4u_db_notify_email" name="b4u_db_notify_email"
								value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'notify_email' ) ); ?>" />
							<p class="description">One mail per demo request. Leave the site admin address if you are unsure.</p>
						</td>
					</tr>
				</table>
				<?php submit_button( 'Save settings' ); ?>
			</form>

			<h2 style="margin-top:28px">reCAPTCHA</h2>
			<p style="max-width:760px;color:#646970;margin-top:4px">
				Stops bots from filling the demo form. Only the public site key reaches the browser; the secret is used for one server-side check.
				<?php if ( $cap_on && ! $cap_live ) : ?>
					<strong>Switched on but the secret is empty, so submissions are not being verified yet.</strong>
				<?php endif; ?>
			</p>
			<form method="post" action="options.php" style="margin-top:14px">
				<?php settings_fields( B4U_DB_Plugin::CAPTCHA_GROUP ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Enable reCAPTCHA</th>
						<td>
							<input type="hidden" name="b4u_db_captcha_enabled" value="0" />
							<label>
								<input type="checkbox" name="b4u_db_captcha_enabled" value="1" <?php checked( $cap_on ); ?> />
								Verify every demo submission with Google
							</label>
							<p class="description">The hidden field lets "off" be saved; without it WordPress would keep the old value.</p>
							<p class="description">A visitor is never turned away by our own problem: if Google cannot be reached, the demo is still built.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_captcha_version">Version</label></th>
						<td>
							<select name="b4u_db_captcha_version" id="b4u_db_captcha_version">
								<option value="v3" <?php selected( $cap_ver, 'v3' ); ?>>v3 — invisible, score based</option>
								<option value="v2" <?php selected( $cap_ver, 'v2' ); ?>>v2 — "I'm not a robot" checkbox</option>
							</select>
							<p class="description">v3 shows no checkbox at all and grades the submit in the background. v2 shows one checkbox above the button.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_captcha_site_key">Site key</label></th>
						<td><input type="text" class="regular-text" id="b4u_db_captcha_site_key" name="b4u_db_captcha_site_key"
							value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'captcha_site_key' ) ); ?>" placeholder="6Lc…" autocomplete="off" /></td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_captcha_secret">Secret key</label></th>
						<td>
							<input type="password" class="regular-text" id="b4u_db_captcha_secret" name="b4u_db_captcha_secret"
								value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'captcha_secret' ) ); ?>" autocomplete="new-password" />
							<p class="description">Stored server-side. Never localised to the page or to the JS config.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="b4u_db_captcha_threshold">v3 minimum score</label></th>
						<td>
							<input type="number" step="0.1" min="0.1" max="0.9" class="small-text" id="b4u_db_captcha_threshold" name="b4u_db_captcha_threshold"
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
						<th style="width:170px">When</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $leads ) ) : ?>
						<tr><td colspan="9">No demo requests yet. The table appears once the first visitor submits the form.</td></tr>
					<?php else : ?>
						<?php foreach ( $leads as $lead ) : ?>
							<?php
							$lead_phone  = isset( $lead->phone ) ? (string) $lead->phone : '';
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
								<td><?php echo esc_html( $lead->created_at ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<p class="description" style="margin-top:10px">Showing the latest 200. The CSV export includes up to 5,000 rows.</p>

			<h2 id="b4udb-picks" style="margin-top:28px;display:flex;align-items:center;gap:10px">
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
								admin_url( 'admin-post.php?action=b4u_db_snapshot&id=' . (int) $pick->id ),
								'b4u_db_snapshot'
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
				If one does not arrive, this panel shows why the last attempt failed. Mail is a convenience here — the lead is stored in the table below before any message is attempted.
			</p>
			<?php if ( $temp_from ) : ?>
				<div class="notice notice-warning inline" style="margin:10px 0 0">
					<p>
						<strong>This site is still on a temporary host.</strong> Mail is going out from <code><?php echo esc_html( $from_host ); ?></code>, which has no SPF record — Gmail and Outlook routinely bin it while a test to your own mailbox still looks fine.
						Set a <strong>From address</strong> on your real domain above — the preview host has no SPF record, so Gmail and Outlook bin its mail while a test to your own mailbox still looks fine.
						This only affects the notification email; every lead is already stored in the table above regardless.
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
				<input type="hidden" name="action" value="b4u_db_mailtest" />
				<?php wp_nonce_field( 'b4u_db_mailtest' ); ?>
				<input type="email" class="regular-text" name="to" value="<?php echo esc_attr( B4U_DB_Plugin::opt( 'notify_email' ) ); ?>" placeholder="you@gmail.com" />
				<button type="submit" class="button button-primary">Send a test email</button>
				<span class="description">Try a Gmail or Outlook address too — that is what your visitors use.</span>
			</form>
			<p class="description" style="max-width:760px">
				If the log says <em>handed over</em> but nothing arrives, WordPress did its part: the host or the receiving mailbox dropped it. That is a hosting matter, not a plugin one.
				A mail failure never blocks a visitor: the lead is saved first, so a broken mailbox costs you only the notification.
			</p>

			<?php $purged = isset( $_GET['b4u_purged'] ) ? sanitize_text_field( wp_unslash( $_GET['b4u_purged'] ) ) : ''; ?>
			<?php if ( '' !== $purged ) : ?>
				<div class="notice notice-success is-dismissible"><p><strong>Caches purged:</strong> <?php echo esc_html( $purged ); ?>. Reload the site with Ctrl+Shift+R before testing again.</p></div>
			<?php endif; ?>

			<hr />
			<h2>Purge and health check</h2>
			<div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:6px 0 10px">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="b4u_db_purge" />
					<?php wp_nonce_field( 'b4u_db_purge' ); ?>
					<button type="submit" class="button button-primary">Purge every cache</button>
				</form>
				<span class="description" style="max-width:620px">
					LiteSpeed, WP Rocket, W3TC, WP Super Cache, WP Fastest Cache and the object cache — in one click. The plugin already does this once automatically after every update; press it if a visitor still sees the old page.
				</span>
			</div>
			<p style="max-width:760px;color:#646970">
				If the button does nothing, or the preview stays empty, run this before anything else and keep the text it prints. It also fetches the home page over HTTP — the copy a visitor gets, cache included — and shows whether our script, shell and button are in it. It reports the two asset files, the REST routes, the tables, the cron event and every cache plugin on the site — the five things that decide whether a demo can open. The page itself also says so: a red strip appears if <code>demo.js</code> never starts.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" target="_blank">
				<input type="hidden" name="action" value="b4u_db_selftest" />
				<?php wp_nonce_field( 'b4u_db_selftest' ); ?>
				<button type="submit" class="button">Run the health check</button>
				<span class="description">Opens in a new tab. It changes nothing.</span>
			</form>

			<hr />
			<h2>How the demo varies</h2>
			<p style="max-width:720px;color:#646970">
				Eighteen palettes × seven type treatments × three corner shapes × three header arrangements × three navs = 3,402 style combinations, and 1,399,680 structural layouts on top of that, so no two leads ever see the same page. The store hands out the first combination nobody has received, then the least-used one, so no two leads see the same design. Palette varies fastest, so consecutive demos never repeat a colour. The demo carries its own colours and fonts — it never inherits the site theme.
			</p>
			<p><code>[build4u_builder]</code> places an extra trigger wherever you need one. <code>[build4u_builder label="Try a demo"]</code> overrides the label.</p>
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
