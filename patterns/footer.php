<?php
/**
 * Title: Footer
 * Slug: wordpress-block-theme-boilerplate/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Site title, tagline and a credit line.
 *
 * @package wordpress-block-theme-boilerplate
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"accent-soft","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-accent-soft-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:site-title {"level":0} /-->

			<!-- wp:site-tagline {"textColor":"muted","fontSize":"small"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
		<p class="has-muted-color has-text-color has-small-font-size">
		<?php
		printf(
			/* translators: %s: Link to WordPress.org. */
			esc_html__( 'Powered by %s', 'wordpress-block-theme-boilerplate' ),
			'<a href="' . esc_url( __( 'https://wordpress.org', 'wordpress-block-theme-boilerplate' ) ) . '" rel="nofollow">WordPress</a>'
		);
		?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
