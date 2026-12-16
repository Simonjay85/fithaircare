<?php
/** Not found page. */

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-not-found">
	<p class="fit-eyebrow">404</p>
	<h1><?php esc_html_e( 'Trang này không còn ở đây.', 'fit-haircare' ); ?></h1>
	<p><?php esc_html_e( 'Bạn có thể quay lại cửa hàng hoặc tìm một sản phẩm khác.', 'fit-haircare' ); ?></p>
	<div class="fit-not-found__actions"><a class="fit-button fit-button--dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ <?php echo fit_icon( 'arrow' ); ?></a><a class="fit-button fit-button--outline" href="<?php echo esc_url( fit_shop_url() ); ?>">Cửa hàng <?php echo fit_icon( 'arrow' ); ?></a></div>
</main>
<?php get_footer(); ?>
