# Hướng Dẫn Kiểm Thử Thủ Công: Bảo Mật (Security Tests)

## 1. CSRF Protection (SYS-04)
- Mở DevTools (F12) -> Thẻ Console hoặc dùng Postman/cURL.
- Gửi một request `POST` đến `/cart/add` hoặc `/checkout/process` mà không truyền field `_csrf_token`.
- Kết quả mong đợi: Hệ thống ném Exception 403 Forbidden và từ chối xử lý dữ liệu.

## 2. XSS Protection (SYS-05)
- Vào form đăng ký hoặc cập nhật sản phẩm.
- Nhập tên: `<script>alert('XSS_ATTACK')</script>` hoặc `"><img src=x onerror=alert(1)>`.
- Lưu lại và xem trang hiển thị.
- Kết quả mong đợi: Nội dung được escape an toàn bằng hàm `e()` (`htmlspecialchars`), hiển thị dưới dạng văn bản nguyên bản, tuyệt đối không kích hoạt hộp thoại popup alert.

## 3. SQL Injection Prevention (SYS-07)
- Thử nhập vào thanh tìm kiếm: `' OR '1'='1` hoặc trên URL: `/product/1%20OR%201=1`.
- Kết quả mong đợi: Hệ thống sử dụng PDO Prepared Statements (`:param`), truy vấn an toàn và không gây rò rỉ dữ liệu ngoài ý muốn.

## 4. Chặn File Thực Thi Trong Thư Mục Upload
- Cố gắng truy cập file script trực tiếp nếu có: `http://localhost:8000/uploads/products/shell.php`.
- Kết quả mong đợi: Apache trả về lỗi 403 Forbidden do file `public/uploads/.htaccess` chặn toàn bộ thực thi `.php`.

