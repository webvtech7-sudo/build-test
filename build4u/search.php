<?php
/**
 * Fallback template for search results.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="build4u-fallback">
	<h1 class="build4u-fallback-title">
		<?php
		/* translators: %s: search query. */
		printf( esc_html__( 'Results for: %s', 'build4u' ), esc_html( get_search_query() ) );
		?>
	</h1>
<?php if ( have_posts() ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content' );
	endwhile;
	the_posts_navigation();
	?>
<?php else : ?>
	<p><?php esc_html_e( 'Nothing found.', 'build4u' ); ?></p>
<?php endif; ?>
</main>
<?php
get_footer();
