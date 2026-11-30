# BẢNG KỊCH BẢN KIỂM THỬ (TESTCASES.md) - DEL-06

Hệ thống Thương Mại Điện Tử Nova Shop

---

## 1. Kiểm thử Luồng Khách hàng (Client Flow)

| Mã TC | Chức năng | Các bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi | Trạng thái |
|---|---|---|---|---|---|
| **TC-CLI-01** | Xem trang chủ | Truy cập URL `/` | Không | Hiển thị Banner, Topbar, Danh mục, Sản phẩm nổi bật | Đạt |
| **TC-CLI-02** | Xem chi tiết sản phẩm | Nhấp vào sản phẩm bất kỳ | ID sản phẩm (vd: `/product/1`) | Hiển thị đúng tên, giá, thông số kỹ thuật, đánh giá | Đạt |
| **TC-CLI-03** | Tìm kiếm sản phẩm | Nhập từ khóa vào thanh tìm kiếm | `RTX 4060` | Hiển thị danh sách sản phẩm có chứa từ khóa | Đạt |
| **TC-CLI-04** | Thêm vào giỏ hàng | Chọn số lượng và bấm "Thêm vào giỏ" | `quantity = 1` | Badge giỏ hàng tăng lên, hiển thị thông báo thành công | Đạt |
| **TC-CLI-05** | Cập nhật số lượng giỏ | Đổi số lượng trực tiếp trong giỏ hàng | `quantity = 3` | Tự động tính lại tổng tiền tương ứng | Đạt |
| **TC-CLI-06** | Xóa sản phẩm khỏi giỏ | Bấm icon thùng rác | Bấm nút xóa | Sản phẩm bị xóa khỏi giỏ, tổng tiền giảm | Đạt |
| **TC-CLI-07** | Đặt hàng khi chưa đăng nhập | Thêm sản phẩm, vào `/checkout`, nhập đầy đủ thông tin và bấm Đặt hàng | Họ tên, email, SĐT, địa chỉ hợp lệ; chưa đăng nhập | Chuyển đến `/auth/login?checkout=1`, chưa tạo đơn; sau khi đăng nhập/đăng ký tự tạo đơn, xóa giỏ và chuyển trang Success | Đạt |
| **TC-CLI-08** | Đặt hàng khi đã đăng nhập | Đăng nhập khách hàng, thêm sản phẩm và thanh toán | Tài khoản: `customer@novashop.vn` / `customer123` | Tạo đơn hàng mới, giỏ hàng được dọn sạch, chuyển đến trang Success | Đạt |
| **TC-CLI-09** | Lịch sử đơn hàng | Đăng nhập tài khoản khách hàng, vào `/orders` | Tài khoản: `customer@novashop.vn` | Hiển thị danh sách đơn hàng đã đặt của người dùng | Đạt |

---

## 2. Kiểm thử Luồng Quản trị (Admin Flow)

| Mã TC | Chức năng | Các bước thực hiện | Dữ liệu đầu vào | Kết quả mong đợi | Trạng thái |
|---|---|---|---|---|---|
| **TC-ADM-01** | Đăng nhập Admin | Truy cập `/admin/login` | `admin@novashop.vn` / `admin123` | Đăng nhập thành công vào `/admin/dashboard` | Đạt |
| **TC-ADM-02** | Thống kê Dashboard | Vào trang tổng quan admin | Không | Hiển thị đúng số lượng sản phẩm, đơn hàng, khách hàng | Đạt |
| **TC-ADM-03** | Thêm mới sản phẩm | Điền form tại `/admin/products/create` | Tên SP, danh mục, giá, tồn kho | Sản phẩm mới xuất hiện trong danh sách admin và ngoài client | Đạt |
| **TC-ADM-04** | Chỉnh sửa sản phẩm | Sửa giá bán sản phẩm | Thay đổi `sale_price` | Giá bán cập nhật chính xác ngoài client | Đạt |
| **TC-ADM-05** | Quản lý đơn hàng | Cập nhật trạng thái đơn sang "shipping" | Chọn "Đang giao hàng" | Trạng thái đơn được lưu và hiển thị đúng cho khách hàng | Đạt |
| **TC-ADM-06** | Quản lý người dùng | Bấm nút Khóa tài khoản khách hàng | ID user | User không thể đăng nhập, báo lỗi "Tài khoản bị khóa" | Đạt |

---

## 3. Kiểm thử Bảo mật (Security Tests)

| Mã TC | Lỗ hổng kiểm tra | Cách thực hiện | Kết quả mong đợi | Trạng thái |
|---|---|---|---|---|
| **TC-SEC-01** | CSRF Protection (SYS-04) | Gửi request POST không kèm `_csrf_token` | Bị chặn lại với mã lỗi HTTP 403 Forbidden | Đạt |
| **TC-SEC-02** | XSS Protection (SYS-05) | Nhập chuỗi `<script>alert(1)</script>` vào tên hoặc bình luận | Nội dung được `htmlspecialchars()` thoát an toàn, không thực thi script | Đạt |
| **TC-SEC-03** | SQL Injection (SYS-07) | Thử payload `' OR 1=1 --` trên URL và form tìm kiếm | PDO Prepared Statements xử lý dạng text thuần, không bị tấn công | Đạt |
| **TC-SEC-04** | Quyền truy cập Admin (SYS-02) | Người dùng chưa đăng nhập hoặc là khách thường cố vào `/admin/dashboard` | Bị chặn và điều hướng về trang đăng nhập hoặc báo 403 | Đạt |
| **TC-SEC-05** | Chặn thực thi mã độc Upload | Cố tình upload file `.php` hoặc truy cập file script trong `uploads/` | Apache `.htaccess` chặn thực thi trực tiếp mọi file script | Đạt |

