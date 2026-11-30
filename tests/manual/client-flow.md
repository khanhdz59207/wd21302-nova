# Hướng Dẫn Kiểm Thử Thủ Công: Luồng Khách Hàng (Client Flow)

## Mục tiêu
Đảm bảo toàn bộ quy trình mua sắm của khách hàng diễn ra liền mạch từ khi vào trang chủ cho đến khi đặt hàng thành công.

## Các bước thực hiện:
1. Mở trang chủ: `http://localhost:8000/`
   - Kiểm tra các banner khuyến mãi.
   - Kiểm tra danh mục sản phẩm và danh sách sản phẩm nổi bật.
2. Tìm kiếm:
   - Gõ `RTX` hoặc `Laptop` vào thanh tìm kiếm và Enter.
   - Đảm bảo các sản phẩm phù hợp xuất hiện.
3. Chi tiết sản phẩm:
   - Bấm vào một sản phẩm cụ thể.
   - Kiểm tra thông số kỹ thuật, hình ảnh, tình trạng tồn kho, đánh giá.
4. Giỏ hàng & Mua hàng:
   - Bấm "Thêm vào giỏ hàng".
   - Vào `/cart`, thử tăng giảm số lượng hoặc xóa sản phẩm.
5. Thanh toán (Checkout):
   - Bấm "Tiến hành thanh toán".
   - Điền thông tin giao hàng: Họ tên, SĐT, Địa chỉ.
   - Chọn phương thức thanh toán (COD / VNPAY / Chuyển khoản).
   - Bấm "Xác nhận đặt hàng" -> Chuyển đến trang thành công hiển thị mã đơn hàng.
6. Tra cứu đơn hàng:
   - Đăng nhập tài khoản `customer@novashop.vn` / `customer123`.
   - Vào mục "Đơn hàng" trên thanh menu để kiểm tra lịch sử các đơn hàng đã đặt.

