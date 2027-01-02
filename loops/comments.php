<?php

// Do not delete this section
if ( isset( $_SERVER['SCRIPT_FILENAME'] ) && 'comments.php' === basename( $_SERVER['SCRIPT_FILENAME'] ) ) {
  die( 'Please do not load this page directly. Thanks!' );
}
if ( post_password_required() ) { ?>
  <div class="alert alert-warning">
    <?php esc_html_e( 'This post is password protected. Enter the password to view comments.', 'ptibogxivtheme' ); ?>
  </div>
<?php
  return;
}
// End do not delete section

if (have_comments()) : ?>
<section aria-labelledby="comments-title">
  <h2 id="comments-title"><?php
    printf(
      esc_html( _n( '%s response', '%s responses', get_comments_number(), 'ptibogxivtheme' ) ),
      esc_html( number_format_i18n( get_comments_number() ) )
    );
  ?></h2>
<ol class="commentlist">
  <?php wp_list_comments( array( 'type' => 'comment', 'callback' => 'ptibogxivtheme_comment' ) ); ?>
</ol>

  <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
    <nav class="text-muted" aria-label="<?php esc_attr_e( 'Comment pages', 'ptibogxivtheme' ); ?>">
      <?php paginate_comments_links(); ?>
    </nav>
  <?php endif; ?>
</section>
<?php
  else :
	  if (comments_open()) :
      echo '<div class="alert theme-info" role="status">' . esc_html__( 'Be the first to write a comment.', 'ptibogxivtheme' ) . '</div>';
		else :
	    //echo '<div class="alert theme-danger" role="alert">' . __('Comments are closed.', 'ptibogxivtheme') . "</div>";
		endif;
	endif;
?>
<?php if (comments_open()) : ?>
<section id="respond" aria-labelledby="reply-title"><div class="card border-light <?php if(!get_theme_mod( 'ptibogxivtheme_shadowcontent' )): ?>shadow-lg<?php endif; ?>" style="<?php echo ptibogxivtheme_gradient(); ?>"><div class="card-body">
  <h3 id="reply-title"><?php comment_form_title( esc_html__( 'Comment', 'ptibogxivtheme' ), esc_html__( 'Responses to %s', 'ptibogxivtheme' ) ); ?></h3>
  <p><?php cancel_comment_reply_link(); ?></p>
  <?php if (get_option('comment_registration') && !is_user_logged_in()) : ?>
  <p><?php
    if ( '1' === get_option( 'doliloginmodal' ) ) {
      echo wp_kses(
        __( 'You must be <a href="#" data-bs-toggle="modal" data-bs-target="#DoliconnectLogin">logged in</a> to post a comment.', 'ptibogxivtheme' ),
        array( 'a' => array( 'href' => true, 'data-bs-toggle' => true, 'data-bs-target' => true ) )
      );
    } else {
      printf(
        wp_kses(
          __( 'You must be <a href="%s">logged in</a> to post a comment.', 'ptibogxivtheme' ),
          array( 'a' => array( 'href' => true ) )
        ),
        esc_url( wp_login_url( get_permalink() ) )
      );
    }
  ?></p>
  <?php else : ?>
  <form action="<?php echo esc_url( site_url( '/wp-comments-post.php' ) ); ?>" method="post" id="commentform">
    <?php if (is_user_logged_in()) : ?>
    <p>
      <?php esc_html_e( 'Logged in as', 'ptibogxivtheme' ); ?>
      <?php if (function_exists('doliconnecturl')) { ?>
        <a href="<?php echo esc_url( doliconnecturl( 'doliaccount' ) ); ?>"><?php echo esc_html( $user_identity ); ?></a>.
      <?php } else { ?>
        <a href="<?php echo esc_url( get_edit_profile_url() ); ?>"><?php echo esc_html( $user_identity ); ?></a>.
      <?php } ?>
      <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>"><?php esc_html_e( 'Logout', 'ptibogxivtheme' ); ?> <i class="fas fa-sign-out-alt fa-fw" aria-hidden="true"></i></a>
    </p>
    <?php else : ?>
    <div class="form-floating mb-2">
      <label for="author"><?php esc_html_e( 'Your name', 'ptibogxivtheme' ); ?><?php if ( $req ) : ?> <span class="text-muted"><?php esc_html_e( '(required)', 'ptibogxivtheme' ); ?></span><?php endif; ?></label>
      <input type="text" class="form-control" name="author" id="author" autocomplete="name" placeholder="<?php esc_attr_e( 'Your name', 'ptibogxivtheme' ); ?>" value="<?php echo esc_attr( $comment_author ); ?>" <?php if ( $req ) : ?>aria-required="true" required<?php endif; ?>>
      </div>
    <div class="form-floating mb-2">
      <label for="email"><?php esc_html_e( 'Your email address', 'ptibogxivtheme' ); ?><?php if ( $req ) : ?> <span class="text-muted"><?php esc_html_e( '(required, but will not be published)', 'ptibogxivtheme' ); ?></span><?php endif; ?></label>
      <input type="email" class="form-control" name="email" id="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'ptibogxivtheme' ); ?>" value="<?php echo esc_attr( $comment_author_email ); ?>" <?php if ( $req ) : ?>aria-required="true" required<?php endif; ?>>
      </div>
    <div class="form-floating mb-2">
      <label for="url"><?php esc_html_e( 'Your website', 'ptibogxivtheme' ); ?> <span class="text-muted"><?php esc_html_e( 'if you have one (not required)', 'ptibogxivtheme' ); ?></span></label>
      <input type="url" class="form-control" name="url" id="url" autocomplete="url" placeholder="<?php esc_attr_e( 'Your website url', 'ptibogxivtheme' ); ?>" value="<?php echo esc_attr( $comment_author_url ); ?>">
      </div>
    <?php endif; ?>
    <div class="form-floating mb-2">
      <label for="comment"><i class="fas fa-comment" aria-hidden="true"></i> <?php esc_html_e( 'Message', 'ptibogxivtheme' ); ?></label>
      <textarea name="comment" class="form-control" id="comment" placeholder="<?php esc_attr_e( 'Your comment', 'ptibogxivtheme' ); ?>" style="height: 150px" aria-required="true" required></textarea>
      </div>
    <div class="d-grid gap-2"><input name="submit" class="btn btn-secondary" type="submit" id="submit" value="<?php esc_attr_e( 'Submit comment', 'ptibogxivtheme' ); ?>"></div>
    <?php comment_id_fields(); ?>
    <?php do_action('comment_form', $post->ID); ?>
  </form>
  <?php endif; ?></div></div>
</section>
<?php endif; ?>
