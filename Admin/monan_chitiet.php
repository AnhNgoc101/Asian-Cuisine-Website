<?php
	$MaMA = $_GET['id'];
	
	$sql = "SELECT *
			FROM tbl_monan A, tbl_loaimon B
			WHERE A.IdLoaiMon = B.IdLoaiMon AND A.MaMonAn = '$MaMA'";

	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
	
	// Tăng lượt xem
	$sql = "update tbl_monan set LuotXem = LuotXem + 1 WHERE MaMonAn = '$MaMA'";
	$truyvan_luotxem = $connect->query($sql);
	
	
?>
<h3><?php echo $dong['TenMonAn']; ?></h3>

<p class="TomTat">Loại món: <?php echo $dong['TenLoaiMon']; ?></p>
<p class="TomTat">Đơn giá: <?php echo $dong['DonGia']; ?></p>
<p class="TomTat">Số lượng: <?php echo $dong['SoLuong']; ?></p>
<p class="TomTat">Tỉ lệ giảm giá: <?php echo $dong['TiLeGiamGia']; ?></p>
<p><?php echo    "<td colspan=\"2\"><img width=\"200\" src=" . $dong["HinhAnh"] . "></td>"; ?></p>
<h4 >Nguyên liệu chính:</h4>
<p class="NoiDung"><?php echo $dong['NguyenLieuChinh']; ?></p>




