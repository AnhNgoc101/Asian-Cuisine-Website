<?php
	$MaMA = $_GET['id'];
	
	$sql = "delete from `tbl_monan` where MaMonAn = '$MaMA'";
	$danhsach = $connect->query($sql);
	
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	else
	{
		header("Location: index.php?do=monan");
	}	
	
?>

