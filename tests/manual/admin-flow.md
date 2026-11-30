# Hướng Dẫn Kiểm Thử Thủ Công: Luồng Quản Trị (Admin Flow)

## Mục tiêu
Kiểm tra toàn bộ nghiệp vụ quản lý bán hàng của Ban Quản Trị (Admin).

## Các bước thực hiện:
1. Đăng nhập Admin:
   - Truy cập: `http://localhost:8000/admin/login`
   - Email: `admin@novashop.vn`
   - Mật khẩu: `admin123`
2. Bảng điều khiển (Dashboard):
   - Kiểm tra các số liệu đếm tổng: Sản phẩm, Đơn hàng, Người dùng, Danh mục.
   - Kiểm tra danh sách đơn hàng mới nhất.
3. Quản lý Danh mục (`/admin/categories`):
   - Thêm danh mục mới (ví dụ: "Tai nghe Gaming").
   - Chỉnh sửa tên hoặc thứ tự hiển thị.
4. Quản lý Sản phẩm (`/admin/products`):
   - Thêm sản phẩm mới kèm tải lên hình ảnh mô tả.
   - Sửa giá bán, tồn kho.
   - Xóa sản phẩm.
5. Quản lý Đơn hàng (`/admin/orders`):
   - Mở chi tiết một đơn hàng bất kỳ.
   - Đổi trạng thái từ `pending` sang `shipping` hoặc `completed`.
   - Đổi trạng thái thanh toán sang `paid`.
6. Quản lý Người dùng (`/admin/users`):
   - Xem danh sách thành viên.
   - Thử nghiệm khóa/mở khóa tài khoản khách hàng.

