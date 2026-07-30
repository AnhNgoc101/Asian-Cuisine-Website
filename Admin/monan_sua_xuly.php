<?php
	// Lấy thông tin từ FORM
	$IdMonAn = $_POST['IdMonAn']; 
	$MaMonAn = $_POST['MaMonAn'];
	$IdLoaiMon = $_POST['IdLoaiMon'];
	$TenMonAn = $_POST['TenMonAn'];
	$MoTa = $_POST['MoTa'];
	$DonGia = $_POST['DonGia'];
	$SoLuong = $_POST['SoLuong'];
	$TiLeGiamGia = $_POST['TiLeGiamGia'];
	$NguyenLieuChinh = $_POST['NguyenLieuChinh'];	
	// Kiểm tra
	if(trim($MaMonAn) == "")
		ThongBaoLoi("Mã món ăn không được bỏ trống!");
	elseif(trim($IdLoaiMon) == "")
		ThongBaoLoi("Chưa chọn loại món!");
	elseif(trim($TenMonAn) == "")
		ThongBaoLoi("Tên món ăn không được bỏ trống!");
	elseif(trim($MoTa) == "")
		ThongBaoLoi("Mô tả không được bỏ trống!");
	elseif(trim($DonGia) == "")
		ThongBaoLoi("Đơn giá không được bỏ trống!");
	elseif(trim($SoLuong) == "")
		ThongBaoLoi("Số lượng không được bỏ trống!");
	elseif(trim($TiLeGiamGia) == "")
		ThongBaoLoi("Tỉ lệ giảm giá không được bỏ trống!");
	elseif(trim($NguyenLieuChinh) == "")
		ThongBaoLoi("Nguyên liệu chính không được bỏ trống!");
	else
	{	
		$sql = "update	tbl_monan
				SET		MaMonAn = '$MaMonAn',
						TenMonAn = '$TenMonAn',
						IdLoaiMon = '$IdLoaiMon',
						DonGia = $DonGia,
						MoTa = '$MoTa',
						SoLuong = $SoLuong,
						TiLeGiamGia = $TiLeGiamGia,
						NguyenLieuChinh = '$NguyenLieuChinh'
				WHERE	IdMonAn = $IdMonAn";
		
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		else
		{
			ThongBao("Chỉnh sửa bài viết thành công!");
		}		
		
	}
?>