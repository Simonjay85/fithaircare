<?php
/** Single journal post. */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="main-content" class="fit-main fit-edition fit-article">
<?php
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo '<div class="fit-container fit-section">' . get_the_password_form() . '</div>'; // phpcs:ignore
		continue;
	}
	$journal    = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/kien-thuc/' );
	$minutes    = max( 1, ceil( count( preg_split( '/\s+/u', wp_strip_all_tags( get_the_content() ) ) ) / 220 ) );
	$categories = get_the_category();
	?>
	<div class="fe-progress" aria-hidden="true"></div>
	<article <?php post_class( 'fit-container' ); ?>>
		<header class="fit-article__hero">
			<div class="fit-article__intro">
				<?php fit_breadcrumbs( array( array( 'Kiến thức', $journal ), array( get_the_title(), null ) ) ); ?>
				<p class="fj-meta">
					<?php if ( $categories ) : ?><a href="<?php echo esc_url( get_category_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a><?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
					<span><?php echo esc_html( $minutes ); ?> phút đọc</span>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="fit-article__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<figure class="fit-article__cover"><?php echo fit_journal_photo( get_post(), true ); // phpcs:ignore ?></figure>
		</header>
		<div class="fe-story">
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
	$fit_related_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__not_in'        => array( get_the_ID() ),
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $fit_related_query->have_posts() ) :
		?>
		<section class="fit-section fit-section--tint fe-read" aria-labelledby="fit-read-next">
			<div class="fit-container">
				<header class="fit-section-heading fit-section-heading--split">
					<div><p class="fit-eyebrow">FIT Journal</p><h2 id="fit-read-next">Đọc tiếp</h2></div>
					<a class="fit-text-link" href="<?php echo esc_url( $journal ); ?>">Tất cả bài viết <?php echo fit_icon( 'arrow' ); ?></a>
				</header>
				<div class="fj-grid fit-post-grid">
					<?php
					while ( $fit_related_query->have_posts() ) :
						$fit_related_query->the_post();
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
