<?php
/**
 * Template Name: FIT Pages — Chính sách đổi trả
 * Return-policy page (mockup: FIT_Haircare_Return_Policy_Page), slug doi-tra
 * or this template assigned to any page. Routed by the appended guide/policy
 * block in fit-pages/bootstrap.php.
 *
 * POLICY TERMS ARE NOT VERIFIED: tools/setup.php seeds doi-tra as a draft
 * ("Chờ FIT xác nhận nội dung chính thức") and no official FIT Vietnam
 * return terms were found in the repo or on the live site. Every specific
 * term below (window, opened-product rule, shipping cost, refund timing /
 * method) is therefore a clearly marked [Cần xác nhận: …] placeholder.
 * The owner MUST confirm/replace all placeholders before publishing.
 * If the editor has published real policy content on the page, it renders
 * verbatim in the "Nội dung chính sách" section and placeholders should be
 * removed in the same pass.
 *
 * Request form posts to admin-post.php (action fit_return_request, handler
 * fit_gp_return_request() in the appended bootstrap block; nonce + honeypot,
 * mails admin, stores nothing) — same pattern as the contact form.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

$fit_gp_contact = function_exists( 'fit_contact_details' ) ? fit_contact_details() : array(
	'phone'      => '0769 679 184',
	'phone_href' => 'tel:+84769679184',
	'address'    => '90/5 Yên Thế, phường Tân Sơn Hòa, TPHCM',
);
$fit_gp_status  = isset( $_GET['fit_return'] ) ? sanitize_key( wp_unslash( $_GET['fit_return'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag after redirect.

$fit_gp_support_links = array(
	array( 'Câu hỏi thường gặp', 'cau-hoi-thuong-gap' ),
	array( 'Chính sách đổi trả', 'doi-tra' ),
	array( 'Chính sách thanh toán', 'chinh-sach-thanh-toan' ),
	array( 'Chính sách vận chuyển', 'giao-hang' ),
	array( 'Chính sách bảo mật', 'chinh-sach-bao-mat' ),
	array( 'Điều khoản sử dụng', 'dieu-khoan' ),
	array( 'Liên hệ hỗ trợ', 'lien-he' ),
);

$fit_gp_faq = array(
	array( 'Tôi có thể đổi trả trong những trường hợp nào?', 'Các trường hợp áp dụng được liệt kê ở mục “Điều kiện đổi trả” phía trên. [Cần xác nhận: danh sách trường hợp chính thức trước khi công bố.]' ),
	array( 'Sản phẩm đã mở nắp có được đổi trả không?', '[Cần xác nhận: quy định chính thức đối với sản phẩm đã mở nắp / đã sử dụng.] Trong lúc chờ xác nhận, vui lòng liên hệ FIT qua số ' . $fit_gp_contact['phone'] . ' để được hướng dẫn theo từng trường hợp.' ),
	array( 'Tôi cần cung cấp những thông tin gì khi gửi yêu cầu?', 'Mã đơn hàng hoặc thông tin xác nhận đơn, hình ảnh sản phẩm và bao bì thể hiện rõ tình trạng, cùng mô tả ngắn gọn lý do đổi trả.' ),
	array( 'Làm thế nào để gửi yêu cầu đổi trả?', 'Điền biểu mẫu “Gửi yêu cầu” ở cuối trang này, hoặc liên hệ FIT qua điện thoại/Zalo ' . $fit_gp_contact['phone'] . '. Đội ngũ FIT sẽ xác nhận thông tin và hướng dẫn các bước tiếp theo.' ),
	array( 'Tôi sẽ nhận sản phẩm thay thế như thế nào?', '[Cần xác nhận: cách thức và thời gian gửi sản phẩm thay thế, chi phí vận chuyển hai chiều.]' ),
	array( 'Nếu không còn sản phẩm để đổi, tôi có được hoàn tiền không?', '[Cần xác nhận: điều kiện hoàn tiền, phương thức hoàn và thời gian xử lý chính thức.]' ),
);
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-gp fit-gp--policy">
	<?php while ( have_posts() ) : the_post(); ?>
<?php fit_native_cut( 'hero' ); ?>
		<section class="fit-gp-hero fit-gp-hero--policy" aria-labelledby="fit-gp-policy-title">
			<div class="fit-gp__wrap fit-gp-hero__grid">
				<div>
					<?php fit_breadcrumbs( array( array( 'Hỗ trợ', fit_page_url( 'lien-he' ) ), array( 'Chính sách đổi trả', null ) ) ); ?>
					<h1 id="fit-gp-policy-title">Chính sách đổi trả</h1>
					<p class="fit-gp-hero__lead">Hỗ trợ đổi trả minh bạch, thuận tiện để bạn yên tâm trải nghiệm sản phẩm FIT.</p>
					<a class="fit-gp__btn" href="#gui-yeu-cau-doi-tra">Gửi yêu cầu đổi trả</a>
				</div>
				<figure class="fit-gp-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/ice.webp' ) ); ?>" alt="Ba sản phẩm FIT Haircare trên nền băng xanh" width="1881" height="836" fetchpriority="high" decoding="async">
				</figure>
			</div>
		</section>

<?php fit_native_cut( 'terms' ); ?>
		<div class="fit-gp__wrap fit-gp__section">
			<div class="fit-gp-policy">
				<aside class="fit-gp-side" aria-label="Trung tâm hỗ trợ">
					<h2>Trung tâm hỗ trợ</h2>
					<nav aria-label="Trang hỗ trợ">
						<ul>
							<?php foreach ( $fit_gp_support_links as $fit_gp_link ) : ?>
								<?php if ( 'doi-tra' === $fit_gp_link[1] ) : ?>
									<li class="is-current"><span aria-current="page"><?php echo esc_html( $fit_gp_link[0] ); ?></span></li>
								<?php else : ?>
									<li><a href="<?php echo esc_url( fit_page_url( $fit_gp_link[1] ) ); ?>"><?php echo esc_html( $fit_gp_link[0] ); ?></a></li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</nav>
					<div class="fit-gp-side__contact">
						<p><strong>Cần hỗ trợ trực tiếp?</strong></p>
						<p><?php echo esc_html( $fit_gp_contact['address'] ); ?></p>
						<p>Phân phối tại Việt Nam: Genstone Beauty · <a href="mailto:fitvn@genstone.vn">fitvn@genstone.vn</a></p>
						<p>Điện thoại / Zalo: <a href="<?php echo esc_url( $fit_gp_contact['phone_href'] ); ?>"><?php echo esc_html( $fit_gp_contact['phone'] ); ?></a></p>
					</div>
				</aside>

				<div class="fit-gp-policy__body">
					<section aria-labelledby="fit-gp-conditions-title">
						<h2 id="fit-gp-conditions-title">Điều kiện đổi trả</h2>
						<p>FIT luôn mong muốn mang đến trải nghiệm tốt nhất cho khách hàng. Chính sách đổi trả được xây dựng nhằm hỗ trợ bạn trong những trường hợp sản phẩm chưa đáp ứng kỳ vọng hoặc gặp vấn đề trong quá trình nhận hàng.</p>
						<p>Bạn có thể gửi yêu cầu đổi trả trong các trường hợp phù hợp sau:</p>
						<ul>
							<li>Sản phẩm nhận được bị lỗi, hư hỏng, rò rỉ hoặc không thể sử dụng.</li>
							<li>Sản phẩm giao không đúng so với đơn đặt hàng (sai sản phẩm, sai phiên bản).</li>
							<li>Sản phẩm còn nguyên vẹn, đầy đủ bao bì, nhãn mác và phụ kiện đi kèm.</li>
							<li><span class="fit-gp-placeholder">[Cần xác nhận: thời hạn gửi yêu cầu đổi trả, tính từ ngày nhận hàng]</span></li>
							<li><span class="fit-gp-placeholder">[Cần xác nhận: sản phẩm đã mở nắp / đã dùng thử có được đổi trả không, và giới hạn nếu có]</span></li>
						</ul>
						<figure class="fit-gp-policy__media">
							<img src="<?php echo esc_url( fit_asset_url( 'images/ritual-shampoo.webp' ) ); ?>" alt="Dầu gội FIT Active Shampoo" width="724" height="724" loading="lazy" decoding="async">
						</figure>
					</section>

					<section aria-labelledby="fit-gp-prepare-title">
						<h2 id="fit-gp-prepare-title">Thông tin cần chuẩn bị</h2>
						<p>Để quá trình đổi trả được xử lý nhanh chóng, bạn vui lòng chuẩn bị:</p>
						<ul>
							<li>Mã đơn hàng hoặc thông tin xác nhận đơn.</li>
							<li>Hình ảnh sản phẩm và bao bì (thể hiện rõ tình trạng và vấn đề gặp phải).</li>
							<li>Mô tả ngắn gọn về lý do đổi trả.</li>
						</ul>
					</section>

					<section aria-labelledby="fit-gp-process-title">
						<h2 id="fit-gp-process-title">Quy trình xử lý</h2>
						<p>Yêu cầu đổi trả của bạn sẽ được tiếp nhận và xử lý theo các bước sau:</p>
						<div class="fit-gp-process">
							<article class="fit-gp-process__step">
								<p class="fit-gp-process__num" aria-hidden="true">1</p>
								<h3>Gửi yêu cầu</h3>
								<p>Cung cấp thông tin, hình ảnh và mô tả vấn đề qua biểu mẫu bên dưới hoặc liên hệ trực tiếp với FIT.</p>
							</article>
							<article class="fit-gp-process__step">
								<p class="fit-gp-process__num" aria-hidden="true">2</p>
								<h3>Xác nhận &amp; kiểm tra</h3>
								<p>FIT tiếp nhận, xác minh thông tin và kiểm tra tình trạng sản phẩm. <span class="fit-gp-placeholder">[Cần xác nhận: thời gian phản hồi / xác nhận]</span></p>
							</article>
							<article class="fit-gp-process__step">
								<p class="fit-gp-process__num" aria-hidden="true">3</p>
								<h3>Xử lý đổi trả</h3>
								<p>Sau khi xác nhận đủ điều kiện, FIT sẽ tiến hành đổi sản phẩm phù hợp cho bạn. <span class="fit-gp-placeholder">[Cần xác nhận: chi phí vận chuyển hai chiều do bên nào chịu]</span></p>
							</article>
						</div>
						<figure class="fit-gp-policy__media">
							<img src="<?php echo esc_url( fit_asset_url( 'images/quiz-hairline.webp' ) ); ?>" alt="Nam giới kiểm tra mái tóc trước gương" width="800" height="742" loading="lazy" decoding="async">
						</figure>
					</section>

					<section aria-labelledby="fit-gp-refund-title">
						<h2 id="fit-gp-refund-title">Hoàn tiền</h2>
						<p>Trong trường hợp không thể đổi sản phẩm thay thế (ví dụ: hết hàng), FIT sẽ hỗ trợ hoàn tiền cho bạn sau khi hoàn tất quá trình xác nhận đổi trả.</p>
						<ul>
							<li><span class="fit-gp-placeholder">[Cần xác nhận: phương thức hoàn tiền — về phương thức thanh toán ban đầu hay chuyển khoản]</span></li>
							<li><span class="fit-gp-placeholder">[Cần xác nhận: thời gian xử lý hoàn tiền sau khi xác nhận]</span></li>
							<li><span class="fit-gp-placeholder">[Cần xác nhận: hoàn toàn bộ hay một phần, phí vận chuyển có được hoàn không]</span></li>
						</ul>
					</section>

					<?php if ( trim( (string) get_the_content() ) ) : ?>
						<section aria-labelledby="fit-gp-official-title">
							<h2 id="fit-gp-official-title">Nội dung chính sách</h2>
							<div class="fit-prose">
								<?php the_content(); ?>
							</div>
						</section>
					<?php endif; ?>

					<section aria-labelledby="fit-gp-policy-faq-title">
						<h2 id="fit-gp-policy-faq-title">Câu hỏi thường gặp</h2>
						<?php if ( function_exists( 'do_blocks' ) && function_exists( 'fit_gp_faq_markup' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/faq' ) ) : ?>
							<?php echo do_blocks( fit_gp_faq_markup( 'Câu hỏi thường gặp', $fit_gp_faq ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</section>
				</div>
			</div>

<?php fit_native_cut( 'request' ); ?>
			<section class="fit-gp__section fit-gp-request" id="gui-yeu-cau-doi-tra" aria-labelledby="fit-gp-request-title">
				<div class="fit-gp-form-card">
					<figure class="fit-gp-form-card__media">
						<img src="<?php echo esc_url( fit_asset_url( 'images/hero-campaign.webp' ) ); ?>" alt="Nam giới cùng sản phẩm FIT Haircare" width="1600" height="901" loading="lazy" decoding="async">
					</figure>
					<div class="fit-gp-form-card__body">
						<h2 class="fit-gp__title" id="fit-gp-request-title">Gửi yêu cầu</h2>
						<p class="fit-gp__lead fit-gp-form-card__lead">Bạn cần hỗ trợ đổi trả? Hãy gửi yêu cầu cho FIT, đội ngũ của chúng tôi sẽ sớm liên hệ và hướng dẫn bạn các bước tiếp theo.</p>
						<?php if ( 'sent' === $fit_gp_status ) : ?>
							<p class="fit-gp-form__status fit-gp-form__status--sent" role="status">FIT đã nhận được yêu cầu của bạn. Đội ngũ hỗ trợ sẽ liên hệ lại qua email bạn đã cung cấp. Nếu cần gấp, vui lòng gọi <?php echo esc_html( $fit_gp_contact['phone'] ); ?>.</p>
						<?php elseif ( 'error' === $fit_gp_status ) : ?>
							<p class="fit-gp-form__status fit-gp-form__status--error" role="alert">Chưa gửi được yêu cầu. Vui lòng kiểm tra lại thông tin và thử lại, hoặc gọi <?php echo esc_html( $fit_gp_contact['phone'] ); ?> để được hỗ trợ trực tiếp.</p>
						<?php endif; ?>
						<form class="fit-gp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="fit_return_request">
							<?php wp_nonce_field( 'fit_return_request', 'fit_return_nonce' ); ?>
							<p class="fit-gp-form__hp" aria-hidden="true">
								<label for="fit-gp-website">Website</label>
								<input type="text" id="fit-gp-website" name="fit_return_website" tabindex="-1" autocomplete="off">
							</p>
							<label for="fit-gp-name">Họ và tên
								<input type="text" id="fit-gp-name" name="fit_return_name" placeholder="Nhập họ và tên của bạn" autocomplete="name" maxlength="120" required>
							</label>
							<label for="fit-gp-email">Email
								<input type="email" id="fit-gp-email" name="fit_return_email" placeholder="Nhập email của bạn" autocomplete="email" maxlength="160" required>
							</label>
							<label for="fit-gp-order">Mã đơn hàng
								<input type="text" id="fit-gp-order" name="fit_return_order" placeholder="Ví dụ: mã đơn trong email xác nhận" maxlength="60" required>
							</label>
							<label for="fit-gp-message">Nội dung yêu cầu
								<textarea id="fit-gp-message" name="fit_return_message" rows="4" placeholder="Mô tả ngắn gọn sản phẩm và vấn đề bạn gặp phải..." maxlength="4000" required></textarea>
							</label>
							<button class="fit-gp__btn" type="submit">Gửi yêu cầu</button>
							<p class="fit-gp__note">Thông tin bạn gửi chỉ dùng để xử lý yêu cầu đổi trả. Địa chỉ hỗ trợ: <?php echo esc_html( $fit_gp_contact['address'] ); ?> · <?php echo esc_html( $fit_gp_contact['phone'] ); ?>.</p>
						</form>
					</div>
				</div>
			</section>
		</div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
