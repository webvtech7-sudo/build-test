<?php
/**
 * Fallback template for archives (categories, tags, dates, authors).
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="build4u-fallback">
<?php if ( have_posts() ) : ?>
	<h1 class="build4u-fallback-title"><?php the_archive_title(); ?></h1>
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
