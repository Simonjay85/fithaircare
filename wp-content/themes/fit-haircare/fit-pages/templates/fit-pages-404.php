<?php
/**
 * Not found page. Copy, product search form and actions mirror 404.php;
 * the deep-green field with the serum photograph replaces the plain panel.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-not-found fit-pages">
<?php fit_native_cut( 'missing' ); ?>
	<div class="fit-container fp-notfound">
		<div class="fit-not-found__inner">
			<p class="fit-not-found__code" aria-hidden="true">404</p>
			<p class="fit-eyebrow">Không tìm thấy trang</p>
			<h1><?php esc_html_e( 'Trang này không còn ở đây.', 'fit-haircare' ); ?></h1>
			<p><?php esc_html_e( 'Bạn có thể quay lại cửa hàng hoặc tìm một sản phẩm khác.', 'fit-haircare' ); ?></p>
			<form class="fit-search-inline" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="fit-404-search">Tìm sản phẩm</label>
				<input id="fit-404-search" type="search" name="s" placeholder="Dầu gội, dầu xả, serum…">
				<input type="hidden" name="post_type" value="product">
				<button class="fit-button fp-btn-gold" type="submit">Tìm kiếm</button>
			</form>
			<div class="fit-not-found__actions"><a class="fit-button fp-btn-gold" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_icon( 'arrow' ); ?></a><a class="fit-button fit-button--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a></div>
		</div>
		<figure class="fp-notfound__media">
			<img src="<?php echo esc_url( fit_asset_url( 'images/hero-serum-black.webp' ) ); ?>" alt="Serum FIT Phyto Boost 250 ml" loading="lazy" decoding="async">
		</figure>
	</div>
</main>
<?php get_footer(); ?>
