<?php
// Lấy thông tin từ FORM
$MaNguoiDung = $_POST['MaNguoiDung'];
$MatKhauCu = $_POST['MatKhauCu'];
$MatKhauMoi = $_POST['MatKhauMoi'];
$XacNhanMatKhauMoi = $_POST['XacNhanMatKhauMoi'];

// Kiểm tra các trường nhập liệu cơ bản
if (trim($MatKhauCu) == "") {
    die("Bạn chưa nhập mật khẩu cũ!");
}
if (trim($MatKhauMoi) == "") {
    die("Bạn chưa nhập mật khẩu mới!");
}
if ($MatKhauMoi !== $XacNhanMatKhauMoi) {
    die("Mật khẩu mới và xác nhận mật khẩu không khớp!");
}

// Lấy mật khẩu hiện tại trong CSDL (giả sử mật khẩu được lưu dạng MD5)
$sql = "SELECT MatKhau FROM tbl_nguoidung WHERE MaNguoiDung = $MaNguoiDung";
$result = $connect->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Không tìm thấy người dùng hoặc lỗi truy vấn.");
}

$row = $result->fetch_assoc();

// So sánh mật khẩu cũ đã mã hóa md5 với mật khẩu trong CSDL
if (md5($MatKhauCu) !== $row['MatKhau']) {
    die("Mật khẩu cũ không đúng!");
}

// Mã hóa mật khẩu mới
$MatKhauMoi_MD5 = md5($MatKhauMoi);

// Cập nhật mật khẩu mới vào CSDL
$sql_update = "UPDATE tbl_nguoidung SET MatKhau = '$MatKhauMoi_MD5' WHERE MaNguoiDung = $MaNguoiDung";
$update_result = $connect->query($sql_update);

if (!$update_result) {
    die("Cập nhật mật khẩu mới thất bại: " . $connect->error);
} else {
    echo "Cập nhật mật khẩu thành công!";
}
?>
