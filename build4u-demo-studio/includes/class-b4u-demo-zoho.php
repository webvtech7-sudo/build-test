<?php
/**
 * Zoho CRM delivery for captured demo leads.
 *
 * Two ways in, both server-side so no secret ever reaches the browser:
 *
 *  - Zoho CRM API with OAuth. The admin pastes a Client ID and Client Secret
 *    from the Zoho API console, presses Connect once, and the refresh token is
 *    stored here. Leads then land in the Leads module as real records.
 *  - A webhook URL (Zoho Flow, Zapier, Make). Useful when nobody wants to
 *    touch the API console: the lead is posted as JSON and Flow does the rest.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Zoho CRM traffic.
 */
final class B4U_Demo_Zoho {

	/** Token / API host map per data centre. */
	const HOSTS = array(
		'in'     => array( 'accounts' => 'accounts.zoho.in', 'api' => 'www.zohoapis.in', 'crm' => 'crm.zoho.in' ),
		'com'    => array( 'accounts' => 'accounts.zoho.com', 'api' => 'www.zohoapis.com', 'crm' => 'crm.zoho.com' ),
		'eu'     => array( 'accounts' => 'accounts.zoho.eu', 'api' => 'www.zohoapis.eu', 'crm' => 'crm.zoho.eu' ),
		'com.au' => array( 'accounts' => 'accounts.zoho.com.au', 'api' => 'www.zohoapis.com.au', 'crm' => 'crm.zoho.com.au' ),
		'jp'     => array( 'accounts' => 'accounts.zoho.jp', 'api' => 'www.zohoapis.jp', 'crm' => 'crm.zoho.jp' ),
	);

	/** CRM API version used for record creation. */
	const API_VERSION = 'v8';

	/**
	 * Data centre code, falling back to India.
	 *
	 * @return string
	 */
	public static function dc() {
		$dc = (string) B4U_Demo_Plugin::opt( 'zoho_dc' );
		return isset( self::HOSTS[ $dc ] ) ? $dc : 'in';
	}

	/**
	 * Host triple for the active data centre.
	 *
	 * @return array<string,string>
	 */
	public static function hosts() {
		return self::HOSTS[ self::dc() ];
	}

	/**
	 * OAuth redirect URI. Must match the Zoho API console byte for byte.
	 *
	 * @return string
	 */
	public static function redirect_uri() {
		return admin_url( 'admin-post.php?action=b4u_demo_zoho_callback' );
	}

	/**
	 * Scope requested from Zoho.
	 *
	 * @return string
	 */
	public static function scope() {
		return (string) apply_filters( 'b4u_demo_zoho_scope', 'ZohoCRM.modules.leads.CREATE' );
	}

	/**
	 * Is a refresh token stored?
	 *
	 * @return bool
	 */
	public static function is_connected() {
		return '' !== (string) get_option( 'b4u_demo_zoho_refresh_token', '' );
	}

	/**
	 * Are the client credentials filled in?
	 *
	 * @return bool
	 */
	public static function has_client() {
		return '' !== (string) B4U_Demo_Plugin::opt( 'zoho_client_id' ) && '' !== (string) B4U_Demo_Plugin::opt( 'zoho_client_secret' );
	}

	/**
	 * Webhook URL, if one was saved.
	 *
	 * @return string
	 */
	public static function webhook() {
		return trim( (string) B4U_Demo_Plugin::opt( 'zoho_webhook' ) );
	}

	/**
	 * Which delivery path is live right now.
	 *
	 * @return string api|webhook|none
	 */
	public static function mode() {
		if ( self::is_connected() ) {
			return 'api';
		}
		if ( '' !== self::webhook() ) {
			return 'webhook';
		}
		return 'none';
	}

	/**
	 * Human label for the active path.
	 *
	 * @return string
	 */
	public static function mode_label() {
		$mode = self::mode();

		if ( 'api' === $mode ) {
			return 'Zoho CRM API (' . self::dc() . ')';
		}
		if ( 'webhook' === $mode ) {
			return 'Zoho Flow webhook';
		}
		return 'Not connected';
	}

	/* ------------------------------------------------------------------
	 * OAuth
	 * --------------------------------------------------------------- */

	/**
	 * Build the consent URL and remember the state token.
	 *
	 * @return string|WP_Error
	 */
	public static function connect_url() {
		if ( ! self::has_client() ) {
			return new WP_Error( 'b4u_no_client', 'Add the Client ID and Client Secret first.' );
		}

		$state = wp_generate_password( 32, false );
		set_transient( 'b4u_demo_zoho_state_' . get_current_user_id(), $state, 10 * MINUTE_IN_SECONDS );

		$hosts = self::hosts();
		$args  = array(
			'scope'         => self::scope(),
			'client_id'     => (string) B4U_Demo_Plugin::opt( 'zoho_client_id' ),
			'response_type' => 'code',
			'access_type'   => 'offline',
			'prompt'        => 'consent',
			'redirect_uri'  => self::redirect_uri(),
			'state'         => $state,
		);

		return 'https://' . $hosts['accounts'] . '/oauth/v2/auth?' . http_build_query( $args, '', '&' );
	}

	/**
	 * Validate the state token Zoho echoed back.
	 *
	 * @param string $state State from the query string.
	 * @return bool
	 */
	public static function check_state( $state ) {
		$key      = 'b4u_demo_zoho_state_' . get_current_user_id();
		$expected = get_transient( $key );
		delete_transient( $key );

		return is_string( $expected ) && '' !== $expected && hash_equals( $expected, (string) $state );
	}

	/**
	 * Swap an authorisation code for a refresh token.
	 *
	 * @param string $code Authorisation code.
	 * @return true|WP_Error
	 */
	public static function exchange_code( $code ) {
		$hosts = self::hosts();
		$res   = wp_remote_post(
			'https://' . $hosts['accounts'] . '/oauth/v2/token',
			array(
				'timeout' => 25,
				'body'    => array(
					'grant_type'    => 'authorization_code',
					'client_id'     => (string) B4U_Demo_Plugin::opt( 'zoho_client_id' ),
					'client_secret' => (string) B4U_Demo_Plugin::opt( 'zoho_client_secret' ),
					'redirect_uri'  => self::redirect_uri(),
					'code'          => $code,
				),
			)
		);

		$body = self::decode( $res );
		if ( is_wp_error( $body ) ) {
			return $body;
		}

		if ( empty( $body['refresh_token'] ) ) {
			$reason = isset( $body['error'] ) ? $body['error'] : 'no refresh token returned';
			return new WP_Error( 'b4u_oauth', 'Zoho did not return a refresh token (' . $reason . '). Check that the redirect URI matches exactly and that access_type=offline is allowed.' );
		}

		update_option( 'b4u_demo_zoho_refresh_token', sanitize_text_field( $body['refresh_token'] ), false );
		if ( ! empty( $body['api_domain'] ) ) {
			update_option( 'b4u_demo_zoho_api_domain', esc_url_raw( $body['api_domain'] ), false );
		}
		update_option( 'b4u_demo_zoho_connected_at', time(), false );
		delete_option( 'b4u_demo_zoho_last_error' );
		delete_transient( 'b4u_demo_zoho_token' );

		return true;
	}

	/**
	 * Forget the refresh token and any cached access token.
	 */
	public static function disconnect() {
		delete_option( 'b4u_demo_zoho_refresh_token' );
		delete_option( 'b4u_demo_zoho_api_domain' );
		delete_option( 'b4u_demo_zoho_connected_at' );
		delete_option( 'b4u_demo_zoho_last_error' );
		delete_transient( 'b4u_demo_zoho_token' );
	}

	/**
	 * Return a usable access token, refreshing it when needed.
	 *
	 * @param bool $force Ignore the cache.
	 * @return string|WP_Error
	 */
	public static function access_token( $force = false ) {
		if ( ! $force ) {
			$cached = get_transient( 'b4u_demo_zoho_token' );
			if ( is_string( $cached ) && '' !== $cached ) {
				return $cached;
			}
		}

		$refresh = (string) get_option( 'b4u_demo_zoho_refresh_token', '' );
		if ( '' === $refresh ) {
			return new WP_Error( 'b4u_not_connected', 'Connect Zoho first.' );
		}

		$hosts = self::hosts();
		$res   = wp_remote_post(
			'https://' . $hosts['accounts'] . '/oauth/v2/token',
			array(
				'timeout' => 25,
				'body'    => array(
					'grant_type'    => 'refresh_token',
					'client_id'     => (string) B4U_Demo_Plugin::opt( 'zoho_client_id' ),
					'client_secret' => (string) B4U_Demo_Plugin::opt( 'zoho_client_secret' ),
					'refresh_token' => $refresh,
				),
			)
		);

		$body = self::decode( $res );
		if ( is_wp_error( $body ) ) {
			return $body;
		}
		if ( empty( $body['access_token'] ) ) {
			$reason = isset( $body['error'] ) ? $body['error'] : 'unknown';
			update_option( 'b4u_demo_zoho_last_error', 'Token refresh failed: ' . sanitize_text_field( (string) $reason ), false );
			return new WP_Error( 'b4u_token', 'Could not refresh the Zoho token (' . $reason . '). Reconnect the account.' );
		}

		$ttl   = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
		$token = sanitize_text_field( (string) $body['access_token'] );
		set_transient( 'b4u_demo_zoho_token', $token, $ttl );

		return $token;
	}

	/**
	 * Decode a remote response body.
	 *
	 * @param array|WP_Error $res Remote response.
	 * @return array|WP_Error
	 */
	private static function decode( $res ) {
		if ( is_wp_error( $res ) ) {
			return $res;
		}

		$raw  = wp_remote_retrieve_body( $res );
		$body = json_decode( (string) $raw, true );

		if ( ! is_array( $body ) ) {
			return new WP_Error( 'b4u_json', 'Zoho returned an unreadable response.' );
		}

		return $body;
	}

	/* ------------------------------------------------------------------
	 * Delivery
	 * --------------------------------------------------------------- */

	/**
	 * Split a full name into a first and last name Zoho will accept.
	 *
	 * Zoho requires Last_Name, so a single-word name becomes the last name and
	 * the first name stays empty rather than the record being rejected.
	 *
	 * @param string $name Full name.
	 * @return array{first:string,last:string}
	 */
	public static function split_name( $name ) {
		$name  = trim( preg_replace( '/\s+/', ' ', (string) $name ) );
		$parts = ( '' === $name ) ? array() : explode( ' ', $name );

		if ( empty( $parts ) ) {
			return array( 'first' => '', 'last' => '' );
		}
		if ( 1 === count( $parts ) ) {
			return array( 'first' => '', 'last' => $parts[0] );
		}

		$last = array_pop( $parts );

		return array( 'first' => implode( ' ', $parts ), 'last' => $last );
	}

	/**
	 * Logical lead values as a flat array, ready for either transport.
	 *
	 * @param array<string,mixed> $lead Lead values.
	 * @return array<string,mixed>
	 */
	private static function record( array $lead ) {
		$name = self::split_name( isset( $lead['name'] ) ? $lead['name'] : '' );

		$record = array(
			'Last_Name'   => $name['last'],
			'First_Name'  => $name['first'],
			'Email'       => isset( $lead['email'] ) ? (string) $lead['email'] : '',
			'Phone'       => isset( $lead['phone'] ) ? (string) $lead['phone'] : '',
			'Company'     => isset( $lead['company'] ) ? (string) $lead['company'] : '',
			'City'        => isset( $lead['city'] ) ? (string) $lead['city'] : '',
			'Lead_Source' => isset( $lead['source'] ) ? (string) $lead['source'] : 'Demo Studio',
			'Description' => isset( $lead['description'] ) ? (string) $lead['description'] : '',
		);

		$record = array_filter(
			$record,
			static function ( $value ) {
				return '' !== trim( (string) $value );
			}
		);

		/**
		 * Filter the Zoho record before it is sent.
		 *
		 * @param array<string,mixed> $record Zoho field => value.
		 * @param array<string,mixed> $lead   Raw lead values.
		 */
		return (array) apply_filters( 'b4u_demo_zoho_record', $record, $lead );
	}

	/**
	 * Send one lead through the active path.
	 *
	 * @param array<string,mixed> $lead Lead values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function deliver( array $lead ) {
		$mode = self::mode();

		if ( 'api' === $mode ) {
			return self::create_lead( $lead );
		}
		if ( 'webhook' === $mode ) {
			return self::send_webhook( $lead );
		}

		return array(
			'ok'      => false,
			'mode'    => 'none',
			'message' => 'Zoho is not connected yet.',
			'ref'     => '',
		);
	}

	/**
	 * Create a Lead with the CRM API.
	 *
	 * @param array<string,mixed> $lead Lead values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function create_lead( array $lead ) {
		$record = self::record( $lead );

		if ( empty( $record['Last_Name'] ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => 'Zoho needs a last name; the visitor gave none.',
				'ref'     => '',
			);
		}

		$result = self::api_post( $record );
		if ( is_wp_error( $result ) ) {
			update_option( 'b4u_demo_zoho_last_error', sanitize_text_field( $result->get_error_message() ), false );
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $result->get_error_message(),
				'ref'     => '',
			);
		}

		$item = ( isset( $result['data'][0] ) && is_array( $result['data'][0] ) ) ? $result['data'][0] : array();
		$code = isset( $item['code'] ) ? (string) $item['code'] : '';
		$ok   = in_array( $code, array( 'SUCCESS', 'DUPLICATE_DATA' ), true );
		$ref  = isset( $item['details']['id'] ) ? (string) $item['details']['id'] : '';

		if ( ! $ok ) {
			$detail = isset( $item['details']['api_name'] ) ? ' (' . $item['details']['api_name'] . ')' : '';
			$msg    = isset( $item['message'] ) ? (string) $item['message'] : 'Zoho rejected the record.';
			update_option( 'b4u_demo_zoho_last_error', sanitize_text_field( $msg . $detail ), false );

			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $msg . $detail,
				'ref'     => $ref,
			);
		}

		delete_option( 'b4u_demo_zoho_last_error' );

		return array(
			'ok'      => true,
			'mode'    => 'api',
			'message' => ( '' !== $ref ) ? 'Lead created in Zoho: ' . $ref : 'Lead created in Zoho.',
			'ref'     => $ref,
		);
	}

	/**
	 * POST one record to the Leads module, retrying once on an expired token.
	 *
	 * @param array<string,mixed> $record Field => value.
	 * @return array|WP_Error
	 */
	private static function api_post( array $record ) {
		$attempt = 0;

		do {
			$attempt++;
			$token = self::access_token( $attempt > 1 );
			if ( is_wp_error( $token ) ) {
				return $token;
			}

			$domain = (string) get_option( 'b4u_demo_zoho_api_domain', '' );
			if ( '' === $domain || ! preg_match( '#^https://[a-z0-9.\-]+$#i', $domain ) ) {
				$hosts  = self::hosts();
				$domain = 'https://' . $hosts['api'];
			}

			$res  = wp_remote_post(
				trailingslashit( $domain ) . 'crm/' . self::API_VERSION . '/Leads',
				array(
					'timeout' => 25,
					'headers' => array(
						'Authorization' => 'Zoho-oauthtoken ' . $token,
						'Content-Type'  => 'application/json',
					),
					'body'    => wp_json_encode( array( 'data' => array( $record ) ) ),
				)
			);
			$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );

			if ( 401 === $code && $attempt < 2 ) {
				continue; // The cached token was stale; the next pass forces a refresh.
			}

			return self::decode( $res );
		} while ( $attempt < 2 );

		return new WP_Error( 'b4u_api', 'Zoho API request failed.' );
	}

	/**
	 * Post the lead to a Zoho Flow / Zapier webhook.
	 *
	 * @param array<string,mixed> $lead Lead values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function send_webhook( array $lead ) {
		$url = self::webhook();

		if ( '' === $url || ! preg_match( '#^https://#i', $url ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'webhook',
				'message' => 'The webhook URL must start with https://',
				'ref'     => '',
			);
		}

		$res = wp_remote_post(
			$url,
			array(
				'timeout' => 20,
				'headers' => array( 'Content-Type' => 'application/json' ),
				'body'    => wp_json_encode( self::record( $lead ) ),
			)
		);

		if ( is_wp_error( $res ) ) {
			update_option( 'b4u_demo_zoho_last_error', sanitize_text_field( $res->get_error_message() ), false );
			return array(
				'ok'      => false,
				'mode'    => 'webhook',
				'message' => $res->get_error_message(),
				'ref'     => '',
			);
		}

		$code = (int) wp_remote_retrieve_response_code( $res );
		$ok   = $code > 0 && $code < 400;

		if ( ! $ok ) {
			update_option( 'b4u_demo_zoho_last_error', 'The webhook answered HTTP ' . $code, false );
		} else {
			delete_option( 'b4u_demo_zoho_last_error' );
		}

		return array(
			'ok'      => $ok,
			'mode'    => 'webhook',
			'message' => $ok ? 'Lead pushed to the webhook.' : 'The webhook answered HTTP ' . $code . '.',
			'ref'     => '',
		);
	}
}
