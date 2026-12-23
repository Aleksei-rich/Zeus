<?php
/**
 * ZEUS theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZEUS_THEME_VERSION', '0.1.0' );
define( 'ZEUS_THEME_DIR', get_template_directory() );
define( 'ZEUS_THEME_URI', get_template_directory_uri() );

/**
 * Presentation only. Content model (CPTs, taxonomies, meta fields,
 * editorial admin UI, lead capture, form processing) lives in the
 * zeus-core plugin so it survives a theme change — see
 * docs/CONTENT-MODEL.md and docs/DECISIONS.md, "Theme/plugin
 * separation."
 */
$zeus_includes = array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/template-tags.php',
	'inc/breadcrumbs.php',
	'inc/cabinet-colors.php',
	'inc/seo.php',
	'inc/category-seo.php',
	'inc/robots.php',
	'inc/patterns.php',
	'inc/visual-polish.php',
	'inc/seo-cluster-links.php',
	'inc/content-safety.php',
	'inc/holiday-offer.php',
);

foreach ( $zeus_includes as $zeus_file ) {
	$zeus_path = ZEUS_THEME_DIR . '/' . $zeus_file;
	if ( file_exists( $zeus_path ) ) {
		require_once $zeus_path;
	}
}
