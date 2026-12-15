<?php
/**
 * Title: Post meta
 * Slug: wordpress-block-theme-boilerplate/post-meta
 * Inserter: no
 * Description: Date, author and categories of a post.
 *
 * @package wordpress-block-theme-boilerplate
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0.4em"}},"textColor":"muted","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-muted-color has-text-color has-small-font-size">
	<!-- wp:post-date /-->

	<!-- wp:paragraph -->
	<p><?php echo esc_html_x( 'by', 'Between the post date and the author name', 'wordpress-block-theme-boilerplate' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:post-author-name {"isLink":true} /-->

	<!-- wp:post-terms {"term":"category","prefix":"· "} /-->
</div>
<!-- /wp:group -->
