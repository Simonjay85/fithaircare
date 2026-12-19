<?php
/** Visible without JS, enhanced into a keyboard-operable comparison. */
defined( 'ABSPATH' ) || exit;
$plates = array(
	'shampoo' => array( 'shampoo' ), 'conditioner' => array( 'conditioner' ),
	'duo' => array( 'shampoo', 'conditioner' ), 'trio' => array( 'shampoo', 'conditioner', 'phyto' ),
	'serum' => array( 'phyto' ), 'keep-thick' => array( 'keep' ),
);
$guide_titles = array(
	'serum' => 'Phyto Boost', 'keep-thick' => 'Keep-Thick',
	'shampoo' => 'Dầu gội', 'conditioner' => 'Dầu xả', 'duo' => 'Bộ đôi', 'trio' => 'Bộ ba',
);
$guide_notes = array(
	'serum' => 'Chọn khi bạn muốn thêm bước dưỡng da đầu với glycogen thực vật, collagen và axit hyaluronic.',
	'keep-thick' => 'Chọn khi bạn quan tâm đến tóc thưa và muốn chăm sóc da đầu với chiết xuất rong biển và bạch quả.',
	'shampoo' => 'Nếu vẫn còn dầu xả, bạn có thể chỉ thay dầu gội để thử hương mới.',
	'conditioner' => 'Nếu đã có dầu gội phù hợp, thêm dầu xả để làm mềm thân và ngọn tóc sau khi gội.',
	'duo' => 'Khi cả hai chai sắp hết, chọn dầu gội và dầu xả cùng hương cho hai bước liên tiếp.',
	'trio' => 'Dành cho người muốn thêm serum Phyto Boost sau hai bước gội và xả. Lựa chọn hương áp dụng cho dầu gội và dầu xả.',
);
?>
<section id="chon-fit" class="fit-decision" aria-labelledby="fit-decision-title">
	<div class="fs-container">
		<p class="fit-decision-label"><?php echo $fit_shop_scent_label ? esc_html( 'Cùng hương · ' . $fit_shop_scent_label ) : 'Chăm sóc da đầu'; ?></p>
		<h2 id="fit-decision-title"><?php echo $fit_shop_scent_label ? 'Mua từng chai hay chọn bộ?' : 'Serum nào phù hợp với bạn?'; ?></h2>
		<div class="fit-decide-controls" hidden role="tablist" aria-label="So sánh sản phẩm">
			<?php foreach ( $fit_options as $key => $option ) : ?>
				<button type="button" id="choose-<?php echo esc_attr( $key ); ?>" role="tab" aria-controls="choice-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $fit_shop_key ? 'true' : 'false'; ?>"><?php echo esc_html( $guide_titles[ $key ] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $fit_options as $key => $option ) : ?>
			<div class="fit-choice" id="choice-<?php echo esc_attr( $key ); ?>">
				<div class="fit-choice-art" data-tone="<?php echo esc_attr( $fit_shop_scent_label ? $fit_scent : $key ); ?>" aria-hidden="true">
					<?php foreach ( $plates[ $key ] as $plate ) : ?>
						<?php $suffix = $fit_shop_is_oud && in_array( $plate, array( 'shampoo', 'conditioner' ), true ) ? '-oud' : ''; ?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/campaign/' . $plate . $suffix . '.webp' ); ?>" loading="lazy" alt="">
					<?php endforeach; ?>
				</div>
				<div class="fit-choice-copy">
					<h3><?php echo esc_html( $fit_shop_display_names[ $key ] ); ?></h3>
					<p><?php echo esc_html( $guide_notes[ $key ] ); ?></p>
					<div class="fit-choice-cost"><?php echo wp_kses_post( $option['product']->get_price_html() ); ?> <small><?php echo esc_html( fit_shop_group_volume( $key ) ); ?></small></div>
					<?php if ( $option['saving'] ) : ?>
						<p class="fit-saving">Tiết kiệm <?php echo wp_kses_post( wc_price( $option['saving'] ) ); ?> so với mua lẻ, chưa tính phí giao hàng.</p>
					<?php endif; ?>
					<?php if ( $key === $fit_shop_key ) : ?>
						<a href="#fit-buy"><?php echo $fit_shop_in_stock ? 'Quay lại chọn số lượng ↑' : 'Xem tình trạng hàng ↑'; ?></a>
					<?php else : ?>
						<a href="<?php echo esc_url( $option['url'] ); ?>">Xem <?php echo esc_html( $guide_titles[ $key ] ); ?> →</a>
					<?php endif; ?>
					<?php if ( ! $option['product']->is_in_stock() ) : ?> Tạm hết hàng<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
