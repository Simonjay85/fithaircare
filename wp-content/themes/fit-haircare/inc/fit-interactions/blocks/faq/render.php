<?php
/**
 * fit/faq render. Variables provided by bootstrap.php:
 * $attributes (array), $content (string — rendered fit/faq-item children),
 * $block (WP_Block).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fitx = isset( $attributes ) && is_array( $attributes ) ? $attributes : array();
$fitx_heading = ! empty( $fitx['heading'] ) ? $fitx['heading'] : __( 'Câu hỏi thường gặp', 'fit-haircare' );
$fitx_intro = isset( $fitx['intro'] ) ? $fitx['intro'] : __( 'Đội ngũ FIT sẽ giúp bạn đối chiếu sản phẩm và cách dùng.', 'fit-haircare' );
$fitx_contact_label = ! empty( $fitx['contactLabel'] ) ? $fitx['contactLabel'] : __( 'Liên hệ FIT', 'fit-haircare' );
$fitx_contact_path = ! empty( $fitx['contactUrl'] ) ? $fitx['contactUrl'] : '/lien-he/';
$fitx_contact_url = home_url( $fitx_contact_path );
?>
<section class="fitx fitx-faq wp-block-fit-faq" data-fit-faq>
	<div class="fitx__container fitx-faq__grid">
		<div class="fitx-faq__intro">
			<h2><?php echo esc_html( $fitx_heading ); ?></h2>
			<?php if ( $fitx_intro ) : ?><p><?php echo esc_html( $fitx_intro ); ?></p><?php endif; ?>
			<p><a class="fitx-faq__contact" href="<?php echo esc_url( $fitx_contact_url ); ?>"><?php echo esc_html( $fitx_contact_label ); ?></a></p>
		</div>
		<div class="fitx-faq__list" data-fit-faq-list>
			<?php echo isset( $content ) ? $content : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
		</div>
	</div>
	<noscript><style>.fitx-faq .fitx-faq__panel{display:block!important}.fitx-faq__icon{display:none!important}</style></noscript>
</section>
