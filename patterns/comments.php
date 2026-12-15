<?php
/**
 * Title: Comments
 * Slug: wordpress-block-theme-boilerplate/comments
 * Inserter: no
 * Description: The comments of a post or page, with the comment form.
 *
 * @package wordpress-block-theme-boilerplate
 */

?>
<!-- wp:comments {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-comments" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:comments-title {"level":2} /-->

	<!-- wp:comment-template -->
		<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--40)">
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group">
				<!-- wp:avatar {"size":40} /-->

				<!-- wp:comment-author-name {"fontSize":"small"} /-->

				<!-- wp:comment-date {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:comment-content /-->

			<!-- wp:group {"style":{"spacing":{"blockGap":"1em"}},"layout":{"type":"flex"}} -->
			<div class="wp-block-group">
				<!-- wp:comment-reply-link {"fontSize":"small"} /-->

				<!-- wp:comment-edit-link {"fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:comment-template -->

	<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:comments-pagination-previous /-->

		<!-- wp:comments-pagination-numbers /-->

		<!-- wp:comments-pagination-next /-->
	<!-- /wp:comments-pagination -->

	<!-- wp:post-comments-form /-->
</div>
<!-- /wp:comments -->
