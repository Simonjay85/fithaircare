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
				<div class="fe-desc"><?php echo wp_kses_post( wpautop( $product->get_short_description() ?: $product->get_description() ) ); ?></div>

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
					<li><?php echo fit_icon( 'globe' ); ?><span>Thương hiệu FIT đến từ Anh Quốc</span></li>
					<li><?php echo fit_icon( 'chat' ); ?><span>Tư vấn: <a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_contact['phone'] ); ?></a> (Zalo)</span></li>
				</ul>

				<div class="fit-accordion fe-details">
					<details open>
						<summary><?php echo count( $keys ) > 1 ? 'Các sản phẩm trong bộ' : 'Dung tích và cách dùng'; ?> <?php echo fit_icon( 'plus' ); ?></summary>
						<?php if ( count( $keys ) > 1 ) : ?>
							<ol class="fe-steps">
								<?php foreach ( $keys as $part ) : ?><li><strong><?php echo esc_html( $steps[ $part ]['name'] ); ?> · 250 ml</strong> <?php echo esc_html( $steps[ $part ]['text'] ); ?></li><?php endforeach; ?>
							</ol>
						<?php else : ?>
							<?php foreach ( $keys as $part ) : ?><p><?php echo esc_html( $steps[ $part ]['name'] ); ?> · 250 ml — <?php echo esc_html( $steps[ $part ]['text'] ); ?></p><?php endforeach; ?>
						<?php endif; ?>
					</details>
					<?php if ( $variable ) : ?>
						<details>
							<summary>Gừng hay Trầm? <?php echo fit_icon( 'plus' ); ?></summary>
							<p>Gừng (Ginger) có sắc hương cay ấm. Trầm (Oudwood) mang hương gỗ trầm lắng.<?php echo count( $keys ) > 1 ? ' Dầu gội và dầu xả trong bộ cùng một hương.' : ''; ?></p>
						</details>
					<?php endif; ?>
					<details>
						<summary>Thành phần <?php echo fit_icon( 'plus' ); ?></summary>
						<p>Để kiểm tra một thành phần cụ thể, hãy đối chiếu danh sách INCI trên đúng chai và phiên bản đang bán hoặc liên hệ FIT trước khi mua. <a href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Cách đọc nhãn sản phẩm</a></p>
					</details>
<details open>
<summary>Chọn sản phẩm theo bước chăm sóc tóc <?php echo fit_icon( 'plus' ); ?></summary>
<?php if ( 'serum' === $key ) : ?>
<p>Keep-Thick là bước serum riêng, dùng sau dầu gội và dầu xả. Sản phẩm không thay thế hai bước đó. Đọc hướng dẫn trên nhãn để xác định cách thoa, lượng dùng và tần suất.</p>
<?php elseif ( 'shampoo' === $key ) : ?>
<p>Active Shampoo là bước làm sạch. Bạn có thể mua riêng chai 250 ml khi cần thay dầu gội, hoặc chọn bộ đôi nếu cần cả dầu xả.</p>
<?php elseif ( 'conditioner' === $key ) : ?>
<p>Active Conditioner là bước dưỡng sau khi gội. Đọc hướng dẫn trên nhãn để xác định vị trí thoa và cách xả; chọn hương theo sở thích.</p>
<?php else : ?>
<p>Mỗi chai trong bộ có dung tích 250 ml. Chọn bộ nếu bạn dự định dùng tất cả các bước đi kèm; nếu chỉ cần thay một sản phẩm, hãy <a href="<?php echo esc_url( fit_shop_url() ); ?>">xem các chai bán riêng</a>.</p>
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
