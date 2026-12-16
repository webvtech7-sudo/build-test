<?php
/**
 * Zoho CRM delivery: OAuth API, web-to-lead form and webhook.
 *
 * The client secret and the refresh token never leave the server. The browser
 * only ever sees an admin-post URL.
 *
 * Only the contact details of a lead — first name, last name, email, phone and
 * company — are mapped into the CRM record. Industry, city, what they do,
 * layout and the demo itself stay in the local lead table (and CSV), so the
 * Zoho record stays a plain contact and the local table stays the archive.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * All Zoho traffic for the demo plugin.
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

	/** API version used for record creation. */
	const API_VERSION = 'v8';

	/**
	 * The only logical fields this plugin hands to Zoho.
	 *
	 * @var array<int,string>
	 */
	const CONTACT_KEYS = array( 'first_name', 'last_name', 'email', 'phone', 'company', 'lead_source', 'industry' );

	/** Default Lead_Source value — a fixed marker, never visitor data. */
	const DEFAULT_LEAD_SOURCE = 'Demo Preview Form';

	/** Logical field => default Zoho API name. */
	const DEFAULT_API_MAP = array(
		'first_name'  => 'First_Name',
		'last_name'   => 'Last_Name',
		'email'       => 'Email',
		'phone'       => 'Phone',
		'company'     => 'Company',
		'lead_source' => 'Lead_Source',
		// The real Industry picklist field. If the org's picklist has no value
		// that matches, create_lead() retries with the label in Description
		// instead of losing the lead.
		'industry'    => 'Industry',
	);

	/** Logical field => default web-to-lead input name. */
	const DEFAULT_WEBFORM_MAP = array(
		'first_name'  => 'First Name',
		'last_name'   => 'Last Name',
		'email'       => 'Email',
		'phone'       => 'Phone',
		'company'     => 'Company',
		'lead_source' => 'Lead Source',
		'industry'    => 'Industry',
	);

	/**
	 * Read one Zoho option.
	 *
	 * @param string $key Short key (client_id, delivery, refresh_token …).
	 * @return string
	 */
	public static function opt( $key ) {
		return (string) get_option( 'b4u_demo_zoho_' . $key, '' );
	}

	/**
	 * Data centre code.
	 *
	 * @return string
	 */
	public static function dc() {
		$dc = self::opt( 'datacenter' );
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
	 * Which WordPress entry point receives Zoho's redirect.
	 *
	 * Some hosters and WAFs answer admin-post.php with a 403, which looks
	 * exactly like “Zoho will not connect”. The admin page itself is the
	 * fallback; both are handled by this plugin.
	 *
	 * @return string admin-post|admin
	 */
	public static function redirect_mode() {
		return 'admin' === self::opt( 'redirect_mode' ) ? 'admin' : 'admin-post';
	}

	/**
	 * OAuth redirect URI. Must match the Zoho API console byte for byte.
	 *
	 * An explicit override wins: paste whatever is registered in the Zoho
	 * console and the plugin will use that string, unchanged, in both the
	 * consent request and the token exchange.
	 *
	 * @return string
	 */
	public static function redirect_uri() {
		$custom = trim( self::opt( 'redirect_uri' ) );
		if ( '' !== $custom ) {
			return $custom;
		}

		$url = ( 'admin' === self::redirect_mode() )
			? admin_url( 'admin.php?page=build4u-demo&b4u_demo_zoho=callback' )
			: admin_url( 'admin-post.php?action=b4u_demo_zoho_callback' );

		// Zoho compares the string, so it must carry the scheme the site is
		// actually served over. Hosts that sit behind a proxy often report http
		// in admin_url() while the browser sits on https.
		if ( 0 === stripos( home_url(), 'https://' ) ) {
			$url = (string) preg_replace( '#^http://#i', 'https://', $url );
		}

		return $url;
	}

	/**
	 * Whether the effective redirect URI can actually be received here.
	 *
	 * @return bool
	 */
	public static function redirect_is_local() {
		$uri  = self::redirect_uri();
		$host = wp_parse_url( $uri, PHP_URL_HOST );
		$home = wp_parse_url( home_url(), PHP_URL_HOST );

		return is_string( $host ) && is_string( $home ) && strtolower( $host ) === strtolower( $home );
	}

	/**
	 * Scope requested from Zoho.
	 *
	 * @return string
	 */
	public static function scope() {
		return (string) apply_filters( 'b4u_demo_oauth_scope', 'ZohoCRM.modules.leads.CREATE' );
	}

	/**
	 * Is a refresh token stored?
	 *
	 * @return bool
	 */
	public static function is_connected() {
		return '' !== trim( self::opt( 'refresh_token' ) );
	}

	/**
	 * Is the OAuth client configured?
	 *
	 * @return bool
	 */
	public static function has_client() {
		return '' !== trim( self::opt( 'client_id' ) ) && '' !== trim( self::opt( 'client_secret' ) );
	}

	/**
	 * Which delivery path is live right now.
	 *
	 * @return string api|webhook|webform|none
	 */
	public static function mode() {
		$forced = self::opt( 'delivery' );

		if ( 'api' === $forced ) {
			return self::is_connected() ? 'api' : 'none';
		}
		if ( 'webform' === $forced ) {
			return '' !== trim( self::opt( 'form_id' ) ) ? 'webform' : 'none';
		}
		if ( 'webhook' === $forced ) {
			return '' !== trim( self::opt( 'webhook' ) ) ? 'webhook' : 'none';
		}

		// auto
		if ( self::is_connected() ) {
			return 'api';
		}
		if ( '' !== trim( self::opt( 'webhook' ) ) ) {
			return 'webhook';
		}
		if ( '' !== trim( self::opt( 'org_id' ) ) && '' !== trim( self::opt( 'form_id' ) ) ) {
			return 'webform';
		}
		return 'none';
	}

	/**
	 * Human label for a delivery mode.
	 *
	 * @return string
	 */
	public static function mode_label() {
		$map = array(
			'api'     => 'CRM API (OAuth)',
			'webhook' => 'Webhook',
			'webform' => 'Web-to-Lead form',
			'none'    => 'Nothing configured',
		);
		$mode = self::mode();
		return isset( $map[ $mode ] ) ? $map[ $mode ] : $map['none'];
	}

	/**
	 * Saved field map, merged over the defaults.
	 *
	 * @param string $column api|webform.
	 * @return array<string,string>
	 */
	public static function map( $column = 'api' ) {
		$defaults = ( 'webform' === $column ) ? self::DEFAULT_WEBFORM_MAP : self::DEFAULT_API_MAP;
		$saved    = get_option( 'webform' === $column ? 'b4u_demo_map_webform' : 'b4u_demo_map_api', array() );
		$saved    = is_array( $saved ) ? array_intersect_key( $saved, $defaults ) : array();

		return array_merge( $defaults, $saved );
	}

	/**
	 * The industry a visitor picked, as a short readable label.
	 *
	 * The demo stores the key (`saas`, `manufacturing`); Zoho is given the short
	 * name — "SaaS & IT", "Manufacturing" — because that is what reads well in a
	 * picklist or a description. An unknown or empty key returns an empty
	 * string, and the mapping is skipped by the caller.
	 *
	 * @param string $key Stored industry key, or an already-human label.
	 * @return string
	 */
	public static function industry_label( $key ) {
		$key = trim( (string) $key );

		if ( '' === $key ) {
			return '';
		}

		$short = class_exists( 'B4U_Demo_Blueprints' ) ? B4U_Demo_Blueprints::short_labels() : array();
		if ( isset( $short[ $key ] ) ) {
			return $short[ $key ];
		}

		// Already a label from an older row or a custom blueprint.
		return $key;
	}

	/**
	 * Contact-only values for one lead row.
	 *
	 * Everything the demo knows about the visitor beyond these five fields is
	 * deliberately dropped here: Zoho gets a contact, not a copy of the archive.
	 *
	 * @param array<string,mixed> $lead Lead row (name, email, phone, company).
	 * @return array<string,string>
	 */
	public static function contact_values( array $lead ) {
		$first = trim( (string) ( $lead['first_name'] ?? '' ) );
		$last  = trim( (string) ( $lead['last_name'] ?? '' ) );

		// A lead stored before 1.9.0 only has one name column; split it so old
		// rows still produce a sensible Zoho record.
		if ( '' === $first && '' === $last ) {
			$name  = trim( (string) ( $lead['name'] ?? '' ) );
			$parts = preg_split( '/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY );
			$parts = is_array( $parts ) ? $parts : array();

			// Zoho insists on a Last_Name, so a single-word name becomes the
			// last name instead of being repeated in both fields.
			if ( count( $parts ) > 1 ) {
				$last  = (string) array_pop( $parts );
				$first = implode( ' ', $parts );
			} else {
				$first = '';
				$last  = $parts ? (string) $parts[0] : '';
			}
		}

		$source = trim( (string) ( $lead['lead_source'] ?? '' ) );
		if ( '' === $source ) {
			$source = trim( self::opt( 'lead_source' ) );
		}
		if ( '' === $source ) {
			$source = self::DEFAULT_LEAD_SOURCE;
		}

		$values = array(
			'first_name'  => $first,
			'last_name'   => $last,
			'email'       => (string) ( $lead['email'] ?? '' ),
			'phone'       => (string) ( $lead['phone'] ?? '' ),
			'company'     => (string) ( $lead['company'] ?? '' ),
			'lead_source' => $source,
			'industry'    => self::industry_label( isset( $lead['industry'] ) ? (string) $lead['industry'] : '' ),
		);

		/**
		 * Filter the contact values before they leave the site.
		 *
		 * Keep the shape: only the five contact keys are mapped. Anything extra
		 * is ignored unless the field map is extended on purpose.
		 *
		 * @param array<string,string> $values Contact values.
		 * @param array<string,mixed>  $lead   Full lead row.
		 */
		return (array) apply_filters( 'b4u_demo_zoho_contact_values', $values, $lead );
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
		set_transient( 'b4u_demo_oauth_state_' . get_current_user_id(), $state, 10 * MINUTE_IN_SECONDS );

		$hosts = self::hosts();
		$args  = array(
			'scope'         => self::scope(),
			'client_id'     => self::opt( 'client_id' ),
			'response_type' => 'code',
			'access_type'   => 'offline',
			'prompt'        => 'consent',
			'redirect_uri'  => self::redirect_uri(),
			'state'         => $state,
		);

		return 'https://' . $hosts['accounts'] . '/oauth/v2/auth?' . http_build_query( $args, '', '&' );
	}

	/**
	 * Pull the authorisation code out of whatever the admin pasted.
	 *
	 * Accepts the bare code or the whole redirect URL Zoho produced.
	 *
	 * @param string $raw Pasted value.
	 * @return string
	 */
	public static function parse_code( $raw ) {
		$raw = trim( (string) $raw );
		if ( '' === $raw ) {
			return '';
		}

		if ( preg_match( '/[?&]code=([^&\s]+)/', $raw, $m ) ) {
			return urldecode( $m[1] );
		}

		return preg_match( '#^[A-Za-z0-9._\-]+$#', $raw ) ? $raw : '';
	}

	/**
	 * Validate the state token that Zoho echoed back.
	 *
	 * @param string $state State from the query string.
	 * @return bool
	 */
	public static function check_state( $state ) {
		$key      = 'b4u_demo_oauth_state_' . get_current_user_id();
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
					'client_id'     => self::opt( 'client_id' ),
					'client_secret' => self::opt( 'client_secret' ),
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
			return new WP_Error( 'b4u_oauth', 'Zoho did not return a refresh token (' . $reason . '). Check that the redirect URI matches this site exactly and that the client is allowed offline access.' );
		}

		update_option( 'b4u_demo_zoho_refresh_token', sanitize_text_field( $body['refresh_token'] ), false );
		if ( ! empty( $body['api_domain'] ) ) {
			update_option( 'b4u_demo_zoho_api_domain', esc_url_raw( $body['api_domain'] ), false );
		}
		update_option( 'b4u_demo_zoho_connected_at', time(), false );
		delete_transient( 'b4u_demo_zoho_token' );

		if ( ! empty( $body['access_token'] ) ) {
			$ttl = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
			set_transient( 'b4u_demo_zoho_token', sanitize_text_field( $body['access_token'] ), $ttl );
		}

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

		$refresh = trim( self::opt( 'refresh_token' ) );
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
					'client_id'     => self::opt( 'client_id' ),
					'client_secret' => self::opt( 'client_secret' ),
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
			update_option( 'b4u_demo_zoho_last_error', 'Token refresh failed: ' . sanitize_text_field( $reason ), false );
			return new WP_Error( 'b4u_token', 'Could not refresh the Zoho token (' . $reason . '). Reconnect the account.' );
		}

		$ttl   = isset( $body['expires_in'] ) ? max( 60, absint( $body['expires_in'] ) - 60 ) : 3000;
		$token = sanitize_text_field( $body['access_token'] );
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
	 * @param array<string,mixed> $values Logical contact values.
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
	 * Build a Zoho record from the contact values using the saved map.
	 *
	 * @param array<string,mixed> $values Values.
	 * @param string              $column api|webform.
	 * @return array<string,mixed>
	 */
	private static function record( array $values, $column = 'api' ) {
		$record = array();
		foreach ( self::map( $column ) as $key => $field ) {
			$field = trim( (string) $field );
			if ( '' === $field || ! in_array( $key, self::CONTACT_KEYS, true ) ) {
				continue;
			}
			$value = isset( $values[ $key ] ) ? (string) $values[ $key ] : '';
			if ( '' === $value ) {
				continue;
			}
			$record[ $field ] = $value;
		}
		return $record;
	}

	/**
	 * The same record with the industry moved out of the picklist.
	 *
	 * Zoho's `Industry` is a picklist: a value the org never defined fails the
	 * call with INVALID_DATA and takes the whole lead with it. The lead matters
	 * more than the field, so it is sent again with the label written to
	 * `Description` — plain text on every Zoho org — and the mapping is left
	 * untouched for the next visitor.
	 *
	 * @param array<string,mixed> $record Record built from the map.
	 * @param array<string,mixed> $values Contact values.
	 * @param string              $column api|webform.
	 * @return array<string,mixed>|null
	 */
	private static function industry_fallback( array $record, array $values, $column = 'api' ) {
		$map   = self::map( $column );
		$field = isset( $map['industry'] ) ? trim( (string) $map['industry'] ) : '';
		$label = isset( $values['industry'] ) ? trim( (string) $values['industry'] ) : '';

		if ( '' === $field || 'Description' === $field || '' === $label || empty( $record[ $field ] ) ) {
			return null;
		}

		unset( $record[ $field ] );
		$record['Description'] = $label;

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
			// Looked like a rejected picklist value? Send the lead again with
			// the industry as plain text so it is not lost.
			$retry = self::industry_fallback( $record, $values, 'api' );
			if ( $retry ) {
				$second = self::api_post( $retry );
				if ( ! is_wp_error( $second ) ) {
					$again = isset( $second['data'][0] ) && is_array( $second['data'][0] ) ? $second['data'][0] : array();
					$code2 = isset( $again['code'] ) ? (string) $again['code'] : '';
					if ( in_array( $code2, array( 'SUCCESS', 'DUPLICATE_DATA' ), true ) ) {
						update_option( 'b4u_demo_zoho_last_note', 'The Zoho Industry picklist had no matching value, so the lead was created with the industry in Description.', false );
						$ref = isset( $again['details']['id'] ) ? (string) $again['details']['id'] : '';

						return array(
							'ok'      => true,
							'mode'    => 'api',
							'ref'     => $ref,
							'note'    => 'industry_as_description',
							'message' => '' !== $ref ? 'Lead created: ' . $ref . ' (industry sent as Description)' : 'Lead created (industry sent as Description).',
						);
					}
				}
			}

			$detail = isset( $item['details']['api_name'] ) ? ' (' . $item['details']['api_name'] . ')' : '';
			$msg    = isset( $item['message'] ) ? (string) $item['message'] : 'Zoho rejected the record.';
			update_option( 'b4u_demo_zoho_last_error', sanitize_text_field( $msg . $detail ), false );
			return array(
				'ok'      => false,
				'mode'    => 'api',
				'message' => $msg . $detail,
			);
		}

		delete_option( 'b4u_demo_zoho_last_error' );
		$ref = isset( $item['details']['id'] ) ? (string) $item['details']['id'] : '';

		return array(
			'ok'      => true,
			'mode'    => 'api',
			'ref'     => $ref,
			'message' => '' !== $ref ? 'Lead created: ' . $ref : 'Lead created.',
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
	 * Push the contact to a Zoho Flow / Zapier webhook.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function send_webhook( array $values ) {
		$payload = self::record( $values, 'api' );
		$url     = trim( self::opt( 'webhook' ) );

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
			'message' => $ok ? 'Contact pushed to the webhook.' : 'The webhook rejected the contact.',
		);
	}

	/**
	 * Push the contact through a Zoho Web-to-Lead form.
	 *
	 * @param array<string,mixed> $values Values.
	 * @return array{ok:bool,mode:string,message:string}
	 */
	public static function send_webform( array $values ) {
		$record = self::record( $values, 'webform' );

		$res = self::webform_post( $record );
		if ( self::webform_ok( $res ) ) {
			return array(
				'ok'      => true,
				'mode'    => 'webform',
				'message' => 'Contact created with the Zoho webform.',
			);
		}

		// Same safety net as the API path: an Industry value the picklist does
		// not know turns the post into an error page, so try once more with the
		// label written to Description.
		$retry = self::industry_fallback( $record, $values, 'webform' );
		if ( $retry ) {
			$again = self::webform_post( $retry );
			if ( self::webform_ok( $again ) ) {
				update_option( 'b4u_demo_zoho_last_note', 'The Zoho Industry picklist had no matching value, so the contact was created with the industry in Description.', false );

				return array(
					'ok'      => true,
					'mode'    => 'webform',
					'note'    => 'industry_as_description',
					'message' => 'Contact created with the industry in Description.',
				);
			}
		}

		return array(
			'ok'      => false,
			'mode'    => 'webform',
			'message' => 'Zoho did not accept the webform post.',
		);
	}

	/**
	 * POST one web-to-lead body.
	 *
	 * @param array<string,mixed> $record Field => value.
	 * @return array|WP_Error
	 */
	private static function webform_post( array $record ) {
		$hosts = self::hosts();
		$body  = array_merge(
			$record,
			array(
				'xnQsjsdp'   => self::opt( 'org_id' ),
				'xmIwtLD'    => self::opt( 'form_id' ),
				'actionType' => (string) apply_filters( 'b4u_demo_action_type', 'Leads' ),
				'returnURL'  => home_url( '/' ),
			)
		);

		return wp_remote_post( 'https://' . $hosts['crm'] . '/crm/WebToLeadForm', array( 'timeout' => 25, 'body' => $body ) );
	}

	/**
	 * Zoho answers a web-to-lead post with a page, not a code: a 2xx that says
	 * "Invalid data" is still a lost lead.
	 *
	 * @param array|WP_Error $res Response.
	 * @return bool
	 */
	private static function webform_ok( $res ) {
		if ( is_wp_error( $res ) ) {
			return false;
		}

		$code = (int) wp_remote_retrieve_response_code( $res );
		if ( $code < 200 || $code >= 400 ) {
			return false;
		}

		$body = (string) wp_remote_retrieve_body( $res );
		foreach ( array( 'INVALID_DATA', 'Invalid data', 'not a valid' ) as $marker ) {
			if ( false !== stripos( $body, $marker ) ) {
				return false;
			}
		}

		return true;
	}
}
