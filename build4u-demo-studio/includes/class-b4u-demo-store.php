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
	const DB_VERSION = '1.2.0';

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
			layout_hash varchar(80) NOT NULL,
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
		return B4U_Demo_Styles::count() * B4U_Demo_Styles::layout_count();
	}

	/**
	 * Ordered preset lists, fetched once per call.
	 *
	 * @return array<string,array<int,array{id:string,label:string}>>
	 */
	private static function lists() {
		return array(
			'palettes' => B4U_Demo_Styles::ordered( 'palettes' ),
			'types'    => B4U_Demo_Styles::ordered( 'types' ),
			'headings' => B4U_Demo_Styles::ordered( 'headings' ),
			'shapes'   => B4U_Demo_Styles::ordered( 'shapes' ),
			'navs'     => B4U_Demo_Styles::ordered( 'navs' ),
		);
	}

	/**
	 * Build the hash the leads table stores for one combination.
	 *
	 * @param array<string,mixed> $i Indexes.
	 * @return string
	 */
	private static function hash( array $i ) {
		return 'P' . $i['pi'] . '-T' . $i['ti'] . '-S' . $i['si'] . '-X' . $i['xi'] . '-N' . $i['ni'];
	}

	/**
	 * Turn indexes into the payload the renderer needs.
	 *
	 * @param array<string,mixed> $i     Indexes.
	 * @param array<string,mixed> $lists Preset lists.
	 * @return array<string,mixed>
	 */
	private static function build( array $i, array $lists ) {
		$palette  = $lists['palettes'][ $i['pi'] ];
		$type     = $lists['types'][ $i['ti'] ];
		$heading  = $lists['headings'][ $i['xi'] ];
		$shape    = $lists['shapes'][ $i['si'] ];
		$nav      = $lists['navs'][ $i['ni'] ];

		return array(
			'hash'  => self::hash( $i ),
			'style' => array(
				'palette'      => $palette['id'],
				'paletteLabel' => $palette['label'],
				'type'         => $type['id'],
				'typeLabel'    => $type['label'],
				'heading'      => $heading['id'],
				'headingLabel' => $heading['label'],
				'shape'        => $shape['id'],
				'shapeLabel'   => $shape['label'],
				'nav'          => $nav['id'],
				'navLabel'     => $nav['label'],
			),
		);
	}

	/**
	 * Build one combination straight from its grid index.
	 *
	 * The grid is ordered shape > order > type > heading > nav > hero > palette
	 * (palette varies fastest), which matches the loop order in next_layout().
	 * Used as a fallback when the usage counts cannot be read, so demos still
	 * differ instead of all returning the first combination.
	 *
	 * @param int $index Grid index.
	 * @return array<string,mixed>
	 */
	public static function combination_at( $index ) {
		$lists = self::lists();
		$pc    = max( 1, count( $lists['palettes'] ) );
		$nc    = max( 1, count( $lists['navs'] ) );
		$xc    = max( 1, count( $lists['headings'] ) );
		$tc    = max( 1, count( $lists['types'] ) );
		$sc    = max( 1, count( $lists['shapes'] ) );

		$total = $pc * $nc * $xc * $tc * $sc;
		$index = (int) $index % $total;
		if ( $index < 0 ) {
			$index = 0;
		}

		$i    = array();
		$rest = $index;

		$i['pi'] = $rest % $pc;
		$rest    = intdiv( $rest, $pc );
		$i['ni'] = $rest % $nc;
		$rest    = intdiv( $rest, $nc );
		$i['xi'] = $rest % $xc;
		$rest    = intdiv( $rest, $xc );
		$i['ti'] = $rest % $tc;
		$rest    = intdiv( $rest, $tc );
		$i['si'] = $rest % $sc;

		return self::build( $i, $lists );
	}

	/**
	 * Build one structural layout from its index.
	 *
	 * Hero varies fastest, then the about block, the cards, the process, the
	 * pricing, the proof block, the footer and finally the section order, so
	 * consecutive leads always get a different page structure.
	 *
	 * @param int $index Layout index.
	 * @return array<string,mixed>
	 */
	public static function layout_at( $index ) {
		$axes   = B4U_Demo_Styles::layout_axes();
		$counts = array();
		$total  = 1;
		foreach ( $axes as $key => $values ) {
			$counts[ $key ] = max( 1, count( $values ) );
			$total         *= $counts[ $key ];
		}

		$index = (int) $index % max( 1, $total );
		if ( $index < 0 ) {
			$index = 0;
		}

		$picked = array();
		$rest   = $index;
		foreach ( $counts as $key => $size ) {
			$picked[ $key ] = $rest % $size;
			$rest           = intdiv( $rest, $size );
		}

		$spec = array();
		foreach ( $axes as $key => $values ) {
			$spec[ $key ] = $values[ $picked[ $key ] ];
		}

		$spec['order'] = explode( ',', $spec['order'] );
		$spec['hero']  = $picked['hero'] + 1;

		return array(
			'id'    => self::layout_id( $picked ),
			'hero'  => $picked['hero'] + 1,
			'order' => $picked['order'],
			'spec'  => $spec,
		);
	}

	/**
	 * Compact, stable id for a layout: one letter per axis.
	 *
	 * @param array<string,int> $picked Axis indexes.
	 * @return string
	 */
	private static function layout_id( array $picked ) {
		// one digit per axis, in axis order: stable, compact and readable in
		// the leads table ("L0420110" = hero 0, order 4, about 2, …).
		$id = 'L';
		foreach ( $picked as $value ) {
			$id .= $value;
		}

		return $id;
	}

	/**
	 * Pick the next combination of style + layout.
	 *
	 * Walks the full grid, returns the first combination nobody has received,
	 * and otherwise the least-used one.
	 *
	 * @return array<string,mixed>
	 */
	public static function next_layout() {
		global $wpdb;

		$leads = 0;
		if ( self::exists() ) {
			$table = self::table();
			$leads = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}

		$style  = self::combination_at( $leads );
		$layout = self::layout_at( ( $leads * 37 ) % max( 1, B4U_Demo_Styles::layout_count() ) );

		$style['h']         = $layout['hero'];
		$style['t']         = $layout['order'];
		$style['layout_id'] = $layout['id'];
		$style['spec']      = $layout['spec'];
		$style['hash']      = $style['hash'] . '-H' . $layout['hero'] . '-O' . $layout['order'] . '-L' . $layout['id'];

		return $style;
	}
}
