<?php
/**
 * Zoho delivery for captured demo leads — same shape as the audit plugin.
 *
 * Three transports, picked in **Demo Next → Zoho CRM**:
 *
 *  - Zoho CRM API (OAuth): Client ID + Client Secret from the Zoho API console,
 *    one Connect click, refresh token stored server-side.
 *  - Zoho Flow / Zapier webhook: a catch-hook URL, JSON body.
 *  - Zoho Web-to-Lead form: the two hidden values from the embed code.
 *
 * "Automatic" uses whichever is configured, in that order. The secret and the
 * refresh token never leave the server; the browser only ever gets the REST
 * route and the public config.
 *
 * @package Build4U_Demo_Next
 */

defined( 'ABSPATH' ) || exit;

/**
 * All Zoho traffic for Demo Next.
 */
final class B4U_Demo_Next_Zoho {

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
		'email'       => 'Email',
		'phone'       => 'Phone',
		'company'     => 'Company',
		'city'        => 'City',
		'lead_source' => 'Lead_Source',
		'description' => 'Description',
		'layout'      => '',
	);

	/** Logical field => default web-to-lead input name. */
	const DEFAULT_WEBFORM_MAP = array(
		'first_name'  => 'First Name',
		'last_name'   => 'Last Name',
		'email'       => 'Email',
		'phone'       => 'Phone',
		'company'     => 'Company',
		'city'        => 'City',
		'lead_source' => 'Lead Source',
		'description' => 'Description',
		'layout'      => '',
	);

	/**
	 * Data centre code, falling back to India.
	 *
	 * @return string
	 */
	public static function dc() {
		$dc = (string) B4U_Demo_Next_Plugin::opt( 'zoho_datacenter' );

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
		return (string) apply_filters( 'b4u_demo_next_zoho_redirect_uri', admin_url( 'admin-post.php?action=b4u_demo_next_zoho_callback' ) );
	}

	/**
	 * Normalise a grant code pasted out of the API console.
	 *
	 * Zoho codes are dot-separated and sometimes arrive wrapped in quotes or
	 * with a trailing newline from the copy button.
	 *
	 * @param string $code Raw input.
	 * @return string
	 */
	public static function clean_code( $code ) {
		$code = trim( (string) $code );
		$code = trim( $code, "\"'" );
		$code = preg_replace( '/\s+/', '', $code );

		return (string) $code;
	}

	/**
	 * Scope requested from Zoho.
	 *
	 * @return string
	 */
	public static function scope() {
		return (string) apply_filters( 'b4u_demo_next_zoho_scope', 'ZohoCRM.modules.leads.CREATE' );
	}

	/**
	 * Is a refresh token stored?
	 *
	 * @return bool
	 */
	public static function is_connected() {
		return '' !== (string) get_option( 'b4u_demo_next_zoho_refresh_token', '' );
	}

	/**
	 * Are the OAuth client credentials filled in?
	 *
	 * @return bool
	 */
	public static function has_client() {
		return '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_id' ) && '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_secret' );
	}

	/**
	 * Webhook URL, if one was saved.
	 *
	 * @return string
	 */
	public static function webhook() {
		return trim( (string) B4U_Demo_Next_Plugin::opt( 'zoho_webhook' ) );
	}

	/**
	 * Which delivery path is live right now.
	 *
	 * @return string api|webhook|webform|none
	 */
	public static function mode() {
		$forced = (string) B4U_Demo_Next_Plugin::opt( 'zoho_delivery' );

		if ( 'api' === $forced ) {
			return self::is_connected() ? 'api' : 'none';
		}
		if ( 'webform' === $forced ) {
			$ready = '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_org_id' )
				&& '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_form_id' );
			return $ready ? 'webform' : 'none';
		}
		if ( 'webhook' === $forced ) {
			return '' !== self::webhook() ? 'webhook' : 'none';
		}

		// auto
		if ( self::is_connected() ) {
			return 'api';
		}
		if ( '' !== self::webhook() ) {
			return 'webhook';
		}
		if ( '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_org_id' ) && '' !== (string) B4U_Demo_Next_Plugin::opt( 'zoho_form_id' ) ) {
			return 'webform';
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
			return 'Zoho Flow / Zapier webhook';
		}
		if ( 'webform' === $mode ) {
			return 'Zoho Web-to-Lead form';
		}

		return 'Not configured yet';
	}

	/**
	 * Saved field map, merged over the defaults.
	 *
	 * @param string $column api|webform.
	 * @return array<string,string>
	 */
	public static function map( $column = 'api' ) {
		$defaults = ( 'webform' === $column ) ? self::DEFAULT_WEBFORM_MAP : self::DEFAULT_API_MAP;
		$saved    = get_option( 'webform' === $column ? 'b4u_demo_next_map_webform' : 'b4u_demo_next_map_api', array() );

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
			return new WP_Error( 'b4u_no_client', 'Add the Client ID and Client Secret first, then press Save.' );
		}

		$state = wp_generate_password( 32, false );
		set_transient( 'b4u_demo_next_zoho_state_' . get_current_user_id(), $state, 10 * MINUTE_IN_SECONDS );

		$hosts = self::hosts();
		$args  = array(
			'scope'         => self::scope(),
			'client_id'     => (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_id' ),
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
		$key      = 'b4u_demo_next_zoho_state_' . get_current_user_id();
		$expected = get_transient( $key );
		delete_transient( $key );

		return is_string( $expected ) && '' !== $expected && hash_equals( $expected, (string) $state );
	}

	/**
	 * Swap an authorisation code for a refresh token.
	 *
	 * @param string $code        Authorisation code.
	 * @param bool   $self_client True when the code came from the API console's
	 *                            Self Client tab — that exchange sends no
	 *                            redirect URI, which is the point of using it.
	 * @return true|WP_Error
	 */
	public static function exchange_code( $code, $self_client = false ) {
		$hosts  = self::hosts();
		$fields = array(
			'grant_type'    => 'authorization_code',
			'client_id'     => (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_id' ),
			'client_secret' => (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_secret' ),
			'code'          => $code,
		);

		if ( ! $self_client ) {
			$fields['redirect_uri'] = self::redirect_uri();
		}

		$res = wp_remote_post(
			'https://' . $hosts['accounts'] . '/oauth/v2/token',
			array(
				'timeout' => 25,
				'body'    => $fields,
			)
		);

		$body = self::decode( $res );
		if ( is_wp_error( $body ) ) {
			return $body;
		}

		if ( empty( $body['refresh_token'] ) ) {
			$reason = isset( $body['error'] ) ? $body['error'] : 'no refresh token returned';
			update_option( 'b4u_demo_next_zoho_last_error', 'Token exchange failed: ' . sanitize_text_field( (string) $reason ), false );
			return new WP_Error( 'b4u_oauth', 'Zoho did not return a refresh token (' . $reason . '). A grant code is single-use and expires in a few minutes — generate a fresh one and paste it straight away.' );
		}

		update_option( 'b4u_demo_next_zoho_refresh_token', sanitize_text_field( $body['refresh_token'] ), false );
		if ( ! empty( $body['api_domain'] ) ) {
			update_option( 'b4u_demo_next_zoho_api_domain', esc_url_raw( $body['api_domain'] ), false );
		}
		update_option( 'b4u_demo_next_zoho_connected_at', time(), false );
		delete_option( 'b4u_demo_next_zoho_last_error' );
		delete_transient( 'b4u_demo_next_zoho_token' );

		if ( ! empty( $body['access_token'] ) ) {
			$ttl = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
			set_transient( 'b4u_demo_next_zoho_token', sanitize_text_field( $body['access_token'] ), $ttl );
		}

		return true;
	}

	/**
	 * Forget the refresh token and any cached access token.
	 */
	public static function disconnect() {
		delete_option( 'b4u_demo_next_zoho_refresh_token' );
		delete_option( 'b4u_demo_next_zoho_api_domain' );
		delete_option( 'b4u_demo_next_zoho_connected_at' );
		delete_option( 'b4u_demo_next_zoho_last_error' );
		delete_transient( 'b4u_demo_next_zoho_token' );
	}

	/**
	 * Return a usable access token, refreshing it when needed.
	 *
	 * @param bool $force Ignore the cache.
	 * @return string|WP_Error
	 */
	public static function access_token( $force = false ) {
		if ( ! $force ) {
			$cached = get_transient( 'b4u_demo_next_zoho_token' );
			if ( is_string( $cached ) && '' !== $cached ) {
				return $cached;
			}
		}

		$refresh = (string) get_option( 'b4u_demo_next_zoho_refresh_token', '' );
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
					'client_id'     => (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_id' ),
					'client_secret' => (string) B4U_Demo_Next_Plugin::opt( 'zoho_client_secret' ),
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
			update_option( 'b4u_demo_next_zoho_last_error', 'Token refresh failed: ' . sanitize_text_field( (string) $reason ), false );
			return new WP_Error( 'b4u_token', 'Could not refresh the Zoho token (' . $reason . '). Reconnect the account.' );
		}

		$ttl   = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
		$token = sanitize_text_field( (string) $body['access_token'] );
		set_transient( 'b4u_demo_next_zoho_token', $token, $ttl );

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
	 * Send one lead through the active path.
	 *
	 * @param array<string,mixed> $values Logical values (first_name … layout).
	 * @return array{ok:bool,mode:string,message:string,ref:string}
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
			'ref'     => '',
		);
	}

	/**
	 * Split a full name the way Zoho wants it: Last_Name is mandatory.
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
			if ( '' === $field || ! isset( $values[ $key ] ) || '' === trim( (string) $values[ $key ] ) ) {
				continue;
			}
			$record[ $field ] = (string) $values[ $key ];
		}

		return $record;
	}

	/**
	 * Create a Lead with the CRM API.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function create_lead( array $values ) {
		$record = self::record( $values, 'api' );

		$last_key = trim( (string) self::map( 'api' )['last_name'] );
		if ( '' === $last_key || empty( $record[ $last_key ] ) ) {
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => 'Zoho needs a Last_Name. Check the field mapping.',
				'ref'     => '',
			);
		}

		$result = self::api_post( $record );
		if ( is_wp_error( $result ) ) {
			update_option( 'b4u_demo_next_zoho_last_error', sanitize_text_field( $result->get_error_message() ), false );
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
			update_option( 'b4u_demo_next_zoho_last_error', sanitize_text_field( $msg . $detail ), false );

			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $msg . $detail,
				'ref'     => $ref,
			);
		}

		delete_option( 'b4u_demo_next_zoho_last_error' );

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

			$domain = (string) get_option( 'b4u_demo_next_zoho_api_domain', '' );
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
	 * Push the lead to a Zoho Flow / Zapier webhook.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function send_webhook( array $values ) {
		$payload = self::record( $values, 'api' );
		$url     = self::webhook();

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
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $res ) ) {
			update_option( 'b4u_demo_next_zoho_last_error', sanitize_text_field( $res->get_error_message() ), false );
			return array(
				'ok'      => false,
				'mode'    => 'webhook',
				'message' => $res->get_error_message(),
				'ref'     => '',
			);
		}

		$code = (int) wp_remote_retrieve_response_code( $res );
		$ok   = $code > 0 && $code < 400;

		if ( $ok ) {
			delete_option( 'b4u_demo_next_zoho_last_error' );
		} else {
			update_option( 'b4u_demo_next_zoho_last_error', 'The webhook answered HTTP ' . $code, false );
		}

		return array(
			'ok'      => $ok,
			'mode'    => 'webhook',
			'message' => $ok ? 'Lead pushed to the webhook.' : 'The webhook answered HTTP ' . $code . '.',
			'ref'     => '',
		);
	}

	/**
	 * Push the lead through a Zoho Web-to-Lead form.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string,ref:string}
	 */
	public static function send_webform( array $values ) {
		$record = self::record( $values, 'webform' );
		$hosts  = self::hosts();

		$body = array_merge(
			$record,
			array(
				'xnQsjsdp'   => (string) B4U_Demo_Next_Plugin::opt( 'zoho_org_id' ),
				'xmIwtLD'    => (string) B4U_Demo_Next_Plugin::opt( 'zoho_form_id' ),
				'actionType' => (string) apply_filters( 'b4u_demo_next_zoho_action_type', 'Leads' ),
				'returnURL'  => home_url( '/' ),
			)
		);

		$res  = wp_remote_post( 'https://' . $hosts['crm'] . '/crm/WebToLeadForm', array( 'timeout' => 25, 'body' => $body ) );
		$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
		$ok   = $code > 0 && $code < 400;

		if ( $ok ) {
			delete_option( 'b4u_demo_next_zoho_last_error' );
		} else {
			update_option( 'b4u_demo_next_zoho_last_error', 'Zoho did not accept the webform post (HTTP ' . $code . ')', false );
		}

		return array(
			'ok'      => $ok,
			'mode'    => 'webform',
			'message' => $ok ? 'Lead created with the Zoho webform.' : 'Zoho did not accept the webform post (HTTP ' . $code . ').',
			'ref'     => '',
		);
	}
}
