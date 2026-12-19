<?php
/**
 * Template Name: FIT Pages — chất ức chế DHT
 * DHT science pillar (/dht-blocker-la-gi/, also /dht-la-gi/).
 *
 * Interactive scientific explainer: what DHT is, how the testosterone
 * to DHT pathway works, why not every hair loss is a DHT problem, and
 * what the evidence ladder actually looks like for each group of
 * substances — from prescription drugs down to botanicals and cosmetic
 * care. All study data is pulled from the shared evidence library
 * (inc/fit-ingredients-data.php); this template invents no study and
 * states no concentration. Honest YMYL framing throughout: cosmetics
 * are not medicine and do not replace a dermatologist.
 *
 * SEO metadata (title/description) is owned by Rank Math — this
 * template outputs none.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

/* -------------------------------------------------- evidence data prep */
$fsc_levels      = fit_ingredient_evidence_levels();
$fsc_ladder_slugs = array( 'finasteride', 'saw-palmetto', 'rosemary', 'caffeine' );
$fsc_entries     = array();
foreach ( $fsc_ladder_slugs as $fsc_slug ) {
	$fsc_entry = fit_ingredient( $fsc_slug );
	if ( is_array( $fsc_entry ) ) {
		$fsc_entries[] = $fsc_entry;
	}
}

/* Unique study citations across the entries used on this page, keyed by
   URL so overlapping entries never duplicate a source. */
$fsc_sources = array();
foreach ( $fsc_entries as $fsc_entry ) {
	foreach ( (array) $fsc_entry['studies'] as $fsc_study ) {
		$fsc_key = isset( $fsc_study['url'] ) ? (string) $fsc_study['url'] : '';
		if ( '' === $fsc_key || isset( $fsc_sources[ $fsc_key ] ) ) {
			continue;
		}
		$fsc_sources[ $fsc_key ] = array(
			'ingredient' => (string) $fsc_entry['name'],
			'year'       => isset( $fsc_study['year'] ) ? (string) $fsc_study['year'] : '',
			'type'       => isset( $fsc_study['type'] ) ? (string) $fsc_study['type'] : '',
			'source'     => isset( $fsc_study['source'] ) ? (string) $fsc_study['source'] : $fsc_key,
			'url'        => $fsc_key,
		);
	}
}

/* Pathway steps: keyed copy for the interactive diagram. Each step is a
   plain-language explanation rendered in full for no-JS readers; with
   JS the panels become a single detail view driven by the node tabs. */
$fsc_steps = array(
	'testosterone' => array(
		'num'    => '1',
		'short'  => 'Testosterone',
		'sub'    => 'hormone nền',
		'title'  => 'Testosterone — hormone bình thường của cơ thể',
		'body'   => 'Testosterone là hormone sinh lý cần thiết ở cả nam và nữ, tham gia nhiều chức năng của cơ thể. Bản thân nó không phải “thủ phạm” gây rụng tóc — nó chỉ là nguyên liệu đầu vào: một phần nhỏ testosterone được chuyển hóa thành DHT tại các mô nhạy cảm, trong đó có da đầu. Phần lớn người rụng tóc nội tiết tố androgen do di truyền có nồng độ hormone trong máu hoàn toàn bình thường.',
		'note'   => 'Ghi nhớ: vấn đề không nằm ở việc cơ thể “có testosterone”.',
	),
	'enzyme'       => array(
		'num'    => '2',
		'short'  => 'Enzyme 5α-reductase',
		'sub'    => 'khâu chuyển hóa',
		'title'  => 'Enzyme 5α-reductase — khâu chuyển hóa then chốt',
		'body'   => 'Enzyme 5α-reductase hiện diện trong nhiều mô, gồm cả nang tóc, và làm nhiệm vụ chuyển testosterone thành DHT. Trên sơ đồ, vòng trái của DHT mất đi một nốt đôi so với testosterone — đó chính là kết quả của bước khử này. Đây là khâu mà finasteride (thuốc kê đơn) ức chế trực tiếp. Các chất thực vật được gọi là “Chất ức chế DHT tự nhiên” như saw palmetto cũng được giả thuyết tác động khâu này, nhưng ở mức nhẹ hơn nhiều.',
		'note'   => 'Ghi nhớ: “chặn DHT” theo nghĩa y khoa nghĩa là tác động vào khâu enzyme này.',
	),
	'dht'          => array(
		'num'    => '3',
		'short'  => 'DHT',
		'sub'    => 'dihydrotestosterone',
		'title'  => 'DHT — androgen mạnh, vẫn là hormone bình thường',
		'body'   => 'DHT (dihydrotestosterone) gắn với thụ thể androgen mạnh hơn testosterone và có vai trò sinh lý riêng ở nhiều mô. DHT không phải “hormone xấu” hay chất độc — cơ thể nam và nữ đều có DHT. Vấn đề rụng tóc chỉ xuất hiện khi DHT gặp nang tóc mang yếu tố nhạy cảm di truyền ở bước kế tiếp.',
		'note'   => 'Ghi nhớ: chặn DHT hoàn toàn không phải mục tiêu — và cũng không an toàn.',
	),
	'follicle'     => array(
		'num'    => '4',
		'short'  => 'Nang tóc nhạy cảm',
		'sub'    => 'teo nhỏ theo chu kỳ',
		'title'  => 'Nang tóc nhạy cảm di truyền — nơi vấn đề thực sự bắt đầu',
		'body'   => 'Ở người có yếu tố di truyền, thụ thể tại nang tóc vùng trán và đỉnh đầu phản ứng mạnh với DHT. Qua mỗi chu kỳ mọc, nang teo nhỏ lại một chút (miniaturization): sợi tóc sau ngắn hơn, mảnh hơn, nhạt màu hơn sợi trước, cho tới khi chỉ còn sợi tơ mảnh gần như không nhìn thấy. Nang tóc vùng chân tóc hai bên và sau gáy thường không nhạy với DHT — đó là lý do kiểu rụng này có hình mẫu đặc trưng thay vì rụng đều khắp đầu.',
		'note'   => 'Ghi nhớ: diễn tiến này thường kéo dài nhiều năm, không phải chuyện một sớm một chiều.',
	),
);
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-pages fit-dht-page">
	<?php while ( have_posts() ) : the_post(); ?>

	<!-- 1 · Hero: light editorial masthead + quick answer -------------- -->
<?php fit_native_cut( 'section96' ); ?>
	<section class="fsc-hero" aria-labelledby="fsc-hero-title">
		<div class="fit-container fsc-hero__grid">
			<div class="fsc-hero__intro">
				<?php fit_breadcrumbs( array( array( 'Kiến thức', home_url( '/kien-thuc/' ) ), array( get_the_title(), null ) ) ); ?>
				<p class="fit-eyebrow fsc-eyebrow">Khoa học nang tóc</p>
				<h1 id="fsc-hero-title"><?php the_title(); ?></h1>
				<p class="fsc-hero__lead">DHT là hormone bình thường của cơ thể — nhưng với người có nang tóc nhạy cảm di truyền, nó là tâm điểm của rụng tóc nội tiết tố androgen do di truyền. Trang này dựng lại con đường sinh học của DHT, đặt “chất ức chế DHT” vào đúng ngữ cảnh và xếp từng nhóm chất theo mức bằng chứng thật, để bạn đọc quảng cáo với con mắt tỉnh táo.</p>
			</div>
			<aside class="fsc-answer" aria-label="Câu trả lời nhanh">
				<p class="fsc-answer__label">Câu trả lời nhanh</p>
				<p class="fsc-answer__text"><strong>DHT</strong> (dihydrotestosterone) là hormone chuyển hóa từ testosterone nhờ enzyme 5α-reductase. <strong>chất ức chế DHT</strong> (chất chặn DHT) là nhóm chất cản trở con đường này — từ thuốc kê đơn ức chế enzyme cho tới các chiết xuất thực vật đang được nghiên cứu. Với người có nang tóc nhạy cảm di truyền, DHT gắn vào nang và khiến nang teo nhỏ dần qua từng chu kỳ mọc.</p>
			</aside>
		</div>
	</section>

	<!-- 2 · Interactive pathway diagram -------------------------------- -->
<?php fit_native_cut( 'section112' ); ?>
	<section class="fit-container fsc-section fsc-pathway" aria-labelledby="fsc-pathway-title" data-fsc-pathway>
		<header class="fsc-section-head">
			<p class="fit-eyebrow fsc-eyebrow">Con đường sinh học</p>
			<h2 id="fsc-pathway-title">Từ testosterone tới nang tóc teo nhỏ</h2>
			<p class="fsc-section-intro">Bốn mắt xích của cùng một con đường. Chạm vào từng bước để đọc giải thích bằng ngôn ngữ thường ngày — hoặc đọc tuần tự tất cả bên dưới.</p>
		</header>

		<div class="fsc-pathway__stage">
			<!-- Wide horizontal layout (≥ 761px). Static scientific visual; the
			     interactive layer is the real HTML button row below. -->
			<svg class="fsc-pathway__svg fsc-pathway__svg--wide" viewBox="0 0 1040 340" role="img" aria-labelledby="fsc-svg-wide-title fsc-svg-wide-desc">
				<title id="fsc-svg-wide-title">Sơ đồ con đường DHT</title>
				<desc id="fsc-svg-wide-desc">Testosterone được enzyme 5α-reductase chuyển hóa thành DHT; DHT tác động lên nang tóc nhạy cảm di truyền khiến nang teo nhỏ dần qua các chu kỳ mọc.</desc>
				<defs>
					<!-- Steroid nucleus, centered on origin: three fused cyclohexane
					     hexagons (rings A–C), cyclopentane envelope (ring D), the two
					     angular methyl ticks, the C3 ketone and the 17-OH. -->
					<g id="fsc-mol-rings" fill="none" stroke-linejoin="round" stroke-linecap="round">
						<polygon points="-39.5,-16 -25.64,-8 -25.64,8 -39.5,16 -53.36,8 -53.36,-8" />
						<polygon points="-11.79,-16 2.07,-8 2.07,8 -11.79,16 -25.64,8 -25.64,-8" />
						<polygon points="15.93,-16 29.79,-8 29.79,8 15.93,16 2.07,8 2.07,-8" />
						<polygon points="29.79,-8 43,-15 53.5,0 43,15 29.79,8" />
						<line x1="-25.64" y1="-8" x2="-25.64" y2="-19" />
						<line x1="29.79" y1="-8" x2="29.79" y2="-19" />
						<line x1="-54.5" y1="9.5" x2="-54.5" y2="22" />
						<line x1="-52.2" y1="9.5" x2="-52.2" y2="22" />
						<line x1="43" y1="15" x2="43" y2="26" />
					</g>
					<g id="fsc-mol-labels" stroke="none" fill="#082B25">
						<text class="fsc-mol__atom" x="-53.4" y="34" text-anchor="middle">O</text>
						<text class="fsc-mol__atom" x="43" y="38" text-anchor="middle">OH</text>
					</g>
					<!-- Testosterone = nucleus + the C4=C5 double bond inside ring A
					     (lower-right edge); DHT is the same drawing without it. -->
					<g id="fsc-mol-t">
						<use href="#fsc-mol-rings" />
						<line x1="-29.6" y1="6.8" x2="-38.5" y2="12" class="fsc-mol__double" />
						<use href="#fsc-mol-labels" />
					</g>
					<g id="fsc-mol-d">
						<use href="#fsc-mol-rings" />
						<use href="#fsc-mol-labels" />
					</g>
					<!-- Hair follicle cross-sections at three miniaturization stages,
					     origin at the skin surface: white tube, amber papilla, tapered
					     dark hair rising above the surface. -->
					<g id="fsc-fol-a">
						<path class="fsc-fol__tube" d="M -5.5 0 C -6.8 26 -10.6 52 -11 78 C -11.3 98 -6.2 112 0 114 C 6.2 112 11.3 98 11 78 C 10.6 52 6.8 26 5.5 0" />
						<ellipse class="fsc-fol__bulb" cx="0" cy="102" rx="5.6" ry="8" />
						<polygon class="fsc-fol__hair" points="-1.7,96 1.7,96 .8,-30 -.8,-30" />
					</g>
					<g id="fsc-fol-b">
						<path class="fsc-fol__tube" d="M -4.2 0 C -5.2 19 -7.6 40 -7.8 58 C -8 73 -4.2 80.5 0 82 C 4.2 80.5 8 73 7.8 58 C 7.6 40 5.2 19 4.2 0" />
						<ellipse class="fsc-fol__bulb" cx="0" cy="71" rx="4.2" ry="5.8" />
						<polygon class="fsc-fol__hair" points="-1.3,64 1.3,64 .6,-22 -.6,-22" />
					</g>
					<g id="fsc-fol-c">
						<path class="fsc-fol__tube" d="M -2.8 0 C -3.3 12 -4.6 25 -4.6 35 C -4.6 43.5 -2.2 47.5 0 48.5 C 2.2 47.5 4.6 43.5 4.6 35 C 4.6 25 3.3 12 2.8 0" />
						<ellipse class="fsc-fol__bulb" cx="0" cy="40" rx="2.8" ry="3.8" />
						<polygon class="fsc-fol__hair" points="-.9,34 .9,34 .4,-12 -.4,-12" />
					</g>
				</defs>

				<!-- conversion arrows: enzyme hexagon sits on the first arrow -->
				<line class="fsc-svg-arrow" x1="234" y1="168" x2="530" y2="168" />
				<line class="fsc-svg-arrow" x1="694" y1="168" x2="740" y2="168" />
				<path class="fsc-svg-arrowhead" d="M 522 161 L 532 168 L 522 175" />
				<path class="fsc-svg-arrowhead" d="M 732 161 L 742 168 L 732 175" />

				<!-- node 1 · testosterone -->
				<g class="fsc-svg-node" data-fsc-node="testosterone">
					<circle class="fsc-svg-chip" cx="150" cy="34" r="12" />
					<text class="fsc-svg-chipnum" x="150" y="38.5" text-anchor="middle">1</text>
					<g class="fsc-mol" transform="translate(150 168) scale(1.3)"><use href="#fsc-mol-t" /></g>
					<text class="fsc-svg-label" x="150" y="252" text-anchor="middle">Testosterone</text>
					<text class="fsc-svg-sub" x="150" y="271" text-anchor="middle">hormone nền bình thường</text>
				</g>

				<!-- node 2 · enzyme on the conversion arrow -->
				<g class="fsc-svg-node" data-fsc-node="enzyme">
					<circle class="fsc-svg-chip" cx="390" cy="34" r="12" />
					<text class="fsc-svg-chipnum" x="390" y="38.5" text-anchor="middle">2</text>
					<polygon class="fsc-svg-enzyme" points="390,137 416.8,152.5 416.8,183.5 390,199 363.2,183.5 363.2,152.5" />
					<text class="fsc-svg-enzyme-symbol" x="390" y="174" text-anchor="middle">5α</text>
					<text class="fsc-svg-label" x="390" y="252" text-anchor="middle">Enzyme 5α-reductase</text>
					<text class="fsc-svg-sub" x="390" y="271" text-anchor="middle">khâu chuyển hóa</text>
				</g>

				<!-- node 3 · DHT -->
				<g class="fsc-svg-node" data-fsc-node="dht">
					<circle class="fsc-svg-chip" cx="620" cy="34" r="12" />
					<text class="fsc-svg-chipnum" x="620" y="38.5" text-anchor="middle">3</text>
					<g class="fsc-mol" transform="translate(620 168) scale(1.3)"><use href="#fsc-mol-d" /></g>
					<text class="fsc-svg-label" x="620" y="252" text-anchor="middle">DHT</text>
					<text class="fsc-svg-sub" x="620" y="271" text-anchor="middle">dihydrotestosterone</text>
				</g>

				<!-- node 4 · follicle miniaturization -->
				<g class="fsc-svg-node" data-fsc-node="follicle">
					<circle class="fsc-svg-chip" cx="880" cy="34" r="12" />
					<text class="fsc-svg-chipnum" x="880" y="38.5" text-anchor="middle">4</text>
					<rect class="fsc-svg-skin" x="756" y="110" width="254" height="148" rx="14" />
					<line class="fsc-svg-skinline" x1="758" y1="110" x2="1008" y2="110" />
					<use href="#fsc-fol-a" transform="translate(804 112) rotate(7)" />
					<use href="#fsc-fol-b" transform="translate(885 112) rotate(7)" />
					<use href="#fsc-fol-c" transform="translate(967 112) rotate(7)" />
					<line class="fsc-svg-progress" x1="830" y1="146" x2="854" y2="146" />
					<path class="fsc-svg-arrowhead fsc-svg-arrowhead--small" d="M 848 141.5 L 856 146 L 848 150.5" />
					<line class="fsc-svg-progress" x1="913" y1="146" x2="937" y2="146" />
					<path class="fsc-svg-arrowhead fsc-svg-arrowhead--small" d="M 931 141.5 L 939 146 L 931 150.5" />
					<text class="fsc-svg-label" x="883" y="292" text-anchor="middle">Nang tóc nhạy cảm di truyền</text>
					<text class="fsc-svg-sub" x="883" y="311" text-anchor="middle">teo nhỏ dần qua các chu kỳ mọc</text>
				</g>
			</svg>

			<!-- Tall vertical layout (< 761px): same content, reflowed so text
			     stays near 1:1 scale on phones. -->
			<svg class="fsc-pathway__svg fsc-pathway__svg--tall" viewBox="0 0 440 742" role="img" aria-labelledby="fsc-svg-tall-title fsc-svg-tall-desc">
				<title id="fsc-svg-tall-title">Sơ đồ con đường DHT</title>
				<desc id="fsc-svg-tall-desc">Testosterone được enzyme 5α-reductase chuyển hóa thành DHT; DHT tác động lên nang tóc nhạy cảm di truyền khiến nang teo nhỏ dần qua các chu kỳ mọc.</desc>

				<!-- node 1 -->
				<g class="fsc-svg-node" data-fsc-node="testosterone">
					<circle class="fsc-svg-chip" cx="64" cy="26" r="12" />
					<text class="fsc-svg-chipnum" x="64" y="30.5" text-anchor="middle">1</text>
					<text class="fsc-svg-label" x="86" y="31">Testosterone</text>
					<text class="fsc-svg-sub" x="86" y="50">hormone nền bình thường</text>
					<g class="fsc-mol" transform="translate(220 108) scale(1.15)"><use href="#fsc-mol-t" /></g>
				</g>
				<line class="fsc-svg-arrow" x1="220" y1="158" x2="220" y2="196" />
				<path class="fsc-svg-arrowhead" d="M 213 188 L 220 198 L 227 188" />

				<!-- node 2 -->
				<g class="fsc-svg-node" data-fsc-node="enzyme">
					<circle class="fsc-svg-chip" cx="64" cy="212" r="12" />
					<text class="fsc-svg-chipnum" x="64" y="216.5" text-anchor="middle">2</text>
					<text class="fsc-svg-label" x="86" y="217">Enzyme 5α-reductase</text>
					<text class="fsc-svg-sub" x="86" y="236">khâu chuyển hóa</text>
					<polygon class="fsc-svg-enzyme" points="220,250 246.8,265.5 246.8,296.5 220,312 193.2,296.5 193.2,265.5" />
					<text class="fsc-svg-enzyme-symbol" x="220" y="287" text-anchor="middle">5α</text>
				</g>
				<line class="fsc-svg-arrow" x1="220" y1="318" x2="220" y2="356" />
				<path class="fsc-svg-arrowhead" d="M 213 348 L 220 358 L 227 348" />

				<!-- node 3 -->
				<g class="fsc-svg-node" data-fsc-node="dht">
					<circle class="fsc-svg-chip" cx="64" cy="372" r="12" />
					<text class="fsc-svg-chipnum" x="64" y="376.5" text-anchor="middle">3</text>
					<text class="fsc-svg-label" x="86" y="377">DHT</text>
					<text class="fsc-svg-sub" x="86" y="396">dihydrotestosterone</text>
					<g class="fsc-mol" transform="translate(220 442) scale(1.15)"><use href="#fsc-mol-d" /></g>
				</g>
				<line class="fsc-svg-arrow" x1="220" y1="492" x2="220" y2="528" />
				<path class="fsc-svg-arrowhead" d="M 213 520 L 220 530 L 227 520" />

				<!-- node 4 -->
				<g class="fsc-svg-node" data-fsc-node="follicle">
					<circle class="fsc-svg-chip" cx="64" cy="544" r="12" />
					<text class="fsc-svg-chipnum" x="64" y="548.5" text-anchor="middle">4</text>
					<text class="fsc-svg-label" x="86" y="549">Nang tóc nhạy cảm</text>
					<text class="fsc-svg-sub" x="86" y="568">teo nhỏ dần qua các chu kỳ mọc</text>
					<rect class="fsc-svg-skin" x="64" y="606" width="312" height="120" rx="14" />
					<line class="fsc-svg-skinline" x1="66" y1="606" x2="374" y2="606" />
					<use href="#fsc-fol-a" transform="translate(127 607) rotate(7) scale(.85)" />
					<use href="#fsc-fol-b" transform="translate(222 607) rotate(7) scale(.85)" />
					<use href="#fsc-fol-c" transform="translate(317 607) rotate(7) scale(.85)" />
					<line class="fsc-svg-progress" x1="160" y1="644" x2="184" y2="644" />
					<path class="fsc-svg-arrowhead fsc-svg-arrowhead--small" d="M 178 639.5 L 186 644 L 178 648.5" />
					<line class="fsc-svg-progress" x1="256" y1="644" x2="280" y2="644" />
					<path class="fsc-svg-arrowhead fsc-svg-arrowhead--small" d="M 274 639.5 L 282 644 L 274 648.5" />
				</g>
			</svg>
		</div>

		<!-- Node tabs: hidden until JS enhances them into the detail-panel
		     controller. Without JS every explanation below stays visible. -->
		<div class="fsc-pathway__tabs" role="tablist" aria-label="Các bước trong con đường DHT" data-fsc-tabs>
			<?php
			$fsc_i = 0;
			foreach ( $fsc_steps as $fsc_key => $fsc_step ) :
				$fsc_i++;
				?>
				<button type="button" class="fsc-tab" role="tab" id="fsc-tab-<?php echo esc_attr( $fsc_key ); ?>" aria-controls="fsc-panel-<?php echo esc_attr( $fsc_key ); ?>" aria-selected="<?php echo 1 === $fsc_i ? 'true' : 'false'; ?>" tabindex="<?php echo 1 === $fsc_i ? '0' : '-1'; ?>" data-fsc-tab="<?php echo esc_attr( $fsc_key ); ?>">
					<span class="fsc-tab__num" aria-hidden="true"><?php echo esc_html( $fsc_step['num'] ); ?></span>
					<span class="fsc-tab__text">
						<strong><?php echo esc_html( $fsc_step['short'] ); ?></strong>
						<small><?php echo esc_html( $fsc_step['sub'] ); ?></small>
					</span>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="fsc-pathway__panels" data-fsc-panels>
			<?php foreach ( $fsc_steps as $fsc_key => $fsc_step ) : ?>
				<article class="fsc-panel" id="fsc-panel-<?php echo esc_attr( $fsc_key ); ?>" role="tabpanel" aria-labelledby="fsc-tab-<?php echo esc_attr( $fsc_key ); ?>" data-fsc-panel="<?php echo esc_attr( $fsc_key ); ?>">
					<h3><span class="fsc-panel__num" aria-hidden="true"><?php echo esc_html( $fsc_step['num'] ); ?></span> <?php echo esc_html( $fsc_step['title'] ); ?></h3>
					<p><?php echo esc_html( $fsc_step['body'] ); ?></p>
					<p class="fsc-panel__note"><?php echo esc_html( $fsc_step['note'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<aside class="fsc-honest" aria-label="Lưu ý quan trọng về hormone">
			<p><strong>Hormone không phải kẻ xấu.</strong> Testosterone và DHT đều là hormone bình thường, cần thiết cho cơ thể. Rụng tóc kiểu nội tiết tố androgen và di truyền không xảy ra vì hormone “quá cao” hay cơ thể “tiết sai” — khác biệt nằm ở <em>độ nhạy di truyền của chính nang tóc</em>. Đây là lý do hai người có cùng mức hormone vẫn có thể giữ tóc rất khác nhau.</p>
		</aside>
	</section>

	<!-- 3 · Not every hair loss is DHT ---------------------------------- -->
<?php fit_native_cut( 'section320' ); ?>
	<section class="fit-container fsc-section" aria-labelledby="fsc-causes-title">
		<header class="fsc-section-head">
			<p class="fit-eyebrow fsc-eyebrow">Nhìn rộng hơn DHT</p>
			<h2 id="fsc-causes-title">Không phải rụng tóc nào cũng do DHT</h2>
			<p class="fsc-section-intro">DHT chỉ liên quan tới rụng tóc nội tiết tố androgen do di truyền — một trong nhiều loại rụng tóc. Gắn mọi sự rụng vào DHT là cách nhanh nhất để mua sai giải pháp. Những nguyên nhân phổ biến khác:</p>
		</header>
		<ul class="fsc-causes">
			<li class="fsc-cause">
				<h3>Stress và sốc thể lý</h3>
				<p>Sau một giai đoạn stress lớn, ốm nặng hay sốt cao, nhiều nang tóc cùng chuyển sớm sang pha nghỉ (telogen effluvium) — tóc rụng nhiều đồng loạt, thường 2–3 tháng sau biến cố. Rụng đều khắp đầu chứ không theo hình mẫu, và phần lớn tự hồi phục khi nguyên nhân qua đi.</p>
			</li>
			<li class="fsc-cause">
				<h3>Thiếu dinh dưỡng</h3>
				<p>Thiếu sắt là nguyên nhân hay gặp của rụng tóc lan tỏa, đặc biệt ở phụ nữ. Thiếu hụt kéo dài về protein, kẽm hay vitamin D cũng có thể ảnh hưởng chu kỳ tóc. Đây là nhóm có thể kiểm tra bằng xét nghiệm máu đơn giản thay vì phỏng đoán.</p>
			</li>
			<li class="fsc-cause">
				<h3>Rối loạn tuyến giáp</h3>
				<p>Cả cường giáp lẫn suy giáp đều có thể gây rụng tóc lan tỏa, thường đi kèm triệu chứng khác như thay đổi cân nặng, mệt mỏi, tim đập nhanh hay sợ lạnh. Rụng tóc do giáp không đáp ứng với bất kỳ “chất ức chế DHT” nào — cần điều trị tuyến giáp.</p>
			</li>
			<li class="fsc-cause">
				<h3>Rụng tóc từng mảng (alopecia areata)</h3>
				<p>Bệnh tự miễn gây rụng thành mảng tròn, trơn nhẵn, ranh giới rõ — hoàn toàn khác cơ chế với rụng do DHT. Mảng rụng xuất hiện đột ngột trong vài ngày tới vài tuần là dấu hiệu cần khám da liễu, không phải đổi dầu gội.</p>
			</li>
			<li class="fsc-cause">
				<h3>Sau sinh, sau bệnh</h3>
				<p>Phụ nữ sau sinh thường trải qua đợt rụng dạng telogen effluvium vài tháng — sinh lý tạm thời, phần lớn tự cải thiện sau 6–12 tháng. Tình trạng tương tự gặp sau phẫu thuật, sốt hoặc giảm cân nhanh.</p>
			</li>
		</ul>
		<aside class="fsc-doctor" aria-label="Khi nào nên gặp bác sĩ da liễu">
			<h3 class="fsc-doctor__title">Gặp bác sĩ da liễu khi nào?</h3>
			<ul class="fsc-doctor__list">
				<li>Rụng nhiều <strong>đột ngột</strong> hoặc rụng thành <strong>từng mảng</strong>.</li>
				<li>Kèm ngứa, đau, vảy đỏ hay nhọt trên da đầu.</li>
				<li>Kèm triệu chứng toàn thân: mệt mỏi kéo dài, cân nặng thay đổi bất thường, kinh nguyệt rối loạn.</li>
				<li>Rụng tiếp diễn không rõ nguyên nhân — bác sĩ là người chẩn đoán loại rụng trước, giải pháp sau.</li>
			</ul>
		</aside>
	</section>

	<!-- 4 · Evidence ladder ---------------------------------------------- -->
	<?php if ( $fsc_entries ) : ?>
<?php fit_native_cut( 'section361' ); ?>
		<section class="fit-container fsc-section" aria-labelledby="fsc-ladder-title">
			<header class="fsc-section-head">
				<p class="fit-eyebrow fsc-eyebrow">Bằng chứng theo từng nhóm chất</p>
				<h2 id="fsc-ladder-title">Các nhóm chất được nghiên cứu — xếp theo mức bằng chứng</h2>
				<p class="fsc-section-intro">Cùng được gọi là “chất ức chế DHT” trong quảng cáo, nhưng khoảng cách bằng chứng giữa một thuốc kê đơn và một chiết xuất thực vật là rất lớn. Đọc theo thang giảm dần: càng xuống dưới, bằng chứng càng sớm và càng cần thêm nghiên cứu.</p>
			</header>
			<ol class="fsc-ladder">
				<?php
				foreach ( $fsc_entries as $fsc_entry ) :
					$fsc_level   = isset( $fsc_entry['evidence_level'] ) ? (string) $fsc_entry['evidence_level'] : '';
					$fsc_meta    = isset( $fsc_levels[ $fsc_level ] ) ? $fsc_levels[ $fsc_level ] : array( 'label' => '', 'short' => '', 'note' => '' );
					$fsc_studies = isset( $fsc_entry['studies'] ) && is_array( $fsc_entry['studies'] ) ? $fsc_entry['studies'] : array();
					$fsc_first   = $fsc_studies ? $fsc_studies[0] : null;
					$fsc_finding = $fsc_first && isset( $fsc_first['finding'] ) ? (string) $fsc_first['finding'] : (string) $fsc_entry['say'];
					$fsc_limit   = $fsc_first && isset( $fsc_first['limitation'] ) ? (string) $fsc_first['limitation'] : (string) $fsc_entry['evidence_note'];
					?>
					<li class="fsc-ladder__item" data-fsc-level="<?php echo esc_attr( $fsc_level ); ?>">
						<article class="fsc-ladder__card">
							<div class="fsc-ladder__badge" aria-hidden="true">
								<span class="fsc-ladder__letter"><?php echo esc_html( $fsc_level ); ?></span>
							</div>
							<div class="fsc-ladder__body">
								<header class="fsc-ladder__head">
									<h3><?php echo esc_html( $fsc_entry['name'] ); ?></h3>
									<p class="fsc-ladder__tags">
										<span class="fsc-ladder__kind"><?php echo esc_html( $fsc_entry['kind_label'] ); ?></span>
										<span class="fsc-ladder__level"><?php echo esc_html( $fsc_meta['short'] ); ?></span>
										<?php if ( ! empty( $fsc_entry['in_fit'] ) ) : ?>
											<span class="fsc-ladder__fit">Có trong công thức FIT</span>
										<?php else : ?>
											<span class="fsc-ladder__ref">Chất tham khảo — không có trong FIT</span>
										<?php endif; ?>
									</p>
								</header>
								<p class="fsc-ladder__finding"><?php echo esc_html( $fsc_finding ); ?></p>
								<p class="fsc-ladder__limit"><span>Giới hạn cần đọc cùng:</span> <?php echo esc_html( $fsc_limit ); ?></p>
							</div>
						</article>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="fsc-scale" aria-label="Chú thích thang bằng chứng">
				<p class="fsc-scale__title">Thang bằng chứng trên trang này</p>
				<ul class="fsc-scale__list">
					<?php foreach ( $fsc_levels as $fsc_level_key => $fsc_level_item ) : ?>
						<li><strong><?php echo esc_html( $fsc_level_key ); ?></strong> — <?php echo esc_html( $fsc_level_item['label'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<p class="fsc-ladder__disclaimer"><strong>Mỹ phẩm không phải thuốc.</strong> Không chất mỹ phẩm nào — kể cả caffeine trong dầu gội — thay thế được điều trị khi bạn đã được chẩn đoán rụng tóc nội tiết tố androgen do di truyền. Quyết định dùng thuốc kê đơn thuộc về bác sĩ.</p>
		</section>
	<?php endif; ?>

	<!-- 5 · FIT positioning ---------------------------------------------- -->
<?php fit_native_cut( 'section415' ); ?>
	<section class="fit-container fsc-section" aria-labelledby="fsc-fit-title">
		<div class="fsc-fit">
			<figure class="fsc-fit__media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/follicle-light.webp' ) ); ?>" alt="Mô hình nang tóc cắt ngang dưới da đầu với các sợi tóc mọc khỏe" loading="lazy" decoding="async">
			</figure>
			<div class="fsc-fit__copy">
				<p class="fit-eyebrow fsc-eyebrow">Cách FIT tiếp cận</p>
				<h2 id="fsc-fit-title">FIT chăm sóc nang tóc theo cách nào</h2>
				<p>FIT không làm thuốc và không gọi sản phẩm của mình là “chất ức chế DHT”. Nếu rụng tóc của bạn thuộc kiểu nội tiết tố androgen và di truyền, đường điều trị thuộc về bác sĩ da liễu. Việc một quy trình chăm sóc bằng mỹ phẩm làm được — và làm tử tế — là chăm sóc môi trường nang tóc sống:</p>
				<ul class="fsc-fit__pillars">
					<li>
						<h3>Làm sạch đúng</h3>
						<p>Da đầu cũng là da. Làm sạch dịu nhưng đủ, không để bã nhờn — bụi — cặn sản phẩm bóp nghẹt môi trường nang tóc.</p>
					</li>
					<li>
						<h3>Môi trường da đầu khỏe</h3>
						<p>Da đầu cân bằng, ít kích ứng là nền để nang tóc vận hành hết khả năng vốn có của nó — không hứa hẹn thêm, không cắt bớt.</p>
					</li>
					<li>
						<h3>Kiên nhẫn đều đặn</h3>
						<p>Chu kỳ tóc tính bằng tháng, không bằng ngày. Bất kỳ quy trình nào — kể cả điều trị y khoa — đều cần thời gian đều đặn mới đánh giá được.</p>
					</li>
				</ul>
				<p class="fsc-fit__honest">Caffeine là hoạt chất trong công thức Active Shampoo Ginger được nghiên cứu trong mô hình nang tóc người nuôi cấy (ex vivo) — nơi nó đối kháng tác động ức chế của testosterone lên nang tóc. FIT công khai cả bằng chứng lẫn giới hạn của nghiên cứu này, thay vì viết lại nó thành “chặn DHT”.</p>
				<p class="fsc-fit__links">
					<a class="fsc-link" href="<?php echo esc_url( fit_ingredient_url( 'caffeine' ) ); ?>">Bằng chứng và giới hạn của caffeine <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="fsc-link" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Xem thư viện thành phần <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</p>
			</div>
		</div>
	</section>

	<!-- 6 · FAQ ----------------------------------------------------------- -->
<?php fit_native_cut( 'section448' ); ?>
	<section class="fit-container fsc-section" aria-labelledby="fsc-faq-title">
		<header class="fsc-section-head">
			<p class="fit-eyebrow fsc-eyebrow">Hỏi — đáp thẳng</p>
			<h2 id="fsc-faq-title">Câu hỏi thường gặp</h2>
		</header>
		<div class="fit-accordion fsc-faq">
			<details>
				<summary>Chất ức chế DHT tự nhiên có hiệu quả không? <?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="fsc-faq__answer">
					<p>“Tự nhiên” có bằng chứng, nhưng ở mức nhỏ và sớm: saw palmetto có một số thử nghiệm trên người quy mô nhỏ với tín hiệu tích cực, tinh dầu hương thảo có một nghiên cứu nhỏ so với minoxidil 2% — cả hai đều chưa được lặp lại ở quy mô lớn và hiệu quả nếu có cũng thấp hơn nhiều so với thuốc kê đơn ức chế 5α-reductase. “Tự nhiên” không đồng nghĩa vô dụng, nhưng cũng không đồng nghĩa hiệu quả như thuốc — và không nên trì hoãn khám bác sĩ để chờ một chiết xuất.</p>
				</div>
			</details>
			<details>
				<summary>Dùng dầu gội caffeine có thay thuốc được không? <?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="fsc-faq__answer">
					<p>Không. Bằng chứng cho caffeine là mô hình nang tóc người nuôi cấy trong phòng thí nghiệm (ex vivo) — bằng chứng cơ chế tốt, nhưng chưa phải thử nghiệm chứng minh hiệu quả khi gội trên đầu thật. Dầu gội là mỹ phẩm chăm sóc, tiếp xúc da đầu trong thời gian ngắn rồi xả sạch; nó không thay thế điều trị. Nếu bạn đang dùng thuốc theo kê đơn, đừng ngừng thuốc để đổi sang mỹ phẩm — hãy trao đổi với bác sĩ trước.</p>
				</div>
			</details>
			<details>
				<summary>Rụng bao nhiêu sợi một ngày là bình thường? <?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="fsc-faq__answer">
					<p>Con số thường được trích dẫn trong y văn là khoảng 50–100 sợi mỗi ngày — phần tóc hết chu kỳ rụng đi để nhường chỗ cho tóc mới. Con số chính xác gần như không đếm được trong thực tế, nên điều đáng theo dõi hơn là xu hướng: lượng rụng tăng rõ so với bình thường của chính bạn, kéo dài nhiều tuần, hoặc kèm vùng tóc thưa đi — thì nên khám thay vì chỉ đếm tóc trên lược.</p>
				</div>
			</details>
			<details>
				<summary>Nữ có bị rụng tóc do DHT không? <?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="fsc-faq__answer">
					<p>Có — nữ cũng có testosterone và DHT, và cũng có thể rụng tóc nội tiết tố androgen do di truyền. Tuy nhiên biểu hiện thường khác: chủ yếu thưa lan tỏa vùng đỉnh và rãnh chia tóc rộng ra, thay vì hói hai bên trán như nam. Rụng tóc ở nữ cũng dễ chồng lấp với thiếu sắt, rối loạn giáp hay hormone sinh sản — vì vậy chẩn đoán của bác sĩ da liễu càng quan trọng trước khi chọn bất kỳ can thiệp nào.</p>
				</div>
			</details>
			<details>
				<summary>Khi nào cần xét nghiệm hormone? <?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="fsc-faq__answer">
					<p>Phần lớn người rụng tóc nội tiết tố androgen do di truyền có hormone hoàn toàn bình thường, nên xét nghiệm hormone không phải việc mặc định ai cũng cần. Bác sĩ thường cân nhắc xét nghiệm khi rụng tóc đi kèm dấu hiệu rối loạn hormone: kinh nguyệt không đều, mụn nặng bất thường, rậm lông, thay đổi cân nặng hay mệt mỏi kéo dài. Đó là quyết định cá nhân hóa — không nên tự xét nghiệm rồi tự suy luận.</p>
				</div>
			</details>
		</div>
	</section>

	<!-- 7 · Sources -------------------------------------------------------- -->
	<?php if ( $fsc_sources ) : ?>
<?php fit_native_cut( 'section489' ); ?>
		<section class="fit-container fsc-section fsc-sources" aria-labelledby="fsc-sources-title">
			<div class="fsc-sources__box">
				<header class="fsc-section-head">
					<p class="fit-eyebrow fsc-eyebrow">Trung thực là mặc định</p>
					<h2 id="fsc-sources-title">Nguồn tham khảo</h2>
					<p class="fsc-section-intro">Các nghiên cứu được trích dẫn trong phần bằng chứng của trang, liên kết tới nguồn gốc trên PubMed/PMC/DailyMed.</p>
				</header>
				<ol class="fsc-sources__list">
					<?php foreach ( $fsc_sources as $fsc_source ) : ?>
						<li>
							<a href="<?php echo esc_url( $fsc_source['url'] ); ?>" target="_blank" rel="noopener">
								<span class="fsc-sources__name"><?php echo esc_html( $fsc_source['source'] ); ?></span>
								<span class="fsc-sources__meta"><?php echo esc_html( $fsc_source['ingredient'] . ( '' !== $fsc_source['type'] ? ' · ' . $fsc_source['type'] : '' ) . ( '' !== $fsc_source['year'] ? ' · ' . $fsc_source['year'] : '' ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ol>
				<p class="fsc-sources__updated">Cập nhật tháng 12/2026. Nội dung chỉ để tham khảo và giáo dục — không thay thế chẩn đoán, tư vấn hay điều trị của bác sĩ.</p>
			</div>
		</section>
	<?php endif; ?>

	<!-- 8 · Soft CTA band --------------------------------------------------- -->
<?php fit_native_cut( 'section512' ); ?>
	<section class="fsc-path" aria-labelledby="fsc-path-title">
		<div class="fit-container fsc-path__grid">
			<div class="fsc-path__intro">
				<p class="fit-eyebrow fsc-eyebrow">Bước tiếp theo</p>
				<h2 id="fsc-path-title">Đọc xong, đi tiếp từ đây</h2>
				<p>Hiểu con đường DHT là phần kiến thức. Phần còn lại là chăm sóc đúng mỗi ngày — hoặc tìm đúng người chẩn đoán khi cần.</p>
			</div>
			<ol class="fsc-path__steps">
				<li>
					<article class="fsc-path__step">
						<span class="fsc-path__number">01</span>
						<h3><a class="fsc-card-link" href="<?php echo esc_url( fit_page_url( 'chon-san-pham' ) ); ?>">Làm trắc nghiệm tóc</a></h3>
						<p>Ba câu hỏi ngắn về vùng tóc thưa, mức độ rụng và loại da đầu để gợi ý quy trình phù hợp.</p>
						<span class="fsc-path__cta">Bắt đầu <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
				<li>
					<article class="fsc-path__step">
						<span class="fsc-path__number">02</span>
						<h3><a class="fsc-card-link" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Thư viện thành phần</a></h3>
						<p>Đối chiếu từng chất trong công thức FIT với bằng chứng và giới hạn đi kèm — không suy diễn.</p>
						<span class="fsc-path__cta">Xem thư viện <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
				<li>
					<article class="fsc-path__step">
						<span class="fsc-path__number">03</span>
						<h3><a class="fsc-card-link" href="<?php echo esc_url( home_url( '/kien-thuc/' ) ); ?>">Đọc thêm trong mục Kiến thức</a></h3>
						<p>Các bài viết ngắn về chăm sóc tóc, đọc nhãn và dùng bộ FIT đúng từng bước.</p>
						<span class="fsc-path__cta">Tới kiến thức <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</article>
				</li>
			</ol>
		</div>
	</section>

	<!-- 9 · Editor body (when the editor published extra content) --------- -->
	<?php if ( trim( (string) get_the_content() ) ) : ?>
		<div class="fit-container fsc-editor">
			<div class="fit-prose fsc-prose"><?php the_content(); ?></div>
		</div>
	<?php endif; ?>

	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
