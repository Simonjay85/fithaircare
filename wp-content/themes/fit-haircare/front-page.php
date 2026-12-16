<?php
/** FIT Haircare storefront homepage. */

get_header();
$fit_groups     = fit_catalog_groups();
$fit_shampoo    = isset( $fit_groups['shampoo']['product'] ) ? $fit_groups['shampoo']['product'] : false;
$fit_conditioner= isset( $fit_groups['conditioner']['product'] ) ? $fit_groups['conditioner']['product'] : false;
$fit_serum      = isset( $fit_groups['serum']['product'] ) ? $fit_groups['serum']['product'] : false;
$fit_duo        = isset( $fit_groups['duo']['product'] ) ? $fit_groups['duo']['product'] : false;
$fit_trio       = isset( $fit_groups['trio']['product'] ) ? $fit_groups['trio']['product'] : false;
$fit_hero_slides = array(
	array(
		'kicker' => 'BỘ SƯU TẬP FIT HAIRCARE',
		'title'  => 'Một bộ ba',
		'line'   => 'chăm sóc tóc',
		'body'   => 'Dầu gội, dầu xả và serum Keep-Thick trong cùng một quy trình.',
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
		'scene'  => 'duet.webp',
		'tab'    => 'Gừng',
	),
	array(
		'kicker' => 'ACTIVE SHAMPOO',
		'title'  => 'Hương Trầm',
		'line'   => 'ấm sâu',
		'body'   => 'Khám phá lựa chọn Trầm của dòng Active Shampoo.',
		'action' => 'Chọn Trầm',
		'url'    => fit_group_product_url( 'shampoo', 'oudwood' ),
		'scene'  => 'duet.webp',
		'tab'    => 'Trầm',
	),
);
$fit_first_slide = $fit_hero_slides[0];
?>
<main id="main-content" class="fit-main fit-main--home">
	<section class="fit-hero" aria-label="Bộ sưu tập FIT Haircare" data-fit-hero>
		<div class="fit-hero__scenes" aria-hidden="true">
			<?php foreach ( $fit_hero_slides as $fit_index => $fit_slide ) : ?>
				<img class="fit-hero__scene<?php echo 0 === $fit_index ? ' is-active' : ''; ?><?php echo 2 === $fit_index ? ' fit-hero__scene--oud' : ''; ?>" data-fit-hero-scene src="<?php echo esc_url( fit_asset_url( 'images/' . $fit_slide['scene'] ) ); ?>" alt="" <?php echo 0 === $fit_index ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
			<?php endforeach; ?>
		</div>
		<div class="fit-hero__veil" aria-hidden="true"></div>
		<div class="fit-container fit-hero__content" data-fit-hero-content>
			<p class="fit-hero__eyebrow" data-fit-hero-kicker><?php echo esc_html( $fit_first_slide['kicker'] ); ?></p>
			<h1><span data-fit-hero-title><?php echo esc_html( $fit_first_slide['title'] ); ?></span><br><em data-fit-hero-line><?php echo esc_html( $fit_first_slide['line'] ); ?></em></h1>
			<p class="fit-hero__description" data-fit-hero-description><?php echo esc_html( $fit_first_slide['body'] ); ?></p>
			<a class="fit-button fit-button--light" data-fit-hero-link href="<?php echo esc_url( $fit_first_slide['url'] ); ?>"><span data-fit-hero-action><?php echo esc_html( $fit_first_slide['action'] ); ?></span> <?php echo fit_icon( 'arrow' ); ?></a>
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
	</section>

	<section class="fit-section fit-ritual" id="quy-trinh">
		<div class="fit-container">
			<div class="fit-section-heading fit-section-heading--center">
				<p class="fit-eyebrow">NGHI THỨC CHĂM SÓC TÓC</p>
				<h2>Ba bước, <em>một bộ FIT</em></h2>
				<p>Chọn từng sản phẩm hoặc bắt đầu với bộ sản phẩm phù hợp.</p>
			</div>
			<div class="fit-ritual-grid">
				<?php
				$fit_ritual_items = array(
					array( 'product' => $fit_shampoo, 'group' => 'shampoo', 'number' => '01', 'step' => 'Làm sạch' ),
					array( 'product' => $fit_conditioner, 'group' => 'conditioner', 'number' => '02', 'step' => 'Dưỡng thân tóc' ),
					array( 'product' => $fit_serum, 'group' => 'serum', 'number' => '03', 'step' => 'Bước serum' ),
				);
				foreach ( $fit_ritual_items as $fit_item ) :
					$fit_product = $fit_item['product'];
					$fit_url = $fit_product ? get_permalink( $fit_product->get_id() ) : fit_shop_url();
					?>
					<article class="fit-ritual-card">
						<a class="fit-ritual-card__image" href="<?php echo esc_url( $fit_url ); ?>">
							<?php if ( $fit_product ) : ?><?php echo fit_product_media( $fit_product, $fit_item['group'], 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php else : ?><img src="<?php echo esc_url( fit_asset_url( 'images/range.webp' ) ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
						</a>
						<a class="fit-ritual-card__caption" href="<?php echo esc_url( $fit_url ); ?>"><span><small><?php echo esc_html( $fit_item['number'] . ' / ' . ( $fit_product ? $fit_product->get_name() : 'FIT Haircare' ) ); ?></small><?php echo esc_html( $fit_item['step'] ); ?></span><?php echo fit_icon( 'arrow' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fit-compare" id="so-sanh">
		<div class="fit-container">
			<div class="fit-section-heading fit-section-heading--center">
				<p class="fit-eyebrow">ACTIVE SHAMPOO</p>
				<h2>Gừng <em>hay</em> Trầm?</h2>
				<p>Hai lựa chọn hương trong dòng Active Shampoo.</p>
			</div>
			<div class="fit-compare-grid">
				<?php foreach ( array( 'ginger' => 'Gừng', 'oudwood' => 'Trầm' ) as $fit_scent => $fit_scent_label ) : ?>
					<?php $fit_variant = fit_contract_variant( 'shampoo', $fit_scent ); ?>
					<article class="fit-compare-card fit-compare-card--<?php echo esc_attr( $fit_scent ); ?>">
						<img src="<?php echo esc_url( fit_asset_url( 'images/aroma.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
						<div class="fit-compare-card__copy">
							<p class="fit-eyebrow"><?php echo esc_html( $fit_variant ? $fit_variant->get_name() : 'ACTIVE SHAMPOO' ); ?></p>
							<h3><?php echo esc_html( $fit_scent_label ); ?></h3>
							<?php if ( $fit_variant && $fit_variant->get_price_html() ) : ?><p class="fit-compare-card__price"><?php echo wp_kses_post( $fit_variant->get_price_html() ); ?></p><?php endif; ?>
							<a class="fit-button fit-button--light" href="<?php echo esc_url( fit_group_product_url( 'shampoo', $fit_scent ) ); ?>">Chọn <?php echo esc_html( $fit_scent_label ); ?> <?php echo fit_icon( 'arrow' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="fit-compare__link"><a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">Xem thêm về hai dòng dầu gội <?php echo fit_icon( 'arrow' ); ?></a></p>
		</div>
	</section>

	<section class="fit-section fit-shop-preview" id="san-pham">
		<div class="fit-container">
			<div class="fit-shop-heading">
				<div><p class="fit-eyebrow">BỘ SƯU TẬP</p><h2>Cửa hàng</h2></div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</div>
			<div class="fit-catalog-filters" role="group" aria-label="Lọc theo loại sản phẩm" data-fit-filters>
				<button type="button" data-fit-filter="all" aria-pressed="true">Tất cả</button>
				<button type="button" data-fit-filter="dau-goi" aria-pressed="false">Dầu gội</button>
				<button type="button" data-fit-filter="dau-xa" aria-pressed="false">Dầu xả</button>
				<button type="button" data-fit-filter="serum" aria-pressed="false">Serum</button>
				<button type="button" data-fit-filter="combo" aria-pressed="false">Combo</button>
			</div>
			<?php $fit_available_groups = array_filter( $fit_groups, function ( $fit_group ) { return ! empty( $fit_group['product'] ); } ); ?>
			<?php if ( $fit_available_groups ) : ?>
				<div class="fit-product-grid fit-product-grid--home" data-fit-product-grid>
					<?php foreach ( $fit_available_groups as $fit_key => $fit_group ) : ?>
						<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $fit_group['product'], 'group' => $fit_key ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="fit-empty-catalog"><p class="fit-eyebrow">CỬA HÀNG</p><h3>Sản phẩm FIT Haircare</h3><p>Danh mục sẽ hiển thị sau khi sản phẩm được thiết lập trong WooCommerce.</p></div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $fit_duo ) : ?>
		<section class="fit-combo-banner">
			<img class="fit-combo-banner__image" src="<?php echo esc_url( fit_asset_url( 'images/blue.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
			<div class="fit-container fit-combo-banner__content">
				<p class="fit-eyebrow">BỘ SƯU TẬP FIT HAIRCARE</p>
				<h2><?php echo esc_html( $fit_duo->get_name() ); ?></h2>
				<p class="fit-combo-banner__price"><?php echo wp_kses_post( $fit_duo->get_price_html() ); ?></p>
				<a class="fit-button fit-button--light" href="<?php echo esc_url( get_permalink( $fit_duo->get_id() ) ); ?>">Xem bộ gội &amp; xả <?php echo fit_icon( 'arrow' ); ?></a>
			</div>
			<div class="fit-combo-banner__product"><?php echo fit_product_media( $fit_duo, 'duo', 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</section>
	<?php endif; ?>

	<section class="fit-section fit-journal" id="kien-thuc">
		<div class="fit-container">
			<div class="fit-shop-heading">
				<div><p class="fit-eyebrow">FIT JOURNAL</p><h2>Góc chăm sóc tóc</h2></div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Xem kiến thức <?php echo fit_icon( 'arrow' ); ?></a>
			</div>
			<?php
			$fit_posts = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
				)
			);
			?>
			<?php if ( $fit_posts->have_posts() ) : ?>
				<div class="fit-post-grid">
					<?php while ( $fit_posts->have_posts() ) : $fit_posts->the_post(); ?>
						<?php get_template_part( 'template-parts/post-card' ); ?>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<div class="fit-journal-empty"><p>Nội dung hướng dẫn sẽ được cập nhật tại chuyên mục kiến thức.</p><a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Mở chuyên mục kiến thức <?php echo fit_icon( 'arrow' ); ?></a></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="fit-section fit-faq fit-container" aria-labelledby="fit-faq-title">
		<h2 id="fit-faq-title">Câu hỏi <em>thường gặp</em></h2>
		<details>
			<summary>Chọn Gừng hay Trầm ở đâu? <?php echo fit_icon( 'down' ); ?></summary>
			<p>Hai lựa chọn hương thuộc dòng Active Shampoo. Mở trang dầu gội để xem từng phiên bản, giá và tình trạng hàng do cửa hàng cập nhật.</p>
		</details>
		<details>
			<summary>Nên chọn sản phẩm riêng hay theo bộ? <?php echo fit_icon( 'down' ); ?></summary>
			<p>Bạn có thể chọn dầu gội, dầu xả, serum Keep-Thick hoặc xem các bộ sản phẩm. Thông tin giá và lựa chọn phiên bản hiển thị theo sản phẩm trong cửa hàng.</p>
		</details>
		<details>
			<summary>Tôi đặt hàng và thanh toán thế nào? <?php echo fit_icon( 'down' ); ?></summary>
			<p>Thêm sản phẩm vào giỏ hàng để xem tổng tiền hàng, sau đó tiếp tục đến trang thanh toán của cửa hàng.</p>
		</details>
	</section>
</main>
<?php get_footer(); ?>
