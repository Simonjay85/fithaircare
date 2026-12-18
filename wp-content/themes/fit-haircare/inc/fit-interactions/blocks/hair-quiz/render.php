<?php
/**
 * fit/hair-quiz render. Variables provided by bootstrap.php:
 * $attributes (array), $content (string), $block (WP_Block).
 *
 * No tracking: answers stay in memory only. No storage, no requests.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fitx = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$fitx_heading = ! empty( $fitx['heading'] ) ? $fitx['heading'] : __( 'Tìm liệu trình phù hợp', 'fit-haircare' );
$fitx_intro   = ! empty( $fitx['intro'] ) ? $fitx['intro'] : __( 'Chỉ cần 3 câu hỏi ngắn về tình trạng tóc và da đầu của bạn.', 'fit-haircare' );
$fitx_q1 = ! empty( $fitx['step1Question'] ) ? $fitx['step1Question'] : __( 'Bạn thấy tóc thưa ở đâu?', 'fit-haircare' );
$fitx_q2 = ! empty( $fitx['step2Question'] ) ? $fitx['step2Question'] : __( 'Mức độ rụng của bạn thế nào?', 'fit-haircare' );
$fitx_q3 = ! empty( $fitx['step3Question'] ) ? $fitx['step3Question'] : __( 'Da đầu của bạn thuộc loại nào?', 'fit-haircare' );
$fitx_uid = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'fit-quiz-' ) : uniqid( 'fit-quiz-' );
$fitx_trio  = fit_interactions_product( 'trio' );
$fitx_serum = fit_interactions_product( 'serum' );
$fitx_duo   = fit_interactions_product( 'duo' );
$fitx_shop  = function_exists( 'fit_shop_url' ) ? fit_shop_url() : home_url( '/cua-hang/' );

$fitx_asset      = function_exists( 'fit_asset_url' ) ? 'fit_asset_url' : null;
$fitx_head_forehead = $fitx_asset ? fit_asset_url( 'images/quiz-head-forehead.webp' ) : get_template_directory_uri() . '/assets/images/quiz-head-forehead.webp';
$fitx_head_crown    = $fitx_asset ? fit_asset_url( 'images/quiz-head-crown.webp' ) : get_template_directory_uri() . '/assets/images/quiz-head-crown.webp';
$fitx_head_all      = $fitx_asset ? fit_asset_url( 'images/quiz-head-all.webp' ) : get_template_directory_uri() . '/assets/images/quiz-head-all.webp';
$fitx_arrow = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
?>
<section class="fitx fitx-quiz wp-block-fit-hair-quiz" data-fitx-quiz aria-labelledby="<?php echo esc_attr( $fitx_uid ); ?>-title">
	<div class="fitx-quiz__grid">
		<div class="fitx-quiz__aside">
			<div class="fitx-quiz__aside-copy">
				<h2 class="fitx-quiz__title" id="<?php echo esc_attr( $fitx_uid ); ?>-title"><?php echo esc_html( $fitx_heading ); ?></h2>
				<div class="fitx-quiz__progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-valuetext="<?php esc_attr_e( 'Bước 1/3', 'fit-haircare' ); ?>" data-fit-quiz-progressbar aria-hidden="false">
					<span class="is-on"></span><span></span><span></span>
				</div>
				<p class="fitx-quiz__step-label" data-fit-quiz-step-label aria-live="polite"><?php esc_html_e( 'Bước 1/3', 'fit-haircare' ); ?></p>
				<p class="fitx-quiz__intro"><?php echo esc_html( $fitx_intro ); ?></p>
				<div class="fitx-quiz__controls">
					<p class="fitx-quiz__alert" data-fit-quiz-alert role="alert" hidden></p>
					<button type="button" class="fitx-btn fitx-btn--ghost-dark" data-fit-quiz-back hidden><?php esc_html_e( 'Quay lại', 'fit-haircare' ); ?></button>
					<button type="button" class="fitx-btn fitx-btn--green" data-fit-quiz-next disabled aria-describedby="<?php echo esc_attr( $fitx_uid ); ?>-hint"><span data-fit-quiz-next-label><?php esc_html_e( 'Tiếp tục', 'fit-haircare' ); ?></span> <?php echo $fitx_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></button>
				</div>
				<p class="fitx-quiz__hint" id="<?php echo esc_attr( $fitx_uid ); ?>-hint" data-fit-quiz-hint><?php esc_html_e( 'Chọn một mục để tiếp tục', 'fit-haircare' ); ?></p>
			</div>
		</div>

		<div class="fitx-quiz__main">
			<form class="fitx-quiz__form" data-fit-quiz-form novalidate>
				<fieldset class="fitx-quiz__step" data-fit-quiz-step="1">
					<legend><?php echo esc_html( $fitx_q1 ); ?></legend>
					<div class="fitx-quiz__options fitx-quiz__options--illustrated">
						<label class="fitx-opt fitx-opt--illustrated">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-loc" value="forehead">
							<span class="fitx-opt__art"><img src="<?php echo esc_url( $fitx_head_forehead ); ?>" alt="" width="720" height="720" decoding="async"></span>
							<span class="fitx-opt__choice"><span class="fitx-opt__dot" aria-hidden="true"></span><span class="fitx-opt__label"><?php esc_html_e( 'Hai bên trán', 'fit-haircare' ); ?></span></span>
						</label>
						<label class="fitx-opt fitx-opt--illustrated">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-loc" value="crown">
							<span class="fitx-opt__art"><img src="<?php echo esc_url( $fitx_head_crown ); ?>" alt="" width="720" height="720" decoding="async"></span>
							<span class="fitx-opt__choice"><span class="fitx-opt__dot" aria-hidden="true"></span><span class="fitx-opt__label"><?php esc_html_e( 'Đỉnh đầu', 'fit-haircare' ); ?></span></span>
						</label>
						<label class="fitx-opt fitx-opt--illustrated">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-loc" value="all">
							<span class="fitx-opt__art"><img src="<?php echo esc_url( $fitx_head_all ); ?>" alt="" width="720" height="720" decoding="async"></span>
							<span class="fitx-opt__choice"><span class="fitx-opt__dot" aria-hidden="true"></span><span class="fitx-opt__label"><?php esc_html_e( 'Toàn đầu', 'fit-haircare' ); ?></span></span>
						</label>
					</div>
				</fieldset>

				<fieldset class="fitx-quiz__step" data-fit-quiz-step="2" hidden>
					<legend><?php echo esc_html( $fitx_q2 ); ?></legend>
					<div class="fitx-quiz__options fitx-quiz__options--rows">
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="mild">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Rụng ít, chủ yếu thấy khi gội đầu', 'fit-haircare' ); ?></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="noticeable">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Rụng nhiều, thấy tóc trên lược và gối', 'fit-haircare' ); ?></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="visible">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Tóc mỏng dần, bắt đầu thấy rõ da đầu', 'fit-haircare' ); ?></span>
						</label>
					</div>
				</fieldset>

				<fieldset class="fitx-quiz__step" data-fit-quiz-step="3" hidden>
					<legend><?php echo esc_html( $fitx_q3 ); ?></legend>
					<div class="fitx-quiz__options fitx-quiz__options--rows">
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="oily">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Da đầu dầu, tóc bết nhanh', 'fit-haircare' ); ?></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="dry">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Da đầu khô, dễ ngứa', 'fit-haircare' ); ?></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="normal">
							<span class="fitx-opt__dot" aria-hidden="true"></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Bình thường', 'fit-haircare' ); ?></span>
						</label>
					</div>
				</fieldset>

				<div class="fitx-quiz__result" data-fit-quiz-result hidden>
					<p class="fitx-eyebrow fitx-eyebrow--green"><?php esc_html_e( 'Lộ trình gợi ý cho bạn', 'fit-haircare' ); ?></p>
					<p class="fitx-quiz__result-note" data-fit-quiz-note></p>
					<p class="fitx-quiz__result-scalp" data-fit-quiz-scalp-tip></p>

					<div class="fitx-quiz__outcome" data-fit-quiz-result-for="duo" hidden>
						<h3 tabindex="-1"><?php esc_html_e( 'Bộ đôi Active — bắt đầu nhẹ nhàng', 'fit-haircare' ); ?></h3>
						<p><?php esc_html_e( 'Bắt đầu với bước làm sạch và dưỡng thân tóc dùng hằng ngày, phù hợp khi mức rụng còn ít.', 'fit-haircare' ); ?></p>
						<?php if ( $fitx_duo['price_html'] ) : ?><p class="fitx-quiz__price"><?php echo wp_kses_post( $fitx_duo['price_html'] ); ?></p><?php endif; ?>
						<a class="fitx-btn fitx-btn--gold" href="<?php echo esc_url( $fitx_duo['url'] ); ?>"><?php echo esc_html( sprintf( __( 'Xem %s', 'fit-haircare' ), $fitx_duo['name'] ) ); ?> <?php echo $fitx_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></a>
					</div>

					<div class="fitx-quiz__outcome" data-fit-quiz-result-for="serum" hidden>
						<h3 tabindex="-1"><?php esc_html_e( 'Serum Keep-Thick — bước chuyên sâu cho da đầu', 'fit-haircare' ); ?></h3>
						<p><?php esc_html_e( 'Bước chuyên sâu cho da đầu, dùng sáng và tối sau khi gội xả — phù hợp khi tóc thưa tập trung một vùng và rụng nhiều hơn.', 'fit-haircare' ); ?></p>
						<?php if ( $fitx_serum['price_html'] ) : ?><p class="fitx-quiz__price"><?php echo wp_kses_post( $fitx_serum['price_html'] ); ?></p><?php endif; ?>
						<a class="fitx-btn fitx-btn--gold" href="<?php echo esc_url( $fitx_serum['url'] ); ?>"><?php echo esc_html( sprintf( __( 'Xem %s', 'fit-haircare' ), $fitx_serum['name'] ) ); ?> <?php echo $fitx_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></a>
					</div>

					<div class="fitx-quiz__outcome" data-fit-quiz-result-for="trio" hidden>
						<h3 tabindex="-1"><?php esc_html_e( 'Bộ ba FIT — lộ trình đầy đủ 3 bước', 'fit-haircare' ); ?></h3>
						<p><?php esc_html_e( 'Đủ ba bước gội, xả và serum cho lộ trình chăm sóc da đầu đầy đủ nhất — phù hợp khi tóc mỏng dần thấy rõ hoặc thưa lan rộng.', 'fit-haircare' ); ?></p>
						<?php if ( $fitx_trio['price_html'] ) : ?><p class="fitx-quiz__price"><?php echo wp_kses_post( $fitx_trio['price_html'] ); ?></p><?php endif; ?>
						<a class="fitx-btn fitx-btn--gold" href="<?php echo esc_url( $fitx_trio['url'] ); ?>"><?php echo esc_html( sprintf( __( 'Xem %s', 'fit-haircare' ), $fitx_trio['name'] ) ); ?> <?php echo $fitx_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></a>
					</div>

					<p class="fitx-quiz__disclaimer"><?php esc_html_e( 'Gợi ý dựa trên câu trả lời của bạn, chỉ mang tính tham khảo cho thói quen chăm sóc tóc hằng ngày và không thay thế tư vấn y tế. Nếu da đầu ngứa rát kéo dài, hãy ngưng dùng và tìm tư vấn phù hợp.', 'fit-haircare' ); ?> <a href="<?php echo esc_url( $fitx_shop ); ?>"><?php esc_html_e( 'Xem tất cả sản phẩm', 'fit-haircare' ); ?></a></p>
					<button type="button" class="fitx-quiz__reset" data-fit-quiz-reset><?php esc_html_e( 'Làm lại từ đầu', 'fit-haircare' ); ?></button>
				</div>

			</form>
		</div>
	</div>
	<noscript><style>.fitx-quiz [data-fit-quiz-step],.fitx-quiz [data-fit-quiz-result],.fitx-quiz [data-fit-quiz-result-for]{display:block!important}.fitx-quiz [data-fit-quiz-hint],.fitx-quiz__controls{display:none!important}</style></noscript>
</section>

