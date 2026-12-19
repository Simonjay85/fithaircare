<?php
/**
 * Template Name: FIT Pages — Trang nội dung
 * Generic editorial page (Về FIT, So sánh, Chọn sản phẩm, Tra cứu đơn hàng,
 * trang chính sách…). Renders the editor's own content verbatim; slug-based
 * extras only add the fit/hair-quiz, fit/ritual and fit/faq blocks where
 * relevant and skip any block the editor already inserted.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
while ( have_posts() ) :
	the_post();
	$fp_slug   = (string) get_post_field( 'post_name', get_the_ID() );
	$fp_blocks = function_exists( 'do_blocks' );
	?>
	<main id="main-content" class="fit-main fit-editorial-v2 fit-edition fit-editorial-page fit-pages<?php echo 'tra-cuu-don-hang' === $fp_slug ? ' fit-commerce-page' : ''; ?>">
		<div class="fe-progress" aria-hidden="true"></div>
		<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fit-container fp-hero__inner fp-hero__inner--solo">
				<div>
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="fp-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="fp-bleed-media">
				<?php the_post_thumbnail( 'full' ); ?>
			</figure>
		<?php endif; ?>
		<?php if ( 'so-sanh' === $fp_slug ) : ?>
			<div class="fit-container">
				<div class="fit-ingr-scents">
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/duet-ginger.webp' ) ); ?>" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi" loading="lazy" decoding="async">
						<figcaption><strong>Hương Gừng</strong><span>Cay ấm, tươi mới</span><a class="fit-scent-link" href="<?php echo esc_url( add_query_arg( 'huong', 'ginger', fit_shop_url() ) ); ?>">Xem sản phẩm →</a></figcaption>
					</figure>
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/duet-oudwood.webp' ) ); ?>" alt="Chai FIT và gỗ trầm" loading="lazy" decoding="async">
						<figcaption><strong>Trầm Hương</strong><span>Gỗ trầm lắng, thư thái</span><a class="fit-scent-link" href="<?php echo esc_url( add_query_arg( 'huong', 'oudwood', fit_shop_url() ) ); ?>">Xem sản phẩm →</a></figcaption>
					</figure>
				</div>
			</div>
		<?php endif; ?>
		<article <?php post_class( 'fit-container' ); ?>>
			<div class="fe-story">
				<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
				<div class="fe-text fit-prose">
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
				</div>
			</div>
		</article>
		<?php if ( $fp_blocks && 've-fit' === $fp_slug && ! fit_pages_content_has_block( get_the_ID(), 'fit/ritual' ) ) : ?>
			<?php echo do_blocks( '<!-- wp:fit/ritual /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<?php if ( $fp_blocks && 've-fit' === $fp_slug && ! fit_pages_content_has_block( get_the_ID(), 'fit/faq' ) ) : ?>
			<?php echo do_blocks( fit_pages_faq_block_markup() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<?php if ( $fp_blocks && 'chon-san-pham' === $fp_slug && ! fit_pages_content_has_block( get_the_ID(), 'fit/hair-quiz' ) ) : ?>
			<?php echo do_blocks( '<!-- wp:fit/hair-quiz /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<?php if ( $fp_blocks && 'chon-san-pham' === $fp_slug && ! fit_pages_content_has_block( get_the_ID(), 'fit/ritual' ) ) : ?>
			<?php echo do_blocks( '<!-- wp:fit/ritual /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<?php if ( $fp_blocks && in_array( $fp_slug, fit_pages_legal_slugs(), true ) ) : ?>
			<div class="fit-container">
				<?php
				$fp_legal = include FIT_PAGES_DIR . 'patterns/legal-note.php';
				if ( is_array( $fp_legal ) && ! empty( $fp_legal['content'] ) ) {
					echo do_blocks( (string) $fp_legal['content'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/help-band' ); ?>
	</main>
<?php endwhile; ?>
<?php get_footer(); ?>
