<?php
/**
 * Design presets for the generated demo.
 *
 * Every lead gets a different combination: a palette, a type treatment and a
 * corner shape. The values themselves live in assets/demo.css so colour is
 * defined in one place; this class only carries the ids and labels the picker
 * and the admin screen need.
 *
 * Filter `build4u_demo_style_presets` to add your own — the id must exist in
 * demo.css as [data-palette="id"], [data-type="id"] or [data-shape="id"].
 *
 * @package Build4U_Demo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Preset registry.
 */
final class B4U_Demo_Styles {

	/**
	 * Palette id => admin label.
	 *
	 * @return array<string,string>
	 */
	public static function palettes() {
		$palettes = array(
			'midnight' => 'Midnight cyan',
			'forest'   => 'Forest light',
			'violet'   => 'Violet night',
			'sand'     => 'Warm sand',
			'slate'    => 'Slate indigo',
			'amber'    => 'Black amber',
		);

		return apply_filters( 'build4u_demo_style_presets', $palettes, 'palettes' );
	}

	/**
	 * Type treatment id => admin label.
	 *
	 * @return array<string,string>
	 */
	public static function types() {
		$types = array(
			'sans'      => 'Grotesk sans',
			'serif'     => 'Editorial serif',
			'system'    => 'Neutral system',
			'mono'      => 'Technical mono',
			'editorial' => 'Uppercase editorial',
		);

		return apply_filters( 'build4u_demo_style_presets', $types, 'types' );
	}

	/**
	 * Corner shape id => admin label.
	 *
	 * @return array<string,string>
	 */
	public static function shapes() {
		$shapes = array(
			'round' => 'Soft corners',
			'sharp' => 'Sharp corners',
		);

		return apply_filters( 'build4u_demo_style_presets', $shapes, 'shapes' );
	}

	/**
	 * Keyed list with stable numeric order, used by the layout picker.
	 *
	 * @param string $group palettes|types|shapes.
	 * @return array<int,array{id:string,label:string}>
	 */
	public static function ordered( $group ) {
		$map = array(
			'palettes' => self::palettes(),
			'types'    => self::types(),
			'shapes'   => self::shapes(),
		);

		$out = array();
		foreach ( isset( $map[ $group ] ) ? $map[ $group ] : array() as $id => $label ) {
			$out[] = array(
				'id'    => $id,
				'label' => $label,
			);
		}

		return $out;
	}

	/**
	 * Total number of distinct visual styles (palette x type x shape).
	 *
	 * @return int
	 */
	public static function count() {
		return max( 1, count( self::palettes() ) ) * max( 1, count( self::types() ) ) * max( 1, count( self::shapes() ) );
	}
}
