<?php
/** FIT Haircare storefront homepage. */

get_header();
$fit_groups  = fit_catalog_groups();
$fit_contact = fit_contact_details();
$fit_singles = array();
$fit_combos  = array();
foreach ( $fit_groups as $fit_key => $fit_group ) {
	if ( empty( $fit_group['product'] ) ) {
		continue;
	}
	if ( 'combo' === $fit_group['filter'] ) {
		$fit_combos[ $fit_key ] = $fit_group['product'];
	} else {
		$fit_singles[ $fit_key ] = $fit_group['product'];
	}
}
$fit_hero_slides = array(
	array(
		'kicker' => 'BỘ SƯU TẬP FIT HAIRCARE',
		'title'  => 'Chăm sóc tóc',
		'line'   => 'cùng FIT Haircare',
		'body'   => 'Thương hiệu Anh Quốc với ba bước: dầu gội, dầu xả và serum Keep-Thick. Chọn từng chai hoặc bộ sản phẩm theo thói quen của bạn.',
		'action' => 'Khám phá bộ ba',
		'url'    => fit_group_product_url( 'trio' ),
		'scene'  => 'tide.webp',
		'tab'    => 'Bộ ba',
	),
	array(
		'kicker' => 'ACTIVE SHAMPOO',
		'title'  => 'Hương Gừng',
		'line'   => 'tươi ấm',
		'body'   => 'Khám phá lựa chọn Gừng của dòng Active Shampoo.',
		'action' => 'Chọn Gừng',
		'url'    => fit_group_product_url( 'shampoo', 'ginger' ),
		'scene'  => 'duet-ginger.webp',
		'tab'    => 'Gừng',
	),
	array(
		'kicker' => 'ACTIVE SHAMPOO',
		'title'  => 'Hương Trầm',
		'line'   => 'ấm sâu',
		'body'   => 'Khám phá lựa chọn Trầm của dòng Active Shampoo.',
		'action' => 'Chọn Trầm',
		'url'    => fit_group_product_url( 'shampoo', 'oudwood' ),
		'scene'  => 'duet-oudwood.webp',
		'tab'    => 'Trầm',
	),
);
$fit_first_slide = $fit_hero_slides[0];
$fit_faq = array(
	array( 'Chọn Gừng hay Trầm ở đâu?', 'Hai lựa chọn hương thuộc dòng Active Shampoo. Mở trang dầu gội để xem từng phiên bản, giá và tình trạng hàng do cửa hàng cập nhật.' ),
	array( 'Nên chọn sản phẩm riêng hay theo bộ?', 'Bạn có thể chọn dầu gội, dầu xả, serum Keep-Thick hoặc xem các bộ sản phẩm. Thông tin giá và lựa chọn phiên bản hiển thị theo sản phẩm trong cửa hàng.' ),
	array( 'Bộ đôi và bộ ba gồm những gì?', 'Bộ đôi có gội và xả. Bộ ba thêm serum Keep-Thick. Chỉ chọn theo bộ khi bạn thực sự định dùng các món đi kèm.' ),
	array( '250 ml là dung tích của cả bộ?', 'Không. 250 ml là dung tích từng chai, không phải cả bộ. Đối chiếu quy cách trên trang sản phẩm và trên nhãn khi đặt mua.' ),
	array( 'Tôi đặt hàng và thanh toán thế nào?', 'Thêm sản phẩm vào giỏ hàng để xem tổng tiền hàng, sau đó tiếp tục đến trang thanh toán của cửa hàng.' ),
);
?>
<main id="main-content" class="fit-main fit-main--home">
	<section class="fit-hero" aria-label="Bộ sưu tập FIT Haircare" data-fit-hero>
		<div class="fit-hero__scenes" aria-hidden="true">
			<?php foreach ( $fit_hero_slides as $fit_index => $fit_slide ) : ?>
				<img class="fit-hero__scene<?php echo 0 === $fit_index ? ' is-active' : ''; ?>" data-fit-hero-scene src="<?php echo esc_url( fit_asset_url( 'images/' . $fit_slide['scene'] ) ); ?>" alt="" <?php echo 0 === $fit_index ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
			<?php endforeach; ?>
		</div>
		<div class="fit-hero__veil" aria-hidden="true"></div>
		<div class="fit-container fit-hero__inner">
			<div class="fit-hero__content" data-fit-hero-content>
				<p class="fit-eyebrow fit-eyebrow--light" data-fit-hero-kicker><?php echo esc_html( $fit_first_slide['kicker'] ); ?></p>
				<h1><span data-fit-hero-title><?php echo esc_html( $fit_first_slide['title'] ); ?></span> <em data-fit-hero-line><?php echo esc_html( $fit_first_slide['line'] ); ?></em></h1>
				<p class="fit-hero__description" data-fit-hero-description><?php echo esc_html( $fit_first_slide['body'] ); ?></p>
				<div class="fit-hero__actions">
					<a class="fit-button fit-button--light" data-fit-hero-link href="<?php echo esc_url( $fit_first_slide['url'] ); ?>"><span data-fit-hero-action><?php echo esc_html( $fit_first_slide['action'] ); ?></span> <?php echo fit_icon( 'arrow' ); ?></a>
					<a class="fit-button fit-button--ghost-light" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem cửa hàng</a>
				</div>
			</div>
			<div class="fit-hero__controls">
				<div class="fit-hero__chapters" role="group" aria-label="Chọn nội dung nổi bật">
					<?php foreach ( $fit_hero_slides as $fit_index => $fit_slide ) : ?>
						<button type="button" class="fit-hero__chapter<?php echo 0 === $fit_index ? ' is-active' : ''; ?>" data-fit-hero-tab data-index="<?php echo esc_attr( (string) $fit_index ); ?>" data-kicker="<?php echo esc_attr( $fit_slide['kicker'] ); ?>" data-title="<?php echo esc_attr( $fit_slide['title'] ); ?>" data-line="<?php echo esc_attr( $fit_slide['line'] ); ?>" data-description="<?php echo esc_attr( $fit_slide['body'] ); ?>" data-action="<?php echo esc_attr( $fit_slide['action'] ); ?>" data-url="<?php echo esc_url( $fit_slide['url'] ); ?>" aria-pressed="<?php echo 0 === $fit_index ? 'true' : 'false'; ?>">
							<span>0<?php echo esc_html( (string) ( $fit_index + 1 ) ); ?></span><?php echo esc_html( $fit_slide['tab'] ); ?><i data-fit-hero-progress></i>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="fit-hero__arrows">
					<button type="button" data-fit-hero-prev aria-label="Nội dung trước"><?php echo fit_icon( 'prev' ); ?></button>
					<button type="button" data-fit-hero-toggle aria-label="Tạm dừng trình chiếu" aria-pressed="false"><?php echo fit_icon( 'pause' ); ?></button>
					<button type="button" data-fit-hero-next aria-label="Nội dung tiếp theo"><?php echo fit_icon( 'next' ); ?></button>
				</div>
			</div>
		</div>
	</section>

	<section class="fit-benefits" aria-label="Vì sao chọn FIT Haircare">
		<ul class="fit-container fit-benefits__list">
			<li><a class="fit-benefits__item" href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>"><strong>Thương hiệu Anh Quốc</strong><span>FIT là thương hiệu chăm sóc cá nhân đến từ Anh Quốc.</span><span class="fit-benefits__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span></a></li>
			<li><a class="fit-benefits__item" href="<?php echo esc_url( fit_shop_url() ); ?>"><strong>250 ml mỗi chai</strong><span>Dầu gội, dầu xả và serum cùng dung tích 250 ml.</span><span class="fit-benefits__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span></a></li>
			<li><a class="fit-benefits__item" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>"><strong>Hai hương Gừng · Trầm</strong><span>Dầu gội và dầu xả đều có hai lựa chọn hương.</span><span class="fit-benefits__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span></a></li>
			<li><a class="fit-benefits__item" href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>"><strong>Tư vấn trực tiếp</strong><span>Hỏi FIT qua Zalo hoặc Facebook trước khi chọn.</span><span class="fit-benefits__arrow" aria-hidden="true"><?php echo fit_icon( 'arrow' ); ?></span></a></li>
		</ul>
	</section>

	<section class="fit-section fit-ritual" id="quy-trinh" aria-labelledby="fit-ritual-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Nghi thức chăm sóc tóc</p>
					<h2 id="fit-ritual-title">Ba bước, <em>một bộ FIT</em></h2>
				</div>
				<p>Chọn từng sản phẩm hoặc bắt đầu với bộ sản phẩm phù hợp.</p>
			</header>
			<?php fit_ritual_cards( 'h3' ); ?>
		</div>
	</section>

	<section class="fit-section fit-section--tint fit-compare" id="so-sanh" aria-labelledby="fit-compare-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--center">
				<p class="fit-eyebrow">Active Shampoo</p>
				<h2 id="fit-compare-title">Gừng <em>hay</em> Trầm?</h2>
				<p>Hai lựa chọn hương trong dòng Active Shampoo.</p>
			</header>
			<div class="fit-compare-grid">
				<?php
				$fit_scent_copy = array(
					'ginger'  => array( 'Gừng', 'Ginger', 'aroma-ginger.webp', 'Hương gừng cay nhẹ. Phù hợp nếu bạn thích một mùi hương tươi ấm cho buổi sáng.', 'Dầu gội Active Shampoo hương Gừng bên củ gừng tươi' ),
					'oudwood' => array( 'Trầm', 'Oudwood', 'aroma-oudwood.webp', 'Hương gỗ trầm ấm. Cả hai dòng đều có dầu gội và dầu xả 250 ml.', 'Dầu gội Active Shampoo hương Trầm bên gỗ trầm' ),
				);
				foreach ( $fit_scent_copy as $fit_scent => $fit_copy ) :
					$fit_variant = fit_contract_variant( 'shampoo', $fit_scent );
					$fit_link    = fit_group_product_url( 'shampoo', $fit_scent );
					?>
					<article class="fit-compare-card fit-compare-card--<?php echo esc_attr( $fit_scent ); ?>">
						<a class="fit-compare-card__media" href="<?php echo esc_url( $fit_link ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( fit_asset_url( 'images/' . $fit_copy[2] ) ); ?>" alt="" loading="lazy" decoding="async"></a>
						<div class="fit-compare-card__copy">
							<p class="fit-eyebrow"><?php echo esc_html( $fit_copy[1] ); ?></p>
							<h3><a href="<?php echo esc_url( $fit_link ); ?>"><?php echo esc_html( $fit_copy[0] ); ?></a></h3>
							<p><?php echo esc_html( $fit_copy[3] ); ?></p>
							<div class="fit-compare-card__foot">
								<?php if ( $fit_variant && $fit_variant->get_price_html() ) : ?><span class="fit-price"><?php echo wp_kses_post( $fit_variant->get_price_html() ); ?></span><?php endif; ?>
								<a class="fit-button fit-button--outline fit-button--sm" href="<?php echo esc_url( $fit_link ); ?>">Chọn <?php echo esc_html( $fit_copy[0] ); ?> <?php echo fit_icon( 'arrow' ); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="fit-section-more"><a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh chi tiết hai hương <?php echo fit_icon( 'arrow' ); ?></a></p>
		</div>
	</section>

	<section class="fit-section fit-shop-preview" id="san-pham" aria-labelledby="fit-shop-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Bộ sưu tập</p>
					<h2 id="fit-shop-title">Sản phẩm <em>FIT Haircare</em></h2>
				</div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<?php if ( $fit_singles || $fit_combos ) : ?>
				<?php if ( $fit_singles ) : ?>
					<div class="fit-product-grid" data-fit-product-grid>
						<?php foreach ( $fit_singles as $fit_key => $fit_item ) : ?>
							<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_item, 'group' => $fit_key ) ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $fit_combos ) : ?>
					<div class="fit-combos" id="bo-san-pham">
						<h3 class="fit-subheading">Bộ sản phẩm <span>Gội, xả và serum trong cùng một bộ</span></h3>
						<div class="fit-product-grid fit-product-grid--wide">
							<?php foreach ( $fit_combos as $fit_key => $fit_item ) : ?>
								<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_item, 'group' => $fit_key, 'layout' => 'wide' ) ); ?>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<div class="fit-empty-state"><h3>Sản phẩm FIT Haircare</h3><p>Danh mục sẽ hiển thị sau khi sản phẩm được thiết lập trong WooCommerce.</p></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="fit-section fit-section--ink fit-ingredients" aria-labelledby="fit-ingredients-title">
		<div class="fit-container fit-ingredients__inner">
			<div class="fit-ingredients__media"><img src="<?php echo esc_url( fit_asset_url( 'images/ritual-shampoo.webp' ) ); ?>" alt="Dầu gội FIT Active Shampoo giữa làn nước" loading="lazy" decoding="async"></div>
			<div class="fit-ingredients__copy">
				<p class="fit-eyebrow fit-eyebrow--light">Thành phần &amp; cách dùng</p>
				<h2 id="fit-ingredients-title">Trong chai <em>Active Shampoo Ginger</em></h2>
				<p>Trong công thức Active Shampoo Ginger, FIT giới thiệu gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca.</p>
				<ul class="fit-ingredient-list">
					<li>Gừng</li><li>Caffeine</li><li>Panthenol (vitamin B5)</li><li>Chiết xuất rễ maca</li>
				</ul>
				<ol class="fit-howto">
					<?php foreach ( fit_ritual_steps() as $fit_step ) : ?>
						<li><strong><?php echo esc_html( $fit_step['name'] ); ?></strong> <?php echo esc_html( $fit_step['text'] ); ?></li>
					<?php endforeach; ?>
				</ol>
				<p class="fit-ingredients__note">Khi mua sản phẩm, hãy đối chiếu danh sách thành phần trên đúng chai bạn chọn.</p>
				<a class="fit-button fit-button--light" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Cách đọc nhãn sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</div>
		</div>
	</section>

	<?php
	$fit_stories = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
	if ( $fit_stories ) :
		?>
		<div id="kien-thuc"><?php get_template_part( 'template-parts/journal', null, array( 'posts' => $fit_stories ) ); ?></div>
	<?php endif; ?>

	<section class="fit-section fit-faq" aria-labelledby="fit-faq-title">
		<div class="fit-container fit-faq__inner">
			<header class="fit-faq__intro">
				<p class="fit-eyebrow">Hỗ trợ</p>
				<h2 id="fit-faq-title">Câu hỏi <em>thường gặp</em></h2>
				<p>Chưa thấy câu trả lời bạn cần? Nhắn FIT, đội ngũ sẽ giúp bạn đối chiếu sản phẩm, phiên bản và dung tích.</p>
				<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ FIT <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<div class="fit-accordion">
				<?php foreach ( $fit_faq as $fit_qa ) : ?>
					<details>
						<summary><?php echo esc_html( $fit_qa[0] ); ?> <?php echo fit_icon( 'plus' ); ?></summary>
						<p><?php echo esc_html( $fit_qa[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fit-cta" aria-labelledby="fit-cta-title">
		<div class="fit-container fit-cta__inner">
			<div class="fit-cta__copy">
				<p class="fit-eyebrow fit-eyebrow--light">Tư vấn chọn sản phẩm</p>
				<h2 id="fit-cta-title">Chưa chắc nên chọn <em>Gừng hay Trầm?</em></h2>
				<p>Gọi hoặc nhắn Zalo <a class="fit-cta__phone" href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_contact['phone'] ); ?></a> — FIT giúp bạn chọn đúng món đang cần thay.</p>
				<ul class="fit-cta__scents">
					<li><a href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>"><span class="fit-cta__dot fit-cta__dot--ginger" aria-hidden="true"></span><span><strong>Gừng · Ginger</strong><small>Cay ấm, tươi mới cho buổi sáng</small></span></a></li>
					<li><a href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>"><span class="fit-cta__dot fit-cta__dot--oud" aria-hidden="true"></span><span><strong>Trầm · Oudwood</strong><small>Gỗ trầm lắng, thư thái</small></span></a></li>
				</ul>
			</div>
			<div class="fit-cta__actions">
				<a class="fit-button fit-button--light" href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_icon( 'chat' ); ?> Nhắn Zalo</a>
				<a class="fit-button fit-button--ghost-light" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">Hướng dẫn chọn sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
