# FIT Haircare Việt Nam · SEO Master Plan

[Excel 17 sheet](FIT-SEO-Master.xlsx) · [Lịch 120 bài](calendar.csv) · [Kho từ khóa](keyword-master.csv) · [Hướng dẫn vận hành](strategy.md) · [5 trang sản phẩm](products.md) · [Dashboard riêng](https://motohub.vn/fithaircare/ui/seo/index.html)

## Quyết định biên tập

Tháng 1 hoàn thiện A001–A015, so với 15 đề cương và 3 bài mẫu staging tại phụ lục A–B của strategy.md (xem sheet 16). Từ tháng 2 dự kiến 30, 40, 50 bài. Tuần 5–16 là tuần dự án, ngày 1–7 là thứ tự trong tuần. Mỗi ngày tối đa hai bài trong lịch. Chỉ xuất bản khi được duyệt. Chưa cố định ngày bắt đầu.

Bắt đầu từ nhu cầu chọn dầu gội gừng, cách gội, dùng dầu xả và chăm sóc tóc mỏng. Ví dụ Wriai ước tính “dầu gội gừng” 1.300 lượt/tháng, “dầu gội cao cấp” 260 và “dầu gội trầm hương” 10. Giữ Trầm trong nhánh hương và nội dung lựa chọn sản phẩm. Không lấy tổng lượng tìm kiếm của một nhóm làm lượng tìm kiếm cho một từ khóa.

- Trước viết, đối chiếu ý định, 10 kết quả tìm kiếm và các URL hiện hữu. Nếu hai bài trả lời cùng câu hỏi, gộp rồi chọn chủ đề thay thế từ kho. Không dùng hai URL chỉ vì khác thứ tự từ.
- Liên kết trong [bản đồ](links.csv) là gợi ý, chỉ gắn khi trang đích đã xuất bản. Các dòng thương hiệu dẫn về trang chủ hoặc sản phẩm. Không coi thương hiệu khác là từ khóa chính cho FIT.
- Với rụng tóc, da đầu nhạy cảm hoặc dinh dưỡng, yêu cầu nguồn chuyên môn và duyệt trước đăng. Không định vị sản phẩm như thuốc. FIT duyệt mọi tuyên bố về sản phẩm, kể cả giá, thành phần, cách dùng và công dụng. Giữ cổng G2 cho mọi nội dung sức khỏe, kể cả khi phạm vi bài thay đổi.
- Đánh giá theo cụm sau 28 ngày bằng lượt hiển thị, nhấp và truy vấn GSC, phiên GA4, đơn hoàn tất sau hoàn tiền. Chỉ đặt mục tiêu tăng trưởng sau khi chốt đường cơ sở.

## Cách dùng lịch và kho từ khóa

- Lọc theo tháng, tuần, ngày trong sheet 04. Mã bài ổn định qua các lần đổi lịch. Mỗi URL bài có một từ chính. Các biến thể Gộp dùng chung URL, không mở bài mới. Từ Hỗ trợ giúp trả lời câu hỏi phụ. Để dành là nhu cầu khác có thể khai thác sau. Loại dành cho cụm thiếu nghĩa hoặc lệch phạm vi. Hai nhóm cuối để trống mã và URL. Bốn dòng FIT dùng cho điều hướng ngoài lịch.
- Ưu tiên nền theo Wriai là P1 khi volume ≥100 và KD ≤35, P2 cho các dòng còn lại có volume ≥50 hoặc KD ≤30, P3 cho phần còn lại. Ưu tiên lịch nâng riêng A110 lên P1. Tháng 1 chỉ chuẩn bị 15 brief A001–A015, không cộng đề cương cũ vào sản lượng.
- `secondary` gồm từ hỗ trợ và biến thể gộp trong kho cùng các phần bổ sung có cột nguồn riêng. `gsc_support` là gợi ý biên tập từ truy vấn tham khảo. `editorial_support` là cách diễn đạt do biên tập đề xuất. Cả hai không có số liệu Wriai tự gán. `planner_range` chỉ điền cho 24 từ khớp trực tiếp. Trong 3 dòng Planner còn lại, “cách gội đầu” hỗ trợ A006, “dầu gội cho tóc dầu” hỗ trợ A024 qua `planner_support`, “dầu gội fit” dùng điều hướng thương hiệu. Xem đủ 27 dòng ở sheet 03.
- `master.json` giữ hai mảng gốc và bổ sung planner, gsc, clusters, links, sources. Số từ khóa trong cụm chỉ đếm dòng Wriai đã gán cho bài. Cột “Từ khóa phụ cần rà” trong links.csv giữ tên cũ để tương thích.

## GSC tham khảo và quyết định về tóc rít

**Property fitskincare.vn** · 16/08/2025–15/12/2026 theo Chart.csv · [Filters.csv](https://drive.google.com/file/d/1io1-XS6LuqioAGbDvoYFwslxGHKoMhjy/view?usp=drivesdk) ghi Web (text-based) và Last 16 months. Không dùng làm đường cơ sở cho fithaircare.vn. Sheet 09 để trống số đo thực tế.

| Báo cáo độc lập | Dòng dữ liệu | Nhấp | Hiển thị |
|---|---:|---:|---:|
| [Queries.csv](https://drive.google.com/file/d/1iHU22Yid0Mklc-xVabWHcmIeFtlGiXnS/view?usp=drivesdk) · xuất không đầy đủ | 326 | 81 | 3.780 |
| [Chart.csv](https://drive.google.com/file/d/1xtlTAGvb8gtqfQ4w3KKNZoTfO9JvX3-n/view?usp=drivesdk) · tổng theo ngày | 487 | 553 | 17.260 |
| [Pages.csv](https://drive.google.com/file/d/1oV1VZP_085k5J63VHixukrhSrpX6oMat/view?usp=drivesdk) · theo URL | 112 | 565 | 28.990 |

Không cộng các báo cáo hoặc nối truy vấn với URL. Tổng theo trang khác tổng biểu đồ. Mỗi bảng giữ các giá trị xuất riêng ở sheet 13–15. “tóc bị rít sau khi gội đầu” ghi nhận 15 nhấp, 1.012 hiển thị, CTR 1,48%, vị trí trung bình 4,42 trên fitskincare.vn.

Sheet 17 lưu 10 kết quả mỗi truy vấn cho 5 truy vấn tiếng Việt. Đây là mẫu tìm kiếm web, thứ tự có thể khác Google Việt Nam. [MQG](https://mqgvietnam.com/tai-sao-goi-dau-xong-toc-bi-rit/) tập trung vào độ rít, còn [Thanh Skin](https://thanhskin.com.vn/blogs/news/toc-de-roi-sau-khi-goi) và các bài gỡ rối tập trung vào sợi mắc nút. Mẫu “rít” có nhiều kết quả ngoài chủ đề, mẫu “bết” có nhiều bài về tóc xẹp, dầu. Mẫu về sót xà phòng ít kết quả trực tiếp, cần kiểm tra lại trước viết.

- **A110** đổi lịch với A030 sang tháng 2, tuần 8, ngày 7. Giữ từ chính Wriai “cách gội đầu cho tóc mượt”, chỉnh tiêu đề và brief để giải thích tóc ướt ráp, khó vuốt. Cụm GSC chỉ hỗ trợ. A030 chuyển tới tháng 4, tuần 16, ngày 1.
- **A108** xử lý chân tóc bết ngay sau gội. **A094** xử lý bọt còn sót. **A010** hướng dẫn gội sạch gáy và sau tai. Không dùng cảm giác rít để suy ra tóc bết hoặc sót bọt.
- **A118** tiếp nhận phần gỡ nút tóc dài từ đề cương cũ số 6. Chưa mở URL riêng cho tóc rối.

## Nguồn và giới hạn

Ngày 17/12/2026, [Wriai Keyword Explorer](https://wriai.com/dashboard/keyword-explorer), Google, Việt Nam, tiếng Việt. [17 tệp](raw/) có 17.363 dòng trước lọc. Xem [danh sách nguồn](sources.csv). Nhóm tóc nhuộm 6.191 dòng chỉ lưu để đối chiếu. 16 tệp còn lại đi qua bước lọc ngữ cảnh, loại trùng theo chữ thường, Unicode NFC và khoảng trắng. Chọn bản ghi khớp từ gốc trước, giữ một quan sát cùng số dòng nguồn. Không cộng lặp volume.

697 dòng gồm 120 từ chính, 399 từ hỗ trợ (gồm 4 truy vấn điều hướng FIT), 121 biến thể gộp, 50 từ để dành và 7 từ loại. Từ gốc là nhóm đã truy vấn. Số liệu từng dòng lấy từ kết quả xuất, không chạy 697 truy vấn trả phí riêng. KD, CPC USD, xu hướng và intent là chỉ số của Wriai, không phải số đo trực tiếp từ Search Console. CPC 0,50 USD xuất hiện thường xuyên, không lấy làm ngân sách. [5 đối thủ tham chiếu](competitors.csv) được chọn theo sản phẩm liên quan, không có ước tính traffic hay thị phần website.

[Google Keyword Planner](https://ads.google.com/aw/keywordplanner/) · Việt Nam, tiếng Việt, Google, tháng 12/2025–11/2026. [27 dòng đối chiếu](google-vn.csv) được ghi từ bảng hiển thị vì Chrome chặn file tải Google. Đây là bảng chép lại có đối chiếu Wriai, không phải bản tải nguyên gốc. Không quy đổi khoảng thành số chính xác, không lấy Competition làm KD. Giá thầu thấp và cao tính bằng VND. Ô trống là thiếu số liệu. “FIT Haircare” và “dầu xả cho nam” không có dòng riêng trong lượt Google kiểm tra. Không gán số 0 cho dữ liệu Google bị thiếu.

Trạng thái hiện tại là lịch đề xuất. Việc nghiệm thu kỹ thuật và phê duyệt từng bài được quản lý riêng.
