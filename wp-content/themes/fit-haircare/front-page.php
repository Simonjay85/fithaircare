<?php
/** FIT Haircare storefront homepage. */

get_header();
$fit_contact = fit_contact_details();
$fit_steps   = fit_ritual_steps();
$fit_serum   = fit_catalog_product( 'serum' );
$fit_variant_ginger  = fit_contract_variant( 'shampoo', 'ginger' );
$fit_variant_oudwood = fit_contract_variant( 'shampoo', 'oudwood' );
$fit_quiz_products = array(
	'trio'  => fit_catalog_product( 'trio' ),
	'duo'   => fit_catalog_product( 'duo' ),
	'serum' => $fit_serum,
);
$fit_faq = array(
	array( 'Phyto Boost dùng khi nào?', 'Serum Phyto Boost dùng sáng và tối, massage nhẹ nhàng lên da đầu sau bước gội và xả. Đây là bước thứ ba trong quy trình, không thay thế dầu gội và dầu xả.' ),
	array( 'Dùng cho tóc dầu được không?', 'Được. Dầu gội và dầu xả Active có công thức tự điều chỉnh theo mọi loại tóc và dùng hằng ngày được. Serum Phyto Boost thoa trực tiếp lên da đầu, không cần xả lại. Nếu da đầu đang ngứa rát hoặc kích ứng, hãy nhắn FIT tư vấn trước khi dùng.' ),
	array( 'Nên kết hợp những sản phẩm nào?', 'Quy trình đầy đủ gồm ba bước: dầu gội Active để làm sạch, dầu xả Active để dưỡng thân tóc và serum Phyto Boost để chăm sóc da đầu. Bạn có thể bổ sung đúng bước còn thiếu, hoặc chọn bộ ba để dùng đủ ba bước với giá tiết kiệm hơn mua lẻ.' ),
);
$fit_step_panels = array(
	'shampoo'     => 'Làm sạch nhẹ nhàng mỗi ngày với caffeine, Seveov™ maca và OXY-FIT-10. Massage lên tóc ướt, xả sạch và lặp lại.',
	'conditioner' => 'Giúp tóc mềm mượt, chắc khỏe và dày hơn. Massage lên tóc ẩm sau khi gội, để 1–3 phút rồi xả sạch.',
	'serum'       => 'Serum chuyên sâu cho tóc thưa và dễ gãy rụng, hỗ trợ sợi tóc chắc khỏe và dày hơn. Massage nhẹ nhàng lên da đầu, dùng sáng và tối.',
);
?>
<main id="main-content" class="fit-main fit-main--home fh-home">
	<section class="fh-hero" aria-label="FIT Haircare cho tóc thưa ở nam giới">
		<div class="fit-container fh-hero__inner">
			<div class="fh-hero__copy">
				<p class="fh-eyebrow">FIT Haircare Vietnam</p>
				<h1>Chăm sóc tóc từ gốc</h1>
				<p class="fh-hero__lead">Giải pháp chăm sóc tóc nam theo quy trình rõ ràng: làm sạch, dưỡng thân tóc và chăm sóc da đầu đều đặn mỗi ngày.</p>
				<div class="fh-hero__actions">
					<a class="fh-button fh-button--gold" href="#lieu-trinh">Khám phá liệu trình <?php echo fit_icon( 'arrow' ); ?></a>
					<a class="fh-button fh-button--ghost" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm</a>
				</div>
			</div>
			<div class="fh-hero__visual">
				<img src="<?php echo esc_url( fit_asset_url( 'images/hero-serum-black.webp' ) ); ?>" alt="Serum FIT Phyto Boost 250 ml" fetchpriority="high" decoding="async">
			</div>
		</div>
	</section>

	<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/concern-selector"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>

	<section class="fh-quiz" id="lieu-trinh" aria-labelledby="fh-quiz-title">
		<div class="fit-container fh-quiz__grid">
			<div class="fh-quiz__side">
				<img class="fh-quiz__photo" src="<?php echo esc_url( fit_asset_url( 'images/quiz-hairline.webp' ) ); ?>" alt="Người đàn ông soi gương kiểm tra chân tóc" loading="lazy" decoding="async">
				<h2 id="fh-quiz-title">Tìm liệu trình phù hợp</h2>
				<div class="fh-quiz__progress" aria-hidden="true">
					<span class="is-on"></span><span></span><span></span>
				</div>
				<p class="fh-quiz__step-label" data-fh-step-label>Bước 1/3</p>
				<button type="button" class="fh-button fh-button--green fh-button--full" data-fh-quiz-next disabled>Tiếp tục <?php echo fit_icon( 'arrow' ); ?></button>
				<button type="button" class="fh-quiz__back" data-fh-quiz-back hidden>Làm lại</button>
				<p class="fh-quiz__note">Chỉ cần 3 câu hỏi ngắn về tình trạng tóc và da đầu của bạn.</p>
			</div>

			<form class="fh-quiz__panel" data-fh-quiz novalidate>
				<fieldset class="fh-quiz__step" data-fh-step="1">
					<legend>Bạn thấy tóc thưa ở đâu?</legend>
					<div class="fh-quiz__options fh-quiz__options--heads">
						<label class="fh-opt">
							<input type="radio" name="fh-loc" value="forehead">
							<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320"/><ellipse cx="50" cy="85" rx="29" ry="15" fill="#E9C09A"/><ellipse cx="25" cy="74" rx="13" ry="11" fill="#E9C09A"/><ellipse cx="75" cy="74" rx="13" ry="11" fill="#E9C09A"/></svg>
							<span>Hai bên trán</span>
						</label>
						<label class="fh-opt">
							<input type="radio" name="fh-loc" value="crown">
							<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320"/><circle cx="50" cy="35" r="12" fill="#E9C09A"/></svg>
							<span>Đỉnh đầu</span>
						</label>
						<label class="fh-opt">
							<input type="radio" name="fh-loc" value="all">
							<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="40" fill="#E9C09A"/><circle cx="50" cy="50" r="40" fill="#2B2320" opacity=".2"/><g stroke="#2B2320" stroke-width="3.5" stroke-linecap="round" fill="none" opacity=".85"><path d="M32 26q5 9 0 18"/><path d="M50 18q5 10 0 20"/><path d="M68 26q5 9 0 18"/><path d="M26 52q8 4 16 2"/><path d="M58 52q8 2 16-2"/><path d="M42 68q6 6 14 5"/></g></svg>
							<span>Toàn đầu</span>
						</label>
					</div>
				</fieldset>

				<fieldset class="fh-quiz__step" data-fh-step="2" hidden>
					<legend>Mức độ rụng của bạn thế nào?</legend>
					<div class="fh-quiz__options">
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="mild"><span>Rụng ít, chủ yếu thấy khi gội đầu</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="noticeable"><span>Rụng nhiều, thấy tóc trên lược và gối</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-sev" value="visible"><span>Tóc mỏng dần, bắt đầu thấy rõ da đầu</span></label>
					</div>
				</fieldset>

				<fieldset class="fh-quiz__step" data-fh-step="3" hidden>
					<legend>Da đầu của bạn thuộc loại nào?</legend>
					<div class="fh-quiz__options">
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="oily"><span>Da đầu dầu, tóc bết nhanh</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="dry"><span>Da đầu khô, dễ ngứa</span></label>
						<label class="fh-opt fh-opt--text"><input type="radio" name="fh-scalp" value="normal"><span>Bình thường</span></label>
					</div>
				</fieldset>

				<div class="fh-quiz__result" data-fh-result hidden>
					<p class="fh-eyebrow fh-eyebrow--green">Lộ trình gợi ý cho bạn</p>
					<p class="fh-quiz__result-note" data-fh-result-note></p>
					<div class="fh-quiz__result-variant" data-fh-result-for="trio" hidden>
						<h3>Bộ ba chăm sóc tóc FIT</h3>
						<p>Đủ ba bước gội, xả và serum cho lộ trình chăm sóc da đầu đầy đủ nhất.</p>
						<?php if ( $fit_quiz_products['trio'] ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $fit_quiz_products['trio']->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'trio' ) ); ?>">Xem Bộ ba <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
					<div class="fh-quiz__result-variant" data-fh-result-for="serum" hidden>
						<h3>Serum FIT Phyto Boost</h3>
						<p>Bước chuyên sâu cho da đầu, dùng sáng và tối sau khi gội xả.</p>
						<?php if ( $fit_quiz_products['serum'] ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $fit_quiz_products['serum']->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">Xem Serum Phyto Boost <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
					<div class="fh-quiz__result-variant" data-fh-result-for="duo" hidden>
						<h3>Bộ đôi Active Gội + Xả</h3>
						<p>Bắt đầu nhẹ nhàng với bước làm sạch và dưỡng thân tóc dùng hằng ngày.</p>
						<?php if ( $fit_quiz_products['duo'] ) : ?><p class="fh-quiz__result-price fit-price"><?php echo wp_kses_post( $fit_quiz_products['duo']->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green" href="<?php echo esc_url( fit_group_product_url( 'duo' ) ); ?>">Xem Bộ đôi <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</div>
			</form>
		</div>
	</section>

	<section class="fh-article" aria-labelledby="fh-article-title">
		<div class="fit-container">
			<div class="fh-article__grid">
				<div class="fh-article__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/follicle.webp' ) ); ?>" alt="Minh họa nang tóc dưới da đầu" loading="lazy" decoding="async">
				</div>
				<div class="fh-article__copy">
					<p class="fh-eyebrow fh-eyebrow--green">FIT Haircare</p>
					<h2 id="fh-article-title">Hiểu về nang tóc</h2>
					<p>Tìm hiểu chu kỳ phát triển của tóc và cách chăm sóc da đầu đúng cách mỗi ngày.</p>
					<a class="fh-textlink" href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Đọc bài viết <?php echo fit_icon( 'arrow' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<section class="fh-steps" id="quy-trinh" aria-labelledby="fh-steps-title" data-fh-steps>
		<div class="fit-container">
			<h2 id="fh-steps-title">Ba bước chăm sóc tóc</h2>
			<div class="fh-steps__tabs" role="tablist" aria-label="Ba bước chăm sóc tóc">
				<button type="button" role="tab" id="fh-tab-shampoo" aria-controls="fh-step-shampoo" aria-selected="false" data-fh-tab="shampoo"><span>01</span> Gội</button>
				<button type="button" role="tab" id="fh-tab-conditioner" aria-controls="fh-step-conditioner" aria-selected="false" data-fh-tab="conditioner"><span>02</span> Xả</button>
				<button type="button" role="tab" id="fh-tab-serum" aria-controls="fh-step-serum" aria-selected="true" data-fh-tab="serum"><span>03</span> Dưỡng</button>
			</div>
			<?php foreach ( $fit_steps as $fit_step_key => $fit_step ) : ?>
			<div role="tabpanel" id="fh-step-<?php echo esc_attr( $fit_step_key ); ?>" aria-labelledby="fh-tab-<?php echo esc_attr( $fit_step_key ); ?>" data-fh-panel="<?php echo esc_attr( $fit_step_key ); ?>"<?php echo 'serum' === $fit_step_key ? '' : ' hidden'; ?>>
				<div class="fh-steps__grid">
					<div class="fh-steps__media"><img src="<?php echo esc_url( fit_asset_url( 'images/ritual-' . $fit_step_key . '.webp' ) ); ?>" alt="" loading="lazy" decoding="async"></div>
					<div class="fh-steps__copy">
						<p class="fh-eyebrow fh-eyebrow--green">FIT Haircare</p>
						<h3><?php echo esc_html( $fit_step['name'] ); ?></h3>
						<p><?php echo esc_html( $fit_step_panels[ $fit_step_key ] ); ?></p>
						<a class="fh-watch" href="<?php echo esc_url( fit_group_product_url( $fit_step_key ) ); ?>"><span class="fh-watch__icon"><?php echo fit_icon( 'play' ); ?></span> Xem hướng dẫn</a>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="fh-products" aria-labelledby="fh-products-title">
		<div class="fit-container">
			<header class="fh-products__head">
				<h2 id="fh-products-title">Bộ giải pháp chăm sóc tóc toàn diện cho nam</h2>
				<a class="fh-textlink" href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
			</header>
			<div class="fh-products__grid">
				<article class="fh-card">
					<a class="fh-card__media" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( fit_asset_url( 'images/card-serum.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
					</a>
					<div class="fh-card__body">
						<h3><a href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">FIT Phyto Boost</a></h3>
						<p class="fh-card__meta">250 ml</p>
						<?php if ( $fit_serum ) : ?><p class="fh-card__price fit-price"><?php echo wp_kses_post( $fit_serum->get_price_html() ); ?></p><?php endif; ?>
						<?php if ( $fit_serum && $fit_serum->is_purchasable() && $fit_serum->is_in_stock() ) : ?>
							<a href="<?php echo esc_url( $fit_serum->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( (string) $fit_serum->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $fit_serum->get_sku() ); ?>" class="fh-button fh-button--green fh-button--full ajax_add_to_cart product_type_simple" rel="nofollow" aria-label="Thêm FIT Phyto Boost vào giỏ hàng">Thêm vào giỏ <span aria-hidden="true">+</span></a>
						<?php else : ?>
							<a class="fh-button fh-button--green fh-button--full" href="<?php echo esc_url( fit_group_product_url( 'serum' ) ); ?>">Xem sản phẩm <?php echo fit_icon( 'arrow' ); ?></a>
						<?php endif; ?>
					</div>
				</article>

				<?php
				$fit_home_cards = array(
					array( 'ginger', 'Active Shampoo Ginger', 'card-shampoo-ginger.webp', $fit_variant_ginger ),
					array( 'oudwood', 'Active Shampoo Oudwood', 'card-shampoo-oudwood.webp', $fit_variant_oudwood ),
				);
				foreach ( $fit_home_cards as $fit_home_card ) :
					$fit_card_url = fit_group_product_url( 'shampoo', $fit_home_card[0] );
					?>
				<article class="fh-card">
					<a class="fh-card__media" href="<?php echo esc_url( $fit_card_url ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( fit_asset_url( 'images/' . $fit_home_card[2] ) ); ?>" alt="" loading="lazy" decoding="async">
					</a>
					<div class="fh-card__body">
						<h3><a href="<?php echo esc_url( $fit_card_url ); ?>"><?php echo esc_html( $fit_home_card[1] ); ?></a></h3>
						<p class="fh-card__meta">250 ml</p>
						<?php if ( $fit_home_card[3] && $fit_home_card[3]->get_price_html() ) : ?><p class="fh-card__price fit-price"><?php echo wp_kses_post( $fit_home_card[3]->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green fh-button--full" href="<?php echo esc_url( $fit_card_url ); ?>">Chọn hương này <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</article>
				<?php endforeach; ?>
				<?php $fit_conditioner = fit_catalog_product( 'conditioner' ); ?>
				<article class="fh-card">
					<a class="fh-card__media" href="<?php echo esc_url( fit_group_product_url( 'conditioner' ) ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( fit_asset_url( 'images/product-conditioner.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
					</a>
					<div class="fh-card__body">
						<h3><a href="<?php echo esc_url( fit_group_product_url( 'conditioner' ) ); ?>"><?php echo esc_html( $fit_conditioner ? $fit_conditioner->get_name() : 'Active Conditioner' ); ?></a></h3>
						<p class="fh-card__meta">250 ml</p>
						<?php if ( $fit_conditioner && $fit_conditioner->get_price_html() ) : ?><p class="fh-card__price fit-price"><?php echo wp_kses_post( $fit_conditioner->get_price_html() ); ?></p><?php endif; ?>
						<a class="fh-button fh-button--green fh-button--full" href="<?php echo esc_url( fit_group_product_url( 'conditioner' ) ); ?>">Chọn hương này <?php echo fit_icon( 'arrow' ); ?></a>
					</div>
				</article>
			</div>
		</div>
	</section>

	<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/science-band"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
	<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/articles-latest"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>
	<?php echo do_blocks( '<!-- wp:pattern {"slug":"fit-haircare/trust-row"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- registered pattern markup. ?>

	<section class="fh-faq" aria-labelledby="fh-faq-title">
		<div class="fit-container fh-faq__grid">
			<div class="fh-faq__intro">
				<h2 id="fh-faq-title">Câu hỏi thường gặp</h2>
				<p>Chưa thấy câu trả lời bạn cần? <a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ FIT</a> — đội ngũ sẽ giúp bạn đối chiếu sản phẩm và cách dùng.</p>
			</div>
			<div class="fit-accordion">
				<?php foreach ( $fit_faq as $fit_qa ) : ?>
					<details>
						<summary><?php echo esc_html( $fit_qa[0] ); ?> <?php echo fit_icon( 'plus' ); ?></summary>
						<p><?php echo esc_html( $fit_qa[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

