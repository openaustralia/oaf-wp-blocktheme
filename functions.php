<?php
/**
 * OpenAustralia Foundation block theme functions.
 *
 * @package oaf-wp-blocktheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Editable theme options (used by patterns on the front end too).
require_once get_template_directory() . '/inc/options.php';

// People post type + taxonomy (registered on the front end and in admin).
require_once get_template_directory() . '/inc/people.php';

// Volunteer contributors: fetch from GitHub, cache and self-host for the People page.
require_once get_template_directory() . '/inc/contributors.php';

// Local avatars (People images instead of Gravatar) for bylines and comments.
require_once get_template_directory() . '/inc/avatars.php';

// Job title under the author's name on a single post.
require_once get_template_directory() . '/inc/byline.php';

// Live statistics (wp-alaveteli-stats plugin when present), used by patterns.
require_once get_template_directory() . '/inc/stats.php';

// The required pages (definition and content lookup), read on the front end and in admin.
require_once get_template_directory() . '/inc/required-pages.php';

// Contact form: route Jetpack multi-step submissions by enquiry type.
require_once get_template_directory() . '/inc/contact-form.php';

// Render pattern pages that carry a stale template with page-no-title.
require_once get_template_directory() . '/inc/templates.php';

// Reconciling the required pages (the write policy): admin and WP-CLI, never the front end.
if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once get_template_directory() . '/inc/reconcile-pages.php';
}

// Admin-only: required-page creation and the theme settings screen.
if ( is_admin() ) {
	require_once get_template_directory() . '/inc/pages.php';
	require_once get_template_directory() . '/inc/admin.php';
	require_once get_template_directory() . '/inc/contributors-admin.php';
}

if ( ! function_exists( 'oaf_setup' ) ) {
	/**
	 * Theme supports. Most FSE supports are implicit, these are the extras.
	 */
	function oaf_setup() {
		load_theme_textdomain( 'oaf-wp-blocktheme', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'post-thumbnails' );

		// Load the stylesheets into the Site Editor / block editor so it matches
		// the front end. Same order as the front-end enqueue: the vendored OAF
		// Standard Footer first, then style.css so theme overrides win.
		add_editor_style( array( 'assets/css/oaf-footer.css', 'style.css' ) );
	}
}
add_action( 'after_setup_theme', 'oaf_setup' );

if ( ! function_exists( 'oaf_enqueue_assets' ) ) {
	/**
	 * Enqueue the theme stylesheets on the front end.
	 */
	function oaf_enqueue_assets() {
		// The vendored OAF Standard Footer (github.com/openaustralia/oaf-standard-footer).
		// The version mirrors the version comment at the top of the file - the only
		// marker the standard footer carries - so bump both together on upgrade.
		wp_enqueue_style(
			'oaf-standard-footer',
			get_template_directory_uri() . '/assets/css/oaf-footer.css',
			array(),
			'2.0.1'
		);

		wp_enqueue_style(
			'oaf-style',
			get_stylesheet_uri(),
			array( 'oaf-standard-footer' ),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'oaf_enqueue_assets' );

// Fonts are self-hosted: the Fira Sans and Merriweather woff2 files in
// assets/fonts/ are registered via theme.json `fontFace`, which loads them on
// both the front end and in the editor. No webfont enqueue or preconnect here.

if ( ! function_exists( 'oaf_register_block_assets' ) ) {
	/**
	 * Register the pattern category and custom button block styles used by the
	 * masthead, hero and donate band ("reverse" white-on-maroon and "ghost").
	 */
	function oaf_register_block_assets() {
		register_block_pattern_category(
			'oaf',
			array( 'label' => __( 'OpenAustralia Foundation', 'oaf-wp-blocktheme' ) )
		);

		register_block_style(
			'core/button',
			array(
				'name'  => 'oaf-rev',
				'label' => __( 'Reverse (white on maroon)', 'oaf-wp-blocktheme' ),
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'oaf-ghost',
				'label' => __( 'Ghost (outline on maroon)', 'oaf-wp-blocktheme' ),
			)
		);
	}
}
add_action( 'init', 'oaf_register_block_assets' );

if ( ! function_exists( 'oaf_register_blocks' ) ) {
	/**
	 * Register theme blocks from their block.json metadata.
	 */
	function oaf_register_blocks() {
		register_block_type( get_template_directory() . '/blocks/raisely-donation-form' );
		register_block_type( get_template_directory() . '/blocks/people-grid' );
		register_block_type( get_template_directory() . '/blocks/contributors' );
	}
}
add_action( 'init', 'oaf_register_blocks' );
