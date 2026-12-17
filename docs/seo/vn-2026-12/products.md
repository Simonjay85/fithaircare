# Kế hoạch SEO sản phẩm FIT Haircare Việt Nam — 5 URL, 9 SKU

Phạm vi: chỉ 5 trang sản phẩm cha đang có trong repo và 9 SKU bán hàng của chúng.
File dữ liệu đi kèm là [products.csv](products.csv) (UTF-8, header `group,url,sku,title,description,intent,anchors,proof`, đúng 9 dòng).
Title và description trong CSV là bản chuẩn duy nhất cho từng trang cha: hai biến thể Gừng/Trầm dùng chung một title và một description, không tạo title riêng theo hương.

## 1. Nguồn sự thật đã đối chiếu

| Nguồn trong repo | Nội dung dùng để lập kế hoạch |
|---|---|
| [catalog.php](/Users/aaronnguyen/Developer/website-sources/fithaircare/wp-content/plugins/fit-commerce/includes/catalog.php) | Tên 5 nhóm, slug, dung tích 250 ml, thuộc tính `pa_dong` (Ginger/Oudwood), 9 SKU, giá niêm yết/giá bộ và thành phần của bộ đôi, bộ ba |
| [setup.php](/Users/aaronnguyen/Developer/website-sources/fithaircare/tools/setup.php:17) | `product_base` là `/san-pham`, nên URL sản phẩm có dạng `/san-pham/<slug>/` |
| [live-gaps.md](/Users/aaronnguyen/Developer/website-sources/fithaircare/docs/seo/live-gaps.md) | 5 URL sản phẩm đang trả HTTP 200 trên bản xem thử; canonical tự tham chiếu đã đạt, meta description và JSON-LD còn thiếu |
| [single-product.php](/Users/aaronnguyen/Developer/website-sources/fithaircare/wp-content/themes/fit-haircare/single-product.php) | Trình tự 3 bước Gội → Xả → Dưỡng (serum), breadcrumb Trang chủ / Bộ sưu tập / loại hàng, liên kết chéo bộ đôi ↔ bộ ba |

Giá trong title/mô tả của kế hoạch này lấy từ danh mục ở trên. Khi giá trên WooCommerce thay đổi, phải sửa description của cả hai biến thể trong cùng nhóm ở cùng một lần cập nhật, nếu không hai dòng CSV sẽ lệch nhau và mô tả sẽ sai giá đang hiển thị.

## 2. Bảo toàn site hiện có

- Giữ nguyên 5 slug và 5 URL canonical tự tham chiếu (`https://fithaircare.vn/san-pham/<slug>/`). Kế hoạch này chỉ bổ sung title và meta description còn thiếu theo [live-gaps.md](/Users/aaronnguyen/Developer/website-sources/fithaircare/docs/seo/live-gaps.md); không đổi slug, không thêm redirect, không tạo URL mới cho từng hương.
- Giữ nguyên cấu trúc biến thể: hương Gừng/Trầm là lựa chọn thuộc tính `pa_dong` trên cùng một trang cha, kể cả khi đường dẫn có truy vấn chọn hương (`?attribute_pa_dong=ginger` hoặc `oudwood`). Canonical của mọi dạng có truy vấn chọn hương phải trỏ về URL cha không có truy vấn, để 9 SKU không tách thành 9 trang cạnh tranh nhau. Chỉ 5 URL cha được lập chỉ mục như trang sản phẩm.
- Chỉ dùng một nguồn phát thẻ SEO (Rank Math) cho title, meta description và canonical của 5 trang này. Không chèn thêm title/description/canonical tĩnh trong theme cho cùng trang, vì sẽ tạo thẻ trùng; lỗi trùng chỉ lộ rõ sau khi Rank Math đã bật nên phải đếm lại thẻ sau khi sửa, đúng trình tự trong checklist khắc phục khoảng trống SEO.
- Nếu dùng bản thử riêng, giữ trạng thái xem thử `noindex, nofollow` cho tới cổng mở bán đã duyệt. Kế hoạch title/description không tự gỡ chặn lập chỉ mục, không mở bán, và không thay đổi `robots.txt`, sitemap hay header. Sau launch mới kiểm tra riêng các mục ngoài HTML theo ma trận nghiệm thu SEO-06.
- Không đụng tới `FITSkincare.vn`: không sửa nội dung, canonical, redirect hay dữ liệu của site cũ. Trang `/thanh-phan/` hiện chỉ tham chiếu thông tin công thức do FIT công bố bên ngoài; kế hoạch sản phẩm này không sao chép thành phần hay công dụng từ đó vào title/description (xem mục 7).

## 3. Chống ăn thịt từ khóa (cannibalization)

Mỗi URL cha sở hữu đúng một ý định giao dịch. Năm title và năm description đều khác nhau; không dùng lại cấu trúc "mua + tên sản phẩm + giá" giống hệt nhau cho hai trang.

| URL cha | Ý định duy nhất được phép nhắm tới | Không nhắm tới (để trang khác đảm nhiệm) |
|---|---|---|
| `/san-pham/active-shampoo/` | Mua lẻ dầu gội Active Shampoo 250 ml, chọn Gừng hoặc Trầm | Cặp gội xả, bộ ba, dầu xả riêng, serum |
| `/san-pham/active-conditioner/` | Mua lẻ dầu xả Active Conditioner 250 ml dùng sau gội, chọn cùng dòng hương | Dầu gội cho bước gội đầu, bộ đôi/bộ ba trọn gói |
| `/san-pham/keep-thick/` | Mua lẻ serum Keep-Thick 250 ml cho bước dưỡng sau gội và xả | Gội đầu hằng ngày, thay thế dầu gội/dầu xả |
| `/san-pham/duo/` | Mua bộ đôi gội + xả cùng hương, so giá bộ với tổng mua lẻ | Bộ ba có serum; mua một chai lẻ |
| `/san-pham/trio/` | Mua bộ ba gội + xả + serum cùng hương, so giá bộ với tổng mua lẻ | Bộ đôi hai bước; serum lẻ |

Quy tắc áp dụng cho toàn site:

1. Bài kiến thức (`/kien-thuc/`) viết theo ý định thông tin (cách dùng, so sánh hương, cách so giá) và liên kết tới đúng một trang sản phẩm chính theo anchor trong CSV. Bài không dùng title dạng "mua …" trùng với title sản phẩm và không nhồi giá bán lẻ như trang bán hàng.
2. Trang `/cua-hang/` là trang danh mục lọc Dầu gội / Dầu xả / Serum / Combo, không dùng title hay description của bất kỳ sản phẩm nào. Trang `/so-sanh/` đảm nhiệm quyết định Gừng hay Trầm; trang sản phẩm chỉ nêu hai lựa chọn hương và dẫn tới `/so-sanh/`, không lặp lại toàn bộ nội dung so sánh.
3. Anchor trỏ về cùng một URL phải thay đổi theo ngữ cảnh (xem cột `anchors`): anchor ở trang chủ, anchor trong bài viết và anchor mua hàng không dùng một cụm lặp lại nguyên văn ở mọi nơi.
4. Bộ đôi và bộ ba chỉ khác nhau ở bước serum và mức giá bộ. Mọi nội dung nhắc tới "bộ" phải ghi rõ là hai bước (gội, xả) hay ba bước (gội, xả, serum) ngay trong câu chứa link, để người đọc và công cụ tìm kiếm không gộp hai trang thành một ý định.

## 4. Định vị từng trang

| Trang | Định vị một câu | Chọn trang này khi | Không chọn khi |
|---|---|---|---|
| Active Shampoo | Chai gội đầu 250 ml để bắt đầu, chọn hương theo sở thích mùi | Chỉ cần thay dầu gội; muốn thử một hương trước khi mua bộ | Đã muốn mua cả dầu xả cùng hương với giá bộ |
| Active Conditioner | Chai xả 250 ml cho bước sau gội, dùng cùng dòng hương với dầu gội | Đã có dầu gội Active Shampoo và muốn bổ sung bước xả cùng hương | Chưa có dầu gội; muốn mua trọn bộ rẻ hơn mua lẻ |
| Serum Keep-Thick | Chai serum 250 ml cho bước dưỡng thứ ba, sau gội và xả | Đã gội/xả ổn định và muốn thêm một bước dưỡng riêng | Chỉ cần hai bước gội xả cơ bản |
| Bộ đôi gội & xả | Hai chai 250 ml cùng hương trong một lần chọn, giá bộ thấp hơn tổng mua lẻ 60.000 ₫ | Muốn thay cả gội và xả cùng lúc, chưa cần serum | Muốn đủ cả serum trong một lần mua |
| Bộ ba FIT | Ba chai 250 ml đủ quy trình gội, xả, dưỡng cùng hương, giá bộ thấp hơn tổng mua lẻ 260.000 ₫ | Muốn mua đủ 3 bước cùng một hương trong một lần | Chỉ cần một hoặc hai chai |

Hương Gừng (Ginger) và hương Trầm (Oudwood) chỉ được mô tả bằng cảm nhận mùi hương (tươi ấm / gỗ trầm lắng, đúng cách trang chủ và trang `/so-sanh/` đang dùng) và bằng việc chọn cùng dòng cho gội–xả trong bộ. Kế hoạch không gán cho hai hương này công dụng chăm sóc tóc khác nhau, vì repo chưa có bằng chứng đã duyệt cho khác biệt đó.

## 5. Ánh xạ sản phẩm: 5 URL cha, 9 SKU

| group | URL canonical | SKU | Biến thể / loại | Giá trong danh mục | Gồm |
|---|---|---|---|---|---|
| `active-shampoo` | `https://fithaircare.vn/san-pham/active-shampoo/` | `FIT-SH-GIN-250` | Gừng (Ginger), biến thể | 535.000 ₫ | Dầu gội Active Shampoo 250 ml |
| `active-shampoo` | `https://fithaircare.vn/san-pham/active-shampoo/` | `FIT-SH-OUD-250` | Trầm (Oudwood), biến thể | 535.000 ₫ | Dầu gội Active Shampoo 250 ml |
| `active-conditioner` | `https://fithaircare.vn/san-pham/active-conditioner/` | `FIT-CO-GIN-250` | Gừng (Ginger), biến thể | 625.000 ₫ | Dầu xả Active Conditioner 250 ml |
| `active-conditioner` | `https://fithaircare.vn/san-pham/active-conditioner/` | `FIT-CO-OUD-250` | Trầm (Oudwood), biến thể | 625.000 ₫ | Dầu xả Active Conditioner 250 ml |
| `keep-thick` | `https://fithaircare.vn/san-pham/keep-thick/` | `FIT-KT-250` | Sản phẩm đơn | 1.500.000 ₫ | Serum Keep-Thick 250 ml |
| `duo` | `https://fithaircare.vn/san-pham/duo/` | `FIT-DUO-GIN` | Gừng (Ginger), biến thể bộ | 1.100.000 ₫ (niêm yết 1.160.000 ₫) | `FIT-SH-GIN-250` + `FIT-CO-GIN-250` |
| `duo` | `https://fithaircare.vn/san-pham/duo/` | `FIT-DUO-OUD` | Trầm (Oudwood), biến thể bộ | 1.100.000 ₫ (niêm yết 1.160.000 ₫) | `FIT-SH-OUD-250` + `FIT-CO-OUD-250` |
| `trio` | `https://fithaircare.vn/san-pham/trio/` | `FIT-TRIO-GIN` | Gừng (Ginger), biến thể bộ | 2.400.000 ₫ (niêm yết 2.660.000 ₫) | `FIT-SH-GIN-250` + `FIT-CO-GIN-250` + `FIT-KT-250` |
| `trio` | `https://fithaircare.vn/san-pham/trio/` | `FIT-TRIO-OUD` | Trầm (Oudwood), biến thể bộ | 2.400.000 ₫ (niêm yết 2.660.000 ₫) | `FIT-SH-OUD-250` + `FIT-CO-OUD-250` + `FIT-KT-250` |

Phép tính ghi trong description, tự kiểm chứng từ bảng giá trên: bộ đôi mua lẻ 535.000 + 625.000 = 1.160.000 ₫, giá bộ 1.100.000 ₫, chênh 60.000 ₫. Bộ ba mua lẻ 535.000 + 625.000 + 1.500.000 = 2.660.000 ₫, giá bộ 2.400.000 ₫, chênh 260.000 ₫. Đây là chênh lệch giá bộ so với mua lẻ đã ghi trong danh mục, không phải cam kết giảm giá theo thời hạn; không thêm "khuyến mãi có thời hạn", phần trăm hay mốc hết hạn nào không có trong danh mục.

## 6. Năm đường dẫn liên kết nội bộ cho sản phẩm

Mỗi trang có một đường vào chính từ trang chủ/cửa hàng, một đường vào từ nội dung tư vấn và các liên kết chéo theo quy trình 3 bước. Anchor mẫu lấy từ cột `anchors` của [products.csv](products.csv); anchor theo hương trỏ tới cùng URL cha kèm lựa chọn thuộc tính hương tương ứng.

1. **Dầu gội — `/san-pham/active-shampoo/`**: Trang chủ (mục "Gừng hay Trầm?" và thẻ 01 Làm sạch trong Nghi thức) → trang → `/cua-hang/` lọc Dầu gội → trang. Đường tư vấn: `/so-sanh/` → trang. Link ra chính: dầu xả cùng hương (bước tiếp theo) và bộ đôi cùng hương (nếu mua cả cặp).
2. **Dầu xả — `/san-pham/active-conditioner/`**: Trang chủ (thẻ 02 trong Nghi thức) → trang → `/cua-hang/` lọc Dầu xả → trang. Đường tư vấn: `/chon-san-pham/` → trang. Link ra chính: bộ đôi cùng hương khi chưa mua dầu gội, serum Keep-Thick cho bước thứ ba.
3. **Serum — `/san-pham/keep-thick/`**: Trang chủ (thẻ 03 trong Nghi thức) → trang → `/cua-hang/` lọc Serum → trang. Đường tư vấn: bài "Có gì trong bộ ba FIT Haircare?" → trang. Link ra chính: bộ ba cùng hương khi chưa có gội/xả; ngược lại trang bộ ba dẫn về serum lẻ cho người chỉ cần bổ sung bước dưỡng.
4. **Bộ đôi — `/san-pham/duo/`**: Trang chủ (banner bộ gội & xả) → trang → `/cua-hang/` lọc Combo → trang. Đường tư vấn: `/chon-san-pham/` và bài so sánh giá mua lẻ/giá bộ → trang. Link ra chính: bộ ba khi muốn thêm serum; từng chai lẻ khi chỉ cần một bước. Trang bộ ba có banner chéo ngược về bộ đôi.
5. **Bộ ba — `/san-pham/trio/`**: Trang chủ (hero "Một bộ ba chăm sóc tóc") → trang → `/cua-hang/` lọc Combo → trang. Đường tư vấn: bài "Có gì trong bộ ba FIT Haircare?" → trang. Link ra chính: từng chai lẻ trong bộ (gội, xả, serum) và bộ đôi cho người chỉ cần hai bước.

Khối "Ba bước chăm sóc tóc" cuối mỗi trang sản phẩm liên kết tới cả ba trang lẻ (gội, xả, serum) theo đúng thứ tự, và banner cuối trang luân phiên bộ đôi ↔ bộ ba như template hiện tại. Breadcrumb giữ dạng Trang chủ / Bộ sưu tập (`/cua-hang/`) / loại hàng; không thêm hương vào breadcrumb vì hương là biến thể trên cùng trang.

## 7. Title và meta description chuẩn

Năm cặp title/description dưới đây trùng nguyên văn với [products.csv](products.csv). Độ dài ký tự đã đếm trên chính các chuỗi này (title 64–69 ký tự, description 137–149 ký tự) để không bị cắt ngắn khi hiển thị.

| URL | Title (số ký tự) | Meta description (số ký tự) |
|---|---|---|
| `/san-pham/active-shampoo/` | Dầu gội Active Shampoo 250 ml Gừng & Trầm \| FIT Haircare Việt Nam (65) | Dầu gội Active Shampoo 250 ml tại FIT Haircare Việt Nam: chọn hương Gừng (Ginger) hoặc Trầm (Oudwood). Xem giá 535.000 ₫ và hướng dẫn dùng trên chai. (149) |
| `/san-pham/active-conditioner/` | Dầu xả Active Conditioner 250 ml Gừng & Trầm \| FIT Haircare Việt Nam (68) | Dầu xả Active Conditioner 250 ml dùng sau bước gội: chọn Gừng (Ginger) hoặc Trầm (Oudwood) cùng dòng với dầu gội. Xem giá 625.000 ₫ tại FIT Việt Nam. (149) |
| `/san-pham/keep-thick/` | Serum Keep-Thick 250 ml – Bước 3 chăm sóc tóc \| FIT Haircare Việt Nam (69) | Serum Keep-Thick 250 ml của FIT Haircare Việt Nam, dùng sau bước gội và xả theo hướng dẫn trên bao bì. Xem giá 1.500.000 ₫; có thể mua theo Bộ ba. (146) |
| `/san-pham/duo/` | Bộ gội & xả Active 250 ml Gừng hoặc Trầm \| FIT Haircare Việt Nam (64) | Bộ đôi Active Shampoo + Active Conditioner 250 ml cùng hương Gừng hoặc Trầm. Giá bộ 1.100.000 ₫, giảm 60.000 ₫ so với mua lẻ 1.160.000 ₫. (137) |
| `/san-pham/trio/` | Bộ ba FIT Haircare 250 ml: gội, xả & serum \| FIT Haircare Việt Nam (66) | Bộ ba FIT gồm Active Shampoo, Active Conditioner cùng hương và serum Keep-Thick, mỗi chai 250 ml. Giá bộ 2.400.000 ₫, giảm 260.000 ₫ so với mua lẻ. (147) |

Nguyên tắc khi sửa sau này: mỗi trang chỉ có một title và một description; hai biến thể hương luôn dùng chung cặp chuẩn của trang cha; đổi giá trong description phải đổi đồng thời ở cả hai dòng biến thể và đối chiếu giá đang hiển thị trên WooCommerce.

## 8. Ranh giới nội dung: điều chưa được khẳng định

Title và description ở trên chỉ khẳng định những gì danh mục và template hiện tại đã nêu: tên sản phẩm, dung tích 250 ml, bước dùng (gội, xả sau gội, serum sau gội và xả), hai lựa chọn hương, thành phần của bộ và giá. Các nội dung sau chưa có bằng chứng đã duyệt trong repo nên không đưa vào copy sản phẩm:

- Công dụng y tế hoặc hiệu quả đo được (chẳng hạn trị gàu, chống rụng tóc, kích thích mọc tóc, giảm hư tổn theo phần trăm). Không dùng các cụm này trong title, description hay anchor.
- Danh sách thành phần chi tiết và lợi ích của từng thành phần. Trang `/thanh-phan/` hiện tham chiếu công bố bên ngoài của FIT và yêu cầu đối chiếu nhãn chai; chỉ khi nhãn từng SKU đã được xác minh mới bổ sung thành phần vào trang sản phẩm tương ứng, kèm nguồn.
- Đánh giá, xếp hạng sao, số lượng khách đã dùng, chứng nhận hay số liệu nghiên cứu. Chỉ dùng đánh giá thật đã xác nhận nếu sau này có nguồn thu thập rõ ràng.
- Khác biệt công dụng giữa hương Gừng và hương Trầm ngoài cảm nhận mùi hương.

Cách dùng trong copy phải dẫn về hướng dẫn trên chai/bao bì thay vì tự đặt liều lượng hay tần suất. Nếu sau này bổ sung hướng dẫn dùng chi tiết, lấy nguyên văn từ nhãn đã xác minh của đúng SKU.

## 9. Checklist triển khai và nghiệm thu

1. Nhập đúng 5 cặp title/description chuẩn ở mục 7 cho 5 URL cha trong Rank Math (một nguồn duy nhất cho thẻ SEO); không tạo title/description riêng cho biến thể Gừng/Trầm.
2. Đếm lại trong View Source của từng URL: đúng một `<title>`, một meta description không rỗng và không trùng với 4 trang còn lại, một canonical tự tham chiếu không có truy vấn chọn hương.
3. Đối chiếu giá trong description với giá đang hiển thị cho cả hai biến thể của từng trang cha; bộ nào ghi chênh lệch so với mua lẻ phải khớp phép tính ở mục 5.
4. Bổ sung JSON-LD Product cho 5 trang bằng giá/tình trạng hàng thật từ WooCommerce (ngoài phạm vi title/description của kế hoạch này), rồi nghiệm thu theo checklist khoảng trống SEO và [README SEO](/Users/aaronnguyen/Developer/website-sources/fithaircare/docs/seo/README.md) bằng snapshot HTML đã lưu khi có quyền; không suy luận trạng thái lập chỉ mục từ HTML.
5. Kiểm tra canonical trên trang đang công khai. Mọi lần đổi giá, đổi slug hay thêm SKU đều phải cập nhật cả [products.csv](products.csv) và bảng ánh xạ ở mục 5 trong cùng một lần sửa.

## 10. Đọc cột `proof` trong CSV

Cột `proof` ghi bằng chứng tối thiểu cho từng dòng: SKU và giá đúng dòng trong [catalog.php](/Users/aaronnguyen/Developer/website-sources/fithaircare/wp-content/plugins/fit-commerce/includes/catalog.php), biến thể hương của thuộc tính `pa_dong`, và với bộ đôi/bộ ba là danh sách SKU thành phần mà tồn kho bộ được tính theo. URL trong cột `url` là canonical của trang cha theo `product_base` `/san-pham` và 5 URL đã xác nhận HTTP 200 trong [live-gaps.md](/Users/aaronnguyen/Developer/website-sources/fithaircare/docs/seo/live-gaps.md).
