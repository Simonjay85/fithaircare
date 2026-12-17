# FIT Haircare Vietnam — Kế hoạch triển khai website và hệ thống quản trị kinh doanh

## 1. Tổng quan dự án

Xây dựng **FITHaircare.vn** thành website thương mại điện tử độc lập trên nền tảng WordPress + WooCommerce, sử dụng giao diện Premium đã được anh lựa chọn. Song song đó, phát triển MotoHub thành không gian quản trị dự án riêng cho anh và đối tác FIT, bao gồm kế hoạch, công việc, nội dung, doanh thu, chi phí và đối soát hợp tác trong 24 tháng.

Dự án được chia thành hai sản phẩm có phạm vi triển khai khác nhau.

| Sản phẩm | Nền tảng | Môi trường thực hiện | Phạm vi phát hành |
|---|---|---|---|
| FITHaircare.vn | WordPress + WooCommerce Custom Theme | WordPress Studio trên Mac | Chỉ dựng local, bàn giao mã nguồn để anh tự push sau |
| FIT Management Dashboard | MotoHub + WordPress plugin + React | Local trước, sau đó MotoHub VPS | Đưa lên live sau khi Astra kiểm duyệt đạt yêu cầu |
| FITSkincare.vn | Website cũ | Giữ nguyên | Không sửa, không redirect, không thay đổi dữ liệu |
| Facebook | Kênh kinh doanh hiện có | Chuẩn bị quy trình quản lý | Chưa đăng nội dung hoặc thay đổi tài khoản |
| Shopee | Gian hàng hiện có | Chuẩn bị dữ liệu và đối soát | Chưa thay đổi sản phẩm hoặc tài khoản |

### Hiện trạng đã kiểm tra

- Máy Mac đã có WordPress Studio, PHP, Git, Node.js và Orca.
- Chưa có website FIT Haircare trong danh sách WordPress Studio.
- Domain mới FITHaircare.vn chưa phân giải được DNS trong lần kiểm tra hiện tại. Việc này không ảnh hưởng đến quá trình dựng local.
- Trang kế hoạch, cửa hàng Premium Demo và phòng vận hành 3D hiện đã có đầy đủ mã nguồn. Các tệp chính trên Mac khớp với phiên bản đang chạy trên máy chủ.
- Nhánh FIT hiện tại có 13 commit riêng và chậm hơn `origin/main` 15 commit. Cần tích hợp trên worktree mới để bảo toàn hai phía.
- Trang plan hiện lưu dữ liệu bằng `localStorage`, chưa đáp ứng nhu cầu quản trị dùng chung.
- MotoHub hiện có hệ thống đăng nhập WordPress và dashboard nội bộ, nhưng quyền truy cập hiện tại có phần yêu cầu `manage_options`. Cần xây dựng quyền riêng cho đối tác FIT.
- Đã xác nhận máy có thông tin cấu hình hai model `gpt-6-luna` với mức `max` và `gpt-6.3-astra` với mức `medium`. Khi thực thi cần xác nhận phiên Orca thực sự khởi chạy đúng model và reasoning.

## 2. Kiến trúc tổng thể

```text
                       FIT HAIRCARE VIETNAM
                                │
            ┌───────────────────┴───────────────────┐
            │                                       │
       FITHAIRCARE.VN                       MOTOHUB.VN
       Website bán hàng                     Quản trị dự án
            │                                       │
    WordPress + WooCommerce                 /fithaircare/
            │                                       │
    ┌───────┼────────┐                      Đăng nhập riêng
    │       │        │                              │
 Products  Orders  SEO                     FIT Management
    │       │        │                              │
    └───────┼────────┘             ┌────────────────┼──────────────┐
            │                      │                │              │
      FIT Connector          Kế hoạch         Doanh thu        Chi phí
            │                      │                │              │
            └──── Đồng bộ ─────────┤                │              │
                                   │                │              │
      Facebook CSV ────────────────┤           Đối soát ──────── Báo cáo
      Shopee CSV ──────────────────┘
```

### Nguyên tắc kiến trúc

- FITHaircare.vn hoạt động độc lập với website cũ.
- WooCommerce là nguồn dữ liệu gốc cho đơn hàng website mới.
- MotoHub lưu dữ liệu quản trị, theo dõi tiến độ, tổng hợp doanh thu và đối soát.
- Website vẫn tiếp nhận đơn hàng nếu MotoHub tạm thời mất kết nối.
- Facebook và Shopee sử dụng nhập CSV hoặc nhập tay trong phiên bản đầu.
- Dữ liệu khách hàng chỉ đồng bộ ở mức cần thiết phục vụ báo cáo.
- Các môi trường local, thử nghiệm và production có thông tin xác thực, cơ sở dữ liệu và cấu hình riêng.

---

## 3. Tổ chức đội ngũ AI thực thi và kiểm duyệt

### Phân công nhân sự

| Vai trò | Model | Reasoning | Trách nhiệm |
|---|---|---|---|
| Điều phối chính | Agent chính của phiên | Theo phiên hiện tại | Kiến trúc, phân công, tích hợp, kiểm soát phạm vi và phát hành |
| Worker 01 — FIT Storefront | GPT-6 Luna | Max | Custom theme, giao diện Premium, trải nghiệm mobile |
| Worker 02 — Commerce Engine | GPT-6 Luna | Max | WooCommerce, sản phẩm, giỏ hàng, thanh toán và đồng bộ |
| Worker 03 — FIT Operations | GPT-6 Luna | Max | Dashboard, UX quản trị, kế hoạch và quy trình vận hành |
| Worker 04 — Finance & Access | GPT-6 Luna | Max | Phân quyền, API, chi phí, doanh thu và đối soát |
| Independent Reviewer | GPT-6.3 Astra | Medium | Kiểm duyệt mã nguồn, giao diện, dữ liệu, bảo mật và nghiệm thu |

Bốn worker Luna được điều phối qua Orca, trên Mac, với cấu hình `--agent codex --model gpt-6-luna --effort max`. Astra thực hiện kiểm duyệt độc lập với `--agent codex --model gpt-6.3-astra --effort medium`.

Trước khi mở worker, kiểm tra công việc đang chạy, tài nguyên Mac, dung lượng đĩa, quyền dự án và cấu hình Orca. Không mở trùng worker hoặc thay model một cách âm thầm.

### Phạm vi sở hữu

| Worker | Phạm vi được sửa | Không được tự thực hiện |
|---|---|---|
| Luna 01 | Theme, CSS, JS, template, ảnh giao diện | Thay đổi dữ liệu tài chính và production |
| Luna 02 | Plugin WooCommerce, dữ liệu sản phẩm, connector | Thay đổi phân quyền MotoHub |
| Luna 03 | Giao diện dashboard, kế hoạch, checklist, biểu đồ | Tự quyết định lại công thức doanh thu |
| Luna 04 | Plugin backend MotoHub, database, quyền truy cập, đối soát | Tự sửa giao diện bán hàng |
| Astra | Đọc toàn bộ thay đổi, chạy kiểm thử và đưa kết luận | Tự sửa mã nguồn mà mình đang kiểm duyệt hoặc tự deploy |

Agent chính quản lý các tệp dùng chung, hợp nhất thay đổi và là đầu mối duy nhất phát hành MotoHub.

### Quy trình kiểm duyệt

```text
Chốt kiến trúc và giao diện
            ↓
4 Luna Max triển khai song song
            ↓
Tự kiểm thử theo phạm vi từng worker
            ↓
Astra Medium kiểm duyệt độc lập
            ↓
     ┌──────┴──────┐
     │             │
   Cần sửa       Đạt
     │             │
 Luna sửa       Tích hợp
     │             │
     └── Astra kiểm lại
                   ↓
         Kiểm thử toàn hệ thống
                   ↓
       Astra duyệt bản tích hợp
                   ↓
      ┌────────────┴────────────┐
      │                         │
  FIT Haircare               MotoHub
 Bàn giao local          Deploy và kiểm tra live
```

Mỗi lần duyệt phải ghi rõ commit SHA, kết quả kiểm thử và vấn đề còn tồn đọng. Khi mã nguồn thay đổi sau khi được duyệt, Astra kiểm lại phiên bản mới trước khi phát hành.

Không sử dụng Jira, ANNA hoặc MotoHub làm công cụ điều phối worker trong quá trình phát triển.

---

# PHẦN A — XÂY DỰNG WEBSITE FITHAIRCARE.VN

## 4. Khởi tạo môi trường local

### Công nghệ lựa chọn

| Thành phần | Giải pháp |
|---|---|
| CMS | WordPress |
| Ecommerce | WooCommerce |
| Theme | Custom Theme `fit-haircare` |
| Plugin nghiệp vụ | `fit-commerce` |
| Plugin kết nối | `fit-motohub-connector` |
| Frontend | PHP template, HTML semantic, CSS, JavaScript |
| Tương tác phức tạp | Tái sử dụng component React phù hợp từ demo |
| Hiệu ứng | GSAP |
| Nội dung | Gutenberg |
| SEO | Rank Math Free, một hệ thống quản lý metadata |
| Local | WordPress Studio |
| Database local | SQLite do Studio quản lý |
| Database đích | MySQL/MariaDB theo máy chủ được chọn sau |
| Tiền tệ | VND |
| Ngôn ngữ | Tiếng Việt |
| Múi giờ | Asia/Ho_Chi_Minh |
| Quản lý mã nguồn | Git |

Tạo hai site Studio độc lập mang tên `FIT Haircare` và `MotoHub FIT QA`, tránh sử dụng hai site MotoHub thử nghiệm đang có cho mục đích khác.

Tạo repository riêng cho FITHaircare.vn tại `~/Developer/website-sources/fithaircare`. Chỉ quản lý theme, plugin riêng, tài nguyên nguồn, cấu hình mẫu, script cài đặt và tài liệu.

Không commit WordPress core, database, tài khoản, mật khẩu, API key, dữ liệu đơn hàng, file backup hoặc dữ liệu khách hàng.

### Tài khoản local

- Username `admin` trên cả hai môi trường local, sử dụng mật khẩu anh đã cung cấp.
- Hai tài khoản độc lập, chỉ có hiệu lực trong môi trường local tương ứng.
- Không đưa mật khẩu vào Git, tài liệu bàn giao, log, ảnh chụp, mã JavaScript hay nội dung giao việc cho worker.
- Tạo thêm tài khoản thử nghiệm đối tác để Astra kiểm tra giới hạn quyền.
- Tắt gửi email ra ngoài, sử dụng dữ liệu mẫu, chặn lập chỉ mục và vô hiệu hóa kết nối thanh toán thật.

---

## 5. Thiết kế website theo Premium Demo

**Mẫu giao diện chuẩn:** [FIT Premium Storefront](https://motohub.vn/fitskincare/demo/)

Tái sử dụng trực tiếp thiết kế, tài nguyên và logic hiển thị của bản Premium đã duyệt. Chuyển dữ liệu sản phẩm tĩnh sang WooCommerce và giữ khả năng chỉnh sửa nội dung từ trang quản trị.

### Định hướng thiết kế

- Xanh sapphire đậm, bạc, trắng ngà.
- Playfair Display cho tiêu đề, Be Vietnam Pro cho nội dung.
- Hình ảnh toàn chiều rộng, ánh sáng và chuyển động nhẹ.
- Giao diện thương mại điện tử cao cấp, ưu tiên mobile.
- Hạn chế plugin dựng giao diện và JavaScript không cần thiết.
- Hỗ trợ người dùng bật chế độ giảm chuyển động.

### Cấu trúc trang chủ

| Khu vực | Nội dung và tính năng |
|---|---|
| Header | Logo, menu, tìm kiếm, tài khoản, giỏ hàng |
| Hero Premium | Ba cảnh Bộ ba FIT, Ginger, Oudwood |
| Quy trình chăm sóc tóc | Làm sạch, dưỡng tóc, chăm sóc da đầu |
| Ginger và Oudwood | So sánh hai dòng và lựa chọn sản phẩm |
| Cửa hàng | Bộ lọc, sản phẩm, giá, mua nhanh |
| Combo | Hiển thị giá mua lẻ và khoản tiết kiệm |
| Thành phần | Gừng, caffeine, vitamin B5, chiết xuất rễ maca |
| Giới thiệu thương hiệu | Nguồn gốc và thông tin FIT đã xác minh |
| Đánh giá | Chỉ sử dụng đánh giá thật được xác nhận |
| Kiến thức | Bài viết mới và nội dung chuyên sâu |
| FAQ | Các câu hỏi về sản phẩm, sử dụng và mua hàng |
| Footer | Liên hệ, chính sách, mạng xã hội và thông tin doanh nghiệp |

### Các trang cần có trong bản local

| Nhóm | Trang |
|---|---|
| Thương hiệu | Trang chủ, Về FIT, Liên hệ |
| Thương mại | Cửa hàng, danh mục, chi tiết sản phẩm, combo, tìm kiếm |
| Tư vấn | So sánh Ginger và Oudwood, hướng dẫn lựa chọn sản phẩm |
| Nội dung | Kiến thức, chuyên mục, bài viết, thư viện thành phần |
| Giao dịch | Giỏ hàng, thanh toán, xác nhận đơn |
| Khách hàng | Đăng nhập, đăng ký, tài khoản, lịch sử đơn, tra cứu đơn |
| Chính sách | Giao hàng, thanh toán, đổi trả, bảo mật, điều khoản |
| Hệ thống | Trang 404, trạng thái hết hàng, không có kết quả tìm kiếm |

Các thông tin pháp lý, chính sách và nội dung công dụng chưa được FIT xác nhận sẽ giữ ở trạng thái nháp hoặc đánh dấu cần duyệt trước khi phát hành.

---

## 6. Cấu hình sản phẩm và WooCommerce

### Danh mục ban đầu

| Sản phẩm | SKU nội bộ đề xuất | Giá |
|---|---|---:|
| Active Shampoo Ginger | FIT-SH-GIN-250 | 535.000đ |
| Active Shampoo Oudwood | FIT-SH-OUD-250 | 535.000đ |
| Active Conditioner Ginger | FIT-CO-GIN-250 | 625.000đ |
| Active Conditioner Oudwood | FIT-CO-OUD-250 | 625.000đ |
| Keep-Thick Serum | FIT-KT-250 | 1.500.000đ |
| Combo gội xả Ginger | FIT-DUO-GIN | 1.100.000đ |
| Combo gội xả Oudwood | FIT-DUO-OUD | 1.100.000đ |
| Combo bộ ba Ginger | FIT-TRIO-GIN | 2.400.000đ |
| Combo bộ ba Oudwood | FIT-TRIO-OUD | 2.400.000đ |

Giá được lấy từ danh mục và demo đã đối chiếu trước đó. SKU trên là mã nội bộ đề xuất, cần ánh xạ với mã chính thức của FIT và Shopee trước khi sử dụng dữ liệu thật.

Tổ chức thành năm nhóm sản phẩm trên frontend với tổng cộng chín lựa chọn bán hàng. WooCommerce quản lý biến thể Ginger và Oudwood bằng dữ liệu sản phẩm có cấu trúc. [Tài liệu Variable Products](https://woocommerce.com/document/variable-products/).

### Các chức năng bắt buộc

- Thêm sản phẩm vào giỏ từ trang chủ, danh mục và trang chi tiết.
- Chọn đúng biến thể, số lượng, giá và hình ảnh.
- Giỏ hàng trượt có tổng tiền cập nhật theo WooCommerce.
- Kiểm tra giá và tồn kho lại tại máy chủ khi thanh toán.
- Combo sử dụng tồn kho của các sản phẩm thành phần, tránh trừ kho hai lần.
- Hoàn hàng một phần xử lý đúng số lượng và giá trị.
- Tìm kiếm hỗ trợ tiếng Việt có dấu và không dấu.
- Mã giảm giá, giá khuyến mãi và giới hạn sử dụng.
- Cho phép mua hàng không cần đăng ký tài khoản.
- Quản lý đơn hàng, khách hàng và lịch sử mua.

Sử dụng [WooCommerce Store API](https://developer.woocommerce.com/docs/apis/store-api/) cho các tương tác giỏ hàng phù hợp. Logic xử lý đơn dùng WooCommerce CRUD để tương thích với [HPOS](https://developer.woocommerce.com/docs/features/high-performance-order-storage/recipe-book).

### Thanh toán và giao hàng local

- COD.
- Chuyển khoản ngân hàng với thông tin thử nghiệm.
- Phí giao hàng cấu hình được theo khu vực.
- Ngưỡng miễn phí vận chuyển có thể thiết lập.
- Đơn thử nghiệm được đánh dấu rõ và không đồng bộ sang MotoHub live.
- Chưa tích hợp thanh toán thật, ngân hàng thật hoặc đơn vị vận chuyển thật.

---

## 7. SEO và hệ thống sản xuất nội dung

Thiết lập website để đáp ứng mục tiêu sản xuất tối đa 3 bài SEO/ngày theo kế hoạch đã thống nhất.

### Kiến trúc nội dung

```text
fithaircare.vn
├── /san-pham/
├── /danh-muc/
├── /ginger/
├── /oudwood/
├── /thanh-phan/
├── /kien-thuc/
│   ├── /cham-soc-toc/
│   ├── /cham-soc-da-dau/
│   ├── /huong-dan/
│   └── /so-sanh/
├── /chon-san-pham/
├── /ve-fit/
└── /lien-he/
```

### Hạng mục SEO kỹ thuật

- Title, meta description, canonical, Open Graph.
- Product, Organization, Breadcrumb và Article Schema theo nội dung thực tế.
- XML sitemap, robots.txt và quản lý index.
- Breadcrumb, mục lục, liên kết nội bộ.
- Ảnh responsive, WebP/AVIF và tối ưu tải trang.
- Tối ưu các trang lọc, giỏ hàng, checkout, tài khoản và tìm kiếm để hạn chế URL không cần lập chỉ mục.
- Chuẩn bị kết nối GA4, GTM, Search Console và Merchant Center, chưa gửi dữ liệu thật từ local.
- Lập danh sách URL cũ và URL mới đề xuất để anh tự quyết định redirect sau.

### Quy trình nội dung

```text
Nghiên cứu từ khóa
        ↓
Kiểm tra trùng mục đích tìm kiếm
        ↓
Brief và nguồn tham khảo
        ↓
Soạn nội dung
        ↓
Kiểm tra SEO và chất lượng
        ↓
FIT duyệt thông tin sản phẩm
        ↓
Được phép xuất bản
        ↓
Theo dõi và cập nhật
```

Trong bản local, tạo cấu trúc chuyên mục và một tập bài mẫu đủ để kiểm thử listing, bài chi tiết, ảnh và liên kết nội bộ. Chuẩn bị danh sách 15 chủ đề đầu tiên cho tháng 1.

Không mặc định sao chép toàn bộ 13 bài từ website cũ. Không sử dụng đánh giá giả, cam kết điều trị, chứng nhận hoặc số liệu nghiên cứu chưa được xác minh.

**Giữ nguyên tuyệt đối `fitskincare.vn`**, bao gồm hosting, DNS, database, nội dung, canonical, redirect và tài khoản quản trị.

---

# PHẦN B — FIT MANAGEMENT DASHBOARD TRÊN MOTOHUB

## 8. Đổi địa chỉ và kiến trúc truy cập

Địa chỉ chính mới sẽ là **`https://motohub.vn/fithaircare/`**.

| Đường dẫn | Chức năng |
|---|---|
| `/fithaircare/` | Tổng quan điều hành |
| `/fithaircare/plan/` | Kế hoạch Premium 4 tháng |
| `/fithaircare/tasks/` | Công việc, tiến độ và nghiệm thu |
| `/fithaircare/content/` | SEO và lịch nội dung Facebook |
| `/fithaircare/revenue/` | Doanh thu và đơn hàng |
| `/fithaircare/expenses/` | Chi phí và ngân sách |
| `/fithaircare/settlement/` | Đối soát và thanh toán |
| `/fithaircare/reports/` | Báo cáo theo tháng và xuất dữ liệu |
| `/fithaircare/workspace/` | Phòng vận hành AI 3D |
| `/fithaircare/demo/` | Website Premium Demo |
| `/fithaircare/settings/` | Cấu hình dự án và thành viên |
| `/fithaircare/login/` | Đăng nhập dự án |

### Xử lý đường dẫn cũ

- `/fitskincare/` chuyển tới `/fithaircare/plan/`.
- `/fitskincare/demo/` chuyển tới `/fithaircare/demo/`.
- `/fitskincare/workspace/` chuyển tới `/fithaircare/workspace/`.
- Giữ deep link như `#dong-goi` và các liên kết từng giao diện khi đăng nhập xong.
- Khách chưa đăng nhập sẽ được chuyển tới màn hình đăng nhập, sau đó quay về đúng trang ban đầu.
- Đóng quyền truy cập trực tiếp các bản HTML tĩnh cũ, tài nguyên riêng tư, dữ liệu tải xuống và đường dẫn phụ có thể làm lộ nội dung.
- Không thay đổi `dashboard.motohub.vn`, `/hub/` và các dự án khác.

### Giải pháp kỹ thuật

Tạo plugin WordPress riêng `motohub-fit` trong repository MotoHub, phục vụ giao diện React được build sẵn tại nhóm đường dẫn `/fithaircare/`.

Sử dụng cơ chế đăng nhập và phiên WordPress hiện có, kết hợp quyền giới hạn theo dự án FIT. Không yêu cầu đối tác có quyền quản trị WordPress toàn hệ thống.

Cách triển khai này tận dụng PHP/WordPress backend hiện có, tránh phải thay đổi toàn bộ ứng dụng Next.js đang phục vụ các phần khác của MotoHub.

---

## 9. Tài khoản và phân quyền

### Hai tài khoản production mới

| Quyền | `fit-owner` – Anh | `fit-partner` – FIT |
|---|:---:|:---:|
| Xem dashboard, plan và demo | ✓ | ✓ |
| Xem phòng vận hành 3D | ✓ | ✓ |
| Tạo và phân công công việc | ✓ | Đề xuất |
| Cập nhật công việc được giao | ✓ | ✓ |
| Duyệt nội dung sản phẩm | ✓ | ✓ |
| Nhập doanh thu Facebook và Shopee | ✓ | ✓ |
| Nhập chi phí và chứng từ | ✓ | ✓ |
| Xem báo cáo tài chính | ✓ | ✓ |
| Xác nhận đối soát | ✓ | ✓ |
| Thay đổi tỷ lệ và điều khoản tài chính | Đề xuất, có xác nhận | Xác nhận |
| Quản lý quyền thành viên dự án | ✓ | — |
| Truy cập dự án MotoHub khác | — | — |
| Quản trị hệ thống MotoHub | — | — |

### Nguyên tắc tài khoản live

- Tạo hai tài khoản dự án ở trạng thái khóa.
- Nếu phát hiện username đã tồn tại, không ghi đè hoặc đổi mật khẩu tài khoản cũ.
- Không sử dụng mật khẩu local trên production.
- Không tự gửi email.
- Bàn giao riêng cho anh hai mã kích hoạt một lần, có hạn sử dụng, chỉ lưu giá trị băm phía máy chủ.
- Khi kích hoạt, thiết lập thông tin khôi phục và mật khẩu riêng.
- Có thể thu hồi quyền, đăng xuất các phiên và cấp lại mã kích hoạt từ tài khoản quản trị được phép.
- Không để dữ liệu tài chính hoặc tài liệu riêng tư tồn tại trong HTML công khai, JavaScript build, localStorage hoặc cache công cộng.

Các API sử dụng xác thực phiên, nonce và kiểm tra quyền trên máy chủ theo hướng dẫn [WordPress REST API Authentication](https://developer.wordpress.org/rest-api/using-the-rest-api/authentication/) và [Custom Endpoints](https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/).

---

## 10. Thiết kế giao diện dashboard

Giữ phong cách Premium đồng bộ với website FIT và trang plan hiện tại. Phần quản trị tài chính ưu tiên khả năng đọc số liệu, lọc và đối chiếu.

### Cấu trúc màn hình tổng quan

```text
┌──────────────────────────────────────────────────────────────────┐
│ FIT × MotoHub       Dự án FIT Haircare       Tháng ▼    Tài khoản│
├────────────────┬─────────────────────────────────────────────────┤
│                │                                                 │
│ Tổng quan      │   TỔNG DOANH THU      CHI PHÍ       SỐ ĐƠN      │
│ Kế hoạch       │                                                 │
│ Công việc      │   PHÍ 10%         PHÍ CỐ ĐỊNH     CÒN PHẢI TRẢ │
│                │                                                 │
│ Website & SEO  │   ┌─────────────────────────────────────────┐   │
│ Facebook       │   │ Biểu đồ doanh thu và chi phí theo kỳ    │   │
│ Shopee         │   └─────────────────────────────────────────┘   │
│                │                                                 │
│ Doanh thu      │   Website       Facebook          Shopee        │
│ Chi phí        │                                                 │
│ Đối soát       │   Tiến độ 4 tháng         Việc cần FIT duyệt    │
│ Báo cáo        │                                                 │
│                │   Nội dung đã đăng        Đơn cần đối chiếu     │
│ AI Workspace   │                                                 │
│ Website Demo   │   Lịch sử hoạt động gần nhất                    │
│ Cài đặt        │                                                 │
└────────────────┴─────────────────────────────────────────────────┘
```

### Các chỉ số

- Doanh thu hàng hóa thực tế.
- Doanh thu đủ điều kiện tính phí.
- Doanh thu từng kênh.
- Số đơn hoàn tất, hủy và hoàn trả.
- Giá trị đơn hàng trung bình.
- Khách mới, khách mua lại khi có đủ dữ liệu.
- Chi phí marketing và chi phí vận hành.
- Giá vốn nếu FIT cung cấp.
- Phí dịch vụ 10%.
- Phí triển khai cố định.
- Đã thanh toán và còn phải thanh toán.
- Tiến độ công việc, sản lượng nội dung và kỳ đối soát.

Có bộ lọc theo ngày, tháng, kênh, sản phẩm và trạng thái. So sánh với kỳ trước trên cùng độ dài thời gian.

Dữ liệu chưa có hiển thị **Chưa có dữ liệu**. Không dùng số liệu minh họa làm doanh thu thật hoặc mặc định lợi nhuận khi thiếu giá vốn.

---

## 11. Module quản lý kế hoạch và công việc

Giữ lại kế hoạch đã thống nhất, chuyển từ checklist trên trình duyệt thành hệ thống lưu trữ trên máy chủ.

### Kế hoạch bốn tháng

| Hạng mục | Tháng 1 | Tháng 2 | Tháng 3 | Tháng 4 |
|---|---|---|---|---|
| Website | Xây dựng mới và kiểm thử local | Mở bán sau khi được phát hành | Tối ưu | Đánh giá |
| SEO | 15 bản nháp | 20–30 bài | 30–40 bài | 40–50 bài |
| Facebook | 4 bài | 12 bài | 16 bài | 20 bài |
| Shopee | Tiếp nhận và khảo sát | Chuẩn hóa danh mục | Thử nghiệm bán hàng | Đánh giá |
| Đo lường | Thiết lập | Thu thập dữ liệu | Phân tích | Đối chiếu |
| Nghiệm thu | 4 đầu việc | 4 đầu việc | 4 đầu việc | 4 đầu việc |

Tổng mục tiêu là 90–120 bài SEO đã xuất bản, 52 bài Facebook, 9 lựa chọn sản phẩm và 16 đầu việc nghiệm thu.

Điều chỉnh nội dung plan về việc nâng cấp website cũ thành xây dựng `FITHaircare.vn` mới, giữ `FITSkincare.vn` độc lập và để chủ website quyết định redirect sau.

### Quản lý từng công việc

Mỗi công việc có:

- Tên, mô tả, kênh và tháng triển khai.
- Người chịu trách nhiệm.
- Ngày bắt đầu và hạn hoàn thành.
- Điều kiện nghiệm thu.
- Đường dẫn, ảnh hoặc tệp bằng chứng.
- Bình luận của hai bên.
- Thời điểm cập nhật và lịch sử thay đổi.

```text
Chưa thực hiện
       ↓
Đang thực hiện
       ↓
Chờ FIT duyệt ←→ Yêu cầu chỉnh sửa
       ↓
Đã nghiệm thu
```

Có trạng thái bổ sung `Đang bị chặn` để ghi nhận thiếu tài liệu, quyền truy cập, ngân sách, tồn kho hoặc quyết định từ đối tác.

Chỉ công việc đã được nghiệm thu mới được cộng vào tiến độ hoàn thành chính thức.

Dữ liệu checklist cũ trong trình duyệt được hỗ trợ xem trước và nhập một lần theo lựa chọn của anh, không tự biến dấu tích cũ thành biên bản nghiệm thu chính thức.

---

## 12. Module vận hành SEO, Facebook và Shopee

### Website và SEO

- Lịch nội dung theo ngày, tuần và tháng.
- Danh sách chủ đề, từ khóa chính, nhóm nội dung và mục đích tìm kiếm.
- Trạng thái nghiên cứu, brief, bản nháp, kiểm duyệt và xuất bản.
- URL bài viết, tác giả, nguồn tham khảo và bằng chứng.
- Theo dõi số bài, lượt hiển thị, lượt nhấp Google và đơn liên quan khi có dữ liệu.
- Cảnh báo chủ đề trùng lặp và nội dung chưa được duyệt.

### Facebook

- Lịch nội dung và thư viện hình ảnh.
- Bài viết, chủ đề, sản phẩm liên quan, định dạng và trạng thái duyệt.
- Liên kết bài đăng và mã UTM.
- Lượt tiếp cận, tương tác, tin nhắn và đơn hàng.
- Chi phí quảng cáo và kết quả theo chiến dịch.

### Shopee

- Ánh xạ SKU website với mã hàng trên sàn.
- Theo dõi sản phẩm, giá, tồn kho nhập từ báo cáo.
- Đơn hàng, voucher, hoàn trả, phí sàn và quảng cáo.
- Doanh thu tính phí và tiền thực nhận.
- Theo dõi hiệu quả từng sản phẩm và combo.

Bản đầu hỗ trợ nhập liệu và quản trị. Các nghiệp vụ tự động đăng Facebook, thay đổi gian hàng Shopee hoặc cho agent gọi công cụ production sẽ thuộc giai đoạn tích hợp sau khi được cấp quyền.

---

# PHẦN C — QUẢN TRỊ TÀI CHÍNH VÀ ĐỐI SOÁT

## 13. Đồng bộ dữ liệu bán hàng

### Website WooCommerce

Plugin `fit-motohub-connector` đưa các sự kiện đơn hàng vào hàng đợi nội bộ, sau đó đồng bộ phía máy chủ tới MotoHub.

```text
Đơn hàng WooCommerce
          ↓
Ghi nhận sự kiện và mã đơn
          ↓
Hàng đợi đồng bộ
          ↓
MotoHub FIT API
          ↓
Kiểm tra trùng và cập nhật trạng thái
          ↓
Sổ doanh thu theo kênh
          ↓
Bảng đối soát
```

- Hỗ trợ đơn mới, thay đổi trạng thái, thanh toán, hoàn tất, hủy và hoàn tiền.
- Gửi mã đơn, SKU, giá, số lượng, thời điểm đặt, trạng thái thanh toán và khoản hoàn.
- Khóa nhận diện theo môi trường, cửa hàng và mã đơn.
- Giao dịch gửi lại không được nhân đôi doanh thu.
- Có nhật ký đồng bộ, thử lại khi lỗi, nút đối chiếu lại và nhập bù theo khoảng thời gian.
- Dùng kết nối HTTPS có xác thực máy chủ, giới hạn quyền theo dự án.
- Local chỉ đồng bộ tới MotoHub QA local.
- MotoHub live hiển thị trạng thái **Chờ kết nối WooCommerce** cho đến khi website thật được anh phát hành và cấu hình connector.

### Facebook và Shopee

Cho phép nhập CSV và tạo đơn thủ công.

Quy trình nhập:

1. Chọn kênh và kỳ dữ liệu.
2. Tải tệp hoặc nhập đơn.
3. Ánh xạ trường dữ liệu.
4. Xem trước số đơn, giá trị, đơn trùng và dòng lỗi.
5. Xác nhận nhập.
6. Nhận biên bản nhập và khả năng hoàn tác lô chưa khóa sổ.

Nếu chưa có file xuất thật của Shopee, cung cấp mẫu CSV chuẩn và giao diện ánh xạ cột. Không tuyên bố hỗ trợ đầy đủ định dạng Seller Centre trước khi thử với báo cáo thực tế.

### Nguyên tắc tránh trùng doanh thu

Khách hỏi Facebook rồi mua trên Shopee sẽ ghi:

- Kênh hỗ trợ là Facebook.
- Kênh chốt là Shopee.
- Doanh thu tính một lần theo mã đơn Shopee.

Đơn bán riêng ngoài hệ thống hoặc đơn từ `fitskincare.vn` được phân loại ngoài phạm vi, trừ trường hợp hai bên xác nhận thuộc nguồn đơn đã bàn giao theo thỏa thuận.

---

## 14. Module chi phí và ngân sách

Đây là phần bổ sung quan trọng để FIT thấy được hiệu quả kinh doanh thực tế.

| Nhóm chi phí | Ví dụ |
|---|---|
| Hạ tầng | Domain, hosting, backup, CDN |
| Công nghệ | ChatGPT, API, công cụ AI, phần mềm |
| SEO | Công cụ từ khóa, nghiên cứu, tài nguyên |
| Nội dung | Hình ảnh, thiết kế, sản xuất thuê ngoài |
| Facebook | Quảng cáo và chiến dịch |
| Shopee | Ads, phí sàn, phí thanh toán |
| Khuyến mãi | Voucher, quà tặng, chiết khấu |
| Vận hành | Đóng gói, vận chuyển, đổi trả |
| Giá vốn | Giá nhập theo SKU khi FIT cung cấp |
| Phí dịch vụ | Phí cố định và phí 10% doanh thu |
| Khác | Khoản phát sinh đã được duyệt |

Mỗi khoản chi có số tiền, ngày, kênh, người đề xuất, người thanh toán, nhà cung cấp, chứng từ, ghi chú và trạng thái.

```text
Đề xuất chi phí
       ↓
FIT phê duyệt
       ↓
Đã cấp ngân sách
       ↓
Đã thanh toán
       ↓
Đối chiếu chứng từ
```

Dashboard phân biệt ngân sách dự kiến, đã duyệt và thực chi. Chi phí cố định cùng phí 10% được tự động tổng hợp từ module đối soát để tránh nhập trùng.

### Ngân sách khởi tạo tham khảo

| Khoản mục | Ngân sách/tháng |
|---|---:|
| Hạ tầng và phần mềm | 500.000–1.500.000đ |
| AI và công cụ SEO | 1.000.000–3.000.000đ |
| Quảng cáo thử nghiệm | 5.000.000–10.000.000đ |
| Phí triển khai 6 tháng đầu | 8.000.000đ |
| **Tổng trước phí 10% và chi phí biến đổi** | **14.500.000–22.500.000đ** |

Các khoản dự toán được hiển thị riêng và có thể chỉnh sửa theo phê duyệt thực tế. Không tự ghi thành khoản đã chi.

---

## 15. Công thức doanh thu và quyền lợi hợp tác

Thiết kế riêng module tài chính theo bản hợp đồng ba kênh đã thống nhất.

### Cấu hình hợp đồng

| Điều khoản | Giá trị |
|---|---|
| Thời hạn | 24 tháng |
| Phí triển khai | 8.000.000đ/tháng |
| Số kỳ triển khai | 6 |
| Tổng phí triển khai | 48.000.000đ |
| Phí doanh thu | 10% |
| Thời điểm tính | Từ thời điểm tiếp quản từng kênh |
| Kỳ đối soát doanh thu | Tháng dương lịch |
| Múi giờ | Việt Nam |
| Hạn thanh toán | Chậm nhất ngày 10 tháng kế tiếp theo hợp đồng |

Ngày bắt đầu hợp đồng và mốc bàn giao từng kênh phải được nhập từ xác nhận thực tế. Khi chưa có mốc, hệ thống thể hiện chưa đủ điều kiện tính phí, không tự lấy ngày cài đặt.

### Quy tắc tính phí

```text
Doanh thu tính phí
= Tổng giá bán theo bảng giá có hiệu lực khi đặt hàng
  × Số lượng sản phẩm khách giữ lại
  − Điều chỉnh hoàn trả hợp lệ

Phí theo doanh thu
= Doanh thu tính phí × 10%

Phí triển khai
= 8.000.000đ cho mỗi tháng dịch vụ từ kỳ 1 đến kỳ 6

Còn phải thanh toán
= Phí triển khai đến hạn
  + Phí theo doanh thu
  + Điều chỉnh đã xác nhận
  − Số tiền đã thanh toán
```

Phân biệt ba trường dữ liệu độc lập:

1. **Doanh thu hàng hóa thực tế** sau giảm giá và hoàn trả.
2. **Doanh thu làm căn cứ tính 10%** theo hợp đồng và bảng giá hai bên đã xác nhận.
3. **Tiền thực nhận** sau phí sàn, thanh toán và các khoản khấu trừ.

Không trừ giá vốn, phí quảng cáo, phí sàn hoặc voucher khỏi cơ sở tính 10% nếu hai bên chưa có giá chiến dịch được duyệt trước.

Tính theo giá bán tại thời điểm đặt đơn, giữ bản ghi giá lịch sử. Đơn đủ điều kiện phải giao thành công và được thanh toán. Đơn hoàn muộn điều chỉnh một lần theo mã gốc trong kỳ kế tiếp.

Phí cố định đi theo tháng dịch vụ. Phí doanh thu đi theo tháng dương lịch để xử lý đúng trường hợp bắt đầu hợp tác giữa tháng.

### Ví dụ kiểm thử bắt buộc

| Giao dịch | Doanh thu tính phí |
|---|---:|
| Website mới | 70.000.000đ |
| Shopee | 100.000.000đ |
| Facebook chốt riêng | 30.000.000đ |
| Website cũ ngoài phạm vi | 0đ |
| **Tổng tính phí** | **200.000.000đ** |
| **10% doanh thu** | **20.000.000đ** |
| **Phí cố định nếu trong 6 kỳ đầu** | **8.000.000đ** |
| **Tổng phí dịch vụ** | **28.000.000đ** |

Kiểm thử riêng đơn 500.000đ được giảm 50.000đ bằng voucher nhưng chưa có giá chiến dịch thay thế. Doanh thu hàng hóa sau giảm là 450.000đ, phí dịch vụ là 50.000đ.

### Đối soát hai bên

- Ngày 01–03 tạo bảng kê và đối chiếu nguồn đơn.
- Ngày 04–07 hai bên xác nhận hoặc đánh dấu mã đơn có chênh lệch.
- Chậm nhất ngày 10 ghi nhận thanh toán phần đã thống nhất theo hợp đồng.
- Cho phép tải bảng kê CSV và biên bản in.
- Bảng đối soát đã được hai bên xác nhận được khóa theo phiên bản.
- Chỉnh sửa sau khi khóa phải tạo khoản điều chỉnh mới có lý do và lịch sử.
- Không cho một người tự xác nhận thay cả hai bên.
- Hỗ trợ quyết toán sớm theo giá trị hạng mục đã nghiệm thu và các khoản còn thiếu trong hợp đồng.

---

## 16. Cấu trúc dữ liệu và API

### Các nhóm dữ liệu cần có

| Nhóm | Dữ liệu lưu trữ |
|---|---|
| Project | Cấu hình FIT, thời hạn, trạng thái |
| Members | Thành viên, vai trò, trạng thái kích hoạt |
| Channels | Kênh, tài khoản, thời điểm bàn giao |
| Milestones & Tasks | Kế hoạch, đầu việc, bằng chứng, nghiệm thu |
| Content | Bài SEO, Facebook, lịch và phê duyệt |
| Products & Prices | SKU, giá từng kỳ, giá chiến dịch |
| Orders & Items | Đơn hàng, sản phẩm, nguồn và trạng thái |
| Refunds | Khoản hoàn và mã tham chiếu |
| Expenses & Budgets | Dự toán, phê duyệt, chứng từ và thực chi |
| Settlements | Kỳ đối soát, bản chốt và xác nhận hai bên |
| Payments | Các khoản thực trả và công nợ |
| Sync & Audit Logs | Lịch sử đồng bộ và thay đổi dữ liệu |

API riêng tại `/wp-json/motohub-fit/v1/` cho dashboard, nghiệp vụ và kết nối WooCommerce. Tách quyền người dùng với quyền đồng bộ máy chủ.

Tất cả số tiền lưu theo đơn vị đồng, dùng số nguyên. Các bản ghi tài chính phải có người tạo, thời gian, nguồn dữ liệu và lịch sử điều chỉnh.

Bổ sung export CSV, bộ lọc theo kỳ, bản sao lưu dữ liệu và quy trình phục hồi. Các tệp chứng từ được lưu ở vùng riêng tư, kiểm tra quyền khi tải.

---

# PHẦN D — TIẾN ĐỘ TRIỂN KHAI KỸ THUẬT

## 17. Lộ trình thực thi dự kiến

Các mốc dưới đây được tính từ lúc bắt đầu thực thi. Đây là ước lượng công việc, chưa phải cam kết thời gian hoàn thành.

| Giai đoạn | Dự kiến | Luna Max thực hiện | Astra Medium kiểm duyệt |
|---|---|---|---|
| 0. Chuẩn bị | 2–4 giờ | Kiểm tra repo, môi trường, worktree, dữ liệu mẫu | Kiểm tra phạm vi và kiến trúc |
| 1. Khởi tạo | 4–8 giờ | WordPress Studio, WooCommerce, plugin và nền dashboard | Kiểm tra môi trường, quyền và cấu trúc |
| 2. Storefront | 1–2 ngày | Giao diện Premium, danh mục, sản phẩm | So sánh demo, responsive, accessibility |
| 3. Ecommerce | 1–2 ngày | Giỏ hàng, checkout, combo, đơn hàng và connector | Kiểm thử giao dịch và dữ liệu |
| 4. Dashboard | 1–2 ngày | Kế hoạch, công việc, lịch và phân quyền | Kiểm thử workflow hai tài khoản |
| 5. Tài chính | 1–2 ngày | Chi phí, doanh thu, import, đối soát | Kiểm tra công thức, hoàn đơn và trùng dữ liệu |
| 6. Tích hợp | 1 ngày | Tích hợp, sửa lỗi, chuẩn bị bản phát hành | Review độc lập trên SHA cuối |
| 7. Phát hành | Sau nghiệm thu | Agent chính phát hành riêng MotoHub | Kiểm tra live và bằng chứng |

Do bốn worker chạy song song, mục tiêu dự kiến cho toàn bộ bản V1 là khoảng **5–8 ngày làm việc**, tùy tài nguyên thực tế và khối lượng sửa sau kiểm duyệt.

### Ưu tiên để anh có bản local sớm

Trong đợt đầu, ưu tiên hoàn thành trước:

1. WordPress Studio FIT Haircare.
2. Giao diện Premium trang chủ.
3. Danh mục sản phẩm và biến thể.
4. Giỏ hàng và checkout thử.
5. Repository cùng mã nguồn có thể bàn giao.

Mục tiêu có bản storefront local đầu tiên để anh trải nghiệm trong 24–48 giờ nếu môi trường thuận lợi. Các phần MotoHub và tài chính tiếp tục phát triển song song.

---

## 18. Tiêu chí nghiệm thu của Astra Medium

### Website FITHaircare.vn

- Giao diện được đối chiếu với Premium Demo ở 320, 390, 768, 1024 và 1440px.
- Không tràn ngang, lỗi JavaScript, ảnh hỏng hoặc nút chức năng chết.
- Các hiệu ứng Hero, Gừng, Trầm và sản phẩm hoạt động đúng.
- Đủ 9 lựa chọn sản phẩm, đúng giá và dung tích theo dữ liệu đã xác nhận.
- Mua thử thành công bằng COD và chuyển khoản.
- Kiểm thử hết hàng, voucher, thay đổi số lượng, hủy và hoàn một phần.
- Không trừ tồn kho hai lần hoặc tạo đơn trùng.
- Nội dung không chứa đánh giá giả và cam kết công dụng chưa có tài liệu.
- Kiểm tra HTML, schema, canonical, sitemap và trải nghiệm mobile.
- Mục tiêu Lighthouse mobile từ 85 điểm performance trên bản build local và từ 90 điểm accessibility, dùng kết quả trung vị ba lần chạy. Báo rõ giới hạn môi trường local, không suy diễn thành Core Web Vitals thực tế.

### Dashboard MotoHub

- Khách chưa đăng nhập không xem được plan, demo, workspace, API và chứng từ.
- Hai tài khoản dự án chỉ truy cập đúng phạm vi FIT.
- Đăng nhập từ đường dẫn cũ quay về đúng nội dung mới.
- Chỉnh sửa từ một tài khoản được tài khoản bên kia nhìn thấy sau khi tải lại.
- Không mất dữ liệu khi đổi thiết bị hoặc trình duyệt.
- Kiểm tra nhập CSV trùng, tệp lỗi, sửa sai và hoàn tác.
- Kiểm tra dữ liệu theo mốc bàn giao, khách cũ, đơn sau bàn giao và hoàn trả.
- Xử lý đúng tháng 6, tháng 7 và tháng 24.
- Hai bên xác nhận riêng biệt và khóa kỳ thành công.
- Dashboard production không có đơn thử hoặc doanh thu giả.
- Không làm hỏng các trang MotoHub hiện tại.

### Điều kiện phát hành

Astra phải cung cấp kết luận độc lập theo từng phần:

| Hạng mục | Kết luận cần có |
|---|---|
| FIT Storefront | PASS |
| WooCommerce và Connector | PASS |
| MotoHub Dashboard | PASS |
| Finance và Settlement | PASS |
| Authentication và phân quyền | PASS |
| Integration và Regression | PASS |

Mọi lỗi nghiêm trọng liên quan dữ liệu, thanh toán, quyền riêng tư, sai lệch tài chính hoặc mất chức năng phải được sửa và kiểm tra lại. Không coi việc build thành công là đủ điều kiện phát hành.

---

## 19. Quy trình deploy và bàn giao

### FIT Haircare — Chỉ local

Bàn giao cho anh:

- Website WordPress Studio chạy được trên Mac.
- Repository Git độc lập và commit đã kiểm duyệt.
- Custom theme có mã nguồn và bản build.
- Hai plugin nghiệp vụ và đồng bộ.
- Bộ dữ liệu sản phẩm và script khởi tạo.
- Gói export website để di chuyển môi trường theo [quy trình WordPress Studio](https://wordpress.studio/docs/import-export/).
- Hướng dẫn chuyển sang MySQL/MariaDB, thay URL, SSL, cấu hình email và thanh toán.
- Checklist phát hành và rollback.

Không tự push repository FIT, trỏ DNS, triển khai VPS hoặc đổi cấu hình `fitskincare.vn`. Anh chủ động thực hiện bước phát hành sau.

### MotoHub — Phát hành live khi đạt kiểm duyệt

1. Tạo worktree tích hợp từ `origin/main` mới nhất, đưa riêng mã nguồn FIT đã có vào và giữ nguyên các thay đổi chưa commit của checkout khác.
2. Kiểm tra lại GitHub, mã local, phiên bản đang chạy và cấu hình nginx tại thời điểm triển khai.
3. Sao lưu plugin, database, cấu hình nginx, trang FIT cũ và các tài nguyên đang dùng.
4. Cài đặt plugin và migration theo phiên bản, không xóa dữ liệu hiện có.
5. Tạo hai tài khoản khóa `fit-owner` và `fit-partner`.
6. Kiểm tra quyền truy cập trong staging.
7. Chuyển nhóm đường dẫn `/fithaircare/` và đóng đường dẫn truy cập công khai cũ.
8. Kiểm tra nginx trước khi reload.
9. Xác nhận hash, đăng nhập, quyền, API, dashboard và link cũ trên production.
10. Bàn giao mã kích hoạt riêng cho anh, không gửi thư tới đối tác.

Nếu phát sinh lỗi, khôi phục phiên bản đã sao lưu. Trong trường hợp lỗi phân quyền, giữ các đường dẫn FIT ở trạng thái yêu cầu đăng nhập hoặc tạm đóng cho đến khi khôi phục an toàn, tránh mở lại nội dung riêng tư ra công khai.

---

## 20. Những phần em đề xuất bổ sung cho anh

| Hạng mục | Lý do | Thời điểm |
|---|---|---|
| **Phụ lục quyền sử dụng FITHaircare.vn** | Domain mới do anh mua, cần thống nhất quyền quản trị, gia hạn và bàn giao | Trước khi website thật mở bán |
| **Biên bản tiếp quản từng kênh** | Xác định chính xác thời điểm hưởng 10% | Trước khi ghi nhận doanh thu thật |
| **Lịch sử bảng giá** | Bảo vệ số liệu khi sản phẩm thay đổi giá hoặc khuyến mãi | V1 |
| **Đối soát hai chữ ký điện tử nội bộ** | Hai bên xác nhận độc lập, lưu dấu thời gian và phiên bản | V1, chỉ là xác nhận nghiệp vụ nội bộ |
| **Dashboard lợi nhuận đóng góp** | Đánh giá hiệu quả sau giá vốn và các chi phí biến đổi | Khi FIT cung cấp giá vốn |
| **Cảnh báo tồn kho** | Tránh quảng cáo sản phẩm hết hàng | Sau khi có dữ liệu kho thật |
| **CRM mua lại** | Khai thác chu kỳ tiêu hao sản phẩm | Tháng 3–4 |
| **FIT Hair Quiz** | Gợi ý dòng sản phẩm và combo phù hợp | Tháng 2–3 |
| **Tích hợp AI Workspace với dữ liệu thật** | Hiển thị công việc đã giao và kết quả thực tế | Giai đoạn 2, sau khi xác minh quyền |
| **Đồng bộ GA4 và Search Console** | Đo traffic và nguồn đơn tự động | Sau khi website chính thức hoạt động |
| **Lồng giọng nữ cho video FIT** | Hoàn thiện yêu cầu video đang dang dở và bổ sung vào plan riêng tư | Sau khi dashboard ổn định |

Phòng AI 3D tiếp tục được ghi rõ là mô phỏng trong V1. Không trình bày trạng thái agent hoặc doanh thu giả như dữ liệu vận hành thật.

### Kết quả cuối cùng cần bàn giao

- **Một website FITHaircare.vn hoàn chỉnh trên local** theo giao diện Premium, có khả năng bán hàng và sẵn sàng để anh tự triển khai.
- **Một cổng quản trị riêng tại `motohub.vn/fithaircare/`** đã đưa lên live, có đăng nhập, phân quyền và cơ sở dữ liệu dùng chung.
- **Một hệ thống đối soát tài chính 24 tháng** theo đúng phương án 8 triệu đồng/tháng trong 6 tháng đầu cộng 10% doanh thu từ thời điểm tiếp quản.
- **Một bộ hồ sơ kiểm duyệt độc lập của GPT-6.3 Astra Medium** đối với toàn bộ phần việc GPT-6 Luna Max thực hiện.
- Website cũ FITSkincare.vn được giữ nguyên để anh chủ động quyết định thời điểm redirect.

Hiện phiên đang ở chế độ lập kế hoạch. Em đã kiểm tra môi trường, repository, đường triển khai và cấu hình model, chưa tạo website, tài khoản, worker hay thay đổi production.
