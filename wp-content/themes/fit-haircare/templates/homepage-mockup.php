<?php
/** Homepage rebuilt to mockup (2026-12-19). Clean custom template. */
get_header();
$img = static function ( $file ) {
	return function_exists( 'fit_asset_url' ) ? fit_asset_url( 'images/' . $file ) : get_template_directory_uri() . '/assets/images/' . $file;
};
$keep_url = function_exists( 'fit_group_product_url' ) ? fit_group_product_url( 'keep-thick' ) : home_url( '/cua-hang/' );
$shop_url = function_exists( 'fit_shop_url' ) ? fit_shop_url() : home_url( '/cua-hang/' );
$cards = array(
	array( 'serum', '', 'FIT Phyto Boost', 'Serum sức khỏe tóc & da đầu, dùng sáng và tối.', 'card-serum.webp' ),
	array( 'keep-thick', '', 'FIT Keep-Thick', 'Serum chuyên sâu cho tóc thưa, rụng.', 'ritual-serum.webp' ),
	array( 'shampoo', 'ginger', 'FIT Active Shampoo Ginger', 'Dầu gội hoạt tính ngăn rụng, chiết xuất gừng già.', 'card-shampoo-ginger.webp' ),
	array( 'conditioner', 'ginger', 'FIT Active Conditioner Ginger', 'Dầu xả hoạt tính dày tóc, chiết xuất gừng già.', 'card-art-ginger.webp' ),
);
?>
<main class="fhm">
	<section class="fhm-hero" style="background-image:url('<?php echo esc_url( $img( 'hero-campaign-product.webp' ) ); ?>')">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow fhm-eyebrow--gold">FIT Haircare Vietnam</p>
			<h1>Chăm sóc tóc<br>từ gốc</h1>
			<p class="fhm-hero__lead">Giải pháp chăm sóc tóc nam dựa trên khoa học, giúp tóc dày khỏe hơn, giảm rụng và duy trì phong độ dài lâu.</p>
			<div class="fhm-actions">
				<a class="fhm-btn fhm-btn--gold" href="<?php echo esc_url( $keep_url ); ?>">Khám phá Keep-Thick →</a>
				<a class="fhm-btn fhm-btn--ghost" href="<?php echo esc_url( $shop_url ); ?>">Xem sản phẩm</a>
			</div>
		</div>
	</section>

	<section class="fhm-section">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow">Chọn giải pháp theo vấn đề của bạn</p>
			<h2>Bạn đang gặp vấn đề gì với tóc?</h2>
			<p class="fhm-lead">Giải pháp chuyên biệt cho những mối quan tâm phổ biến của nam giới.</p>
			<div class="fhm-concern">
				<a class="fhm-concern__card" href="#lieu-trinh" style="background-image:url('<?php echo esc_url( $img( 'quiz-hairline.webp' ) ); ?>')">
					<span><strong>Tóc rụng,<br>thưa dần</strong><small>Tìm hiểu quy trình chăm sóc da đầu đều đặn và bước dưỡng phù hợp với tình trạng tóc của bạn.</small><em>Làm trắc nghiệm gợi ý →</em></span>
				</a>
				<a class="fhm-concern__card" href="<?php echo esc_url( $shop_url ); ?>" style="background-image:url('<?php echo esc_url( $img( 'journal-textures.webp' ) ); ?>')">
					<span><strong>Tóc mỏng,<br>thiếu độ dày</strong><small>Chọn đúng bước gội, xả và dưỡng để tóc trông đầy đặn và dễ tạo kiểu hơn mỗi ngày.</small><em>Xem sản phẩm →</em></span>
				</a>
				<a class="fhm-concern__card" href="<?php echo esc_url( home_url( '/khoa-hoc/' ) ); ?>" style="background-image:url('<?php echo esc_url( $img( 'follicle-light.webp' ) ); ?>')">
					<span><strong>Da đầu dầu,<br>dễ bết</strong><small>Ưu tiên bước làm sạch đều đặn, đúng tần suất và theo hướng dẫn sử dụng trên nhãn.</small><em>Đọc kiến thức chăm sóc →</em></span>
				</a>
			</div>
			<p class="fhm-note">Gợi ý dựa trên nhu cầu tự mô tả, chỉ mang tính tham khảo cho thói quen chăm sóc tóc hằng ngày và không thay thế tư vấn y tế.</p>
		</div>
	</section>

	<section class="fhm-section fhm-section--ivory">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow">Sản phẩm nổi bật</p>
			<h2>Bộ giải pháp chăm sóc tóc toàn diện cho nam</h2>
			<p class="fhm-lead">Serum Phyto Boost, dầu gội và dầu xả Active hương Gừng hoặc Trầm Hương, dung tích 250 ml — chọn từng bước hoặc theo bộ. Giá và tình trạng hàng luôn cập nhật trực tiếp từ cửa hàng.</p>
			<div class="fhm-products">
				<?php foreach ( $cards as $card ) :
					$product = false;
					if ( $card[1] && function_exists( 'fit_contract_variant' ) ) {
						$product = fit_contract_variant( $card[0], $card[1] );
					} elseif ( function_exists( 'fit_catalog_product' ) ) {
						$product = fit_catalog_product( $card[0] );
					}
					$url   = $product ? get_permalink( $product->get_id() ) : $shop_url;
					$price = $product ? $product->get_price_html() : '';
					$pimg  = $product ? wp_get_attachment_image_url( $product->get_image_id(), 'large' ) : '';
					if ( ! $pimg ) { $pimg = $img( $card[4] ); }
					?>
					<article class="fhm-product">
						<a class="fhm-product__media" href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $pimg ); ?>" alt="<?php echo esc_attr( $card[2] ); ?>" loading="lazy"></a>
						<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $card[2] ); ?> 250ml</a></h3>
						<p><?php echo esc_html( $card[3] ); ?></p>
						<div class="fhm-product__price"><?php echo wp_kses_post( $price ); ?></div>
						<?php if ( $product ) : ?>
							<a class="fhm-btn fhm-btn--gold fhm-btn--sm add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" rel="nofollow">Thêm vào giỏ</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fhm-science" style="background-image:linear-gradient(90deg,rgba(6,30,25,.97) 0%,rgba(6,30,25,.88) 52%,rgba(6,30,25,.55) 100%),url('<?php echo esc_url( $img( 'follicle-science.webp' ) ); ?>')">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow fhm-eyebrow--gold">Khoa học của FIT</p>
			<h2>Hiệu quả dựa trên<br>nền tảng khoa học</h2>
			<p class="fhm-lead fhm-lead--light">Tìm hiểu chu kỳ phát triển của tóc, vai trò của da đầu và cách xây dựng thói quen chăm sóc đều đặn dựa trên thông tin sản phẩm đã công bố.</p>
			<div class="fhm-science__points">
				<div><h3>PhytoSpherix® từ ngô ngọt</h3><p>Thành phần glycogen trong serum Phyto Boost. Nghiên cứu về thành phần ở nồng độ 0,5% ghi nhận mật độ tóc tăng 3% sau 45 ngày và 6% sau 90 ngày; kết quả nghiên cứu thành phần, không phải cam kết cho từng người.</p></div>
				<div><h3>Seveov™ từ maca</h3><p>Có trong Active Shampoo và Active Conditioner. Thử nghiệm phòng thí nghiệm 8 ngày ghi nhận các chỉ số tăng sinh tế bào củ tóc và bao bảo vệ; bối cảnh phòng thí nghiệm, không đồng nghĩa kết quả sử dụng thực tế.</p></div>
				<div><h3>OXY-FIT-10</h3><p>Phức hợp đặc trưng của FIT, kết hợp caffeine, vitamin B5 và chiết xuất gừng trong các bước chăm sóc hằng ngày. Đối chiếu thành phần đầy đủ trên nhãn.</p></div>
			</div>
			<a class="fhm-btn fhm-btn--gold" href="<?php echo esc_url( home_url( '/khoa-hoc/' ) ); ?>">Tìm hiểu thêm về khoa học →</a>
			<p class="fhm-note fhm-note--light">Hình minh họa giáo dục về nang tóc, không phải bằng chứng hiệu quả của sản phẩm.</p>
		</div>
	</section>

	<section class="fhm-quiz-banner">
		<div class="fhm-wrap fhm-quiz-banner__grid">
			<div>
				<p class="fhm-eyebrow">Bài trắc nghiệm tóc</p>
				<h2>Tìm giải pháp phù hợp<br>cho mái tóc của bạn</h2>
				<p class="fhm-lead">Chỉ 2 phút để hiểu rõ tình trạng tóc và nhận gợi ý liệu trình cá nhân hóa từ FIT.</p>
				<a class="fhm-btn fhm-btn--gold" href="#lieu-trinh">Làm bài trắc nghiệm ngay →</a>
			</div>
			<img src="<?php echo esc_url( $img( 'about-ritual-20261217.webp' ) ); ?>" alt="Nam giới chăm sóc tóc" loading="lazy">
		</div>
	</section>

	<section class="fhm-quiz" id="lieu-trinh">
		<div class="fhm-wrap">
			<?php echo do_blocks( '<!-- wp:fit/hair-quiz /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</section>

	<section class="fhm-section">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow">Kiến thức &amp; câu chuyện</p>
			<h2>Cập nhật mới nhất từ FIT</h2>
			<p class="fhm-lead">Kiến thức khoa học, hướng dẫn chăm sóc và những câu chuyện truyền cảm hứng về phong cách sống của người đàn ông hiện đại.</p>
			<div class="fhm-articles">
				<?php
				$posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
				$fallbacks = array( 'follicle-light.webp', 'journal-textures.webp', 'journal-pair.webp' );
				foreach ( $posts as $i => $post ) :
					$thumb = get_the_post_thumbnail_url( $post, 'large' );
					if ( ! $thumb || 0 === $i ) { $thumb = $img( $fallbacks[ $i % 3 ] ); }
					$cats = get_the_category( $post->ID );
					$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
					$mins = max( 1, (int) ceil( $words / 200 ) );
					?>
					<article class="fhm-article">
						<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy"></a>
						<p class="fhm-article__cat"><?php echo esc_html( $cats ? $cats[0]->name : 'Kiến thức' ); ?></p>
						<h3><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
						<p class="fhm-article__meta"><?php echo esc_html( get_the_date( 'd.m.Y', $post ) ); ?> · <?php echo esc_html( $mins ); ?> phút đọc →</p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fhm-trust">
		<div class="fhm-wrap fhm-trust__grid">
			<div><strong>Sản xuất tại Anh</strong><span>Theo catalogue FIT Haircare 2027; phân phối tại Việt Nam bởi Genstone Beauty.</span></div>
			<div><strong>Không SLS, không paraben</strong><span>Thông tin công thức theo catalogue 2027; luôn đối chiếu thành phần trên nhãn sản phẩm.</span></div>
			<div><strong>Giá từ cửa hàng</strong><span>Giá, khuyến mãi và tồn kho hiển thị trực tiếp từ dữ liệu cửa hàng.</span></div>
			<div><strong>Tư vấn chọn sản phẩm</strong><span>Chưa chắc bước nào phù hợp? Nhắn FIT để được đối chiếu trước khi chọn.</span></div>
		</div>
	</section>
</main>
<?php
get_footer();
