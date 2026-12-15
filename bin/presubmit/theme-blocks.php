<?php
/**
 * Pre-submission check, theme step 2: with the theme active (patterns are
 * registered on the request after activation), check that every block in the
 * templates, parts and the theme's patterns is registered, and that every
 * pattern and template part they reference exists.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_out   = '/sp/runtime-' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '.txt';
$presubmit_theme = wp_get_theme( PRESUBMIT_THEME );
$presubmit_lines = array();

// Every block used in templates, parts and patterns is registered; every
// referenced pattern and template part exists.
$presubmit_unknown  = array();
$presubmit_missing  = array();
$presubmit_registry = WP_Block_Type_Registry::get_instance();
$presubmit_patterns = WP_Block_Patterns_Registry::get_instance();
$presubmit_walk     = function ( $blocks, $file ) use ( &$presubmit_walk, &$presubmit_unknown, &$presubmit_missing, $presubmit_registry, $presubmit_patterns, $presubmit_theme ) {
	foreach ( $blocks as $block ) {
		if ( empty( $block['blockName'] ) ) {
			continue;
		}
		if ( ! $presubmit_registry->is_registered( $block['blockName'] ) ) {
			$presubmit_unknown[] = "$file:{$block['blockName']}";
		}
		if ( 'core/pattern' === $block['blockName'] && ! $presubmit_patterns->is_registered( $block['attrs']['slug'] ?? '' ) ) {
			$presubmit_missing[] = "$file:pattern:" . ( $block['attrs']['slug'] ?? '?' );
		}
		if ( 'core/template-part' === $block['blockName'] && ! file_exists( $presubmit_theme->get_stylesheet_directory() . '/parts/' . ( $block['attrs']['slug'] ?? '?' ) . '.html' ) ) {
			$presubmit_missing[] = "$file:part:" . ( $block['attrs']['slug'] ?? '?' );
		}
		$presubmit_walk( $block['innerBlocks'], $file );
	}
};
$presubmit_dir = $presubmit_theme->get_stylesheet_directory();
foreach ( array_merge( glob( "$presubmit_dir/templates/*.html" ), glob( "$presubmit_dir/parts/*.html" ) ) as $presubmit_file ) {
	$presubmit_walk( parse_blocks( (string) file_get_contents( $presubmit_file ) ), str_replace( "$presubmit_dir/", '', $presubmit_file ) );
}
foreach ( $presubmit_patterns->get_all_registered() as $presubmit_pattern ) {
	if ( 0 === strpos( $presubmit_pattern['name'], PRESUBMIT_THEME . '/' ) ) {
		$presubmit_walk( parse_blocks( $presubmit_pattern['content'] ), 'pattern ' . $presubmit_pattern['name'] );
	}
}
$presubmit_count   = count( glob( "$presubmit_dir/patterns/*.php" ) );
$presubmit_found   = count(
	array_filter(
		$presubmit_patterns->get_all_registered(),
		function ( $p ) {
			return 0 === strpos( $p['name'], PRESUBMIT_THEME . '/' );
		}
	)
);
$presubmit_lines[] = 'unknown_blocks=' . ( $presubmit_unknown ? implode( ',', $presubmit_unknown ) : 'none' )
	. ' missing_refs=' . ( $presubmit_missing ? implode( ',', $presubmit_missing ) : 'none' )
	. ' patterns_registered=' . $presubmit_found . '/' . $presubmit_count;

file_put_contents( $presubmit_out, implode( "\n", $presubmit_lines ) . "\n", FILE_APPEND );
