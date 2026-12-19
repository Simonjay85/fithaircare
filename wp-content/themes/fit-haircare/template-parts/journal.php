<?php
/**
 * Kiến thức FIT block. Homepage teaser (3 equal cards) or posts-page listing
 * (featured story + grid) when 'listing' is set.
 */
defined( 'ABSPATH' ) || exit;
$listing = ! empty( $args['listing'] );
$stories = array_values( $args['posts'] );
$cover   = array_search( 'gung-hay-tram-cho-lan-goi-dau-ngay', wp_list_pluck( array_slice( $stories, 0, 3 ), 'post_name' ), true );
if ( false !== $cover ) {
	array_unshift( $stories, array_splice( $stories, $cover, 1 )[0] );
}
$sub = $listing ? 'h2' : 'h3';
?>
<section class="fit-section fj<?php echo $listing ? ' fj--listing' : ''; ?>" aria-label="Kiến thức FIT">
	<div class="fit-container">
		<?php if ( $listing ) : ?>
			<header class="fit-page-hero fit-page-hero--plain">
				<?php fit_breadcrumbs( array( array( 'Kiến thức', null ) ) ); ?>
				<p class="fit-eyebrow">Kiến thức FIT</p>
				<h1>Kiến thức <em>chăm sóc tóc</em></h1>
				<p class="fit-page-hero__lead">Hướng dẫn chọn sản phẩm, đọc nhãn và dùng bộ FIT Haircare đúng từng bước.</p>
			</header>
		<?php else : ?>
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Kiến thức FIT</p>
					<h2>Kiến thức <em>chăm sóc tóc</em></h2>
				</div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Tất cả bài viết <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
		<?php endif; ?>
		<div class="fj-grid">
			<?php
			foreach ( $stories as $index => $story ) :
				$categories = get_the_category( $story->ID );
				$tag        = $categories[0]->name ?? 'FIT Haircare';
				$feature    = $listing && 0 === $index;
				$excerpt    = has_excerpt( $story ) ? get_the_excerpt( $story ) : wp_trim_words( wp_strip_all_tags( fit_vn_public_copy( $story->post_content ) ), 26 );
				?>
				<article class="fj-story<?php echo $feature ? ' fj-story--feature' : ''; ?>">
					<a class="fj-frame" href="<?php echo esc_url( get_permalink( $story ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_journal_photo( $story, $listing ? $index < 3 : false ); // phpcs:ignore ?></a>
					<div class="fj-copy">
						<p class="fj-meta"><span><?php echo esc_html( $tag ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c', $story ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $story ) ); ?></time></p>
						<<?php echo $sub; // phpcs:ignore ?> class="fj-title"><a href="<?php echo esc_url( get_permalink( $story ) ); ?>"><?php echo esc_html( get_the_title( $story ) ); ?></a></<?php echo $sub; // phpcs:ignore ?>>
						<?php if ( $excerpt ) : ?><p class="fj-excerpt"><?php echo esc_html( $excerpt ); ?></p><?php endif; ?>
						<a class="fit-text-link" href="<?php echo esc_url( get_permalink( $story ) ); ?>" aria-label="<?php echo esc_attr( 'Đọc bài viết: ' . get_the_title( $story ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
