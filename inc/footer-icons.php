<?php
/**
 * Kverulant Child: ikony a vlajka pro patičku.
 *
 * Ikony sítí jsou zjednodušené (stejné jako ve schváleném návrhu patičky), barva se bere z currentColor.
 * Vlajka se vkládá do položky menu Patička, která má CSS třídu kv-lang-en.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SVG ikona sítě. Jména: facebook, twitter, youtube, instagram, linkedin, podcast.
 */
function kv_footer_icon( $name ) {
	$open = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
	$icons = array(
		'facebook'  => '<text x="12" y="19" text-anchor="middle" font-family="Open Sans, sans-serif" font-weight="700" font-size="20" fill="currentColor" stroke="none">f</text>',
		'twitter'   => '<path d="M5 5l14 14M19 5L5 19"/>',
		'youtube'   => '<rect x="3" y="6" width="18" height="12" rx="3.5"/><path d="M10 9.5v5l4.5-2.5z" fill="currentColor"/>',
		'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.8" cy="7.2" r=".6" fill="currentColor"/>',
		'linkedin'  => '<text x="12" y="18" text-anchor="middle" font-family="Open Sans, sans-serif" font-weight="700" font-size="14" fill="currentColor" stroke="none">in</text>',
		'podcast'   => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M6 11a6 6 0 0 0 12 0M12 17v4M9 21h6"/>',
	);
	return isset( $icons[ $name ] ) ? $open . $icons[ $name ] . '</svg>' : '';
}

/**
 * Britská vlajka (24 × 12 px) před textem položky „About Kverulant“.
 */
function kv_footer_flag_uk() {
	return '<svg class="kv-footer__flag" viewBox="0 0 60 30" width="24" height="12" aria-hidden="true" focusable="false">'
		. '<clipPath id="kv-flag-clip"><path d="M30 15h30v15zv15h-30zh-30v-15zv-15h30z"/></clipPath>'
		. '<path d="M0 0v30h60v-30z" fill="#012169"/>'
		. '<path d="M0 0l60 30m0-30l-60 30" stroke="#fff" stroke-width="6"/>'
		. '<path d="M0 0l60 30m0-30l-60 30" clip-path="url(#kv-flag-clip)" stroke="#C8102E" stroke-width="4"/>'
		. '<path d="M30 0v30m-30-15h60" stroke="#fff" stroke-width="10"/>'
		. '<path d="M30 0v30m-30-15h60" stroke="#C8102E" stroke-width="6"/>'
		. '</svg>';
}

/* Položka menu s třídou kv-lang-en: vlajka před textem a lang="en" na odkazu. */
add_filter( 'nav_menu_item_title', function ( $title, $item ) {
	if ( in_array( 'kv-lang-en', (array) $item->classes, true ) ) {
		return kv_footer_flag_uk() . $title;
	}
	return $title;
}, 10, 2 );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	if ( in_array( 'kv-lang-en', (array) $item->classes, true ) ) {
		$atts['lang'] = 'en';
	}
	return $atts;
}, 10, 2 );
