<?php
if (!isset($_SESSION)) {
    session_start();
}
include_once "connect.php";
include_once "thuvien.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tendangnhap = isset($_POST['tendangnhap']) ? trim($_POST['tendangnhap']) : '';
    $matkhau = isset($_POST['matkhau']) ? trim($_POST['matkhau']) : '';
    $xacnhan = isset($_POST['xacnhan']) ? trim($_POST['xacnhan']) : '';
    $tennguoidung = isset($_POST['tennguoidung']) ? trim($_POST['tennguoidung']) : '';

    if (empty($tendangnhap) || empty($matkhau) || empty($xacnhan) || empty($tennguoidung)) {
        ThongBaoLoi("Vui lòng điền đầy đủ thông tin.");
    } elseif ($matkhau !== $xacnhan) {
        ThongBaoLoi("Mật khẩu xác nhận không đúng.");
    } else {
        // Kiểm tra tên đăng nhập đã tồn tại chưa
        $sql_check = "SELECT * FROM tbl_nguoidung WHERE TenDangNhap = ?";
        $stmt = $connect->prepare($sql_check);
        $stmt->bind_param("s", $tendangnhap);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            ThongBaoLoi("Tên đăng nhập đã tồn tại.");
        } else {
            $matkhau_mahoa = md5($matkhau);
            $sql_insert = "INSERT INTO tbl_nguoidung (TenDangNhap, MatKhau, TenNguoiDung, QuyenHan)
                           VALUES (?, ?, ?, 2)";
            $stmt = $connect->prepare($sql_insert);
            $stmt->bind_param("sss", $tendangnhap, $matkhau_mahoa, $tennguoidung);

            if ($stmt->execute()) {
                ThongBao("Đăng ký thành công. <a href='dangnhap.php'>Đăng nhập ngay</a>");
            } else {
                ThongBaoLoi("Lỗi khi đăng ký: " . $stmt->error);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title>Đăng ký tài khoản</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #e0f7fa, #fff);
    color: #333;
    padding: 40px 20px;
  }

  form {
    max-width: 420px;
    margin: auto;
    background: #ffffff;
    padding: 30px 35px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 123, 255, 0.2);
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 1.6rem;
    color: #007bff;
    position: relative;
  }

  h2::after {
    content: "";
    display: block;
    width: 60px;
    height: 3px;
    background: #007bff;
    margin: 10px auto 0;
    border-radius: 5px;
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
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s, box-shadow 0.3s;
  }

  input[type="text"]:focus,
  input[type="password"]:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    outline: none;
  }

  input[type="submit"] {
    width: 100%;
    background: linear-gradient(to right, #007bff, #0056b3);
    border: none;
    color: white;
    padding: 12px 0;
    font-size: 1.1rem;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  input[type="submit"]:hover {
    background: linear-gradient(to right, #0056b3, #003d80);
  }

  a {
    color: #007bff;
    text-decoration: none;
    display: inline-block;
    margin-top: 10px;
    text-align: center;
    width: 100%;
  }

  a:hover {
    text-decoration: underline;
  }
</style>

</head>
<body>

<h2>Đăng ký tài khoản</h2>
<form method="post" action="">
  <label for="tennguoidung">Tên người dùng:</label>
  <input type="text" id="tennguoidung" name="tennguoidung" required>

  <label for="tendangnhap">Tên đăng nhập:</label>
  <input type="text" id="tendangnhap" name="tendangnhap" required>

  <label for="matkhau">Mật khẩu:</label>
  <input type="password" id="matkhau" name="matkhau" required>

  <label for="xacnhan">Nhập lại mật khẩu:</label>
  <input type="password" id="xacnhan" name="xacnhan" required>

  <input type="submit" value="Đăng ký">
</form>

</body>
</html>
