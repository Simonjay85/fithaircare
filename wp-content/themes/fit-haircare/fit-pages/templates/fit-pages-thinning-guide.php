<?php
/**
 * Template Name: FIT Pages — Chăm sóc tóc thưa
 * Men's thinning-hair guide (mockup: FIT_Haircare__Men_s_Thinning_Hair_Guide).
 * Educational, non-diagnostic copy only: no regrowth / hair-loss-reduction
 * promises and no hardcoded prices. Product steps resolve name + link from
 * WooCommerce via fit_catalog_product()/fit_group_product_url() and fall
 * back to the generic ritual names when a product is not published yet.
 * Product names, ingredients and usage follow the official FIT Haircare
 * Catalogue 2027 (VI) — 6 products, 250 ml, no prices in danh mục sản phẩm.
 * Study figures are attributed to that danh mục sản phẩm and softened (lab /
 * study context, no individual promise). Quiz and FAQ reuse the
 * fit/hair-quiz and fit/faq blocks (fit-interactions).
 * Routed by the appended guide/policy block in fit-pages/bootstrap.php
 * (slug cham-soc-toc-thua or this template assigned to any page).
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

$fit_gp_concerns = array(
	array(
		'image' => 'images/quiz-head-forehead.webp',
		'alt'   => 'Vùng trán và đường chân tóc của nam giới',
		'title' => 'Tóc trông mỏng, kém dày',
		'text'  => 'Khi mật độ tóc giảm, mái tóc trông thưa hơn và thiếu độ bồng bềnh, nhất là ở vùng trán và đỉnh đầu.',
	),
	array(
		'image' => 'images/quiz-head-crown.webp',
		'alt'   => 'Vùng đỉnh đầu với mật độ tóc thưa hơn',
		'title' => 'Dễ bết và xẹp',
		'text'  => 'Tóc thưa thường nhanh bết và xẹp xuống da đầu, khó giữ được cảm giác sạch và tơi trong ngày.',
	),
	array(
		'image' => 'images/quiz-head-all.webp',
		'alt'   => 'Mái tóc thưa nhìn từ phía trên',
		'title' => 'Khó tạo kiểu, thiếu vào nếp',
		'text'  => 'Sợi tóc mảnh và thưa khiến việc tạo kiểu gọn gàng, giữ form trở nên khó hơn so với trước.',
	),
);

$fit_gp_steps = array(
	array(
		'group'   => 'shampoo',
		'image'   => 'images/ritual-shampoo.webp',
		'alt'     => 'Dầu gội FIT Active Shampoo cùng làn nước',
		'title'   => 'Làm sạch da đầu',
		'generic' => 'Active Shampoo — Gừng / Trầm Hương (250 ml)',
		'text'    => 'Làm ướt tóc, xoa bóp dầu gội nhẹ nhàng lên da đầu và thân tóc rồi xả sạch. Công thức chứa Seveov™ chiết xuất rễ maca, caffeine, vitamin B5 và OXY-FIT-10; chọn hương Gừng hoặc Trầm Hương. Da đầu sạch và thông thoáng là nền tảng để tóc trông tơi và gọn gàng hơn.',
	),
	array(
		'group'   => 'conditioner',
		'image'   => 'images/ritual-conditioner.webp',
		'alt'     => 'Dầu xả FIT Active Conditioner',
		'title'   => 'Chăm sóc thân tóc',
		'generic' => 'Active Conditioner — Gừng / Trầm Hương (250 ml)',
		'text'    => 'Thoa dầu xả lên thân và ngọn tóc ẩm, để vài phút rồi xả sạch. Công thức chứa Seveov™ chiết xuất rễ maca, caffeine, vitamin B5, keratin amino acids và wheat protein, giúp sợi tóc mềm mượt, dễ chải và hạn chế cảm giác khô xơ khi tạo kiểu.',
	),
	array(
		'group'   => 'serum',
		'image'   => 'images/ritual-serum.webp',
		'alt'     => 'Serum FIT Phyto Boost trong phòng tắm',
		'title'   => 'Chăm sóc da đầu mỗi ngày',
		'generic' => 'Serum Phyto Boost / Keep-Thick (250 ml)',
		'text'    => 'Sau bước gội và xả, xoa bóp serum nhẹ nhàng lên da đầu, dùng sáng và tối, không cần xả lại. Phyto Boost chứa PhytoSpherix™, collagen, vitamin B5, gừng, axit hyaluronic và OXY-FIT-10; Keep-Thick chứa Bioenergizer™, Acetyl Tetrapeptide-3, collagen, caffeine, ginkgo và OXY-FIT-10.',
	),
);

$fit_gp_faq = array(
	array( 'Tóc thưa và hói đầu có giống nhau không?', 'Không hoàn toàn. Tóc thưa là tình trạng mật độ tóc giảm khiến da đầu lộ rõ hơn; hói đầu thường chỉ vùng da đầu không còn tóc. Trang này chỉ chia sẻ kiến thức chăm sóc hằng ngày, không chẩn đoán tình trạng của bạn. Nếu tóc rụng nhiều, nhanh hoặc kèm ngứa rát, bong vảy, hãy gặp bác sĩ da liễu để được thăm khám.' ),
	array( 'Tôi nên bắt đầu chăm sóc tóc thưa từ khi nào?', 'Bạn có thể bắt đầu bất cứ lúc nào bằng thói quen chăm sóc đều đặn: làm sạch da đầu, dưỡng thân tóc và chăm sóc da đầu mỗi ngày. Đây là chăm sóc mỹ phẩm hằng ngày, không phải điều trị y tế.' ),
	array( 'Bộ sản phẩm FIT có phù hợp cho tóc thưa không?', 'Quy trình ba bước của FIT gồm Active Shampoo, Active Conditioner (hương Gừng hoặc Trầm Hương) và serum Phyto Boost hoặc Keep-Thick, được thiết kế cho nhu cầu chăm sóc tóc và da đầu của nam giới, gồm cả mái tóc trông thưa và dễ xẹp. Bạn có thể làm trắc nghiệm gợi ý ở trên hoặc nhắn FIT để được tư vấn bước phù hợp.' ),
	array( 'Tôi có thể dùng serum mỗi ngày không?', 'Cả hai serum Phyto Boost và Keep-Thick đều dùng sáng và tối theo hướng dẫn trên chai, xoa bóp nhẹ nhàng lên da đầu và không cần xả lại. Nếu da đầu đang kích ứng, hãy tạm ngưng và liên hệ FIT hoặc bác sĩ da liễu.' ),
	array( 'Ngoài sản phẩm, tôi nên lưu ý gì để giữ tóc khỏe?', 'Ngủ đủ, ăn uống cân bằng, hạn chế tạo kiểu bằng nhiệt quá nóng, không chà xát mạnh khi tóc ướt và tránh đội mũ quá chật trong thời gian dài. Những thói quen này hỗ trợ mái tóc trông khỏe và gọn gàng hơn mỗi ngày.' ),
);
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-gp fit-gp--guide">
	<?php while ( have_posts() ) : the_post(); ?>
<?php fit_native_cut( 'hero' ); ?>
		<section class="fit-gp-hero fit-gp-hero--guide" aria-labelledby="fit-gp-guide-title">
			<div class="fit-gp__wrap fit-gp-hero__grid">
				<div>
					<p class="fit-gp-hero__eyebrow">Kiến thức tóc &amp; da đầu</p>
					<h1 id="fit-gp-guide-title">Chăm sóc tóc thưa ở nam giới</h1>
					<p class="fit-gp-hero__lead">Tóc thưa là tình trạng phổ biến ở nam giới, có thể xuất hiện dần theo thời gian do nhiều yếu tố như di truyền, nội tiết, lối sống và môi trường. Với quy trình chăm sóc phù hợp, bạn có thể duy trì mái tóc trông chắc khỏe, tơi và gọn gàng hơn mỗi ngày.</p>
					<a class="fit-gp__btn" href="#quy-trinh">Khám phá quy trình</a>
				</div>
				<figure class="fit-gp-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/tide.webp' ) ); ?>" alt="Ba sản phẩm FIT Haircare trong làn nước xanh" width="1774" height="887" fetchpriority="high" decoding="async">
				</figure>
			</div>
		</section>

<?php fit_native_cut( 'concerns' ); ?>
		<section class="fit-gp__section" aria-labelledby="fit-gp-concerns-title">
			<div class="fit-gp__wrap">
				<h2 class="fit-gp__title" id="fit-gp-concerns-title">Những băn khoăn thường gặp khi tóc bắt đầu thưa</h2>
				<p class="fit-gp__lead">Khi mật độ tóc giảm dần, nhiều nam giới gặp những vấn đề sau trong quá trình chăm sóc và tạo kiểu hằng ngày.</p>
				<div class="fit-gp-cards">
					<?php foreach ( $fit_gp_concerns as $fit_gp_card ) : ?>
						<article class="fit-gp-card">
							<img src="<?php echo esc_url( fit_asset_url( $fit_gp_card['image'] ) ); ?>" alt="<?php echo esc_attr( $fit_gp_card['alt'] ); ?>" width="720" height="720" loading="lazy" decoding="async">
							<div class="fit-gp-card__body">
								<h3><?php echo esc_html( $fit_gp_card['title'] ); ?></h3>
								<p><?php echo esc_html( $fit_gp_card['text'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

<?php fit_native_cut( 'steps' ); ?>
		<section class="fit-gp__section fit-gp__section--white" id="quy-trinh" aria-labelledby="fit-gp-routine-title">
			<div class="fit-gp__wrap">
				<p class="fit-gp__eyebrow">Quy trình chăm sóc</p>
				<h2 class="fit-gp__title" id="fit-gp-routine-title">Quy trình 3 bước cho nam giới có tóc thưa</h2>
				<p class="fit-gp__lead">Ba bước đơn giản mỗi ngày: làm sạch da đầu, chăm sóc thân tóc và chăm sóc da đầu, giúp mái tóc trông tơi, bồng bềnh và vào nếp hơn khi tạo kiểu.</p>
				<div class="fit-gp-steps">
					<?php foreach ( $fit_gp_steps as $fit_gp_i => $fit_gp_step ) : ?>
						<?php
						$fit_gp_product = function_exists( 'fit_catalog_product' ) ? fit_catalog_product( $fit_gp_step['group'] ) : false;
						$fit_gp_name    = $fit_gp_product ? $fit_gp_product->get_name() : $fit_gp_step['generic'];
						$fit_gp_url     = function_exists( 'fit_group_product_url' ) ? fit_group_product_url( $fit_gp_step['group'] ) : fit_shop_url();
						?>
						<article class="fit-gp-step">
							<figure class="fit-gp-step__media">
								<img src="<?php echo esc_url( fit_asset_url( $fit_gp_step['image'] ) ); ?>" alt="<?php echo esc_attr( $fit_gp_step['alt'] ); ?>" loading="lazy" decoding="async">
							</figure>
							<div class="fit-gp-step__body">
								<p class="fit-gp-step__num" aria-hidden="true"><?php echo esc_html( (string) ( $fit_gp_i + 1 ) ); ?></p>
								<h3><?php echo esc_html( $fit_gp_step['title'] ); ?></h3>
								<p class="fit-gp-step__product"><?php echo esc_html( $fit_gp_name ); ?></p>
								<p class="fit-gp-step__text"><?php echo esc_html( $fit_gp_step['text'] ); ?></p>
								<a class="fit-gp-step__link" href="<?php echo esc_url( $fit_gp_url ); ?>">Xem sản phẩm</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<p class="fit-gp__note">Cách dùng tóm tắt theo Danh mục sản phẩm FIT Haircare 2027 (VI); luôn ưu tiên hướng dẫn đầy đủ trên nhãn sản phẩm. Sản xuất tại Anh, không chứa SLS/paraben, bao bì có thể tái chế. Giá và tình trạng hàng hiển thị tại trang sản phẩm.</p>
			</div>
		</section>

<?php fit_native_cut( 'science' ); ?>
		<section class="fit-gp__section fit-gp-science" aria-labelledby="fit-gp-science-title">
			<div class="fit-gp__wrap fit-gp-science__grid">
				<img src="<?php echo esc_url( fit_asset_url( 'images/follicle-science.webp' ) ); ?>" alt="Minh họa nang tóc dưới da đầu" width="1536" height="1024" loading="lazy" decoding="async">
				<div>
					<p class="fit-gp__eyebrow">Khoa học đằng sau</p>
					<h2 class="fit-gp__title" id="fit-gp-science-title">Chăm sóc tóc thưa từ nền tảng khoa học</h2>
					<p>Serum Phyto Boost ứng dụng PhytoSpherix™ (glycogen thực vật) cùng collagen, vitamin B5 và OXY-FIT-10. Trong nghiên cứu được công bố trong Danh mục sản phẩm FIT Haircare 2027 (VI), nhóm người tham gia sử dụng serum chứa PhytoSpherix™ ghi nhận mật độ tóc tăng trung bình +3% sau 45 ngày và +6% sau 90 ngày. Đây là kết quả nghiên cứu trên nhóm tham gia, không phải cam kết hiệu quả cho từng cá nhân.</p>
					<p>Dầu gội và dầu xả Active chứa Seveov™ chiết xuất rễ maca. Trong nghiên cứu phòng thí nghiệm (mô hình củ tóc, 8 ngày) được công bố trong cùng danh mục sản phẩm, Seveov™ ghi nhận +93% tốc độ mọc so với mẫu đối chứng, +169% tăng sinh tế bào ở củ tóc và +36% tăng sinh tế bào ở bao vệ. Số liệu phòng thí nghiệm không đồng nghĩa với kết quả khi sử dụng thực tế.</p>
					<p class="fit-gp__note">Hình minh họa giáo dục về nang tóc, không phải bằng chứng hiệu quả của sản phẩm.</p>
					<a class="fit-gp__btn" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Tìm hiểu thêm về thành phần</a>
				</div>
			</div>
		</section>

<?php fit_native_cut( 'quiz' ); ?>
		<section class="fit-gp__section fit-gp-quiz" aria-labelledby="fit-gp-quiz-title">
			<div class="fit-gp__wrap">
				<p class="fit-gp__eyebrow">Khám phá ngay</p>
				<h2 class="fit-gp__title" id="fit-gp-quiz-title">Quiz: Tình trạng tóc của bạn đang ở giai đoạn nào?</h2>
				<p class="fit-gp__lead">Trả lời một vài câu hỏi ngắn để hiểu rõ hơn về tình trạng tóc và nhận gợi ý quy trình chăm sóc phù hợp từ FIT.</p>
				<?php if ( function_exists( 'do_blocks' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/hair-quiz' ) ) : ?>
					<?php echo do_blocks( '<!-- wp:fit/hair-quiz /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<p class="fit-gp__note">Kết quả là gợi ý chăm sóc hằng ngày dựa trên câu trả lời của bạn, không phải chẩn đoán và không thay thế tư vấn y tế.</p>
			</div>
		</section>

<?php fit_native_cut( 'faq' ); ?>
		<section class="fit-gp__section" aria-labelledby="fit-gp-faq-title">
			<div class="fit-gp__wrap">
				<p class="fit-gp__eyebrow">Câu hỏi thường gặp</p>
				<h2 class="fit-gp__title" id="fit-gp-faq-title">Giải đáp về chăm sóc tóc thưa</h2>
				<?php if ( function_exists( 'do_blocks' ) && function_exists( 'fit_gp_faq_markup' ) && ! fit_pages_content_has_block( get_the_ID(), 'fit/faq' ) ) : ?>
					<?php echo do_blocks( fit_gp_faq_markup( 'Giải đáp về chăm sóc tóc thưa', $fit_gp_faq ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
			</div>
		</section>

		<?php
		$fit_gp_related = function_exists( 'fit_pages_related_posts_query' ) ? fit_pages_related_posts_query() : null;
		if ( $fit_gp_related && $fit_gp_related->have_posts() ) :
			?>
<?php fit_native_cut( 'related' ); ?>
			<section class="fit-gp__section fit-gp__section--white" aria-labelledby="fit-gp-related-title">
				<div class="fit-gp__wrap">
					<p class="fit-gp__eyebrow">Bài viết liên quan</p>
					<h2 class="fit-gp__title" id="fit-gp-related-title">Khám phá thêm kiến thức về tóc thưa</h2>
					<div class="fit-gp-related">
						<?php while ( $fit_gp_related->have_posts() ) : $fit_gp_related->the_post(); ?>
							<article class="fit-gp-related__card">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
								<?php endif; ?>
								<div class="fit-gp-related__body">
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<a class="fit-gp-step__link" href="<?php the_permalink(); ?>">Đọc bài viết</a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
<?php fit_native_cut( 'content' ); ?>
			<section class="fit-gp__section">
				<div class="fit-gp__wrap fit-prose">
					<?php the_content(); ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
