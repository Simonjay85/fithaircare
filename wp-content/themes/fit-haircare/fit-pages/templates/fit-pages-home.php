<?php
/**
 * Posts page — Kiến thức chăm sóc tóc (/kien-thuc/).
 *
 * Editorial hub for the FIT Journal. The first page promotes the scent-comparison
 * story as the recommended starting point, then renders the remaining posts as a
 * resilient card grid. Titles, excerpts, dates, categories, search and pagination
 * come from WordPress; only the editorial starting-point slug and evergreen
 * next-step links are curated here.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
global $wp_query;

$fp_stories  = isset( $wp_query->posts ) && is_array( $wp_query->posts ) ? array_values( $wp_query->posts ) : array();
$fp_is_paged = (int) get_query_var( 'paged' ) > 1;
$fp_cover    = array_search( 'gung-hay-tram-cho-lan-goi-dau-ngay', wp_list_pluck( array_slice( $fp_stories, 0, 3 ), 'post_name' ), true );
if ( ! $fp_is_paged && false !== $fp_cover ) {
	array_unshift( $fp_stories, array_splice( $fp_stories, $fp_cover, 1 )[0] );
}

$fp_posts_page  = (int) get_option( 'page_for_posts' );
$fp_journal_url = $fp_posts_page ? get_permalink( $fp_posts_page ) : '';
$fp_journal_url = $fp_journal_url ? $fp_journal_url : home_url( '/kien-thuc/' );
$fp_total       = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : count( $fp_stories );
$fp_topics      = array();
foreach ( $fp_stories as $fp_story ) {
	$fp_story_categories = get_the_category( $fp_story->ID );
	if ( ! is_array( $fp_story_categories ) ) {
		continue;
	}
	foreach ( $fp_story_categories as $fp_category ) {
		$fp_key = isset( $fp_category->slug ) ? (string) $fp_category->slug : (string) $fp_category->name;
		if ( $fp_key && ! isset( $fp_topics[ $fp_key ] ) ) {
			$fp_topics[ $fp_key ] = $fp_category;
		}
	}
}

$fp_featured = ! $fp_is_paged && $fp_stories ? array_shift( $fp_stories ) : null;
?>
<main id="main-content" class="fit-main fj-hub fit-pages">
	<section class="fj-hub-masthead" aria-labelledby="fj-hub-title">
		<div class="fit-container fj-hub-masthead__grid">
			<div class="fj-hub-masthead__intro">
				<?php fit_breadcrumbs( array( array( 'Kiến thức', null ) ) ); ?>
				<p class="fit-eyebrow">FIT Journal</p>
				<h1 id="fj-hub-title">Kiến thức <span>chăm sóc tóc</span></h1>
				<p class="fj-hub-masthead__lead">Hướng dẫn chọn sản phẩm, đọc nhãn và dùng bộ FIT Haircare đúng từng bước, viết ngắn gọn để bạn dễ đối chiếu trước khi dùng.</p>
			</div>
			<div class="fj-hub-tools">
				<p class="fj-hub-tools__count"><strong><?php echo esc_html( $fp_total ); ?></strong><span>bài viết trong thư viện</span></p>
				<search class="fj-hub-search" aria-label="Tìm trong FIT Journal">
					<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
						<label for="fj-hub-search-input">Tìm bài viết</label>
						<div class="fj-hub-search__row">
							<input id="fj-hub-search-input" type="search" name="s" value="" placeholder="Gừng, serum, giá bộ" autocomplete="off">
							<input type="hidden" name="post_type" value="post">
							<button type="submit"><?php echo fit_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <span>Tìm</span></button>
						</div>
					</form>
				</search>
				<?php if ( $fp_topics ) : ?>
					<nav class="fj-hub-topics" aria-label="Đọc theo chủ đề">
						<p>Chủ đề</p>
						<ul>
							<li><a class="is-current" href="<?php echo esc_url( $fp_journal_url ); ?>" aria-current="page">Tất cả</a></li>
							<?php foreach ( $fp_topics as $fp_topic ) : ?>
								<?php $fp_topic_url = get_category_link( $fp_topic ); ?>
								<?php if ( is_string( $fp_topic_url ) && $fp_topic_url ) : ?>
									<li><a href="<?php echo esc_url( $fp_topic_url ); ?>"><?php echo esc_html( $fp_topic->name ); ?></a></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( have_posts() ) : ?>
		<?php if ( $fp_featured ) : ?>
			<?php
			$fp_categories = get_the_category( $fp_featured->ID );
			$fp_tag        = $fp_categories[0]->name ?? 'FIT Haircare';
			$fp_excerpt    = has_excerpt( $fp_featured ) ? get_the_excerpt( $fp_featured ) : wp_trim_words( wp_strip_all_tags( $fp_featured->post_content ), 30 );
			?>
			<section class="fj-hub-featured" aria-label="Bài viết gợi ý">
				<div class="fit-container">
					<article class="fj-hub-card fj-hub-card--lead">
						<?php echo fit_journal_photo( $fp_featured, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<header class="fj-hub-card__header">
							<p class="fj-hub-card__eyebrow"><?php echo esc_html( false !== $fp_cover ? 'Gợi ý đọc trước' : 'Bài mới nhất' ); ?></p>
							<p class="fj-hub-meta"><span><?php echo esc_html( $fp_tag ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c', $fp_featured ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $fp_featured ) ); ?></time></p>
							<h2 class="fj-hub-card__title"><a class="fj-card-link" href="<?php echo esc_url( get_permalink( $fp_featured ) ); ?>"><?php echo esc_html( get_the_title( $fp_featured ) ); ?></a></h2>
						</header>
						<?php if ( $fp_excerpt ) : ?><p class="fj-hub-card__excerpt"><?php echo esc_html( $fp_excerpt ); ?></p><?php endif; ?>
						<footer class="fj-hub-card__footer"><span class="fj-hub-cta">Đọc bài viết <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></footer>
					</article>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $fp_stories ) : ?>
			<section class="fj-hub-stories" aria-labelledby="fj-hub-stories-title">
				<div class="fit-container">
					<header class="fj-hub-section-head">
						<div>
							<p class="fit-eyebrow">Thư viện FIT</p>
							<h2 id="fj-hub-stories-title"><?php echo $fp_is_paged ? 'Tiếp tục đọc' : 'Bài viết mới'; ?></h2>
						</div>
						<p><?php echo esc_html( ( $fp_is_paged ? '' : 'Còn ' ) . count( $fp_stories ) . ' bài viết' ); ?></p>
					</header>
					<div class="fj-hub-grid">
						<?php
						foreach ( $fp_stories as $fp_story ) :
							$fp_categories = get_the_category( $fp_story->ID );
							$fp_tag        = $fp_categories[0]->name ?? 'FIT Haircare';
							$fp_excerpt    = has_excerpt( $fp_story ) ? get_the_excerpt( $fp_story ) : wp_trim_words( wp_strip_all_tags( $fp_story->post_content ), 26 );
							?>
							<article class="fj-hub-card">
								<?php echo fit_journal_photo( $fp_story, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<header class="fj-hub-card__header">
									<p class="fj-hub-meta"><span><?php echo esc_html( $fp_tag ); ?></span><time datetime="<?php echo esc_attr( get_the_date( 'c', $fp_story ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $fp_story ) ); ?></time></p>
									<h3 class="fj-hub-card__title"><a class="fj-card-link" href="<?php echo esc_url( get_permalink( $fp_story ) ); ?>"><?php echo esc_html( get_the_title( $fp_story ) ); ?></a></h3>
								</header>
								<?php if ( $fp_excerpt ) : ?><p class="fj-hub-card__excerpt"><?php echo esc_html( $fp_excerpt ); ?></p><?php endif; ?>
								<footer class="fj-hub-card__footer"><span class="fj-hub-cta">Đọc bài viết <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></footer>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
		<div class="fit-container fj-hub-pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Bài trước', 'next_text' => 'Bài tiếp theo' ) ); ?></div>
	<?php else : ?>
		<div class="fit-container fit-section"><p class="fit-empty-state"><?php esc_html_e( 'Chưa có bài viết để hiển thị.', 'fit-haircare' ); ?></p></div>
	<?php endif; ?>

	<section class="fj-hub-path" aria-labelledby="fj-hub-path-title">
		<div class="fit-container fj-hub-path__grid">
			<div class="fj-hub-path__intro">
				<p class="fit-eyebrow">Bắt đầu đúng bước</p>
				<h2 id="fj-hub-path-title">Đọc xong, chọn bước tiếp theo</h2>
				<p>Nếu bạn chưa chắc nên bắt đầu từ đâu, đi theo lối ngắn này trước khi chọn sản phẩm.</p>
			</div>
			<ol class="fj-hub-steps">
				<li>
					<article class="fj-hub-step">
						<span class="fj-hub-step__number">01</span>
						<h3><a class="fj-card-link" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">Hiểu tình trạng tóc</a></h3>
						<p>Trả lời ba câu hỏi ngắn để xác định vùng tóc thưa, mức độ rụng và loại da đầu.</p>
						<span class="fj-hub-step__cta">Làm trắc nghiệm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
				<li>
					<article class="fj-hub-step">
						<span class="fj-hub-step__number">02</span>
						<h3><a class="fj-card-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">Chọn hương phù hợp</a></h3>
						<p>Đối chiếu cảm nhận hai hương Gừng và Trầm trước khi chọn chai đầu tiên.</p>
						<span class="fj-hub-step__cta">So sánh hai hương <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
				<li>
					<article class="fj-hub-step">
						<span class="fj-hub-step__number">03</span>
						<h3><a class="fj-card-link" href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Theo đúng quy trình</a></h3>
						<p>Xem ba bước gội, xả và dưỡng để dùng từng sản phẩm đúng vai trò trong liệu trình.</p>
						<span class="fj-hub-step__cta">Xem liệu trình <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
			</ol>
		</div>
	</section>
</main>
<?php get_footer(); ?>
