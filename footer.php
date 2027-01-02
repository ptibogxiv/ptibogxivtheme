<footer class="p-3 theme-inverse theme-contrast">
<div class="container">
<?php
$refresh = isset( $_GET['refresh'] ) && ! is_array( $_GET['refresh'] )
    ? sanitize_text_field( wp_unslash( $_GET['refresh'] ) )
    : false;
?>
<br>
<div class="row">
<div class="col-6 md:col-3">
<?php if (! is_active_sidebar('payment-footer-widget-area') && function_exists('callDoliApi') && function_exists('doliconnectid') && !empty(doliconnectid('dolicart'))) { ?>
<h2 class="h5"><?php esc_html_e('Payment modes', 'ptibogxivtheme'); ?></h2><div class="text-center" role="group" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'ptibogxivtheme' ); ?>">
<?php
if (doliCheckModules('doliconnector')) {
  $request = "/doliconnector/0/paymentmethods";
  $listpaymentmethods = callDoliApi("GET", $request, null, dolidelay('paymentmethods', $refresh));
  $payment_types = isset( $listpaymentmethods->stripe->types ) && is_array( $listpaymentmethods->stripe->types )
      ? $listpaymentmethods->stripe->types
      : array();
  ?>
  <?php if ( in_array('card', $payment_types, true) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'Visa, Mastercard and American Express', 'ptibogxivtheme' ); ?></span><i class="fab fa-cc-visa fa-3x fa-fw" aria-hidden="true"></i><i class="fab fa-cc-mastercard fa-3x fa-fw" aria-hidden="true"></i><i class="fab fa-cc-amex fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
  <?php if ( in_array('payment_request_api', $payment_types, true) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'Apple Pay', 'ptibogxivtheme' ); ?></span><i class="fab fa-cc-apple-pay fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
  <?php if ( in_array('sepa_debit', $payment_types, true) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'SEPA direct debit', 'ptibogxivtheme' ); ?></span><i class="fa-solid fa-university fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
  <?php if ( in_array('ideal', $payment_types, true) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'iDEAL', 'ptibogxivtheme' ); ?></span><i class="fab fa-ideal fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->VIR) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'Bank transfer', 'ptibogxivtheme' ); ?></span><i class="fa-solid fa-university fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->CHQ) ) { ?><span class="screen-reader-text"><?php esc_html_e( 'Cheque', 'ptibogxivtheme' ); ?></span><i class="fa-solid fa-money-check fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
<?php } ?>
<?php if ( function_exists('dolikiosk') && dolikiosk() ) { ?><span class="screen-reader-text"><?php esc_html_e( 'Cash', 'ptibogxivtheme' ); ?></span><i class="fa-solid fa-money-bill-alt fa-3x fa-fw" aria-hidden="true"></i><?php } ?>
</div>
<?php } else { 
dynamic_sidebar('payment-footer-widget-area'); } ?>
<br></div><div class="col-6 md:col-3">
<?php if (! is_active_sidebar('social-footer-widget-area') && function_exists('callDoliApi')) {
$company = callDoliApi("GET", "/setup/company", null, dolidelay('constante', $refresh));
?><h2 class="h5"><?php esc_html_e('Social networks', 'ptibogxivtheme'); ?></h2>
<?php
$social_networks = isset( $company->socialnetworks )
    && ! isset( $company->socialnetworks->error )
    && ( is_array( $company->socialnetworks ) || is_object( $company->socialnetworks ) )
        ? $company->socialnetworks
        : array();
foreach ( $social_networks as $social => $url ) {
    if ( ! is_string( $url ) ) {
        continue;
    }

    $safe_url = esc_url( $url );
    if ( '' === $safe_url ) {
        continue;
    }

    $social_class = sanitize_html_class( (string) $social );
    if ( '' === $social_class ) {
        continue;
    }
?>
<a href="<?php echo $safe_url; ?>" rel="noopener noreferrer" class="btn btn-<?php echo esc_attr( $social_class ); ?> btn-circle btn-lg" target="_blank"><i class="fab fa-<?php echo esc_attr( $social_class ); ?> fa-fw"></i></a>
<?php } ?>
<?php } else { 
    dynamic_sidebar('social-footer-widget-area'); 
}?>
</div>
<div class="col-12 md:col-6">
  <div class="row"><div class="col-6">
    <?php dynamic_sidebar('address-footer-widget-area'); ?>
  </div>
  <div class="col-6"><h2 class="h5"><?php esc_html_e('Resources', 'ptibogxivtheme'); ?></h2>
<?php if ((current_user_can( 'administrator' ) or current_user_can( 'editor' )) && defined('PTIBOGXIV_NET_WEBMAIL')) { ?><br><a href="<?php echo esc_url( (string) constant('PTIBOGXIV_NET_WEBMAIL') ); ?>" rel="noopener noreferrer" class="text-reset" target="_webmail">Webmail</a><?php } ?>
<?php if ((current_user_can( 'administrator' ) or current_user_can( 'editor' )) && defined('PTIBOGXIV_NET_CLOUD')) { ?><br><a href="<?php echo esc_url( (string) constant('PTIBOGXIV_NET_CLOUD') ); ?>" rel="noopener noreferrer" class="text-reset" target="_cloud">Serveur/Cloud</a><?php } ?>
<?php if (!empty(doliconnectid('dolitos'))) { ?><br><a href="<?php echo esc_url( doliconnecturl('dolitos') ); ?>" class="text-reset"><?php esc_html_e('Terms of service', 'ptibogxivtheme'); ?></a><?php } ?>
</div></div></div><div class="col-6">
</div><div class="col-6">
<?php if ( function_exists('dolikiosk') && dolikiosk() ) { ?>
  <div class="text-right" id="dolikiosk"><?php esc_html_e('Kiosk mode ON', 'ptibogxivtheme'); ?> <i class="fa-solid fa-desktop"></i></div>
<?php } ?>
</div></div>
<br>
<div class="row">
<div class="col">
  <p class="text-center"><small><i class="fa-regular fa-copyright"></i> <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo('name') ); ?><br><?php esc_html_e('All rights reserved', 'ptibogxivtheme'); ?><?php if (function_exists('doliModalButton')) { ?> - <?php echo doliModalButton('legacy', 'legacyfooter', esc_html__('Legal notice', 'ptibogxivtheme'), 'a' , 'text-reset'); } ?></p>
  <p class="text-center"><small><?php 
  $credit_allowed_html = array(
    'a' => array(
      'class' => true,
      'href' => true,
      'rel' => true,
    ),
    'b' => array(),
    'i' => array(
      'class' => true,
    ),
  );
  if ( defined('PTIBOGXIV_NET') ) {
    echo wp_kses(
      sprintf(
        __( 'Designed with <i class="fa-solid fa-heart fg-danger"></i> by <b>%s</b> and hosted with <i class="fa-solid fa-leaf fg-success"></i> by <b>%s</b>', 'ptibogxivtheme' ),
        '<a href="https://ptibogxiv.eu" rel="noopener noreferrer" class="text-reset">ptibogxiv.eu</a>',
        '<a href="https://www.infomaniak.com/goto/fr/home?utm_term=5de6793fdf41b" rel="noopener noreferrer" class="text-reset">Infomaniak</a>'
      ),
      $credit_allowed_html
    );
  } else {
    echo wp_kses(
      sprintf(
        __( 'Designed with <i class="fa-solid fa-heart fg-danger"></i> by <b>%s</b>', 'ptibogxivtheme' ),
        '<a href="https://ptibogxiv.eu" rel="noopener noreferrer" class="text-reset">ptibogxiv.eu</a>'
      ),
      $credit_allowed_html
    );
  } ?>
  </small></small>
  </p>
</div>
</div></div>
<nav class="navbar navbar-translucent fixed-bottom pb-1 d-block md:d-none" aria-label="<?php esc_attr_e( 'Quick navigation', 'ptibogxivtheme' ); ?>">
  <div class="container-fluid">
    <div class="btn-group d-flex p-2" role="group" aria-label="<?php esc_attr_e( 'Bottom menu', 'ptibogxivtheme' ); ?>">
      <button class="btn btn-link theme-inverse w-100" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'ptibogxivtheme' ); ?>">
        <i class="fa-solid fa-bars fa-2x fa-fw"></i><br><small><?php esc_html_e('Menu', 'ptibogxivtheme'); ?></small>
      </button>
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="btn btn-link theme-inverse w-100" ><i class='fa-regular fa-home fa-2x fa-fw'></i><br><small><?php esc_html_e('Home', 'ptibogxivtheme'); ?></small></a>
      <?php if ( function_exists('doliconnecturl') && doliconnectid('dolicart') > 0 ) {
        $cart_item_count = doliconnect_countitems( doliConnect( 'order', wp_get_current_user() ) );
        $cart_aria_label = sprintf(
          _n( 'Cart, %s item', 'Cart, %s items', $cart_item_count, 'ptibogxivtheme' ),
          number_format_i18n( $cart_item_count )
        );
      ?>
        <?php if (!is_page(doliconnectid('dolicart')) && function_exists('doliOffcanvasCart')) { ?>
          <button class="btn btn-link theme-inverse w-100" type="button" data-bs-toggle="drawer" data-bs-target="#offcanvasDoliCartLabel" aria-controls="offcanvasDoliCartLabel" aria-label="<?php echo esc_attr( $cart_aria_label ); ?>"><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i><span class="fa-layers-counter" id="DoliFooterCartItems" style="background:Tomato"><?php echo esc_html( number_format_i18n( $cart_item_count ) ); ?></span></span><br><small><?php esc_html_e('Cart', 'ptibogxivtheme'); ?></small></button>
        <?php } else { ?>
          <a href="<?php echo esc_url( doliconnecturl('dolicart') ); ?>" class="btn btn-link theme-inverse w-100" aria-label="<?php echo esc_attr( $cart_aria_label ); ?>"><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping" aria-hidden="true"></i><span class="fa-layers-counter" id="DoliFooterCartItems" style="background:Tomato"><?php echo esc_html( number_format_i18n( $cart_item_count ) ); ?></span></span><br><small><?php esc_html_e('Cart', 'ptibogxivtheme'); ?></small></a>
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</nav>
</footer>
<?php wp_footer(); ?>
</body>
</html>