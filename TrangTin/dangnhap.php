<?php
header('Content-Type: text/html; charset=utf-8');
if (!isset($_SESSION)) {
    session_start();
}
include_once "connect.php";
include_once "thuvien.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tendangnhap = isset($_POST['tendangnhap']) ? trim($_POST['tendangnhap']) : '';
    $matkhau = isset($_POST['matkhau']) ? trim($_POST['matkhau']) : '';

    if (empty($tendangnhap) || empty($matkhau)) {
        ThongBaoLoi("Vui lòng nhập đầy đủ thông tin.");
    } else {
        $matkhau_mahoa = md5($matkhau);

        $sql = "SELECT * FROM tbl_nguoidung WHERE TenDangNhap = ? AND MatKhau = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param("ss", $tendangnhap, $matkhau_mahoa);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $_SESSION['IdNguoiDung'] = $row['MaNguoiDung'];

            $_SESSION['TenDangNhap'] = $row['TenDangNhap'];
            $_SESSION['TenNguoiDung'] = $row['TenNguoiDung'];
            $_SESSION['QuyenHan'] = $row['QuyenHan'];

            echo "<script>alert('Đăng nhập thành công!'); window.location.href='index.php';</script>";
            exit();
        } else {
            ThongBaoLoi("Sai tên đăng nhập hoặc mật khẩu.");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Đăng nhập</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(120deg, #f0f8ff, #e6f2ff);
    color: #333;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  form {
    width: 100%;
    max-width: 420px;
    background: #fff;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    animation: fadeIn 0.6s ease-in-out;
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 700;
    color: #007bff;
    font-size: 26px;
  }

  label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }

  input[type="text"]:focus,
  input[type="password"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
    outline: none;
  }

  input[type="submit"] {
    width: 100%;
    background-color: #007bff;
    border: none;
    color: white;
    padding: 14px 0;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  input[type="submit"]:hover {
    background-color: #0056b3;
    transform: translateY(-1px);
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

</head>
<body>


<form method="post" action="">
<h2>Đăng nhập</h2>
  <label for="tendangnhap">Tên đăng nhập:</label>
  <input type="text" id="tendangnhap" name="tendangnhap" required>

  <label for="matkhau">Mật khẩu:</label>
  <input type="password" id="matkhau" name="matkhau" required>

  <input type="submit" value="Đăng nhập">
</form>

</body>
</html>
