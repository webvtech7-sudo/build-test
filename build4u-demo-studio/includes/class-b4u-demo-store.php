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
	const DB_VERSION = '1.1.0';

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
			city varchar(80) NOT NULL DEFAULT '',
			focus varchar(160) NOT NULL DEFAULT '',
			industry varchar(40) NOT NULL,
			layout_hash varchar(40) NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY created_at (created_at),
			KEY layout_hash (layout_hash)
		) {$charset};";

		// dbDelta lives in wp-admin; guard both the file and the function so a
		// hardened host cannot turn the activation into a fatal error.
		$upgrade = ABSPATH . 'wp-admin/includes/upgrade.php';
		if ( is_readable( $upgrade ) ) {
			require_once $upgrade;
		}

		if ( function_exists( 'dbDelta' ) ) {
			dbDelta( $sql );
		} else {
			$wpdb->query( "CREATE TABLE IF NOT EXISTS {$table} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				name varchar(120) NOT NULL,
				email varchar(160) NOT NULL,
				company varchar(160) NOT NULL,
				city varchar(80) NOT NULL DEFAULT '',
				focus varchar(160) NOT NULL DEFAULT '',
				industry varchar(40) NOT NULL,
				layout_hash varchar(40) NOT NULL,
				created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY  (id)
			) {$charset}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}

		update_option( 'b4u_demo_db_version', self::DB_VERSION );
	}

	/**
	 * Bring an existing table up to the current schema.
	 *
	 * 1.4.0 registered this method on plugins_loaded but never defined it, so
	 * every page load after activation died with "Call to undefined method".
	 */
	public static function maybe_upgrade() {
		if ( self::DB_VERSION === (string) get_option( 'b4u_demo_db_version', '' ) ) {
			return;
		}

		self::install();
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
		$found  = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
		$cached = ( $found === $table );

		return $cached;
	}

	/**
	 * Number of layout combinations (styles x heroes x section orders).
	 *
	 * @return int
	 */
	public static function combinations() {
		return B4U_Demo_Styles::count() * self::HERO_STYLES * self::ORDERS;
	}

	/**
	 * Build one combination straight from its grid index.
	 *
	 * The grid is ordered shape > order > type > nav > hero > palette, which
	 * matches the loop order in next_layout(). Used as a fallback when the
	 * usage counts cannot be read, so demos still differ instead of all
	 * returning the first combination.
	 *
	 * @param int $index Grid index.
	 * @return array<string,mixed>
	 */
	public static function combination_at( $index ) {
		$palettes = B4U_Demo_Styles::ordered( 'palettes' );
		$types    = B4U_Demo_Styles::ordered( 'types' );
		$shapes   = B4U_Demo_Styles::ordered( 'shapes' );
		$navs     = B4U_Demo_Styles::ordered( 'navs' );

		$pc = max( 1, count( $palettes ) );
		$hc = self::HERO_STYLES;
		$nc = max( 1, count( $navs ) );
		$tc = max( 1, count( $types ) );
		$oc = self::ORDERS;
		$sc = max( 1, count( $shapes ) );

		$index = (int) $index % ( $pc * $hc * $nc * $tc * $oc * $sc );
		if ( $index < 0 ) {
			$index = 0;
		}

		$pi = $index % $pc;
		$rest = intdiv( $index, $pc );
		$h  = ( $rest % $hc ) + 1;
		$rest = intdiv( $rest, $hc );
		$ni = $rest % $nc;
		$rest = intdiv( $rest, $nc );
		$ti = $rest % $tc;
		$rest = intdiv( $rest, $tc );
		$oi = $rest % $oc;
		$rest = intdiv( $rest, $oc );
		$si = $rest % $sc;

		$palette = $palettes[ $pi ];
		$type    = $types[ $ti ];
		$shape   = $shapes[ $si ];
		$nav     = $navs[ $ni ];

		return array(
			'h'     => $h,
			't'     => $oi,
			'hash'  => 'P' . $pi . '-T' . $ti . '-S' . $si . '-N' . $ni . '-H' . $h . '-O' . $oi,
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

		if ( empty( $counts ) ) {
			$table = self::table();
			$rows  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( $rows > 0 ) {
				// Counts could not be grouped, but leads exist: rotate the grid
				// by the number of leads so the next visitor still gets a
				// different design instead of the same one every time.
				return self::combination_at( $rows );
			}
		}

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
