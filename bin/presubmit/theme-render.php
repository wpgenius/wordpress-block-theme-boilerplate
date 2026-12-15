<?php
/**
 * Pre-submission check, theme step 2 (once per page): render one front-end
 * page the way a visitor gets it, in its own request, and record which
 * template answered, the status and whether header, main and footer are there.
 * PRESUBMIT_PAGE names the page: home, single, page, archive, search or 404.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

$presubmit_paths = array(
	'home'    => '/',
	'single'  => '/presubmit-post/',
	'page'    => '/presubmit-page/',
	'archive' => '/category/presubmit-category/',
	'search'  => '/?s=presubmit',
	'404'     => '/presubmit-no-such-page/',
);
$presubmit_path  = $presubmit_paths[ PRESUBMIT_PAGE ];

$_SERVER['REQUEST_URI']    = $presubmit_path;
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['QUERY_STRING']   = (string) wp_parse_url_query( $presubmit_path );
$_GET                      = array();
parse_str( $_SERVER['QUERY_STRING'], $_GET );

/**
 * The query part of a path.
 *
 * @param string $path Path with an optional query string.
 * @return string
 */
function wp_parse_url_query( $path ) {
	$pos = strpos( $path, '?' );
	return false === $pos ? '' : substr( $path, $pos + 1 );
}

$presubmit_out      = '/sp/runtime-' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '.txt';
$presubmit_done     = false;
$presubmit_template = '';
// A page that exits early (a redirect, wp_die()) still leaves a line.
register_shutdown_function(
	function () use ( &$presubmit_done, $presubmit_out ) {
		if ( ! $presubmit_done ) {
			file_put_contents( $presubmit_out, 'render ' . PRESUBMIT_PAGE . " exited_early\n", FILE_APPEND );
		}
	}
);
define( 'WP_USE_THEMES', true );
ob_start();
require '/wordpress/wp-load.php';
add_filter(
	'template_include',
	function ( $template ) use ( &$presubmit_template ) {
		global $_wp_current_template_id;
		$presubmit_template = (string) $_wp_current_template_id;
		return $template;
	},
	PHP_INT_MAX
);
// Render the page asked for, not a redirect to its canonical address.
remove_action( 'template_redirect', 'redirect_canonical' );
wp();
require ABSPATH . WPINC . '/template-loader.php';
$presubmit_html = (string) ob_get_clean();

// The template's slug, e.g. "home" from "<theme>//home".
$presubmit_slug = substr( $presubmit_template, (int) strpos( $presubmit_template, '//' ) + 2 );
$presubmit_has  = function ( $pattern ) use ( $presubmit_html ) {
	return preg_match( $pattern, $presubmit_html ) ? 'yes' : 'no';
};
$presubmit_done = true;
file_put_contents(
	$presubmit_out,
	'render ' . PRESUBMIT_PAGE . ' template=' . ( $presubmit_slug ? $presubmit_slug : 'none' )
	. ' status=' . ( is_404() ? 404 : 200 )
	. ' header=' . $presubmit_has( '/<header[^>]*wp-block-template-part/' )
	. ' main=' . $presubmit_has( '/<main[^>]*>/' )
	. ' footer=' . $presubmit_has( '/<footer[^>]*wp-block-template-part/' )
	. ' bytes=' . strlen( $presubmit_html ) . "\n",
	FILE_APPEND
);
