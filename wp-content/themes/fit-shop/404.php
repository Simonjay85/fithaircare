<?php
/**
 * 404 fallback with commerce recovery links.
 *
 * @package Fit_Shop
 */

get_header();
?>
<main id="main-content" class="fs-main fs-404">
	<div class="fs-container">
		<div class="fs-404__inner">
			<p class="fs-404__code" aria-hidden="true">404</p>
			<h1>Không tìm thấy trang</h1>
			<p>Địa chỉ có thể đã thay đổi. Mua hàng tại cửa hàng hoặc liên hệ FIT để được hỗ trợ.</p>
			<div class="fs-404__actions">
				<a class="fs-button fs-button--gold" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng <?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="fs-button fs-button--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
