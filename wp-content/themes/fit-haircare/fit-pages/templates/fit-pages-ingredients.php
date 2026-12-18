<?php
/**
 * Template Name: FIT Pages — Thành phần
 * Ingredients page (/thanh-phan/). Structured copy is carried over verbatim
 * from page-thanh-phan.php — how to read each label, per-step notes, scents,
 * usage warnings and FAQ. No concentrations or results are stated beyond
 * that page. The editor body, when present, renders below as before.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();
?>
<main id="main-content" class="fit-main fit-edition fit-ingredients-page fit-pages">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="fp-hero" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fit-container fp-hero__inner">
				<div>
					<?php fit_breadcrumbs( array( array( get_the_title(), null ) ) ); ?>
					<p class="fit-eyebrow">Thành phần &amp; nhãn sản phẩm</p>
					<h1><?php the_title(); ?></h1>
					<p class="fp-hero__lead">Mỗi chai FIT đều có danh sách thành phần riêng trên nhãn. Trang này giúp anh/chị đọc đúng nhãn, tìm đúng thành phần đang quan tâm và đối chiếu trước khi chọn mua — thay vì suy ra công thức từ tên hương hay hình ảnh quảng cáo.</p>
				</div>
				<figure class="fp-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/journal-textures.webp' ) ); ?>" alt="Kết cấu gel dầu gội, kem xả và serum FIT trên nền đá" fetchpriority="high" decoding="async">
				</figure>
			</div>
		</section>
		<article <?php post_class( 'fit-container' ); ?>>

			<p class="fit-ingr-hero-caption" style="color:var(--fp-muted);font-size:var(--fit-fs-sm);max-width:68ch;margin:var(--fit-space-5) 0 0">Ba kết cấu trong một quy trình: dầu gội Active Shampoo, dầu xả Active Conditioner và serum Phyto Boost — mỗi chai đọc nhãn riêng.</p>

			<section class="fit-ingr-section" aria-labelledby="fit-ingr-steps-title">
				<h2 id="fit-ingr-steps-title">Đọc nhãn theo ba bước</h2>
				<ol class="fit-ingr-steps">
					<li>
						<h3>Mặt trước: tên, dòng hương, dung tích</h3>
						<p>Đọc đúng tên sản phẩm và phiên bản: “Active Shampoo” là dầu gội, “Active Conditioner” là dầu xả, “Phyto Boost” là serum. Hai chai cùng ghi Ginger vẫn là hai bước dùng khác nhau; cả bộ FIT đều 250&nbsp;ml/chai.</p>
					</li>
					<li>
						<h3>Mục Ingredients: tìm đúng cách viết</h3>
						<p>Tìm mục “Ingredients” hoặc “Thành phần” và đúng tên chất bạn đang hỏi (ví dụ: Panthenol, Caffeine). Tên mùi Ginger hay Oudwood không thay bảng INCI và không cho biết nồng độ của từng thành phần.</p>
					</li>
					<li>
						<h3>Hướng dẫn và lưu ý của đúng chai đó</h3>
						<p>Mỗi chai có cách dùng và lưu ý riêng. Khi dùng theo bộ, không áp hướng dẫn của dầu gội hay dầu xả cho serum — và ghi đủ tên trên nhãn khi nhờ FIT đối chiếu giúp.</p>
					</li>
				</ol>
			</section>

			<section class="fit-ingr-section" aria-labelledby="fit-ingr-lines-title">
				<h2 id="fit-ingr-lines-title">Điểm thành phần theo từng bước chăm sóc</h2>
				<div class="fit-ingr-lines">
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-shampoo.webp' ) ); ?>" alt="Chai dầu gội FIT Active Shampoo" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 1 · Gội — Active Shampoo</h3>
							<p>Trong công thức Active Shampoo Ginger, FIT giới thiệu <strong>gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca</strong>. Khi chọn chai, hãy tìm đúng các tên này trong danh sách Ingredients trên nhãn thay vì chỉ dựa vào tên hương.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'shampoo' ) ); ?>">Xem Active Shampoo <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-conditioner.webp' ) ); ?>" alt="Chai dầu xả FIT Active Conditioner" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 2 · Xả — Active Conditioner</h3>
							<p>Dầu xả dùng sau bước gội và có danh sách thành phần riêng trên từng chai. Hãy đối chiếu INCI của đúng chai conditioner bạn chọn (Ginger hoặc Oudwood) — đừng dùng danh sách của dầu gội để suy ra thành phần của dầu xả.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'conditioner' ) ); ?>">Xem Active Conditioner <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
					<article class="fit-ingr-line">
						<figure><img src="<?php echo esc_url( fit_asset_url( 'images/product-serum.webp' ) ); ?>" alt="Chai serum FIT Phyto Boost" loading="lazy" decoding="async"></figure>
						<div>
							<h3>Bước 3 · Dưỡng — Serum Phyto Boost</h3>
							<p>Serum là bước dưỡng sau gội và xả, với hướng dẫn dùng riêng trên chai. Đọc kỹ cách dùng, lưu ý và danh sách thành phần của Phyto Boost thay vì áp dụng hướng dẫn của hai chai còn lại trong bộ.</p>
							<p><a class="fit-text-link" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">Xem Serum Phyto Boost <?php echo fit_icon( 'arrow' ); ?></a></p>
						</div>
					</article>
				</div>
			</section>

			<section class="fit-ingr-section" aria-labelledby="fit-ingr-scent-title">
				<h2 id="fit-ingr-scent-title">Gừng và Trầm: khác hương, cùng quy trình</h2>
				<p>Ginger và Oudwood là hai phiên bản hương của cùng một quy trình gội — xả — dưỡng. Tên hương cho biết mùi bạn sẽ ngửi thấy, không thay cho bảng INCI; hãy đọc thành phần trên đúng chai của từng phiên bản.</p>
				<div class="fit-ingr-scents">
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-ginger.webp' ) ); ?>" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi" loading="lazy" decoding="async">
						<figcaption><strong>Ginger — Gừng</strong><span>Cay ấm, tươi mới</span></figcaption>
					</figure>
					<figure>
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-oudwood.webp' ) ); ?>" alt="Bộ gội xả FIT hương Trầm và gỗ trầm" loading="lazy" decoding="async">
						<figcaption><strong>Oudwood — Trầm</strong><span>Gỗ trầm lắng, thư thái</span></figcaption>
					</figure>
				</div>
				<p><a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh Gừng và Trầm <?php echo fit_icon( 'arrow' ); ?></a></p>
			</section>

			<section class="fit-ingr-section" aria-labelledby="fit-ingr-notes-title">
				<h2 id="fit-ingr-notes-title">Lưu ý khi sử dụng và bảo quản</h2>
				<ul class="fit-ingr-notes">
					<li><strong>Đọc nhãn trước mỗi lần dùng</strong> — đặc biệt khi chuyển sang phiên bản hương khác hoặc chai mới.</li>
					<li><strong>Tránh tiếp xúc trực tiếp với mắt</strong>; nếu sản phẩm dính vào mắt, rửa kỹ bằng nước sạch.</li>
					<li><strong>Ngừng dùng và hỏi FIT</strong> nếu xuất hiện kích ứng, ngứa rát bất thường khi sử dụng.</li>
					<li><strong>Để xa tầm tay trẻ em</strong>, bảo quản nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp.</li>
					<li><strong>Đối chiếu phiên bản và dung tích</strong> nếu thông tin trên web khác với chai thực tế trước khi chọn mua.</li>
				</ul>
			</section>

			<section class="fit-ingr-section" aria-labelledby="fit-ingr-faq-title">
				<h2 id="fit-ingr-faq-title">Câu hỏi thường gặp</h2>
				<div class="fit-accordion">
					<details>
						<summary>INCI là gì? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>INCI là cách liệt kê thành phần bằng tên khoa học quốc tế trên nhãn mỹ phẩm. Tìm đúng tên viết trong INCI (ví dụ Panthenol, Caffeine) thay vì tìm theo tên gọi thông thường hay tên hương.</p>
					</details>
					<details>
						<summary>Thứ tự thành phần trên nhãn nói lên điều gì? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Thành phần thường được liệt kê theo thứ tự giảm dần về hàm lượng trong công thức. Thứ tự giúp so sánh tương đối giữa các chất trong cùng một chai, nhưng không cho biết con số nồng độ chính xác.</p>
					</details>
					<details>
						<summary>Thấy Panthenol hay Caffeine trên nhãn có nghĩa là nồng độ bao nhiêu? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Việc một chất có mặt trong danh sách không cho biết nồng độ hay một kết quả cụ thể. FIT không công bố nồng độ từng thành phần trên website — hãy đối chiếu danh sách trên đúng chai bạn chọn.</p>
					</details>
					<details>
						<summary>Công thức có thể thay đổi giữa các phiên bản không? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Nhà sản xuất có thể điều chỉnh công thức theo từng phiên bản. Nếu thông tin trên website và chai thực tế khác nhau, hãy đối chiếu lại tên, phiên bản, dung tích và hỏi FIT trước khi chọn mua.</p>
					</details>
					<details>
						<summary>Tôi nhạy cảm với hương liệu thì cần đọc kỹ phần nào? <span class="fit-ingr-plus" aria-hidden="true">+</span></summary>
						<p>Đọc toàn bộ danh sách Ingredients và mục lưu ý trên đúng chai, chọn phiên bản hương phù hợp và ngừng dùng nếu xuất hiện kích ứng. Khi cần tư vấn thêm, gửi ảnh mặt sau chai cho FIT qua Zalo để được đối chiếu giúp.</p>
					</details>
				</div>
			</section>

			<p class="fit-ingr-disclaimer">Thông tin trên trang này chỉ để tham khảo cách đọc nhãn. Danh sách thành phần, hướng dẫn dùng và lưu ý in trên chai tại thời điểm mua là thông tin chuẩn cuối cùng.</p>

			<?php if ( trim( (string) get_the_content() ) ) : ?>
				<div class="fe-story fe-story--contact">
					<aside class="fe-aside"><nav aria-label="Mục lục"></nav></aside>
					<div class="fe-text fit-prose"><?php the_content(); ?></div>
				</div>
			<?php endif; ?>
		</article>
		<?php get_template_part( 'template-parts/help-band' ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
