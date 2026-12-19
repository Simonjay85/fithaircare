<?php
/**
 * Template Name: FIT Pages — Liệu trình
 * Ritual landing page (slug lieu-trinh when a page is created, or any page
 * assigned this template). Composes fit/hair-quiz + fit/ritual + the
 * follicle teaser + fit/faq around the editor's own content. Today the
 * liệu trình lives at the homepage anchor /#lieu-trinh (front page owned by
 * the home module); this template changes no URL by itself.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-edition fit-pages">
	<?php while ( have_posts() ) : the_post(); ?>
<?php fit_native_cut( 'hero' ); ?>
		<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fit-container fp-hero__inner">
				<div>
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<h1><?php the_title(); ?></h1>
					<p class="fp-hero__lead"><?php echo has_excerpt() ? esc_html( get_the_excerpt() ) : 'Chỉ cần 3 câu hỏi ngắn về tình trạng tóc và da đầu của bạn.'; ?></p>
				</div>
				<figure class="fp-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/hero-serum-black.webp' ) ); ?>" alt="Serum FIT Phyto Boost 250 ml" fetchpriority="high" decoding="async">
				</figure>
			</div>
		</section>

		<?php if ( function_exists( 'do_blocks' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/hair-quiz' ) ) : ?>
<?php fit_native_cut( 'quiz' ); ?>
			<?php echo do_blocks( '<!-- wp:fit/hair-quiz /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>

		<?php if ( function_exists( 'do_blocks' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/ritual' ) ) : ?>
<?php fit_native_cut( 'ritual' ); ?>
			<?php echo do_blocks( '<!-- wp:fit/ritual /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>

<?php fit_native_cut( 'guide' ); ?>
		<section class="fh-article" aria-labelledby="fp-follicle-title">
			<div class="fit-container">
				<div class="fh-article__grid">
					<div class="fh-article__media">
						<img src="<?php echo esc_url( fit_asset_url( 'images/follicle.webp' ) ); ?>" alt="Minh họa nang tóc dưới da đầu" loading="lazy" decoding="async">
					</div>
					<div class="fh-article__copy">
						<p class="fh-eyebrow fh-eyebrow--green">FIT Haircare</p>
						<h2 id="fp-follicle-title">Hiểu về nang tóc</h2>
						<p>Tìm hiểu chu kỳ phát triển của tóc và cách chăm sóc da đầu đúng cách mỗi ngày.</p>
						<a class="fh-textlink" href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</div>
			</div>
		</section>

		<?php if ( function_exists( 'do_blocks' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/faq' ) ) : ?>
<?php fit_native_cut( 'faq' ); ?>
			<?php echo do_blocks( fit_pages_faq_block_markup() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
<?php fit_native_cut( 'content' ); ?>
			<article <?php post_class( 'fit-container' ); ?>>
				<div class="fe-story">
					<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
					<div class="fe-text fit-prose">
						<?php the_content(); ?>
						<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
					</div>
				</div>
			</article>
		<?php endif; ?>
<?php fit_native_cut( 'help' ); ?>
		<?php get_template_part( 'template-parts/help-band' ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
