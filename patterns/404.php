<?php
/**
 * Title: Page not found
 * Slug: wordpress-block-theme-boilerplate/404
 * Inserter: no
 * Description: Heading, text and a search form for the 404 template.
 *
 * @package wordpress-block-theme-boilerplate
 */

?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Page not found', 'wordpress-block-theme-boilerplate' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The page you are looking for does not exist, or it has moved. Try a search instead.', 'wordpress-block-theme-boilerplate' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"wordpress-block-theme-boilerplate/search-form"} /-->
