<?php
/** Editorial card used by archives, search results and "Đọc tiếp". */
$fit_post_url   = get_permalink();
$fit_categories = get_the_category();
?>
<article <?php post_class( 'fj-story fit-post-card' ); ?>>
	<a class="fj-frame" href="<?php echo esc_url( $fit_post_url ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_journal_photo( get_post() ); // phpcs:ignore ?></a>
	<div class="fj-copy">
		<p class="fj-meta"><?php if ( $fit_categories ) : ?><span><?php echo esc_html( $fit_categories[0]->name ); ?></span><?php endif; ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time></p>
		<h3 class="fj-title"><a href="<?php echo esc_url( $fit_post_url ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
		<p class="fj-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="fit-text-link" href="<?php echo esc_url( $fit_post_url ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Đọc bài viết: %s', get_the_title() ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
	</div>
</article>
