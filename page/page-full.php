<?php
/**
 * Template part for displaying full page content in page.php
Template Name: PleinePage
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package StrapPress
 */

get_header(); ?>

<div class="<?php echo (!empty(esc_attr(get_theme_mod( 'ptibogxivtheme_container_type')))?esc_attr(get_theme_mod( 'ptibogxivtheme_container_type')):'container'); ?> site-content">
  <div class="row min-vh-100" <?php if(get_theme_mod( 'ptibogxivtheme_cardcontent' )): ?>style="<?php echo ptibogxivtheme_gradient(); ?>"<?php endif; ?>>
    <div class="col-12">
      <div id="content" role="main" tabindex="-1">
        <?php get_template_part('loops/content', 'full'); ?>
      </div><!-- /#content -->
    </div>
  </div><!-- /.row -->
</div><!-- /.container -->

<?php get_footer(); ?>
