# FIT Shop — theme thương mại FIT Haircare Việt Nam

Theme/danh mục thương mại (commerce-only) cho cửa hàng FIT Haircare: catalog,
chi tiết sản phẩm, giỏ hàng, thanh toán, tài khoản và block Gutenberg
`fit/products`. Giá, tồn kho, SKU và trạng thái giỏ luôn lấy từ WooCommerce
và plugin `fit-commerce` — không có giá hay số tồn nào hard-code (các nhóm SKU
trong `inc/catalog.php` chỉ là khóa tra cứu theo contract 9 SKU hiện hành).

Thiết kế theo reference “Men’s Scalp Ritual”: xanh đậm `#002D23`, cyan
`#00BFC5`, ice blue `#E2F4FF`, CTA vàng ấm, font Be Vietnam Pro (OFL,
self-hosted kèm giấy phép), viền vuông (`border-radius: 0`), ảnh thật
full-bleed. Thứ tự mặc định: **Serum Keep-Thick đứng đầu**, rồi dầu gội, dầu xả,
các bộ combo.

## Cấu trúc

```
fit-shop/
  style.css            Khai báo theme (bắt buộc)
  functions.php        Nạp bootstrap.php (điểm vào của WordPress)
  bootstrap.php        Loader tự chứa, nạp một lần — lead theme có thể
                       require trực tiếp file này (an toàn khi nạp hai lần)
  theme.json           Palette/font cho Gutenberg editor
  inc/
    catalog.php        Nhóm sản phẩm theo contract, media, giá tiết kiệm,
                       hương, phí ship từ WC zones, URL cửa hàng/giỏ/thanh toán
    template-tags.php  Liên hệ, breadcrumb, icon, nav fallback, chính sách
    cart.php           Fragments + AJAX cập nhật giỏ (contract cũ)
    woocommerce.php    Hiển thị tồn kho, styles, nút thanh toán, tabs,
                       lọc ?danh-muc= phía server
    block-products.php Đăng ký block fit/products + resolve sản phẩm
  blocks/products/
    block.json         Thuộc tính block (sửa được trong editor)
    render.php         Render phía server (dữ liệu thật)
    index.js           InspectorControls + ServerSideRender (không cần build)
  template-parts/
    product-card.php, cart-drawer*.php, site-header.php, site-footer.php
    commerce/cart|checkout|account.php
  archive-product.php  Cửa hàng + danh mục + tag sản phẩm
  single-product.php   Chi tiết sản phẩm (hương, gallery, tabs, gợi ý kết hợp)
  page.php             Điều hướng cart / checkout / account / tra cứu đơn
  search.php  index.php  404.php  header.php  footer.php
  assets/css/shop.css, assets/js/shop.js, assets/fonts/, assets/images/
  tests/test-shop-order.php  Kiểm tra độc lập không cần WP/DB
```

## Tích hợp cho lead

Hai cách nạp, chọn một:

1. **Kích hoạt `fit-shop` làm theme chính** — `functions.php` tự nạp
   `bootstrap.php`.
2. **Load dạng module vào theme lead**: từ `functions.php` của lead thêm
   `require_once __DIR__ . '/../fit-shop/bootstrap.php';` (đường dẫn tương đối
   theo cấu trúc repo). Loader có guard `FIT_SHOP_BOOTSTRAPPED`, hằng số
   `FIT_SHOP_DIR/FIT_SHOP_URI` luôn trỏ đúng thư mục `fit-shop/` dù theme nào
   đang active, handle enqueue là `fit-shop-*` nên không đụng handle của lead.

Coordination với header (không sở hữu header):

- Trigger giỏ: `[data-fit-open-cart]`; drawer `#fit-cart-dialog` /
  `#fit-cart-content`; badge `.fit-cart-count` — giữ nguyên selector cũ.
- AJAX: action `fit_update_cart_item`, nonce key `fit-cart-update` (đã khai
  báo trong `FIT_SHOP` localize). Nếu lead theme fit-haircare đã đăng ký
  endpoint này, module tự im lặng (`inc/cart.php` kiểm tra
  `function_exists('fit_ajax_update_cart_item')`).
- Sau mỗi lần đổi giỏ thành công, `shop.js` dispatch sự kiện
  `fit:cart-updated` trên `document` với `detail = { markup, count }` —
  header của lead nghe sự kiện này để cập nhật badge/UI của mình.
- `site-header.php` trong theme này chỉ là bản dự phòng để theme chạy độc lập;
  khi lead dùng header riêng, giữ các hook trên là đủ. Drawer markup của
  theme dùng nút `[data-fit-shop-cart-change]`; drawer của lead dùng
  `[data-fit-cart-change]` do `theme.js` cũ xử lý — hai đường cùng gọi một
  endpoint.

Block `fit/products` trong Gutenberg: chèn block “Sản phẩm FIT”, sửa trong
Inspector — tiêu đề, nguồn (Nổi bật Keep-Thick đầu tiên / Toàn bộ danh mục /
Theo danh mục / Chọn thủ công), slug danh mục, thứ tự (Keep-Thick đầu tiên,
giá tăng/giảm, tên A–Z), số cột 1–4, số sản phẩm, hiện mô tả/nhãn/liên kết
xem tất cả. Block là dynamic (server-render), preview trong editor dùng
ServerSideRender nên hiển thị đúng giá/tồn kho thật.

## Độ phủ route thương mại

| Route | Template | Ghi chú |
|---|---|---|
| Cửa hàng (`is_shop`) | `archive-product.php` | Serum đầu tiên; lọc `?danh-muc=serum\|dau-goi\|dau-xa\|combo` phía server; sắp xếp + đếm kết quả của WC |
| Danh mục sản phẩm (`is_product_category`) | `archive-product.php` | Hero + mô tả danh mục từ WC |
| Tag sản phẩm | `archive-product.php` | Dùng chung archive |
| Chi tiết (`is_product`) | `single-product.php` | Hương (radio đồng bộ select WC), gallery, zoom, tabs, gợi ý kết hợp, buybar mobile. Sản phẩm ngoài contract rơi về template gốc của WC |
| Giỏ hàng (`is_cart`) | `page.php` → `commerce/cart.php` | Nội dung block/shortcode của trang; trống thì `[woocommerce_cart]` |
| Thanh toán (`is_checkout`) | `page.php` → `commerce/checkout.php` | Kèm endpoint order-pay và order-received (WC xử lý trong shortcode/block); trống thì `[woocommerce_checkout]` |
| Tài khoản (`is_account_page`) | `page.php` → `commerce/account.php` | Mọi endpoint (đơn, tải xuống, địa chỉ, thanh toán, sửa tài khoản, quên mật khẩu) do WC xử lý; trống thì `[woocommerce_my_account]` |
| Tra cứu đơn | `page.php` (nhánh `woocommerce_order_tracking`) | Layout commerce |
| Tìm kiếm sản phẩm (`?post_type=product`) | `search.php` | Lưới thẻ sản phẩm + ordering của WC |
| Drawer giỏ + AJAX | `cart-drawer.php`, `inc/cart.php` | Thêm/sửa/xóa qua `fit_update_cart_item`; validate tồn kho WC + tồn kho thành phần combo của fit-commerce |
| 404 | `404.php` | Liên kết khôi phục tới cửa hàng |

checkout validation, thuế, phí ship, voucher và tạo đơn đều do WooCommerce
xử lý như hiện hành — theme chỉ định dạng và không tạo đơn/thanh toán nào.

## Kiểm thử (fixture cục bộ, không đơn thật)

- `php wp-content/themes/fit-shop/tests/test-shop-order.php` — 29 kiểm tra:
  thứ tự Keep-Thick đầu tiên, resolve block (featured/manual), giá tiết kiệm
  suy từ giá thật, render block, AJAX giỏ (đổi số lượng trong tồn, vượt tồn
  → 409, sai nonce → 403, key sai định dạng → 400, xóa khi số lượng = 0),
  khóa lọc danh mục.
- `sh tools/qa-commerce-offline.sh` — bộ kiểm tra offline sẵn có của
  fit-commerce vẫn đạt.
- `php -l` toàn bộ PHP, `node --check` cho JS, parse `block.json`/`theme.json`.
- Editor: nạp `blocks/products/index.js` với stub `wp.*` — đăng ký
  `fit/products`, đủ thuộc tính so với `block.json`, `save()` trả `null`
  (dynamic), edit hiện ServerSideRender và checkbox chọn tay.
- Render thật bằng template thật trên fixture cô lập (stub WooCommerce dùng
  catalog của fit-commerce): chụp 360/390/768/1440px cho catalog, chi tiết,
  giỏ, thanh toán, tài khoản, block, 404 — không tràn ngang, không lỗi JS.
  Tương tác đã chạy: mở drawer bằng Enter, Esc đóng, cập nhật số lượng qua
  AJAX (thay markup + badge + sự kiện `fit:cart-updated`), lỗi 409 hiện trạng
  thái, chọn hương bằng chạm và phím mũi tên (đồng bộ select WC), stepper số
  lượng, buybar mobile, thanh toán trống → validation `required` chặn, điền
  đủ → hợp lệ, `prefers-reduced-motion` tắt chuyển động.

Chưa kiểm chứng được trong fixture này (cần môi trường WordPress thật của
lead): render với WooCommerce thật (trang giỏ/thanh toán dùng block hay
shortcode, plugin khác), luồng đặt đơn COD/chuyển khoản đầu-cuối — khi lên
staging chạy thêm `tools/qa-checkout.php` và `tools/staging-order-test.php`
đã có trong repo.

Tài sản: font Be Vietnam Pro (bản OFL kèm trong `assets/fonts/`, giữ nguyên
giấy phép) và ảnh sản phẩm sao từ `fit-haircare/assets/images/` trong repo —
không dùng ảnh mockup phẳng hay ảnh tạo mới.

