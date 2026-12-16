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
	 * Structural layout axes.
	 *
	 * A layout is how the page is built, not how it is coloured: where the
	 * hero photo sits, the order of the variable sections, and the shape of
	 * the about block, the cards, the process, the pricing, the proof block
	 * and the footer. 5 heroes x 6 orders x 3 abouts x 3 card styles x 3 processes x 2 pricings
	 * x 2 proof blocks x 2 footers = 6,480 layouts, and every
	 * one of them renders with any of the styles.
	 *
	 * Order matters: the first axis varies fastest, so two consecutive leads
	 * never look like the same page even when the palette repeats.
	 *
	 * @return array<string,array<int,string>>
	 */
	public static function layout_axes() {
		$axes = array(
			// hero composition (index + 1 becomes [data-hero])
			'hero'         => array( 'split-right', 'split-left', 'centered-wide', 'cover', 'inset', 'split-badges', 'split-chips' ),
			// order of the variable sections
			'order'        => array(
				'commits,deliverables,showcase,industries,coverage,proof,pricing,faq',
				'deliverables,industries,coverage,commits,showcase,pricing,proof,faq',
				'industries,showcase,coverage,commits,deliverables,proof,faq,pricing',
				'coverage,proof,pricing,commits,showcase,industries,deliverables,faq',
				'deliverables,coverage,showcase,proof,industries,commits,faq,pricing',
				'pricing,faq,showcase,industries,deliverables,commits,coverage,proof',
			),
			'about'        => array( 'media-right', 'media-left', 'stacked' ),
			'cards'        => array( 'grid', 'asymmetric', 'rows', 'mosaic' ),
			'process'      => array( 'row', 'grid', 'timeline' ),
			'commits'      => array( 'grid', 'rows', 'list' ),
			'deliverables' => array( 'checklist', 'chips' ),
			'coverage'     => array( 'band', 'split' ),
			'proof'        => array( 'stack', 'split', 'strip' ),
			'pricing'      => array( 'cards', 'spotlight', 'table' ),
			'faq'          => array( 'accordion', 'grid' ),
			'showcase'     => array( 'gallery', 'strip', 'offset' ),
			// How the section backgrounds alternate, and how much air each
			// section gets: two more reasons no two demos read the same.
			'rhythm'       => array( 'alternate', 'reverse', 'sparse' ),
			'density'      => array( 'airy', 'compact' ),
			'closing'      => array( 'band', 'split' ),
			'footer'       => array( 'columns', 'centered', 'compact' ),
		);

		return apply_filters( 'build4u_demo_layout_axes', $axes );
	}

	/**
	 * Number of structural layouts.
	 *
	 * @return int
	 */
	public static function layout_count() {
		$total = 1;
		foreach ( self::layout_axes() as $values ) {
			$total *= max( 1, count( $values ) );
		}

		return max( 1, $total );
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
