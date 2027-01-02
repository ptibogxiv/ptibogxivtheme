<?php
// Amélioration de la fonction de pagination pour WordPress
function ptibogxivtheme_pagination() {
    global $wp_query;

    $big = 999999999; // Nombre improbable pour remplacer dans les liens

    // Générer les liens de pagination
    $paginate_links = paginate_links( array(
        'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link($big) ) ),
        'format' => '?paged=%#%',
        'current' => max( 1, get_query_var('paged') ),
        'total' => $wp_query->max_num_pages,
        'mid_size' => 2,
        'prev_next' => true,
        'prev_text' => '<span aria-hidden="true">&larr;</span> ' . esc_html__( 'Newer posts', 'ptibogxivtheme' ),
        'next_text' => esc_html__( 'Older posts', 'ptibogxivtheme' ) . ' <span aria-hidden="true">&rarr;</span>',
        'type' => 'array'
    ) );

    // Vérifier si des liens de pagination existent
    if ( $paginate_links ) {
        echo '<nav aria-label="' . esc_attr__( 'Posts navigation', 'ptibogxivtheme' ) . '">';
        echo '<ul class="pagination pagination-sm justify-content-center">';

        foreach ( $paginate_links as $link ) {
            if ( strpos( $link, 'current' ) !== false ) {
                echo '<li class="page-item active" aria-current="page">' . str_replace( 'page-numbers', 'page-link', $link ) . '</li>';
            } elseif ( strpos( $link, 'dots' ) !== false ) {
                echo '<li class="page-item disabled"><span class="page-link">' . $link . '</span></li>';
            } else {
                echo '<li class="page-item">' . str_replace( 'page-numbers', 'page-link', $link ) . '</li>';
            }
        }

        echo '</ul>';
        echo '</nav>';
    }
}