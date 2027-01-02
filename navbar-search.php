<?php
/*
Navbar search form
==================
If you don't want a search form in your navbar, then delete the link to this PHP page from within the navbar in `header.php`.
You can then insert the Search Widget into the sidebar.
*/
?>

<form class="form-inline my-2 my-lg-0" role="search" aria-label="<?php esc_attr_e( 'Site search', 'ptibogxivtheme' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <?php $search_id = wp_unique_id( 'ptibogxivtheme-navbar-search-' ); ?>
  <label class="screen-reader-text" for="<?php echo esc_attr( $search_id ); ?>"><?php esc_html_e( 'Search for:', 'ptibogxivtheme' ); ?></label>
  <input class="form-control mr-sm-2" type="search" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'ptibogxivtheme' ); ?>" name="s" id="<?php echo esc_attr( $search_id ); ?>">
  <button type="submit" class="btn btn-outline-secondary my-2 my-sm-0" aria-label="<?php esc_attr_e( 'Search', 'ptibogxivtheme' ); ?>">
    <i class="fa fa-search" aria-hidden="true"></i>
  </button>
</form>
