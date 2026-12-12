<?php
/**
 * Zoho delivery: OAuth API, web-to-lead webform and webhook.
 *
 * The client secret and the refresh token never leave the server. The browser
 * only ever receives the REST route URL and, if CAPTCHA is on, the public site
 * key.
 *
 * @package Build4U_Audit
 */

defined( 'ABSPATH' ) || exit;

/**
 * All Zoho traffic for the audit plugin.
 */
final class B4U_Zoho {

	/** Token / API host map per data centre. */
	const HOSTS = array(
		'in'     => array( 'accounts' => 'accounts.zoho.in', 'api' => 'www.zohoapis.in', 'crm' => 'crm.zoho.in' ),
		'com'    => array( 'accounts' => 'accounts.zoho.com', 'api' => 'www.zohoapis.com', 'crm' => 'crm.zoho.com' ),
		'eu'     => array( 'accounts' => 'accounts.zoho.eu', 'api' => 'www.zohoapis.eu', 'crm' => 'crm.zoho.eu' ),
		'com.au' => array( 'accounts' => 'accounts.zoho.com.au', 'api' => 'www.zohoapis.com.au', 'crm' => 'crm.zoho.com.au' ),
		'jp'     => array( 'accounts' => 'accounts.zoho.jp', 'api' => 'www.zohoapis.jp', 'crm' => 'crm.zoho.jp' ),
	);

	/** API version used for record creation. */
	const API_VERSION = 'v8';

	/** Logical field => default Zoho API name. */
	const DEFAULT_API_MAP = array(
		'first_name'  => 'First_Name',
		'last_name'   => 'Last_Name',
		'company'     => 'Company',
		'phone'       => 'Phone',
		'email'       => 'Email',
		'lead_source' => 'Lead_Source',
		'description' => 'Description',
		'score'       => '',
	);

	/** Logical field => default web-to-lead input name. */
	const DEFAULT_WEBFORM_MAP = array(
		'first_name'  => 'First Name',
		'last_name'   => 'Last Name',
		'company'     => 'Company',
		'phone'       => 'Phone',
		'email'       => 'Email',
		'lead_source' => 'Lead Source',
		'description' => 'Description',
		'score'       => '',
	);

	/**
	 * Data centre code.
	 *
	 * @return string
	 */
	public static function dc() {
		$dc = (string) B4U_Audit_Plugin::opt( 'datacenter' );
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
		return admin_url( 'admin-post.php?action=b4u_zoho_callback' );
	}

	/**
	 * Scope requested from Zoho.
	 *
	 * @return string
	 */
	public static function scope() {
		return (string) apply_filters( 'b4u_audit_oauth_scope', 'ZohoCRM.modules.leads.CREATE' );
	}

	/**
	 * Is a refresh token stored?
	 *
	 * @return bool
	 */
	public static function is_connected() {
		return '' !== (string) B4U_Audit_Plugin::opt( 'refresh_token' );
	}

	/**
	 * Is the OAuth client configured?
	 *
	 * @return bool
	 */
	public static function has_client() {
		return '' !== (string) B4U_Audit_Plugin::opt( 'client_id' ) && '' !== (string) B4U_Audit_Plugin::opt( 'client_secret' );
	}

	/**
	 * Which delivery path is live right now.
	 *
	 * @return string api|webhook|webform|none
	 */
	public static function mode() {
		$forced = (string) B4U_Audit_Plugin::opt( 'delivery' );

		if ( 'api' === $forced ) {
			return self::is_connected() ? 'api' : 'none';
		}
		if ( 'webform' === $forced ) {
			return '' !== (string) B4U_Audit_Plugin::opt( 'form_id' ) ? 'webform' : 'none';
		}
		if ( 'webhook' === $forced ) {
			return '' !== (string) B4U_Audit_Plugin::opt( 'webhook' ) ? 'webhook' : 'none';
		}

		// auto
		if ( self::is_connected() ) {
			return 'api';
		}
		if ( '' !== (string) B4U_Audit_Plugin::opt( 'webhook' ) ) {
			return 'webhook';
		}
		if ( '' !== (string) B4U_Audit_Plugin::opt( 'org_id' ) && '' !== (string) B4U_Audit_Plugin::opt( 'form_id' ) ) {
			return 'webform';
		}
		return 'none';
	}

	/**
	 * Saved field map, merged over the defaults.
	 *
	 * @param string $column api|webform.
	 * @return array<string,string>
	 */
	public static function map( $column = 'api' ) {
		$defaults = ( 'webform' === $column ) ? self::DEFAULT_WEBFORM_MAP : self::DEFAULT_API_MAP;
		$saved    = get_option( 'webform' === $column ? 'b4u_map_webform' : 'b4u_map_api', array() );
		return array_merge( $defaults, is_array( $saved ) ? array_intersect_key( $saved, $defaults ) : array() );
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
		set_transient( 'b4u_oauth_state_' . get_current_user_id(), $state, 10 * MINUTE_IN_SECONDS );

		$hosts = self::hosts();
		$args  = array(
			'scope'         => self::scope(),
			'client_id'     => (string) B4U_Audit_Plugin::opt( 'client_id' ),
			'response_type' => 'code',
			'access_type'   => 'offline',
			'prompt'        => 'consent',
			'redirect_uri'  => self::redirect_uri(),
			'state'         => $state,
		);

		return 'https://' . $hosts['accounts'] . '/oauth/v2/auth?' . http_build_query( $args, '', '&' );
	}

	/**
	 * Validate the state token that Zoho echoed back.
	 *
	 * @param string $state State from the query string.
	 * @return bool
	 */
	public static function check_state( $state ) {
		$expected = get_transient( 'b4u_oauth_state_' . get_current_user_id() );
		delete_transient( 'b4u_oauth_state_' . get_current_user_id() );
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
					'client_id'     => (string) B4U_Audit_Plugin::opt( 'client_id' ),
					'client_secret' => (string) B4U_Audit_Plugin::opt( 'client_secret' ),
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
			return new WP_Error( 'b4u_oauth', 'Zoho did not return a refresh token (' . $reason . '). Check the redirect URI and that access_type=offline is allowed.' );
		}

		update_option( 'b4u_zoho_refresh_token', sanitize_text_field( $body['refresh_token'] ), false );
		if ( ! empty( $body['api_domain'] ) ) {
			update_option( 'b4u_zoho_api_domain', esc_url_raw( $body['api_domain'] ), false );
		}
		update_option( 'b4u_zoho_connected_at', time(), false );
		delete_transient( 'b4u_zoho_token' );

		if ( ! empty( $body['access_token'] ) ) {
			$ttl = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
			set_transient( 'b4u_zoho_token', sanitize_text_field( $body['access_token'] ), $ttl );
		}

		return true;
	}

	/**
	 * Forget the refresh token and any cached access token.
	 */
	public static function disconnect() {
		delete_option( 'b4u_zoho_refresh_token' );
		delete_option( 'b4u_zoho_api_domain' );
		delete_option( 'b4u_zoho_connected_at' );
		delete_option( 'b4u_zoho_last_error' );
		delete_transient( 'b4u_zoho_token' );
	}

	/**
	 * Return a usable access token, refreshing it when needed.
	 *
	 * @param bool $force Ignore the cache.
	 * @return string|WP_Error
	 */
	public static function access_token( $force = false ) {
		if ( ! $force ) {
			$cached = get_transient( 'b4u_zoho_token' );
			if ( is_string( $cached ) && '' !== $cached ) {
				return $cached;
			}
		}

		$refresh = (string) B4U_Audit_Plugin::opt( 'refresh_token' );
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
					'client_id'     => (string) B4U_Audit_Plugin::opt( 'client_id' ),
					'client_secret' => (string) B4U_Audit_Plugin::opt( 'client_secret' ),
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
			update_option( 'b4u_zoho_last_error', 'Token refresh failed: ' . sanitize_text_field( $reason ), false );
			return new WP_Error( 'b4u_token', 'Could not refresh the Zoho token (' . $reason . '). Reconnect the account.' );
		}

		$ttl = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
		$token = sanitize_text_field( $body['access_token'] );
		set_transient( 'b4u_zoho_token', $token, $ttl );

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
		$body = json_decode( $raw, true );
		if ( ! is_array( $body ) ) {
			return new WP_Error( 'b4u_json', 'Zoho returned an unreadable response.' );
		}
		return $body;
	}

	/* ------------------------------------------------------------------
	 * Delivery
	 * --------------------------------------------------------------- */

	/**
	 * Send one lead through the active path.
	 *
	 * @param array<string,mixed> $values Logical values (first_name…description, score).
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function deliver( array $values ) {
		$mode = self::mode();

		if ( 'api' === $mode ) {
			return self::create_lead( $values );
		}
		if ( 'webhook' === $mode ) {
			return self::send_webhook( $values );
		}
		if ( 'webform' === $mode ) {
			return self::send_webform( $values );
		}

		return array(
			'ok'      => false,
			'mode'    => 'none',
			'message' => 'No Zoho destination is configured yet.',
		);
	}

	/**
	 * Build a Zoho record from the logical values using the saved map.
	 *
	 * @param array<string,mixed> $values Values.
	 * @param string              $column api|webform.
	 * @return array<string,mixed>
	 */
	private static function record( array $values, $column = 'api' ) {
		$record = array();
		foreach ( self::map( $column ) as $key => $field ) {
			$field = trim( (string) $field );
			if ( '' === $field || ! isset( $values[ $key ] ) || '' === $values[ $key ] ) {
				continue;
			}
			$record[ $field ] = $values[ $key ];
		}
		return $record;
	}

	/**
	 * Create a Lead with the CRM API.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function create_lead( array $values ) {
		$record = self::record( $values, 'api' );

		$last_key = trim( (string) self::map( 'api' )['last_name'] );
		if ( '' === $last_key || empty( $record[ $last_key ] ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => 'Zoho needs a Last_Name. Check the field mapping.',
			);
		}

		$result = self::api_post( $record );
		if ( is_wp_error( $result ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $result->get_error_message(),
			);
		}

		$item = isset( $result['data'][0] ) && is_array( $result['data'][0] ) ? $result['data'][0] : array();
		$code = isset( $item['code'] ) ? (string) $item['code'] : '';
		$ok   = in_array( $code, array( 'SUCCESS', 'DUPLICATE_DATA' ), true );

		if ( ! $ok ) {
			$detail = isset( $item['details']['api_name'] ) ? ' (' . $item['details']['api_name'] . ')' : '';
			$msg    = isset( $item['message'] ) ? $item['message'] : 'Zoho rejected the record.';
			update_option( 'b4u_zoho_last_error', sanitize_text_field( $msg . $detail ), false );
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $msg . $detail,
			);
		}

		delete_option( 'b4u_zoho_last_error' );

		return array(
			'ok'      => true,
			'mode'    => 'api',
			'message' => isset( $item['details']['id'] ) ? 'Lead created: ' . $item['details']['id'] : 'Lead created.',
		);
	}

	/**
	 * POST one record to a CRM module, retrying once on an expired token.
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

			$domain = (string) get_option( 'b4u_zoho_api_domain', '' );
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
				continue; // cached token was stale; access_token( true ) refreshes it
			}

			$body = self::decode( $res );
			if ( is_wp_error( $body ) ) {
				return $body;
			}
			return $body;
		} while ( $attempt < 2 );

		return new WP_Error( 'b4u_api', 'Zoho API request failed.' );
	}

	/**
	 * Push the lead to a Zoho Flow / Zapier webhook.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function send_webhook( array $values ) {
		$payload = self::record( $values, 'api' );
		$url     = (string) B4U_Audit_Plugin::opt( 'webhook' );

		$res = wp_remote_post(
			$url,
			array(
				'timeout' => 20,
				'headers' => array( 'Content-Type' => 'application/json' ),
				'body'    => wp_json_encode( $payload ),
			)
		);

		$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		$ok   = $code > 0 && $code < 400;

		return array(
			'ok'      => $ok,
			'mode'    => 'webhook',
			'message' => $ok ? 'Lead pushed to the webhook.' : 'The webhook rejected the lead.',
		);
	}

	/**
	 * Push the lead through a Zoho Web-to-Lead form.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function send_webform( array $values ) {
		$record = self::record( $values, 'webform' );
		$hosts  = self::hosts();

		$body = array_merge(
			$record,
			array(
				'xnQsjsdp'   => (string) B4U_Audit_Plugin::opt( 'org_id' ),
				'xmIwtLD'    => (string) B4U_Audit_Plugin::opt( 'form_id' ),
				'actionType' => (string) apply_filters( 'b4u_audit_action_type', 'Leads' ),
				'returnURL'  => home_url( '/' ),
			)
		);

		$res  = wp_remote_post( 'https://' . $hosts['crm'] . '/crm/WebToLeadForm', array( 'timeout' => 25, 'body' => $body ) );
		$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		$ok   = $code > 0 && $code < 400;

		return array(
			'ok'      => $ok,
			'mode'    => 'webform',
			'message' => $ok ? 'Lead created with the Zoho webform.' : 'Zoho did not accept the webform post.',
		);
	}
}
