<?php
defined( 'ABSPATH' ) || exit;
$phrase  = trim( get_search_query( false ) );
$matches = fit_product_matches( $phrase );
get_header();
?>
<main id="main-content" class="fit-edition-shop fit-results">
<?php fit_native_cut( 'hero' ); ?>
	<header class="fit-results-head">
		<div>
			<?php fit_shop_breadcrumbs( array( array( 'Cửa hàng', fit_shop_url() ), array( 'Tìm kiếm', null ) ) ); ?>
			<h1>Tìm sản phẩm</h1>
			<form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
				<div class="fit-search-form__row">
					<input type="search" name="s" aria-label="Từ khóa sản phẩm" required maxlength="100" value="<?php echo esc_attr( $phrase ); ?>">
					<input type="hidden" name="post_type" value="product">
					<button type="submit">Tìm kiếm</button>
				</div>
			</form>
			<?php get_template_part( 'template-parts/search-suggestions' ); ?>
		</div>
	</header>
<?php fit_native_cut( 'products' ); ?>
	<div class="fit-edition-shop__content">
		<?php woocommerce_output_all_notices(); ?>
		<?php if ( $matches ) : ?>
			<h2><?php echo count( $matches ); ?> sản phẩm cho “<?php echo esc_html( $phrase ); ?>”</h2>
			<div class="fit-edition-shop__grid">
				<?php foreach ( $matches as $match ) : ?>
					<?php
					$args = array( 'product' => wc_get_product( $match['id'] ), 'context' => 'catalog' );
					include FIT_SHOP_DIR . 'template-parts/product-card.php';
					?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<h2><?php echo '' === $phrase ? 'Bạn muốn tìm sản phẩm nào?' : 'Không tìm thấy sản phẩm cho “' . esc_html( $phrase ) . '”'; ?></h2>
			<p>Thử nhập tên sản phẩm, mùi hương hoặc mã sản phẩm.</p>
		<?php endif; ?>
		<a class="fit-edition-shop__hero-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm →</a>
	</div>
</main>
<?php get_footer(); ?>
