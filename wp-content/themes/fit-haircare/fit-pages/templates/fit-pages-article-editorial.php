<?php
/**
 * Blog article template (single post) from the owner mockups: breadcrumb,
 * category eyebrow, title, reading-time meta, wide cover, sticky table of
 * contents built server-side from the article's own h2/h3 headings,
 * numbered-step and tip-box styles for post content, dynamic related posts.
 *
 * Nothing article-specific is hardcoded: title, cover, body, headings and
 * related posts all come from WordPress. An optional tip box renders only
 * when the editor sets the `fit_tip_text` custom field on the post
 * (optional `fit_tip_title`, default "Mẹo nhỏ từ FIT"). Editors can also
 * insert the "FIT Editorial — Hộp mẹo" pattern or add class `fite-steps`
 * to an ordered list in the content for the numbered-step treatment.
 * Comments and password protection mirror single.php.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo '<main id="main-content" class="fit-main fit-editorial-v2 fite"><div class="fite-wrap fite-section">' . get_the_password_form() . '</div></main>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core password form.
		continue;
	}
	$fite_journal    = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/kien-thuc/' );
	$fite_categories = get_the_category();
	$fite_rendered   = fit_editorial_content_with_toc( apply_filters( 'the_content', get_the_content() ) );
	// Keep the FIT mark on the rendered photo, never on the original evidence file.
	$fite_rendered['html'] = preg_replace_callback(
		'~<img\b[^>]*>~i',
		static function ( $match ) {
			if ( preg_match( '~\b(emoji|wp-smiley|avatar)\b~i', $match[0] ) ) {
				return $match[0];
			}
			// The imported awards strip references a missing derivative of attachment 422.
			if ( false !== strpos( $match[0], '/2019/11/Awards_1024x1024-1024x200.png' ) && false !== strpos( $match[0], 'wp-image-422' ) ) {
				$strip = wp_get_attachment_image( 422, 'full', false, array( 'alt' => 'GQ, Financial Times How to Spend It, Men’s Fitness, Attitude và ShortList Men’s Grooming Awards 2014' ) );
				if ( $strip ) {
					return '<span class="fit-photo-frame fit-press-strip">' . $strip . '</span>';
				}
			}
			return '<span class="fit-photo-frame">' . $match[0] . '</span>';
		},
		$fite_rendered['html']
	);
	$fite_toc        = $fite_rendered['toc'];
	$fite_tip_text   = trim( (string) get_post_meta( get_the_ID(), 'fit_tip_text', true ) );
	$fite_tip_title  = trim( (string) get_post_meta( get_the_ID(), 'fit_tip_title', true ) );
	?>
<main id="main-content" class="fit-main fit-editorial-v2 fite fite-article">
<?php fit_native_cut( '+post' ); ?>
	<article <?php post_class(); ?>>
<?php fit_native_cut( 'hero' ); ?>
		<header class="fite-article-head">
			<div class="fite-wrap fite-article-hero">
				<div class="fite-article-copy">
					<?php
					$fite_crumbs = array( array( 'Kiến thức', $fite_journal ) );
					$fite_show_category = $fite_categories && ! in_array( $fite_categories[0]->name, array( 'Kiến thức', 'Kiến Thức' ), true );
					if ( $fite_show_category ) {
						$fite_crumbs[] = array( $fite_categories[0]->name, get_category_link( $fite_categories[0] ) );
					}
					$fite_crumbs[] = array( get_the_title(), null );
					fit_breadcrumbs( $fite_crumbs );
					?>
					<?php if ( $fite_show_category ) : ?>
						<p class="fite-eyebrow"><a class="fite-cat" href="<?php echo esc_url( get_category_link( $fite_categories[0] ) ); ?>"><?php echo esc_html( $fite_categories[0]->name ); ?></a></p>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<p class="fite-meta">
						<span>Đọc trong <?php echo esc_html( fit_editorial_reading_minutes( get_post() ) ); ?> phút</span>
						<time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">Cập nhật: <?php echo esc_html( get_the_modified_date( 'd.m.Y' ) ); ?></time>
					</p>
					<?php if ( has_excerpt() ) : ?><p class="fite-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				</div>
				<figure class="fite-article-cover"><?php echo fit_journal_photo( get_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
			</div>
		</header>

<?php
fit_native_cut( 'content' );
ob_start();
get_template_part( 'template-parts/article-shop' );
$fite_shop = trim( ob_get_clean() );
?>
		<div class="fite-wrap fite-article-layout<?php echo $fite_shop ? ' fite-with-shop' : ''; ?><?php echo count( $fite_toc ) >= 2 ? '' : ' fite-article-layout--no-toc'; ?>">
			<?php if ( count( $fite_toc ) >= 2 ) : ?>
				<aside class="fite-toc">
					<nav aria-label="Mục lục">
						<h2>
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 5h2m3 0h13M3 12h2m3 0h13M3 19h2m3 0h13"/></svg>
							Mục lục
							<span class="fit-read-progress" hidden></span>
						</h2>
						<div class="fit-read-line" hidden><span></span></div>
						<ol>
							<?php foreach ( $fite_toc as $fite_item ) : ?>
								<?php $fite_label = preg_replace( '/^\d+[.)]\s+/u', '', $fite_item['label'] ) ?: $fite_item['label']; ?>
								<li<?php echo 3 === $fite_item['level'] ? ' class="fite-toc__sub"' : ''; ?>><a href="#<?php echo esc_attr( $fite_item['id'] ); ?>"><?php echo esc_html( html_entity_decode( $fite_label, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
					<div class="fit-toc-help">
						<strong>Tóc bạn cần gì?</strong>
						<p>Trả lời 3 câu hỏi để tìm liệu trình phù hợp.</p>
						<a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Làm trắc nghiệm <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</aside>
			<?php endif; ?>
			<div class="fite-article-body">
				<div class="fit-prose">
					<?php echo $fite_rendered['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output with heading ids injected. ?>
					<?php wp_link_pages(); ?>
				</div>
				<?php if ( '' !== $fite_tip_text ) : ?>
					<aside class="fite-tip">
						<span class="fite-tip__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg></span>
						<div>
							<strong><?php echo esc_html( '' !== $fite_tip_title ? $fite_tip_title : 'Mẹo nhỏ từ FIT' ); ?></strong>
							<p><?php echo esc_html( $fite_tip_text ); ?></p>
						</div>
					</aside>
				<?php endif; ?>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
			<?php echo $fite_shop; // Escaped in template-parts/article-shop.php. ?>
		</div>
<?php fit_native_cut( '-post' ); ?>
	</article>
	<?php
	fit_native_cut( 'next-step' );
	get_template_part( 'template-parts/article-next' );
	?>


	<?php
	$fite_related_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__not_in'        => array( get_the_ID() ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $fite_categories ) {
		$fite_related_args['category__in'] = wp_list_pluck( $fite_categories, 'term_id' );
	}
	$fite_related_query = new WP_Query( $fite_related_args );
	$fite_related_posts = $fite_related_query->posts;
	if ( count( $fite_related_posts ) < 3 ) {
		$fite_related_excluded = array_map(
			'absint',
			array_merge( array( get_the_ID() ), wp_list_pluck( $fite_related_posts, 'ID' ) )
		);
		$fite_related_fallback = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__not_in'        => $fite_related_excluded,
				'posts_per_page'      => 3 - count( $fite_related_posts ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		$fite_related_posts = array_merge( $fite_related_posts, $fite_related_fallback->posts );
	}
	$fite_related_grid_modifier = '';
	if ( 1 === count( $fite_related_posts ) ) {
		$fite_related_grid_modifier = ' fite-grid--single';
	} elseif ( 2 === count( $fite_related_posts ) ) {
		$fite_related_grid_modifier = ' fite-grid--two';
	}
	if ( ! empty( $fite_related_posts ) ) :
		?>
<?php fit_native_cut( 'related' ); ?>
		<section class="fite-section fite-related" aria-labelledby="fite-related-title">
			<div class="fite-wrap">
				<header class="fite-related__head">
					<h2 class="fite-h2" id="fite-related-title">Bài viết liên quan</h2>
					<a href="<?php echo esc_url( $fite_journal ); ?>">Xem tất cả <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</header>
				<div class="fite-grid<?php echo esc_attr( $fite_related_grid_modifier ); ?>">
					<?php
					global $post;
					foreach ( $fite_related_posts as $fite_related_post ) :
						$post = $fite_related_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						?>
						<a class="fit-read" href="<?php echo esc_url( get_permalink() ); ?>">
							<span class="fit-read__photo" aria-hidden="true"><?php echo fit_journal_photo( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3><?php echo esc_html( get_the_title() ); ?></h3>
							<span class="fit-read__time">
								<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
								<?php echo esc_html( fit_editorial_reading_minutes( get_post() ) ); ?> phút đọc
								<?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
						</a>
					<?php endforeach; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
	<?php
endwhile;
get_footer();
