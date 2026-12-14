<?php
/**
 * Kverulant Child: načtení stylů.
 * Nejdřív styly rodiče, potom naše tokeny, aby je šlo přepsat.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/class-kv-nav-walker.php';

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'kverulant-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	wp_enqueue_style(
		'kverulant-tokens',
		get_stylesheet_directory_uri() . '/assets/css/tokens.css',
		array( 'kverulant-parent' ),
		$version
	);

	wp_enqueue_style(
		'kverulant-buttons',
		get_stylesheet_directory_uri() . '/assets/css/buttons.css',
		array( 'kverulant-tokens' ),
		$version
	);

	wp_enqueue_style(
		'kverulant-card',
		get_stylesheet_directory_uri() . '/assets/css/card.css',
		array( 'kverulant-tokens' ),
		$version
	);
} );
