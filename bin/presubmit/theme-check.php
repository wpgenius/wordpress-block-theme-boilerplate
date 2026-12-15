<?php
/**
 * Pre-submission check: Theme Check (the plugin the WordPress.org theme
 * review uses) on the packaged theme. Writes /sp/theme-check.txt: one line
 * per message ("REQUIRED", "WARNING", "RECOMMENDED" or "INFO", then the
 * text), and a last line with the counts.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the theme.
 */

require_once '/wordpress/wp-load.php';

$presubmit_lines = array();
try {
	$presubmit_dir = WP_PLUGIN_DIR . '/theme-check';
	require_once $presubmit_dir . '/checkbase.php';
	require_once $presubmit_dir . '/main.php';

	$presubmit_theme = wp_get_theme( PRESUBMIT_THEME );
	if ( ! $presubmit_theme->exists() ) {
		throw new RuntimeException( 'Theme ' . PRESUBMIT_THEME . ' not found' );
	}
	$presubmit_plugin   = get_file_data( $presubmit_dir . '/theme-check.php', array( 'Version' => 'Version' ) );
	$presubmit_lines[]  = 'theme-check=' . $presubmit_plugin['Version'] . ' wp=' . get_bloginfo( 'version' ) . ' php=' . PHP_VERSION;
	$presubmit_passed   = run_themechecks_against_theme( $presubmit_theme, PRESUBMIT_THEME );
	$presubmit_counts   = array(
		'REQUIRED'    => 0,
		'WARNING'     => 0,
		'RECOMMENDED' => 0,
		'INFO'        => 0,
	);
	$presubmit_messages = array();
	foreach ( $GLOBALS['themechecks'] as $presubmit_check ) {
		if ( $presubmit_check instanceof themecheck ) {
			$presubmit_messages = array_merge( $presubmit_messages, (array) $presubmit_check->getError() );
		}
	}
	foreach ( array_unique( $presubmit_messages ) as $presubmit_message ) {
		$presubmit_type = 'INFO';
		if ( preg_match( '/<span[^>]*>(.*?)<\/span>/', $presubmit_message, $presubmit_match ) ) {
			$presubmit_type = strtoupper( trim( rtrim( wp_strip_all_tags( $presubmit_match[1] ), ':' ) ) );
		}
		$presubmit_text = trim( html_entity_decode( wp_strip_all_tags( preg_replace( '/<span[^>]*>.*?<\/span>:?/', '', $presubmit_message, 1 ) ), ENT_QUOTES, 'UTF-8' ), ' :' );
		$presubmit_text = preg_replace( '/\s+/', ' ', $presubmit_text );
		if ( ! isset( $presubmit_counts[ $presubmit_type ] ) ) {
			$presubmit_counts[ $presubmit_type ] = 0;
		}
		++$presubmit_counts[ $presubmit_type ];
		$presubmit_lines[] = "$presubmit_type $presubmit_text";
	}
	$presubmit_lines[] = 'passed=' . ( $presubmit_passed ? 'yes' : 'no' )
		. ' required=' . $presubmit_counts['REQUIRED']
		. ' warnings=' . $presubmit_counts['WARNING']
		. ' recommended=' . $presubmit_counts['RECOMMENDED']
		. ' info=' . $presubmit_counts['INFO'];
} catch ( Throwable $presubmit_e ) {
	$presubmit_lines[] = 'FATAL ' . get_class( $presubmit_e ) . ': ' . $presubmit_e->getMessage() . ' @ ' . $presubmit_e->getFile() . ':' . $presubmit_e->getLine();
}

file_put_contents( '/sp/theme-check.txt', implode( "\n", $presubmit_lines ) . "\n" );
