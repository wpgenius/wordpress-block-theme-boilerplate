<?php
/**
 * Pre-submission check, theme step 1: activate the theme in its own request
 * and record any output, then add the content the pages need (a post with a
 * category, a tag and a reply, a page).
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_out   = '/sp/runtime-' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '.txt';
$presubmit_theme = wp_get_theme( PRESUBMIT_THEME );
$presubmit_lines = array( 'php=' . PHP_VERSION . ' wp=' . get_bloginfo( 'version' ) );

ob_start();
if ( $presubmit_theme->exists() && ! $presubmit_theme->errors() ) {
	switch_theme( PRESUBMIT_THEME );
}
$presubmit_output = (string) ob_get_clean();
$presubmit_status = get_stylesheet() === PRESUBMIT_THEME ? 'ok' : 'failed';
if ( $presubmit_theme->errors() ) {
	$presubmit_status = $presubmit_theme->errors()->get_error_message();
}
$presubmit_lines[] = 'activate=' . $presubmit_status . ' output_bytes=' . strlen( $presubmit_output );

// Content for the pages to render.
wp_set_current_user( 1 );
$presubmit_cat  = wp_insert_term( 'Presubmit category', 'category' );
$presubmit_post = wp_insert_post(
	array(
		'post_title'    => 'Presubmit post',
		'post_content'  => "<!-- wp:paragraph -->\n<p>Presubmit post content.</p>\n<!-- /wp:paragraph -->",
		'post_status'   => 'publish',
		'post_category' => array( is_wp_error( $presubmit_cat ) ? 1 : $presubmit_cat['term_id'] ),
		'tags_input'    => array( 'presubmit-tag' ),
	)
);
$presubmit_comment = wp_insert_comment(
	array(
		'comment_post_ID' => $presubmit_post,
		'comment_content' => 'Presubmit comment.',
		'comment_author'  => 'Presubmit',
		'comment_approved' => 1,
	)
);
wp_insert_comment(
	array(
		'comment_post_ID'  => $presubmit_post,
		'comment_content'  => 'Presubmit reply.',
		'comment_author'   => 'Presubmit',
		'comment_parent'   => $presubmit_comment,
		'comment_approved' => 1,
	)
);
wp_insert_post(
	array(
		'post_title'   => 'Presubmit page',
		'post_name'    => 'presubmit-page',
		'post_type'    => 'page',
		'post_content' => "<!-- wp:paragraph -->\n<p>Presubmit page content.</p>\n<!-- /wp:paragraph -->",
		'post_status'  => 'publish',
	)
);
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'thread_comments', 1 );
flush_rewrite_rules();

file_put_contents( $presubmit_out, implode( "\n", $presubmit_lines ) . "\n" );
