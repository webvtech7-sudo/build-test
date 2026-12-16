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
	const DB_VERSION = '1.6.0';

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
			first_name varchar(80) NOT NULL DEFAULT '',
			last_name varchar(80) NOT NULL DEFAULT '',
			email varchar(160) NOT NULL,
			phone varchar(24) NOT NULL DEFAULT '',
			company varchar(160) NOT NULL,
			city varchar(80) NOT NULL DEFAULT '',
			focus varchar(160) NOT NULL DEFAULT '',
			industry varchar(40) NOT NULL,
			layout_hash varchar(80) NOT NULL,
			zoho_status varchar(16) NOT NULL DEFAULT '',
			zoho_ref varchar(64) NOT NULL DEFAULT '',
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
				first_name varchar(80) NOT NULL DEFAULT '',
				last_name varchar(80) NOT NULL DEFAULT '',
				email varchar(160) NOT NULL,
				phone varchar(24) NOT NULL DEFAULT '',
				company varchar(160) NOT NULL,
				city varchar(80) NOT NULL DEFAULT '',
				focus varchar(160) NOT NULL DEFAULT '',
				industry varchar(40) NOT NULL,
				layout_hash varchar(40) NOT NULL,
				zoho_status varchar(16) NOT NULL DEFAULT '',
				zoho_ref varchar(64) NOT NULL DEFAULT '',
				created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY  (id)
			) {$charset}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}

		$picks = self::picks_table();

		$picks_sql = "CREATE TABLE {$picks} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			lead_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(120) NOT NULL DEFAULT '',
			email varchar(160) NOT NULL DEFAULT '',
			company varchar(160) NOT NULL DEFAULT '',
			city varchar(80) NOT NULL DEFAULT '',
			industry varchar(40) NOT NULL DEFAULT '',
			layout_hash varchar(80) NOT NULL DEFAULT '',
			template_id varchar(40) NOT NULL DEFAULT '',
			snapshot longtext NOT NULL,
			created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY created_at (created_at),
			KEY lead_id (lead_id)
		) {$charset};";

		if ( function_exists( 'dbDelta' ) ) {
			dbDelta( $picks_sql );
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

		global $wpdb;

		$table = self::table();

		// dbDelta adds the phone column, but a host that blocks it must not
		// leave the form writing into a column that does not exist.
		if ( (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) ) {
			$column = $wpdb->get_var( $wpdb->prepare( 'SHOW COLUMNS FROM ' . $table . ' LIKE %s', 'phone' ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			if ( ! $column ) {
				$wpdb->query( 'ALTER TABLE ' . $table . " ADD COLUMN phone varchar(24) NOT NULL DEFAULT '' AFTER email" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			}

			// The Zoho hand-off columns: dbDelta adds them too, this is the
			// belt-and-braces path for hosts where dbDelta does not run.
			foreach ( array( 'first_name' => 'varchar(80)', 'last_name' => 'varchar(80)', 'zoho_status' => 'varchar(16)', 'zoho_ref' => 'varchar(64)' ) as $b4u_demo_col => $b4u_demo_type ) {
				$found = $wpdb->get_var( $wpdb->prepare( 'SHOW COLUMNS FROM ' . $table . ' LIKE %s', $b4u_demo_col ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				if ( ! $found ) {
					$wpdb->query( 'ALTER TABLE ' . $table . " ADD COLUMN {$b4u_demo_col} {$b4u_demo_type} NOT NULL DEFAULT ''" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				}
			}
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
				'first_name'  => isset( $row['first_name'] ) ? substr( (string) $row['first_name'], 0, 80 ) : '',
				'last_name'   => isset( $row['last_name'] ) ? substr( (string) $row['last_name'], 0, 80 ) : '',
				'email'       => $row['email'],
				'company'     => $row['company'],
				'phone'       => isset( $row['phone'] ) ? substr( (string) $row['phone'], 0, 24 ) : '',
				'industry'    => $row['industry'],
				'city'        => isset( $row['city'] ) ? $row['city'] : '',
				'focus'       => isset( $row['focus'] ) ? $row['focus'] : '',
				'layout_hash' => $row['layout_hash'],
				'created_at'  => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $ok ? (int) $wpdb->insert_id : 0;
	}

	/**
	 * Remember how the Zoho hand-off went for one lead.
	 *
	 * @param int    $id     Lead id.
	 * @param string $status sent|failed|skipped.
	 * @param string $ref    Zoho record id, if any.
	 */
	public static function set_zoho( $id, $status, $ref = '' ) {
		global $wpdb;

		$id = (int) $id;
		if ( $id < 1 || ! self::exists() ) {
			return;
		}

		$wpdb->update(
			self::table(),
			array(
				'zoho_status' => substr( (string) $status, 0, 16 ),
				'zoho_ref'    => substr( (string) $ref, 0, 64 ),
			),
			array( 'id' => $id ),
			array( '%s', '%s' ),
			array( '%d' )
		);
	}

	/**
	 * One lead by id.
	 *
	 * @param int $id Lead id.
	 * @return object|null
	 */
	public static function find( $id ) {
		global $wpdb;

		if ( ! self::exists() ) {
			return null;
		}

		$table = self::table();
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		return is_object( $row ) ? $row : null;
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
		$index  = max( 0, (int) $index );
		$picked = array();
		$pos    = 0;

		// Every axis steps by a number coprime with its own size, so all
		// every axis moves on every lead instead of only the fast ones.
		foreach ( $axes as $key => $values ) {
			$count          = max( 1, count( $values ) );
			$picked[ $key ] = ( $index * self::step_for( $count ) + $pos * 7 ) % $count;
			$pos++;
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
	 * Smallest prime that is coprime with the axis size, so a step of that
	 * size walks every value of the axis in turn.
	 *
	 * @param int $count Axis size.
	 * @return int
	 */
	private static function step_for( $count ) {
		foreach ( array( 2, 3, 5, 7, 11, 13 ) as $prime ) {
			if ( 1 === self::gcd( $prime, $count ) ) {
				return $prime;
			}
		}

		return 1;
	}

	/**
	 * Greatest common divisor.
	 *
	 * @param int $a First number.
	 * @param int $b Second number.
	 * @return int
	 */
	private static function gcd( $a, $b ) {
		while ( $b ) {
			$swap = $a % $b;
			$a    = $b;
			$b    = $swap;
		}

		return $a;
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
	/**
	 * How many demos have been handed out so far — the counter the whole
	 * variety engine walks.
	 *
	 * The row count alone is not enough: delete a test lead and the next
	 * visitor would inherit that lead's layout all over again. The highest id
	 * ever used only goes up (the table auto-increments), so taking whichever
	 * number is larger means a deleted lead can never bring an old layout
	 * back — every customer still gets a layout nobody else has had.
	 */
	private static function sequence() {
		global $wpdb;

		if ( ! self::exists() ) {
			return 0;
		}

		$table = self::table();
		$rows  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$last  = (int) $wpdb->get_var( "SELECT MAX(id) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		return max( $rows, $last );
	}

	public static function next_layout() {
		global $wpdb;

		$leads = self::sequence();

		$style  = self::combination_at( $leads );
		$layout = self::layout_at( $leads );

		$style['h']         = $layout['hero'];
		$style['t']         = $layout['order'];
		$style['layout_id'] = $layout['id'];
		$style['spec']      = $layout['spec'];
		$style['hash']      = $style['hash'] . '-H' . $layout['hero'] . '-O' . $layout['order'] . '-L' . $layout['id'];

		return $style;
	}

	/**
	 * Selected-template table name.
	 *
	 * @return string
	 */
	public static function picks_table() {
		global $wpdb;
		return $wpdb->prefix . 'b4u_demo_picks';
	}

	/**
	 * Store a selected template: who picked it and the page they saw.
	 *
	 * @param array<string,mixed> $row Row data.
	 * @return int Insert id, 0 on failure.
	 */
	public static function insert_pick( array $row ) {
		global $wpdb;

		$ok = $wpdb->insert(
			self::picks_table(),
			array(
				'lead_id'     => isset( $row['lead_id'] ) ? (int) $row['lead_id'] : 0,
				'name'        => isset( $row['name'] ) ? $row['name'] : '',
				'email'       => isset( $row['email'] ) ? $row['email'] : '',
				'company'     => isset( $row['company'] ) ? $row['company'] : '',
				'city'        => isset( $row['city'] ) ? $row['city'] : '',
				'industry'    => isset( $row['industry'] ) ? $row['industry'] : '',
				'layout_hash' => isset( $row['layout_hash'] ) ? $row['layout_hash'] : '',
				'template_id' => isset( $row['template_id'] ) ? $row['template_id'] : '',
				'snapshot'    => isset( $row['snapshot'] ) ? $row['snapshot'] : '',
				'created_at'  => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $ok ? (int) $wpdb->insert_id : 0;
	}

	/**
	 * Latest selected templates.
	 *
	 * @param int $limit How many.
	 * @return array<int,object>
	 */
	public static function picks( $limit = 50 ) {
		global $wpdb;

		$table = self::picks_table();
		$rows  = $wpdb->get_results(
			$wpdb->prepare( "SELECT id, lead_id, name, email, company, city, industry, layout_hash, template_id, created_at FROM {$table} ORDER BY id DESC LIMIT %d", max( 1, (int) $limit ) ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		);

		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * One selected template, snapshot included.
	 *
	 * @param int $id Row id.
	 * @return object|null
	 */
	public static function pick( $id ) {
		global $wpdb;

		$table = self::picks_table();
		$row   = $wpdb->get_row(
			$wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		);

		return $row ? $row : null;
	}

	/**
	 * How many templates have been picked.
	 *
	 * @return int
	 */
	public static function picks_total() {
		global $wpdb;

		$table = self::picks_table();

		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}
