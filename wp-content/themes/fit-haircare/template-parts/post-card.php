<?php
/** Editorial card. */
$fit_post_url = get_permalink();
?>
<article <?php post_class( 'fit-post-card' ); ?>>
	<a class="fit-post-card__image" href="<?php echo esc_url( $fit_post_url ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Đọc bài viết: %s', get_the_title() ) ); ?>">
		<?=fit_journal_photo(get_post())?>
	</a>
	<div class="fit-post-card__copy">
		<p class="fit-post-card__meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><?php if ( get_the_category_list( ', ' ) ) : ?><span><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span><?php endif; ?></p>
		<h2><a href="<?php echo esc_url( $fit_post_url ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="fit-text-link" href="<?php echo esc_url( $fit_post_url ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
	</div>
</article>
