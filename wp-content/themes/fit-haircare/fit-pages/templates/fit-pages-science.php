<?php
/**
 * Template Name: FIT Editorial — Khoa học FIT
 *
 * Science page (/khoa-hoc/) from the owner mockup: emerald hero, mission,
 * three principles, scalp-science split, botanical split, product
 * ecosystem band, brand-story teaser.
 *
 * Source of truth for product facts: Danh mục sản phẩm FIT Haircare 2027 (VI) —
 * 6 products, all 250 ml (Phyto Boost serum, Keep-Thick serum, Active
 * Shampoo Gừng/Trầm Hương, Active Conditioner Gừng/Trầm Hương), made in
 * the UK, no SLS/paraben/strong preservatives, recyclable packaging,
 * OXY-FIT-10 throughout; exclusive Vietnam distributor Genstone Beauty.
 * Study figures are shown only with their danh mục sản phẩm context (0,5%
 * PhytoSpherix 90-day study; Seveov 8-day lab study) and softened for
 * Vietnamese advertising rules: no treatment/regrowth promises, no
 * invented R&D credentials. Mockup product names/volumes/prices are NOT
 * used. Editor content is preserved verbatim.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$fite_content = trim( wp_strip_all_tags( (string) get_the_content() ) );
	$fite_lead    = has_excerpt() ? get_the_excerpt() : 'FIT Haircare kết hợp kiến thức về tóc và da đầu với tinh hoa thực vật được chọn lọc, để xây dựng thói quen chăm sóc gọn gàng, đều đặn và bền vững cho nam giới Việt Nam.';
	?>
<main id="main-content" class="fit-main fit-editorial-v2 fite fite-science">
<?php fit_native_cut( 'hero' ); ?>
	<section class="fite-hero fite-hero--science">
		<div class="fite-hero__bg" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( fit_asset_url( 'images/campaign/science.webp' ) ); ?>" alt="" width="2060" height="763" loading="eager" fetchpriority="high" decoding="async">
			<?php endif; ?>
		</div>
		<div class="fite-wrap fite-hero__inner">
			<?php fit_breadcrumbs( array( array( 'Khoa học', null ) ) ); ?>
			<p class="fite-eyebrow fite-eyebrow--light">Về FIT Haircare</p>
			<h1>Khoa học chăm sóc tóc cho nam giới hiện đại</h1>
			<p class="fite-lead"><?php echo esc_html( $fite_lead ); ?></p>
			<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>">Tìm hiểu về FIT</a>
		</div>
	</section>

<?php fit_native_cut( 'mission' ); ?>
	<section class="fite-section fite-section--white">
		<div class="fite-wrap fite-split">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow">Sứ mệnh</p>
				<h2 class="fite-h2">Giúp nam giới Việt sở hữu mái tóc khoẻ, phong độ và bền vững</h2>
				<p>Chúng tôi tin rằng một mái tóc khoẻ không chỉ là yếu tố thẩm mỹ, mà còn là nền tảng của sự tự tin, phong thái và năng lượng tích cực trong công việc lẫn cuộc sống.</p>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/ice.webp' ) ); ?>" alt="Kết cấu trong suốt trên nền băng sáng" width="1881" height="836" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'values' ); ?>
	<section class="fite-section">
		<div class="fite-wrap">
			<div class="fite-center">
				<p class="fite-eyebrow fite-eyebrow--center">Ba nguyên tắc cốt lõi của FIT</p>
				<h2 class="fite-h2">Nền tảng cho hiệu quả thật<br>và giá trị lâu dài</h2>
			</div>
			<div class="fite-principles">
				<article class="fite-principle">
					<div class="fite-principle__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="1.6"/><ellipse cx="12" cy="12" rx="10" ry="4.2"/><ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4.2" transform="rotate(120 12 12)"/></svg></div>
					<h3>Khoa học là nền tảng</h3>
					<p>Ứng dụng hiểu biết về da đầu và tóc vào từng công thức, với thông tin thành phần và cách dùng được công bố rõ ràng để bạn đối chiếu trước khi dùng.</p>
				</article>
				<article class="fite-principle">
					<div class="fite-principle__icon" aria-hidden="true"><?php echo fit_icon( 'leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<h3>Tự nhiên, tinh chọn</h3>
					<p>Ưu tiên các chiết xuất thực vật được chọn lọc kỹ lưỡng, kết hợp hài hoà trong công thức và phù hợp với thói quen chăm sóc của nam giới.</p>
				</article>
				<article class="fite-principle">
					<div class="fite-principle__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3l7 3v5c0 5-3 8.4-7 10-4-1.6-7-5-7-10V6l7-3Z"/><path d="m9 12 2.2 2.2L15.5 10"/></svg></div>
					<h3>Hiệu quả thực tế</h3>
					<p>Tập trung vào những nhu cầu thường gặp — tóc yếu, dễ gãy rụng, da đầu dầu và dễ kích ứng — bằng một quy trình đơn giản, dùng đều đặn mỗi ngày.</p>
				</article>
			</div>
		</div>
	</section>

<?php fit_native_cut( 'scalp' ); ?>
	<section class="fite-section fite-section--white">
		<div class="fite-wrap fite-split fite-split--flip">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow">Khoa học của FIT</p>
				<h2 class="fite-h2">Giải pháp dựa trên hiểu biết về da đầu và tóc nam</h2>
				<p>Cấu trúc tóc, chu kỳ phát triển và đặc điểm da đầu của nam giới là điểm khởi đầu cho cách FIT xây dựng công thức: làm sạch vừa đủ, dưỡng thân tóc và chăm sóc da đầu theo đúng từng bước.</p>
				<p>Đọc thêm về từng thành phần và cách dùng trên trang thành phần, hoặc xem thư viện kiến thức để hiểu rõ hơn trước khi chọn sản phẩm.</p>
				<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Xem thành phần FIT</a>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/follicle.webp' ) ); ?>" alt="Minh họa nang tóc và da đầu" width="1400" height="933" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'nature' ); ?>
	<section class="fite-section">
		<div class="fite-wrap fite-split">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow">Tinh hoa thực vật</p>
				<h2 class="fite-h2">Sức mạnh từ thiên nhiên, được chọn lọc kỹ lưỡng</h2>
				<p>FIT ưu tiên các chiết xuất thực vật trong công thức — như gừng và trầm hương trong hai dòng hương của bộ sản phẩm — kết hợp cùng các thành phần chăm sóc tóc và da đầu đã được công bố trên nhãn.</p>
				<p>Mỗi thành phần đều có vai trò riêng trong quy trình; thông tin chi tiết và lưu ý khi dùng được trình bày tại trang thành phần của từng sản phẩm.</p>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/aroma-ginger.webp' ) ); ?>" alt="Dầu gội FIT hương Gừng cùng củ gừng tươi" width="886" height="887" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'study' ); ?>
	<section class="fite-section fite-section--science" aria-labelledby="fite-actives-title">
		<div class="fite-wrap">
			<p class="fite-eyebrow">Hoạt chất tiêu biểu</p>
			<h2 class="fite-h2" id="fite-actives-title">Công nghệ và hoạt chất trong từng bước</h2>
			<p class="fite-lead">Toàn bộ dòng sản phẩm dùng chung hệ thống OXY-FIT-10 và được sản xuất tại Anh. Thông tin dưới đây theo Danh mục sản phẩm FIT Haircare 2027 (bản tiếng Việt); hiệu quả thực tế có thể khác nhau tuỳ cơ địa và thói quen sử dụng, không phải cam kết điều trị.</p>
			<div class="research">
				<div class="research-tabs" role="tablist" aria-label="Chọn dòng sản phẩm" hidden>
					<button type="button" role="tab" id="tab-phyto" aria-controls="study-phyto">Phyto Boost</button>
					<button type="button" role="tab" id="tab-keep" aria-controls="study-keep">Keep-Thick</button>
					<button type="button" role="tab" id="tab-active" aria-controls="study-active">Gội &amp; xả</button>
				</div>
				<div id="study-phyto" class="study">
					<img class="study-photo" src="<?php echo esc_url( fit_asset_url( 'images/campaign/shelf-phyto.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
					<div class="study-copy">
						<h3>Phyto Boost — serum da đầu</h3>
						<p>PhytoSpherix™ glycogen thực vật từ ngô ngọt, collagen, vitamin B5, gừng, axit hyaluronic và OXY-FIT-10. Xoa bóp nhẹ lên da đầu, dùng sáng và tối.</p>
					</div>
					<div class="study-data">
						<h4>Mật độ tóc trung bình</h4>
						<div class="study-metric" style="--extent:50.00%">
							<span>Sau 45 ngày*</span><strong>+3%</strong>
							<div class="study-track" aria-hidden="true"></div>
						</div>
						<div class="study-metric" style="--extent:100.00%">
							<span>Sau 90 ngày*</span><strong>+6%</strong>
							<div class="study-track" aria-hidden="true"></div>
						</div>
						<p class="fite-source">*Theo nghiên cứu 90 ngày trên serum da đầu chứa 0,5% PhytoSpherix™ được trích trong Danh mục sản phẩm FIT Haircare 2027, so với thời điểm ban đầu của người tham gia. Kết quả cá nhân có thể khác nhau.</p>
					</div>
				</div>
				<div id="study-keep" class="study">
					<img class="study-photo" src="<?php echo esc_url( fit_asset_url( 'images/campaign/shelf-keep.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
					<div class="study-copy">
						<h3>Keep-Thick — serum da đầu</h3>
						<p>Bioenergizer™ từ hai chiết xuất rong biển nâu, kết hợp acetyl tetrapeptide-3, collagen, caffeine, bạch quả (ginkgo) và OXY-FIT-10. Xoa bóp nhẹ lên da đầu, dùng sáng và tối.</p>
					</div>
					<div class="study-data">
						<h4>Hai loại rong biển nâu trong Bioenergizer™</h4>
						<ul class="study-species">
							<li><i>Laminaria digitata</i></li>
							<li><i>Pelvetia canaliculata</i></li>
						</ul>
					</div>
				</div>
				<div id="study-active" class="study">
					<img class="study-photo" src="<?php echo esc_url( fit_asset_url( 'images/campaign/duo.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
					<div class="study-copy">
						<h3>Active Shampoo &amp; Conditioner</h3>
						<p>Seveov™ chiết xuất rễ maca, caffeine và vitamin B5; dầu xả bổ sung keratin amino acids và protein lúa mì thuỷ phân. Hai dòng hương: Gừng và Trầm Hương.</p>
					</div>
					<div class="study-data">
						<h4>Seveov™ trong thử nghiệm 8 ngày</h4>
						<div class="study-metric" style="--extent:55.03%">
							<span>tóc mọc so với mẫu đối chứng†</span><strong>+93%</strong>
							<div class="study-track" aria-hidden="true"></div>
						</div>
						<div class="study-metric" style="--extent:100.00%">
							<span>tăng sinh tế bào ở củ tóc†</span><strong>+169%</strong>
							<div class="study-track" aria-hidden="true"></div>
						</div>
						<div class="study-metric" style="--extent:21.30%">
							<span>tăng sinh tế bào ở bao bảo vệ†</span><strong>+36%</strong>
							<div class="study-track" aria-hidden="true"></div>
						</div>
						<p class="fite-source">†Số liệu phòng thí nghiệm trên Seveov™ (nghiên cứu thực nghiệm 8 ngày, so với mẫu không xử lý) theo Danh mục sản phẩm FIT Haircare 2027. Đây là kết quả trong điều kiện thí nghiệm, không phải cam kết hiệu quả trên từng người dùng.</p>
					</div>
				</div>
			</div>
			<ul class="fite-standards">
				<li>Sản xuất tại Anh</li>
				<li>Không SLS &amp; paraben</li>
				<li>Không chất bảo quản mạnh</li>
				<li>Bao bì tái chế</li>
				<li>OXY-FIT-10 trong mọi sản phẩm</li>
			</ul>
		</div>
	</section>

	<?php if ( '' !== $fite_content ) : ?>
<?php fit_native_cut( 'content' ); ?>
		<section class="fite-section fite-section--white fite-editor-content" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fite-wrap"><div class="fit-prose"><?php the_content(); ?></div></div>
		</section>
	<?php endif; ?>

<?php fit_native_cut( 'catalog' ); ?>
	<section class="fite-section fite-section--dark">
		<div class="fite-wrap fite-split">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow fite-eyebrow--light">Sản phẩm của FIT</p>
				<h2 class="fite-h2">Hệ sinh thái chăm sóc tóc toàn diện cho nam giới</h2>
				<p class="fite-lead">Sáu sản phẩm, tất cả đều 250 ml: làm sạch và dưỡng thân tóc với Active Shampoo và Active Conditioner (Gừng hoặc Trầm Hương), chăm sóc da đầu sáng và tối với serum Phyto Boost hoặc Keep-Thick.</p>
				<ul class="fite-skus">
					<li>Phyto Boost — serum sức khoẻ tóc &amp; da đầu <span>250 ml</span></li>
					<li>Keep-Thick — serum tóc &amp; da đầu <span>250 ml</span></li>
					<li>Active Shampoo — Gừng / Trầm Hương <span>250 ml</span></li>
					<li>Active Conditioner — Gừng / Trầm Hương <span>250 ml</span></li>
				</ul>
				<a class="fite-btn" href="<?php echo esc_url( fit_shop_url() ); ?>">Khám phá sản phẩm</a>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/duet-oudwood.webp' ) ); ?>" alt="Bộ sản phẩm chăm sóc tóc FIT hương Trầm" width="1254" height="629" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>

<?php fit_native_cut( 'story' ); ?>
	<section class="fite-section fite-section--white">
		<div class="fite-wrap fite-split fite-split--flip">
			<div class="fite-split__copy fite-copy">
				<p class="fite-eyebrow">Câu chuyện thương hiệu</p>
				<h2 class="fite-h2">Câu chuyện của FIT</h2>
				<p>FIT ra đời từ mong muốn tạo nên một thương hiệu chăm sóc tóc nam chuẩn khoa học, dành cho nam giới Việt — những người luôn nỗ lực, bận rộn và không ngừng hoàn thiện bản thân. Sản phẩm được sản xuất tại Anh và phân phối độc quyền tại Việt Nam bởi Genstone Beauty (<a href="mailto:fitvn@genstone.vn">fitvn@genstone.vn</a>).</p>
				<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>">Khám phá câu chuyện thương hiệu <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/journal-scent.webp' ) ); ?>" alt="Gừng tươi và gỗ trầm trong ánh nắng" width="1280" height="853" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>
</main>
	<?php
endwhile;
get_footer();
