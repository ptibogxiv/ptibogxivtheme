<footer class="p-3 theme-inverse theme-contrast">
<div class="container">
<br>
<div class="row">
<div class="col-6 md:col-3">
<?php if (! is_active_sidebar('payment-footer-widget-area') && function_exists('callDoliApi') && !empty(doliconnectid('dolicart'))) { ?>
<strong><?php _e('Payment modes', 'ptibogxivtheme'); ?></strong><div class="text-center">
<?php
if (doliCheckModules('doliconnector')) {
  $request = "/doliconnector/0/paymentmethods";
  $listpaymentmethods = callDoliApi("GET", $request, null, dolidelay('paymentmethods', esc_attr(isset($_GET["refresh"]) ? $_GET["refresh"] : null)));
  ?>
  <?php if ( isset($listpaymentmethods->stripe) && isset($listpaymentmethods->stripe->types) && in_array('card', $listpaymentmethods->stripe->types) ) { ?><i class="fab fa-cc-visa fa-3x fa-fw"></i><i class="fab fa-cc-mastercard fa-3x fa-fw"></i><i class="fab fa-cc-amex fa-3x fa-fw"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->stripe) && isset($listpaymentmethods->stripe->types) && in_array('payment_request_api', $listpaymentmethods->stripe->types) ) { ?><i class="fab fa-cc-apple-pay fa-3x fa-fw"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->stripe) && isset($listpaymentmethods->stripe->types) && in_array('sepa_debit', $listpaymentmethods->stripe->types) ) { ?><i class="fa-solid fa-university fa-3x fa-fw"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->stripe) && isset($listpaymentmethods->stripe->types) && in_array('ideal', $listpaymentmethods->stripe->types) ) { ?><i class="fab fa-ideal fa-3x fa-fw"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->VIR) ) { ?><i class="fa-solid fa-university fa-3x fa-fw"></i><?php } ?>
  <?php if ( isset($listpaymentmethods->CHQ) ) { ?><i class="fa-solid fa-money-check fa-3x fa-fw"></i><?php } ?>
<?php } ?>
<?php if ( ! empty(dolikiosk()) ) { ?> <i class="fa-solid fa-money-bill-alt fa-3x fa-fw"></i><?php } ?>
</div>
<?php } else { 
dynamic_sidebar('payment-footer-widget-area'); } ?>
<br></div><div class="col-6 md:col-3">
<?php if (! is_active_sidebar('social-footer-widget-area') && function_exists('callDoliApi')) {
$company = callDoliApi("GET", "/setup/company", null, dolidelay('constante', esc_attr(isset($_GET["refresh"]) ? $_GET["refresh"] : null)));
?><strong><?php _e('Social networks', 'ptibogxivtheme'); ?><br></strong>
<?php if ( !isset( $company->socialnetworks->error ) && $company->socialnetworks != null ) { foreach ($company->socialnetworks as $social => $url) { ?>
<a href="<?php esc_url($url); ?>" rel="noopener" class="btn btn-<?php echo $social; ?> btn-circle btn-lg" target="_blank"><i class="fab fa-<?php echo $social; ?> fa-fw"></i></a>   
<?php } } ?>
<?php } else { 
    dynamic_sidebar('social-footer-widget-area'); 
}?>
</div>
<div class="col-12 md:col-6">
  <div class="row"><div class="col-6">
    <?php dynamic_sidebar('address-footer-widget-area'); ?>
  </div>
  <div class="col-6"><strong><?php _e('Resources', 'ptibogxivtheme'); ?></strong>
<?php if ((current_user_can( 'administrator' ) or current_user_can( 'editor' )) && defined('PTIBOGXIV_NET_WEBMAIL')) { ?><br><a href="<?php echo constant('PTIBOGXIV_NET_WEBMAIL'); ?>" rel="noopener" class="text-reset" target="_webmail">Webmail</a><?php } ?>
<?php if ((current_user_can( 'administrator' ) or current_user_can( 'editor' )) && defined('PTIBOGXIV_NET_CLOUD')) { ?><br><a href="<?php echo constant('PTIBOGXIV_NET_CLOUD'); ?>" rel="noopener" class="text-reset" target="_cloud">Serveur/Cloud</a><?php } ?>
<?php if (!empty(doliconnectid('dolitos'))) { ?><br><a href="<?php echo doliconnecturl('dolitos'); ?>" class="text-reset"><?php _e('Terms of service', 'ptibogxivtheme'); ?></a><?php } ?>
</div></div></div><div class="col-6">
</div><div class="col-6"><div class="text-right" id="dolikiosk" style="display: none"><?php _e('Kiosk mode ON', 'ptibogxivtheme'); ?> <i class="fa-solid fa-desktop"></i></div>
<?php 
if (function_exists('dolikiosk') && ! empty(dolikiosk()) ) {
echo "<script>";
?>
var kioskip = '<?php echo $_SERVER['REMOTE_ADDR']; ?>';
var ipkiosk = ['<?php echo implode("','",get_option('doliconnect_ipkiosk')); ?>'];
var akiosk = ipkiosk.indexOf(kioskip);
if (akiosk >= 0) {
document.getElementById("dolikiosk").style.display = "block";
}
<?php
echo "</script>";
}
?>     
</div></div>
<br>
<div class="row">
<div class="col">
  <p class="text-center"><small><i class="fa-regular fa-copyright"></i> <?php echo date('Y'); ?> <?php echo get_bloginfo('name'); ?><br><?php _e('All rights reserved', 'ptibogxivtheme'); ?><?php if (function_exists('doliModalButton')) { ?> - <?php echo doliModalButton('legacy', 'legacyfooter', __('Legal notice', 'ptibogxivtheme'), 'a' , 'text-reset'); } ?></p>
  <p class="text-center"><small><?php 
  if ( defined('PTIBOGXIV_NET') ) {
    echo sprintf( __('Designed with <i class="fa-solid fa-heart fg-danger"></i> by <b>%s</b> and hosted with <i class="fa-solid fa-leaf fg-success"></i> by <b>%s</b>', 'ptibogxivtheme'), "<a href='https://ptibogxiv.eu' rel='noopener' class='text-reset'>ptibogxiv.eu</a>", "<a href='https://www.infomaniak.com/goto/fr/home?utm_term=5de6793fdf41b' class='text-reset'>Infomaniak</a>");
  } else {
    echo sprintf( __('Designed with <i class="fa-solid fa-heart fg-danger"></i> by <b>%s</b>', 'ptibogxivtheme'), "<a href='https://ptibogxiv.eu' rel='noopener' class='text-reset'>ptibogxiv.eu</a>");
  } ?>
  </small></small>
  </p>
</div>
</div></div>
<nav class="navbar navbar-translucent fixed-bottom pb-1 d-block md:d-none">
  <div class="container-fluid">
    <div class="btn-group d-flex p-2" role="group" aria-label="Bottom menu">
      <button class="btn btn-link theme-inverse w-100" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'ptibogxivtheme' ); ?>">
        <i class="fa-solid fa-bars fa-2x fa-fw"></i><br><small><?php _e('Menu', 'ptibogxivtheme'); ?></small>
      </button>
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="btn btn-link theme-inverse w-100" ><i class='fa-regular fa-home fa-2x fa-fw'></i><br><small><?php _e('Home', 'ptibogxivtheme'); ?></small></a> 
      <?php if ( function_exists('doliconnecturl') && doliconnectid('dolicart') > 0 ) { ?>
        <?php if (!is_page(doliconnectid('dolicart')) && function_exists('doliOffcanvasCart')) { ?>
          <button class="btn btn-link theme-inverse w-100" type="button" data-bs-toggle="drawer" data-bs-target="#offcanvasDoliCartLabel" aria-controls="offcanvasDoliCartLabel" aria-label="<?php _e('My account', 'ptibogxivtheme'); ?>"><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping"></i><span class="fa-layers-counter" id="DoliFooterCartItems" style="background:Tomato"><?php echo doliconnect_countitems(doliConnect('order', wp_get_current_user())); ?></span></span><br><small><?php _e('Cart', 'ptibogxivtheme'); ?></small></button>
        <?php } else { ?>
          <a href="<?php echo doliconnecturl('dolicart'); ?>" class="btn btn-link theme-inverse w-100" ><span class="fa-layers fa-2x fa-fw"><i class="fa-solid fa-basket-shopping"></i><span class="fa-layers-counter" id="DoliFooterCartItems" style="background:Tomato"><?php echo doliconnect_countitems(doliConnect('order', wp_get_current_user())); ?></span></span><br><small><?php _e('Cart', 'ptibogxivtheme'); ?></small></a> 
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</nav>
</footer>
<?php wp_footer(); ?>
</body>
</html>