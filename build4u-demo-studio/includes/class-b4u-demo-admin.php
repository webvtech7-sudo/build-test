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
		$otp     = '1' === B4U_Demo_Plugin::opt( 'require_otp' );
		$mailtest = wp_nonce_url( admin_url( 'admin-post.php?action=b4u_demo_mailtest' ), 'b4u_demo_mailtest' );
		$site_host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		$from_addr = B4U_Demo_Plugin::mail_from_preview();
		$mail_path = B4U_Demo_Plugin::mail_path_preview();
		$smtp_on   = '1' === B4U_Demo_Plugin::opt( 'smtp_enabled' );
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
				Demo Studio
			</h1>
			<p style="color:#646970;max-width:720px">
				The floating button opens a three-field form, mails a six-digit code, saves the verified lead here, and builds a long demo page from the visitor's industry. The preview carries its own colours, fonts and layout — it never inherits this theme.
			</p>

			<h2 style="margin-top:24px">Settings</h2>
			<form method="post" action="options.php">
				<?php settings_fields( 'b4u_demo_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Outgoing mail (SMTP)</th>
						<td>
							<input type="hidden" name="b4u_demo_smtp_enabled" value="0" />
							<label>
								<input type="checkbox" name="b4u_demo_smtp_enabled" value="1" <?php checked( $smtp_on ); ?> />
								Send through a real mailbox instead of PHP mail()
							</label>
							<p class="description" style="max-width:720px">
								No extra plugin: this uses the PHPMailer that ships inside WordPress.
								Shared hosting drops PHP mail for outside recipients, which is exactly why a test to your own domain works and a code to Gmail never arrives.
							</p>
							<table class="form-table" role="presentation" style="margin-top:6px">
								<tr>
									<th scope="row" style="width:150px"><label for="b4u_demo_smtp_host">SMTP host</label></th>
									<td><input type="text" class="regular-text" id="b4u_demo_smtp_host" name="b4u_demo_smtp_host"
										value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'smtp_host' ) ); ?>" placeholder="smtp.hostinger.com" />
										<p class="description">Hostinger: <code>smtp.hostinger.com</code></p></td>
								</tr>
								<tr>
									<th scope="row"><label for="b4u_demo_smtp_port">Port</label></th>
									<td><input type="number" class="small-text" id="b4u_demo_smtp_port" name="b4u_demo_smtp_port"
										value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'smtp_port' ) ); ?>" min="1" max="65535" />
										<p class="description">465 with SSL, 587 with TLS.</p></td>
								</tr>
								<tr>
									<th scope="row"><label for="b4u_demo_smtp_enc">Encryption</label></th>
									<td>
										<select id="b4u_demo_smtp_enc" name="b4u_demo_smtp_enc">
											<?php $enc = B4U_Demo_Plugin::opt( 'smtp_enc' ); ?>
											<option value="ssl" <?php selected( $enc, 'ssl' ); ?>>SSL</option>
											<option value="tls" <?php selected( $enc, 'tls' ); ?>>TLS (STARTTLS)</option>
											<option value="none" <?php selected( $enc, 'none' ); ?>>None</option>
										</select>
									</td>
								</tr>
								<tr>
									<th scope="row"><label for="b4u_demo_smtp_user">Mailbox</label></th>
									<td><input type="email" class="regular-text" id="b4u_demo_smtp_user" name="b4u_demo_smtp_user"
										value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'smtp_user' ) ); ?>" placeholder="satyam.p@arsrobot.com" autocomplete="off" />
										<p class="description">The full email address you sign in to your mailbox with. Mail is sent From this address unless you set one above.</p></td>
								</tr>
								<tr>
									<th scope="row"><label for="b4u_demo_smtp_pass">Password</label></th>
									<td><input type="password" class="regular-text" id="b4u_demo_smtp_pass" name="b4u_demo_smtp_pass"
										value="<?php echo esc_attr( B4U_Demo_Plugin::opt( 'smtp_pass' ) ); ?>" autocomplete="new-password" />
										<p class="description">The mailbox password (Hostinger hPanel → Email → your mailbox). Stored in wp_options like any SMTP plugin would.</p></td>
								</tr>
							</table>
						</td>
					</tr>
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
						<th scope="row">Email verification</th>
						<td>
							<input type="hidden" name="b4u_demo_require_otp" value="0" />
							<label>
								<input type="checkbox" name="b4u_demo_require_otp" value="1" <?php checked( $otp ); ?> />
								Ask for a six-digit code before building a demo
							</label>
							<p class="description">
								The code is mailed with <code>wp_mail()</code> and expires in ten minutes. Only a working address gets a demo, so the leads table stays clean and follow-up does not bounce.
								Turn this off if the site cannot send email — the demo then builds without a code.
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
						<th>Company</th>
						<th style="width:120px">City</th>
						<th style="width:150px">Industry</th>
						<th style="width:110px">Layout</th>
						<th style="width:170px">When</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $leads ) ) : ?>
						<tr><td colspan="8">No demo requests yet. The table appears once the first visitor submits the form.</td></tr>
					<?php else : ?>
						<?php foreach ( $leads as $lead ) : ?>
							<tr>
								<td><?php echo esc_html( (string) $lead->id ); ?></td>
								<td><strong><?php echo esc_html( $lead->name ); ?></strong></td>
								<td><a href="mailto:<?php echo esc_attr( $lead->email ); ?>"><?php echo esc_html( $lead->email ); ?></a></td>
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


			<h2 style="margin-top:28px">Email delivery</h2>
			<?php if ( 'ok' === $mail_flag ) : ?>
				<div class="notice notice-success inline" style="margin:8px 0 0"><p><strong>Test message accepted.</strong> Check <code><?php echo esc_html( $mail_to ); ?></code> — including the spam folder. If it never arrives, the host is dropping mail after WordPress hands it over, and an SMTP plugin is the fix.</p></div>
			<?php elseif ( 'fail' === $mail_flag ) : ?>
				<div class="notice notice-error inline" style="margin:8px 0 0"><p><strong>Test message failed.</strong> <?php echo esc_html( '' !== $mail_err ? $mail_err : 'WordPress could not hand the message to the server.' ); ?></p></div>
			<?php endif; ?>
			<p style="max-width:760px;color:#646970;margin-top:4px">
				The six-digit codes go out as <code><?php echo esc_html( $from_addr ); ?></code> through <code><?php echo esc_html( $mail_path ); ?></code>, with <code>Reply-To</code> set to your notification address.
				If a code does not arrive, this panel shows why the last attempt failed.
			</p>
			<?php if ( $temp_from ) : ?>
				<div class="notice notice-warning inline" style="margin:10px 0 0">
					<p>
						<strong>This site is still on a temporary host.</strong> Mail is going out from <code><?php echo esc_html( $from_host ); ?></code>, which has no SPF record — Gmail and Outlook routinely bin it while a test to your own mailbox still looks fine.
						Set a <strong>From address</strong> on your real domain above (for example <code>noreply&#64;<?php echo esc_html( (string) ( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ? preg_replace( '/^www\./i', '', $site_host ) : 'yourdomain.com' ) ); ?></code> is still the preview host — use your live domain), or fill the <strong>Outgoing mail (SMTP)</strong> fields above with your mailbox — no extra plugin needed.
						Testing a code to a Gmail address below is the quickest way to see this.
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
				If the log says <em>handed over</em> but nothing arrives, WordPress did its part: the host or the receiving mailbox dropped it.
Fill the built-in <strong>Outgoing mail (SMTP)</strong> fields above with your mailbox credentials — that is the reliable fix on shared hosting, and it needs no extra plugin.
				Until mail works, <strong>uncheck Email verification</strong> above so visitors are not blocked.
			</p>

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
