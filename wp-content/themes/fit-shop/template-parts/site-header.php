<?php
/**
 * Fallback site header for FIT Shop.
 *
 * The lead theme owns the production header; this file exists so fit-shop
 * works standalone (and in the isolated fixture). It preserves the shared
 * cart contract: [data-fit-open-cart] trigger, #fit-cart-dialog drawer,
 * .fit-cart-count badge and the `fit:cart-updated` event from shop.js.
 * Replace this file (keep those hooks) when integrating the lead header.
 *
 * @package Fit_Shop
 */

$fit_shop_logo    = get_theme_mod( 'custom_logo' );
$fit_shop_contact = fit_shop_contact_details();
?>
<a class="fs-skip-link" href="#main-content">Chuyển tới nội dung</a>
<header class="fs-site-header" data-fit-shop-header>
	<div class="fs-container fs-site-header__inner">
		<details class="fs-mobile-menu">
			<summary aria-label="Mở menu điều hướng"><?php echo fit_shop_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text">Menu</span></summary>
			<div class="fs-mobile-menu__panel">
				<?php
				wp_nav_menu(
					array(
						'theme_location'       => 'primary',
						'container'            => 'nav',
						'container_aria_label' => 'Điều hướng chính',
						'menu_class'           => 'fs-nav__list',
						'fallback_cb'          => 'fit_shop_primary_nav_fallback',
					)
				);
				?>
				<div class="fs-mobile-menu__contact">
					<p>Cần tư vấn chọn sản phẩm?</p>
					<a href="<?php echo esc_url( $fit_shop_contact['phone_href'] ); ?>"><?php echo fit_shop_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $fit_shop_contact['phone'] ); ?></a>
					<a href="<?php echo esc_url( $fit_shop_contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_shop_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> Nhắn Zalo</a>
				</div>
			</div>
		</details>

		<a class="fs-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="FIT Haircare — Trang chủ">
			<?php if ( $fit_shop_logo ) : ?>
				<?php echo wp_get_attachment_image( $fit_shop_logo, 'thumbnail', false, array( 'class' => 'fs-brand__image', 'alt' => 'FIT Haircare' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<img class="fs-brand__image" src="<?php echo esc_url( fit_shop_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="FIT Haircare" decoding="async">
			<?php endif; ?>
			<span class="fs-brand__name">FIT <span>Haircare</span></span>
		</a>

		<nav class="fs-desktop-nav" aria-label="Điều hướng chính">
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'primary',
					'container'            => false,
					'menu_class'           => 'fs-nav__list',
					'fallback_cb'          => 'fit_shop_primary_nav_fallback',
					'depth'                => 1,
				)
			);
			?>
		</nav>

		<div class="fs-site-actions">
			<details class="fs-search-toggle">
				<summary aria-label="Mở tìm kiếm"><?php echo fit_shop_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text">Tìm kiếm</span></summary>
				<form class="fs-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label for="fit-shop-site-search">Tìm sản phẩm</label>
					<div class="fs-search-form__row">
						<input id="fit-shop-site-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Dầu gội, dầu xả, serum…">
						<input type="hidden" name="post_type" value="product">
						<button type="submit" aria-label="Tìm kiếm"><?php echo fit_shop_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					</div>
				</form>
			</details>
			<a class="fs-account-trigger" href="<?php echo esc_url( fit_shop_account_url() ); ?>" aria-label="Tài khoản của bạn"><?php echo fit_shop_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="fs-cart-trigger" href="<?php echo esc_url( fit_shop_cart_url() ); ?>" data-fit-open-cart aria-controls="fit-cart-dialog" aria-haspopup="dialog">
				<?php echo fit_shop_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text">Giỏ hàng</span><?php echo fit_shop_cart_count_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</header>
<?php get_template_part( 'template-parts/cart-drawer' ); ?>
