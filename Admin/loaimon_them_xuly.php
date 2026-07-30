<?php
	// Lấy thông tin từ FORM
	$TenLoaiMon = $_POST['TenLoaiMon'];
	
	// Kiểm tra
	if(trim($TenLoaiMon) == "")
		ThongBaoLoi("Tên loại món không được bỏ trống!");
	else
	{
		$sql = "INSERT INTO `tbl_loaimon`(`TenLoaiMon`) VALUES ('$TenLoaiMon')";
		$danhsach = $connect->query($sql);
		echo $sql;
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