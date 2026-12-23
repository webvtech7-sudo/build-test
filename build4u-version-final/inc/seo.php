<?php
/**
 * Build4U SEO fields for WordPress pages.
 *
 * Adds a "Build4U SEO" box to the page editor with:
 * - SEO title
 * - Meta description (also used for og:description and twitter:description)
 * - Schema (JSON-LD). Leave empty to use the default schema of the page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the meta box.
 */
function build4u_seo_add_box() {
	add_meta_box( 'build4u-seo', __( 'Build4U SEO', 'build4u' ), 'build4u_seo_box_html', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'build4u_seo_add_box' );

/**
 * Default SEO values of the page template selected for this page.
 *
 * @param WP_Post $post Page.
 * @return array
 */
function build4u_seo_defaults_for_post( $post ) {
	$defaults = array(
		'title'       => '',
		'description' => '',
	);

	$slug = get_page_template_slug( $post );
	if ( ! $slug || 0 !== strpos( $slug, 'page-templates/' ) ) {
		return $defaults;
	}

	$data = build4u_page_data( basename( $slug, '.php' ) );
	if ( $data ) {
		$defaults['title']       = $data['title'];
		$defaults['description'] = $data['description'];
	}

	return $defaults;
}

/**
 * Meta box markup.
 *
 * @param WP_Post $post Page.
 */
function build4u_seo_box_html( $post ) {
	wp_nonce_field( 'build4u_seo_save', 'build4u_seo_nonce' );

	$defaults = build4u_seo_defaults_for_post( $post );
	$title    = (string) get_post_meta( $post->ID, '_build4u_seo_title', true );
	$desc     = (string) get_post_meta( $post->ID, '_build4u_seo_description', true );
	$schema   = (string) get_post_meta( $post->ID, '_build4u_seo_schema', true );
	?>
	<p>
		<label for="build4u_seo_title"><strong><?php esc_html_e( 'SEO title', 'build4u' ); ?></strong></label><br>
		<input type="text" class="widefat" id="build4u_seo_title" name="build4u_seo_title" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php echo esc_attr( $defaults['title'] ); ?>">
	</p>
	<p>
		<label for="build4u_seo_description"><strong><?php esc_html_e( 'Meta description', 'build4u' ); ?></strong></label><br>
		<textarea class="widefat" rows="3" id="build4u_seo_description" name="build4u_seo_description" placeholder="<?php echo esc_attr( $defaults['description'] ); ?>"><?php echo esc_textarea( $desc ); ?></textarea>
	</p>
	<p>
		<label for="build4u_seo_schema"><strong><?php esc_html_e( 'Schema (JSON-LD)', 'build4u' ); ?></strong></label><br>
		<textarea class="widefat code" rows="10" id="build4u_seo_schema" name="build4u_seo_schema"><?php echo esc_textarea( $schema ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Paste one JSON-LD object, for example {"@context":"https://schema.org","@type":"WebPage", ...}. Leave empty to use the default schema of this page. The JSON is checked when you save.', 'build4u' ); ?></span>
	</p>
	<?php
}

/**
 * Store a meta value, or remove it when empty.
 *
 * @param int    $post_id  Page ID.
 * @param string $meta_key Meta key.
 * @param string $value    Value.
 */
function build4u_seo_store( $post_id, $meta_key, $value ) {
	if ( '' === $value ) {
		delete_post_meta( $post_id, $meta_key );
	} else {
		update_post_meta( $post_id, $meta_key, $value );
	}
}

/**
 * Save the meta box fields.
 *
 * @param int $post_id Page ID.
 */
function build4u_seo_save( $post_id ) {
	if ( ! isset( $_POST['build4u_seo_nonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['build4u_seo_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'build4u_seo_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$title = isset( $_POST['build4u_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['build4u_seo_title'] ) ) : '';
	$desc  = isset( $_POST['build4u_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['build4u_seo_description'] ) ) : '';
	build4u_seo_store( $post_id, '_build4u_seo_title', $title );
	build4u_seo_store( $post_id, '_build4u_seo_description', $desc );

	$raw = isset( $_POST['build4u_seo_schema'] ) ? trim( wp_unslash( $_POST['build4u_seo_schema'] ) ) : '';
	if ( '' === $raw ) {
		delete_post_meta( $post_id, '_build4u_seo_schema' );
		return;
	}

	$decoded = json_decode( $raw, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		// Keep the previous schema and show a notice.
		set_transient( 'build4u_seo_error_' . get_current_user_id(), 1, MINUTE_IN_SECONDS );
		return;
	}

	update_post_meta(
		$post_id,
		'_build4u_seo_schema',
		wp_json_encode( $decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP )
	);
}
add_action( 'save_post_page', 'build4u_seo_save' );

/**
 * Show a notice when the schema was not valid JSON.
 */
function build4u_seo_notice() {
	$key = 'build4u_seo_error_' . get_current_user_id();
	if ( ! get_transient( $key ) ) {
		return;
	}
	delete_transient( $key );
	echo '<div class="notice notice-error"><p>' . esc_html__( 'Build4U SEO: the schema is not valid JSON, so it was not saved.', 'build4u' ) . '</p></div>';
}
add_action( 'admin_notices', 'build4u_seo_notice' );

/**
 * Custom SEO value of the current page, or '' when not set.
 *
 * @param string $meta_key Meta key.
 * @return string
 */
function build4u_seo_meta( $meta_key ) {
	$id = get_queried_object_id();
	if ( ! $id || ! is_singular( 'page' ) ) {
		return '';
	}

	return (string) get_post_meta( $id, $meta_key, true );
}

/**
 * Document title: custom SEO title, else the page default.
 *
 * @param array|null $data Page data.
 * @return string
 */
function build4u_seo_title( $data ) {
	$data   = (array) $data;
	$custom = build4u_seo_meta( '_build4u_seo_title' );
	if ( '' !== $custom ) {
		return $custom;
	}
	if ( ! empty( $data['title'] ) ) {
		return $data['title'];
	}

	return wp_get_document_title();
}

/**
 * Meta description: custom value, else the page default.
 *
 * @param array|null $data Page data.
 * @return string
 */
function build4u_seo_description( $data ) {
	$data   = (array) $data;
	$custom = build4u_seo_meta( '_build4u_seo_description' );
	if ( '' !== $custom ) {
		return $custom;
	}

	return ! empty( $data['description'] ) ? $data['description'] : '';
}

/**
 * JSON-LD: custom schema, else the page default.
 *
 * @param array|null $data Page data.
 */
function build4u_seo_schema_output( $data ) {
	$data   = (array) $data;
	$custom = build4u_seo_meta( '_build4u_seo_schema' );
	if ( '' !== $custom ) {
		// Already normalised and escaped when saved.
		printf( "<script type=\"application/ld+json\">%s</script>\n", $custom ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	if ( ! empty( $data['schema'] ) ) {
		// Default schema from the Build4U build.
		echo $data['schema'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
