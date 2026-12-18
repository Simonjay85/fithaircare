<?php
/** Single product page for the contracted FIT products. Other products fall back to WooCommerce's template. */
defined( 'ABSPATH' ) || exit;
get_header();
$fit_contact = fit_contact_details();
?>
<main id="main-content" class="fit-main fit-edition fit-product-page">
<?php
while ( have_posts() ) :
	the_post();
	global $product;
	if ( post_password_required() ) {
		echo '<div class="fit-container fit-section">' . get_the_password_form() . '</div>'; // phpcs:ignore
		continue;
	}
	$key = fit_product_group_key( $product );
	if ( ! $key ) {
		echo '<div class="fit-container fit-section">';
		wc_get_template_part( 'content', 'single-product' );
		echo '</div>';
		continue;
	}
	$steps   = fit_ritual_steps();
	$keys    = 'trio' === $key ? array_keys( $steps ) : ( 'duo' === $key ? array( 'shampoo', 'conditioner' ) : array( $key ) );
	$slides  = array();
	$fit_add_slide = function ( $k, $lifestyle ) use ( &$slides ) {
		$f = fit_plate_src( $k, $lifestyle );
		if ( ! $f ) {
			return;
		}
		$src = $f[ $lifestyle ? 1 : 0 ];
		if ( ! in_array( $src, $slides, true ) ) {
			$slides[] = $src;
		}
	};
	$fit_add_slide( $key, false );
	$fit_add_slide( $key, true );
	if ( count( $keys ) > 1 ) {
		foreach ( $keys as $part ) {
			$fit_add_slide( $part, false );
			$fit_add_slide( $part, true );
		}
	}
	$variable = $product->is_type( 'variable' );
	$saving   = fit_product_saving_text( $product );
	$in_stock = $product->is_in_stock();
	$detail   = fit_product_detail_data( $key );
	$ship     = fit_shipping_summary();
	$short_desc = $product->get_short_description() ?: ( $detail['short'] ?: $product->get_description() );
	?>
	<div class="fit-container">
		<?php fit_breadcrumbs( array( array( 'Cửa hàng', fit_shop_url() ), array( fit_product_category_label( $product, $key ), null ) ) ); ?>
		<?php do_action( 'woocommerce_before_single_product' ); ?>
		<article id="product-<?php the_ID(); ?>" <?php wc_product_class( 'fit-pdp', $product ); ?>>
			<section class="fe-gallery" aria-label="Ảnh sản phẩm">
				<button type="button" class="fe-photo" aria-label="Phóng to ảnh"><?php echo fit_plate( $key, false, true ); // phpcs:ignore ?><span class="fe-photo__zoom" aria-hidden="true"><?php echo fit_icon( 'zoom' ); ?></span></button>
				<?php if ( count( $slides ) > 1 ) : ?>
					<div class="fe-strip">
						<?php foreach ( $slides as $i => $src ) : ?>
							<button type="button" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>" aria-label="Xem ảnh <?php echo esc_attr( (string) ( $i + 1 ) ); ?>"><img class="fit-plate" src="<?php echo esc_url( fit_asset_url( 'images/' . $src ) ); ?>" alt="" loading="lazy" decoding="async"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<dialog class="fe-zoom" aria-label="Ảnh phóng to"><button aria-label="Đóng" type="button"><?php echo fit_icon( 'close' ); ?></button></dialog>
			</section>

			<section class="fe-info">
				<p class="fit-eyebrow">FIT Haircare · <?php echo esc_html( fit_group_volume( $key ) ); ?></p>
				<h1 class="product_title"><?php the_title(); ?></h1>
				<div class="fe-price fit-price">
					<?php echo wp_kses_post( $product->get_price_html() ); ?>
					<?php if ( $saving ) : ?><span class="fit-badge"><?php echo esc_html( $saving ); ?></span><?php endif; ?>
				</div>
				<div class="fe-desc"><?php echo wp_kses_post( wpautop( $short_desc ) ); ?></div>

				<?php if ( $variable ) : ?>
					<div class="fe-choices" hidden>
						<div class="fe-choices__head"><span>Chọn hương</span><a href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai hương</a></div>
						<div class="fe-options" role="group" aria-label="Chọn hương"></div>
					</div>
				<?php endif; ?>

				<div class="fe-cart" data-fit-cart-area>
					<?php woocommerce_template_single_add_to_cart(); ?>
					<p class="fit-stock-note" data-fit-stock-note role="status" aria-live="polite"<?php echo $in_stock ? ' hidden' : ''; ?>>
						<?php if ( ! $in_stock ) : ?>Sản phẩm đang tạm hết hàng. <a href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn FIT qua Zalo</a> để được báo khi có hàng.<?php endif; ?>
					</p>
				</div>

				<ul class="fe-assurance">
					<li><?php echo fit_icon( 'drop' ); ?><span><?php echo esc_html( count( $keys ) > 1 ? count( $keys ) . ' chai, mỗi chai 250 ml' : 'Dung tích 250 ml' ); ?></span></li>
					<li><?php echo fit_icon( 'globe' ); ?><span>Sản xuất tại Vương quốc Anh</span></li>
					<li><?php echo fit_icon( 'chat' ); ?><span>Tư vấn: <a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_contact['phone'] ); ?></a> (Zalo)</span></li>
					<li><?php echo fit_icon( 'box' ); ?><span>Giao hàng toàn quốc · Phí ship <?php echo esc_html( wp_strip_all_tags( wc_price( $ship['fee'] ) ) ); ?>, miễn phí đơn từ <?php echo esc_html( wp_strip_all_tags( wc_price( $ship['free_over'] ) ) ); ?></span></li>
				</ul>
				<p class="fe-importer">Nhập khẩu &amp; phân phối độc quyền tại Việt Nam bởi <strong>Công ty Genstone Beauty</strong>.</p>

				<div class="fit-accordion fe-details">
					<details open>
						<summary><?php echo count( $keys ) > 1 ? 'Các sản phẩm trong bộ' : 'Dung tích và cách dùng'; ?> <?php echo fit_icon( 'plus' ); ?></summary>
						<?php foreach ( $detail['usage'] as $usage_group ) : ?>
							<p><strong><?php echo esc_html( $usage_group['title'] ); ?> · 250 ml</strong></p>
							<ol class="fe-steps">
								<?php foreach ( $usage_group['steps'] as $usage_step ) : ?><li><?php echo esc_html( $usage_step ); ?></li><?php endforeach; ?>
							</ol>
						<?php endforeach; ?>
					</details>
					<?php if ( $variable ) : ?>
						<details>
							<summary>Gừng hay Trầm? <?php echo fit_icon( 'plus' ); ?></summary>
							<p>Gừng (Ginger) có sắc hương cay ấm. Trầm (Oudwood) mang hương gỗ trầm lắng.<?php echo count( $keys ) > 1 ? ' Dầu gội và dầu xả trong bộ cùng một hương.' : ''; ?></p>
						</details>
					<?php endif; ?>
					<details>
						<summary>Thành phần <?php echo fit_icon( 'plus' ); ?></summary>
						<?php foreach ( $detail['inci'] as $inci_group ) : ?>
							<?php if ( count( $detail['inci'] ) > 1 ) : ?><p><strong><?php echo esc_html( $inci_group['title'] ); ?></strong></p><?php endif; ?>
							<p class="fe-inci"><?php echo esc_html( $inci_group['text'] ); ?></p>
						<?php endforeach; ?>
						<p>Dòng hương tương ứng (Gừng hoặc Trầm) trên nhãn chai sẽ thay phần hương trong danh sách trên. Để kiểm tra một thành phần cụ thể, hãy đối chiếu INCI trên đúng chai bạn nhận hoặc liên hệ FIT trước khi mua. <a href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Cách đọc nhãn sản phẩm</a></p>
					</details>
<details open>
<summary>Chọn sản phẩm theo bước chăm sóc tóc <?php echo fit_icon( 'plus' ); ?></summary>
<?php if ( 'serum' === $key ) : ?>
<p>Phyto Boost là bước serum riêng, dùng sau dầu gội và dầu xả. Sản phẩm không thay thế hai bước đó. Đọc hướng dẫn trên nhãn để xác định cách thoa, lượng dùng và tần suất.</p>
<?php elseif ( 'shampoo' === $key ) : ?>
<p>Active Shampoo là bước làm sạch. Bạn có thể mua riêng chai 250 ml khi cần thay dầu gội, hoặc chọn bộ đôi nếu cần cả dầu xả.</p>
<?php elseif ( 'conditioner' === $key ) : ?>
<p>Active Conditioner là bước dưỡng sau khi gội. Đọc hướng dẫn trên nhãn để xác định vị trí thoa và cách xả; chọn hương theo sở thích.</p>
<?php else : ?>
<p>Mỗi chai trong bộ có dung tích 250 ml. Chọn bộ nếu bạn dự định dùng tất cả các bước đi kèm; nếu chỉ cần thay một sản phẩm, hãy <a href="<?php echo esc_url( fit_shop_url() ); ?>">xem các chai bán riêng</a>.</p>
<?php endif; ?>
</details>
					<details>
						<summary>Câu hỏi thường gặp <?php echo fit_icon( 'plus' ); ?></summary>
						<p><?php echo esc_html( $detail['faq'] ); ?></p>
						<?php if ( 'shampoo' === $key || 'conditioner' === $key ) : ?>
							<p>Mua cả bộ đôi tiết kiệm hơn mua lẻ hai chai: <a href="<?php echo esc_url( fit_group_product_url( 'duo' ) ); ?>">Bộ đôi Active Shampoo + Active Conditioner</a>. Bộ ba gồm thêm serum Phyto Boost: <a href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Bộ ba chăm sóc tóc FIT</a>.</p>
						<?php elseif ( 'serum' === $key ) : ?>
							<p>Serum là bước thứ ba sau dầu gội và dầu xả. <a href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Bộ ba chăm sóc tóc FIT</a> gồm đủ 3 bước với giá tiết kiệm hơn mua lẻ từng chai.</p>
						<?php elseif ( 'duo' === $key ) : ?>
							<p>Muốn bổ sung serum da đầu sau bước gội xả? <a href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Bộ ba chăm sóc tóc FIT</a> gồm thêm Phyto Boost với giá tiết kiệm hơn mua lẻ từng chai.</p>
						<?php endif; ?>
					</details>
<details>
<summary>Hỗ trợ trước khi đặt hàng <?php echo fit_icon( 'plus' ); ?></summary>
<p>Kiểm tra hương, dung tích và giá trước khi thêm vào giỏ. Nếu cần hỏi về giao hàng, đổi trả hoặc cách dùng, <a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">liên hệ FIT</a>.</p>
<?php $fit_pdp_policies = fit_policy_links(); ?>
<?php if ( $fit_pdp_policies ) : ?>
<ul><?php foreach ( $fit_pdp_policies as $fit_policy_url => $fit_policy_title ) : ?><li><a href="<?php echo esc_url( $fit_policy_url ); ?>"><?php echo esc_html( $fit_policy_title ); ?></a></li><?php endforeach; ?></ul>
<?php endif; ?>
</details>
				</div>
			</section>
		</article>
	</div>

	<section class="fit-section fe-product-tabs" aria-label="Thông tin sản phẩm">
		<div class="fit-container">
			<?php woocommerce_output_product_data_tabs(); ?>
		</div>
	</section>

	<section class="fit-section fit-section--tint fe-science" aria-labelledby="fit-science-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Khoa học đằng sau sản phẩm</p>
					<h2 id="fit-science-title">Công nghệ <em>OXY-FIT-10</em></h2>
				</div>
			</header>
			<p class="fe-science__lead">Mọi sản phẩm FIT đều chứa OXY-FIT-10 — hệ thống cung cấp oxy độc quyền của hãng, hỗ trợ tăng sản sinh ATP (năng lượng tế bào), cải thiện độ ẩm cho da đầu và thúc đẩy sản sinh collagen. Đây là nền tảng của toàn bộ dòng sản phẩm chăm sóc tóc và da đầu FIT.</p>
			<?php foreach ( $detail['blocks'] as $block ) : ?>
			<div class="fe-science__block">
				<h3><?php echo esc_html( $block['title'] ); ?></h3>
				<p><?php echo esc_html( $block['text'] ); ?></p>
				<?php if ( ! empty( $block['stats'] ) ) : ?>
				<div class="fe-stats">
					<?php foreach ( $block['stats'] as $stat ) : ?>
					<div class="fe-stat"><span class="fe-stat__value"><?php echo esc_html( $stat[0] ); ?></span><span class="fe-stat__label"><?php echo esc_html( $stat[1] ); ?></span></div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
				<?php if ( ! empty( $block['source'] ) ) : ?><p class="fe-science__source"><?php echo esc_html( $block['source'] ); ?></p><?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="fit-section fe-actives" aria-labelledby="fit-actives-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Thành phần nổi bật</p>
					<h2 id="fit-actives-title">Hoạt chất <em>chính</em></h2>
				</div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Cách đọc nhãn sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<?php foreach ( $detail['actives'] as $actives_group ) : ?>
			<div class="fe-actives__group">
				<?php if ( count( $detail['actives'] ) > 1 ) : ?><h3><?php echo esc_html( $actives_group['title'] ); ?></h3><?php endif; ?>
				<dl class="fe-active-list">
					<?php foreach ( $actives_group['items'] as $active ) : ?>
					<div class="fe-active-row"><dt><?php echo esc_html( $active[0] ); ?></dt><dd><?php echo esc_html( $active[1] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>
			<?php endforeach; ?>
			<p class="fe-actives__note">Danh sách INCI đầy đủ của từng chai nằm ở mục “Thành phần” trong phần mua hàng phía trên. Sản phẩm FIT không chứa chất bảo quản mạnh, paraben hay SLS.</p>
		</div>
	</section>

	<?php if ( $variable ) : ?>
	<section class="fit-section fit-section--tint fe-scentband" aria-labelledby="fit-scent-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div>
					<p class="fit-eyebrow">Gừng · Trầm</p>
					<h2 id="fit-scent-title">Chọn <em>hương</em> cho mình</h2>
				</div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai hương <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<div class="fe-scent-grid">
				<?php
				$fit_scent_cards = array(
					'ginger'  => array( 'Gừng · Ginger', 'Hương gừng cay nhẹ, tươi ấm và sống động.', 'aroma-ginger.webp' ),
					'oudwood' => array( 'Trầm · Oudwood', 'Hương gỗ trầm ấm, trầm lắng và sang trọng.', 'aroma-oudwood.webp' ),
				);
				foreach ( $fit_scent_cards as $fit_scent_slug => $fit_scent ) :
					?>
				<article class="fe-scent-card" data-fit-scent-card="<?php echo esc_attr( $fit_scent_slug ); ?>">
					<img src="<?php echo esc_url( fit_asset_url( 'images/' . $fit_scent[2] ) ); ?>" alt="<?php echo esc_attr( $fit_scent[0] ); ?>" loading="lazy" decoding="async">
					<div class="fe-scent-card__body">
						<h3><?php echo esc_html( $fit_scent[0] ); ?></h3>
						<p><?php echo esc_html( $fit_scent[1] ); ?></p>
						<button type="button" class="fit-button fit-button--outline" data-fit-scent-pick="<?php echo esc_attr( $fit_scent_slug ); ?>" aria-pressed="false">Chọn hương <?php echo esc_html( 'ginger' === $fit_scent_slug ? 'Gừng' : 'Trầm' ); ?></button>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
			<p class="fe-scentband__note">Cả hai hương đều có dầu gội và dầu xả 250 ml với cùng công thức chăm sóc. Hương chỉ khác ở tinh dầu tạo mùi: bản Gừng dùng chiết xuất gừng, bản Trầm dùng tinh dầu trầm hương (Oud).</p>
		</div>
	</section>
	<?php endif; ?>

	<section class="fit-section fit-section--tint fe-ritual" aria-labelledby="fit-ritual-title">
		<div class="fit-container">
			<header class="fit-section-heading fit-section-heading--split">
				<div><p class="fit-eyebrow">Hoàn thiện quy trình</p><h2 id="fit-ritual-title">Ba bước <em>chăm sóc tóc</em></h2></div>
				<a class="fit-text-link" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<?php fit_ritual_cards( 'h3', $key ); ?>
		</div>
	</section>

	<?php
	$other         = 'trio' === $key ? 'duo' : 'trio';
	$other_product = fit_catalog_product( $other );
	if ( $other_product ) :
		?>
		<section class="fit-section fe-upsell" aria-label="Khám phá thêm">
			<div class="fit-container">
				<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $other_product, 'group' => $other, 'layout' => 'wide', 'heading' => 'h2' ) ); ?>
			</div>
		</section>
	<?php endif; ?>

	<div class="fit-buybar" data-fit-buybar hidden>
		<div class="fit-buybar__info"><strong><?php the_title(); ?></strong><span class="fit-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
		<button type="button" class="fit-button" data-fit-buybar-action<?php echo $in_stock ? '' : ' disabled'; ?>><?php echo $in_stock ? ( $variable ? 'Chọn hương' : 'Thêm vào giỏ' ) : 'Tạm hết hàng'; ?></button>
	</div>
	<?php do_action( 'woocommerce_after_single_product' ); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
