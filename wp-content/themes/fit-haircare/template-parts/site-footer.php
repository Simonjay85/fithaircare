<?php
/** Site footer. */

$fit_contact  = fit_contact_details();
$fit_policies = fit_policy_links();
?>
<footer class="fit-site-footer">
<?php fit_native_cut( '+columns' ); ?>
	<div class="fit-container fit-site-footer__main fit-site-footer__main--mock">
<?php fit_native_cut( 'company' ); ?>
		<div class="fit-site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fit-brand fit-brand--footer" aria-label="FIT Haircare – Trang chủ">
				<img class="fit-brand__image" src="<?php echo esc_url( fit_asset_url( 'images/logo.jpg' ) ); ?>" width="54" height="54" alt="" loading="lazy" decoding="async">
				<span class="fit-brand__name">FIT <span>Haircare</span></span>
			</a>
			<p>Giải pháp chăm sóc cho tóc thưa và dễ gãy rụng.</p>
			<a class="fh-zalo-btn" href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener"><?php echo fit_icon( 'chat' ); ?> Tư vấn qua Zalo <?php echo fit_icon( 'arrow' ); ?></a>
			<ul class="fit-site-footer__mini">
				<li><a href="<?php echo esc_url( $fit_contact['phone_href'] ); ?>"><?php echo fit_icon( 'phone' ); ?><span><?php echo esc_html( $fit_contact['phone'] ); ?></span></a></li>
				<li><span><?php echo fit_icon( 'pin' ); ?><span><?php echo esc_html( $fit_contact['address'] ); ?><br>MST: <?php echo esc_html( $fit_contact['tax_id'] ); ?></span></span></li>
			</ul>
			<div class="fit-social">
				<a href="<?php echo esc_url( $fit_contact['facebook'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook <?php echo esc_attr( $fit_contact['facebook_name'] ); ?>"><?php echo fit_icon( 'facebook' ); ?></a>
				<a href="<?php echo esc_url( $fit_contact['instagram'] ); ?>" target="_blank" rel="noopener" aria-label="Instagram <?php echo esc_attr( $fit_contact['instagram_name'] ); ?>"><?php echo fit_icon( 'instagram' ); ?></a>
				<a href="<?php echo esc_url( $fit_contact['zalo'] ); ?>" target="_blank" rel="noopener" aria-label="Zalo <?php echo esc_attr( $fit_contact['phone'] ); ?>"><?php echo fit_icon( 'chat' ); ?></a>
			</div>
		</div>

<?php fit_native_cut( 'products' ); ?>
		<div class="fit-site-footer__col">
			<h2>Sản phẩm</h2>
			<ul>
				<?php foreach ( array( 'dau-goi' => 'Dầu gội Active', 'dau-xa' => 'Dầu xả Active', 'serum' => 'Serum da đầu', 'combo' => 'Bộ sản phẩm' ) as $filter => $label ) : ?>
					<li><a href="<?php echo esc_url( add_query_arg( 'danh-muc', $filter, fit_shop_url() ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

<?php fit_native_cut( 'steps' ); ?>
		<div class="fit-site-footer__col">
			<h2>Liệu trình</h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/#quy-trinh' ) ); ?>">Gội, xả và dưỡng</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'so-sanh' ) ); ?>">So sánh hai hương</a></li>
				<li><a href="<?php echo esc_url( add_query_arg( array( 'danh-muc' => 'combo', 'bo' => 'duo' ), fit_shop_url() ) ); ?>">Bộ đôi gội và xả</a></li>
				<li><a href="<?php echo esc_url( add_query_arg( array( 'danh-muc' => 'combo', 'bo' => 'trio' ), fit_shop_url() ) ); ?>">Bộ ba chăm sóc tóc</a></li>
				<li class="fit-footer-quiz-mobile"><a href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">Trắc nghiệm tóc</a></li>
			</ul>
		</div>

<?php fit_native_cut( 'learn' ); ?>
		<div class="fit-site-footer__col">
			<h2>Kiến thức</h2>
			<ul>
				<li><a href="<?php echo esc_url( fit_page_url( 'kien-thuc' ) ); ?>">Tóc và da đầu</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'cham-soc-toc-thua' ) ); ?>">Chăm sóc tóc thưa</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'khoa-hoc' ) ); ?>">Khoa học của FIT</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'thanh-phan' ) ); ?>">Thành phần FIT</a></li>
			</ul>
		</div>

<?php fit_native_cut( 'about' ); ?>
		<div class="fit-site-footer__col">
			<h2>Về FIT</h2>
			<ul>
				<li><a href="<?php echo esc_url( fit_page_url( 've-fit' ) ); ?>">Câu chuyện FIT</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ</a></li>
				<li><a href="<?php echo esc_url( fit_page_url( 'tra-cuu-don-hang' ) ); ?>">Tra cứu đơn hàng</a></li>
				<?php foreach ( $fit_policies as $fit_url => $fit_title ) : ?>
					<li><a href="<?php echo esc_url( $fit_url ); ?>"><?php echo esc_html( $fit_title ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
<?php fit_native_cut( 'quiz' ); ?>
		<a class="fit-footer-quiz" href="<?php echo esc_url( home_url( '/#lieu-trinh' ) ); ?>">
			<span class="fit-footer-quiz__copy">
				<strong>Tìm quy trình phù hợp với mái tóc của bạn</strong>
				<span>Trả lời 3 câu hỏi để nhận gợi ý từ FIT.</span>
			</span>
			<span class="fit-footer-quiz__action">Làm trắc nghiệm <?php echo fit_icon( 'arrow' ); ?></span>
		</a>
<?php fit_native_cut( '-columns' ); ?>
	</div>
<?php fit_native_cut( 'copyright' ); ?>
	<div class="fit-container fit-site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FIT Haircare Việt Nam</p>
		<p><a href="<?php echo esc_url( fit_shop_url() ); ?>">Cửa hàng</a><a href="<?php echo esc_url( fit_page_url( 'lien-he' ) ); ?>">Liên hệ</a></p>
	</div>
<?php fit_native_cut( '-footer' ); ?>
</footer>
