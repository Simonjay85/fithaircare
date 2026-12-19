<?php
/**
 * Template Name: FIT Editorial — Kiến thức (Journal)
 *
 * Shared journal and category view. Published posts retain their own
 * permalinks, dates, article contents and metadata.
 */
defined( 'ABSPATH' ) || exit;
wp_enqueue_style( 'fit-journal-index', fit_asset_url( 'css/journal-index.css' ), array(), filemtime( FIT_HAIRCARE_DIR . 'assets/css/journal-index.css' ) );
get_header();

global $wp_query;
if ( is_page() ) {
	// Assigned to a regular page (not the posts page): query real posts
	// ourselves instead of treating the page itself as an article.
	$fite_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 7,
			'paged'               => max( 1, (int) get_query_var( 'paged' ) ),
			'ignore_sticky_posts' => true,
		)
	);
	$fite_posts       = array_values( $fite_query->posts );
	$fite_total_pages = (int) $fite_query->max_num_pages;
} else {
	$fite_posts       = isset( $wp_query->posts ) && is_array( $wp_query->posts ) ? array_values( $wp_query->posts ) : array();
	$fite_total_pages = isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 1;
}
$fite_is_paged = (int) get_query_var( 'paged' ) > 1;
$fite_category = is_category() ? get_queried_object() : null;
$fite_journal  = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/kien-thuc/' );
$fite_featured = ( ! $fite_is_paged && $fite_posts ) ? array_shift( $fite_posts ) : null;
// Preview two more stories without changing the paginated archive.
$fite_slides = $fite_featured ? array_merge( array( $fite_featured ), array_slice( $fite_posts, 0, 2 ) ) : array();
if ( count( $fite_slides ) > 1 ) {
	wp_enqueue_script( 'fit-journal-slider', fit_asset_url( 'js/journal-slider.js' ), array(), filemtime( FIT_HAIRCARE_DIR . 'assets/js/journal-slider.js' ), true );
}
$fite_topics   = get_categories(
	array(
		'hide_empty' => true,
		'number'     => 0,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	)
);
$fite_newsletter_action = (string) apply_filters( 'fit_editorial_newsletter_action', '' );
$fite_title = static function ( $term ) {
	$labels = array(
		'blog'                        => 'Góc chia sẻ',
		'kien-thuc-san-pham'           => 'Kiến thức sản phẩm',
		'hoat-dong-thuong-hieu-fit'    => 'Thương hiệu FIT',
	);
	return $labels[ $term->slug ] ?? $term->name;
};
// Index-only cover selection. New articles use their own WordPress cover.
$fite_covers = array(
	'dht-va-dht-blocker-giai-phap-khoa-hoc-cho-toc-khoe-manh-tu-fit-hair-care' => array( 'journal-men', 'DHT và tình trạng tóc thưa ở nam giới', 'DHT là gì, vì sao một số nang tóc nhạy cảm với hormone này và nên hiểu thế nào về cụm từ “DHT Blocker” trên sản phẩm chăm sóc tóc?' ),
	'cach-so-sanh-gia-mua-le-va-gia-bo-fit' => array( 'campaign/duo', 'Mua lẻ hay chọn bộ đôi, bộ ba FIT?', 'Đối chiếu giá từng chai với giá trọn bộ để chọn đúng những bước bạn cần.' ),
	'co-gi-trong-bo-ba-fit-haircare' => array( 'campaign/trio', 'Có gì trong bộ ba FIT Haircare?', 'Tìm hiểu vai trò của dầu gội, dầu xả và serum trong một lần chăm sóc tóc.' ),
	'gung-hay-tram-cho-lan-goi-dau-ngay' => array( 'campaign/ginger', 'Gừng hay Trầm cho lần gội đầu ngày?', 'Hai sắc hương, hai trải nghiệm. Bắt đầu từ mùi hương bạn muốn lưu lại trên tóc.' ),
	'thuoc-tiem-giam-can-glp-1-va-tinh-trang-toc-thua-rung-toc-moi-lien-he-la-gi' => array( 'product-gallery/check', 'Tóc thưa khi dùng thuốc GLP-1 có liên quan đến giảm cân?', 'Những yếu tố cần xem xét khi tóc rụng nhiều hơn trong quá trình giảm cân.' ),
	'da-dau-khoe-manh-nen-tang-cho-mai-toc-chac-khoe-nhung-dieu-ban-can-biet' => array( 'campaign/massage', 'Chăm sóc da đầu để tóc chắc khỏe', 'Nhận biết nhu cầu của da đầu qua những thay đổi bạn có thể quan sát hằng ngày.' ),
	'he-vi-sinh-vat-da-dau-tim-hieu-he-sinh-thai-tu-nhien-cua-da-dau' => array( 'story/lab', 'Hệ vi sinh trên da đầu là gì?', 'Tìm hiểu những vi sinh vật sống trên da đầu và vai trò của chúng trong môi trường tự nhiên của tóc.' ),
	'dau-goi-it-bot-sach-sau-fit' => array( 'product-gallery/lather', 'Dầu gội ít bọt có làm sạch tóc?', 'Vì sao lượng bọt và cảm giác sạch sau khi gội có thể rất khác nhau.' ),
	'vi-sao-toc-rit-khi-goi-nhung-lai-muot-khi-kho-giai-ma-cung-dau-goi-fit-active-shampoo' => array( 'campaign/fine', 'Vì sao tóc rít khi gội nhưng lại mượt khi khô?', 'Tìm hiểu cảm giác trên sợi tóc khi gội, xả và để tóc khô tự nhiên.' ),
	'so-sanh-dau-goi-fit-oudwood-va-ginger-dau-la-lua-chon-phu-hop-cho-ban' => array( 'journal-scent', 'Chọn dầu gội FIT hương Gừng hay Trầm Hương?', 'So sánh hai phiên bản Active Shampoo qua mùi hương và thói quen sử dụng.' ),
	'toc-rung-chan-trang-hieu-biet-khoa-hoc-va-giai-phap-hieu-qua-tu-fit-hair-care' => array( 'campaign/hairline', 'Chân tóc rụng có đốm trắng nói lên điều gì?', 'Cách quan sát sợi tóc rụng và những điều cần lưu ý khi theo dõi mái tóc.' ),
	'review-ve-serum-keepthick-co-that-su-moc-toc-nhu-quang-cao' => array( 'campaign/shelf-keep', 'Đánh giá serum FIT Keep-Thick', 'Xem lại thành phần, cách dùng và những câu hỏi thường gặp về serum Keep-Thick.' ),
	'bo-san-pham-tri-rung-toc-cua-fit-co-tot-khong' => array( 'campaign/ritual-man', 'Tìm hiểu bộ chăm sóc tóc FIT', 'Các bước trong bộ sản phẩm FIT và những điểm cần cân nhắc trước khi lựa chọn.' ),
	'review-dau-goi-fit-active-shampoo-co-tot-khong-thanh-phan-cong-dung-va-cach-dung' => array( 'campaign/scalp', 'Đánh giá dầu gội FIT Active Shampoo', 'Đọc nhãn, tìm hiểu thành phần và cách sử dụng dầu gội Active.' ),
	'fit-skincare-la-gi-my-pham-fit-skincare-co-tot-khong' => array( 'product-gallery/cream', 'FIT Skincare là gì?', 'Tìm hiểu các dòng chăm sóc da và cách FIT tiếp cận việc chăm sóc cá nhân.' ),
	'nhung-thuong-hieu-lon-noi-ve-fit-the-nao' => array( 'story/london', 'Báo chí viết gì về FIT?', 'Những chia sẻ về FIT trên các ấn phẩm thời trang và phong cách sống.' ),
);
$fite_story = static function ( $story, $featured = false, $first = false ) use ( $fite_covers, $fite_title ) {
	$cover = $fite_covers[ $story->post_name ] ?? array();
	$url = get_permalink( $story );
	$cats = get_the_category( $story->ID );
	$title = $cover[1] ?? get_the_title( $story );
	$intro = $cover[2] ?? wp_trim_words( wp_strip_all_tags( get_the_excerpt( $story ) ), 28, '…' );
	?>
	<article class="<?php echo $featured ? 'journal-feature' : 'journal-card'; ?>">
		<a class="journal-image" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" tabindex="-1">
			<?php if ( $cover ) : ?>
				<img src="<?php echo esc_url( fit_asset_url( 'images/' . $cover[0] . '.webp' ) ); ?>" alt="" loading="<?php echo $first ? 'eager' : 'lazy'; ?>" decoding="async" <?php if ( $first ) : ?>fetchpriority="high"<?php endif; ?>>
			<?php else : ?>
				<?php echo fit_journal_photo( $story, $first ); ?>
			<?php endif; ?>
		</a>
		<div class="journal-copy">
			<?php if ( $featured ) : ?>
				<p class="journal-label">Bài viết nổi bật</p>
			<?php elseif ( $cats ) : ?>
				<a class="journal-label" href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $fite_title( $cats[0] ) ); ?></a>
			<?php endif; ?>
			<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h2>
			<?php if ( $intro ) : ?><p class="journal-intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
			<div class="journal-date">
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $story ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $story ) ); ?></time>
				<span><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M12 6v6l4 2"/></svg><?php echo (int) fit_editorial_reading_minutes( $story ); ?> phút đọc</span>
				<?php if ( ! $featured ) : ?>
					<a class="journal-read" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( 'Đọc bài ' . $title ); ?>">
						Đọc bài <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>
			<?php if ( $featured ) : ?><a class="journal-button" href="<?php echo esc_url( $url ); ?>">Đọc bài viết <span aria-hidden="true">→</span></a><?php endif; ?>
		</div>
	</article>
	<?php
};
?>
<main id="main-content" class="fit-journal-index">
	<header class="journal-head">
		<div class="journal-width">
			<p class="journal-label">FIT Haircare Việt Nam</p>
			<h1><?php echo $fite_category ? esc_html( $fite_title( $fite_category ) ) : 'Kiến thức tóc và da đầu'; ?></h1>
			<p><?php echo $fite_category && $fite_category->description ? esc_html( wp_strip_all_tags( $fite_category->description ) ) : 'Từ cách gội đầu đến việc đọc bảng thành phần, tìm hiểu từng bước chăm sóc tóc phù hợp với bạn.'; ?></p>
		</div>
	</header>
	<div class="journal-width">
		<?php if ( count( $fite_slides ) > 1 ) : ?>
			<section class="journal-slider" aria-label="Bài viết nổi bật" aria-roledescription="Trình chiếu">
				<div class="journal-controls" hidden>
					<button type="button" aria-label="Bài trước" aria-controls="journal-track"><?php echo fit_icon( 'arrow' ); ?></button>
					<span aria-live="polite" aria-atomic="true">1 / <?php echo count( $fite_slides ); ?></span>
					<button type="button" aria-label="Bài tiếp theo" aria-controls="journal-track"><?php echo fit_icon( 'arrow' ); ?></button>
				</div>
				<div class="journal-track" id="journal-track">
					<?php foreach ( $fite_slides as $index => $slide ) { $fite_story( $slide, true, 0 === $index ); } ?>
				</div>
			</section>
		<?php elseif ( $fite_featured ) : ?>
			<?php $fite_story( $fite_featured, true, true ); ?>
		<?php endif; ?>
		<nav class="journal-topics" aria-label="Khám phá theo chủ đề" id="chu-de">
			<p class="journal-label">Khám phá theo chủ đề</p>
			<ul>
				<li><a href="<?php echo esc_url( $fite_journal ); ?>"<?php if ( ! $fite_category ) : ?> aria-current="page"<?php endif; ?>>Tất cả</a></li>
				<?php foreach ( $fite_topics as $topic ) : ?>
					<li><a href="<?php echo esc_url( get_category_link( $topic ) ); ?>"<?php if ( $fite_category && $topic->term_id === $fite_category->term_id ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $fite_title( $topic ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php if ( $fite_posts ) : ?>
			<div class="journal-grid">
				<?php foreach ( $fite_posts as $story ) { $fite_story( $story ); } ?>
			</div>
		<?php elseif ( ! $fite_featured ) : ?>
			<p>Chưa có bài viết trong chủ đề này.</p>
		<?php endif; ?>
		<?php if ( $fite_total_pages > 1 ) : ?>
			<nav class="journal-pages" aria-label="Phân trang bài viết">
				<?php echo paginate_links( array( 'mid_size' => 1, 'prev_text' => '← Trước', 'next_text' => 'Sau →', 'total' => $fite_total_pages, 'current' => max( 1, (int) get_query_var( 'paged' ) ) ) ); ?>
			</nav>
		<?php endif; ?>
	</div>
	<section class="journal-end">
		<div class="journal-width">
		<?php if ( shortcode_exists( 'fit_newsletter' ) || $fite_newsletter_action ) : ?>
			<h2>Nhận bản tin từ FIT</h2>
			<?php if ( shortcode_exists( 'fit_newsletter' ) ) : ?>
				<?php echo do_shortcode( '[fit_newsletter]' ); ?>
			<?php else : ?>
				<form action="<?php echo esc_url( $fite_newsletter_action ); ?>" method="post">
					<label>Địa chỉ email <input type="email" name="email" required autocomplete="email"></label>
					<button class="journal-button" type="submit">Đăng ký</button>
				</form>
			<?php endif; ?>
		<?php else : ?>
			<p class="journal-label">Tư vấn từ FIT</p>
			<h2>Bắt đầu từ mái tóc của bạn</h2>
			<p>Trả lời ba câu hỏi về tóc và da đầu để nhận gợi ý chăm sóc hằng ngày.</p>
			<div class="journal-actions">
				<a class="journal-button" href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Làm trắc nghiệm <span aria-hidden="true">→</span></a>
				<a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ FIT</a>
			</div>
		<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
