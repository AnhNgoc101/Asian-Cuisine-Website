<?php
	$IdMonAn = $_GET['id_sp'];
	
	$sql = "SELECT *
			FROM tbl_monan A, tbl_loaimon B
			WHERE A.IdLoaiMon = B.IdLoaiMon AND A.IdMonAn = $IdMonAn";
	
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
	
	// Tăng lượt xem
	$sql = "UPDATE tbl_monan SET LuotXem = LuotXem + 1 WHERE IdMonAn = $IdMonAn";
	$truyvan_luotxem = $connect->query($sql);
	
	
	$giaban = $dong['DonGia'] - (($dong['TiLeGiamGia'] /100) * $dong['DonGia']);
	
?>
<table>
	<tr> 
		<td>
			<h3><?php echo $dong['TenMonAn']; ?></h3>
			<p class="TomTat">Loại món: <?php echo $dong['TenLoaiMon']; ?></p>
			<p class="TomTat">Giá gốc:<span class="dongia"><?php echo number_format($dong['DonGia']); ?> đ</span></p>
			<p class="TomTat">Giá bán: <span class="giaban"><?php echo number_format($giaban); ?> đ</p>
			<p class="TomTat">Số lượng: <?php echo $dong['SoLuong']; ?></p>
			<p class="TomTat">Tỉ lệ giảm giá: <?php echo $dong['TiLeGiamGia']; ?></p>
			<p><?php echo    "<img width=\"400\" src=" . $dong["HinhAnh"] . ">"; ?></p>			
		</td>
		<td>
			<img src="images/dathang.jpg" width =  "280" height = "50"/>
			
		</td>
		<tr>
			<td colspan="2">
				<h4 >Nguyên liệu chính:</h4>
				<p class="NoiDung"><?php echo $dong['NguyenLieuChinh']; ?></p>
				<h4 >Mô tả món ăn:</h4>
				<p class="NoiDung"><?php echo $dong['MoTa']; ?></p>
			</td>
		</tr>
	</tr>
</table>

<p>..................................................................................................</p>
<h3>Món ăn cùng loại </h3>
<?php  
	
	include "monan_loaimon.php";
?>