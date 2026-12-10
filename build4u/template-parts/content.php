<?php
/**
 * Post summary used in lists.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'build4u-fallback-item' ); ?>>
	<h2 class="build4u-fallback-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<div class="build4u-fallback-content"><?php the_excerpt(); ?></div>
</article>
