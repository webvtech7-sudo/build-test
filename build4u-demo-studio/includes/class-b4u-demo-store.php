<?php
/**
 * Lead storage and the non-repeating layout picker.
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Table access.
 */
final class B4U_Demo_Store {

	/** Schema version. */
	const DB_VERSION = '1.0.0';

	/** Hero variants. */
	const HERO_STYLES = 3;

	/** Section-order variants. */
	const ORDERS = 3;

	/**
	 * Table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'b4u_demo_leads';
	}

	/**
	 * Create or upgrade the table.
	 */
	public static function install() {
		global $wpdb;

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL,
			email varchar(160) NOT NULL,
			company varchar(160) NOT NULL,
			industry varchar(40) NOT NULL,
			layout_hash varchar(40) NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY created_at (created_at),
			KEY layout_hash (layout_hash)
		) {$charset};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		update_option( 'b4u_demo_db_version', self::DB_VERSION );
	}

	/**
	 * Insert one lead.
	 *
	 * @param array<string,string> $row Row values.
	 * @return int Insert id, 0 on failure.
	 */
	public static function insert( array $row ) {
		global $wpdb;

		$ok = $wpdb->insert(
			self::table(),
			array(
				'name'        => $row['name'],
				'email'       => $row['email'],
				'company'     => $row['company'],
				'industry'    => $row['industry'],
				'city'        => isset( $row['city'] ) ? $row['city'] : '',
				'focus'       => isset( $row['focus'] ) ? $row['focus'] : '',
				'layout_hash' => $row['layout_hash'],
				'created_at'  => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $ok ? (int) $wpdb->insert_id : 0;
	}

	/**
	 * Latest leads.
	 *
	 * @param int $limit Row limit.
	 * @return array<int,object>
	 */
	public static function all( $limit = 200 ) {
		global $wpdb;

		if ( ! self::exists() ) {
			return array();
		}

		$table = self::table();
		$limit = max( 1, min( 5000, (int) $limit ) );

		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} ORDER BY id DESC LIMIT %d", $limit ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * Total lead count.
	 *
	 * @return int
	 */
	public static function total() {
		global $wpdb;

		if ( ! self::exists() ) {
			return 0;
		}

		$table = self::table();

		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Does the table exist yet?
	 *
	 * @return bool
	 */
	public static function exists() {
		global $wpdb;

		static $cached = null;
		if ( null !== $cached ) {
			return $cached;
		}

		$table  = self::table();
		$found  = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
		$cached = ( $found === $table );

		return $cached;
	}

	/**
	 * Pick the next combination of style + layout.
	 *
	 * Walks the full grid of palette x type x shape x hero x order, returns the
	 * first combination nobody has received, and otherwise the least-used one.
	 * With the shipped presets that is 540 combinations, so a busy month still
	 * never repeats a look.
	 *
	 * @return array<string,mixed>
	 */
	public static function next_layout() {
		global $wpdb;

		$counts = array();
		if ( self::exists() ) {
			$table = self::table();
			$rows  = $wpdb->get_results( "SELECT layout_hash, COUNT(*) AS total FROM {$table} GROUP BY layout_hash" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( is_array( $rows ) ) {
				foreach ( $rows as $row ) {
					$counts[ (string) $row->layout_hash ] = (int) $row->total;
				}
			}
		}

		$palettes = B4U_Demo_Styles::ordered( 'palettes' );
		$types    = B4U_Demo_Styles::ordered( 'types' );
		$shapes   = B4U_Demo_Styles::ordered( 'shapes' );
		$navs     = B4U_Demo_Styles::ordered( 'navs' );

		$best      = null;
		$best_rank = null;

		// Loop order decides what changes between two leads. Palette varies
		// fastest, then the hero, then the header arrangement, then type, then
		// section order, then corners — so no two consecutive demos share a
		// colour and the first ninety cover every colour against every hero.
		foreach ( $shapes as $si => $shape ) {
			for ( $t = 0; $t < self::ORDERS; $t++ ) {
				foreach ( $types as $ti => $type ) {
					foreach ( $navs as $ni => $nav ) {
						for ( $h = 1; $h <= self::HERO_STYLES; $h++ ) {
							foreach ( $palettes as $pi => $palette ) {
								$hash = 'P' . $pi . '-T' . $ti . '-S' . $si . '-N' . $ni . '-H' . $h . '-O' . $t;
								$used = isset( $counts[ $hash ] ) ? $counts[ $hash ] : 0;

								$candidate = array(
									'h'     => $h,
									't'     => $t,
									'hash'  => $hash,
									'style' => array(
										'palette'      => $palette['id'],
										'paletteLabel' => $palette['label'],
										'type'         => $type['id'],
										'typeLabel'    => $type['label'],
										'shape'        => $shape['id'],
										'shapeLabel'   => $shape['label'],
										'nav'          => $nav['id'],
										'navLabel'     => $nav['label'],
									),
								);

								if ( 0 === $used ) {
									return $candidate;
								}

								if ( null === $best_rank || $used < $best_rank ) {
									$best      = $candidate;
									$best_rank = $used;
								}
							}
						}
					}
				}
			}
		}

		if ( null !== $best ) {
			return $best;
		}

		return array(
			'h'     => 1,
			't'     => 0,
			'hash'  => 'P0-T0-S0-N0-H1-O0',
			'style' => array(
				'palette'      => 'midnight',
				'paletteLabel' => 'Midnight cyan',
				'type'         => 'sans',
				'typeLabel'    => 'Grotesk sans',
				'shape'        => 'round',
				'shapeLabel'   => 'Soft corners',
				'nav'          => 'inline',
				'navLabel'     => 'Links inline',
			),
		);
	}
}
