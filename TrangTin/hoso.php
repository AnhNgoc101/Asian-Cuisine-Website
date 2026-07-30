<?php
if (!isset($_SESSION)) session_start();
include_once "connect.php";
include_once "thuvien.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['IdNguoiDung'])) {
    header("Location: dangnhap.php");
    exit();
}

$MaNguoiDung = $_SESSION['IdNguoiDung'];
$sql = "SELECT TenNguoiDung, TenDangNhap FROM tbl_nguoidung WHERE MaNguoiDung = ?";
$stmt = $connect->prepare($sql);
$stmt->bind_param("i", $MaNguoiDung);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "Không tìm thấy hồ sơ người dùng.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Hồ sơ cá nhân</title>
 <style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #f0f2f5, #e0ecff);
    margin: 0;
    padding: 0;
  }
  .container {
    max-width: 480px;
    margin: 60px auto;
    padding: 30px 40px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease;
  }
  h2 {
    text-align: center;
    color: #007bff;
    font-weight: 700;
    margin-bottom: 30px;
  }
  label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
  }
  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
  }
  input[type="text"]:focus,
  input[type="password"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
    outline: none;
  }
  input[type="submit"] {
    width: 100%;
    padding: 14px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  input[type="submit"]:hover {
    background: #0056b3;
  }
  .back-link {
    text-align: center;
    margin-top: 20px;
  }
  .back-link a {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
  }
  .back-link a:hover {
    text-decoration: underline;
  }
</style>

</head>
<body>
  <div class="container">
    <h2>Hồ sơ cá nhân</h2>
    <form action="hoso_xuly.php" method="post">
      <input type="hidden" name="MaNguoiDung" value="<?php echo htmlspecialchars($MaNguoiDung); ?>">

      <label for="TenNguoiDung">Tên người dùng:</label>
      <input type="text" id="TenNguoiDung" name="TenNguoiDung"
             value="<?php echo htmlspecialchars($user['TenNguoiDung']); ?>" required>

      <label for="TenDangNhap">Tên đăng nhập:</label>
      <input type="text" id="TenDangNhap" name="TenDangNhap"
             value="<?php echo htmlspecialchars($user['TenDangNhap']); ?>" required>

      <label for="MatKhauCu">Mật khẩu cũ:</label>
      <input type="password" id="MatKhauCu" name="MatKhauCu" placeholder="Nhập mật khẩu hiện tại" required>

      <label for="MatKhauMoi">Mật khẩu mới:</label>
      <input type="password" id="MatKhauMoi" name="MatKhauMoi" placeholder="Nhập mật khẩu mới">

      <input type="submit" value="Cập nhật">
    </form>
    <div class="back-link">
      <a href="index.php?do=home">← Quay lại trang chủ</a>
    </div>
  </div>
</body>
</html>
