<?php
	// Lấy thông tin từ FORM
	$MaMonAn = $_POST['MaMonAn'];
	$TenMonAn = $_POST['TenMonAn'];
	$IdLoaiMon = $_POST['IdLoaiMon'];
	$MoTa = $_POST['MoTa'];	
	$DonGia = $_POST['DonGia'];
	$SoLuong = $_POST['SoLuong'];
	$TiLeGiamGia = $_POST['TiLeGiamGia'];
	$NguyenLieuChinh = $_POST['NguyenLieuChinh'];
	
	
	// Kiểm tra
	if(trim($MaMonAn) == "")
		ThongBaoLoi("Mã IdLoaiMon không được bỏ trống!");
	elseif(trim($IdLoaiMon) == "")
		ThongBaoLoi("Chưa chọn loại món!");
	elseif(trim($TenMonAn) == "")
		ThongBaoLoi("Tên IdLoaiMon không được bỏ trống!");
	elseif(trim($MoTa) == "")
		ThongBaoLoi("Mô tả không được bỏ trống!");
	elseif(trim($NguyenLieuChinh) == "")
		ThongBaoLoi("Nguyên liệu chính không được bỏ trống!");
	elseif(trim($TiLeGiamGia) == "" || !(is_numeric($TiLeGiamGia)))
		ThongBaoLoi("Tỉ lệ giảm giá không được bỏ trống và phải là số!");
	elseif(trim($DonGia) == "" || !(is_numeric($DonGia)))
		ThongBaoLoi("Đơn giá không được bỏ trống và phải là số!");
	elseif(trim($SoLuong) == "" || !(is_numeric($SoLuong)))
		ThongBaoLoi("Số lượng không được bỏ trống và phải là số!");
	
	else
	{
		//Lưu tập tin upload vào thư mục hinhanh
		$target_path = "images/";
		$target_path1 = "../TrangTin/images/";
		 
		$target_path = $target_path . basename($_FILES['HinhAnh']['name']);
		$target_path1 = $target_path1 . basename($_FILES['HinhAnh']['name']);
		
		
		if (move_uploaded_file($_FILES['HinhAnh']['tmp_name'], $target_path))
		{
			echo "";
			//echo "Tập tin " . basename($_FILES['HinhAnh']['name']) . " đã được upload.<br/>";			
		}
			
		else
			echo "Tập tin upload không thành công.<br/>";		
		
		copy($target_path, $target_path1);
		

		$MaNguoiDung = $_SESSION['MaND'];
				
		
		$sql = "insert into `tbl_monan`(`MaMonAn`, `TenMonAn`, `IdLoaiMon`, `HinhAnh`, `DonGia`, `MoTa`, `SoLuong`, `TiLeGiamGia`, `NguyenLieuChinh`, `LuotXem`)
				VALUES ('$MaMonAn', '$TenMonAn', $IdLoaiMon,'$target_path', $DonGia, '$MoTa', $SoLuong, $TiLeGiamGia, '$NguyenLieuChinh', 0)";
		
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		else
		{
			ThongBao("Thêm món ăn thành công!");
		}
		
		
		
	}
?>