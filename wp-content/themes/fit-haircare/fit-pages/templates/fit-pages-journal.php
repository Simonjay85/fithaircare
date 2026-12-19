<?php
/**
 * Template Name: FIT Editorial — Kiến thức (Journal)
 *
 * Knowledge journal listing (/kien-thuc/ posts page, category archives, or a
 * page assigned this template) from the owner mockup: masthead, featured
 * article, topic tabs, article-card grid, pagination, newsletter band.
 *
 * Every article shown comes from the real WordPress main query — no sample
 * or placeholder articles are hardcoded. On page 1 the newest post is the
 * featured story and the rest fill the grid (7 posts per page, set by
 * fit_editorial_posts_per_page() in functions.php). Topic tabs are real
 * categories with published posts; they link to the category archives,
 * which render through this same template with the tab marked current.
 *
 * Newsletter: no email provider is configured in this repo, so no fake
 * signup is rendered. Provide one via the `fit_editorial_newsletter_action`
 * filter (form POST endpoint) or a [fit_newsletter] shortcode; until then
 * the band shows a contact CTA and an explanatory note for the owner.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

defined( 'ABSPATH' ) || exit;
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
$fite_topics   = get_categories(
	array(
		'hide_empty' => true,
		'number'     => 6,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	)
);
$fite_newsletter_action = (string) apply_filters( 'fit_editorial_newsletter_action', '' );
?>
<main id="main-content" class="fit-main fit-editorial-v2 fite fite-journal">
	<header class="fite-journal-head">
		<div class="fite-wrap">
			<?php
			if ( $fite_category ) {
				fit_breadcrumbs( array( array( 'Kiến thức', $fite_journal ), array( ( 'Blog' === $fite_category->name ? 'Bài viết' : $fite_category->name ), null ) ) );
			} else {
				fit_breadcrumbs( array( array( 'Kiến thức', null ) ) );
			}
			?>
			<p class="fite-eyebrow">FIT Haircare Việt Nam</p>
			<h1><?php echo $fite_category ? esc_html( ( 'Blog' === $fite_category->name ? 'Bài viết' : $fite_category->name ) ) : 'Kiến thức tóc và da đầu'; ?></h1>
			<?php if ( $fite_category && $fite_category->description ) : ?>
				<p class="fite-lead"><?php echo esc_html( wp_strip_all_tags( $fite_category->description ) ); ?></p>
			<?php else : ?>
				<p class="fite-lead">Tạp chí chuyên sâu về chăm sóc tóc và da đầu cho nam giới hiện đại. Kiến thức khoa học, lời khuyên thực tế và những giải pháp giúp bạn có mái tóc khoẻ, gọn gàng và phong độ hơn mỗi ngày.</p>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $fite_featured ) : ?>
		<?php
		$fite_cats    = get_the_category( $fite_featured->ID );
		$fite_excerpt = has_excerpt( $fite_featured ) ? get_the_excerpt( $fite_featured ) : wp_trim_words( wp_strip_all_tags( fit_vn_public_copy( $fite_featured->post_content ) ), 32 );
		?>
		<section class="fite-wrap" aria-label="Bài viết nổi bật">
			<article class="fite-featured">
				<figure class="fite-media">
					<a href="<?php echo esc_url( get_permalink( $fite_featured ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_journal_photo( $fite_featured, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</figure>
				<div>
					<p class="fite-eyebrow">Bài viết nổi bật</p>
					<h2><a href="<?php echo esc_url( get_permalink( $fite_featured ) ); ?>"><?php echo esc_html( get_the_title( $fite_featured ) ); ?></a></h2>
					<?php if ( $fite_excerpt ) : ?><p class="fite-lead"><?php echo esc_html( $fite_excerpt ); ?></p><?php endif; ?>
					<a class="fite-btn" href="<?php echo esc_url( get_permalink( $fite_featured ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<p class="fite-meta">
						<?php if ( $fite_cats ) : ?><a class="fite-cat" href="<?php echo esc_url( get_category_link( $fite_cats[0] ) ); ?>"><?php echo esc_html( ( 'Blog' === $fite_cats[0]->name ? 'Bài viết' : $fite_cats[0]->name ) ); ?></a><?php endif; ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c', $fite_featured ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $fite_featured ) ); ?></time>
						<span><?php echo esc_html( fit_editorial_reading_minutes( $fite_featured ) ); ?> phút đọc</span>
					</p>
				</div>
			</article>
		</section>
	<?php endif; ?>

	<?php if ( $fite_topics ) : ?>
		<nav class="fite-tabs" aria-label="Khám phá theo chủ đề">
			<div class="fite-wrap">
				<p class="fite-eyebrow">Khám phá theo chủ đề</p>
				<ul>
					<li><a class="<?php echo $fite_category ? '' : 'is-current'; ?>" href="<?php echo esc_url( $fite_journal ); ?>"<?php echo $fite_category ? '' : ' aria-current="page"'; ?>>Tất cả</a></li>
					<?php foreach ( $fite_topics as $fite_topic ) : ?>
						<?php $fite_current = $fite_category && (int) $fite_category->term_id === (int) $fite_topic->term_id; ?>
						<li><a class="<?php echo $fite_current ? 'is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $fite_topic ) ); ?>"<?php echo $fite_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( ( 'Blog' === $fite_topic->name ? 'Bài viết' : $fite_topic->name ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</nav>
	<?php endif; ?>

	<section class="fite-wrap" aria-label="Danh sách bài viết">
		<?php if ( $fite_posts ) : ?>
			<div class="fite-grid">
				<?php
				foreach ( $fite_posts as $fite_post ) :
					$fite_cats    = get_the_category( $fite_post->ID );
					$fite_excerpt = has_excerpt( $fite_post ) ? get_the_excerpt( $fite_post ) : wp_trim_words( wp_strip_all_tags( fit_vn_public_copy( $fite_post->post_content ) ), 24 );
					?>
					<article class="fite-card">
						<figure class="fite-media">
							<a href="<?php echo esc_url( get_permalink( $fite_post ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo fit_journal_photo( $fite_post ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						</figure>
						<?php if ( $fite_cats ) : ?><a class="fite-cat" href="<?php echo esc_url( get_category_link( $fite_cats[0] ) ); ?>"><?php echo esc_html( ( 'Blog' === $fite_cats[0]->name ? 'Bài viết' : $fite_cats[0]->name ) ); ?></a><?php endif; ?>
						<h3><a href="<?php echo esc_url( get_permalink( $fite_post ) ); ?>"><?php echo esc_html( get_the_title( $fite_post ) ); ?></a></h3>
						<?php if ( $fite_excerpt ) : ?><p><?php echo esc_html( $fite_excerpt ); ?></p><?php endif; ?>
						<p class="fite-meta">
							<time datetime="<?php echo esc_attr( get_the_date( 'c', $fite_post ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y', $fite_post ) ); ?></time>
							<span><?php echo esc_html( fit_editorial_reading_minutes( $fite_post ) ); ?> phút đọc</span>
						</p>
					</article>
				<?php endforeach; ?>
			</div>
			<nav class="fite-pagination" aria-label="Phân trang bài viết">
				<?php
				echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated pagination markup.
					array(
						'mid_size'  => 1,
						'prev_text' => '‹',
						'next_text' => '›',
						'total'     => max( 1, $fite_total_pages ),
						'current'   => max( 1, (int) get_query_var( 'paged' ) ),
					)
				);
				?>
			</nav>
		<?php elseif ( ! $fite_featured ) : ?>
			<p class="fite-empty"><?php esc_html_e( 'Chưa có bài viết để hiển thị. Bài viết mới sẽ xuất hiện tại đây khi được xuất bản.', 'fit-haircare' ); ?></p>
		<?php endif; ?>
	</section>

	<section class="fite-section fite-newsletter" aria-labelledby="fite-newsletter-title">
		<div class="fite-wrap fite-split">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow">Nhận cập nhật từ FIT</p>
				<h2 class="fite-h2" id="fite-newsletter-title">Đăng ký nhận bản tin</h2>
				<p>Cập nhật những bài viết mới nhất về chăm sóc tóc, da đầu, kiến thức khoa học và các gợi ý liệu trình dành riêng cho nam giới.</p>
				<?php if ( shortcode_exists( 'fit_newsletter' ) ) : ?>
					<?php echo do_shortcode( '[fit_newsletter]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- owner-configured newsletter shortcode. ?>
				<?php elseif ( $fite_newsletter_action ) : ?>
					<form class="fite-newsletter__form" action="<?php echo esc_url( $fite_newsletter_action ); ?>" method="post">
						<label for="fite-newsletter-email">Địa chỉ email</label>
						<input id="fite-newsletter-email" type="email" name="email" required autocomplete="email" placeholder="Nhập email của bạn">
						<button class="fite-btn" type="submit">Đăng ký <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					</form>
				<?php else : ?>
					<p class="fite-newsletter__note">Bản tin đang được chuẩn bị. Trong lúc chờ, bạn có thể nhắn FIT để được tư vấn trực tiếp về tóc và da đầu.</p>
					<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ FIT <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/journal-textures.webp' ) ); ?>" alt="Ba kết cấu gel, kem và serum của FIT" width="900" height="900" loading="lazy" decoding="async">
			</figure>
		</div>
		<div class="fite-wrap fite-values">
			<div><div class="fite-principle__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4A2 2 0 0 0 19 18l-5-9V3"/><path d="M7.5 15h9"/></svg></div><p>Kiến thức<br>khoa học, đáng tin cậy</p></div>
			<div><div class="fite-principle__icon" aria-hidden="true"><?php echo fit_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><p>Góc nhìn từ<br>chuyên gia</p></div>
			<div><div class="fite-principle__icon" aria-hidden="true"><?php echo fit_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><p>Giải pháp thực tế,<br>áp dụng dễ dàng</p></div>
			<div><div class="fite-principle__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/></svg></div><p>Cập nhật xu hướng<br>chăm sóc tóc hiện đại</p></div>
		</div>
	</section>
</main>
<?php
get_footer();
