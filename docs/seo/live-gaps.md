# Checklist khắc phục khoảng trống SEO trên preview

Ngày 17/12/2026, trình duyệt đã đăng nhập quản trị trên bản xem thử. Cả 9 URL trả HTTP 200 và mỗi trang có một H1. Khách chưa đăng nhập chỉ thấy trang chờ.

Rank Math đang active. Preview chủ đích `noindex, nofollow` nên chưa phải lỗi trước launch; chỉ gỡ noindex ở bước mở index cuối mục này.

## Kết quả đo hiện tại

| URL | Canonical | Meta description | JSON-LD |
|---|---|---|---|
| `/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/cua-hang/` | **Thiếu** | Thiếu | Thiếu (`schema: 0`) |
| `/san-pham/trio/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/san-pham/duo/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/san-pham/active-shampoo/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/san-pham/active-conditioner/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/san-pham/keep-thick/` | Đạt | Thiếu | Thiếu (`schema: 0`) |
| `/kien-thuc/` | **Thiếu** | Thiếu | Thiếu (`schema: 0`) |
| `/co-gi-trong-bo-ba-fit-haircare/` | Đạt | Thiếu | Thiếu (`schema: 0`) |

Tổng: 9/9 thiếu meta description và JSON-LD; 2/9 thiếu canonical (`/cua-hang/`, `/kien-thuc/`).

## 1. Meta description — sửa và nghiệm thu

- [ ] Mở Rank Math cho từng loại trang (trang chủ, WooCommerce shop, sản phẩm, trang danh sách bài viết, bài viết) và kiểm tra trường mô tả/cài đặt mặc định theo loại nội dung; bổ sung mô tả riêng, không để trống và không trùng nhau giữa 9 URL.
- [ ] Chưa kết luận Rank Math hỏng: phân biệt ba trường hợp — chưa nhập mô tả, mặc định bị tắt, và mô tả bị theme/plugin khác ghi đè. Ghi lại trường hợp đúng cho từng URL trước khi sửa hàng loạt.
- [ ] Nghiệm thu: mỗi URL có đúng một `<meta name="description">` không rỗng trong `<head>`, đọc View Source (không chỉ DOM sau JavaScript) để đếm thẻ.

## 2. JSON-LD / Schema — sửa và nghiệm thu

- [ ] Kiểm tra Rank Math Schema cho từng loại trang: Product (5 sản phẩm), Article/BlogPosting (bài viết), Organization/WebSite (trang chủ), CollectionPage/Blog (shop và `/kien-thuc/`), kèm BreadcrumbList nếu giao diện có breadcrumb. Bảo đảm schema sản phẩm gồm giá/tồn kho thật nếu cửa hàng hiển thị giá.
- [ ] Với mỗi URL, xác định nguyên nhân chưa có đầu ra: schema chưa bật cho loại nội dung, trang dùng mẫu riêng không chèn schema, hoặc bị chặn bởi cấu hình preview. Không chèn JSON-LD tĩnh bằng tay khi chưa rõ nguyên nhân.
- [ ] Nghiệm thu: mỗi URL có JSON-LD phân tích được, `@context` thuộc `schema.org`, `@type` đúng loại kỳ vọng; chạy Rich Results Test trên URL preview (hoặc code snippet từ HTML đã lưu) và lưu kết quả theo URL.

## 3. Canonical cho shop và journal — ưu tiên sửa trước

- [ ] `/cua-hang/`: kiểm tra cài đặt trang shop của WooCommerce và canonical archive của Rank Math; canonical kỳ vọng tự tham chiếu tuyệt đối `https://fithaircare.vn/cua-hang/`.
- [ ] `/kien-thuc/`: kiểm tra cài đặt trang bài viết (Posts page) và canonical archive của Rank Math; canonical kỳ vọng `https://fithaircare.vn/kien-thuc/`.
- [ ] Kiểm tra luôn các biến thể phân trang/lọc/sắp xếp của shop để chúng không tự canonical về URL có query; ghi quyết định canonical cho trang 2+ vào manifest khi nghiệm thu.
- [ ] Nghiệm thu: đúng một canonical tuyệt đối HTTPS, không query/fragment, khớp URL tự tham chiếu của từng trang (7 URL còn lại phải giữ nguyên canonical đang đạt, không làm hồi quy).

## 4. Chống trùng lặp thẻ SEO

- [ ] Đếm trong View Source của từng URL: đúng một `<title>`, một meta description, một canonical, và không có hai khối JSON-LD cùng `@type` mâu thuẫn cho cùng trang.
- [ ] Rà soát mọi nguồn phát thẻ (`wp_head` của theme, Rank Math, WooCommerce, plugin bảo mật/cache): chỉ giữ một nguồn cho mỗi loại thẻ. Nếu theme tự xuất title/description/canonical/schema thì tắt phần đó ở theme hoặc loại trừ khỏi Rank Math — sửa tại một chỗ, không sửa cả hai.
- [ ] Sau khi sửa, render lại 9 URL và đếm lại thẻ; lỗi trùng thường chỉ lộ sau khi đã bật Rank Math nên bước này làm sau mục 1–3, không làm trước.

## 5. Trình tự trước launch

1. Sửa mục 3 (canonical shop/journal), rồi mục 1 và 2; sau đó mục 4 để loại trùng lặp do sửa chữa gây ra.
2. Ở bản xem thử, kiểm tra riêng trang chờ khi chưa đăng nhập. Đăng nhập để kiểm tra 9 URL, lưu HTML đã loại thông tin phiên trong vùng riêng tư và tạo manifest với canonical kỳ vọng, `indexable: false` (preview còn noindex) và `schema_types` bắt buộc từng trang.
3. Chạy `python3 tools/qa-seo.py --html-dir <thư mục HTML> --manifest <manifest>`; đạt khi mã thoát `0`. Lưu SHA commit, môi trường, thời điểm, danh sách URL, HTML và output cùng biên bản.
4. Giữ nguyên `noindex, nofollow` trên preview cho đến cổng launch. Chỉ mở bán sau duyệt. Khi gỡ trang chờ, đo lại cả 9 URL với khách chưa đăng nhập trước khi cho phép lập chỉ mục, rồi kiểm tra riêng `robots.txt`, sitemap, header `X-Robots-Tag` và redirect (ngoài phạm vi checker HTML).

## Cổng nghiệm thu (tất cả phải đạt)

- [ ] 9/9 URL `200`, một H1 (giữ hồi quy), một title, một meta description không rỗng và không trùng.
- [ ] 9/9 có đúng một canonical tự tham chiếu tuyệt đối; shop và journal không còn thiếu.
- [ ] 9/9 có JSON-LD hợp lệ đúng `@type` kỳ vọng, đã qua Rich Results Test, không trùng mâu thuẫn.
- [ ] Preview vẫn `noindex` tới khi mở launch; trạng thái index sau launch được kiểm chứng bằng nguồn riêng (SEO-06), không suy từ HTML.
