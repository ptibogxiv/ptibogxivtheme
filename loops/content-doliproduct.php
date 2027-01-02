<?php
/*
The Single doliproduct Posts Loop
=====================
*/
?>
<?php if(have_posts()): while(have_posts()): the_post(); ?>
<article id="post_<?php the_ID()?>" <?php post_class()?>>
<?php if(!get_theme_mod( 'ptibogxivtheme_cardcontent' )): ?><div class="card border-light <?php if(!get_theme_mod( 'ptibogxivtheme_shadowcontent' )): ?>shadow-lg<?php endif; ?>" style="<?php echo ptibogxivtheme_gradient(); ?>"><?php endif; ?>
<?php if ( has_post_thumbnail() ){ echo wp_get_attachment_image( get_post_thumbnail_id( $post ), 'ptibogxiv_large', false, array( 'class' => 'card-img-top', 'alt' => get_the_title() ) ); } ?>
<div class="card-body">
<header>
  <div class="d-flex justify-content-between align-items-start gap-3">
    <div>
      <h1><?php the_title()?> <?php if ( ( empty(get_theme_mod( 'ptibogxivtheme_adminbar')) && current_user_can( 'edit_posts' )) || ( empty(get_theme_mod( 'ptibogxivtheme_adminbar')) && ( wp_get_current_user()->show_admin_bar_front != true)) ) { edit_post_link('<i class="fas fa-edit" aria-hidden="true"></i><span class="screen-reader-text">' . esc_html__( 'Edit this item', 'ptibogxivtheme' ) . '</span>', '<span class="edit-link">', '</span>' ); } ?></h1>
      <p class="text-muted author">
        <?php esc_html_e( 'By', 'ptibogxivtheme' ); ?> <?php echo esc_html( get_the_author() ); ?>,
        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php the_time( 'd F Y' ); ?></time>
      </p>
    </div>
    <?php $comment_count = get_comments_number(); ?>
    <p class="fa-4x text-muted">
      <span class="screen-reader-text"><?php printf( esc_html( _n( '%s comment', '%s comments', $comment_count, 'ptibogxivtheme' ) ), esc_html( number_format_i18n( $comment_count ) ) ); ?></span>
      <span class="fa-layers fa-fw" aria-hidden="true"><i class="fas fa-comment"></i><span class="fa-layers-text fa-inverse" data-fa-transform="shrink-8" style="font-weight:900"><?php echo esc_html( number_format_i18n( $comment_count ) ); ?></span></span>
    </p>
  </div>
<hr><p class="text-muted" style="margin-bottom: 30px;">
        <i class="fas fa-folder" aria-hidden="true"></i>&nbsp;
        <?php the_category(', ') ?></p>
        <?php echo ptibogxivtheme_social(); ?>    
</header>
    <section>
      <?php the_content() ?>
      <?php wp_link_pages(); ?>
    </section>
<?php the_terms( $post->ID, 'post_tag', '<hr><i class="fas fa-tags" aria-hidden="true"></i> ', ' ', '<br><br>'); ?>
<?php echo ptibogxivtheme_social()."<br>"; ?> 
<section class="card bg-light mb-3" aria-label="<?php esc_attr_e( 'About the author', 'ptibogxivtheme' ); ?>"><div class="card-body"><div class="row">
<div class="col-3 col-md-2 text-center"><?php echo get_avatar( get_the_author_meta( 'ID' ), 80, '', '', array( 'alt' => '' ) ); ?></div><div class="col-9 col-md-10"><h2 class="h5"><?php echo esc_html( get_the_author() ); ?></h2><p><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p></div>
</div></div></section>
<?php if(!get_theme_mod( 'ptibogxivtheme_cardcontent' )): ?></div></div><?php endif; ?>
</article>
  <?php comments_template('/loops/comments.php'); ?>
<?php endwhile; else: ?>
<?php wp_redirect(get_bloginfo('url').'/404', 404); ?>
<?php exit; ?>
<?php endif; ?>