<?php
/**
 * Template Name: FIT Pages — Liên hệ
 * Contact page (/lien-he/). Channel facts read from fit_contact_details()
 * (the same source as page-lien-he.php); the editor body stays below.
 * There is intentionally no form: FIT tư vấn qua điện thoại/Zalo/Facebook,
 * exactly as the live page works today.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
$fp_contact = fit_contact_details();
?>
<main id="main-content" class="fit-main fit-edition fit-contact-page fit-pages">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fit-container fp-hero__inner fp-hero__inner--solo">
				<div>
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<p class="fit-eyebrow">Hỗ trợ khách hàng</p>
					<h1><?php the_title(); ?></h1>
					<p class="fp-hero__lead">Cần tư vấn chọn sản phẩm, hỏi cách dùng hay hỗ trợ một đơn hàng — liên hệ FIT qua một trong các kênh dưới đây.</p>
				</div>
			</div>
		</section>
		<article <?php post_class( 'fit-container' ); ?>>
			<div class="fit-contact-grid">
				<div class="fit-contact-cards">
					<section class="fit-contact-card fit-contact-card--primary">
						<p class="fit-contact-card__label"><?php echo fit_icon( 'phone' ); ?> Điện thoại &amp; Zalo</p>
						<p class="fit-contact-card__value"><a href="<?php echo esc_url( $fp_contact['phone_href'] ); ?>"><?php echo esc_html( $fp_contact['phone'] ); ?></a></p>
						<div class="fit-contact-card__actions">
							<a class="fit-button" href="<?php echo esc_url( $fp_contact['phone_href'] ); ?>">Gọi ngay</a>
							<a class="fit-button fit-button--outline" href="<?php echo esc_url( $fp_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn Zalo</a>
						</div>
					</section>
					<a class="fit-contact-card fit-contact-card--link" href="<?php echo esc_url( $fp_contact['facebook'] ); ?>" target="_blank" rel="noopener">
						<p class="fit-contact-card__label"><?php echo fit_icon( 'facebook' ); ?> Facebook</p>
						<p class="fit-contact-card__value"><?php echo esc_html( $fp_contact['facebook_name'] ); ?></p>
						<p class="fit-contact-card__text">Tư vấn chọn sản phẩm, cách dùng và đơn hàng qua tin nhắn</p>
						<span class="fit-contact-card__arrow"><?php echo fit_icon( 'arrow' ); ?></span>
					</a>
					<a class="fit-contact-card fit-contact-card--link" href="<?php echo esc_url( $fp_contact['instagram'] ); ?>" target="_blank" rel="noopener">
						<p class="fit-contact-card__label"><?php echo fit_icon( 'instagram' ); ?> Instagram</p>
						<p class="fit-contact-card__value"><?php echo esc_html( $fp_contact['instagram_name'] ); ?></p>
						<p class="fit-contact-card__text">Hình ảnh sản phẩm và cập nhật mới nhất từ FIT</p>
						<span class="fit-contact-card__arrow"><?php echo fit_icon( 'arrow' ); ?></span>
					</a>
				</div>
				<div class="fit-contact-side">
					<figure class="fit-contact-figure">
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-ginger.webp' ) ); ?>" alt="Dầu gội FIT Active Shampoo hương Gừng đặt trên đá cùng củ gừng tươi" loading="lazy" decoding="async">
						<figcaption><?php echo fit_icon( 'pin' ); ?><span>Trụ sở: <?php echo esc_html( $fp_contact['address'] ); ?><br>MST: <?php echo esc_html( $fp_contact['tax_id'] ); ?></span></figcaption>
					</figure>
					<a class="fit-contact-order" href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">
						<span><strong>Đã có đơn hàng?</strong> Tra cứu trạng thái xử lý và giao hàng bằng mã đơn của bạn.</span>
						<span class="fit-text-link">Tra cứu ngay <?php echo fit_icon( 'arrow' ); ?></span>
					</a>
				</div>
			</div>

			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="fe-story fe-story--contact">
					<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
					<div class="fe-text fit-prose"><?php the_content(); ?></div>
				</div>
			<?php endif; ?>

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
