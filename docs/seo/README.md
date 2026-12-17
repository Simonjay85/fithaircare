# Kiểm tra SEO từ HTML đã lưu

Quy trình này kiểm tra snapshot HTML và manifest cục bộ, không kết nối mạng. Bộ kiểm tra chỉ dùng Python 3 chuẩn, không cần cài gói.

## Chạy với fixture offline

Từ thư mục gốc repo:

```sh
python3 tools/qa-seo-test.py
python3 tools/qa-seo.py \
  --html-dir docs/seo/fixtures \
  --manifest docs/seo/fixtures/manifest.json
```

Fixture dùng domain dành riêng cho ví dụ (`.example`); đó không phải URL live hay kết quả audit. Bài test tạo bản sao tạm, sửa HTML để xác nhận các trường hợp lỗi được phát hiện.

## Chạy với snapshot HTML của dự án

1. Từ môi trường local được phép kiểm tra, lưu phản hồi HTML của từng URL vào một thư mục riêng theo UTF-8. Lưu file HTML, không lưu trang đã qua công cụ biên tập hay thay đổi thẻ.
2. Tạo manifest cùng cấu trúc với `fixtures/manifest.json`. Liệt kê chính xác mỗi file, canonical dự kiến tuyệt đối, `indexable` là `true`/`false`, và danh sách `schema_types` bắt buộc (dùng `[]` nếu trang không cần schema).
3. Chạy lệnh dưới đây, thay hai đường dẫn bằng snapshot cần kiểm tra:

   ```sh
   python3 tools/qa-seo.py \
     --html-dir /path/to/saved-html \
     --manifest /path/to/saved-html/manifest.json
   ```

Lệnh trả mã `0` khi mọi trang trong manifest đạt; trả mã `1` khi có lỗi kiểm tra. Mọi file `.html`/`.htm` trong thư mục phải được khai báo để tránh bỏ sót URL. Lưu SHA commit, môi trường, thời điểm, danh sách URL nguồn và toàn bộ output cùng biên bản nghiệm thu; không lưu thông tin đăng nhập hoặc dữ liệu khách hàng.

## Phạm vi kiểm tra tự động

- Một `<title>` và một meta description không rỗng trong `<head>`.
- Một canonical tuyệt đối HTTP(S), không có query/fragment, khớp chính xác URL kỳ vọng trong manifest.
- JSON-LD phân tích được, có `@context` thuộc `schema.org`, có `@type` và chứa các kiểu bắt buộc trong manifest.
- Trạng thái `indexable` trong manifest khớp với chỉ thị `noindex`/`none` ở `robots` và `googlebot`.
- Có một viewport meta với `width=device-width`.
- Mỗi file HTML có manifest và mọi file được khai báo đều tồn tại.

Kiểm tra này không xác nhận header HTTP `X-Robots-Tag`, `robots.txt`, sitemap XML, redirect, khả năng crawl, nội dung render sau JavaScript, tính đủ điều kiện rich results, hay việc URL đã được Google lập chỉ mục. Không coi thiếu meta `noindex` là bằng chứng trang chắc chắn được index. Các mục đó cần nguồn kiểm tra riêng và quyền truy cập được duyệt.

## Kiểm tra responsive bằng trình duyệt

Mở từng trang đại diện trong bản local được phép nghiệm thu; kiểm tra tối thiểu trang chủ, sản phẩm, bài viết, danh mục, giỏ hàng và checkout. Dùng DevTools responsive mode lần lượt ở các khung 320×740, 390×844, 768×1024, 1024×768, 1365×900 và 1440×900. Tại mỗi khung, lưu ảnh chụp và ghi URL, kích thước, trình duyệt, commit và kết quả.

Đạt khi không có tràn ngang ngoài chủ đích, chữ/nút không chồng lấn, nội dung và ảnh không bị cắt, menu/tìm kiếm/giỏ hàng thao tác được, form vẫn đọc và gửi được, và không có lỗi console cản trở thao tác. Kiểm tra thêm khi giảm chuyển động được bật. Viewport meta trong file tĩnh chỉ là một điều kiện cơ bản; nó không thay cho kiểm tra bố cục thật.

## Chạy Lighthouse khi có môi trường local phù hợp

Chỉ chạy với URL local đã được phép kiểm tra và khi Lighthouse cùng Chrome đã có sẵn trên máy; không dùng lệnh cài gói vì quy trình này không cần truy cập mạng. URL mục tiêu phải mở được trong phiên trình duyệt kiểm tra.

```sh
mkdir -p .artifacts/seo
TARGET_URL='http://127.0.0.1:PORT/'
for run in 1 2 3; do
  lighthouse "$TARGET_URL" \
    --only-categories=performance,accessibility,best-practices,seo \
    --output=json \
    --output-path=".artifacts/seo/mobile-${run}.json" \
    --chrome-flags='--headless'
done
```

Lighthouse mặc định chạy cấu hình mobile; giữ nguyên cấu hình giữa ba lượt. Ghi điểm Performance và Accessibility từng lượt, sau đó báo trung vị. Tiêu chí trong kế hoạch dự án là trung vị Performance mobile ≥85 và Accessibility ≥90. Ghi Lighthouse/Chrome version, URL, commit, môi trường, thời điểm, ba file JSON và mọi lỗi tải tài nguyên. Nếu trang local cần đăng nhập hoặc dữ liệu thật, dừng và xin quyền riêng trước khi kiểm tra; không đưa cookie hoặc token vào lệnh, log hay Git.

Điểm Lighthouse là phép đo của lần chạy trong môi trường cụ thể, không phải Core Web Vitals thực địa hoặc bằng chứng SEO live. Không ghi điểm đo nếu chưa thực sự chạy đủ ba lượt. Nếu không có Lighthouse/Chrome, để trạng thái “chưa đo” và nêu lý do.
