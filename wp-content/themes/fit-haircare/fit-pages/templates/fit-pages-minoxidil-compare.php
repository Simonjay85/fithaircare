<?php
/**
 * Template Name: FIT Pages — Minoxidil và chăm sóc nang tóc
 * Comparison pillar page (/minoxidil-va-cham-soc-nang-toc/).
 *
 * Honest side-by-side of two different paths: medication that acts
 * directly on the follicle cycle (minoxidil, reference drug — not in
 * FIT products) and a daily cosmetic scalp-care quy trình. Neither path
 * replaces the other; the page never disparages treatment, never
 * positions FIT as a drug alternative, and always routes significant
 * hair loss to a dermatologist.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

$fmx_drug     = fit_ingredient( 'minoxidil' );
$fmx_caffeine = fit_ingredient( 'caffeine' );
$fmx_levels   = fit_ingredient_evidence_levels();

$fmx_drug_level     = is_array( $fmx_drug ) && isset( $fmx_drug['evidence_level'] ) ? (string) $fmx_drug['evidence_level'] : 'A';
$fmx_caffeine_level = is_array( $fmx_caffeine ) && isset( $fmx_caffeine['evidence_level'] ) ? (string) $fmx_caffeine['evidence_level'] : 'C';
$fmx_drug_level_txt = isset( $fmx_levels[ $fmx_drug_level ] ) ? (string) $fmx_levels[ $fmx_drug_level ]['short'] : 'Lâm sàng';
$fmx_caf_level_txt  = isset( $fmx_levels[ $fmx_caffeine_level ] ) ? (string) $fmx_levels[ $fmx_caffeine_level ]['short'] : 'Ex vivo';

$fmx_rows = array(
	array(
		'label' => 'Vai trò',
		'drug'  => 'Thuốc điều trị rụng tóc do nội tiết tố androgen và di truyền — tác động trực tiếp lên chu kỳ của nang tóc, có chỉ định và nhãn thuốc rõ ràng.',
		'care'  => 'Mỹ phẩm chăm sóc da đầu và môi trường nang tóc hằng ngày. Không phải thuốc, không điều trị rụng tóc — giữ nền da đầu khỏe để tóc có điều kiện tốt nhất.',
	),
	array(
		'label' => 'Bằng chứng khoa học',
		'drug'  => 'Mạnh và nhiều thập kỷ: thử nghiệm lâm sàng trên người, được cơ quan quản lý thuốc chấp thuận (mức A trong thang của FIT).',
		'care'  => 'Khiêm tốn hơn nhiều: các chất như caffeine được nghiên cứu ex vivo trên nang tóc người nuôi cấy (mức C) cùng cơ sở mỹ phẩm lâu đời — chưa phải thử nghiệm điều trị.',
	),
	array(
		'label' => 'Cam kết sử dụng',
		'drug'  => 'Liên tục không ngừng — kết quả chỉ còn khi còn dùng. Đây là «phụ thuộc duy trì», cần cân nhắc trước khi bắt đầu.',
		'care'  => 'Đều đặn như mọi quy trình chăm sóc: gội — xả — dưỡng mỗi ngày. Cũng là một cam kết dài hạn, nhưng nhẹ nhàng và không có ràng buộc y khoa.',
	),
	array(
		'label' => 'Khi ngừng',
		'drug'  => 'Tiến trình rụng tóc nền tiếp tục; phần tóc được thuốc hỗ trợ rất có thể mất trong khoảng 3–4 tháng theo nhãn thuốc.',
		'care'  => 'Không có gì «mất» đột ngột — da đầu đơn giản trở về trạng thái ít được chăm sóc. Lợi ích của quy trình cũng cần duy trì thói quen, như mọi thói quen lành mạnh khác.',
	),
	array(
		'label' => 'Ai nên cân nhắc',
		'drug'  => 'Người có tình trạng rụng tóc do nội tiết tố androgen và di truyền rõ rệt, đang tiến triển — quyết định cùng bác sĩ da liễu, kể cả quyết định ngừng.',
		'care'  => 'Người mới thấy dấu hiệu đầu, chưa sẵn sàng dùng thuốc, muốn chăm sóc lâu dài — hoặc đang điều trị và muốn chăm sóc da đầu song song (nên hỏi bác sĩ khi kết hợp).',
	),
);

$fmx_situations = array(
	array(
		'id'       => 'rung-nhieu',
		'label'    => 'Rụng nhiều, thấy rõ da đầu, tiến triển nhanh',
		'hint'     => 'Ưu tiên chẩn đoán',
		'title'    => 'Đây là lúc cần bác sĩ da liễu — trước mọi sản phẩm',
		'body'     => 'Khi rụng tóc đã rõ rệt và tiến triển, bạn đang ở vùng của y khoa chứ không của mỹ phẩm. Minoxidil hay các phương án điều trị khác là lựa chọn có bằng chứng — nhưng cần bác sĩ xác nhận đúng loại rụng tóc, cân nhắc chống chỉ định và theo dõi. FIT không thay thế con đường này; quy trình chăm sóc da đầu nếu dùng chỉ nên là phần hỗ trợ song song, và nên hỏi bác sĩ khi kết hợp.',
		'severity' => 3,
	),
	array(
		'id'       => 'dau-hieu-dau',
		'label'    => 'Mới thấy tóc thưa nhẹ hoặc rụng nhiều hơn thường ngày',
		'hint'     => 'Quan sát + chăm sóc đúng',
		'title'    => 'Giai đoạn vàng để xây dựng quy trình chăm sóc — và để theo dõi khách quan',
		'body'     => 'Ở dấu hiệu đầu, một quy trình chăm sóc da đầu đúng là điểm khởi đầu hợp lý: làm sạch dịu, dưỡng môi trường nang, kiên nhẫn 8–12 tuần. Chụp lại vùng tóc thưa mỗi tháng dưới cùng ánh sáng để theo dõi khách quan. Nếu tình trạng vẫn tiến triển — đó là tín hiệu nên khám bác sĩ, không phải lúc để chờ thêm.',
		'severity' => 2,
	),
	array(
		'id'       => 'dang-dung-minoxidil',
		'label'    => 'Đang dùng minoxidil hoặc đang điều trị',
		'hint'     => 'Không tự ngừng thuốc',
		'title'    => 'Giữ điều trị đúng chỉ định — chăm sóc da đầu đi cùng, không thay thế',
		'body'     => 'Nếu bạn đang dùng minoxidil: đừng tự ngừng vì đọc được đâu đó hay vì muốn «chuyển sang mỹ phẩm» — phần tóc thuốc hỗ trợ rất có thể mất trong 3–4 tháng sau ngừng. Một quy trình gội — xả — dưỡng nhẹ nhàng có thể chăm sóc da đầu song song trong thời gian điều trị, nhưng hãy hỏi bác sĩ trước khi kết hợp để không ảnh hưởng hấp thu thuốc. Mọi thay đổi điều trị: quyết định cùng bác sĩ.',
		'severity' => 0,
	),
	array(
		'id'       => 'khong-muon-thuoc',
		'label'    => 'Chưa muốn dùng thuốc, muốn con đường nhẹ nhàng hơn',
		'hint'     => 'Kỳ vọng thực tế',
		'title'    => 'Quy trình mỹ phẩm là lựa chọn hợp lý — miễn là bạn hiểu đúng vai trò của nó',
		'body'     => 'Không ai bắt buộc bạn dùng thuốc. Nếu chọn con đường chăm sóc, hãy đi với kỳ vọng thực tế: mỹ phẩm không điều trị rụng tóc, nhưng một da đầu khỏe, sạch đúng cách là nền tốt cho tóc và cho bất kỳ quyết định nào sau này. Kiên nhẫn ít nhất 8–12 tuần, theo dõi bằng ảnh, và giữ sẵn lựa chọn khám bác sĩ nếu rụng tóc tiến triển — đó là con đường nhẹ nhàng nhưng tỉnh táo.',
		'severity' => 1,
	),
	array(
		'id'       => 'chi-muon-toc-khoe',
		'label'    => 'Tóc ổn — chỉ muốn chăm sóc khỏe hơn lâu dài',
		'hint'     => 'Duy trì là đủ',
		'title'    => 'Bạn có thể cân nhắc quy trình FIT',
		'body'     => 'Không cần vấn đề nghiêm trọng mới đáng chăm sóc da đầu — giống như không cần sâu răng mới đánh răng. Một quy trình gội — xả — dưỡng đều đặn, công thức dịu và minh bạch thành phần là cách đơn giản nhất để giữ da đầu khỏe và tóc có điều kiện tốt nhất theo thời gian. Làm bài kiểm tra chọn sản phẩm nếu chưa biết bắt đầu từ đâu.',
		'severity' => 1,
	),
);
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-pages fit-minoxidil-compare-page">
	<?php while ( have_posts() ) : the_post(); ?>

		<!-- ======================= hero ======================= -->
<?php fit_native_cut( 'section103' ); ?>
		<section class="fmx-hero" aria-labelledby="fmx-hero-title">
			<div class="fit-container fmx-hero__grid">
				<div class="fmx-hero__intro">
					<?php fit_breadcrumbs( array( array( 'Kiến thức', home_url( '/kien-thuc/' ) ), array( get_the_title(), null ) ) ); ?>
					<p class="fit-eyebrow fmx-eyebrow">Khoa học nang tóc</p>
					<h1 id="fmx-hero-title"><?php the_title(); ?></h1>
					<p class="fmx-hero__lead">Điều trị bằng thuốc và chăm sóc bằng mỹ phẩm là hai con đường khác nhau — khác cơ chế, khác bằng chứng, khác cam kết. Trang này đặt chúng cạnh nhau một cách thẳng thắn, để bạn chọn đúng cho hoàn cảnh của mình.</p>
					<ul class="fmx-hero__chips" aria-label="Tóm tắt nhanh">
						<li>Không con đường nào thay con đường kia</li>
						<li>Minoxidil không có trong sản phẩm FIT</li>
						<li>Cập nhật tháng 12/2026</li>
					</ul>
				</div>
				<figure class="fmx-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/follicle-science.webp' ) ); ?>" alt="Hình dung cấu trúc nang tóc dưới da — minh họa" fetchpriority="high" decoding="async">
					<figcaption>Chu kỳ nang tóc — điểm chạm của cả hai con đường · hình minh họa</figcaption>
				</figure>
			</div>
			<div class="fit-container">
				<div class="fmx-answer">
					<p class="fmx-answer__label">Trả lời nhanh</p>
					<p class="fmx-answer__text"><strong>Minoxidil là thuốc tác động trực tiếp chu kỳ nang tóc</strong>, cần dùng liên tục để duy trì kết quả và nên quyết định cùng bác sĩ. <strong>Quy trình chăm sóc da đầu bằng mỹ phẩm</strong> nuôi dưỡng môi trường nang tóc hằng ngày — nhẹ nhàng, lâu dài, nhưng không phải thuốc và không điều trị. <strong>Không con đường nào «thay» con đường kia.</strong></p>
				</div>
			</div>
		</section>

		<!-- ======================= 3 lanes ======================= -->
<?php fit_native_cut( 'section130' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-lanes-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Ba cơ chế, ba con đường</p>
					<h2 id="fmx-lanes-title">Rụng tóc androgenetic được chạm tới ở đâu?</h2>
					<p class="fmx-head__sub">Cùng một vấn đề — nang tóc teo dần dưới ảnh hưởng của DHT và chu kỳ rút ngắn — nhưng mỗi con đường chạm vào một điểm khác nhau, hoặc không chạm trực tiếp vào cơ chế bệnh lý nào.</p>
				</header>
				<div class="fmx-lanes">
					<article class="fmx-lane">
						<div class="fmx-lane__head">
							<span class="fmx-lane__index" aria-hidden="true">A</span>
							<h3>Trục DHT — nơi thuốc ức chế tác động</h3>
						</div>
						<div class="fmx-pathway" role="img" aria-label="Sơ đồ: testosterone qua enzyme 5-alpha-reductase thành DHT, DHT tác động làm nang tóc teo nhỏ">
							<span class="fmx-pathway__node">Testosterone</span>
							<span class="fmx-pathway__edge"><i>5α-reductase</i></span>
							<span class="fmx-pathway__node fmx-pathway__node--hot">DHT</span>
							<span class="fmx-pathway__edge"><i>làm nang teo nhỏ</i></span>
							<span class="fmx-pathway__node">Nang tóc</span>
						</div>
						<p>Trong rụng tóc do nội tiết tố androgen và di truyền, enzyme 5α-reductase chuyển testosterone thành DHT — yếu tố khiến nang nhạy cảm teo nhỏ dần. Thuốc kê đơn <strong>finasteride</strong> ức chế đúng enzyme này: đây mới là «chất ức chế DHT» theo nghĩa y khoa, và hoàn toàn là quyết định của bác sĩ.</p>
						<p class="fmx-lane__tag">Thuốc kê đơn · bằng chứng lâm sàng mạnh</p>
					</article>
					<article class="fmx-lane">
						<div class="fmx-lane__head">
							<span class="fmx-lane__index" aria-hidden="true">B</span>
							<h3>Minoxidil — chạm trực tiếp chu kỳ nang</h3>
						</div>
						<div class="fmx-lane__diagram" role="img" aria-label="Sơ đồ: minoxidil tác động trực tiếp lên nang tóc, hỗ trợ kéo dài pha mọc, không qua trục DHT">
							<svg viewBox="0 0 300 96" aria-hidden="true" focusable="false">
								<circle cx="150" cy="48" r="31" fill="none" stroke="rgba(16,20,22,.48)" stroke-width="2.5"/>
								<path d="M144.5 17.2 A31 31 0 1 1 139.6 77.1" fill="none" stroke="#47738F" stroke-width="5" stroke-linecap="round"/>
								<polygon points="131.4,74.8 141.4,73.9 138.4,82.2" fill="#47738F" stroke="none"/>
								<path d="M146.2 63.3L147.1 57.9L147.9 52.6L148.6 47.4L149.1 42.2L149.4 37.1L149.6 32.0L149.2 32.0L148.6 37.0L147.8 42.0L146.9 47.1L145.9 52.3L144.7 57.5L143.4 62.7Z" fill="#101416" stroke="none"/>
								<path d="M155.8 63.2L156.5 58.9L157.0 54.8L157.4 50.8L157.8 47.1L158.0 43.5L158.2 40.0L157.8 40.0L157.3 43.4L156.8 46.9L156.2 50.7L155.5 54.5L154.7 58.6L153.8 62.8Z" fill="#101416" stroke="none" opacity=".62"/>
								<ellipse cx="146" cy="65" rx="2.6" ry="3.4" fill="#101416" stroke="none" opacity=".8"/>
								<ellipse cx="156" cy="64" rx="2.2" ry="2.9" fill="#101416" stroke="none" opacity=".55"/>
							</svg>
						</div>
						<p>Minoxidil không đi qua trục DHT. Thuốc chuyển hóa thành minoxidil sulfate tại nang, mở kênh potassium và <strong>hỗ trợ kéo dài pha mọc (anagen)</strong> — cần dùng liên tục, vì khi ngừng thì phần tóc được thuốc hỗ trợ thường mất trong 3–4 tháng.</p>
						<p class="fmx-lane__tag">Thuốc bôi · <?php echo esc_html( $fmx_drug_level_txt ); ?> · cần duy trì liên tục</p>
					</article>
					<article class="fmx-lane">
						<div class="fmx-lane__head">
							<span class="fmx-lane__index" aria-hidden="true">C</span>
							<h3>Chăm sóc nang tóc hằng ngày — nuôi môi trường</h3>
						</div>
						<div class="fmx-lane__diagram" role="img" aria-label="Sơ đồ ba bước: làm sạch đúng, da đầu khỏe, môi trường nang được nuôi dưỡng">
							<svg viewBox="0 0 300 96" aria-hidden="true" focusable="false">
								<circle cx="56" cy="46" r="23" fill="#E2EBF0" stroke="#BFC6CB"/>
								<path d="M56 32 C60 38 64 43 64 48 a8 8 0 0 1 -16 0 c0-5 4-10 8-16Z" fill="none" stroke="#276A5B" stroke-width="2" stroke-linejoin="round"/>
								<path d="M88 46 h20" stroke="rgba(16,20,22,.48)" stroke-width="2"/>
								<path d="m104 42 6 4-6 4" fill="none" stroke="rgba(16,20,22,.48)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								<circle cx="136" cy="46" r="23" fill="#E2EBF0" stroke="#BFC6CB"/>
								<path d="M126 50 q5-7 10 0 q5 7 10 0" fill="none" stroke="#276A5B" stroke-width="2" stroke-linecap="round"/>
								<path d="M131 42 l1.5-9 M138 40 l0-10 M145 42 l-1.5-9" stroke="#101416" stroke-width="1.8" stroke-linecap="round"/>
								<path d="M168 46 h20" stroke="rgba(16,20,22,.48)" stroke-width="2"/>
								<path d="m184 42 6 4-6 4" fill="none" stroke="rgba(16,20,22,.48)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								<circle cx="216" cy="46" r="23" fill="#FFFFFF" stroke="#276A5B"/>
								<path d="M216.7 50.3L217.2 47.3L217.6 44.3L218.0 41.4L218.2 38.5L218.4 35.7L218.4 33.0L218.0 33.0L217.5 35.6L217.0 38.4L216.4 41.1L215.8 43.9L215.0 46.8L214.1 49.7Z" fill="#101416" stroke="none"/>
								<ellipse cx="216" cy="52" rx="3.4" ry="4.4" fill="none" stroke="#276A5B" stroke-width="2"/>
							</svg>
						</div>
						<p>Con đường thứ ba không chạm vào cơ chế bệnh lý nào: <strong>làm sạch đúng — giữ da đầu khỏe — nuôi dưỡng môi trường nang</strong>, đều đặn mỗi ngày. Các chất như caffeine được nghiên cứu ex vivo trên nang tóc người nuôi cấy — bằng chứng cơ chế đáng quý, nhưng không tương đương thuốc điều trị.</p>
						<p class="fmx-lane__tag">Mỹ phẩm · <?php echo esc_html( $fmx_caf_level_txt ); ?> + cơ sở chăm sóc · đều đặn lâu dài</p>
					</article>
				</div>
			</div>
		</section>

		<!-- ======================= comparison table ======================= -->
<?php fit_native_cut( 'section201' ); ?>
		<section class="fmx-section fmx-section--soft" aria-labelledby="fmx-table-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Đặt cạnh nhau</p>
					<h2 id="fmx-table-title">So sánh thẳng thắn theo năm tiêu chí</h2>
					<p class="fmx-head__sub">Không có con đường nào «thắng» — chỉ có con đường phù hợp với hoàn cảnh và mức sẵn sàng của bạn lúc này.</p>
				</header>
				<div class="fmx-tablewrap">
					<table class="fmx-table">
						<caption class="fmx-sr-only">So sánh minoxidil và quy trình chăm sóc nang tóc bằng mỹ phẩm theo vai trò, bằng chứng, cam kết sử dụng, điều xảy ra khi ngừng và đối tượng nên cân nhắc</caption>
						<thead>
							<tr>
								<th scope="col"><span class="fmx-table__th-inner">Tiêu chí</span></th>
								<th scope="col"><span class="fmx-table__th-inner">Minoxidil <small>thuốc — chất tham khảo</small></span></th>
								<th scope="col"><span class="fmx-table__th-inner">Quy trình chăm sóc bằng mỹ phẩm <small>như FIT</small></span></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $fmx_rows as $fmx_row ) : ?>
								<tr>
									<th scope="row" data-th="Tiêu chí"><?php echo esc_html( $fmx_row['label'] ); ?></th>
									<td data-th="Minoxidil — thuốc"><?php echo esc_html( $fmx_row['drug'] ); ?></td>
									<td data-th="Quy trình chăm sóc bằng mỹ phẩm"><?php echo esc_html( $fmx_row['care'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<p class="fmx-table__foot">Một điểm chung đáng nhớ: <strong>cả hai con đường đều cần duy trì thói quen</strong> — sinh học của tóc không có «xong một lần». Khác biệt nằm ở vai trò, bằng chứng và mức ràng buộc y khoa.</p>
			</div>
		</section>

		<!-- ======================= decision guide ======================= -->
<?php fit_native_cut( 'section234' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-guide-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Định hướng cá nhân</p>
					<h2 id="fmx-guide-title">Bạn đang ở đâu trong hành trình này?</h2>
					<p class="fmx-head__sub">Chọn tình huống gần với bạn nhất — phần gợi ý bên dưới viết riêng cho từng hoàn cảnh, thẳng thắn và không né tránh.</p>
				</header>

				<div class="fmx-guide" data-fmx-switch data-fmx-noun="tình huống">
					<div class="fmx-guide__picker" role="tablist" aria-label="Chọn tình huống của bạn">
						<?php foreach ( $fmx_situations as $fmx_i => $fmx_sit ) : ?>
							<button type="button" role="tab" class="fmx-guide__tab" id="fmx-g-tab-<?php echo esc_attr( $fmx_sit['id'] ); ?>" aria-controls="fmx-g-panel-<?php echo esc_attr( $fmx_sit['id'] ); ?>" aria-selected="<?php echo 0 === $fmx_i ? 'true' : 'false'; ?>" data-fmx-tab>
								<span class="fmx-guide__tab-num" aria-hidden="true"><?php echo esc_html( $fmx_i + 1 ); ?></span>
								<span class="fmx-guide__tab-label"><?php echo esc_html( $fmx_sit['label'] ); ?></span>
								<span class="fmx-guide__tab-hint"><?php echo esc_html( $fmx_sit['hint'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
					<div class="fmx-guide__panels">
						<?php foreach ( $fmx_situations as $fmx_i => $fmx_sit ) : ?>
							<article class="fmx-guide__panel" role="tabpanel" id="fmx-g-panel-<?php echo esc_attr( $fmx_sit['id'] ); ?>" aria-labelledby="fmx-g-tab-<?php echo esc_attr( $fmx_sit['id'] ); ?>" data-fmx-panel>
								<p class="fmx-guide__panel-kicker"><?php echo esc_html( $fmx_sit['hint'] ); ?></p>
								<h3><?php echo esc_html( $fmx_sit['title'] ); ?></h3>
								<p><?php echo esc_html( $fmx_sit['body'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
					<p class="fmx-live" data-fmx-live aria-live="polite"></p>
				</div>
				<p class="fmx-guide__foot">Gợi ý trên là định hướng chung cho từng tình huống — không phải chẩn đoán. Khi nghi ngờ, lựa chọn an toàn luôn là hỏi bác sĩ da liễu.</p>
			</div>
		</section>

		<!-- ======================= FIT philosophy ======================= -->
<?php fit_native_cut( 'section268' ); ?>
		<section class="fmx-section fmx-section--soft" aria-labelledby="fmx-fit-title">
			<div class="fit-container fmx-philosophy">
				<div class="fmx-philosophy__intro">
					<p class="fit-eyebrow fmx-eyebrow">Con đường của FIT</p>
					<h2 id="fmx-fit-title">Nuôi dưỡng tận gốc — triết lý chăm sóc của FIT</h2>
					<p>FIT chọn con đường thứ ba: không điều trị, không hứa hẹn — chỉ chăm sóc da đầu mỗi ngày bằng một quy trình đơn giản, minh bạch và bền bỉ. Vì chúng tôi tin <strong>da đầu khỏe thì tóc mới có điều kiện khỏe</strong> — và điều đó không đến từ một tuần dùng thử.</p>
				</div>
				<ul class="fmx-philosophy__list">
					<li>
						<strong>Không hứa kết quả nhanh.</strong>
						<span>Chu kỳ tóc tính bằng tháng. FIT luôn nói rõ: hãy cho quy trình ít nhất 8–12 tuần như mọi thói quen chăm sóc nghiêm túc, và theo dõi thay đổi bằng chính ảnh của bạn.</span>
					</li>
					<li>
						<strong>Minh bạch đến từng chất.</strong>
						<span>Mọi thành phần FIT giới thiệu đều có trang riêng trong atlas — bằng chứng ở đâu, giới hạn ở đâu, viết rõ không né tránh.</span>
					</li>
					<li>
						<strong>An toàn cho dùng lâu dài.</strong>
						<span>Mỹ phẩm chăm sóc không mang ràng buộc y khoa của thuốc — phù hợp làm nền hằng ngày trong nhiều năm, kể cả bên cạnh một quyết định điều trị riêng.</span>
					</li>
				</ul>
				<nav class="fmx-philosophy__links" aria-label="Khám phá thêm về FIT">
					<a class="fmx-pill" href="<?php echo esc_url( home_url( '/thanh-phan/' ) ); ?>">Atlas thành phần <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fmx-pill" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">Làm trắc nghiệm chọn sản phẩm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fmx-pill" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai dòng hương <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fmx-pill" href="<?php echo esc_url( home_url( '/kien-thuc/' ) ); ?>">Đọc thêm trong mục Kiến thức <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</nav>
			</div>
		</section>

		<!-- ======================= CTA band ======================= -->
<?php fit_native_cut( 'section299' ); ?>
		<section class="fmx-section fmx-section--tight" aria-labelledby="fmx-cta-title">
			<div class="fit-container">
				<div class="fmx-cta">
					<div class="fmx-cta__copy">
						<p class="fit-eyebrow fmx-eyebrow fmx-eyebrow--dark">Bắt đầu nhẹ nhàng</p>
						<h2 id="fmx-cta-title">Nếu hôm nay bạn chọn con đường chăm sóc</h2>
						<p>Ba câu hỏi ngắn về tóc và da đầu của bạn — FIT gợi ý quy trình phù hợp để bắt đầu, kèm lời nhắc trung thực: kiên nhẫn 8–12 tuần, và khám bác sĩ nếu rụng tóc đang tiến triển.</p>
					</div>
					<div class="fmx-cta__actions">
						<a class="fmx-cta__btn" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">Làm trắc nghiệm 1 phút <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<a class="fmx-cta__ghost" href="<?php echo esc_url( home_url( '/thanh-phan/' ) ); ?>">Xem thành phần trước đã</a>
					</div>
				</div>
			</div>
		</section>

		<?php if ( trim( (string) get_the_content() ) ) : ?>
			<div class="fit-container fmx-editor">
				<div class="fit-prose"><?php the_content(); ?></div>
			</div>
		<?php endif; ?>

	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
