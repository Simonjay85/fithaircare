# Nhập đơn thủ công bằng CSV — Shopee và Facebook

Tài liệu này mô tả định dạng CSV được cổng **Nhập đơn ngoài website** (`kind="orders"`)
thật sự chấp nhận: các cột do `Revenue.jsx` khai báo, cách trình duyệt phân tích CSV
(`parseCsv` trong `data.js`) và chuyển đổi giá trị (`ImportDialog.jsx`), cùng các quy tắc
máy chủ kiểm tra khi xem trước và áp dụng (`fit_data_normalize_order`,
`fit_data_merge_order`, `fit_data_import_*` trong `data/data.php`; xem thêm `data/API.md`).

> **DỮ LIỆU THỬ:** Mọi ví dụ trong tài liệu này đều là số liệu hư cấu, có mã bắt đầu bằng
> `TEST-` và `test` = `Có`. Không dùng các dòng ví dụ này để ghi đơn thật. Giá `price`
> trong ví dụ chỉ minh hoạ định dạng, không phải bảng giá của shop.

## 1. Phạm vi

- Chỉ nhập đơn ngoài website vào FIT portal. Kênh hợp lệ trong CSV: `shopee` và
  `facebook` (máy chủ còn nhận `consultation` với đúng định dạng cột này).
- Kênh `website` bị máy chủ từ chối trong CSV và khi tạo đơn thủ công. Đơn website chỉ
  đến qua đồng bộ WooCommerce đã ký (`POST /sync`); CSV không tạo được đơn website.
- Cổng nhập **không kết nối trực tiếp** với Shopee hay Facebook. Nhân viên tự lập file
  CSV theo đúng các cột ở Mục 3 rồi ghép cột trong hộp thoại. File tải từ sàn, nếu có,
  không tự chạy được mà phải lập lại theo định dạng này.
- Không nhập thông tin khách hàng. Các cột đã ghép chỉ gồm 10 trường ở Mục 3; tên,
  email, số điện thoại, địa chỉ không có trường nhận và không được gửi lên máy chủ.
  Không đưa các cột này vào file CSV.
- File xuất từ màn hình Doanh thu (`fit-doanh-thu.csv`) **không nhập lại được**: file đó
  không có cột `items`/`refunds` dạng JSON và đã gộp sản phẩm thành một chuỗi, nên
  không đáp ứng định dạng ở Mục 3.

## 2. Định dạng file

- Encoding UTF-8 (hộp thoại báo lỗi "Hãy lưu tệp bằng mã hóa UTF-8" nếu đọc không được),
  đuôi `.csv`, dung lượng tối đa 10 MB.
- Dấu phân cách là dấu phẩy `,`. Parser chỉ tách cột bằng dấu phẩy; dấu chấm phẩy
  không dùng làm dấu phân cách. Ô chứa dấu phẩy hoặc dấu nháy phải bao trong dấu nháy
  kép, và dấu nháy kép bên trong phải nhân đôi thành `""` theo quy ước CSV.
- File phải có hàng tiêu đề và ít nhất một hàng dữ liệu. Dòng trống hoàn toàn bị bỏ qua
  khi đọc. Máy chủ xem trước chỉ nhận từ 1 đến 500 hàng dữ liệu.
- Tên cột trong file không bắt buộc phải khớp ngay: người nhập ghép từng cột trong hộp
  thoại. Tuy nhiên nên đặt tên cột đúng `key` ở Mục 3 để chương trình tự ghép. Việc tự
  ghép so khớp sau khi bỏ qua hoa/thường, dấu tiếng Việt và ký tự không thuộc
  `[a-z0-9]`; các tên tự ghép được là đúng `key` và alias `updated_at`, `placed_at`,
  `completed_at`. Tên tiếng Việt như `Mã đơn` không tự ghép mà phải chọn tay.
- Cột thừa không được ghép thì bị bỏ qua phía trình duyệt. Tránh đặt trùng tên hai cột
  trong cùng file vì dữ liệu được đọc vào một đối tượng theo tên cột.

## 3. Cột của một hàng đơn

Một hàng dữ liệu là một đơn. Hàng tiêu đề khuyến nghị, đúng thứ tự dùng trong ví dụ:

```text
id,channel,updatedAt,placedAt,completedAt,paid,status,test,items,refunds
```

| Cột (`key`) | Nhãn khi ghép cột | Bắt buộc | Quy tắc giá trị |
| --- | --- | --- | --- |
| `id` | Mã đơn | Có | Mã ổn định, xem Mục 4 |
| `channel` | Kênh | Có | `shopee` hoặc `facebook` |
| `updatedAt` | Cập nhật lúc | Có | ISO 8601 có múi giờ, xem Mục 4 |
| `placedAt` | Ngày đặt | Có | ISO 8601 có múi giờ, xem Mục 4 |
| `completedAt` | Ngày hoàn tất | Không | ISO 8601 có múi giờ hoặc để trống |
| `paid` | Đã thanh toán | Không | Giá trị Có/Không, xem Mục 4 |
| `status` | Trạng thái | Có | Một trong các trạng thái ở Mục 4 |
| `test` | Đơn thử | Không | Giá trị Có/Không, xem Mục 4 |
| `items` | Danh sách hàng JSON | Có | Mảng JSON, xem Mục 4 |
| `refunds` | Hoàn tiền JSON | Không | Mảng JSON, xem Mục 4 |

Cột không bắt buộc để trống thì trình duyệt bỏ qua trường đó: `completedAt` trống được
máy chủ hiểu là `null`, `paid` trống là `false`, `test` trống là `false`, `refunds`
trống là `[]`. Đây là giá trị mặc định phía máy chủ, không phải do người nhập tự suy diễn.

## 4. Quy tắc giá trị được kiểm tra

Các quy tắc dưới đây là điều kiện máy chủ kiểm tra ở bước xem trước. Hàng nào sai sẽ có
lỗi theo số hàng và cả lô chưa ghi (Mục 7).

- **`id`:** chuỗi không rỗng, tối đa 100 ký tự, khớp `[a-zA-Z0-9][a-zA-Z0-9._:-]*`.
  Mã này là khoá chống trùng (Mục 8), phải giữ ổn định giữa các lần nhập.
- **`channel`:** ghi đúng `shopee` hoặc `facebook`. Máy chủ hạ chữ thường trước khi
  kiểm tra và từ chối `website`.
- **`updatedAt`, `placedAt`, `completedAt`:** chuỗi ISO 8601 dạng
  `YYYY-MM-DDTHH:mm:ss` kèm giây và múi giờ `Z` hoặc `+07:00` (có thể có phần thập phân
  của giây). Ngày tháng không kèm giờ, hoặc giờ không kèm múi giờ, đều bị từ chối.
  `completedAt` để trống thì là `null`; nếu có giá trị phải đúng định dạng trên.
- **`paid`, `test`:** trình duyệt chuyển một số cách ghi thành đúng/sai trước khi gửi.
  Đúng (`true`): `1`, `true`, `yes`, `Có`, `Đã`, `paid`. Sai (`false`): `0`, `false`,
  `no`, `Không`, `Chưa`, `unpaid`. Cách ghi khác (ví dụ `x`) bị báo lỗi cần giá trị
  Có/Không ngay tại trình duyệt.
- **`status`:** chữ thường, một trong `pending`, `processing`, `on-hold`, `completed`,
  `cancelled`, `refunded`, `failed`, `checkout-draft`. Viết hoa (`Completed`) bị từ chối.
- **`items`:** chuỗi JSON phải phân tích được thành một **mảng** có từ 1 đến 100 phần
  tử. Mỗi phần tử có đúng bốn trường `sku`, `qty`, `price`, `actual`:
  - `sku`: chữ hoa/số, khớp `[A-Z0-9][A-Z0-9._-]{0,59}`; không lặp `sku` trong cùng đơn.
  - `qty`: số nguyên JSON từ 1 đến 100000.
  - `price`: số nguyên JSON lớn hơn 0 (VND cho một đơn vị).
  - `actual`: số nguyên JSON từ 0 trở lên (thành tiền sau giảm của dòng hàng) và không
    được lớn hơn `price × qty`.
  - Các số trong JSON phải là số JSON nguyên, không đặt trong dấu nháy và không chứa
    dấu phân cách nghìn (`.`, `,`, `₫`): máy chủ kiểm tra kiểu số nguyên. Việc bỏ dấu
    phân cách chỉ áp dụng cho cột kiểu số nguyên của hộp thoại, mà đơn hàng không có
    cột nào như vậy.
- **`refunds`:** chuỗi JSON phải là mảng có tối đa 100 khoản. Mỗi khoản có đúng bốn
  trường `id`, `at`, `amount`, `items`: `id` theo cùng quy tắc mã như `id` đơn; `at` là
  ISO 8601 có múi giờ; `amount` là số nguyên JSON lớn hơn 0; `items` là mảng không rỗng,
  mỗi phần tử có đúng `sku` (quy tắc như trên) và `qty` nguyên từ 1 đến 100000.
  Tổng số lượng hoàn của từng `sku` không được vượt số lượng đã mua, `id` hoàn không
  lặp trong đơn, và tổng `amount` không được vượt tổng `actual` của đơn.

Máy chủ không kiểm tra `sku` có thuộc danh mục sản phẩm hay không và không đối chiếu
`price` với quy tắc giá đã duyệt ở bước nhập. Đơn thiếu quy tắc giá khớp kênh, `sku`,
`price` và thời gian hiệu lực sẽ bị đếm là chờ quy tắc giá ở bước đối soát, chứ không
bị từ chối khi nhập.

## 5. Ví dụ Shopee (dữ liệu thử)

```csv
id,channel,updatedAt,placedAt,completedAt,paid,status,test,items,refunds
TEST-SHOPEE-001,shopee,2026-05-01T10:00:00+07:00,2026-05-01T09:00:00+07:00,2026-05-02T09:00:00+07:00,Có,completed,Có,"[{""sku"":""FIT-SH-GIN-250"",""qty"":1,""price"":535000,""actual"":500000}]",[]
```

Sau khi bỏ dấu nháy CSV, hai ô JSON là:

```json
items:   [{"sku":"FIT-SH-GIN-250","qty":1,"price":535000,"actual":500000}]
refunds: []
```

Kiểm tra số học: `actual` 500000 không lớn hơn `price × qty` = 535000 × 1; chưa có hoàn
tiền. Hàng có `test` = `Có` nên nếu có nhập thử thì đơn bị loại khỏi doanh thu và phí.

## 6. Ví dụ Facebook có hoàn tiền (dữ liệu thử)

```csv
id,channel,updatedAt,placedAt,completedAt,paid,status,test,items,refunds
TEST-FACEBOOK-001,facebook,2026-05-03T10:00:00+07:00,2026-05-03T09:00:00+07:00,2026-05-03T11:00:00+07:00,Có,completed,Có,"[{""sku"":""FIT-SH-GIN-250"",""qty"":2,""price"":535000,""actual"":1000000}]","[{""id"":""TEST-REFUND-FB-001"",""at"":""2026-05-04T09:00:00+07:00"",""amount"":100000,""items"":[{""sku"":""FIT-SH-GIN-250"",""qty"":1}]}]"
```

Sau khi bỏ dấu nháy CSV, hai ô JSON là:

```json
items:   [{"sku":"FIT-SH-GIN-250","qty":2,"price":535000,"actual":1000000}]
refunds: [{"id":"TEST-REFUND-FB-001","at":"2026-05-04T09:00:00+07:00","amount":100000,"items":[{"sku":"FIT-SH-GIN-250","qty":1}]}]
```

Kiểm tra số học: `actual` 1000000 không lớn hơn 535000 × 2 = 1070000; số lượng hoàn
là 1 không vượt số lượng đã mua là 2 theo mã `FIT-SH-GIN-250`; tiền hoàn 100000
không vượt tổng `actual` 1000000. Doanh thu thực tế của đơn này là
1000000 − 100000 = 900000 theo công thức trừ hoàn tiền ở `data/API.md`.

## 7. Thao tác trong hộp thoại nhập

Mở màn hình **Doanh thu**, bấm **Nhập CSV**. Chỉ tài khoản `owner` hoặc `partner` có
quyền xem trước, áp dụng và hoàn tác lô nhập của mình mới thấy nút này hoạt động.

1. Chọn tệp `.csv` (tối đa 10 MB). File phải có hàng tiêu đề và ít nhất một hàng dữ liệu.
2. Ghép cột: kiểm tra từng trường đã chọn đúng cột. Hàng bắt buộc chưa ghép hoặc ô
   bắt buộc trống sẽ báo lỗi kèm số hàng. Bảng mẫu hiện tối đa 4 dòng đầu đã ghép để
   đối chiếu trước khi gửi lên máy chủ.
3. Bấm **Xem trước thay đổi**. Trình duyệt gửi các hàng đã ghép dưới dạng JSON
   (`import.preview`); dữ liệu **chưa được ghi** ở bước này.
4. Đọc bản xem trước của máy chủ: tổng số hàng, số thêm mới, số cập nhật, số không đổi
   và danh sách lỗi. Số hàng trong thông báo lỗi tính cả hàng tiêu đề: hàng dữ liệu
   đầu tiên là dòng 2.
5. Nếu có lỗi, bấm **Sửa ánh xạ**, sửa file hoặc ghép cột rồi xem trước lại. Không có
   nút áp dụng khi còn lỗi, và máy chủ không cấp mã thông báo (token) cho lô có lỗi.
6. Khi không còn lỗi, bấm **Xác nhận nhập**. Token xem trước có hiệu lực 30 phút và gắn
   với đúng nội dung đã xem trước, quyền và phiên bản dữ liệu tại thời điểm đó. Nếu dữ
   liệu đã đổi sau khi xem trước, việc áp dụng bị từ chối (409); cần xem trước lại.
   Một lô áp dụng có thay đổi thì ghi một phiên bản dữ liệu mới; lô toàn bộ không đổi
   thì không tạo mã lô mới (Mục 8). Một phần hợp lệ trong lô không được ghi một mình.

## 8. Chống trùng lặp

- **Trùng mã đơn trong cùng một file:** hàng trùng bị báo lỗi tại dòng của hàng trùng,
  lô không được ghi và không có token áp dụng.
- **Nhập lại đúng file đã nhập:** các đơn đã giống hệt được đếm là không đổi. Nếu toàn
  bộ lô không đổi, áp dụng không tạo mã lô mới và không tăng phiên bản dữ liệu.
- **Cùng mã, dữ liệu cố định khác:** `channel`, `placedAt` và cờ `test` không được đổi
  đối với một mã đơn đã tồn tại. Đổi một trong các giá trị này (hoặc mã đã thuộc đơn
  website đồng bộ) sẽ bị xung đột và cả lô không được ghi.
- **Cùng mã, `updatedAt` mới hơn:** phần chính của đơn được cập nhật sang dữ liệu mới;
  các khoản hoàn được hợp nhất theo `id` hoàn.
- **Cùng mã, `updatedAt` cũ hơn:** phần chính giữ nguyên dữ liệu hiện tại; chỉ các
  khoản hoàn mới (chưa có) được hợp nhất vào đơn.
- **Cùng mã, cùng `updatedAt` nhưng phần chính khác:** bị xung đột, không ghi.
- **Mã hoàn tiền:** mỗi `id` hoàn chỉ thuộc một đơn. Dùng lại một `id` hoàn với nội
  dung khác, hoặc dùng `id` hoàn đã thuộc đơn khác, đều bị xung đột. Nhập lại đúng
  khoản hoàn đã có không tính trùng lần hai.

## 9. Hoàn tác lô nhập (rollback)

- Ngay sau khi áp dụng thành công, màn hình kết quả hiện nút **Hoàn tác lô này** khi
  lô nhập có mã lô (`batchId`). Bấm nút này để khôi phục toàn bộ danh sách đơn về trạng
  thái trước lô nhập đó. Nút chỉ hiện ở màn hình kết quả của lần áp dụng; hộp thoại
  không có danh sách các lô cũ để hoàn tác sau đó.
- Hoàn tác chỉ thành công khi danh sách đơn hiện tại vẫn đúng là kết quả của lô đó.
  Nếu sau khi nhập có thêm thay đổi vào danh sách đơn (nhập thêm đơn, ghi đơn thủ
  công, hoặc dữ liệu đồng bộ làm đổi danh sách), hoàn tác bị từ chối với lỗi xung đột
  và không khôi phục gì, kể cả phần của lô nhập.
- Mỗi lô chỉ hoàn tác được một lần. Sau khi hoàn tác thành công, lô đánh dấu đã hoàn
  tác và không hoàn tác lại được; nút hoàn tác cũng biến mất trên màn hình kết quả.
- Quyền hoàn tác: chủ dự án hoàn tác được mọi lô; đối tác chỉ hoàn tác lô đơn do chính
  mình nhập.

## 10. Kiểm chứng sau khi nhập

1. **Đối chiếu màn hình kết quả:** số thêm mới, cập nhật và không đổi phải khớp bản xem
   trước; tổng các số này bằng số hàng dữ liệu trong file.
2. **Đối chiếu danh sách đơn:** ở màn hình Doanh thu, lọc theo kênh `Shopee` hoặc
   `Facebook` và tìm từng mã đơn vừa nhập. Mã, trạng thái, đã thanh toán và các dòng
   hàng hiển thị phải khớp file. Đơn thử có nhãn `Đơn thử`.
3. **Đối chiếu số tiền:** doanh thu thực tế của từng đơn bằng tổng `actual` trừ tổng
   tiền hoàn (xem ví dụ ở Mục 6). Đơn có `test` = `Có` bị loại khỏi doanh thu, số
   lượng và phí tính theo kỳ, nên không cộng số tiền của đơn thử vào tổng kiểm chứng.
4. **Thử chống trùng:** nhập lại đúng file đó lần nữa. Bản xem trước phải báo toàn bộ
   là không đổi, không có lỗi; áp dụng không tạo mã lô mới.
5. **Thử hoàn tác trên dữ liệu thử:** với một file chỉ chứa hàng `TEST-`, áp dụng rồi
   bấm **Hoàn tác lô này**. Màn hình báo đã hoàn tác và danh sách đơn trở về trạng thái
   trước khi nhập; các mã `TEST-` của lô không còn xuất hiện.

## 11. Lỗi thường gặp

| Thông báo hoặc dấu hiệu | Nguyên nhân thường gặp | Cách xử lý |
| --- | --- | --- |
| Chưa chọn cột cho một trường bắt buộc; file chưa có hàng tiêu đề và dữ liệu | Chưa ghép cột bắt buộc, hoặc file thiếu hàng tiêu đề/hàng dữ liệu | Ghép đủ cột bắt buộc; đảm bảo file có hàng tiêu đề và ít nhất một hàng dữ liệu |
| Trường JSON không hợp lệ; danh sách sản phẩm phải là một mảng JSON | Ô `items`/`refunds` sai cú pháp JSON, hoặc `items` không phải mảng | Sửa cú pháp JSON trong ô; bao ô chứa dấu phẩy trong dấu nháy kép và nhân đôi dấu nháy bên trong |
| Cờ thanh toán/đơn thử cần giá trị Có/Không | Ghi giá trị ngoài danh sách ở Mục 4 | Dùng một cách ghi Có/Không trong danh sách |
| Thời gian đơn hàng phải có múi giờ | Thiếu giây hoặc thiếu `Z`/`+07:00` | Viết đủ `YYYY-MM-DDTHH:mm:ss+07:00` |
| CSV không thể tạo đơn website | `channel` là `website` hoặc ngoài danh sách cho phép | Dùng `shopee` hoặc `facebook` |
| Mã dữ liệu bị lặp trong cùng tệp | Hai hàng cùng `id` trong một file | Giữ một hàng cho mỗi mã đơn |
| Bản xem trước đã hết hạn; dữ liệu đã thay đổi sau bản xem trước | Quá 30 phút, hoặc dữ liệu đổi sau khi xem trước | Xem trước lại rồi mới áp dụng |
| Dữ liệu đã thay đổi sau lô nhập; không có gì được hoàn tác | Danh sách đơn đã đổi sau khi áp dụng lô | Không hoàn tác được nữa; sửa bằng một lô nhập mới tuân theo quy tắc `updatedAt` ở Mục 8 |
