<?php
/**
 * Fallback template for WordPress pages that are not Build4U routes.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="build4u-fallback">
<?php
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<h1 class="build4u-fallback-title"><?php the_title(); ?></h1>
		<div class="build4u-fallback-content"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
?>
</main>
<?php
get_footer();
