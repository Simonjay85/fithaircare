<?php
/**
 * Template Name: FIT Editorial — Câu chuyện thương hiệu
 *
 * Brand story / About (/ve-fit/) from the owner mockup: monochrome hero,
 * three numbered chapters, pull quote, emerald closing band.
 *
 * OWNER VERIFICATION NEEDED before publication: the mockup implies a London
 * heritage. Verified facts (Danh mục sản phẩm FIT Haircare 2027 VI): products are
 * made in the UK; exclusive Vietnam distributor is Genstone Beauty
 * (fitvn@genstone.vn). Founding place/year/history is NOT verified, so the
 * copy below only claims *inspiration* from British chăm sóc diện mạo culture and
 * invents no dates or founder story. Confirm or replace the hero
 * image (a real London B&W photo is not in the repo; an existing campaign
 * photo is shown in grayscale) and approve chapter copy in WP admin.
 * Editor-authored page content is preserved verbatim below the chapters.
 *
 * @package Fit_Haircare
 * @subpackage Fit_Pages
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$fite_content = trim( wp_strip_all_tags( (string) get_the_content() ) );
	$fite_lead    = has_excerpt() ? get_the_excerpt() : 'Hành trình tạo nên một thương hiệu chăm sóc tóc nam — từ tinh thần chăm sóc diện mạo chỉn chu, nền tảng khoa học hiện đại và sự thấu hiểu nhu cầu của nam giới Việt Nam.';
	?>
<main id="main-content" class="fit-main fit-editorial-v2 fite fite-brand">
	<section class="fite-hero fite-hero--mono">
		<div class="fite-hero__bg" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( fit_asset_url( 'images/hero-campaign.webp' ) ); ?>" alt="" width="1600" height="901" loading="eager" fetchpriority="high" decoding="async">
			<?php endif; ?>
		</div>
		<div class="fite-wrap fite-hero__inner">
			<?php fit_breadcrumbs( array( array( 'Về FIT', null ) ) ); ?>
			<p class="fite-eyebrow fite-eyebrow--light">Về FIT</p>
			<h1>Câu chuyện của FIT</h1>
			<p class="fite-lead"><?php echo esc_html( $fite_lead ); ?></p>
		</div>
	</section>

	<section class="fite-section">
		<div class="fite-wrap">
			<div class="fite-center">
				<h2 class="fite-h2">Câu chuyện thương hiệu</h2>
				<p class="fite-lead">FIT Haircare Việt Nam bắt đầu từ một niềm tin đơn giản: chăm sóc tóc cũng là một phần của phong thái nam giới. Chúng tôi kết hợp tinh thần chăm sóc diện mạo Anh Quốc, kiến thức chăm sóc tóc và da đầu, cùng sự thấu hiểu nhu cầu của nam giới Việt Nam để tạo nên những giải pháp gọn gàng, dễ duy trì và bền vững.</p>
			</div>

			<div class="fite-chapters" style="margin-top:clamp(48px,7vw,88px)">
				<article class="fite-split">
					<div class="fite-split__copy fite-copy">
						<p class="fite-eyebrow">Chương 01</p>
						<p class="fite-chapter-num" aria-hidden="true">01</p>
						<h3 class="fite-h2">Khởi nguồn từ văn hoá chăm sóc diện mạo Anh Quốc</h3>
						<p>FIT được truyền cảm hứng từ văn hoá chăm sóc diện mạo lâu đời tại Anh Quốc — nơi sự chỉn chu, gọn gàng và tinh tế được xem là một phần của bản lĩnh.</p>
						<p>Ở đó, chăm sóc tóc không chỉ là thói quen, mà là một nghi thức thể hiện sự tôn trọng bản thân và thế giới xung quanh. Tinh thần ấy là nền tảng để FIT xây dựng trải nghiệm chăm sóc diện mạo hiện đại, phù hợp với nhịp sống của nam giới Việt Nam. Toàn bộ sản phẩm FIT được sản xuất tại Anh.</p>
						<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 'khoa-hoc' ) ); ?>">Tìm hiểu thêm</a>
					</div>
					<figure class="fite-media">
						<img src="<?php echo esc_url( fit_asset_url( 'images/ritual-shampoo.webp' ) ); ?>" alt="Dầu gội FIT Active Shampoo" width="724" height="724" loading="lazy" decoding="async">
					</figure>
				</article>

				<article class="fite-split fite-split--flip">
					<div class="fite-split__copy fite-copy">
						<p class="fite-eyebrow">Chương 02</p>
						<p class="fite-chapter-num" aria-hidden="true">02</p>
						<h3 class="fite-h2">Sức mạnh của khoa học</h3>
						<p>Đằng sau mỗi sản phẩm FIT là quá trình lựa chọn thành phần và xây dựng công thức dựa trên hiểu biết về tóc và da đầu nam giới — từ PhytoSpherix™ glycogen thực vật, Bioenergizer™ rong biển đến Seveov™ chiết xuất rễ maca, cùng hệ thống OXY-FIT-10 trong mọi sản phẩm.</p>
						<p>Chúng tôi tập trung vào những vấn đề thực tế của nam giới — tóc yếu, dễ gãy rụng, da đầu nhạy cảm hay tóc dễ bết — với công thức được thiết kế để dùng đều đặn, an toàn theo hướng dẫn và phù hợp với điều kiện khí hậu, môi trường sống tại Việt Nam.</p>
						<a class="fite-btn" href="<?php echo esc_url( fit_page_url( 'khoa-hoc' ) ); ?>">Khám phá khoa học</a>
					</div>
					<figure class="fite-media">
						<img src="<?php echo esc_url( fit_asset_url( 'images/follicle-science.webp' ) ); ?>" alt="Minh họa nang tóc dưới da đầu" width="1536" height="1024" loading="lazy" decoding="async">
					</figure>
				</article>

				<div class="fite-quote">
					<span class="fite-quote__mark" aria-hidden="true">&ldquo;</span>
					<blockquote>Một mái tóc khoẻ, gọn gàng và tự nhiên có thể thay đổi cách một người đàn ông xuất hiện, làm việc và cảm nhận về chính mình.</blockquote>
				</div>

				<article class="fite-split">
					<div class="fite-split__copy fite-copy">
						<p class="fite-eyebrow">Chương 03</p>
						<p class="fite-chapter-num" aria-hidden="true">03</p>
						<h3 class="fite-h2">Từ ý tưởng đến trải nghiệm hoàn chỉnh</h3>
						<p>FIT theo đuổi tinh thần tối giản, hiệu quả và bền vững trong từng chi tiết — từ công thức, kết cấu, mùi hương đến thiết kế bao bì.</p>
						<p>Những đường nét sạch, chất liệu kim loại bạc và ngôn ngữ thiết kế nhất quán không chỉ tạo nên vẻ ngoài hiện đại, mà còn phản ánh triết lý của FIT: khoa học, chỉn chu và đáng tin cậy trong hành trình chăm sóc tóc của nam giới.</p>
						<a class="fite-btn" href="<?php echo esc_url( fit_shop_url() ); ?>">Khám phá sản phẩm</a>
					</div>
					<figure class="fite-media">
						<img src="<?php echo esc_url( fit_asset_url( 'images/journal-pair.webp' ) ); ?>" alt="Hai chai chăm sóc tóc FIT trên đá tự nhiên" width="900" height="900" loading="lazy" decoding="async">
					</figure>
				</article>
			</div>
		</div>
	</section>

	<?php if ( '' !== $fite_content ) : ?>
		<section class="fite-section fite-section--white fite-editor-content" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
			<div class="fite-wrap"><div class="fit-prose"><?php the_content(); ?></div></div>
		</section>
	<?php endif; ?>

	<section class="fite-section fite-section--dark fite-closing">
		<div class="fite-wrap fite-split">
			<div class="fite-split__copy fite-copy">
				<h2 class="fite-h2">Hành trình vẫn tiếp diễn</h2>
				<p class="fite-lead">Câu chuyện của FIT là hành trình không ngừng hoàn thiện những giải pháp chăm sóc tóc tốt hơn cho nam giới Việt Nam — để mỗi người đàn ông có thể tự tin với vẻ ngoài của mình, theo cách tự nhiên, hiện đại và bền vững. FIT được phân phối độc quyền tại Việt Nam bởi Genstone Beauty.</p>
				<a class="fite-btn" href="<?php echo esc_url( fit_shop_url() ); ?>">Khám phá toàn bộ sản phẩm <?php echo fit_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<figure class="fite-media">
				<img src="<?php echo esc_url( fit_asset_url( 'images/duet-ginger.webp' ) ); ?>" alt="Bộ sản phẩm chăm sóc tóc FIT" width="1254" height="625" loading="lazy" decoding="async">
			</figure>
		</div>
	</section>
</main>
	<?php
endwhile;
get_footer();
