<?php
if (!isset($_SESSION)) session_start();
include_once "connect.php";
header('Content-Type: text/html; charset=utf-8');

if (!isset($_SESSION['IdNguoiDung'])) {
    header("Location: dangnhap.php");
    exit();
}

$MaNguoiDung = intval($_POST['MaNguoiDung']);
$TenNguoiDung = trim($_POST['TenNguoiDung']);
$TenDangNhap  = trim($_POST['TenDangNhap']);
$MatKhauCu    = trim($_POST['MatKhauCu']);
$MatKhauMoi   = trim($_POST['MatKhauMoi']);

// 1. Lấy mật khẩu hiện tại từ DB
$sql0 = "SELECT MatKhau FROM tbl_nguoidung WHERE MaNguoiDung = ?";
$stmt0 = $connect->prepare($sql0);
$stmt0->bind_param("i", $MaNguoiDung);
$stmt0->execute();
$stmt0->bind_result($hashedPassword);
$stmt0->fetch();
$stmt0->close();

// 2. Kiểm tra mật khẩu cũ
if (md5($MatKhauCu) !== $hashedPassword) {
    echo "<script>alert('Mật khẩu cũ không đúng.'); window.history.back();</script>";
    exit();
}

// 3. Chuẩn bị câu UPDATE
if ($MatKhauMoi !== '') {
    $newHashed = md5($MatKhauMoi);
    $sql = "UPDATE tbl_nguoidung SET TenNguoiDung=?, TenDangNhap=?, MatKhau=? WHERE MaNguoiDung=?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sssi", $TenNguoiDung, $TenDangNhap, $newHashed, $MaNguoiDung);
} else {
    $sql = "UPDATE tbl_nguoidung SET TenNguoiDung=?, TenDangNhap=? WHERE MaNguoiDung=?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("ssi", $TenNguoiDung, $TenDangNhap, $MaNguoiDung);
}

// 4. Thực thi và phản hồi
if ($stmt->execute()) {
    $_SESSION['TenNguoiDung'] = $TenNguoiDung;
    $_SESSION['TenDangNhap']  = $TenDangNhap;
    echo "<script>alert('Cập nhật thành công!'); window.location.href='hoso.php';</script>";
} else {
    echo "<script>alert('Lỗi: ". addslashes($connect->error) ."'); window.history.back();</script>";
}
$stmt->close();
?>
