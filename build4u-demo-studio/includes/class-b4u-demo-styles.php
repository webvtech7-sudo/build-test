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
 * demo.css as [data-palette="id"], [data-type="id"], [data-heading="id"],
 * [data-shape="id"] or [data-nav="id"].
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
			// light
			'forest'    => 'Forest light',
			'slate'     => 'Slate indigo',
			'ocean'     => 'Ocean teal',
			'plum'      => 'Plum paper',
			'sand'      => 'Warm sand',
			'blush'     => 'Blush rose',
			'olive'     => 'Olive field',
			'paper'     => 'Paper black',
			'coast'     => 'Coast blue',
			'mustard'   => 'Mustard cream',
			// dark
			'ink'       => 'Ink mono',
			'midnight'  => 'Midnight cyan',
			'violet'    => 'Violet night',
			'amber'     => 'Black amber',
			'crimson'   => 'Crimson ink',
			'ice'       => 'Ice navy',
			'emerald'   => 'Emerald deep',
			'tangerine' => 'Tangerine night',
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
			'humanist'  => 'Humanist sans',
			'condensed' => 'Condensed poster',
		);

		return apply_filters( 'build4u_demo_style_presets', $types, 'types' );
	}

	/**
	 * Headline treatment id => admin label.
	 *
	 * @return array<string,string>
	 */
	public static function headings() {
		$headings = array(
			'centered' => 'Centred headline',
			'left'     => 'Left headline',
			'display'  => 'Display headline',
		);

		return apply_filters( 'build4u_demo_style_presets', $headings, 'headings' );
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
			'pill'  => 'Pill corners',
		);

		return apply_filters( 'build4u_demo_style_presets', $shapes, 'shapes' );
	}

	/**
	 * Navigation arrangement id => admin label.
	 *
	 * @return array<string,string>
	 */
	public static function navs() {
		$navs = array(
			'inline'   => 'Links inline',
			'centered' => 'Centred links',
			'stacked'  => 'Two-row header',
		);

		return apply_filters( 'build4u_demo_style_presets', $navs, 'navs' );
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
			'navs'     => self::navs(),
			'headings' => self::headings(),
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
	 * Total number of distinct visual styles (palette x type x heading x shape
	 * x header arrangement).
	 *
	 * @return int
	 */
	public static function count() {
		return max( 1, count( self::palettes() ) )
			* max( 1, count( self::types() ) )
			* max( 1, count( self::headings() ) )
			* max( 1, count( self::shapes() ) )
			* max( 1, count( self::navs() ) );
	}
}
