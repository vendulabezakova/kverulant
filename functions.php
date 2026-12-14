<?php
/**
 * Kverulant Child: načtení stylů.
 *
 * Rodič (kverulant) nenačítá kořenový style.css, ale css/style.css a css/extra.css
 * (handle kverulant-style-css a kverulant-extra-css). Naše styly proto čekají na
 * kverulant-extra-css, aby měly přednost před rodičovskými. Priorita 20 zajistí,
 * že rodič už své styly zaregistroval.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/class-kv-nav-walker.php';
require_once get_stylesheet_directory() . '/inc/footer-icons.php';

/* Menu pro sloupec „Web“ v patičce (spravuje se ve Vzhled → Menu). */
add_action( 'after_setup_theme', function () {
	register_nav_menus( array( 'kv_footer' => 'Patička: sloupec Web' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	$base    = get_stylesheet_directory_uri() . '/assets/css/';

	/* Open Sans z vlastního souboru místo Google Fonts (rodič načítá jen tloušťky 300, 400, 700). */
	wp_dequeue_style( 'opensansfont' );
	wp_deregister_style( 'opensansfont' );
	wp_enqueue_style( 'kverulant-fonts', $base . 'fonts.css', array(), $version );

	wp_enqueue_style( 'kverulant-tokens', $base . 'tokens.css', array( 'kverulant-extra-css', 'kverulant-fonts' ), $version );
	wp_enqueue_style( 'kverulant-buttons', $base . 'buttons.css', array( 'kverulant-tokens' ), $version );
	wp_enqueue_style( 'kverulant-base', $base . 'base.css', array( 'kverulant-tokens' ), $version );
	wp_enqueue_style( 'kverulant-header', $base . 'header.css', array( 'kverulant-buttons' ), $version );
	wp_enqueue_style( 'kverulant-footer', $base . 'footer.css', array( 'kverulant-buttons' ), $version );
	wp_enqueue_style( 'kverulant-card', $base . 'card.css', array( 'kverulant-tokens' ), $version );

	/* Tělo článku: jen detail kauzy (rodičovská šablona single-cases.php, #affair-body). */
	if ( is_singular( 'cases' ) ) {
		wp_enqueue_style( 'kverulant-article', $base . 'article.css', array( 'kverulant-tokens', 'kverulant-buttons' ), $version );
	}

	wp_enqueue_script( 'kverulant-header', get_stylesheet_directory_uri() . '/assets/js/header.js', array(), $version, true );
}, 20 );
