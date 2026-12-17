# Ma trận nghiệm thu SEO và responsive

Mỗi dòng cần có URL/phạm vi, SHA commit, môi trường, thời điểm, người kiểm tra và bằng chứng. `Chưa đo` hoặc `Chưa kiểm tra` không được tính là đạt. Fixture chỉ xác nhận bộ kiểm tra hoạt động, không đại diện trạng thái website.

| Mã | Hạng mục | Cách kiểm tra | Điều kiện đạt | Bằng chứng cần lưu |
|---|---|---|---|---|
| SEO-01 | Danh sách snapshot | So file `.html`/`.htm` với `manifest.json` bằng `tools/qa-seo.py` | Mọi HTML được liệt kê một lần; không thiếu file khai báo hoặc URL dự kiến | Danh sách URL nguồn, tên file, manifest, SHA và output lệnh |
| SEO-02 | Title và mô tả | Bộ kiểm tra HTML đã lưu | Mỗi trang có đúng một `<title>` và một meta description không rỗng trong `<head>` | Output kiểm tra và file HTML tương ứng |
| SEO-03 | Canonical | So canonical trong HTML với URL mong đợi từng trang trong manifest | Có đúng một URL HTTP(S) tuyệt đối; không query/fragment; khớp chính xác manifest | Canonical dự kiến và canonical đã lưu theo từng URL |
| SEO-04 | Schema | Phân tích JSON-LD và đối chiếu `schema_types` trong manifest | JSON hợp lệ; có context `schema.org` và `@type`; có đủ các kiểu khai báo như Product, Organization, BreadcrumbList hoặc Article khi phù hợp | Các loại schema cần có, output checker, snapshot HTML; lỗi được phân loại theo URL |
| SEO-05 | Ý định lập chỉ mục trong HTML | Đối chiếu `indexable` với `robots`/`googlebot` meta | Trang dự kiến index không có `noindex`/`none`; trang loại trừ có `noindex`/`none` | Giá trị manifest, thẻ meta đã lưu và output checker |
| SEO-06 | Kiểm soát crawl/index ngoài HTML | Khi có quyền và môi trường phù hợp, kiểm tra HTTP `X-Robots-Tag`, `robots.txt`, sitemap, redirect và trang phản hồi thực tế | Không có chặn ngoài ý muốn; URL sitemap/canonical/redirect khớp quyết định được duyệt | Header, file robots/sitemap, mã phản hồi và URL cuối; nếu chưa có quyền thì ghi “chưa kiểm tra” |
| RWD-01 | Khung nhìn mobile | Kiểm tra browser responsive ở 320×740 và 390×844 trên trang đại diện | Không tràn ngang, chữ/nút không đè nhau, menu và thao tác chính dùng được | Ảnh chụp từng kích thước và ghi chú lỗi theo URL |
| RWD-02 | Tablet/desktop | Kiểm tra 768×1024, 1024×768, 1365×900 và 1440×900 | Bố cục, ảnh và điều hướng hiển thị đầy đủ; không mất nội dung hay thao tác chính | Ảnh chụp và ghi chú theo URL/kích thước |
| RWD-03 | Tương tác và giảm chuyển động | Dùng menu, tìm kiếm, giỏ hàng, form; bật giảm chuyển động; xem console | Không có lỗi cản trở hành động; nội dung dễ đọc; hiệu ứng tôn trọng cài đặt giảm chuyển động | Trình duyệt/commit, các bước thao tác, kết quả và lỗi console nếu có |
| LH-01 | Lighthouse mobile | Chạy ba lần liên tiếp với cùng URL, Chrome, cấu hình và môi trường | Trung vị Performance ≥85 và Accessibility ≥90 theo mục 18 của kế hoạch gốc; nếu không đạt phải ghi điểm thật và lỗi ưu tiên | Ba JSON, điểm từng lượt và trung vị, Lighthouse/Chrome version, URL, commit, môi trường và thời điểm |
| LH-02 | Giới hạn diễn giải | Đánh dấu môi trường và loại bằng chứng | Điểm local không được gọi là Core Web Vitals thực địa hay kết quả index; không có lượt đo thì ghi “chưa đo” | Ghi chú môi trường và giới hạn trong biên bản |

## Quy tắc kết luận

- Chỉ đánh dấu đạt khi đủ bằng chứng của dòng đó; giữ các phát hiện riêng theo URL.
- Bộ kiểm tra Python chỉ kết luận về snapshot HTML và manifest. Mục SEO-06 phải được kiểm tra riêng; không suy luận `robots.txt`, header, sitemap hoặc index Google từ HTML.
- Không dùng fixture, kết quả giả lập, điểm ước tính hoặc một lượt Lighthouse để thay cho kết quả nghiệm thu.
- Mục chưa có quyền/môi trường hoặc chưa chạy giữ trạng thái “chưa kiểm tra/chưa đo”, không gộp vào tỷ lệ đạt.
