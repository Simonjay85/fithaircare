<?php
/**
 * Contact page body (/lien-he/), shared by fit-pages/templates/fit-pages-contact.php
 * (live route) and page-lien-he.php (fallback) so both render the same design.
 *
 * Contact facts come from fit_contact_details() — the real address is used
 * everywhere, including the map/directions. The form posts to admin-post.php
 * (action fit_contact_request, handler in fit-pages/bootstrap.php) and mails
 * the site admin; there is no public support email to display, so the
 * "Email hỗ trợ" row anchors to the form instead.
 *
 * The editor body is intentionally not rendered in this design (mockup has
 * no slot for it); stored DB content is untouched.
 *
 * @package Fit_Haircare
 */

$fp_contact = fit_contact_details();
$fp_status  = isset( $_GET['fit_contact'] ) ? sanitize_key( wp_unslash( $_GET['fit_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag after redirect.
$fp_topics  = array(
	'tu-van-san-pham'  => 'Tư vấn sản phẩm',
	'ho-tro-don-hang'  => 'Hỗ trợ đơn hàng',
	'gop-y-san-pham'   => 'Góp ý sản phẩm',
	'khac'             => 'Khác',
);
$fp_maps_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'FIT Haircare, ' . $fp_contact['address'] );
?>
<?php fit_native_cut( '+contact' ); ?>
<div class="fpc">
<?php fit_native_cut( 'hero' ); ?>
	<section class="fpc-hero" aria-labelledby="fpc-hero-title">
		<div class="fit-container fpc-hero__inner">
			<div class="fpc-hero__copy">
				<p class="fpc-eyebrow">FIT Haircare Việt Nam</p>
				<h1 id="fpc-hero-title">Liên hệ với FIT</h1>
				<p class="fpc-hero__lead">Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn trong hành trình chăm sóc tóc và da đầu khoa học.</p>
				<div class="fpc-hero__actions" aria-label="Liên hệ nhanh với FIT">
					<a class="fpc-btn-gold" href="<?php echo esc_url( $fp_contact['phone_href'] ); ?>" aria-label="Gọi FIT qua số <?php echo esc_attr( $fp_contact['phone'] ); ?>"><?php echo fit_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> Gọi FIT</a>
					<a class="fpc-btn-outline" href="<?php echo esc_url( $fp_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn Zalo <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
			</div>
			<figure class="fpc-hero__media" aria-hidden="true">
				<img src="<?php echo esc_url( fit_asset_url( 'images/product-shampoo.webp' ) ); ?>" alt="" width="720" height="720" fetchpriority="high" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'methods' ); ?>
	<section class="fpc-section fit-container" aria-labelledby="fpc-methods-title">
		<div class="fit-contact-grid fpc-grid">
			<div class="fpc-methods">
				<p class="fpc-eyebrow">Hỗ trợ từ FIT</p>
				<h2 id="fpc-methods-title">Các cách liên hệ</h2>
				<p class="fpc-intro">Lựa chọn phương thức phù hợp để nhận tư vấn, giải đáp và hỗ trợ nhanh chóng từ đội ngũ FIT.</p>

				<ul class="fpc-method-list">
					<li class="fpc-method">
						<span class="fpc-method__icon"><?php echo fit_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h3>Điện thoại &amp; Zalo</h3>
							<p>Gọi trực tiếp hoặc nhắn Zalo để được tư vấn sản phẩm, cách dùng và hỗ trợ đơn hàng.</p>
							<p class="fpc-method__links">
								<a href="<?php echo esc_url( $fp_contact['zalo'] ); ?>" target="_blank" rel="noopener">Nhắn Zalo</a>
								<span aria-hidden="true">·</span>
								<a href="<?php echo esc_url( $fp_contact['facebook'] ); ?>" target="_blank" rel="noopener">Facebook</a>
								<span aria-hidden="true">·</span>
								<a href="<?php echo esc_url( $fp_contact['phone_href'] ); ?>"><?php echo esc_html( $fp_contact['phone'] ); ?></a>
							</p>
						</div>
					</li>
					<li class="fpc-method">
						<span class="fpc-method__icon">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
						</span>
						<div>
							<h3>Gửi yêu cầu trực tuyến</h3>
							<p>Dùng biểu mẫu để gửi câu hỏi hoặc góp ý; FIT sẽ liên hệ lại qua email bạn cung cấp.</p>
							<p class="fpc-method__links"><a href="#gui-yeu-cau">Mở biểu mẫu liên hệ</a></p>
						</div>
					</li>
					<li class="fpc-method">
						<span class="fpc-method__icon"><?php echo fit_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h3>Đến trực tiếp</h3>
							<p>Ghé thăm không gian trải nghiệm FIT tại địa chỉ bên dưới.</p>
							<p class="fpc-method__links"><a href="#ban-do"><?php echo esc_html( $fp_contact['address'] ); ?></a></p>
						</div>
					</li>
				</ul>

				<a class="fpc-order-card" href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">
					<span class="fpc-order-card__icon" aria-hidden="true"><?php echo fit_icon( 'box' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="fpc-order-card__copy"><strong>Đã có đơn hàng?</strong><span>Tra cứu trạng thái xử lý và giao hàng bằng mã đơn của bạn.</span></span>
					<span class="fpc-order-card__go">Tra cứu ngay <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			</div>

			<div class="fpc-form-card" id="gui-yeu-cau">
				<h2>Gửi yêu cầu cho FIT</h2>
				<p class="fpc-form-card__intro">Điền thông tin bên dưới để đội ngũ của chúng tôi liên hệ và hỗ trợ bạn trong thời gian sớm nhất.</p>

				<?php if ( 'sent' === $fp_status ) : ?>
					<p class="fpc-notice fpc-notice--success" role="status">Cảm ơn bạn! Yêu cầu đã được gửi đến FIT. Đội ngũ sẽ liên hệ lại qua email bạn đã cung cấp trong thời gian sớm nhất.</p>
				<?php elseif ( 'error' === $fp_status ) : ?>
					<p class="fpc-notice fpc-notice--error" role="alert">Yêu cầu chưa gửi được. Bạn kiểm tra lại thông tin rồi thử lại, hoặc nhắn FIT qua Zalo <?php echo esc_html( $fp_contact['phone'] ); ?> để được hỗ trợ ngay.</p>
				<?php endif; ?>

				<form class="fpc-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="fit_contact_request">
					<?php wp_nonce_field( 'fit_contact_request', 'fit_contact_nonce' ); ?>
					<p class="fpc-honeypot" aria-hidden="true">
						<label for="fpc-website">Trang web</label>
						<input type="text" id="fpc-website" name="fit_contact_website" tabindex="-1" autocomplete="off">
					</p>

					<p class="fpc-field">
						<label for="fpc-name">Họ và tên <span aria-hidden="true">*</span></label>
						<input type="text" id="fpc-name" name="fit_contact_name" placeholder="Nhập họ và tên của bạn" autocomplete="name" maxlength="120" required>
					</p>
					<p class="fpc-field">
						<label for="fpc-email">Email <span aria-hidden="true">*</span></label>
						<input type="email" id="fpc-email" name="fit_contact_email" placeholder="Nhập email của bạn" autocomplete="email" maxlength="160" required>
					</p>
					<p class="fpc-field">
						<label for="fpc-topic">Chủ đề <span aria-hidden="true">*</span></label>
						<select id="fpc-topic" name="fit_contact_topic" required>
							<option value="" disabled selected>Chọn chủ đề</option>
							<?php foreach ( $fp_topics as $fp_value => $fp_label ) : ?>
								<option value="<?php echo esc_attr( $fp_value ); ?>"><?php echo esc_html( $fp_label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p class="fpc-field">
						<label for="fpc-message">Lời nhắn <span aria-hidden="true">*</span></label>
						<textarea id="fpc-message" name="fit_contact_message" rows="4" placeholder="Nhập nội dung bạn muốn gửi đến FIT..." maxlength="4000" required></textarea>
					</p>
					<button class="fpc-submit" type="submit">Gửi yêu cầu</button>
				</form>
			</div>
		</div>
	</section>

<?php fit_native_cut( 'message' ); ?>
	<section class="fpc-message-section" aria-labelledby="fpc-message-title">
		<div class="fpc-message-section__intro">
			<p class="fpc-eyebrow">Nhắn cho FIT</p>
			<h2 id="fpc-message-title">Mẫu tin nhắn</h2>
			<p>Nêu tên sản phẩm và câu hỏi chính để đội ngũ FIT hiểu bạn cần hỗ trợ điều gì.</p>
			<p class="fpc-message-note">Với đơn hàng, chỉ chia sẻ mã đơn và thông tin cần thiết qua kênh chính thức. Không gửi mật khẩu, mã OTP hay thông tin thẻ.</p>
		</div>
		<div class="fpc-message-templates">
			<article class="fpc-message-template"><span>Tư vấn sản phẩm</span><p>“Mình đang xem [tên sản phẩm], [dung tích], bản [Gừng/Trầm]. Mình muốn hỏi [câu hỏi cụ thể].”</p></article>
			<article class="fpc-message-template"><span>Hỏi cách sử dụng</span><p>“Mình đang dùng [tên sản phẩm]. Mình muốn hỏi về bước [gội/xả/dưỡng] và [điều còn phân vân].”</p></article>
			<article class="fpc-message-template"><span>Hỗ trợ đơn hàng</span><p>“Mã đơn của mình là [mã đơn]. Mình cần hỗ trợ về [mô tả ngắn vấn đề].”</p></article>
		</div>
	</section>

<?php fit_native_cut( 'map' ); ?>
	<section class="fpc-section fit-container" id="ban-do" aria-labelledby="fpc-map-title">
		<p class="fpc-eyebrow">Địa chỉ của FIT</p>
		<h2 id="fpc-map-title">Tìm thấy FIT trên bản đồ</h2>
		<p class="fpc-intro fpc-intro--wide">Ghé thăm không gian trải nghiệm FIT để trực tiếp khám phá sản phẩm, liệu trình và nhận tư vấn cá nhân hóa từ đội ngũ chuyên gia.</p>

		<div class="fpc-map-grid">
			<div class="fpc-map" role="img" aria-label="Bản đồ minh họa vị trí FIT Haircare tại <?php echo esc_attr( $fp_contact['address'] ); ?>">
				<svg viewBox="0 0 800 520" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
					<rect width="800" height="520" fill="#edf1e4"/>
					<path d="M520 40c90-18 190 22 220 96 26 64-6 138-66 176-66 42-168 30-214-26-42-52-30-150 8-200 18-24 34-40 52-46Z" fill="#cfe0bd"/>
					<path d="M560 120c44-10 96 10 112 48 14 34-4 74-38 94-38 22-92 14-116-18-22-30-14-84 10-108 10-10 20-14 32-16Z" fill="#bcd3a4"/>
					<g fill="#e3e7d8">
						<rect x="36" y="36" width="120" height="86" rx="6"/>
						<rect x="196" y="28" width="96" height="70" rx="6"/>
						<rect x="60" y="300" width="130" height="92" rx="6"/>
						<rect x="250" y="380" width="110" height="84" rx="6"/>
						<rect x="600" y="360" width="140" height="96" rx="6"/>
					</g>
					<g fill="none" stroke="#d8dccb" stroke-linecap="round">
						<path d="M-20 210 C180 170 340 250 520 210 S760 150 830 170" stroke-width="34"/>
						<path d="M120 -20 C170 140 150 330 230 540" stroke-width="28"/>
						<path d="M430 -20 C400 150 470 320 420 540" stroke-width="24"/>
						<path d="M-20 430 C220 390 480 460 830 400" stroke-width="26"/>
						<path d="M640 -20 C600 160 680 330 640 540" stroke-width="20"/>
					</g>
					<g fill="none" stroke="#ffffff" stroke-linecap="round">
						<path d="M-20 210 C180 170 340 250 520 210 S760 150 830 170" stroke-width="26"/>
						<path d="M120 -20 C170 140 150 330 230 540" stroke-width="20"/>
						<path d="M430 -20 C400 150 470 320 420 540" stroke-width="16"/>
						<path d="M-20 430 C220 390 480 460 830 400" stroke-width="18"/>
						<path d="M640 -20 C600 160 680 330 640 540" stroke-width="13"/>
					</g>
					<text x="205" y="192" fill="#7a8471" font-size="17" font-weight="600" transform="rotate(4 205 192)">Đường Yên Thế</text>
					<text x="586" y="330" fill="#6d8560" font-size="16" font-weight="600">Tân Sơn Hòa</text>
					<g transform="translate(372 238)">
						<path d="M0 44C-26 16-34 2-34-14a34 34 0 1 1 68 0C34 2 26 16 0 44Z" fill="#0b3d2e"/>
						<text y="4" text-anchor="middle" fill="#ffffff" font-size="19" font-weight="700" letter-spacing="1">FIT</text>
					</g>
				</svg>
			</div>
			<aside class="fpc-map-card">
				<h3>FIT Haircare Việt Nam</h3>
				<p class="fpc-map-card__address">
					<?php echo fit_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $fp_contact['address'] ); ?><br>MST: <?php echo esc_html( $fp_contact['tax_id'] ); ?></span>
				</p>
				<p>Không gian trải nghiệm và tư vấn chăm sóc tóc khoa học dành cho nam giới.</p>
				<a class="fpc-btn-gold" href="<?php echo esc_url( $fp_maps_url ); ?>" target="_blank" rel="noopener">Chỉ đường <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</aside>
		</div>
	</section>

<?php fit_native_cut( 'faq' ); ?>
	<section class="fpc-section fit-container" aria-labelledby="fpc-faq-title">
		<p class="fpc-eyebrow">Câu hỏi thường gặp</p>
		<h2 id="fpc-faq-title">Bạn có thắc mắc?</h2>
		<p class="fpc-intro fpc-intro--wide">Dưới đây là một số câu hỏi phổ biến. Nếu bạn cần thêm thông tin, đừng ngần ngại liên hệ với FIT.</p>

		<div class="fpc-faq">
			<details>
				<summary>FIT có tư vấn tình trạng tóc và da đầu cá nhân hóa không?</summary>
				<p>Có. Bạn nhắn FIT qua Zalo hoặc gọi <?php echo esc_html( $fp_contact['phone'] ); ?>, đội ngũ sẽ hỏi về tình trạng tóc và da đầu của bạn để gợi ý sản phẩm, liệu trình và cách dùng phù hợp.</p>
			</details>
			<details>
				<summary>Tôi có thể nhận tư vấn sản phẩm phù hợp trực tuyến không?</summary>
				<p>Được. Bạn có thể nhận tư vấn trực tuyến qua Zalo, Facebook hoặc gửi yêu cầu bằng biểu mẫu trên trang này — đội ngũ FIT sẽ giúp bạn đối chiếu sản phẩm và cách dùng trước khi mua.</p>
			</details>
			<details>
				<summary>Thời gian phản hồi yêu cầu liên hệ là bao lâu?</summary>
				<p>FIT cố gắng phản hồi sớm nhất có thể trong giờ làm việc. Nếu cần hỗ trợ gấp về đơn hàng, bạn gọi hoặc nhắn Zalo <?php echo esc_html( $fp_contact['phone'] ); ?> để được xử lý nhanh hơn.</p>
			</details>
			<details>
				<summary>Tôi có thể theo dõi đơn hàng ở đâu?</summary>
				<p>Dùng mã đơn để <a href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">tra cứu trạng thái xử lý và giao hàng</a> trực tuyến.</p>
			</details>
			<details>
				<summary>Tôi có thể góp ý hoặc phản hồi về sản phẩm ở đâu?</summary>
				<p>Bạn gửi góp ý qua biểu mẫu trên trang này (chọn chủ đề “Góp ý sản phẩm”), hoặc nhắn trực tiếp qua Zalo và Facebook của FIT. Mọi phản hồi đều được đội ngũ ghi nhận để cải thiện sản phẩm và dịch vụ.</p>
			</details>
		</div>
	</section>

<?php fit_native_cut( 'band' ); ?>
	<section class="fpc-band" aria-labelledby="fpc-band-title">
		<div class="fit-container fpc-band__inner">
			<div class="fpc-band__copy">
				<p class="fpc-eyebrow">Khám phá FIT</p>
				<h2 id="fpc-band-title">Đang cân nhắc sản phẩm?</h2>
				<p>Xem các sản phẩm đang có hoặc đối chiếu hai phiên bản Gừng và Trầm trước khi chọn quy trình chăm sóc tóc.</p>
				<div class="fpc-band__actions">
					<a class="fpc-btn-gold" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem sản phẩm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fpc-btn-outline" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh Gừng &amp; Trầm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fpc-band__contact" href="#gui-yeu-cau">Muốn được tư vấn? Gửi yêu cầu</a>
				</div>
			</div>
			<figure class="fpc-band__media" aria-hidden="true">
				<img src="<?php echo esc_url( fit_asset_url( 'images/hero-campaign.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'trust' ); ?>
	<section class="fpc-trust fit-container" aria-label="Cam kết của FIT">
		<div class="fpc-trust__item">
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M10 3h4M10 3v5.2L4.8 18a2 2 0 0 0 1.8 3h10.8a2 2 0 0 0 1.8-3L14 8.2V3"/><path d="M7.5 14h9"/></svg>
			<h3>Tư vấn chuyên sâu</h3>
			<p>Dựa trên khoa học về tóc và da đầu của nam giới.</p>
		</div>
		<div class="fpc-trust__item">
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3l7 2.5V11c0 4.8-3 8.4-7 10-4-1.6-7-5.2-7-10V5.5L12 3Z"/><path d="m9 11.5 2.2 2.2L15.5 9.5"/></svg>
			<h3>Sản phẩm chính hãng</h3>
			<p>Cam kết 100% từ FIT Haircare Việt Nam.</p>
		</div>
		<div class="fpc-trust__item">
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="1.6"/><rect x="17" y="13" width="4" height="6" rx="1.6"/><path d="M19 19a3 3 0 0 1-3 3h-3"/></svg>
			<h3>Hỗ trợ tin cậy</h3>
			<p>Đồng hành trước, trong và sau khi bạn sử dụng sản phẩm.</p>
		</div>
	</section>
<?php fit_native_cut( '-contact' ); ?>
</div>
