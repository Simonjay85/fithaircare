<?php
/**
 * Template Name: FIT Pages — Minoxidil
 * Science pillar page (/minoxidil-la-gi/).
 *
 * Honest, plain-language explainer of what minoxidil is: mechanism,
 * early shedding, the use-and-discontinuation timeline, and the
 * maintenance-dependence question. Minoxidil is a reference drug —
 * it is NOT in FIT products, and nothing here positions FIT as a
 * replacement for medication or advises stopping treatment.
 *
 * All citations render from the shared evidence library
 * (inc/fit-ingredients-data.php); no study or number is invented here.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

get_header();

$fmx_drug        = fit_ingredient( 'minoxidil' );
$fmx_studies     = is_array( $fmx_drug ) && isset( $fmx_drug['studies'] ) && is_array( $fmx_drug['studies'] ) ? $fmx_drug['studies'] : array();
$fmx_levels      = fit_ingredient_evidence_levels();
$fmx_level_key   = is_array( $fmx_drug ) && isset( $fmx_drug['evidence_level'] ) ? (string) $fmx_drug['evidence_level'] : 'A';
$fmx_level_label = isset( $fmx_levels[ $fmx_level_key ] ) ? (string) $fmx_levels[ $fmx_level_key ]['label'] : '';

/**
 * Abstract follicle-density illustration for the timeline stages.
 * Deterministic per stage: a seeded pseudo-random walk places hairs along
 * a scalp band. Purely schematic — the caption always says so.
 *
 * @param int $hairs     Terminal hair strokes.
 * @param int $fine      Fine/vellus hair strokes.
 * @param int $seed      Deterministic seed for the stage.
 * @param int $shrinkage 0–40: percent of hairs drawn miniaturized.
 */
if ( ! function_exists( 'fmx_density_svg' ) ) {
	function fmx_density_svg( $hairs, $fine, $seed, $shrinkage ) {
		$state = (int) $seed;
		$rand  = function () use ( &$state ) {
			$state = ( $state * 1103515245 + 12345 ) % 2147483648;
			return $state / 2147483648;
		};

		/* Scalp surface height — one shared curve so every strand anchors
		   exactly on the skin line it is drawn crossing. */
		$surf = function ( $x ) {
			return 97 + 3.0 * sin( $x / 64.0 );
		};

		/* Tapered strand: filled outline of a quadratic-bezier centreline whose
		   width tapers linearly from base width w0 to tip width w2. This is
		   what makes the strokes read as hair rather than chart lines. */
		$strand = function ( $x0, $y0, $cx, $cy, $x2, $y2, $w0, $w2 ) {
			$steps = 6;
			$left  = array();
			$right = array();
			for ( $i = 0; $i <= $steps; $i++ ) {
				$t  = $i / $steps;
				$mt = 1 - $t;
				$bx = $mt * $mt * $x0 + 2 * $mt * $t * $cx + $t * $t * $x2;
				$by = $mt * $mt * $y0 + 2 * $mt * $t * $cy + $t * $t * $y2;
				$dx = 2 * $mt * ( $cx - $x0 ) + 2 * $t * ( $x2 - $cx );
				$dy = 2 * $mt * ( $cy - $y0 ) + 2 * $t * ( $y2 - $cy );
				$dl = sqrt( $dx * $dx + $dy * $dy );
				if ( $dl < 0.0001 ) {
					$nx = 1;
					$ny = 0;
				} else {
					$nx = -$dy / $dl;
					$ny = $dx / $dl;
				}
				$w       = ( $w0 * ( 1 - $t ) + $w2 * $t ) / 2;
				$left[]  = array( $bx + $nx * $w, $by + $ny * $w );
				$right[] = array( $bx - $nx * $w, $by - $ny * $w );
			}
			$d = 'M' . round( $left[0][0], 1 ) . ' ' . round( $left[0][1], 1 );
			for ( $i = 1; $i <= $steps; $i++ ) {
				$d .= 'L' . round( $left[ $i ][0], 1 ) . ' ' . round( $left[ $i ][1], 1 );
			}
			for ( $i = $steps; $i >= 0; $i-- ) {
				$d .= 'L' . round( $right[ $i ][0], 1 ) . ' ' . round( $right[ $i ][1], 1 );
			}
			return $d . 'Z';
		};

		/* Surface polylines shared by every skin layer. */
		$poly = function ( $offset, $from, $to ) use ( $surf ) {
			$d    = '';
			$step = $from < $to ? 10 : -10;
			for ( $x = $from; $x !== $to + $step; $x += $step ) {
				$d .= 'L' . $x . ' ' . round( $surf( $x ) + $offset, 1 );
			}
			return $d;
		};
		$surfline = 'M0 ' . round( $surf( 0 ), 1 ) . $poly( 0, 10, 320 );
		$baseline = 'M0 ' . round( $surf( 0 ) + 10, 1 ) . $poly( 10, 10, 320 );

		$shafts = array();
		$roots  = array();
		$bulbs  = array();
		$total  = max( 1, (int) $hairs );
		/* Hair in a region shares a gentle flow direction — per-stage constant. */
		$flow   = ( $rand() - 0.5 ) * 15;
		for ( $i = 0; $i < $total; $i++ ) {
			$x    = 24 + ( $i + 0.5 ) * ( 272 / $total ) + ( $rand() - 0.5 ) * 9;
			$sy   = $surf( $x );
			$mini = ( $rand() * 100 ) < (int) $shrinkage;
			if ( $mini ) {
				/* Miniaturized follicles: short, thin, shallow, lighter. */
				$len   = 16 + $rand() * 9;
				$w     = 1.5;
				$bulb  = 1.8;
				$depth = $sy + 9 + $rand() * 5;
				$op    = 0.55;
				$col   = '#6d4e2f';
			} else {
				$len   = 46 + $rand() * 24;
				$w     = 2.5 + $rand() * 0.9;
				$bulb  = 2.6 + $rand() * 0.8;
				$depth = $sy + 17 + $rand() * 19;
				$op    = 0.8 + $rand() * 0.18;
				$pick  = $rand();
				$col   = $pick < 0.45 ? '#101416' : ( $pick < 0.75 ? '#232B2F' : '#39434B' );
			}
			$lean = $flow + ( $rand() - 0.5 ) * 16;
			$bend = ( $rand() - 0.5 ) * 17;
			$tipx = $x + $lean;
			$tipy = $sy - $len;
			$cx   = $x + $lean * 0.42 + $bend;
			$cy   = $sy - $len * 0.55;
			/* Above the surface: a tapered strand curving gently to its tip. */
			$shafts[] = '<path d="' . $strand( $x, $sy - 0.5, $cx, $cy, $tipx, $tipy, $w, 0.35 ) . '" fill="' . $col . '" stroke="none" opacity="' . round( $op, 2 ) . '"/>';
			/* Below the surface: the root inside the dermis, tapering down to the bulb. */
			$rlean = -$lean * 0.35 + ( $rand() - 0.5 ) * 9;
			$rcx   = $x + $rlean * 0.35 + ( $rand() - 0.5 ) * 6;
			$rcy   = ( $sy + $depth ) / 2;
			$roots[] = '<path d="' . $strand( $x, $sy, $rcx, $rcy, $x + $rlean, $depth, $w * 0.8, $w * 0.3 ) . '" fill="' . $col . '" stroke="none" opacity="' . round( $op * 0.5, 2 ) . '"/>';
			$bulbs[] = '<ellipse cx="' . round( $x + $rlean, 1 ) . '" cy="' . round( $depth + 1.2, 1 ) . '" rx="' . round( $bulb, 1 ) . '" ry="' . round( $bulb * 1.35, 1 ) . '" fill="' . $col . '" stroke="none" opacity="' . round( $op * 0.62, 2 ) . '"/>';
		}
		for ( $j = 0; $j < (int) $fine; $j++ ) {
			$x        = 28 + $rand() * 264;
			$sy       = $surf( $x );
			$len      = 8 + $rand() * 7;
			$lean     = ( $rand() - 0.5 ) * 10;
			$cx       = $x + $lean * 0.4 + ( $rand() - 0.5 ) * 4;
			$cy       = $sy - $len * 0.55;
			$shafts[] = '<path d="' . $strand( $x, $sy - 0.5, $cx, $cy, $x + $lean, $sy - $len, 1.1, 0.25 ) . '" fill="#c99b62" stroke="none" opacity=".6"/>';
		}
		return '<svg viewBox="0 0 320 160" role="img" aria-hidden="true" focusable="false">'
			/* Dermis block under the waving surface. */
			. '<path d="' . $surfline . 'L320 160 L0 160 Z" fill="#eed7b2" stroke="none"/>'
			/* Epidermis: the thin lighter band just under the surface. */
			. '<path d="' . $surfline . $poly( 10, 320, 0 ) . 'Z" fill="#f6e8cc" stroke="none"/>'
			/* Follicle roots and bulbs visible inside the skin, illustration-style. */
			. implode( '', $roots )
			. implode( '', $bulbs )
			/* Skin surface and epidermis boundary. */
			. '<path d="' . $surfline . '" fill="none" stroke="rgba(16,20,22,.5)" stroke-width="1.1"/>'
			. '<path d="' . $baseline . '" fill="none" stroke="rgba(16,20,22,.22)" stroke-width="1"/>'
			/* Hair above the surface. */
			. implode( '', $shafts )
			. '</svg>';
	}
}

$fmx_stages = array(
	array(
		'id'        => 'bat-dau',
		'label'     => 'Bắt đầu dùng',
		'time'      => 'Những tuần đầu',
		'title'     => 'Bắt đầu dùng — chưa có gì nhìn thấy, và đó là bình thường',
		'body'      => 'Minoxidil được bôi trực tiếp lên da đầu theo nhãn thuốc hoặc chỉ định của bác sĩ. Ở giai đoạn này, thuốc mới bắt đầu chuyển hóa và tác động tín hiệu tại nang — chưa có thay đổi nào nhìn thấy được. Đều đặn mỗi ngày, đúng liều, là phần lớn của điều trị; nang tóc đổi chu kỳ theo tháng chứ không theo ngày.',
		'hairs'     => 13,
		'fine'      => 4,
		'shrinkage' => 34,
	),
	array(
		'id'        => 'thang-2-4',
		'label'     => '2–4 tháng đầu',
		'time'      => 'Tháng 2–4',
		'title'     => '2–4 tháng đầu — kết quả dần xuất hiện ở một số người',
		'body'      => 'Theo nhãn thuốc, minoxidil thường cần ít nhất 2–4 tháng mới cho thấy kết quả. Ở một số người, những sợi tóc mới xuất hiện — có thể mảnh và nhạt màu lúc đầu. Đây cũng là lúc shedding sớm có thể xảy ra: tóc đang ở pha nghỉ rụng đi nhanh hơn khi nang chuyển sang chu kỳ mới. Hiện tượng này không xảy ra với tất cả mọi người.',
		'hairs'     => 13,
		'fine'      => 9,
		'shrinkage' => 30,
	),
	array(
		'id'        => 'duy-tri',
		'label'     => 'Dùng duy trì',
		'time'      => 'Liên tục, không ngừng',
		'title'     => 'Dùng duy trì — lợi ích chỉ còn khi còn dùng',
		'body'      => 'Nghiên cứu trong thực hành lâm sàng ghi nhận rõ: để duy trì bất kỳ lợi ích nào, minoxidil cần được dùng liên tục không ngừng. Thuốc không «chữa khỏi» tiến trình rụng tóc do nội tiết tố androgen và di truyền — nó hỗ trợ nang trong suốt thời gian còn dùng. Đây chính là bản chất của «phụ thuộc duy trì»: một cam kết dài hạn cần hiểu rõ trước khi bắt đầu.',
		'hairs'     => 20,
		'fine'      => 3,
		'shrinkage' => 8,
	),
	array(
		'id'        => 'sau-khi-ngung',
		'label'     => 'Sau khi ngừng',
		'time'      => 'Từ ngày ngừng thuốc',
		'title'     => 'Sau khi ngừng — tiến trình rụng nền tiếp tục',
		'body'      => 'Khi ngừng thuốc, tiến trình rụng tóc nền vốn có của cơ thể tiếp tục trở lại. Không có «cai thuốc» và cũng không có đợt rụng ồ ạt trong một ngày: sự thay đổi diễn ra theo đúng nhịp chu kỳ của tóc, trong các tháng tiếp theo. Quyết định ngừng hay tiếp tục luôn nên trao đổi với bác sĩ da liễu.',
		'hairs'     => 17,
		'fine'      => 4,
		'shrinkage' => 18,
	),
	array(
		'id'        => 'thang-3-4-sau-ngung',
		'label'     => '3–4 tháng sau ngừng',
		'time'      => 'Tháng 3–4 sau ngừng',
		'title'     => '3–4 tháng sau ngừng — phần tóc được thuốc hỗ trợ thường mất',
		'body'      => 'Nhãn thuốc minoxidil trong cơ sở dữ liệu DailyMed của FDA ghi rõ: khi ngừng dùng, tiến trình rụng tóc bắt đầu lại và phần tóc mới mọc được rất có thể sẽ mất trong vòng ba đến bốn tháng. Mật độ tóc dần trở về như trước điều trị — đây là lý do việc dùng minoxidil được xem là một cam kết duy trì, không phải một liệu trình ngắn.',
		'hairs'     => 13,
		'fine'      => 3,
		'shrinkage' => 34,
	),
);

$fmx_faq = array(
	array(
		'q' => 'Minoxidil có phải chất ức chế DHT không?',
		'a' => 'Không. Minoxidil không ức chế enzyme 5α-reductase và không giảm DHT — thuốc hoạt động theo cơ chế khác: chuyển hóa thành minoxidil sulfate tại nang, mở kênh potassium và hỗ trợ kéo dài pha mọc (anagen). Khi nói «chất ức chế DHT» theo nghĩa y khoa, chuẩn tham chiếu là nhóm thuốc ức chế 5α-reductase như finasteride — một con đường kê đơn hoàn toàn khác.',
	),
	array(
		'q' => 'Ngưng minoxidil có rụng hết không?',
		'a' => 'Không phải «rụng hết» — nhưng theo nhãn thuốc, phần tóc mới mọc được nhờ thuốc rất có thể sẽ mất trong vòng ba đến bốn tháng sau khi ngừng, và tiến trình rụng tóc nền của cơ thể tiếp tục như vốn có. Nói cách khác, bạn trở về quỹ đạo như khi chưa điều trị, chứ không tệ hơn vì thuốc. Nếu đang dùng và cân nhắc ngừng, hãy trao đổi với bác sĩ trước — đừng tự ý ngừng giữa chừng.',
	),
	array(
		'q' => 'Dùng minoxidil bao lâu thì thấy kết quả?',
		'a' => 'Theo nhãn thuốc, thường cần ít nhất 2–4 tháng dùng đều đặn mới thấy kết quả đầu tiên, và thời điểm khác nhau giữa từng người — một phần vì enzyme SULT1A chuyển hóa minoxidil tại nang không giống nhau ở mỗi người. Tóc mới lúc đầu có thể mảnh, nhạt màu rồi dày dần; cũng có người không đáp ứng. Nếu sau thời gian dùng đúng mà không thấy thay đổi, hỏi bác sĩ về hướng khác thay vì tự tăng liều.',
	),
	array(
		'q' => 'Mỹ phẩm chăm sóc nang tóc có thay minoxidil được không?',
		'a' => 'Không — hai thứ ở hai vai trò khác nhau. Minoxidil là thuốc tác động trực tiếp chu kỳ nang tóc, có bằng chứng lâm sàng. Mỹ phẩm chăm sóc — kể cả sản phẩm FIT — chăm sóc da đầu và môi trường nang hằng ngày, không phải thuốc và không điều trị rụng tóc. Ai đang rụng tóc đáng kể nên khám bác sĩ da liễu; mỹ phẩm là con đường chăm sóc song song nhẹ nhàng hơn, không phải vật thay thế.',
	),
);
?>
<main id="main-content" class="fit-main fit-editorial-v2 fit-pages fit-minoxidil-page">
	<?php while ( have_posts() ) : the_post(); ?>

		<!-- ======================= hero ======================= -->
<?php fit_native_cut( 'section243' ); ?>
		<section class="fmx-hero" aria-labelledby="fmx-hero-title">
			<div class="fit-container fmx-hero__grid">
				<div class="fmx-hero__intro">
					<?php fit_breadcrumbs( array( array( 'Kiến thức', home_url( '/kien-thuc/' ) ), array( get_the_title(), null ) ) ); ?>
					<p class="fit-eyebrow fmx-eyebrow">Khoa học nang tóc</p>
					<h1 id="fmx-hero-title"><?php the_title(); ?></h1>
					<p class="fmx-hero__lead">Cơ chế thật của thuốc bôi nổi tiếng nhất trong điều trị rụng tóc — vì sao phải dùng liên tục, «shedding» là gì, và điều gì xảy ra khi ngừng. Viết bằng ngôn ngữ đời thường, bám sát y văn và nhãn thuốc.</p>
					<ul class="fmx-hero__chips" aria-label="Tóm tắt nhanh về minoxidil">
						<li><?php echo esc_html( $fmx_level_label ? $fmx_level_label : 'Bằng chứng lâm sàng' ); ?></li>
						<li>Thuốc bôi — không có trong sản phẩm FIT</li>
						<li>Cập nhật tháng 12/2026</li>
					</ul>
				</div>
				<figure class="fmx-hero__media">
					<img src="<?php echo esc_url( fit_asset_url( 'images/follicle-light.webp' ) ); ?>" alt="Hình dung mặt cắt da đầu với các nang tóc — minh họa" fetchpriority="high" decoding="async">
					<figcaption>Nang tóc — nơi minoxidil tác động · hình minh họa</figcaption>
				</figure>
			</div>
			<div class="fit-container">
				<div class="fmx-answer">
					<p class="fmx-answer__label">Trả lời nhanh</p>
					<p class="fmx-answer__text"><strong>Minoxidil là thuốc bôi điều trị rụng tóc nội tiết tố androgen do di truyền</strong> (hói kiểu nam — nữ). Thuốc hoạt động bằng cách hỗ trợ kéo dài pha mọc (anagen) của nang tóc và cải thiện tín hiệu nuôi dưỡng tại nang — <strong>minoxidil không phải chất chặn DHT</strong>. Kết quả chỉ duy trì khi còn dùng thuốc liên tục.</p>
				</div>
			</div>
		</section>

		<!-- ======================= mechanism ======================= -->
<?php fit_native_cut( 'section270' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-mech-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Cơ chế</p>
					<h2 id="fmx-mech-title">Minoxidil hoạt động thế nào trong nang tóc?</h2>
					<p class="fmx-head__sub">Không huyền bí — chỉ là sinh học chu kỳ tóc. Ba điều y văn đã hiểu khá rõ sau bốn thập kỷ nghiên cứu.</p>
				</header>
				<ol class="fmx-steps">
					<li class="fmx-step">
						<span class="fmx-step__num" aria-hidden="true">01</span>
						<h3>Chuyển hóa thành dạng hoạt động ngay tại nang</h3>
						<p>Bản thân minoxidil bôi lên da chưa phải dạng hoạt động. Enzyme <strong>SULT1A</strong> trong nang tóc chuyển nó thành <strong>minoxidil sulfate</strong> — dạng thực sự tác động. Mức enzyme này khác nhau giữa từng người, nên hiệu quả của thuốc cũng khác nhau: có người đáp ứng rõ, có người gần như không.</p>
					</li>
					<li class="fmx-step">
						<span class="fmx-step__num" aria-hidden="true">02</span>
						<h3>Mở kênh potassium, thay đổi tín hiệu tại nang</h3>
						<p>Minoxidil sulfate là chất mở kênh potassium. Qua đó, thuốc ảnh hưởng các tín hiệu điều hòa tăng trưởng trong nang — nơi được cho là tăng tín hiệu nuôi dưỡng và cải thiện môi trường tế bào chân tóc. Cơ chế đầy đủ vẫn đang được nghiên cứu; y văn mô tả nhiều con đường tác động cùng lúc.</p>
					</li>
					<li class="fmx-step">
						<span class="fmx-step__num" aria-hidden="true">03</span>
						<h3>Hỗ trợ kéo dài pha mọc (anagen)</h3>
						<p>Mỗi nang tóc đi qua chu kỳ mọc — chuyển tiếp — nghỉ. Trong rụng tóc do nội tiết tố androgen và di truyền, pha mọc ngắn dần và nang teo nhỏ. Minoxidil hỗ trợ nang ở lại pha anagen lâu hơn và đưa nang quay lại chu kỳ mọc — đó là toàn bộ «phép màu» của thuốc, và nó chỉ tồn tại khi còn thuốc.</p>
					</li>
				</ol>
				<aside class="fmx-note" aria-label="Điểm khác biệt với trục DHT">
					<p class="fmx-note__label">Điểm khác biệt cơ bản</p>
					<p><strong>Minoxidil không chạm vào trục DHT.</strong> Thuốc không ức chế enzyme 5α-reductase, không giảm dihydrotestosterone — vì vậy gọi minoxidil là «chất ức chế DHT» là sai về cơ chế. Con đường cắt DHT thuộc về nhóm thuốc kê đơn như finasteride, một cơ chế hoàn toàn khác và là quyết định của bác sĩ.</p>
				</aside>
			</div>
		</section>

		<!-- ======================= shedding ======================= -->
<?php fit_native_cut( 'section302' ); ?>
		<section class="fmx-section fmx-section--soft" aria-labelledby="fmx-shed-title">
			<div class="fit-container fmx-shed">
				<div class="fmx-shed__copy">
					<p class="fit-eyebrow fmx-eyebrow">Hiện tượng đầu đời dùng</p>
					<h2 id="fmx-shed-title">«Minoxidil shedding» — rụng nhiều hơn khi mới dùng?</h2>
					<p>Nghe nghịch lý nhưng đã được ghi nhận trong tài liệu: trong vài tuần đầu dùng thuốc, một số người thấy tóc rụng <em>nhiều hơn</em> trước khi tốt lên. Khi nang được đưa vào chu kỳ mọc mới, những sợi tóc đang ở pha nghỉ (telogen) — vốn đã sắp rụng — bị đẩy ra sớm hơn để nhường chỗ.</p>
					<p>Vì vậy shedding sớm <strong>thường là dấu hiệu nang đang chuyển chu kỳ</strong>, không phải thuốc làm tóc yếu đi. Hiện tượng này thường tạm thời. Nhưng nó không phải «quy luật» — không shedding không có nghĩa thuốc vô tác dụng.</p>
				</div>
				<aside class="fmx-shed__aside">
					<p class="fmx-note__label">Khi nào không nên tự phán đoán</p>
					<ul class="fmx-checklist">
						<li>Rụng kéo dài nhiều tuần không chững lại</li>
						<li>Kèm ngứa, đỏ, tróc vảy hay tổn thương da đầu</li>
						<li>Rụng từng mảng rõ rệt thay vì rải đều</li>
						<li>Có triệu chứng toàn thân: mệt mỏi, thay đổi cân nặng</li>
					</ul>
					<p class="fmx-shed__aside-line">Bất kỳ dấu hiệu nào kể trên — hãy hỏi bác sĩ da liễu thay vì tự kết luận «chỉ là shedding».</p>
				</aside>
			</div>
		</section>

		<!-- ======================= timeline ======================= -->
<?php fit_native_cut( 'section324' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-tl-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Theo thời gian</p>
					<h2 id="fmx-tl-title">Từ ngày đầu dùng đến sau khi ngừng minoxidil</h2>
					<p class="fmx-head__sub">Đây là phần quan trọng nhất của trang. Chọn từng giai đoạn để xem điều gì đang xảy ra — với tóc, với nang, và với quyết định của bạn.</p>
				</header>

				<div class="fmx-tl" data-fmx-switch>
					<div class="fmx-tl__track" role="tablist" aria-label="Các giai đoạn theo thời gian khi dùng minoxidil">
						<?php foreach ( $fmx_stages as $fmx_i => $fmx_stage ) : ?>
							<button type="button" role="tab" class="fmx-tl__tab" id="fmx-tl-tab-<?php echo esc_attr( $fmx_stage['id'] ); ?>" aria-controls="fmx-tl-panel-<?php echo esc_attr( $fmx_stage['id'] ); ?>" aria-selected="<?php echo 0 === $fmx_i ? 'true' : 'false'; ?>" data-fmx-tab>
								<span class="fmx-tl__dot" aria-hidden="true"><?php echo esc_html( $fmx_i + 1 ); ?></span>
								<span class="fmx-tl__tab-text">
									<span class="fmx-tl__tab-label"><?php echo esc_html( $fmx_stage['label'] ); ?></span>
									<span class="fmx-tl__tab-time"><?php echo esc_html( $fmx_stage['time'] ); ?></span>
								</span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="fmx-tl__statusline">
						<p class="fmx-tl__count" data-fmx-count><?php echo esc_html( 'Giai đoạn 1/' . count( $fmx_stages ) ); ?></p>
						<div class="fmx-tl__arrows">
							<button type="button" class="fmx-tl__arrow" data-fmx-prev aria-label="Giai đoạn trước"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg></button>
							<button type="button" class="fmx-tl__arrow" data-fmx-next aria-label="Giai đoạn tiếp theo"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg></button>
						</div>
					</div>

					<div class="fmx-tl__panels">
						<?php foreach ( $fmx_stages as $fmx_i => $fmx_stage ) : ?>
							<article class="fmx-tl__panel" role="tabpanel" id="fmx-tl-panel-<?php echo esc_attr( $fmx_stage['id'] ); ?>" aria-labelledby="fmx-tl-tab-<?php echo esc_attr( $fmx_stage['id'] ); ?>" data-fmx-panel>
								<figure class="fmx-tl__visual">
									<?php echo fmx_density_svg( $fmx_stage['hairs'], $fmx_stage['fine'], 17 + $fmx_i * 31, $fmx_stage['shrinkage'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<figcaption>Sơ đồ minh họa mật độ tóc — không phải kết quả cam kết</figcaption>
								</figure>
								<div class="fmx-tl__body">
									<p class="fmx-tl__stage-time"><?php echo esc_html( $fmx_stage['time'] ); ?></p>
									<h3><?php echo esc_html( $fmx_stage['title'] ); ?></h3>
									<p><?php echo esc_html( $fmx_stage['body'] ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
					<p class="fmx-live" data-fmx-live aria-live="polite"></p>
				</div>
				<p class="fmx-tl__foot">Mỗi người một khác: nhịp và mức đáp ứng với minoxidil không giống nhau. Khung thời gian trên bám theo nhãn thuốc và tài liệu tham khảo cuối trang — không phải lời hứa cho từng cá nhân.</p>
			</div>
		</section>

		<!-- ======================= dependence ======================= -->
<?php fit_native_cut( 'section375' ); ?>
		<section class="fmx-section fmx-section--soft" aria-labelledby="fmx-dep-title">
			<div class="fit-container">
				<header class="fmx-head">
					<p class="fit-eyebrow fmx-eyebrow">Câu hỏi nhiều người tìm</p>
					<h2 id="fmx-dep-title">Minoxidil có «gây nghiện» không? — Không. Nhưng có «phụ thuộc duy trì».</h2>
					<p class="fmx-head__sub">Hai khái niệm nghe gần nhau nhưng khác hẳn về bản chất. Hiểu đúng giúp bạn quyết định tỉnh táo trước khi bắt đầu — hoặc trước khi định ngừng.</p>
				</header>
				<div class="fmx-contrast">
					<article class="fmx-contrast__card fmx-contrast__card--no">
						<p class="fmx-contrast__tag">Nghiện — <span>không phải minoxidil</span></p>
						<h3>Gây nghiện theo nghĩa y khoa</h3>
						<p>Nghiện là tác động lên hệ thống thưởng của não: thèm chất, mất kiểm soát, hội chứng cai khi ngừng. Minoxidil bôi ngoài da không có cơ chế nào như vậy — không ai «thèm» minoxidil, không ai cai minoxidil. Gọi minoxidil là «gây nghiện» là một cách nói sai, gây hoang mang không cần thiết.</p>
					</article>
					<article class="fmx-contrast__card fmx-contrast__card--yes">
						<p class="fmx-contrast__tag">Phụ thuộc duy trì — <span>đúng với minoxidil</span></p>
						<h3>Kết quả cần được duy trì liên tục</h3>
						<p>Vấn đề thật nằm ở đây: lợi ích của thuốc chỉ tồn tại khi còn dùng. Giống như ngừng tập thể dục thì thể lực giảm dần — cơ thể không «nghiện» tập luyện, nhưng thành quả cần được duy trì. Đây là một cơ chế duy trì sinh học: thuốc hỗ trợ nang trong lúc dùng, và sự hỗ trợ ấy chấm dứt khi thuốc chấm dứt.</p>
					</article>
				</div>
				<blockquote class="fmx-quote">
					<p>«Câu hỏi đúng không phải là minoxidil có gây nghiện không — mà là: tôi có sẵn sàng cho một cam kết duy trì dài hạn hay chưa?»</p>
				</blockquote>
				<p class="fmx-dep__closing">Đó là câu hỏi cá nhân, và cũng là câu hỏi y khoa. Nếu một cam kết liên tục khiến bạn ngại ngần, đó là điều nên trao đổi thẳng thắn với bác sĩ da liễu — không phải lý do để tự ý bắt đầu rồi bỏ dở giữa chừng.</p>
			</div>
		</section>

		<!-- ======================= see a doctor ======================= -->
<?php fit_native_cut( 'section402' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-doc-title">
			<div class="fit-container fmx-doc">
				<div class="fmx-doc__intro">
					<p class="fit-eyebrow fmx-eyebrow">An toàn trước tiên</p>
					<h2 id="fmx-doc-title">Ai nên trao đổi với bác sĩ da liễu trước?</h2>
					<p>Minoxidil là thuốc. Dù dạng bôi phổ biến, quyết định dùng — hay ngừng — vẫn là quyết định y khoa. Những tình huống dưới đây đặc biệt cần bác sĩ nhìn trực tiếp thay vì tự đọc trên mạng.</p>
				</div>
				<ul class="fmx-doc__list">
					<li>
						<strong>Rụng đột ngột, rụng từng mảng, hoặc kèm triệu chứng toàn thân.</strong>
						<span>Rụng tóc có nhiều nguyên nhân — không phải cái nào cũng là androgenetic. Rụng mảng, rụng sau sốt, sau sinh, kèm mệt mỏi hay thay đổi cân nặng cần được chẩn đoán đúng trước đã.</span>
					</li>
					<li>
						<strong>Phụ nữ mang thai hoặc đang cho con bú.</strong>
						<span>Mọi quyết định dùng thuốc trong giai đoạn này thuộc về bác sĩ — tuyệt đối không tự ý dùng hay tự ý ngừng.</span>
					</li>
					<li>
						<strong>Người có bệnh tim mạch hoặc đang dùng thuốc khác.</strong>
						<span>Minoxidil ban đầu là thuốc huyết áp uống trước khi trở thành thuốc bôi. Tiền sử tim mạch hay đang dùng thuốc khác là thông tin bác sĩ cần biết.</span>
					</li>
					<li>
						<strong>Da đầu đang tổn thương, viêm hoặc kích ứng.</strong>
						<span>Bôi thuốc lên nền da không lành có thể thay đổi hấp thu và gây kích ứng thêm — cần xử lý da đầu trước.</span>
					</li>
				</ul>
				<p class="fmx-doc__closing">Rụng tóc nhiều, thấy da đầu rõ dần? <strong>Điểm khởi đầu đúng là phòng khám da liễu</strong> — không phải giỏ hàng, cũng không phải trang web này.</p>
			</div>
		</section>

		<!-- ======================= FAQ ======================= -->
<?php fit_native_cut( 'section432' ); ?>
		<section class="fmx-section fmx-section--soft" aria-labelledby="fmx-faq-title">
			<div class="fit-container fmx-faq">
				<header class="fmx-head fmx-head--left">
					<p class="fit-eyebrow fmx-eyebrow">Hỏi — đáp</p>
					<h2 id="fmx-faq-title">Câu hỏi thường gặp về minoxidil</h2>
				</header>
				<div class="fmx-accordion">
					<?php foreach ( $fmx_faq as $fmx_item ) : ?>
						<details class="fmx-details">
							<summary><span><?php echo esc_html( $fmx_item['q'] ); ?></span><span class="fmx-details__icon" aria-hidden="true"><?php echo fit_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></summary>
							<div class="fmx-details__body"><p><?php echo esc_html( $fmx_item['a'] ); ?></p></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- ======================= sources ======================= -->
<?php fit_native_cut( 'section450' ); ?>
		<section class="fmx-section" aria-labelledby="fmx-src-title">
			<div class="fit-container">
				<div class="fmx-sources">
					<header>
						<p class="fit-eyebrow fmx-eyebrow">Nguồn tham khảo</p>
						<h2 id="fmx-src-title">Trang này viết dựa trên tài liệu nào</h2>
						<p class="fmx-sources__note">Nội dung cập nhật tháng 12/2026, đối chiếu từ thư viện bằng chứng của FIT. Đây là thông tin tham khảo — không phải tư vấn y khoa và không thay thế bác sĩ.</p>
					</header>
					<ol class="fmx-sources__list">
						<?php foreach ( $fmx_studies as $fmx_study ) : ?>
							<li>
								<span class="fmx-sources__meta"><?php echo esc_html( $fmx_study['type'] . ' · ' . $fmx_study['year'] ); ?></span>
								<p><?php echo esc_html( $fmx_study['finding'] ); ?></p>
								<a href="<?php echo esc_url( $fmx_study['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $fmx_study['source'] ); ?> <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="fmx-sources__disclaimer">FIT không bán và không đại diện cho minoxidil — chất này được giới thiệu như <em>chất tham khảo khoa học</em>, không có trong bất kỳ sản phẩm FIT nào.</p>
				</div>
			</div>
		</section>

		<!-- ======================= cross links ======================= -->
<?php fit_native_cut( 'section473' ); ?>
		<section class="fmx-section fmx-section--tight" aria-labelledby="fmx-next-title">
			<div class="fit-container">
				<header class="fmx-head fmx-head--left">
					<p class="fit-eyebrow fmx-eyebrow">Đọc tiếp</p>
					<h2 id="fmx-next-title">Bước tiếp theo cho bạn</h2>
				</header>
				<div class="fmx-next">
					<a class="fmx-next__card" href="<?php echo esc_url( home_url( '/minoxidil-va-cham-soc-nang-toc/' ) ); ?>">
						<span class="fmx-next__label">So sánh hai con đường</span>
						<span class="fmx-next__title">Minoxidil và chăm sóc nang tóc hằng ngày — khác nhau thế nào?</span>
						<span class="fmx-next__cta">Đọc trang so sánh <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
					<a class="fmx-next__card" href="<?php echo esc_url( home_url( '/thanh-phan/' ) ); ?>">
						<span class="fmx-next__label">Thư viện thành phần</span>
						<span class="fmx-next__title">Tra cứu bằng chứng của từng chất — kể cả minoxidil</span>
						<span class="fmx-next__cta">Mở atlas thành phần <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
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
