<?php
/**
 * Template Name: Liên hệ
 * Redesigned contact page: quick channel cards above the editor content.
 *
 * @package Fit_Haircare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="fit-main fit-container fit-page fit-contact">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'fit-contact__article' ); ?>>
			<header class="fit-page-heading">
				<p class="fit-eyebrow">FIT HAIRCARE</p>
				<h1><?php the_title(); ?></h1>
			</header>

			<div class="fit-contact-cards">
				<div class="fit-contact-card">
					<span class="fit-eyebrow">Điện thoại &amp; Zalo</span>
					<h2>0769 679 184</h2>
					<p>Gọi điện hoặc nhắn Zalo để được tư vấn chọn sản phẩm và hỗ trợ đơn hàng.</p>
					<span class="fit-contact-card__actions">
						<a href="tel:+84769679184">Gọi ngay <?php echo fit_icon( 'arrow' ); ?></a>
						<a href="https://zalo.me/0769679184" target="_blank" rel="noopener">Nhắn Zalo <?php echo fit_icon( 'arrow' ); ?></a>
					</span>
				</div>
				<a class="fit-contact-card" href="https://www.facebook.com/fithaircarevietnam" target="_blank" rel="noopener">
					<span class="fit-eyebrow">Nhắn tin trực tiếp</span>
					<h2>Facebook FIT Haircare Việt Nam</h2>
					<p>Tư vấn chọn sản phẩm, hướng dẫn cách dùng và hỗ trợ đơn hàng qua tin nhắn.</p>
					<span class="fit-contact-card__go">Mở Facebook <?php echo fit_icon( 'arrow' ); ?></span>
				</a>
				<a class="fit-contact-card" href="https://www.instagram.com/fithaircare.vn" target="_blank" rel="noopener">
					<span class="fit-eyebrow">Theo dõi FIT</span>
					<h2>@fithaircare.vn trên Instagram</h2>
					<p>Hình ảnh sản phẩm, câu chuyện thương hiệu và cập nhật mới nhất từ FIT.</p>
					<span class="fit-contact-card__go">Mở Instagram <?php echo fit_icon( 'arrow' ); ?></span>
				</a>
			</div>

			<a class="fit-contact-order" href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">
				<span>
					<span class="fit-eyebrow">Đã có đơn hàng</span>
					<h2>Tra cứu đơn hàng</h2>
					<p>Nhập mã đơn để xem trạng thái xử lý và giao hàng của bạn.</p>
				</span>
				<span class="fit-contact-card__go">Tra cứu ngay <?php echo fit_icon( 'arrow' ); ?></span>
			</a>

			<p class="fit-contact-business"><strong>Thông tin doanh nghiệp:</strong> Trụ sở: 90/5 Yên Thế, phường Tân Sơn Hòa, TPHCM &nbsp;|&nbsp; MST: 0315755766</p>

			<div class="fit-entry-content fit-contact__content">
				<?php the_content(); ?>
				<?php wp_link_pages( array( 'before' => '<nav class="fit-page-links" aria-label="' . esc_attr__( 'Trang', 'fit-haircare' ) . '">', 'after' => '</nav>' ) ); ?>
			</div>

			<section class="fit-contact-cta" aria-label="Chọn sản phẩm FIT">
				<h2>Chưa chọn được phiên bản?</h2>
				<p>Xem hướng dẫn chọn sản phẩm hoặc so sánh hai hương Gừng và Trầm trước khi đặt hàng.</p>
				<div class="fit-contact-cta__actions">
					<a class="fit-button fit-button--light" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
					<a class="fit-button fit-button--contact-outline" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh Gừng &amp; Trầm <?php echo fit_icon( 'arrow' ); ?></a>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
