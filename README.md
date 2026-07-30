# 🍜 Asian Cuisine Website

# 🍜 Asian Cuisine Website

Hệ thống Website giới thiệu, quảng bá và quản lý văn hóa ẩm thực đặc trưng của các quốc gia Châu Á. Dự án cung cấp giao diện trực quan cho người dùng khám phá món ăn, tìm kiếm công thức chế biến và hỗ trợ quản trị viên quản lý danh mục ẩm thực hiệu quả.

---

## 🛠️ Công Nghệ Sử Dụng

* **Language:** PHP 8.0+
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, FontAwesome
* **Database:** MySQL / MariaDB (`amthuc.sql`)
* **Architecture:** MVC / Modular PHP Design

---

## 📸 Giao Diện Ứng Dụng

| Trang Chủ Client | Chi Tiết Món Ăn |
| :---: | :---: |
| ![Giao diện Client](screenshots/giao%20diện%20client.jpg) | ![Chi tiết món ăn](screenshots/chi%20tiết%20món%20ăn.jpg) |

| Quản Lý Danh Sách Món Ăn | Quản Lý Người Dùng |
| :---: | :---: |
| ![Danh sách món ăn](screenshots/danh%20sách%20món%20ăn.jpg) | ![Danh sách người dùng](screenshots/danh%20sách%20người%20dùng.jpg) |

---

## ✨ Tính Năng Chính

## 🍚 1. Trang Người Dùng (Client)
* **Khám phá Ẩm thực:** Xem danh sách món ăn theo từng quốc gia (Việt Nam, Nhật Bản, Hàn Quốc, Thái Lan...).
* **Chi tiết Món ăn:** Hiển thị hình ảnh, mô tả văn hóa, nguyên liệu và hướng dẫn chế biến.
* **Tìm kiếm & Lọc:** Tìm kiếm món ăn theo tên, quốc gia hoặc danh mục món (Món nước, Món nướng, Tráng miệng).
* **Bình luận & Đánh giá:** Người dùng tương tác, để lại nhận xét và đánh giá cho từng món ăn.

## 🛡️ 2. Trang Quản Trị (Admin Panel)
* **Bảng điều khiển (Dashboard):** Thống kê tổng số món ăn, quốc gia và lượt tương tác.
* **Quản lý Món ăn:** Thêm, sửa, xóa thông tin món ăn, hình ảnh đại diện và bài viết giới thiệu.
* **Quản lý Danh mục & Quốc gia:** Cập nhật các khu vực ẩm thực và phân loại món.
* **Quản lý Tương tác:** Duyệt và kiểm duyệt bình luận của người dùng trên hệ thống.

---

## 📁 Cấu Trúc Cơ Sở Dữ Liệu

* **`users`**: Quản lý tài khoản người dùng và quản trị viên (`role`).
* **`categories` & `countries`**: Danh mục phân loại món ăn và danh sách quốc gia.
* **`dishes`**: Lưu trữ chi tiết món ăn, công thức, hình ảnh và bài viết liên quan.
* **`comments`**: Lưu trữ nhật ký bình luận và đánh giá của người dùng.

---

## 🚀 Hướng Dẫn Cài Đặt Local

### Bước 1: Môi trường & Mã nguồn
1. Cài đặt XAMPP (PHP & MySQL).
2. Tải/Clone project vào thư mục: `C:\xampp\htdocs\amthuc`

### Bước 2: Cơ sở dữ liệu
1. Truy cập `http://localhost/phpmyadmin`
2. Tạo CSDL tên: `amthuc` (utf8mb4_unicode_ci).
3. Import file `amthuc.sql` từ thư mục gốc của dự án.

### Bước 3: Truy cập ứng dụng
* **Trang người dùng:** `http://localhost/amthuc/`
* **Trang quản trị:** `http://localhost/amthuc/admin/`
  * *Tài khoản Admin mặc định:* `admin` / `123`

---

## 💡 Thách Thức Kỹ Thuật & Bài Học

* **Tối ưu trải nghiệm hình ảnh:** Xử lý upload và nén hình ảnh chất lượng cao giúp trang web tải mượt mà.
* **Bài học:** Nâng cao tư duy thiết kế cơ sở dữ liệu phân cấp theo quốc gia/thể loại và phát triển giao diện responsive chuẩn trải nghiệm người dùng.