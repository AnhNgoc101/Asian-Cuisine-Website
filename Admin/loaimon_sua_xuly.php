<?php
	// Lấy thông tin từ FORM
	$IdLoaiMon = $_POST['IdLoaiMon'];
	$TenLoaiMon = $_POST['TenLoaiMon'];
	
	// Kiểm tra
	if(trim($TenLoaiMon) == "")
		ThongBaoLoi("Tên Loại món không được bỏ trống!");
	else
	{
		$sql = "update `tbl_loaimon` SET `TenLoaiMon` = '$TenLoaiMon' WHERE `IdLoaiMon` = $IdLoaiMon";
		$danhsach = $connect->query($sql);
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}
		else
		{
			header("Location: index.php?do=loaimon");
		}
		
		
	}
?>