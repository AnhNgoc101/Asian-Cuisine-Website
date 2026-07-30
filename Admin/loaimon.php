<?php
	$sql = "select * from`tbl_loaimon` WHERE 1";
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
?>
<h3>Danh sách chủ đề</h3>
<table class="DanhSach">
	<tr>
		<th width="30%">ID loại món</th>
		<th width="55%">Tên loại món</th>
		<th width="15%" colspan="2">Hành động</th>
	</tr>
	<?php
		while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) {		
			echo "<tr  bgcolor='#ffffff' onmouseover='this.style.background=\"#dee3e7\"' onmouseout='this.style.background=\"#ffffff\"'>";
				echo "<td>" . $dong["IdLoaiMon"] . "</td>";
				echo "<td>" . $dong["TenLoaiMon"] . "</td>";
				echo "<td align='center'><a href='index.php?do=loaimon_sua&id=" . $dong["IdLoaiMon"] . "'><img src='images/edit.png' /></a></td>";
				echo "<td align='center'><a href='index.php?do=loaimon_xoa&id=" . $dong["IdLoaiMon"] . "' onclick='return confirm(\"Bạn có muốn xóa chủ đề " . $dong['TenLoaiMon'] . " không?\")'><img src='images/delete.png' /></a></td>";
			echo "</tr>";
		}
	?>
</table>
	
<a href="index.php?do=loaimon_them">Thêm mới loại món </a>
</form>