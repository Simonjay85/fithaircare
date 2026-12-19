<?php
/** Compare the same four FIT products in both scents. */
defined( 'ABSPATH' ) || exit;
$scents = array(
	'ginger'  => array( 'Hương Gừng', 'Cay nhẹ, tươi ấm', 'Nếu bạn thích mùi gia vị tươi và chút cay ấm khi gội đầu vào buổi sáng, hãy thử Gừng.', 'Chai FIT bên củ gừng tươi' ),
	'oudwood' => array( 'Trầm Hương', 'Hương gỗ ấm, sâu lắng', 'Nếu bạn thích mùi gỗ trầm dịu và cảm giác thư thái sau một ngày dài, hãy thử Trầm Hương.', 'Chai FIT bên gỗ trầm' ),
);
$choices = array(
	'shampoo'    => array( 'Dầu gội Active', '250 ml' ),
	'conditioner' => array( 'Dầu xả Active', '250 ml' ),
	'duo'        => array( 'Bộ đôi', 'Gội và xả' ),
	'trio'       => array( 'Bộ ba', 'Gội, xả và serum Phyto Boost' ),
);
?>
<main id="main-content" class="fit-edition-shop fit-compare">
<?php fit_native_cut( 'hero' ); ?>
	<header class="collection-banner">
		<img src="<?php echo esc_url( fit_asset_url( 'images/campaign/ginger.webp' ) ); ?>" alt="" fetchpriority="high">
		<div class="collection-banner__inner">
			<?php fit_breadcrumbs( array( array( 'Cửa hàng', fit_shop_url() ), array( 'So sánh hai hương', null ) ) ); ?>
			<p class="fit-edition-shop__eyebrow">Bộ sưu tập hương</p>
			<h1>Gừng hay Trầm Hương?</h1>
			<p>Gừng gợi cảm giác tươi ấm. Trầm Hương mang nét dịu sâu của gỗ. Bạn muốn lưu lại hương nào trên tóc?</p>
			<a href="#bang-gia" class="compare-skip">So sánh giá từng loại ↓</a>
		</div>
	</header>
<?php fit_native_cut( '+compare' ); ?>
	<div class="compare-wrap">
<?php fit_native_cut( 'pair' ); ?>
		<section class="compare-pair" aria-label="Hai hương của FIT">
			<?php foreach ( $scents as $key => $scent ) : ?>
				<article>
					<a href="<?php echo esc_url( add_query_arg( array( 'huong' => $key ), fit_shop_url() ) ); ?>">
						<img src="<?php echo esc_url( fit_asset_url( 'images/duet-' . $key . '.webp' ) ); ?>" width="1254" height="629" alt="<?php echo esc_attr( $scent[3] ); ?>">
						<div>
							<h2><?php echo esc_html( $scent[0] ); ?></h2>
							<strong><?php echo esc_html( $scent[1] ); ?></strong>
							<p><?php echo esc_html( $scent[2] ); ?></p>
							<span>Xem dòng <?php echo esc_html( 'ginger' === $key ? 'Gừng' : 'Trầm Hương' ); ?> →</span>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</section>
<?php fit_native_cut( 'prices' ); ?>
		<section class="compare-prices" id="bang-gia" aria-labelledby="compare-title">
			<h2 id="compare-title">So sánh theo sản phẩm</h2>
			<p>Chọn giá ở cột hương bạn thích để xem chi tiết. Mỗi chai có dung tích 250 ml.</p>
			<table aria-labelledby="compare-title">
				<thead><tr><th scope="col">Sản phẩm</th><th scope="col">Gừng</th><th scope="col">Trầm Hương</th></tr></thead>
				<tbody>
				<?php foreach ( $choices as $group => $choice ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $choice[0] ); ?><small><?php echo esc_html( $choice[1] ); ?></small></th>
						<?php foreach ( $scents as $key => $scent ) : ?>
							<td>
								<?php $item = function_exists( 'fit_contract_variant' ) ? fit_contract_variant( $group, $key ) : false; ?>
								<?php if ( $item && 'publish' === $item->get_status() && $item->is_visible() ) : ?>
									<a href="<?php echo esc_url( fit_group_product_url( $group, $key ) ); ?>">
										<span class="screen-reader-text"><?php echo esc_html( $choice[0] . ' ' . $scent[0] ); ?></span>
										<?php echo $item->get_price_html() ? wp_kses_post( $item->get_price_html() ) : 'Xem chi tiết'; ?>
										<?php if ( ! $item->is_in_stock() ) : ?><small>Tạm hết hàng</small><?php endif; ?>
									</a>
								<?php else : ?>
									Chưa có
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</section>
<?php fit_native_cut( 'content' ); ?>
		<section class="compare-guide" aria-label="Hướng dẫn chọn hương">
			<?php the_content(); ?>
		</section>
<?php fit_native_cut( '-compare' ); ?>
	</div>
<?php fit_native_cut( 'next' ); ?>
	<div class="fit-collection-next">
		<div><h2>Bạn muốn chọn theo tình trạng tóc?</h2><p>Trả lời ba câu hỏi để tìm quy trình chăm sóc phù hợp.</p></div>
		<a class="fit-edition-shop__hero-link" href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Tìm liệu trình →</a>
	</div>
</main>
