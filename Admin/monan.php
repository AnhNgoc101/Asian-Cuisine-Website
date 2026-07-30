<?php
	$sql = "select *
			from tbl_monan A, tbl_loaimon B
			where A.IdLoaiMon = B.IdLoaiMon ORDER by `IdMonAn` DESC";
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
?>
<h3>Danh sách món ăn</h3>
<table class="DanhSach">
	<tr>
		<th>STT</th>
		<th>Mã món ăn</th>
		<th>Tên món ăn</th>
		<th>Loại món</th>
		<th>Hình ảnh</th>
		<th colspan="2">Hành động</th>
	</tr>
	<?php
		$stt = 1;
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) {	
			echo "<tr>";
				echo "<td>" . $stt . "</td>";
				echo "<td>" . $dong['MaMonAn'] . "</td>";
				echo "<td><a href='index.php?do=monan_chitiet&id=" . $dong['MaMonAn'] . "'>" . $dong['TenMonAn'] . "</a></td>";
				echo "<td>" . $dong['TenLoaiMon'] . "</td>";
				echo "<td><img src='".$dong['HinhAnh']."' width='100'/></td>";

				echo "<td align='center'><a href='index.php?do=monan_sua&id=" . $dong['MaMonAn'] . "'><img src='images/edit.png' /></a></td>";
				echo "<td align='center'><a href='index.php?do=monan_xoa&id=" . $dong['MaMonAn'] . "' onclick='return confirm(\"Bạn có muốn xóa bài viết " . $dong['TenMonAn'] . " không?\")'><img src='images/delete.png' /></a></td>";
			echo "</tr>";
			$stt++;
		}
	?>
</table>

<a href="index.php?do=monan_them">Thêm món ăn</a>