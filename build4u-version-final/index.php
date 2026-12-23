<?php
/**
 * Required classic-theme fallback template.
 *
 * The dedicated Home and Website4U page templates handle the two requested pages.
 * This file lets WordPress recognize and activate the standalone theme and safely
 * renders any other queried content through the shared shell.
 *
 * @package Build4U-Version-Final
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="build4u-fallback">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'build4u-fallback-item' ); ?>>
				<h1 class="build4u-fallback-title"><?php the_title(); ?></h1>
				<div class="build4u-fallback-content"><?php the_content(); ?></div>
			</article>
			<?php
		endwhile;
		the_posts_navigation();
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'build4u-version-final' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer();
