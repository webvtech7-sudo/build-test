<?php
/**
 * Google reCAPTCHA v3 / v2 support.
 *
 * Only the public site key is ever sent to the browser. The secret key stays in
 * the options table and is used for the one server-side siteverify call.
 *
 * @package Build4U_Audit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Thin wrapper around the reCAPTCHA API.
 */
final class B4U_Recaptcha {

	/** Verify endpoint. */
	const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

	/** Script endpoint. */
	const SCRIPT_URL = 'https://www.google.com/recaptcha/api.js';

	/**
	 * Is the feature switched on in settings?
	 *
	 * @return bool
	 */
	public static function enabled() {
		return '1' === (string) B4U_Audit_Plugin::opt( 'captcha_enabled' );
	}

	/**
	 * v3 (invisible score) or v2 (checkbox).
	 *
	 * @return string
	 */
	public static function version() {
		return 'v2' === (string) B4U_Audit_Plugin::opt( 'captcha_version' ) ? 'v2' : 'v3';
	}

	/**
	 * Public site key.
	 *
	 * @return string
	 */
	public static function site_key() {
		return trim( (string) B4U_Audit_Plugin::opt( 'captcha_site_key' ) );
	}

	/**
	 * Private secret key.
	 *
	 * @return string
	 */
	public static function secret() {
		return trim( (string) B4U_Audit_Plugin::opt( 'captcha_secret' ) );
	}

	/**
	 * Minimum v3 score (0.0 – 1.0).
	 *
	 * @return float
	 */
	public static function threshold() {
		$value = (float) B4U_Audit_Plugin::opt( 'captcha_threshold' );
		if ( $value <= 0 || $value > 1 ) {
			$value = 0.5;
		}
		return $value;
	}

	/**
	 * Action name sent with v3 tokens.
	 *
	 * @return string
	 */
	public static function action() {
		return 'b4u_audit';
	}

	/**
	 * Should the browser load the widget?
	 *
	 * @return bool
	 */
	public static function on_frontend() {
		return self::enabled() && '' !== self::site_key();
	}

	/**
	 * Should the server verify tokens?
	 *
	 * Verification needs the secret. Without it the form keeps working and the
	 * admin sees a notice, so a half-finished setup never blocks leads.
	 *
	 * @return bool
	 */
	public static function on_server() {
		return self::enabled() && '' !== self::secret();
	}

	/**
	 * Register and enqueue the Google script, only on pages that need it.
	 */
	public static function enqueue() {
		if ( ! self::on_frontend() ) {
			return;
		}

		$url = self::SCRIPT_URL;
		$url = ( 'v3' === self::version() )
			? add_query_arg( 'render', rawurlencode( self::site_key() ), $url )
			: add_query_arg(
				array(
					'onload' => 'b4uCaptchaOnload',
					'render' => 'explicit',
				),
				$url
			);

		wp_enqueue_script( 'b4u-recaptcha', $url, array(), null, true );
		if ( function_exists( 'wp_script_add_data' ) ) {
			wp_script_add_data( 'b4u-recaptcha', 'strategy', 'async' );
		}
	}

	/**
	 * Verify a token with Google.
	 *
	 * @param string $token Token from the browser.
	 * @param string $ip    Visitor IP.
	 * @return true|WP_Error
	 */
	public static function verify( $token, $ip = '' ) {
		if ( ! self::on_server() ) {
			return true;
		}

		$token = trim( (string) $token );
		if ( '' === $token ) {
			return new WP_Error( 'b4u_captcha_empty', 'Please complete the reCAPTCHA check.' );
		}

		$body = array(
			'secret'   => self::secret(),
			'response' => $token,
		);
		if ( '' !== $ip ) {
			$body['remoteip'] = $ip;
		}

		$res = wp_remote_post(
			self::VERIFY_URL,
			array(
				'timeout' => 15,
				'body'    => $body,
			)
		);

		if ( is_wp_error( $res ) ) {
			// Google unreachable: do not throw the lead away over our own problem.
			update_option( 'b4u_captcha_last_error', 'siteverify unreachable: ' . $res->get_error_message(), false );
			return true;
		}

		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( ! is_array( $data ) || empty( $data['success'] ) ) {
			$codes = isset( $data['error-codes'] ) && is_array( $data['error-codes'] ) ? implode( ', ', $data['error-codes'] ) : 'verification failed';
			update_option( 'b4u_captcha_last_error', sanitize_text_field( $codes ), false );
			return new WP_Error( 'b4u_captcha_failed', 'reCAPTCHA verification failed. Please try again.' );
		}

		if ( 'v3' === self::version() ) {
			$score = isset( $data['score'] ) ? (float) $data['score'] : 0.0;
			if ( $score < self::threshold() ) {
				update_option( 'b4u_captcha_last_error', 'low score ' . $score, false );
				return new WP_Error( 'b4u_captcha_score', 'We could not verify that submission. Please try again.' );
			}
			if ( ! empty( $data['action'] ) && self::action() !== $data['action'] ) {
				return new WP_Error( 'b4u_captcha_action', 'reCAPTCHA action mismatch.' );
			}
		}

		delete_option( 'b4u_captcha_last_error' );
		return true;
	}

	/**
	 * Client configuration handed to audit.js. Public values only.
	 *
	 * @return array<string,mixed>
	 */
	public static function client_config() {
		return array(
			'enabled'  => self::on_frontend(),
			'version'  => self::version(),
			'siteKey'  => self::site_key(),
			'action'   => self::action(),
			'required' => self::on_server(),
		);
	}
}
