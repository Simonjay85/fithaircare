<?php
/** Homepage rebuilt to mockup (2026-12-19). Clean custom template. */
get_header();
$img = static function ( $file ) {
	return function_exists( 'fit_asset_url' ) ? fit_asset_url( 'images/' . $file ) : get_template_directory_uri() . '/assets/images/' . $file;
};
$keep_url = function_exists( 'fit_group_product_url' ) ? fit_group_product_url( 'keep-thick' ) : home_url( '/cua-hang/' );
$shop_url = function_exists( 'fit_shop_url' ) ? fit_shop_url() : home_url( '/cua-hang/' );
$cards = array(
	array( 'serum', '', 'Phyto Boost', 'Serum sức khỏe tóc & da đầu, dùng sáng và tối.', 'campaign/phyto.webp' ),
	array( 'keep-thick', '', 'Keep-Thick', 'Serum chuyên sâu cho tóc thưa, rụng.', 'campaign/keep.webp' ),
	array( 'shampoo', 'ginger', 'Active Shampoo', 'Dầu gội hoạt tính ngăn rụng, chiết xuất gừng già.', 'campaign/shampoo.webp' ),
	array( 'conditioner', 'ginger', 'Active Conditioner', 'Dầu xả hoạt tính dày tóc, chiết xuất gừng già.', 'campaign/conditioner.webp' ),
);
?>
<main class="fhm" id="main-content">
	<section class="fhm-hero">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow fhm-eyebrow--gold">FIT Haircare Vietnam</p>
			<h1>Chăm sóc tóc<br>từ gốc</h1>
			<p class="fhm-hero__lead">Giải pháp chăm sóc tóc nam dựa trên khoa học, giúp tóc dày khỏe hơn, giảm rụng và duy trì phong độ dài lâu.</p>
			<div class="fhm-actions">
				<a class="fhm-btn fhm-btn--gold" href="<?php echo esc_url( $keep_url ); ?>">Khám phá Keep-Thick →</a>
			</div>
		</div>
	</section>

	<section class="fhm-section">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow">Chọn giải pháp theo vấn đề của bạn</p>
			<h2>Bạn đang gặp vấn đề gì với tóc?</h2>
			<p class="fhm-lead">Giải pháp chuyên biệt cho những mối quan tâm phổ biến của nam giới.</p>
			<div class="fhm-concern">
				<a class="fhm-concern__card" href="#lieu-trinh">
					<span><strong>Tóc rụng,<br>thưa dần</strong><small>Chăm sóc chân tóc và da đầu mỗi ngày →</small></span>
				</a>
				<a class="fhm-concern__card" href="<?php echo esc_url( $shop_url ); ?>">
					<span><strong>Tóc mỏng,<br>thiếu độ dày</strong><small>Chọn sản phẩm giúp tóc trông dày hơn →</small></span>
				</a>
				<a class="fhm-concern__card" href="<?php echo esc_url( home_url( '/khoa-hoc/' ) ); ?>">
					<span><strong>Da đầu dầu,<br>dễ bết</strong><small>Làm sạch dầu thừa trên da đầu →</small></span>
				</a>
			</div>
		</div>
	</section>

	<section id="quy-trinh" class="fhm-section fhm-section--ivory">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow">Sản phẩm nổi bật</p>
			<h2>Bộ giải pháp chăm sóc tóc toàn diện cho nam</h2>
			<p class="fhm-lead">Từ làm sạch, nuôi dưỡng đến chăm sóc da đầu nam giới.</p>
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
					$pimg = $img( $card[4] );
					?>
					<article class="fhm-product">
						<a class="fhm-product__media" href="<?php echo esc_url( $url ); ?>"><img src="<?php echo esc_url( $pimg ); ?>" alt="<?php echo esc_attr( $card[2] ); ?>" loading="lazy"></a>
						<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $card[2] ); ?></a></h3>
						<p><?php echo esc_html( $card[3] ); ?></p>
						<div class="fhm-product__price"><?php echo wp_kses_post( $price ); ?></div>
						<?php if ( $product && $product->is_type( 'simple' ) && $product->is_in_stock() && $product->is_purchasable() ) : ?>
							<a class="fhm-btn fhm-btn--gold fhm-btn--sm add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" rel="nofollow">Thêm vào giỏ</a>
						<?php else : ?>
							<a class="fhm-btn" href="<?php echo esc_url( $url ); ?>">Xem sản phẩm</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fhm-science">
		<div class="fhm-wrap">
			<p class="fhm-eyebrow fhm-eyebrow--gold">Khoa học của FIT</p>
			<h2>Hiệu quả dựa trên<br>nền tảng khoa học</h2>
			<p class="fhm-lead fhm-lead--light">Tìm hiểu các hoạt chất trong công thức FIT và cách kết hợp từng bước gội, xả, dưỡng theo nhu cầu của tóc và da đầu.</p>
			<div class="fhm-science__points">
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M8 2h8M9 2v8L2 21h20L15 10V2M6 15h12M10 18h2"/></svg><span>Hoạt chất <br>trong công thức</span></div>
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M1 7l11-5 11 5-11 5zM1 12l11 5 11-5M1 17l11 5 11-5"/></svg><span>Ba bước <br>chăm sóc tóc</span></div>
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M13 2Q7 11 8 17a4 4 0 0 0 8 0Q12 9 13 2ZM1 13h5M18 13h5"/></svg><span>Chu kỳ phát triển <br>của tóc</span></div>
			</div>
			<a class="fhm-btn fhm-btn--gold" href="<?php echo esc_url( home_url( '/khoa-hoc/' ) ); ?>">Tìm hiểu thêm về khoa học →</a>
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
		</div>
	</section>

	<section class="fhm-quiz" id="lieu-trinh" tabindex="-1">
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
				$covers = array(
					'cach-so-sanh-gia-mua-le-va-gia-bo-fit' => 'duo',
					'co-gi-trong-bo-ba-fit-haircare' => 'trio',
					'gung-hay-tram-cho-lan-goi-dau-ngay' => 'ginger',
				);
				foreach ( $posts as $post ) :
					$cover = $covers[ $post->post_name ] ?? '';
					$thumb = $cover ? $img( 'campaign/' . $cover . '.webp' ) : get_the_post_thumbnail_url( $post, 'large' );
					if ( ! $thumb ) { $thumb = $img( 'journal-pair.webp' ); }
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
							<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M3 5L12 2l9 3v7q0 7-9 10-9-3-9-10z"/></svg><span>Sản xuất<br>tại Anh</span></div>
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M5 22Q5 2 22 3Q22 20 6 17L18 7M6 15Q1 13 1 5L8 9"/></svg><span>Không SLS,<br>không paraben</span></div>
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M1 5h13v12H8M4 17H1M14 8h5l4 5v4h-2M14 17h3M4 18a2 2 0 1 0 4 0a2 2 0 1 0-4 0M17 18a2 2 0 1 0 4 0a2 2 0 1 0-4 0"/></svg><span>Giao hàng<br>toàn quốc</span></div>
				<div><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"><path d="M3 14V11a9 9 0 0 1 18 0v6q0 5-9 5M2 12h4v6H2zM18 12h4v6h-4z"/></svg><span>Tư vấn chọn<br>sản phẩm</span></div>
		</div>
	</section>
</main>
<?php
get_footer();
