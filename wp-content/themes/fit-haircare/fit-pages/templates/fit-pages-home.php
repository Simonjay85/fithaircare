<?php
/**
 * Posts page — Kiến thức chăm sóc tóc (/kien-thuc/), including the
 * "kiến thức nang tóc" entry. Listing logic (featured story promotion,
 * excerpts, dates) mirrors template-parts/journal.php; hero adds the
 * follicle photograph beside the journal introduction.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
global $wp_query;
$fp_stories = isset( $wp_query->posts ) && is_array( $wp_query->posts ) ? array_values( $wp_query->posts ) : array();
$fp_cover   = array_search( 'gung-hay-tram-cho-lan-goi-dau-ngay', wp_list_pluck( array_slice( $fp_stories, 0, 3 ), 'post_name' ), true );
if ( false !== $fp_cover ) {
	array_unshift( $fp_stories, array_splice( $fp_stories, $fp_cover, 1 )[0] );
}
?>
<main id="main-content" class="fit-main fit-editorial-v2 fj-list fit-pages">
	<section class="fp-hero" aria-label="Kiến thức chăm sóc tóc">
		<div class="fit-container fp-hero__inner">
			<div>
				<?php fit_breadcrumbs( array( array( 'Kiến thức', null ) ) ); ?>
				<p class="fit-eyebrow">Kiến thức FIT</p>
				<h1>Kiến thức <em>chăm sóc tóc</em></h1>
				<p class="fp-hero__lead">Hướng dẫn chọn sản phẩm, đọc nhãn và dùng bộ FIT Haircare đúng từng bước.</p>
			</div>
			<figure class="fp-hero__media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/follicle.webp' ) ); ?>" alt="Minh họa nang tóc dưới da đầu" fetchpriority="high" decoding="async">
			</figure>
		</div>
	</section>
	<?php if ( have_posts() ) : ?>
		<section class="fit-section fj fj--listing" aria-label="Kiến thức FIT">
			<div class="fit-container">
				<div class="fj-grid">
					<?php
					foreach ( $fp_stories as $fp_index => $fp_story ) :
						$fp_categories = get_the_category( $fp_story->ID );
						$fp_tag        = $fp_categories[0]->name ?? 'FIT Haircare';
						$fp_feature    = 0 === $fp_index;
						$fp_excerpt    = has_excerpt( $fp_story ) ? get_the_excerpt( $fp_story ) : wp_trim_words( wp_strip_all_tags( fit_vn_public_copy( $fp_story->post_content ) ), 26 );
						?>
						<article class="fj-story<?php echo $fp_feature ? ' fj-story--feature' : ''; ?>">
							<a class="fj-frame" href="<?php echo esc_url( get_permalink( $fp_story ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_journal_photo( $fp_story, $fp_index < 3 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<div class="fj-copy">
								<p class="fj-meta"><span><?php echo esc_html( $fp_tag ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c', $fp_story ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $fp_story ) ); ?></time></p>
								<h2 class="fj-title"><a href="<?php echo esc_url( get_permalink( $fp_story ) ); ?>"><?php echo esc_html( get_the_title( $fp_story ) ); ?></a></h2>
								<?php if ( $fp_excerpt ) : ?><p class="fj-excerpt"><?php echo esc_html( $fp_excerpt ); ?></p><?php endif; ?>
								<a class="fit-text-link" href="<?php echo esc_url( get_permalink( $fp_story ) ); ?>" aria-label="<?php echo esc_attr( 'Đọc bài viết: ' . get_the_title( $fp_story ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<div class="fit-container"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?></div>
	<?php else : ?>
		<div class="fit-container fit-section"><p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-haircare' ); ?></p></div>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
