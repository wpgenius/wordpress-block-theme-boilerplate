<?php
/**
 * Theme functions. A block theme needs very little PHP: templates, parts and
 * patterns are files, and styles live in theme.json.
 *
 * @package wordpress-block-theme-boilerplate
 */

defined( 'ABSPATH' ) || exit;

// The theme version, read from style.css (the release workflow writes it there).
define( 'MYTHEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

if ( ! function_exists( 'mytheme_setup' ) ) {
	/**
	 * Loads style.css in the editor, so blocks look the same there.
	 *
	 * @return void
	 */
	function mytheme_setup() {
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'mytheme_setup' );

if ( ! function_exists( 'mytheme_enqueue_styles' ) ) {
	/**
	 * Loads style.css on the front end. Most styles come from theme.json;
	 * style.css holds the few rules theme.json cannot express.
	 *
	 * @return void
	 */
	function mytheme_enqueue_styles() {
		wp_enqueue_style(
			'mytheme-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			MYTHEME_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_styles' );

if ( ! function_exists( 'mytheme_pattern_categories' ) ) {
	/**
	 * Registers the theme's own pattern category. Patterns in patterns/ are
	 * registered from their file headers; their "Categories:" line uses it.
	 *
	 * @return void
	 */
	function mytheme_pattern_categories() {
		register_block_pattern_category(
			'mytheme',
			array(
				'label'       => _x( 'WordPress Block Theme Boilerplate', 'Block pattern category', 'wordpress-block-theme-boilerplate' ),
				'description' => __( 'Sections made for this theme.', 'wordpress-block-theme-boilerplate' ),
			)
		);
	}
}
add_action( 'init', 'mytheme_pattern_categories' );
