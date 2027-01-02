<?php

class ptibogxivtheme_walker_nav_menu extends Walker_Nav_menu {
	private $submenu_ids = array();

	function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$submenu_id = isset( $this->submenu_ids[ $depth ] ) ? $this->submenu_ids[ $depth ] : '';
		$output .= "\n$indent<ul class=\"menu depth_$depth\" id=\"" . esc_attr( $submenu_id ) . "\">\n";
	}

	function end_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "$indent</ul>\n";
	}

	function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = $depth ? str_repeat( "\t", $depth ) : '';
		$has_children = ! empty( $args->walker->has_children )
			|| in_array( 'menu-item-has-children', (array) $item->classes, true );
		$submenu_id = 'submenu-' . absint( $item->ID );
		if ( $has_children ) {
			$this->submenu_ids[ $depth ] = $submenu_id;
		}

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = ( $item->current || $item->current_item_ancestor ) ? 'active' : '';
		$classes[] = 0 === $depth ? 'nav-item' : '';
		$classes[] = 'nav-item-' . absint( $item->ID );
		if ( $has_children && $depth > 0 ) {
			$classes[] = 'submenu';
		}

		$class_names = implode( ' ', array_filter( apply_filters( 'nav_menu_css_class', $classes, $item, $args ) ) );
		$menu_item_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args );
		$menu_item_id = $menu_item_id ? ' id="' . esc_attr( $menu_item_id ) . '"' : '';
		$output .= $indent . '<li' . $menu_item_id . ' class="' . esc_attr( $class_names ) . '">';

		$is_submenu_toggle = $has_children && ( $depth > 0 || empty( $item->url ) );
		$is_plain_item = ! $has_children && empty( $item->url );
		$attributes = ! empty( $item->attr_title ) ? ' title="' . esc_attr( $item->attr_title ) . '"' : '';
		if ( ! $is_submenu_toggle && ! $is_plain_item ) {
			$attributes .= ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
			$attributes .= ! empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';
			$attributes .= ! empty( $item->url ) ? ' href="' . esc_url( $item->url ) . '"' : '';
		}

		$link_class = 0 === $depth ? 'nav-link' : 'menu-item';
		$attributes .= ' class="' . esc_attr( $link_class . ' ' . ptibogxivtheme_NavbarTopFg() ) . '"';
		if ( $item->current ) {
			$attributes .= ' aria-current="page"';
		}
		if ( $has_children ) {
			$attributes .= ' aria-expanded="false" aria-controls="' . esc_attr( $submenu_id ) . '"';
			if ( ! $is_submenu_toggle ) {
				$attributes .= ' data-bs-toggle="menu"';
			}
		}

		$item_output = $args->before;
		$item_output .= $is_submenu_toggle
			? '<button type="button"' . $attributes . '>'
			: ( $is_plain_item ? '<span' . $attributes . '>' : '<a' . $attributes . '>' );
		$item_output .= $args->link_before . wp_kses_post( apply_filters( 'the_title', $item->title, $item->ID ) ) . $args->link_after;
		$item_output .= $is_submenu_toggle ? '</button>' : ( $is_plain_item ? '</span>' : '</a>' );
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	function end_el( &$output, $item, $depth = 0, $args = array() ) {
		$output .= "</li>\n";
	}
  
}

/*
Register Navbar
*/

register_nav_menu('navbar', __('Navbar', 'ptibogxivtheme'));
