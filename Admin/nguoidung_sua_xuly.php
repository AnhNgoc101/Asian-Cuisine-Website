<?php
	$MaNguoiDung = $_POST['MaNguoiDung'];
	$TenNguoiDung = trim($_POST['TenNguoiDung']);
	$TenDangNhap = trim($_POST['TenDangNhap']);
	$MatKhauMoi = trim($_POST['MatKhauMoi']);
	$QuyenHan = $_POST['QuyenHan'];
	$Khoa = $_POST['Khoa'];

	if ($TenNguoiDung == "" || $TenDangNhap == "") {
		ThongBaoLoi("Tên người dùng và tên đăng nhập không được để trống!");
	} else {
		$sql = "UPDATE tbl_nguoidung SET 
				TenNguoiDung = '$TenNguoiDung', 
				TenDangNhap = '$TenDangNhap',
				QuyenHan = '$QuyenHan',
				Khoa = '$Khoa'";

		if ($MatKhauMoi != "") {
			$MatKhauMoi_MaHoa = md5($MatKhauMoi); // Có thể thay bằng hàm băm an toàn hơn như password_hash
			$sql .= ", MatKhau = '$MatKhauMoi_MaHoa'";
		}

		$sql .= " WHERE MaNguoiDung = '$MaNguoiDung'";

		$kq = $connect->query($sql);
		if (!$kq) {
			die("Không thể cập nhật dữ liệu: " . $connect->connect_error);
		} else {
			ThongBao("Đã cập nhật người dùng thành công!");
		}
	}
?>
