<?php
/**
 * fit/faq-item render. Variables provided by bootstrap.php:
 * $attributes (array), $content (string — rendered answer blocks),
 * $block (WP_Block).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fitx = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$fitx_question = isset( $fitx['question'] ) && trim( (string) $fitx['question'] ) !== '' ? $fitx['question'] : __( 'Câu hỏi', 'fit-haircare' );
$fitx_uid = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'fit-faq-' ) : uniqid( 'fit-faq-' );
$fitx_plus = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
?>
<div class="fitx-faq__item" data-fit-faq-item>
	<h3 class="fitx-faq__head">
		<button type="button" class="fitx-faq__button" id="<?php echo esc_attr( $fitx_uid ); ?>-btn" aria-expanded="false" aria-controls="<?php echo esc_attr( $fitx_uid ); ?>-panel">
			<span class="fitx-faq__question"><?php echo esc_html( $fitx_question ); ?></span>
			<span class="fitx-faq__icon" aria-hidden="true"><?php echo $fitx_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?></span>
		</button>
	</h3>
	<div class="fitx-faq__panel" id="<?php echo esc_attr( $fitx_uid ); ?>-panel" role="region" aria-labelledby="<?php echo esc_attr( $fitx_uid ); ?>-btn" hidden>
		<div class="fitx-faq__answer">
			<?php echo isset( $content ) ? $content : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
		</div>
	</div>
</div>
