<?php
/**
 * Template Name: FIT Editorial — Câu chuyện thương hiệu
 * @package Fit_Haircare
 */
defined( 'ABSPATH' ) || exit;
wp_enqueue_style( 'fit-brand-story', fit_asset_url( 'css/brand-story.css' ), array(), filemtime( FIT_HAIRCARE_DIR . 'assets/css/brand-story.css' ) );
wp_enqueue_script( 'fit-brand-story', fit_asset_url( 'js/brand-story.js' ), array(), filemtime( FIT_HAIRCARE_DIR . 'assets/js/brand-story.js' ), true );
get_header();
while ( have_posts() ) :
	the_post();
	if ( post_password_required() ) {
		echo '<main id="main-content">' . get_the_password_form() . '</main>';
		continue;
	}
	?>
<main id="main-content" class="fit-story">
<?php fit_native_cut( 'hero' ); ?>
	<header class="story-hero">
		<img src="<?php echo esc_url( fit_asset_url( 'images/story/london.webp' ) ); ?>" width="1881" height="836" fetchpriority="high" alt="">
		<div class="story-wrap">
			<p class="story-tag">Về FIT Haircare</p>
			<h1>Câu chuyện<br>của FIT</h1>
			<p class="story-deck">Từ Anh Quốc đến Việt Nam, FIT mang sự chỉn chu vào từng bước chăm sóc tóc và da đầu của nam giới.</p>
			<a class="story-link" href="#khoi-nguon">Khám phá câu chuyện <span aria-hidden="true">↓</span></a>
		</div>
	</header>
<?php fit_native_cut( '+story' ); ?>
	<div class="story-wrap">
<?php fit_native_cut( 'intro' ); ?>
		<div class="story-intro">
			<h2>Một thói quen của riêng bạn</h2>
			<p>Có người chỉ cần vài phút gội đầu sau buổi tập. Có người dành thêm thời gian mỗi sáng để chăm sóc da đầu. Với FIT, một quy trình tốt bắt đầu từ việc hiểu mái tóc của mình và chọn những bước bạn có thể duy trì mỗi ngày.</p>
		</div>
<?php fit_native_cut( 'origin' ); ?>
		<section class="story-row" id="khoi-nguon">
			<div class="story-copy">
				<p class="story-tag">Chương 01</p>
				<h2>Sự chỉn chu từ Anh Quốc</h2>
				<p>FIT Haircare được sản xuất tại Anh. Cảm hứng của FIT đến từ những việc rất đỗi quen thuộc trước khi một người đàn ông bước ra khỏi nhà.</p>
				<p>Mái tóc vừa gội, chiếc khăn sạch, vài phút trước gương. Những chi tiết nhỏ ấy tạo nên cảm giác sẵn sàng cho một ngày mới.</p>
				<a class="story-link" href="<?php echo esc_url( home_url( '/#quy-trinh' ) ); ?>">Xem ba bước chăm sóc tóc <span aria-hidden="true">→</span></a>
			</div>
			<img src="<?php echo esc_url( fit_asset_url( 'images/campaign/ritual-man.webp' ) ); ?>" width="1536" height="1024" alt="Người đàn ông chỉnh tóc trước gương vào buổi sáng" loading="lazy">
		</section>
<?php fit_native_cut( 'science' ); ?>
		<section class="story-row story-reverse">
			<div class="story-copy">
				<p class="story-tag">Chương 02</p>
				<h2>Khoa học trong từng công thức</h2>
				<p>Hai chai serum cùng dung tích có thể có công thức rất khác nhau. Phyto Boost chứa glycogen thực vật và collagen. Keep-Thick kết hợp chiết xuất rong biển nâu và bạch quả.</p>
				<p>Trong thư viện thành phần, bạn có thể tra tên ghi trên nhãn, tìm hiểu vai trò của từng chất và xem các nghiên cứu liên quan.</p>
				<a class="story-link" href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Tra cứu thành phần <span aria-hidden="true">→</span></a>
			</div>
			<img src="<?php echo esc_url( fit_asset_url( 'images/story/lab.webp' ) ); ?>" width="1448" height="1086" alt="Minh họa nghiên cứu thành phần thực vật với bình thủy tinh và ống nhỏ giọt" loading="lazy">
		</section>
<?php fit_native_cut( 'quote' ); ?>
		<blockquote class="story-quote">Một mái tóc khỏe, gọn gàng và tự nhiên có thể thay đổi cách một người đàn ông xuất hiện, làm việc và cảm nhận về chính mình.</blockquote>
<?php fit_native_cut( 'brand' ); ?>
		<section class="story-row story-label">
			<div class="story-copy">
				<p class="story-tag">Chương 03</p>
				<h2>Từ thiết kế đến trải nghiệm</h2>
				<p>Từ thân chai màu bạc đến vòi bơm trắng, các sản phẩm FIT mang cùng một diện mạo. Dòng chữ dưới logo cho bạn biết mình đang cầm chai nào.</p>
				<p>Active Shampoo là dầu gội, Active Conditioner là dầu xả. Sau khi chọn đúng bước, bạn có thể chọn hương Gừng cay ấm hoặc Trầm Hương dịu sâu.</p>
				<a class="story-link" href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai hương <span aria-hidden="true">→</span></a>
			</div>
			<img src="<?php echo esc_url( fit_asset_url( 'images/product-gallery/hand.webp' ) ); ?>" width="1122" height="1402" alt="Cận cảnh nhãn và vòi bơm của chai FIT Phyto Boost trên tay" loading="lazy">
		</section>
		<?php if ( trim( get_the_content() ) ) : ?>
<?php fit_native_cut( 'guide' ); ?>
		<section class="story-guide">
			<div>
				<p class="story-tag">FIT tại Việt Nam</p>
				<h2>Trước khi chọn sản phẩm</h2>
				<a class="story-link" href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Hỏi FIT <span aria-hidden="true">→</span></a>
			</div>
			<div class="story-content fit-prose"><?php the_content(); ?></div>
		</section>
		<?php endif; ?>
<?php fit_native_cut( '-story' ); ?>
	</div>
<?php fit_native_cut( 'end' ); ?>
	<section class="story-end">
		<div class="story-wrap">
			<div>
				<h2>Chọn bước chăm sóc phù hợp</h2>
				<p>Khám phá dầu gội, dầu xả và serum FIT được phân phối tại Việt Nam bởi Genstone Beauty.</p>
				<a href="<?php echo esc_url( fit_shop_url() ); ?>">Xem tất cả sản phẩm <span aria-hidden="true">→</span></a>
			</div>
			<figure aria-label="Bộ ba chăm sóc tóc FIT">
				<?php foreach ( array( 'shampoo' => 'Dầu gội Active', 'conditioner' => 'Dầu xả Active', 'phyto' => 'Serum Phyto Boost' ) as $file => $label ) : ?>
					<img src="<?php echo esc_url( fit_asset_url( 'images/campaign/' . $file . '.webp' ) ); ?>" alt="<?php echo esc_attr( $label ); ?>" width="1200" height="1200" loading="lazy">
				<?php endforeach; ?>
			</figure>
		</div>
	</section>
</main>
<?php endwhile; get_footer(); ?>
