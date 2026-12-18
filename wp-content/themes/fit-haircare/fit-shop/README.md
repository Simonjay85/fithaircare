# FIT Shop — module thương mại trong theme fit-haircare

Module thương mại của cửa hàng FIT Haircare Việt Nam, nằm tại
`wp-content/themes/fit-haircare/fit-shop/` — **không phải theme riêng**, không
có file kích hoạt riêng. Theme lead `fit-haircare/functions.php` tự nạp
`fit-shop/bootstrap.php` khi file tồn tại (cơ chế guarded require dùng chung
cho các module fit365). Mọi URL/asset được phân giải theo theme đang active
(`get_template_directory_uri()` + `fit-shop/`), template được chọn bằng filter
`template_include`, header/footer dùng chung của lead.

Giá, tồn kho, SKU, ảnh sản phẩm và trạng thái giỏ luôn lấy từ WooCommerce và
plugin `fit-commerce`. Ảnh trên lưới và trang chi tiết là ảnh WooCommerce của
đúng sản phẩm/biến thể đó (kể cả khi đổi hương); ảnh chụp nhóm của theme chỉ là
fallback khi WooCommerce chưa có ảnh cho sản phẩm/biến thể — module không gán
hay đổi attachment nào. Ngoại lệ trình bày trên thẻ lưới: ba sản phẩm có
artwork đối chiếu (serum, dầu gội Gừng, dầu gội Trầm) dùng ảnh
`assets/images/card-art-*.webp` của theme; sản phẩm không có artwork đối
chiếu vẫn dùng ảnh WooCommerce như cũ.

Thiết kế: xanh đậm `#002D23`, cyan `#00BFC5`, ice blue `#E2F4FF`, CTA vàng ấm,
Be Vietnam Pro (OFL, kèm giấy phép), viền vuông (`border-radius: 0`), ảnh thật
full-bleed. Thứ tự mặc định: **Serum Keep-Thick đứng đầu**, rồi dầu gội, dầu xả,
các bộ combo.

## Cấu trúc

```
fit-haircare/fit-shop/
  bootstrap.php          Loader module (guard FIT_SHOP_BOOTSTRAPPED)
  inc/
    catalog.php          Contract 9 SKU, media Woo-first, giá tiết kiệm suy
                         từ giá thật, hương, phí ship từ WC zones, URL shop/
                         giỏ/thanh toán (ủy quyền hàm fit_* của lead khi có)
    template-tags.php    Liên hệ, breadcrumb, icon, chính sách đã phát hành
    cart.php             Fragments + AJAX giỏ — chỉ đăng ký khi lead chưa có
    woocommerce.php      Tồn kho/chữ, styles, nút thanh toán, tabs, lọc
                         ?danh-muc= — từng hook đều nhường lead khi đã đăng ký
    block-products.php   Block fit/products (đăng ký + resolve)
    templates.php        template_include cho route thương mại +
                         get_template_part cho product-card
  blocks/products/       block.json, render.php (server), index.js (editor)
  templates/             archive-product, single-product, cart, checkout,
                         account (đều dùng get_header()/get_footer() chung)
  template-parts/        product-card.php, cart-drawer-content.php
  assets/css/shop.css    assets/js/shop.js    assets/fonts/    assets/images/
  tests/test-shop-order.php
```

## Tích hợp cho lead

Không cần thao tác: lead đã nạp module bằng guarded require trong
`functions.php`. Rollback = xóa thư mục `fit-shop/` (hoặc bỏ require); theme
giữ nguyên hành vi cũ vì mọi đăng ký đều qua filter có guard và template
selection có kiểm tra `file_exists`.

Chống đăng ký trùng với lead (`fit-haircare` 7437a5e/e847920):

- Hàm trùng tên (`fit_shop_url`) được guard `function_exists` — bản của lead
  (khai báo trong `functions.php`, được hoist) thắng; các hàm URL giỏ hàng/
  thanh toán/tài khoản của module ủy quyền sang `fit_cart_url()`,
  `fit_checkout_url()`, `fit_account_url()` khi lead đã nạp.
- Filter hiển thị tồn kho, tên gói ship, thumbnail giỏ, enqueue styles WC,
  tiêu đề tab và nút “Tiến hành thanh toán” chỉ đăng ký khi hàm lead tương ứng
  chưa tồn tại. Fragments và AJAX `fit_update_cart_item` cũng vậy.
- Không đăng ký lại theme support, menu hay palette (thuộc lead/`theme.json`);
  module chỉ thêm `fit-shop/assets/css/shop.css` vào editor styles.
- Enqueue dùng handle `fit-shop-*` và phụ thuộc handle gốc của lead
  (`fit-haircare-base`) khi đã đăng ký; các handle WooCommerce dùng chung tên
  nên WordPress chỉ tải một lần.

Coordination với header chung (header/footer thuộc lead, giữ nguyên):

- Trigger giỏ `[data-fit-open-cart]`, drawer `#fit-cart-dialog` /
  `#fit-cart-content`, badge `.fit-cart-count`, nút
  `[data-fit-shop-cart-change]` (module) và `[data-fit-cart-change]` (lead).
  `shop.js` xử lý nút lead chỉ khi `theme.js` của lead không chạy (không có
  `window.FIT_THEME`) để tránh xử lý hai lần; AJAX dùng chung một endpoint.
- Sau mỗi lần đổi giỏ, module dispatch `fit:cart-updated` trên `document`
  (`detail = { markup, count }`) để header cập nhật badge/UI của mình.
- Card sản phẩm dùng chung: templates của lead và của fit-pages gọi
  `get_template_part('template-parts/product-card', ...)`. Đã kiểm chứng với
  source WordPress core (`wp-includes/general-template.php`,
  `wp-includes/template.php`): `get_template_part()` chỉ bắn
  `do_action("get_template_part_{slug}")` và `do_action('get_template_part', ...)`
  với `$templates` truyền theo trị, rồi nạp `locate_template($templates)` —
  `locate_template()` không có filter — nên **không có filter/action nào đổi
  được file được nạp**. Cơ chế đúng là shim ủy quyền ở đầu
  `template-parts/product-card.php` của theme (file lead, tích hợp bằng commit
  riêng sau `8f93ea5`): nếu `fit-shop/template-parts/product-card.php` tồn tại
  thì include file đó và dừng; bỏ shim là trở về card cũ bên dưới. Module
  không đăng ký callback `get_template_part` nào.

Block `fit/products` trong Gutenberg: chèn block “Sản phẩm FIT”, sửa trong
Inspector — tiêu đề, nguồn (Kệ nổi bật trang chủ / Toàn bộ danh mục /
Theo danh mục / Chọn thủ công), slug danh mục, thứ tự (Keep-Thick đầu tiên,
giá tăng/giảm, tên A–Z), số cột, số sản phẩm, hiện mô tả/nhãn/liên kết. Block
là dynamic (server-render + ServerSideRender trong editor) nên luôn hiện giá,
tồn kho và ảnh WooCommerce thật. Nguồn nổi bật mặc định là kệ trang chủ:
Serum Keep-Thick, rồi biến thể dầu gội Gừng và Trầm (link tới trang cha với
`?attribute_pa_dong=` chọn sẵn hương, nút “Chọn hương này”); instance trang
chủ dùng `limit=3` nên hiện đúng ba thẻ. Nguồn catalog giữ năm sản phẩm cha
cho các vị trí khác; archive không dùng block này nên không đổi hành vi.

## Route → template đã chọn (kiểm chứng kết hợp với fit-pages d7c33eb)

| Route | Template được chọn | Sở hữu |
|---|---|---|
| Cửa hàng, danh mục (`product_cat`), tag (`product_tag`) | `fit-shop/templates/archive-product.php` | Shop (filter @20; pages nhường context commerce) |
| Chi tiết sản phẩm | `fit-shop/templates/single-product.php` | Shop; sản phẩm ngoài contract rơi về template gốc của WooCommerce |
| Giỏ hàng (`is_cart`) | `fit-shop/templates/cart.php` | Shop; nội dung trang hoặc `[woocommerce_cart]` |
| Thanh toán (`is_checkout`, gồm order-pay/order-received) | `fit-shop/templates/checkout.php` | Shop; nội dung trang hoặc `[woocommerce_checkout]` |
| Tài khoản (`is_account_page` + endpoints) | `fit-shop/templates/account.php` | Shop; nội dung trang hoặc `[woocommerce_my_account]` |
| Tra cứu đơn `/tra-cuu-don-hang/` | `fit-pages/templates/fit-pages-page.php` | Pages: `template_include` @9 chọn key `page`, shop @20 không can thiệp (không phải cart/checkout/account). Form là output `[woocommerce_order_tracking]` trong nội dung trang, render đúng một lần — đã kiểm chứng ở bản kết hợp disposable |
| Tìm kiếm (`is_search`, kể cả `post_type=product`) | `fit-pages/templates/fit-pages-search.php` | Pages giữ chrome/form; thẻ sản phẩm do shim ở `template-parts/product-card.php` (theme) ủy quyền tới `fit-shop/template-parts/product-card.php` |
| 404, trang nội dung, archives bài viết | Template fit-pages / lead | Không thuộc module này |

## Kiểm thử (fixture cục bộ, không đơn thật)

- `php wp-content/themes/fit-haircare/fit-shop/tests/test-shop-order.php` —
  70 kiểm tra: vị trí module trong theme active, phân giải URI, chọn template
  từng route thương mại + giữ nguyên route generic, product-card part trỏ về
  module, thứ tự Keep-Thick đầu tiên, resolve block, ảnh Woo của từng biến thể
  (distinct) + fallback plate khi biến thể không có ảnh, AJAX giỏ (đổi số
  lượng, vượt tồn → 409, sai nonce → 403, xóa khi = 0).
- Bản kết hợp disposable (lead `e847920` + shop + pages `d7c33eb`, không merge
  vào repo này): chọn template tra cứu đơn/tìm kiếm như bảng trên, render tra
  cứu đơn có đúng một form `woocommerce-order-tracking`, tìm kiếm sản phẩm
  render card của module với ảnh Woo thật và heading `h2`, route shop/checkout
  vẫn về module; harness `tests/fit365-home/bootstrap-harness.php` của lead và
  `validate_blocks.py` vẫn đạt khi module hiện diện. Script kết hợp:
  `/tmp/fit-combined-check.php` (57 PASS gồm 45 của shop).
- Trình duyệt trên fixture cô lập (template thật + header/footer thật của lead,
  stub Woo dùng catalog fit-commerce, ảnh attachment distinct cho từng biến
  thể): chụp 360/390/768/1440px — không tràn ngang, không lỗi JS; mở drawer
  bằng Enter, Esc đóng, cập nhật số lượng AJAX (markup/badge/sự kiện
  `fit:cart-updated`), lỗi 409 hiện trạng thái, đổi hương bằng chạm + phím mũi
  tên và ảnh chính đổi theo ảnh Woo của biến thể đã chọn, stepper số lượng,
  buybar mobile, validation `required` khi thanh toán trống, reduced-motion.
  Ảnh chụp: `/tmp/fit-shop-fixture/shots/`.
- Chưa kiểm chứng được trong fixture này (không có WordPress/WooCommerce thật
  trên máy này — đã kiểm tra: không có `wp` CLI hay bản cài WP): render với
  WooCommerce thật và đặt đơn COD/chuyển khoản đầu-cuối. Khi lên staging, chạy
  thêm `tools/qa-checkout.php` và `tools/staging-order-test.php` của repo.

Tài sản: font Be Vietnam Pro (OFL kèm giấy phép trong `assets/fonts/`) và ảnh
sản phẩm sao từ `fit-haircare/assets/images/` trong repo. Không dùng ảnh
mockup phẳng, giá giả hay khẳng định chưa được hỗ trợ.
