<?php
/**
 * Google reCAPTCHA v3 / v2 for the demo form.
 *
 * Same contract as the audit plugin: only the public site key is ever sent to
 * the browser, the secret stays in the options table and is used for the one
 * server-side siteverify call.
 *
 * The check is deliberately forgiving: a half-finished setup (no secret) or a
 * Google outage never blocks a real visitor — the demo is still built and the
 * admin sees why in the panel.
 *
 * @package Build4U_Demo_Next
 */

defined( 'ABSPATH' ) || exit;

/**
 * Thin wrapper around the reCAPTCHA API.
 */
final class B4U_Demo_Next_Recaptcha {

	/** Verify endpoint. */
	const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

	/** Script endpoint. */
	const SCRIPT_URL = 'https://www.google.com/recaptcha/api.js';

	/** Option prefix. */
	const PREFIX = 'b4u_demo_next_captcha_';

	/**
	 * Is the feature switched on in settings?
	 *
	 * @return bool
	 */
	public static function enabled() {
		return '1' === (string) B4U_Demo_Next_Plugin::opt( 'captcha_enabled' );
	}

	/**
	 * v3 (invisible score) or v2 (checkbox).
	 *
	 * @return string
	 */
	public static function version() {
		return 'v2' === (string) B4U_Demo_Next_Plugin::opt( 'captcha_version' ) ? 'v2' : 'v3';
	}

	/**
	 * Public site key.
	 *
	 * @return string
	 */
	public static function site_key() {
		return trim( (string) B4U_Demo_Next_Plugin::opt( 'captcha_site_key' ) );
	}

	/**
	 * Private secret key.
	 *
	 * @return string
	 */
	public static function secret() {
		return trim( (string) B4U_Demo_Next_Plugin::opt( 'captcha_secret' ) );
	}

	/**
	 * Minimum v3 score (0.1 – 0.9).
	 *
	 * @return float
	 */
	public static function threshold() {
		$value = (float) B4U_Demo_Next_Plugin::opt( 'captcha_threshold' );

		if ( $value < 0.1 || $value > 0.9 ) {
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
		return 'b4u_demo_next';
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
	 * @return bool
	 */
	public static function on_server() {
		return self::enabled() && '' !== self::secret();
	}

	/**
	 * Last verification problem, for the panel.
	 *
	 * @return string
	 */
	public static function last_error() {
		return (string) get_option( self::PREFIX . 'last_error', '' );
	}

	/**
	 * Register the Google script, only when the widget is on.
	 */
	public static function enqueue() {
		if ( ! self::on_frontend() ) {
			return;
		}

		$url = self::SCRIPT_URL;

		if ( 'v3' === self::version() ) {
			$url = add_query_arg( 'render', rawurlencode( self::site_key() ), $url );
		} else {
			$url = add_query_arg(
				array(
					'onload' => 'b4uDemoNextCaptchaOnload',
					'render' => 'explicit',
				),
				$url
			);
		}

		wp_enqueue_script( 'b4u-demo-recaptcha', $url, array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google's URL carries the version.

		if ( function_exists( 'wp_script_add_data' ) ) {
			wp_script_add_data( 'b4u-demo-recaptcha', 'strategy', 'async' );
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
			return new WP_Error( 'b4u_demo_next_captcha_empty', 'Please complete the reCAPTCHA check.' );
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
			// Google unreachable: never lose a lead over our own problem.
			update_option( self::PREFIX . 'last_error', 'siteverify unreachable: ' . $res->get_error_message(), false );

			return true;
		}

		$data = json_decode( wp_remote_retrieve_body( $res ), true );

		if ( ! is_array( $data ) || empty( $data['success'] ) ) {
			$codes = ( isset( $data['error-codes'] ) && is_array( $data['error-codes'] ) ) ? implode( ', ', $data['error-codes'] ) : 'verification failed';
			update_option( self::PREFIX . 'last_error', sanitize_text_field( $codes ), false );

			return new WP_Error( 'b4u_demo_next_captcha_failed', 'reCAPTCHA verification failed. Please try again.' );
		}

		if ( 'v3' === self::version() ) {
			$score = isset( $data['score'] ) ? (float) $data['score'] : 0.0;

			if ( $score < self::threshold() ) {
				update_option( self::PREFIX . 'last_error', 'low score ' . $score, false );

				return new WP_Error( 'b4u_demo_next_captcha_score', 'We could not verify that submission. Please try again.' );
			}

			if ( ! empty( $data['action'] ) && self::action() !== $data['action'] ) {
				return new WP_Error( 'b4u_demo_next_captcha_action', 'reCAPTCHA action mismatch.' );
			}
		}

		delete_option( self::PREFIX . 'last_error' );

		return true;
	}

	/**
	 * Client configuration handed to demo-next.js. Public values only.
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
