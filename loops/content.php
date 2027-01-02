<?php
/*
The Default Loop (used by index.php and category.php)
=====================================================

If you require only post excerpts to be shown in index and category pages, then use the [---more---] line within blog posts.

If you require different templates for different post types, then simply duplicate this template, save the copy as, e.g. "content-aside.php", and modify it the way you like it. (The function-call "get_post_format()" within index.php, category.php and single.php will redirect WordPress to use your custom content template.)

Alternatively, notice that index.php, category.php and single.php have a post_class() function-call that inserts different classes for different post types into the section tag (e.g. <section id="" class="format-aside">). Therefore you can simply use e.g. .format-aside {your styles} in css/ptibogxivtheme.css style the different formats in different ways.
*/
?>

<?php if(have_posts()): while(have_posts()): the_post();?><article id="post_<?php the_ID()?>">
<div class="card flex-md-row mb-4 h-md-250 border-light <?php if(!get_theme_mod( 'ptibogxivtheme_shadowcontent' )): ?>shadow-lg<?php endif; ?>" style="<?php echo ptibogxivtheme_gradient(); ?>">
            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'ptibogxivtheme' ), get_the_title() ) ); ?>"><?php echo doliPicture($post, 'card-img-start flex-auto d-none d-md-block rounded-start', 'ptibogxiv_small'); ?></a>
            <div class="card-body d-flex flex-column align-items-start">
              <strong class="d-inline-block mb-2 text-primary small"><?php the_category(', ') ?></strong>
              <h2 class="h4 mb-0"><a href="<?php the_permalink(); ?>"><?php the_title()?></a></h2>
              <div class="mb-1 text-muted small"><i class="fas fa-calendar fa-fw" aria-hidden="true"></i> <?php esc_html_e('Post', 'ptibogxivtheme'); ?> <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php the_time('d F Y') ?></time> <i class="fas fa-comment fa-fw" aria-hidden="true"></i> <?php comments_popup_link( esc_html__( 'No comments yet', 'ptibogxivtheme' ), esc_html__( '1 comment', 'ptibogxivtheme' ), esc_html__( '% comments', 'ptibogxivtheme' ), 'comments-link', esc_html__( 'Comments are off', 'ptibogxivtheme' ) ); ?></div>
              <p class="text-justify"><?php the_excerpt(); ?></p>
            </div>
          </div>
</article><?php endwhile; ?>

<?php if ( function_exists('ptibogxivtheme_pagination') ) { ptibogxivtheme_pagination(); } else if ( is_paged() ) { ?>
<ul class="pagination">
  <li class="page-item older">
    <?php next_posts_link('<i class="fa fa-arrow-left"></i> ' . __('Previous', 'ptibogxivtheme')) ?></li>
  <li class="page-item newer">
    <?php previous_posts_link(__('Next', 'ptibogxivtheme') . ' <i class="fa fa-arrow-right"></i>') ?></li>
</ul>
<?php } ?>

<?php else: wp_redirect(get_bloginfo('url').'/300', 300); endif; ?>