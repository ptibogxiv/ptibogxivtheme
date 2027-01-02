<!DOCTYPE html> 
<html <?php language_attributes(); ?> class="no-js" data-bs-theme="light">
<head>
  <meta charset="utf-8">
<?php
if ( is_single() ) {
    $desc = get_the_title();
} else {
    $desc = get_bloginfo('name') . ' - ' . get_bloginfo('description');
}
$site_icon_url = get_site_icon_url();
$query_string = http_build_query( wp_unslash( $_GET ), '', '&', PHP_QUERY_RFC3986 );
$container_class = get_theme_mod( 'ptibogxivtheme_container_type', 'container' );
if ( ! in_array( $container_class, array( 'container', 'container-fluid' ), true ) ) {
    $container_class = 'container';
}
?>
<meta name="description" content="<?php echo esc_attr( $desc ); ?>" />
  <meta name="theme-color" content="#<?php echo esc_attr( get_background_color() ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
  <?php if ( $site_icon_url ) : ?>
    <link rel="icon" href="<?php echo esc_url( $site_icon_url ); ?>">
  <?php endif; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'contains-inline' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
} else {
    do_action( 'wp_body_open' );
}
?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'ptibogxivtheme' ); ?></a>

<nav class="navbar md:navbar-expand bg-1 sticky-top <?php echo esc_attr( ptibogxivtheme_NavbarTopBg() ); ?>" data-bs-theme="<?php echo esc_attr( ptibogxivtheme_NavbarTopTheme() ); ?>" aria-label="<?php esc_attr_e( 'Primary navigation', 'ptibogxivtheme' ); ?>">
  <div class="<?php echo esc_attr( $container_class ); ?>">
    <?php if (get_theme_mod( 'ptibogxivtheme_brand_style') == 'home_mode' && (! empty(get_theme_mod( 'ptibogxivtheme_carousel')) || get_header_image())) { ?>
    <a class="navbar-brand" href="<?php echo esc_url( home_url('/') ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><div class='d-block md:d-none'><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div><div class='d-none md:d-block' aria-hidden="true"><i class='fa-regular fa-home'></i></div></a>
    <?php } elseif (get_theme_mod( 'ptibogxivtheme_brand_style') == 'dual_mode' && !get_header_image()) {
    $image_attributes = wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'full', false); 
    if ( $image_attributes ) : ?>
    <a class="navbar-brand" href="<?php echo esc_url( home_url('/') ); ?>"><img src="<?php echo esc_url($image_attributes[0]); ?>" height="30px" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"/></a>
    <?php endif; ?>&nbsp;<a class="navbar-brand" href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
    <?php } elseif (get_theme_mod( 'ptibogxivtheme_brand_style') == 'logo_mode' && !get_header_image()) {
    $image_attributes = wp_get_attachment_image_src( get_theme_mod( 'custom_logo' ), 'full', false); 
    if ( $image_attributes ) : ?>
    <a class="navbar-brand" href="<?php echo esc_url( home_url('/') ); ?>"><img src="<?php echo esc_url($image_attributes[0]); ?>" height="30px" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"/></a>
    <?php endif; ?>
    <?php } else {
    ?><a class="navbar-brand <?php echo esc_attr( ptibogxivtheme_NavbarTopFg() ); ?>" href="<?php echo esc_url( home_url('/') ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a><?php
    } ?>
    <?php if ( function_exists('dolikiosk') && ! empty(dolikiosk()) ) {
       $redirect_to = doliconnecturl('doliaccount');
    } elseif (is_front_page()) {
      $redirect_to = home_url();
    } else {
      $redirect_to = get_permalink();
    } ?>
    <div class="d-block md:d-none">
      <?php echo ptibogxivtheme_LoginMenu($redirect_to); ?>
    </div>
    <dialog class="drawer drawer-start drawer-translucent" id="navbarDrawer" tabindex="-1" aria-label="<?php esc_attr_e( 'Navigation', 'ptibogxivtheme' ); ?>">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarTextLabel"><?php esc_html_e( 'Menu', 'ptibogxivtheme' ); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="<?php esc_attr_e( 'Close', 'ptibogxivtheme' ); ?>"></button>
      </div>
      <div class="drawer-body">
        <?php
        wp_nav_menu( array(
          'theme_location'	=> 'navbar',
          'container'       => false,
          'menu_class'		  => '',
          'fallback_cb'		  => '__return_false',
          'items_wrap'		  => '<ul id="%1$s" class="navbar-nav me-auto mb-3 lg:mb-0 %2$s">%3$s</ul>',
          'depth'			      => 0,
          'walker'  	      => new ptibogxivtheme_walker_nav_menu()
        ) );
        ?>
        <div class="d-flex d-none md:d-block">
          <ul class="navbar-nav">
            <?php if ( ( function_exists('doliModalButton') && function_exists('doliListLang') && !empty(doliListLang(array( 'raw' => 1 ))) ) && !(is_multisite() && !empty(get_theme_mod( 'ptibogxivtheme_networkbar_color'))) ) { ?>
              <li class="nav-item"><?php echo doliModalButton('doliSelectlang', 'doliselectlangheader', "<i class='fa-solid fa-language fa-2x fa-fw' aria-hidden='true'></i><span class='screen-reader-text'>".esc_html__('Choose language', 'ptibogxivtheme')."</span>", 'button', 'nav-link '.ptibogxivtheme_NavbarTopFg(), get_the_ID(), $query_string); ?></li>
            <?php } ?>
            <?php echo ptibogxivtheme_LoginMenu($redirect_to); ?>
            <?php if ( function_exists('doliconnecturl') && doliconnectid('dolicart') > 0 ) {
              $cart_item_count = doliconnect_countitems( doliConnect( 'order', wp_get_current_user() ) );
              $cart_aria_label = sprintf(
                _n( 'Cart, %s item', 'Cart, %s items', $cart_item_count, 'ptibogxivtheme' ),
                number_format_i18n( $cart_item_count )
              );
            ?>
              <?php if (!is_page(doliconnectid('dolicart')) && function_exists('doliOffcanvasCart')) { ?>
                <li class="nav-item"><button type="button" class="nav-link <?php echo esc_attr( ptibogxivtheme_NavbarTopFg() ); ?>" data-bs-toggle="drawer" data-bs-target="#offcanvasDoliCartLabel" aria-controls="offcanvasDoliCartLabel" aria-expanded="false" aria-label="<?php echo esc_attr( $cart_aria_label ); ?>"><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i><span class="fa-layers-counter" id="DoliHeaderCartItems" style="background:Tomato"><?php echo esc_html( number_format_i18n( $cart_item_count ) ); ?></span></span></button></li>
              <?php } else { ?>
                <li class="nav-item"><a class="nav-link <?php echo esc_attr( ptibogxivtheme_NavbarTopFg() ); ?>" href="<?php echo esc_url( doliconnecturl('dolicart') ); ?>" aria-label="<?php echo esc_attr( $cart_aria_label ); ?>"><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i><span class="fa-layers-counter" id="DoliFooterCartItems" style="background:Tomato"><?php echo esc_html( number_format_i18n( $cart_item_count ) ); ?></span></span></a></li>
              <?php } ?>
            <?php } ?>
          </ul>
        </div>
      </div>
      <div class="drawer-footer">
        <div class= "d-block lg:d-none">
        </div>
      </div>
    </dialog>
  </div>
</nav>