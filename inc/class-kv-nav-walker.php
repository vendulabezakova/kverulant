<?php
/**
 * Menu pro hlavičku: dvě úrovně, rozbalení klikem.
 * Položka s podpoložkami se vykreslí jako tlačítko a první řádek podmenu
 * odkazuje na stránku nadřazené položky (přehled). Názvy bere z menu ve WordPressu.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class KV_Nav_Walker extends Walker_Nav_Menu {

	/** Nadřazená položka, ze které se vytvoří první řádek podmenu. */
	private $parent_item = null;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="kv-nav__sub">';
		$item    = $this->parent_item;
		if ( $item && ! empty( $item->url ) && '#' !== $item->url ) {
			$output .= '<li class="kv-nav__subitem"><a class="kv-nav__sublink kv-nav__sublink--all" href="'
				. esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a></li>';
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$has_sub = in_array( 'menu-item-has-children', (array) $item->classes, true );
		$current = ! empty( array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent' ), (array) $item->classes ) );
		$aria    = in_array( 'current-menu-item', (array) $item->classes, true ) ? ' aria-current="page"' : '';
		$title   = esc_html( $item->title );

		if ( 0 === $depth ) {
			$output .= '<li class="kv-nav__item' . ( $has_sub ? ' kv-nav__item--sub' : '' ) . ( $current ? ' is-current' : '' ) . '">';
			if ( $has_sub ) {
				$this->parent_item = $item;
				$output           .= '<button type="button" class="kv-nav__link kv-nav__toggle" aria-expanded="false">' . $title . '</button>';
			} else {
				$output .= '<a class="kv-nav__link" href="' . esc_url( $item->url ) . '"' . $aria . '>' . $title . '</a>';
			}
		} else {
			$output .= '<li class="kv-nav__subitem' . ( $current ? ' is-current' : '' ) . '">'
				. '<a class="kv-nav__sublink" href="' . esc_url( $item->url ) . '"' . $aria . '>' . $title . '</a>';
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
