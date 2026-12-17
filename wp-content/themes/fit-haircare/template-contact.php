<?php
/**
 * Template Name: Liên hệ
 * Editorial contact page: channel rows beside product photography,
 * editor content below. Channel facts mirror fitskincare.vn.
 *
 * @package Fit_Haircare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-page fit-contact">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fit-contact__article' ); ?>>
			<header class="fit-page-heading fit-contact-hero">
				<div class="fit-contact-hero__copy">
					<nav class="fit-crumbs fit-contact__crumbs" aria-label="Breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
						<span aria-hidden="true">›</span>
						<span aria-current="page"><?php the_title(); ?></span>
					</nav>
					<h1><?php the_title(); ?></h1>
					<p class="fit-contact-hero__lead">Cần tư vấn chọn sản phẩm, hỏi cách dùng hay hỗ trợ một đơn hàng — liên hệ FIT qua một trong các kênh dưới đây.</p>

					<div class="fit-contact-rows">
						<div class="fit-contact-row">
							<span class="fit-contact-row__label">Điện thoại &amp; Zalo</span>
							<span class="fit-contact-row__main">
								<strong class="fit-contact-row__value fit-contact-row__value--phone">0769 679 184</strong>
								<span class="fit-contact-row__actions">
									<a href="tel:+84769679184">Gọi ngay <?php echo fit_icon( 'arrow' ); ?></a>
									<a href="https://zalo.me/0769679184" target="_blank" rel="noopener">Nhắn Zalo <?php echo fit_icon( 'arrow' ); ?></a>
								</span>
							</span>
						</div>
						<a class="fit-contact-row" href="https://www.facebook.com/fithaircarevietnam" target="_blank" rel="noopener">
							<span class="fit-contact-row__label">Facebook</span>
							<span class="fit-contact-row__main">
								<strong class="fit-contact-row__value">FIT Haircare Việt Nam</strong>
								<small>Tư vấn chọn sản phẩm, cách dùng và đơn hàng qua tin nhắn</small>
							</span>
							<span class="fit-contact-row__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span>
						</a>
						<a class="fit-contact-row" href="https://www.instagram.com/fithaircare.vn" target="_blank" rel="noopener">
							<span class="fit-contact-row__label">Instagram</span>
							<span class="fit-contact-row__main">
								<strong class="fit-contact-row__value">@fithaircare.vn</strong>
								<small>Hình ảnh sản phẩm và cập nhật mới nhất từ FIT</small>
							</span>
							<span class="fit-contact-row__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span>
						</a>
					</div>
				</div>

				<figure class="fit-contact-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-ginger.webp' ) ); ?>" alt="Dầu gội FIT Active Shampoo hương Gừng đặt trên đá cùng củ gừng tươi" loading="lazy" decoding="async">
					<figcaption>Trụ sở: 90/5 Yên Thế, phường Tân Sơn Hòa, TPHCM<br>MST: 0315755766</figcaption>
				</figure>
			</header>

			<a class="fit-contact-order" href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">
				<span>
					<strong>Đã có đơn hàng?</strong>
					<span>Tra cứu trạng thái xử lý và giao hàng bằng mã đơn của bạn.</span>
				</span>
				<span class="fit-contact-order__go">Tra cứu ngay <?php echo fit_icon( 'arrow' ); ?></span>
			</a>

			<div class="fit-entry-content fit-contact__content">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
			</div>

			<section class="fit-contact-close" aria-label="Chọn sản phẩm FIT">
				<h2>Chưa chọn được phiên bản?</h2>
				<p>
					<a class="fit-text-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
					<span aria-hidden="true">·</span>
					<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh Gừng &amp; Trầm <?php echo fit_icon( 'arrow' ); ?></a>
				</p>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
