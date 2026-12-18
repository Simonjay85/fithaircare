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

$fitx_head_forehead = '<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false"><ellipse cx="60" cy="62" rx="42" ry="47" fill="#EEF3F1" stroke="#002D23" stroke-width="2"/><path d="M24 70C22 38 38 20 60 20C82 20 98 38 96 70C90 54 80 45 68 43C62 42 58 42 52 43C40 45 30 54 24 70Z" fill="#1E4036"/><g stroke="#8FB3A6" stroke-width="1.6" stroke-linecap="round" fill="none" opacity=".75"><path d="M36 34q2 10 0 20M48 27q1 10 0 20M62 25q0 10-1 20M76 28q2 10 0 20M87 36q3 9 2 18M32 52q6 4 12 4M76 56q6 0 11-3"/></g><g stroke="#002D23" stroke-width="1.8" stroke-linecap="round" fill="none" opacity=".5"><path d="M52 43q8-3 16 0"/></g></svg>';
$fitx_head_crown = '<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false"><ellipse cx="60" cy="62" rx="42" ry="47" fill="#1E4036" stroke="#002D23" stroke-width="2"/><g stroke="#8FB3A6" stroke-width="1.6" stroke-linecap="round" fill="none" opacity=".7"><path d="M30 40q3 14 1 28M42 27q2 12 0 24M78 27q-2 12 0 24M90 40q-3 14-1 28M34 78q8 10 20 13M86 78q-8 10-20 13M52 96q8 4 16 0"/></g><ellipse cx="60" cy="50" rx="16" ry="14" fill="#EEF3F1"/><g stroke="#5B7A72" stroke-width="1.7" stroke-linecap="round" fill="none"><path d="M53 45q3 4 7 4M67 45q-3 4-7 4M55 55q4 2 9 0M60 41v7"/></g></svg>';
$fitx_head_all = '<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false"><ellipse cx="60" cy="62" rx="42" ry="47" fill="#EEF3F1" stroke="#002D23" stroke-width="2"/><g stroke="#1E4036" stroke-width="2.4" stroke-linecap="round" fill="none"><path d="M34 34q4 8 2 16M52 26q2 9 0 17M72 27q3 8 1 16M88 38q3 7 1 14M27 58q8 3 15 1M40 74q7 4 14 2M64 72q7-1 12-6M78 56q8 1 14-3M50 48q5 3 10 1M44 92q6 3 12 1M70 90q5 1 10-2"/></g><g stroke="#5B7A72" stroke-width="1.4" stroke-linecap="round" fill="none" opacity=".8"><path d="M60 38q1 7 0 13M36 52q6 2 11 0M82 74q5 3 10 2"/></g></svg>';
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
							<span class="fitx-opt__art"><?php echo $fitx_head_forehead; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Hai bên trán', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt fitx-opt--illustrated">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-loc" value="crown">
							<span class="fitx-opt__art"><?php echo $fitx_head_crown; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Đỉnh đầu', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt fitx-opt--illustrated">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-loc" value="all">
							<span class="fitx-opt__art"><?php echo $fitx_head_all; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Toàn đầu', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
					</div>
				</fieldset>

				<fieldset class="fitx-quiz__step" data-fit-quiz-step="2" hidden>
					<legend><?php echo esc_html( $fitx_q2 ); ?></legend>
					<div class="fitx-quiz__options">
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="mild">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M7 3q3 6 0 12M13 3q3 6 0 12M19 3q3 6 0 12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Rụng ít, chủ yếu thấy khi gội đầu', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="noticeable">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M6 3q3 7 0 14M12 3q3 7 0 14M18 3q3 7 0 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M5 20h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Rụng nhiều, thấy tóc trên lược và gối', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-sev" value="visible">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3q2 5 0 10M10 3q2 5 0 10M15 3q2 5 0 10M20 3q2 5 0 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="3 2" opacity=".75"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Tóc mỏng dần, bắt đầu thấy rõ da đầu', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
					</div>
				</fieldset>

				<fieldset class="fitx-quiz__step" data-fit-quiz-step="3" hidden>
					<legend><?php echo esc_html( $fitx_q3 ); ?></legend>
					<div class="fitx-quiz__options">
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="oily">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3s6 6.2 6 11a6 6 0 0 1-12 0c0-4.8 6-11 6-11Z" fill="currentColor"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Da đầu dầu, tóc bết nhanh', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="dry">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3s6 6.2 6 11a6 6 0 0 1-12 0c0-4.8 6-11 6-11Z" fill="none" stroke="currentColor" stroke-width="1.9"/><path d="M12 9v4M10.5 11.5h3M12 15.5v1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Da đầu khô, dễ ngứa', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
						</label>
						<label class="fitx-opt">
							<input type="radio" name="<?php echo esc_attr( $fitx_uid ); ?>-scalp" value="normal">
							<span class="fitx-opt__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3s6 6.2 6 11a6 6 0 0 1-12 0c0-4.8 6-11 6-11Z" fill="none" stroke="currentColor" stroke-width="1.9"/><path d="M6.5 14a5.5 5.5 0 0 0 11 0Z" fill="currentColor"/></svg></span>
							<span class="fitx-opt__label"><?php esc_html_e( 'Bình thường', 'fit-haircare' ); ?></span>
							<span class="fitx-opt__dot" aria-hidden="true"></span>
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
						<h3 tabindex="-1"><?php esc_html_e( 'Serum Phyto Boost — bước chuyên sâu cho da đầu', 'fit-haircare' ); ?></h3>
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

