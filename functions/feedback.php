<?php
/*
Custom feedback comments
https://codex.wordpress.org/Function_Reference/wp_list_comments#Comments_Only_With_A_Custom_Comment_Display
*/

function ptibogxivtheme_comment($comment, $args, $depth) {
  $GLOBALS['comment'] = $comment;
?>

<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'card border-light' ); ?>>
  <div class="card-body">
    <div class="comment-author vcard">
      <div style="width: 60px; float: left;">
        <?php echo get_avatar( $comment, 40, '', '', array( 'alt' => '' ) ); ?>
      </div>
      <div>
        <h3 style="margin: 0 0 5px 0"><?php echo esc_html( get_comment_author() ); ?></h3>
        <p class="comment-meta commentmetadata"><a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>"><time datetime="<?php echo esc_attr( get_comment_time( 'c', false, true, $comment ) ); ?>"><?php printf( esc_html__( '%1$s at %2$s', 'ptibogxivtheme' ), esc_html( get_comment_date( '', $comment ) ), esc_html( get_comment_time( '', false, true, $comment ) ) ); ?></time></a></p>
        <?php if ($comment->comment_approved == '0') : ?>
          <p><em class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'ptibogxivtheme' ); ?></em></p>
        <?php endif; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-12">
        <hr>
      	<?php comment_text() ?>
      </div>  
    </div>
    <div class="reply">
      <p class="text-right"><?php edit_comment_link( '<span class="btn btn-warning">' . esc_html__( 'Edit', 'ptibogxivtheme' ) . '</span>', ' ', '' ); ?> <?php comment_reply_link( array_merge( $args, array( 'add_below' => 'comment', 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?></p>
    </div>
  </div>
</li>
<?php
}
