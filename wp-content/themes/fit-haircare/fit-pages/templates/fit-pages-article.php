<?php
/**
 * Single journal post (/kien-thuc/*). Meta, cover, table of contents,
 * comments and related posts mirror single.php exactly; only the hero
 * composition changes (deep-green band + full-bleed cover).
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main-content" class="fit-main fit-edition fit-article fit-pages">
<?php
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo '<div class="fit-container fit-section">' . get_the_password_form() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		continue;
	}
	$fp_journal    = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/kien-thuc/' );
	$fp_minutes    = max( 1, ceil( count( preg_split( '/\s+/u', wp_strip_all_tags( get_the_content() ) ) ) / 220 ) );
	$fp_categories = get_the_category();
	?>
	<div class="fe-progress" aria-hidden="true"></div>
	<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<div class="fit-container fp-hero__inner fp-hero__inner--solo">
			<div>
				<?php fit_breadcrumbs( array( array( 'Kiến thức', $fp_journal ), array( get_the_title(), null ) ) ); ?>
				<p class="fj-meta">
					<?php if ( $fp_categories ) : ?><a href="<?php echo esc_url( get_category_link( $fp_categories[0] ) ); ?>"><?php echo esc_html( $fp_categories[0]->name ); ?></a><?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
					<span><?php echo esc_html( $fp_minutes ); ?> phút đọc</span>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="fp-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
		</div>
	</section>
	<figure class="fp-bleed-media fit-article__cover" style="margin:0">
		<?php echo fit_journal_photo( get_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</figure>
	<article <?php post_class( 'fit-container' ); ?>>
		<div class="fe-story" style="margin-top:clamp(36px,5vw,64px)">
			<aside class="fe-aside">
				<nav aria-label="Mục lục"></nav>
				<button type="button" class="fe-copy" hidden>Sao chép liên kết</button>
			</aside>
			<div class="fe-text fit-prose"><?php the_content(); wp_link_pages(); ?></div>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
	$fp_related = fit_pages_related_posts_query();
	if ( $fp_related->have_posts() ) :
		?>
		<section class="fit-section fit-section--tint fe-read" aria-labelledby="fit-read-next">
			<div class="fit-container">
				<header class="fit-section-heading fit-section-heading--split">
					<div><p class="fit-eyebrow">FIT Journal</p><h2 id="fit-read-next">Đọc tiếp</h2></div>
					<a class="fit-text-link" href="<?php echo esc_url( $fp_journal ); ?>">Tất cả bài viết <?php echo fit_icon( 'arrow' ); ?></a>
				</header>
				<div class="fj-grid fit-post-grid">
					<?php
					while ( $fp_related->have_posts() ) :
						$fp_related->the_post();
						get_template_part( 'template-parts/post-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/help-band' ); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
