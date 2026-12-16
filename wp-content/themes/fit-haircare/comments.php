<?php
/** Post comment list and form. */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="fit-comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php comments_number( 'Chưa có bình luận', '1 bình luận', '% bình luận' ); ?></h2>
		<ol class="fit-comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?>
		</ol>
		<nav class="fit-comment-navigation" aria-label="Điều hướng bình luận">
			<div><?php previous_comments_link( 'Bình luận cũ hơn' ); ?></div>
			<div><?php next_comments_link( 'Bình luận mới hơn' ); ?></div>
		</nav>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="fit-no-comments"><?php esc_html_e( 'Bình luận đã đóng.', 'fit-haircare' ); ?></p>
	<?php endif; ?>
	<?php comment_form( array( 'title_reply' => 'Để lại bình luận', 'label_submit' => 'Gửi bình luận' ) ); ?>
</section>
