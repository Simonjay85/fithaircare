# FIT Haircare Vietnam

[Theo dõi trên GitHub Projects](https://github.com/users/Simonjay85/projects/5) · [Kế hoạch gốc 20 mục](docs/PLAN-original.md) · [Nghiệm thu trên MotoHub](https://motohub.vn/fithaircare/tasks/)

## Trạng thái ngày 17/12/2026

Cửa hàng [FITHaircare.vn](https://fithaircare.vn/) đã mở bán chính thức ngày 17/12/2026: khách chưa đăng nhập xem và mua hàng bình thường, site được lập chỉ mục. [Cổng MotoHub](https://motohub.vn/fithaircare/) đã phát hành với quyền truy cập riêng. Chưa chốt ngày bắt đầu hợp tác hoặc thời điểm bàn giao từng kênh.

Tài liệu này cập nhật các quyết định sau bản gốc. Website đã chuyển từ phương án local sang VPS qua aaPanel. Mã nguồn cửa hàng được quản lý tại repo riêng tư này. FITSkincare.vn giữ nguyên. Phần dashboard được phát triển trong dự án MotoHub. Phê duyệt hiện có chỉ áp dụng cho phạm vi xem thử và phát hành có giới hạn.

Giao diện tuân thủ mục 5 của bản gốc về tông màu xanh sapphire đậm – bạc – trắng ngà, thống nhất một font Be Vietnam Pro toàn site (tiêu đề dùng độ đậm 500–600 thay cho serif riêng). Ảnh sản phẩm dùng ảnh riêng từng mã (không cắt từ ảnh ghép), banner combo không dùng nền xanh dương điện. Bản đang chạy trên VPS trước đây lệch với repo; các đợt phát hành sau phải deploy từ mã nguồn trong repo và đối chiếu lại trên live.

Mở bán đợt đầu: thanh toán COD thật (phí giao hàng 30.000đ, miễn phí từ 1.000.000đ); chuyển khoản ngân hàng đã chuẩn bị cấu hình, chờ số tài khoản để bật. Tồn kho đặt tạm 999/mã chờ nhập số thật trong WooCommerce. Năm trang chính sách vẫn là bản nháp, chưa liên kết từ chân trang, soạn và phát hành chính thức sau khi FIT duyệt nội dung.

## Việc cần ưu tiên

1. Hai bên xác nhận quyền truy cập, người phụ trách, mốc tiếp quản từng kênh và bảng giá. Lưu chứng từ ở MotoHub.
2. Kiểm tra 9 mã trên 5 trang sản phẩm, chính sách và quy trình đặt hàng. Ghi bằng chứng kiểm thử, phân quyền, SEO và đối soát theo mục 18 của bản gốc.
3. Chỉ mở bán và kết nối dữ liệu thật sau khi được duyệt. Kiểm tra lại nguồn đơn và số liệu sau khi phát hành.

GitHub dùng để quản lý việc thực hiện. MotoHub lưu xác nhận nghiệp vụ của hai bên. Các thẻ T01–T16 theo mã công việc của MotoHub. Trạng thái hoàn thành một thẻ kỹ thuật không đồng nghĩa với nghiệm thu thương mại. Không đưa liên kết kích hoạt, mật khẩu, chứng từ hoặc đơn hàng thật lên GitHub.

## Mục tiêu theo tháng

| Tháng | Đầu việc | Website và SEO | Facebook | Shopee |
|---|---|---|---|---|
| 1 | T01–T04 | Kiểm thử và chuẩn bị 15 bản nháp | 4 bài | Tiếp nhận và khảo sát |
| 2 | T05–T08 | Mở bán sau duyệt, 20–30 bài mới | 12 bài | Chuẩn hóa danh mục |
| 3 | T09–T12 | 30–40 bài mới, phân tích nguồn đơn | 16 bài | Thử hai nhóm hàng |
| 4 | T13–T16 | 40–50 bài mới và báo cáo | 20 bài | Đối chiếu kết quả |

Mục tiêu lũy kế là 90–120 bài SEO đã xuất bản và 52 bài Facebook. Công suất tối đa 3 bài SEO mỗi ngày. Bản nháp, đề cương và bài mẫu không tính vào sản lượng xuất bản.

## Nguyên tắc đối soát

Hợp tác 24 tháng. FIT chịu chi phí vận hành. Phí cố định 8 triệu đồng/tháng trong 6 tháng đầu, cộng 10% giá bán đủ điều kiện trước voucher từ lúc tiếp quản từng kênh. Chỉ tính đơn hoàn tất đã thanh toán, loại đơn thử, đơn trùng và đối chiếu hàng hoàn. Hai bên xác nhận cùng một phiên bản kỳ. Chi tiết và ví dụ ở mục 13–16 của bản gốc.

## Danh sách theo dõi khi khởi tạo

Trạng thái cập nhật tiếp theo được theo dõi trên [Fithaircare #5](https://github.com/users/Simonjay85/projects/5). Chưa ấn định ngày đến hạn vì chưa có ngày bắt đầu hợp tác.

- **Done** · KT01 · Dựng WordPress và WooCommerce trên VPS
- **Done** · KT02 · Bàn giao mã nguồn cửa hàng
- **Done** · KT03 · Phát hành cổng MotoHub có đăng nhập
- **In Progress** · KT04 · Nghiệm thu mua hàng và 9 SKU
- **In Progress** · KT05 · Kiểm tra SEO và hiệu năng
- **In Progress** · KT06 · Nghiệm thu phân quyền và lưu mã MotoHub
- **In Progress** · KT07 · Đối soát, nhập file và đồng bộ đơn
- **Todo** · KT08 · Chốt điều kiện mở bán
- **Todo** · BS01 · Hoàn tất video và giọng nữ tiếng Việt
- **Todo** · BS02 · Đánh giá tính năng giai đoạn sau
- **Todo** · T01 · Chốt quyền, mốc tiếp quản và dữ liệu 90 ngày
- **Todo** · T02 · Kiểm tra website, đo lường và bảng giá
- **Todo** · T03 · Chuẩn bị 15 bản nháp SEO và 4 bài Facebook
- **Todo** · T04 · Đối chiếu đơn thử, hủy và hoàn một phần
- **Todo** · T05 · Kiểm tra phát hành và đơn hàng trên hai thiết bị
- **Todo** · T06 · Chuẩn hóa 9 SKU trên Shopee
- **Todo** · T07 · Xuất bản 20–30 bài SEO
- **Todo** · T08 · Xuất bản 12 bài Facebook
- **Todo** · T09 · Rà nguồn đơn và tránh trùng doanh thu
- **Todo** · T10 · Thử hai nhóm sản phẩm Shopee
- **Todo** · T11 · Xuất bản 30–40 bài SEO và 16 bài Facebook
- **Todo** · T12 · Phân tích 28 ngày và chọn chủ đề tiếp theo
- **Todo** · T13 · So sánh hai cách trình bày trong hai kỳ 14 ngày
- **Todo** · T14 · Xuất bản 40–50 bài SEO và 20 bài Facebook
- **Todo** · T15 · Đánh giá doanh thu sau hoàn và khách mua lại
- **Todo** · T16 · Bàn giao báo cáo 4 tháng và đề xuất đầu tư
