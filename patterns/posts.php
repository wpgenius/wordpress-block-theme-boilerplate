<?php
/**
 * Title: List of posts
 * Slug: wordpress-block-theme-boilerplate/posts
 * Inserter: no
 * Description: The posts of the current page (blog, archive or search results), with pagination.
 *
 * @package wordpress-block-theme-boilerplate
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--50)">
			<!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /-->

			<!-- wp:post-date {"isLink":true} /-->

			<!-- wp:post-excerpt {"moreText":"","excerptLength":40} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous /-->

		<!-- wp:query-pagination-numbers /-->

		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Nothing was found. Try a different search.', 'wordpress-block-theme-boilerplate' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
