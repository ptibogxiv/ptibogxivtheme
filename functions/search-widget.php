<?php

function ptibogxivtheme_search_form( $form ) {
	$search_id = wp_unique_id( 'ptibogxivtheme-search-' );

	return '<form role="search" aria-label="' . esc_attr__( 'Site search', 'ptibogxivtheme' ) . '" method="get" action="' . esc_url( home_url( '/' ) ) . '">
		<div class="input-group">
			<label class="screen-reader-text" for="' . esc_attr( $search_id ) . '">' . esc_html__( 'Search for:', 'ptibogxivtheme' ) . '</label>
			<input type="search" class="form-control" name="s" id="' . esc_attr( $search_id ) . '" value="' . esc_attr( get_search_query() ) . '" placeholder="' . esc_attr__( 'Your search', 'ptibogxivtheme' ) . '">
			<button class="btn-solid theme-primary" type="submit" aria-label="' . esc_attr__( 'Search', 'ptibogxivtheme' ) . '"><i class="fas fa-search" aria-hidden="true"></i></button>
		</div>
	</form>';
}
add_filter( 'get_search_form', 'ptibogxivtheme_search_form' );
