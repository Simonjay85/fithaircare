<?php
/** Site header and progressive navigation controls. */

$fit_logo    = get_theme_mod( 'custom_logo' );
$fit_contact = fit_contact_details();
?>
<a class="fit-skip-link" href="#main-content">Chuyển tới nội dung</a>
<header class="fit-site-header" data-fit-header>
	<div class="fit-container fit-site-header__inner">
		<details class="fit-mobile-menu">
			<summary aria-label="Mở menu điều hướng"><?php echo fit_icon( 'menu' ); ?><span class="screen-reader-text">Menu</span></summary>
			<div class="fit-mobile-menu__panel">
				<?php
				wp_nav_menu(
					array(
						'theme_location'       => 'primary',
						'container'            => 'nav',
						'container_aria_label' => 'Điều hướng chính',
						'menu_class'           => 'fit-nav__list',
						'fallback_cb'          => 'fit_primary_nav_fallback',
					)
				);
				?>
				<div class="fit-mobile-menu__contact">
					<p>Cần tư vấn chọn sản phẩm?</p>
					<a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo fit_icon( 'phone' ); ?> <?php echo esc_html( $fit_contact['phone'] ); ?></a>
					<a href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_icon( 'chat' ); ?> Nhắn Zalo</a>
				</div>
				<div class="fit-mobile-cats">
					<span>Danh mục:</span>
					<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'dau-goi', fit_shop_url() ) ); ?>">Dầu gội</a>
					<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'dau-xa', fit_shop_url() ) ); ?>">Dầu xả</a>
					<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'serum', fit_shop_url() ) ); ?>">Serum</a>
					<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'combo', fit_shop_url() ) ); ?>">Bộ sản phẩm</a>
				</div>
			</div>
		</details>

		<a class="fit-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="FIT Haircare — Trang chủ">
			<?php if ( $fit_logo ) : ?>
				<?php echo wp_get_attachment_image( $fit_logo, 'thumbnail', false, array( 'class' => 'fit-brand__image', 'alt' => 'FIT Haircare' ) ); ?>
			<?php else : ?>
				<img class="fit-brand__image" src="<?php echo esc_url( fit_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="FIT Haircare" decoding="async">
			<?php endif; ?>
			<span class="fit-brand__name">FIT <span>Haircare</span></span>
		</a>

		<nav class="fit-desktop-nav" aria-label="Điều hướng chính">
			<ul class="fit-nav__list">
				<li class="fit-nav__item--mega" data-fit-mega>
					<button type="button" class="fit-nav__mega-trigger<?php echo ( is_post_type_archive( 'product' ) || ( function_exists( 'is_product' ) && is_product() ) ) ? ' is-current' : ''; ?>" aria-expanded="false" aria-haspopup="true">Sản phẩm <?php echo fit_icon( 'down' ); ?></button>
					<div class="fit-mega">
						<div class="fit-mega__col">
							<p class="fit-mega__title">Danh mục sản phẩm</p>
							<a href="<?php echo esc_url( fit_shop_url() ); ?>">Tất cả sản phẩm</a>
							<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'dau-goi', fit_shop_url() ) ); ?>">Dầu gội</a>
							<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'dau-xa', fit_shop_url() ) ); ?>">Dầu xả</a>
							<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'serum', fit_shop_url() ) ); ?>">Serum</a>
							<a href="<?php echo esc_url( add_query_arg( 'danh-muc', 'combo', fit_shop_url() ) ); ?>">Bộ sản phẩm</a>
						</div>
						<div class="fit-mega__col">
							<p class="fit-mega__title">Theo hương</p>
							<a href="<?php echo esc_url( fit_group_product_url( 'shampoo', 'ginger' ) ); ?>">Hương Gừng</a>
							<a href="<?php echo esc_url( fit_group_product_url( 'shampoo', 'oudwood' ) ); ?>">Trầm Hương</a>
							<a href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai phiên bản</a>
						</div>
						<div class="fit-mega__col">
							<p class="fit-mega__title">Bộ sưu tập</p>
							<a href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Bộ ba chăm sóc tóc</a>
							<a href="<?php echo esc_url( fit_group_product_url( 'duo' ) ); ?>">Bộ gội &amp; xả</a>
							<a href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Thành phần FIT</a>
						</div>
					</div>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Liệu trình</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'khoa-hoc' ) ); ?>"<?php echo is_page( 'khoa-hoc' ) ? ' aria-current="page"' : ''; ?>>Khoa học</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>>Kiến thức</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>"<?php echo is_page( 've-fit' ) ? ' aria-current="page"' : ''; ?>>Về FIT</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>"<?php echo is_page( 'lien-he' ) ? ' aria-current="page"' : ''; ?>>Liên hệ</a></li>
			</ul>
		</nav>

		<div class="fit-site-actions">
			<details class="fit-search-toggle">
				<summary aria-label="Mở tìm kiếm"><?php echo fit_icon( 'search' ); ?><span class="screen-reader-text">Tìm kiếm</span></summary>
				<form class="fit-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label for="fit-site-search">Tìm sản phẩm</label>
					<div class="fit-search-form__row">
						<input id="fit-site-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Dầu gội, dầu xả, serum…">
						<input type="hidden" name="post_type" value="product">
						<button type="submit" aria-label="Tìm kiếm"><?php echo fit_icon( 'arrow' ); ?></button>
					</div>
				</form>
			</details>
			<a class="fit-account-trigger" href="<?php echo esc_url( fit_account_url() ); ?>" aria-label="Tài khoản của bạn">
				<?php echo fit_icon( 'user' ); ?><span class="screen-reader-text">Tài khoản</span>
			</a>
			<a class="fit-cart-trigger" href="<?php echo esc_url( fit_cart_url() ); ?>" data-fit-open-cart aria-controls="fit-cart-dialog" aria-haspopup="dialog">
				<?php echo fit_icon( 'bag' ); ?><span class="screen-reader-text">Giỏ hàng</span><?php echo fit_cart_count_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</header>
<?php get_template_part( 'template-parts/cart-drawer' ); ?>
