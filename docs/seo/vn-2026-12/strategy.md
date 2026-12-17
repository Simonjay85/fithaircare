# FIT Haircare — Hướng dẫn vận hành 120 bài SEO mới trong 4 tháng

> Phạm vi: chỉ FITHaircare.vn. Guide này là tài liệu vận hành nội dung, không thay
> [PLAN.md](../../../PLAN.md), [kế hoạch gốc](../../../docs/PLAN-original.md) hay bất kỳ
> quyết định mở bán/hợp tác nào. Mọi số liệu hiệu quả đều lấy từ hệ thống đo thật sau
> khi có dữ liệu; guide không đặt hứa hẹn traffic, thứ hạng hay doanh thu.

## 1. Mục tiêu sản lượng — đếm đúng trước khi viết

Mục tiêu của đợt này: **120 bài SEO mới được xuất bản** trong 4 tháng.

| Tháng | Tuần | Việc chính | Bài mới publish | Lũy kế publish |
|---|---|---|---:|---:|
| 1 | 1–4 | Setup kỹ thuật, đóng khoảng trống SEO, chuẩn bị 15 briefs | 0 | 0 |
| 2 | 5–8 | Publish đợt 1 | 30 | 30 |
| 3 | 9–12 | Publish đợt 2 | 40 | 70 |
| 4 | 13–16 | Publish đợt 3 + báo cáo tổng kết | 50 | 120 |

Quy tắc đếm, áp dụng thống nhất cho cả 4 tháng:

- Chỉ tính `post` ở trạng thái **publish lần đầu** trong kỳ, mỗi slug tính một lần.
- 15 briefs ở Tháng 1 là **hàng chờ**, không tính vào sản lượng.
- 3 bài mẫu hiện có (`_fit_preview_only`, đã có trên website) là bài học mẫu về
  cấu trúc, **không tính** vào 120 và không publish nguyên văn làm bài mới.
- Cập nhật một bài cũ không tính là bài mới; ghi riêng ở cột "cập nhật".
- Page, trang sản phẩm và trang category không tính vào 120.
- Trong các tuần 5–16, **trần tối đa 3 bài/ngày**. Đây là trần an toàn, không phải
  hạn mức phải đạt mỗi ngày. Thiếu bài qua đủ cổng duyệt thì dừng, không hạ chuẩn
  để kịp số.
- Nhịp sản xuất tham chiếu: Tháng 2 khoảng 7–8 bài/tuần, Tháng 3 khoảng 10 bài/tuần,
  Tháng 4 khoảng 12–13 bài/tuần. Luôn giữ một hàng chờ brief đã duyệt trước 2 tuần
  sản xuất để không bị dồn vào trần 3 bài/ngày.

Ngày bắt đầu tính bằng tuần tương đối từ ngày hai bên xác nhận khởi động đợt nội
dung. Chưa chốt ngày dương lịch trong guide này.

## 2. Nguyên tắc xuyên suốt

1. **Đúng nhãn trước, hay chữ sau.** Giá, dung tích, cách dùng, thành phần lấy từ
   WooCommerce và nhãn chai đang bán. Chưa đối chiếu được thì không viết như khẳng định.
2. **Một bài, một ý định tìm kiếm.** Không viết hai bài tranh cùng một câu hỏi.
3. **Không cam kết điều trị.** Không khẳng định sản phẩm trị rụng tóc, trị gàu,
   mọc tóc hay hiệu quả y tế khi chưa có bằng chứng và chữ ký duyệt ở mục 6.
4. **Link phải giúp người đọc quyết định.** Mỗi link nội bộ trả lời "vì sao ở đây",
   không nhồi link mua hàng vào mọi đoạn.
5. **Publish là cổng cuối, không phải bước đầu.** Bài chỉ lên sóng khi đủ điều kiện
   ở mục 7.

## 3. Kiến trúc nội dung

### 3.1 Cây thư mục

```text
fithaircare.vn
├── /cua-hang/                      Cửa hàng (WooCommerce shop)
├── /san-pham/                      5 nhóm sản phẩm, 9 lựa chọn bán hàng
│   ├── active-shampoo/             2 biến thể Gừng / Trầm
│   ├── active-conditioner/         2 biến thể Gừng / Trầm
│   ├── keep-thick/
│   ├── duo/                        2 biến thể Gừng / Trầm
│   └── trio/                       2 biến thể Gừng / Trầm
├── /so-sanh/          ← pillar    Gừng hay Trầm?
├── /chon-san-pham/    ← pillar    Chọn sản phẩm / bộ phù hợp
├── /thanh-phan/       ← pillar    Thành phần và cách đọc nhãn
├── /kien-thuc/        ← posts page (trang danh sách bài viết)
│   ├── Chăm sóc tóc        (slug: cham-soc-toc)
│   ├── Chăm sóc da đầu     (slug: cham-soc-da-dau)
│   ├── Hướng dẫn           (slug: huong-dan)
│   └── So sánh             (slug: so-sanh)
├── /ve-fit/
└── /lien-he/
```

Danh mục bài viết chỉ có 4 nhóm trên — không tạo thêm category mới giữa đợt nếu
chưa rà soát lại toàn bộ 120 bài. Product category (Dầu gội, Dầu xả, Serum, Combo)
là taxonomy của WooCommerce, tách bạch với category bài viết.

### 3.2 Sản phẩm được phép nhắc trong bài

Chỉ nhắc các sản phẩm trong catalog hiện hành. Mọi giá trong bài phải đối chiếu
lại trên WooCommerce tại thời điểm publish; bảng dưới đây là giá niêm yết ban đầu
để nhận diện SKU, không thay giá đang hiển thị trong giỏ.

| Nhóm | Sản phẩm | SKU | Giá niêm yết ban đầu |
|---|---|---|---:|
| Dầu gội | Active Shampoo 250 ml — Gừng / Trầm | FIT-SH-GIN-250 / FIT-SH-OUD-250 | 535.000đ |
| Dầu xả | Active Conditioner 250 ml — Gừng / Trầm | FIT-CO-GIN-250 / FIT-CO-OUD-250 | 625.000đ |
| Serum | Keep-Thick 250 ml | FIT-KT-250 | 1.500.000đ |
| Bộ đôi | Gội + xả cùng dòng | FIT-DUO-GIN / FIT-DUO-OUD | 1.100.000đ (lẻ 1.160.000đ) |
| Bộ ba | Gội + xả + serum | FIT-TRIO-GIN / FIT-TRIO-OUD | 2.400.000đ (lẻ 2.660.000đ) |

Lưu ý vận hành:

- Biến thể chỉ khác nhau ở dòng hương Gừng (`ginger`) / Trầm (`oudwood`). Không
  suy diễn hai dòng khác công dụng nếu nhãn chưa ghi vậy.
- Bộ đôi/bộ ba trừ tồn kho theo thành phần. Bài có kêu gọi mua bộ phải kiểm tra
  tồn kho thành phần, không chỉ trạng thái của biến thể bộ.
- Thành phần được trang `/thanh-phan/` giới thiệu cho Active Shampoo Ginger gồm
  gừng, caffeine, panthenol (vitamin B5) và chiết xuất rễ maca. Khi viết cho từng
  chai cụ thể, luôn đối chiếu danh sách thành phần **trên đúng chai đó**; không
  mặc định mọi SKU có cùng danh sách.

### 3.3 Pillar và liên kết nội bộ hữu ích

Bốn trang giữ vai trò trụ (pillar). Bài viết là cluster vệ tinh, không thay pillar.

| Pillar | Câu hỏi nó trả lời | Bài vệ tinh điển hình |
|---|---|---|
| `/so-sanh/` | Gừng hay Trầm, khác nhau ở đâu? | So sánh hương, dung tích; một chai hay cả bộ |
| `/chon-san-pham/` | Tôi nên bắt đầu bằng chai nào, bộ nào? | Bộ đôi vs bộ ba; so giá lẻ/giá bộ; chọn theo thói quen |
| `/thanh-phan/` | Thành phần trên nhãn nghĩa là gì? | Panthenol, caffeine, cách đọc INCI |
| `/kien-thuc/` + 4 category | Cách chăm sóc tóc/da đầu hằng ngày? | Từng bước gội xả, gỡ rối, sau tập thể thao, bảo quản |

Luật liên kết:

- Mỗi bài mới có **một link chính về đúng pillar** của nó, đặt ở vị trí người đọc
  cần bước quyết định tiếp theo (không dồn hết xuống cuối bài).
- Thêm 1–3 link ngang tới bài **đã live** cùng câu hỏi/chặng quyết định, khi ngữ
  cảnh thực sự nối được. Không link tới brief, nháp hay URL chưa publish.
- Khi một đợt bài mới lên sóng, bổ sung ngược link từ pillar và trang category
  xuống bài mới bằng một câu dẫn có nghĩa. Pillar không cập nhật thì cluster là ngõ cụt.
- Anchor viết thành câu hỏi/cụm tự nhiên của người đọc ("xem bảng so sánh Gừng và
  Trầm"), tránh lặp nguyên một mẫu anchor cho hàng chục bài.
- Link mua hàng chỉ xuất hiện khi bài đã giúp người đọc đủ cơ sở chọn: hướng về
  trang so sánh/chọn sản phẩm hoặc đúng trang sản phẩm. Không gắn link giỏ/checkout
  vào bài kiến thức.
- Trước khi publish, rà toàn bộ link nội bộ của bài: không 404, không trỏ về
  staging path, không dùng URL có tham số biến thể nếu trang sản phẩm tự chọn được dòng.

## 4. Nghiên cứu từ khóa từ dữ liệu thô trong repo

Nguồn ngày 17/12/2026 gồm 17 file Wriai, bảng đối chiếu 27 dòng Google Keyword Planner và 697 từ khóa sau lọc. Xem [phương pháp và giới hạn](README.md).

Cách dùng đúng:

1. Chỉ dùng file làm **danh sách ứng viên và tín hiệu hình dạng câu hỏi**. Phần lớn
   truy vấn là informational; cụm transactional/commercial rất ít. Không coi cột
   số tìm kiếm hay điểm cơ hội trong file là dự báo traffic cho FIT.
2. Gom ứng viên theo ý định trước, theo từ khóa sau: hướng dẫn sử dụng, so sánh,
   chọn mua/bộ, thành phần, tình huống tóc–da đầu.
3. Viết lại mỗi ứng viên thành câu hỏi người Việt thực sự gõ và chỉ giữ lại câu hỏi
   mà một bài FIT trả lời được bằng nhãn, catalog và nguồn chuyên môn.
4. Loại ngay: truy vấn mang thương hiệu đối thủ theo hướng đánh tráo (bài của FIT
   không được giả vờ là đánh giá của đối thủ), truy vấn hứa điều trị, truy vấn
   volume bằng 0 lặp lại, và ý định đã có pillar/trang sản phẩm đáp tốt hơn.
5. Trước khi brief từng đợt, kiểm tra lại file mới nhất nếu đã xuất lại; không dùng
   số liệu trong file ở Tháng 12/2026 như số liệu hứa hẹn cho cả 4 tháng.

Mỗi bài chỉ có **một ý định chính**. Nếu hai ứng viên cùng trả lời một câu hỏi,
gộp thành một bài hoặc để một trong hai làm link ngang — không viết trùng.

## 5. Hàng chờ 15 briefs và mẫu brief bắt buộc

Tháng 1 hoàn thiện 15 đề cương A001–A015 trong [lịch](calendar.csv). Phụ lục A là danh sách nháp cũ để tái sử dụng nếu khớp ý định. Không cộng hai lần.

Từ Tháng 2, brief được sản xuất cuốn chiếu: mỗi bài chuẩn bị publish phải có brief
đã duyệt trước từ 2 tuần. Tổng số brief qua đợt phải đủ cho 120 bài, cộng thêm
brief dự phòng thay thế cho đề tài bị chặn ở cổng chuyên gia.

Một brief chỉ được coi là "sẵn sàng viết" khi đủ các trường:

| Trường | Nội dung bắt buộc |
|---|---|
| Câu hỏi chính | Một câu hỏi duy nhất và ý định tìm kiếm (hướng dẫn / so sánh / chọn mua / thành phần) |
| Category + pillar | Đúng 1 category bài viết và 1 pillar đích |
| SKU liên quan | SKU cụ thể, hoặc ghi rõ "không gắn SKU" nếu là kiến thức chung |
| Nguồn cấp 1 | Nhãn/bao bì hoặc trang sản phẩm WooCommerce cho mọi khẳng định về cách dùng, dung tích, giá |
| Nguồn chuyên môn | Nguồn độc lập cho kiến thức thành phần/tình huống; ghi rõ phần nào chỉ là thông tin chung |
| Câu phải trả lời | 3–7 câu hỏi con, gồm cả điều kiện loại trừ ("khi nào không dùng cách này") |
| Cổng duyệt | G0 / G1 / G2 theo mục 6 và người ký |
| Link dự kiến | Pillar đích + bài đã live dự kiến nối; không link tới bài chưa viết |
| Điều cấm nói | Liệt kê câu khẳng định không được viết trong bài này |
| Hành động tiếp theo | Chọn dòng, mở trang so sánh/chọn sản phẩm, hoặc đọc nhãn — tương ứng mức sẵn sàng của người đọc |

Cấu trúc bài học từ 3 bài mẫu: mở đầu trả lời trực tiếp câu hỏi, các mục H2 theo
thứ tự thao tác/quyết định, lưu ý đọc nhãn, đoạn chuyển sang pillar liên quan.
Ba bài mẫu ngắn và ở dạng `_fit_preview_only` — lấy khung trình bày, không lấy
thiếu sót của chúng làm chuẩn (bài thật phải đầy đủ nguồn, cổng duyệt và SEO on-page).

Độ dài không đặt theo số chữ cứng. Bài đủ dài khi trả lời hết các câu phải trả lời
trong brief mà không lặp ý; bài hướng dẫn thao tác ngắn gọn được ưu tiên hơn bài
dài lan man. Slug lấy từ câu hỏi chính, viết không dấu, ổn định sau publish; đổi
slug của bài đã live là quyết định riêng có redirect, không tự đổi hàng loạt.

## 6. An toàn nội dung và cổng chuyên gia

Nội dung chăm sóc tóc–da đầu chạm tới sức khỏe ở ranh giới cosmetic. Chia cổng
duyệt theo mức rủi ro, ghi cổng trong brief và không tự hạ cổng khi soạn:

| Cổng | Phạm vi | Ai ký trước publish | Ví dụ trong 15 briefs đợt đầu |
|---|---|---|---|
| G0 — Thao tác thường | Cách dùng theo nhãn, bảo quản, kiểm tra đơn, thói quen hằng ngày | FIT duyệt thông tin sản phẩm | Dùng dầu gội/xả từng bước; bảo quản vòi bơm khi đi xa; kiểm tra đơn khi nhận kiện |
| G1 — Thành phần/công dụng | Vai trò thành phần, khác biệt vùng dùng, giới hạn bằng chứng | FIT duyệt đối chiếu nhãn; nêu rõ không suy diễn hiệu quả toàn sản phẩm | Panthenol là gì; serum da đầu vs dầu dưỡng ngọn; dầu xả dùng chân tóc hay ngọn |
| G2 — Chạm y tế | Rụng tóc, gàu bệnh lý, kích ứng, mọc tóc, tình trạng da đầu kéo dài | FIT **và** chuyên gia ký; thiếu một trong hai thì không publish | Da đầu nhanh bết/ngọn khô; caffeine và giới hạn bằng chứng của sản phẩm gội xả |

Quy tắc cứng ở mọi cổng:

- Không viết "trị", "chữa", "kích thích mọc tóc", "ngăn rụng tóc" như kết quả sản
  phẩm hứa hẹn. Nếu đề tài buộc phải nhắc, viết thành phần/trạng thái bằng chứng
  và giới hạn, không kết luận thay người dùng.
- Không bịa đánh giá khách hàng, chứng nhận, kiểm nghiệm hay số liệu nghiên cứu.
  Chỉ dùng đánh giá thật đã được xác nhận; không có thì bỏ khối đánh giá.
- Nguồn cho cách dùng sản phẩm là nhãn chai luôn thắng bài viết cũ hay trí nhớ.
  Nguồn thành phần phải độc lập với trang bán hàng; ghi nguồn trong brief, trích
  dẫn thận trọng, không cắt con số khỏi điều kiện của nó.
- Bài chạm tình trạng cơ thể (đỏ, ngứa, rụng nhiều, vết thương...) phải có đoạn
  khuyên dừng và tìm tư vấn chuyên môn khi dấu hiệu kéo dài/bất thường, và không
  chẩn đoán cho người đọc.
- Giá và cách tính bộ lấy từ WooCommerce hiện tại. Ví dụ tính tiền phải nêu rõ
  "giá tại thời điểm bài viết" và dẫn người đọc kiểm tra giá trong giỏ.
- Không sao chép 13 bài cũ của website khác vào đợt này; kiến thức chung phải viết
  lại và gắn với sản phẩm/quy trình FIT hiện hành.

Khi một brief bị chặn ở G2, thay bằng đề tài G0/G1 đã chuẩn bị sẵn trong hàng chờ
thay vì viết nhẹm câu chữ để lách cổng.

## 7. Quy trình Muse / Astra / FIT

Ba bên, phân vai rõ; không bên nào tự kiêm cả soạn, duyệt chuyên môn và biên tập
độc lập cho cùng một bài.

| Bên | Việc | Không làm |
|---|---|---|
| **Muse** (Muse Ember 1.1) | Nghiên cứu ứng viên từ khóa, lập brief, soạn bài, đặt link nội bộ dự kiến, tự kiểm on-page (title, meta, heading, slug, ảnh/alt) và lập hồ sơ bài | Không tự quyết claim công dụng; không publish khi thiếu chữ ký G1/G2; không sửa code/theme trong lượt nội dung nếu chưa được giao riêng |
| **Astra** | Kiểm duyệt độc lập từng bài: trùng ý định, tính chính xác giá/SKU đối chiếu WooCommerce, nguồn, link, canonical/schema dự kiến; trả PASS/FAIL theo URL kèm lỗi cụ thể | Không tự sửa bài mình đang duyệt; kết luận FAIL phải quay lại Muse/FIT sửa rồi kiểm lại |
| **FIT** | Duyệt nhãn, giá, công dụng được phép nói; ký G0/G1 và đồng ký G2 cùng chuyên gia; quyết định mở bán và mở index | Không duyệt một bài Astra đang FAIL về dữ liệu thật cho tới khi kiểm lại đạt |

Luồng một bài:

```text
Ứng viên từ khóa → Kiểm tra trùng ý định với pillar/bài đã live
  → Brief đủ trường (mục 5) → Muse soạn nháp
  → FIT kiểm nhãn/giá/claim (+ chuyên gia nếu G2)
  → Astra kiểm độc lập → Sửa → Astra kiểm lại khi FAIL
  → Publish đúng môi trường đã được duyệt → Gắn link ngược từ pillar/category
  → Theo dõi ở mục 9 → Cập nhật khi nhãn/giá thay đổi (ghi "cập nhật", không tính bài mới)
```

Trạng thái quản lý từng bài chỉ dùng: `Nghiên cứu`, `Brief sẵn sàng`, `Đang soạn`,
`Chờ FIT`, `Chờ chuyên gia`, `Chờ Astra`, `Cần sửa`, `Đạt — chờ publish`,
`Đã publish`, `Bị chặn` (kèm lý do). Một bài ở `Chờ FIT/chuyên gia/Astra` không
được tính là sẵn sàng lấp chỗ trong lịch 3 bài/ngày.

Website đã chuyển sang production. Các kết quả từ bản xem thử trước đó cần đo lại trên URL công khai. Đợt này không đổi cấu hình index hoặc tự đăng bài.

## 8. Setup Tháng 1 và cổng kỹ thuật trước khi publish hàng loạt

Tháng 1 không publish không có nghĩa là tháng nghỉ. Thứ tự bắt buộc:

1. **Chốt khung sitemap nội dung.** Pillar `/so-sanh/`, `/chon-san-pham/`,
   `/thanh-phan/`, posts page `/kien-thuc/` và 4 category ở mục 3 có nội dung đủ
   để neo link. Trang chính sách còn ở bản nháp chờ FIT xác nhận thì giữ nháp;
   không biến nội dung "chờ xác nhận" thành bài đã duyệt.
2. **Đóng các khoảng trống đã ghi nhận trên preview** (chi tiết ở
   [live-gaps.md](../live-gaps.md)) theo thứ tự: canonical cho `/cua-hang/` và
   `/kien-thuc/` trước, sau đó meta description riêng cho từng loại trang, rồi
   JSON-LD đúng loại (Product cho sản phẩm, Article/BlogPosting cho bài viết,
   Organization/WebSite cho trang chủ, CollectionPage/Blog cho shop và journal,
   BreadcrumbList ở nơi có breadcrumb). Mỗi loại thẻ chỉ giữ một nguồn phát
   (theme, Rank Math hay WooCommerce) — sửa tại một chỗ, không sửa chồng hai chỗ.
3. **Nghiệm thu bằng snapshot HTML offline.** Lưu HTML từng URL, lập manifest
   (canonical kỳ vọng, `indexable`, `schema_types` bắt buộc) và chạy
   `python3 tools/qa-seo.py --html-dir <thư mục> --manifest <manifest>`; đạt khi
   mã thoát `0`. Bộ kiểm tra này chỉ kết luận về title, meta description, canonical,
   JSON-LD, chỉ thị index trong meta và viewport của file đã lưu. Nó **không**
   chứng minh `robots.txt`, sitemap, redirect, header `X-Robots-Tag`, khả năng
   crawl hay việc Google đã lập chỉ mục — các mục đó kiểm chứng riêng khi có quyền.
4. **Kiểm tra hiển thị thật trước khi nhân bài.** Trang chủ, sản phẩm, bài viết,
   danh mục, giỏ/checkout ở các khung 320×740, 390×844, 768×1024, 1024×768,
   1365×900, 1440×900; thao tác được menu/tìm kiếm/giỏ/form, không tràn ngang,
   tôn trọng giảm chuyển động. Lighthouse local nếu dùng, chạy 3 lượt cùng cấu
   hình và báo trung vị kèm phiên bản/môi trường; điểm local không gọi là
   Core Web Vitals thực địa. Chưa chạy thì ghi "chưa đo", không ghi điểm ước tính.
5. **Dựng bảng theo dõi sản lượng** với các định nghĩa ở mục 9 trước bài đầu tiên.
   Chuẩn bị Search Console/GA4 để sẵn sàng sau launch; ở local không gửi dữ liệu thật.
6. **Hoàn thiện 15 briefs đợt đầu** đủ trường ở mục 5, đã gán G0/G1/G2. Bài G2
   chưa có chuyên gia ký thì giữ trạng thái `Bị chặn`, không đưa vào lịch publish
   Tháng 2 như bài chắc chắn.

Cổng vào Tháng 2: khung pillar neo được link, canonical/meta/schema của các URL
mẫu đạt bằng chứng snapshot, hàng chờ có brief đã duyệt, bảng đếm đã khóa định
nghĩa. Thiếu cổng nào, publish đợt đó thu hẹp theo số bài đủ điều kiện và báo
thiếu hụt — không bù bằng bài chưa qua cổng.

Nhịp Tháng 2–4:

- **Tháng 2 (30 bài):** Ưu tiên dựng cluster quanh pillar bằng 15 briefs đợt đầu
  cộng đợt brief thứ hai soạn cuốn chiếu. Phủ đều 4 category, không dồn một
  category một tuần khiến pillar/category trang trống link về.
- **Tháng 3 (40 bài):** Mở rộng theo cụm đã live và câu hỏi Search Console bắt đầu
  chỉ ra (chỉ khi đã mở index và có dữ liệu); xử lý trùng ý định ngay khi thấy hai
  URL cùng tranh một truy vấn.
- **Tháng 4 (50 bài):** Hoàn thiện 120, rà link ngược pillar/category toàn đợt,
  cập nhật bài cũ chỉ ghi "cập nhật" và chốt báo cáo 4 tháng theo mục 9.

Rà soát cuối mỗi tháng: đối chiếu số đã publish với mục tiêu tháng, hàng chờ
brief, bài bị chặn theo cổng, và các URL đã publish nhưng chưa có link từ pillar.
Thiếu số tuyệt đối không bù vượt trần 3 bài/ngày; ghi nợ sản lượng và lên lại
lịch tháng sau trong trần cho phép.

## 9. Theo dõi: định nghĩa số liệu và cách đọc

Bảng theo dõi gồm tối thiểu: mã bài, tháng/tuần, category, pillar đích, SKU liên
quan, cổng G0/G1/G2, trạng thái (mục 7), URL, ngày publish lần đầu, ngày cập nhật
cuối, kết quả QA snapshot, và các cột Search Console từ khi có dữ liệu thật.
Mỗi cột số chỉ đọc theo định nghĩa sau; chưa có nguồn thì ghi "Chưa có dữ liệu".

| Chỉ số | Định nghĩa dùng chung | Không dùng để |
|---|---|---|
| Bài mới đã publish | `post` publish lần đầu trong kỳ, tính một lần theo slug (mục 1) | Tính brief, bài mẫu, lần cập nhật |
| Brief sẵn sàng | Brief đủ trường mục 5 **và** đã ký cổng tương ứng | Đếm brief mới liệt kê ý tưởng |
| Bài đạt QA | Snapshot + manifest chạy `qa-seo.py` mã thoát `0`; responsive xem trực tiếp | Suy ra đã được Google index |
| Bài live-indexable | Bài đã publish **và** nằm trên môi trường đã mở index hợp lệ (sau cổng launch) | Tính ở giai đoạn preview `noindex` |
| Impressions / Clicks / CTR / Vị trí TB | Số liệu Search Console gán cho URL/tiền tố truy vấn trong kỳ so sánh cố định (khuyến nghị 28 ngày), ghi rõ có hay không dữ liệu | Hứa hẹn thứ hạng; quy kết doanh thu cho một bài đơn lẻ |
| Đơn có tín hiệu từ nội dung | Đơn hoàn tất đã thanh toán có phiên/UTM truy vết về nội dung, đối chiếu với module doanh thu; ghi kênh chốt riêng để tránh tính trùng | Thay định nghĩa doanh thu tính phí 10% hay dùng làm căn cứ đối soát |
| Bài cần cập nhật | Bài live nhưng nhãn/giá/SKU thay đổi, link pillar thiếu, hoặc hai URL tranh cùng truy vấn | Cộng dồn thành "bài mới" trong sản lượng |

Nhịp đọc:

- **Hằng tuần:** đếm publish, hàng chờ theo cổng, bài `Cần sửa/Bị chặn`, link pillar còn thiếu.
- **Mỗi 28 ngày (khi đã có Search Console):** impressions/clicks/CTR/vị trí theo
  URL và theo cụm pillar; chọn chủ đề tiếp theo từ truy vấn thật + hàng chờ nhãn,
  không chọn chỉ vì một bài lên/xuống ngắn hạn.
- **Cuối Tháng 4:** báo cáo 4 tháng gồm sản lượng đã publish, bao phủ pillar/category,
  QA đã đạt theo bằng chứng, dữ liệu Search Console nếu có, và danh sách bài cần
  cập nhật/gộp trùng. Không có dữ liệu thì báo cáo ghi rõ, không điền số minh họa.

Regression cần xử lý ngay khi phát hiện: giá/SKU trong bài lệch WooCommerce, link
nội bộ chết, canonical của shop/journal hồi quy, hai bài cùng ý định, bài G2 live
thiếu chữ ký. Sửa xong kiểm lại theo mục 8 rồi mới đóng trạng thái.

## Phụ lục A — 15 đề cương cũ để đối chiếu

Nguồn: danh sách brief hiện có trong repo. Cổng G2 ghi đúng hai đề tài đã được
đánh dấu cần chuyên gia duyệt; các cổng còn lại là phân loại vận hành theo mục 6.

| # | Category | Tiêu đề brief | Cổng |
|---:|---|---|---|
| 1 | So sánh (`so-sanh`) | Dầu gội FIT Ginger và Oudwood khác nhau ở đâu? | G1 |
| 2 | Hướng dẫn (`huong-dan`) | Cách dùng dầu gội và dầu xả FIT theo từng bước | G0 |
| 3 | Hướng dẫn (`huong-dan`) | Một chai dầu gội 250 ml dùng được bao lâu? | G0 |
| 4 | Chăm sóc tóc (`cham-soc-toc`) | Lựa chọn bộ đôi và bộ ba theo thói quen chăm sóc tóc | G0 |
| 5 | Chăm sóc da đầu (`cham-soc-da-dau`) | Serum da đầu và dầu dưỡng ngọn tóc có gì khác nhau? | G1 |
| 6 | Chăm sóc tóc (`cham-soc-toc`) | Cách gỡ tóc rối sau khi gội | G0 |
| 7 | Hướng dẫn (`huong-dan`) | Đọc bảng thành phần trên chai dầu gội FIT | G1 |
| 8 | Chăm sóc da đầu (`cham-soc-da-dau`) | Da đầu nhanh bết nhưng ngọn tóc khô | G2 |
| 9 | Chăm sóc tóc (`cham-soc-toc`) | Gội đầu sau khi tập thể thao | G0 |
| 10 | Hướng dẫn (`huong-dan`) | Bảo quản chai dầu gội có vòi bơm khi đi xa | G0 |
| 11 | Chăm sóc da đầu (`cham-soc-da-dau`) | Dầu gội ít bọt có làm sạch được không? | G1 |
| 12 | Chăm sóc tóc (`cham-soc-toc`) | Panthenol trong sản phẩm chăm sóc tóc là gì? | G1 |
| 13 | Chăm sóc da đầu (`cham-soc-da-dau`) | Caffeine trong dầu gội và những điều cần đọc kỹ | G2 |
| 14 | Hướng dẫn (`huong-dan`) | Dùng dầu xả ở chân tóc hay ngọn tóc? | G1 |
| 15 | Hướng dẫn (`huong-dan`) | Kiểm tra đơn hàng FIT khi nhận kiện | G0 |

## Phụ lục B — 3 bài mẫu hiện có (học khung, không tính sản lượng)

| Bài mẫu | Category | Khung đáng học |
|---|---|---|
| Gừng hay Trầm cho lần gội đầu ngày? | So sánh | Mở đầu bằng lựa chọn mùi hương; kết bằng link tới `/so-sanh/` |
| Có gì trong bộ ba FIT Haircare? | Hướng dẫn | Tách bước gội/xả và bước serum; nhắc đọc nhãn; link `/chon-san-pham/` |
| Cách so sánh giá mua lẻ và giá bộ FIT | Hướng dẫn | Phép tính minh họa đúng số học (lẻ/hai chai, lẻ/ba chai) kèm lời nhắc kiểm tra giá trong giỏ; link `/cua-hang/` |

Cả ba bài đều đánh dấu xem-thử-chỉ-staging và chưa qua cổng G1/G2 hay QA ở mục 8
như một bài production. Bài mới phải bổ sung nguồn, cổng duyệt, meta/canonical/schema
và link ngược từ pillar trước khi publish.

## Phụ lục C — Tài liệu gốc để đối chiếu khi làm bài

- Catalog và giá/SKU: plugin `fit-commerce`, hàm danh mục trong
  `wp-content/plugins/fit-commerce/includes/catalog.php`.
- 15 briefs đợt đầu: `tools/editorial.php`. Ba bài mẫu: `tools/sample-content.php`.
- Trang trụ và category được dựng bởi `tools/setup.php` (trang chủ, `/kien-thuc/`,
  `/ve-fit/`, `/lien-he/`, `/thanh-phan/`, `/so-sanh/`, `/chon-san-pham/`).
- Khoảng trống SEO cần đóng ở Tháng 1: [live-gaps.md](../live-gaps.md); tiêu chí
  nghiệm thu: [acceptance-matrix.md](../acceptance-matrix.md) và cách chạy bộ kiểm
  tra HTML snapshot trong [README SEO](../README.md).
- Ứng viên từ khóa thô: 17 file CSV trong thư mục `raw/` cạnh file này (mục 4).
