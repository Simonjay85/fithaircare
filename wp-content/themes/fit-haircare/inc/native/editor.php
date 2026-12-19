<?php
defined( 'ABSPATH' ) || exit;
add_action( 'init', static function () {
	$path = __DIR__ . '/editor.js';
	wp_register_script( 'fit-native-editor', FIT_HAIRCARE_URI . 'inc/native/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data' ), (string) filemtime( $path ), true );
	foreach ( array( 'frame', 'section' ) as $kind ) {
		register_block_type( 'fit/' . $kind, array(
			'api_version' => 3,
			'editor_script' => 'fit-native-editor',
			'attributes' => array(
				'area' => array( 'type' => 'string', 'default' => '' ),
				'route' => array( 'type' => 'string', 'default' => '' ),
				'changes' => array( 'type' => 'object', 'default' => array() ),
			),
			'render_callback' => 'fit_native_' . $kind,
		) );
	}
} );

/** The editor fetches only the current administrator's site, never a supplied URL. */
function fit_native_preview( $route ) {
	if ( ! isset( $_SERVER['HTTP_X_FIT_LAYOUT'] ) || ! current_user_can( 'edit_theme_options' ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FIT_LAYOUT'] ) ), 'fit-layout' ) ) {
		return;
	}
	nocache_headers();
	$targets = array( $route );
	if ( 'front-page' === $route ) {
		$targets[] = 'header';
		$targets[] = 'footer';
	}
	$result = array();
	foreach ( $targets as $target ) {
		$chunks = fit_native_model( $target );
		$prefix = $chunks[ '+' . ( $route === $target ? 'main' : $target ) ] ?? '';
		foreach ( $chunks as $key => $html ) {
			if ( in_array( $key[0], array( '+', '-' ), true ) ) { continue; }
			// Private forms are rendered by WooCommerce on the storefront only.
			if ( in_array( $key, array( 'transaction','reviews' ), true ) ) { continue; }
			$changes = array();
			if ( isset( $_POST['fit_values'] ) && is_string( $_POST['fit_values'] ) && ( $_POST['fit_area'] ?? '' ) === $target . '/' . $key ) {
				$changes = json_decode( wp_unslash( $_POST['fit_values'] ), true );
			}
			$entry = fit_native_fields( $html, $target, $key, $changes );
			$entry['prefix'] = $prefix;
			$result[ $target . '/' . $key ] = $entry;
		}
	}
	wp_send_json( array( 'sections' => $result, 'classes' => implode( ' ', get_body_class() ) ), 200 );
}

add_action( 'enqueue_block_editor_assets', static function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$urls = array(
		'front-page' => home_url( '/' ), 'header' => home_url( '/' ), 'footer' => home_url( '/' ),
		'home' => home_url( '/kien-thuc/' ), 'archive-product' => fit_shop_url(),
		'fit-dht' => home_url( '/dht-la-gi/' ), 'fit-ritual' => home_url( '/lieu-trinh/' ),
		'fit-minoxidil' => home_url( '/minoxidil-la-gi/' ),
		'fit-minoxidil-compare' => home_url( '/minoxidil-va-cham-soc-toc/' ),
		'fit-product-search' => home_url( '/?s=serum&post_type=product' ),
		'fit-cart' => fit_cart_url(), 'fit-account' => fit_account_url(),
		'fit-checkout' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
		'fit-guide' => home_url( '/chon-san-pham/' ), 'page' => home_url( '/chinh-sach-van-chuyen/' ),
		'404' => home_url( '/fit-mau-khong-tim-thay/' ), 'search' => home_url( '/?s=FIT' ),
	);
	foreach ( fit_native_views() as $slug => $data ) {
		if ( str_starts_with( $slug, 'page-' ) ) { $urls[ $slug ] = home_url( '/' . substr( $slug, 5 ) . '/' ); }
	}
	$contexts = array();
	$tags = get_tags( array( 'number' => 1, 'hide_empty' => true ) );
	if ( $tags && ! is_wp_error( $tags ) ) { $urls['archive'] = get_tag_link( $tags[0] ); }
	foreach ( array( 'post' => 'single', 'product' => 'single-product', 'page' => 'page' ) as $type => $slug ) {
		$items = get_posts( array( 'post_type' => $type, 'numberposts' => -1, 'post_status' => 'publish', 'has_password' => false ) );
		foreach ( $items as $item ) {
			if ( 'product' === $type && ( ! function_exists( 'wc_get_product' ) || ! fit_shop_product_group_key( wc_get_product( $item ) ) ) ) { continue; }
			$key = $slug;
			if ( 'page' === $type ) {
				if ( in_array( get_permalink( $item ), array( $urls['fit-cart'], $urls['fit-checkout'], $urls['fit-account'], $urls['archive-product'] ), true ) ) { continue; }
				if ( in_array( $item->post_name, array( 'dht-la-gi', 'minoxidil-la-gi', 'lieu-trinh','minoxidil-va-cham-soc-toc' ), true ) ) { continue; }
				if ( isset( $urls[ 'page-' . $item->post_name ] ) || in_array( $item->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) ) { continue; }
				if ( in_array( $item->post_name, fit_pages_generic_slugs(), true ) ) { $key = 'fit-guide'; }
				elseif ( $item->post_parent && 'thanh-phan' === get_post_field( 'post_name', $item->post_parent ) ) { $key = 'fit-ingredient'; }
			}
			$contexts[ $key ][] = array( 'label' => $item->post_title, 'value' => get_permalink( $item ), 'id' => $item->ID );
		}
	}
	foreach ( $contexts as $key => $items ) {
		if ( empty( $urls[ $key ] ) || ( 'page' === $key && ! get_page_by_path( 'chinh-sach-van-chuyen' ) ) ) { $urls[ $key ] = $items[0]['value']; }
	}
	$contexts['archive-product'] = array( array( 'label' => 'Cửa hàng', 'value' => fit_shop_url() ) );
	foreach ( array( 'dau-goi','dau-xa','serum','combo' ) as $category ) {
		$contexts['archive-product'][] = array( 'label' => $category, 'value' => add_query_arg( 'danh-muc', $category, fit_shop_url() ) );
	}
	foreach ( array( 'ginger', 'oudwood' ) as $scent ) {
		$contexts['archive-product'][] = array( 'label' => 'ginger' === $scent ? 'Gừng' : 'Trầm Hương', 'value' => add_query_arg( 'huong', $scent, fit_shop_url() ) );
	}
	foreach ( array( 'duo', 'trio' ) as $set ) {
		$contexts['archive-product'][] = array( 'label' => 'duo' === $set ? 'Bộ đôi' : 'Bộ ba', 'value' => add_query_arg( array( 'danh-muc' => 'combo', 'bo' => $set ), fit_shop_url() ) );
	}
	$choices = array();
	foreach ( $contexts['single-product'] ?? array() as $item ) {
		$choices[] = $item;
	}
	$owners = array();
	foreach ( array( 'fit-cart' => 'cart', 'fit-checkout' => 'checkout', 'fit-account' => 'myaccount' ) as $slug => $wc_page ) {
		if ( function_exists( 'wc_get_page_id' ) ) { $owners[ $slug ] = wc_get_page_id( $wc_page ); }
	}
	$styles = array();
	foreach ( array( 'theme','components','home','homepage-mockup','pages-home-shop','pages-editorial','pages-guide-policy','journal-index','brand-story','research','banners','edition','edition-editorial','edition-shop','edition-product','edition-commerce' ) as $name ) {
		$styles[] = FIT_HAIRCARE_URI . 'assets/css/' . $name . '.css';
	}
	foreach ( array( 'fit-pages/assets/css/fit-pages.css', 'fit-shop/assets/css/shop.css', 'inc/fit-interactions/assets/css/fit-interactions.css' ) as $file ) {
		array_unshift( $styles, FIT_HAIRCARE_URI . $file );
	}
	wp_localize_script( 'fit-native-editor', 'fitStudio', array(
		'owners' => $owners, 'products' => $choices, 'urls' => $urls, 'contexts' => $contexts, 'styles' => $styles, 'nonce' => wp_create_nonce( 'fit-layout' ),
		'editor' => admin_url( 'post.php' ), 'site' => home_url( '/' ),
	) );
} );

function fit_native_editor_link( $slug ) {
	$type = in_array( $slug, array( 'header','footer' ), true ) ? 'wp_template_part' : 'wp_template';
	return add_query_arg( array( 'canvas' => 'edit', 'p' => rawurlencode( '/' . $type . '/' . get_stylesheet() . '//' . $slug ) ), admin_url( 'site-editor.php' ) );
}

add_action( 'admin_menu', static function () {
	add_theme_page( 'Giao diện FIT', 'Chỉnh giao diện FIT', 'edit_theme_options', 'fit-editor', 'fit_native_dashboard' );
} );

function fit_native_dashboard() {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$views = fit_native_views();
	$groups = array(
		'Toàn website' => array( 'front-page', 'header', 'footer' ),
		'Mua hàng' => array( 'archive-product','single-product','page-so-sanh','fit-product-search','fit-cart','fit-checkout','fit-account' ),
		'Thương hiệu và tư vấn' => array( 'page-ve-fit','page-khoa-hoc','page-thanh-phan','page-cham-soc-toc-thua','page-lien-he','fit-guide' ),
		'Bài viết và trang' => array( 'home','single','page','archive','search','404' ),
	);
	?>
	<div class="wrap">
		<h1>Chỉnh giao diện FIT</h1>
		<p>Chọn mẫu, mở Danh sách khối rồi chọn phần cần sửa. Mở thanh bên <b>Khối</b> để thay nội dung, ảnh và liên kết. Kéo khối để đổi thứ tự hoặc dùng dấu + để thêm khối WordPress.</p>
		<div style="max-width:1100px;display:grid;gap:20px;grid-template-columns:repeat(auto-fit,minmax(min(100%,350px),1fr))">
		<?php foreach ( $groups as $title => $slugs ) : ?>
			<div class="card" style="margin:0;max-width:none;padding:16px 22px">
				<h2><?php echo esc_html( $title ); ?></h2>
				<?php foreach ( $slugs as $slug ) : ?>
					<a style="display:block;padding:10px 0;border-top:1px solid #ddd;color:#105443;font-size:15px" href="<?php echo esc_url( fit_native_editor_link( $slug ) ); ?>"><?php echo esc_html( $views[ $slug ]['title'] ); ?> →</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
		</div>
		<h2>Phạm vi chỉnh sửa</h2>
		<p>Mẫu dùng chung sẽ cập nhật mọi trang sử dụng mẫu đó. Khi cần thay nội dung riêng, hãy chọn đúng trang hoặc sản phẩm và bật <b>Chỉ sửa trang đang xem</b>. Kiểm tra bản xem trước trước khi lưu.</p>
		<p>Nội dung từng bài và trang nằm trong <a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">Bài viết</a> và <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Trang</a>. Giá, tồn kho, mã hàng và dữ liệu đơn do <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>">WooCommerce</a> quản lý.</p>
		<p>Những mẫu chuyên biệt khác có trong <a href="<?php echo esc_url( admin_url( 'site-editor.php?p=%2Fwp_template' ) ); ?>">Thư viện mẫu</a>.</p>
	</div>
	<?php
}

// Add a direct route to the correct template from the front-end admin toolbar.
add_action( 'admin_bar_menu', static function ( $bar ) {
	$route = $GLOBALS['fit_native_route'] ?? '';
	if ( ! $route || ! current_user_can( 'edit_theme_options' ) || is_admin() ) { return; }
	$bar->add_node( array(
		'id' => 'fit-edit-layout',
		'title' => 'Chỉnh bố cục FIT',
		'href' => fit_native_editor_link( $route ),
	) );
}, 95 );
