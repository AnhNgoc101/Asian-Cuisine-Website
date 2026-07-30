<?php
	$MaND = $_GET['id'];
	$sql = "SELECT * FROM `tbl_nguoidung` WHERE MaNguoiDung = '$MaND'";
	$danhsach = $connect->query($sql);
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC);
?>
<h3>Sửa người dùng</h3>
<form action="index.php?do=nguoidung_sua_xuly" method="post">
	<table class="Form">
		<input type="hidden" name="MaNguoiDung" value="<?php echo $dong['MaNguoiDung']; ?>" />
		<tr>
			<td style="color: blueviolet;">Họ và tên:</td>
			<td><input type="text" name="TenNguoiDung" value="<?php echo $dong['TenNguoiDung']; ?>" /></td>
		</tr>
		<tr>
			<td  style="color: blueviolet;">Tên đăng nhập:</td>
			<td><input type="text" name="TenDangNhap" value="<?php echo $dong['TenDangNhap']; ?>" /></td>
		</tr>
		<tr>
			<td style="color: blueviolet;">Mật khẩu mới:</td>
			<td><input type="password" name="MatKhauMoi" placeholder="(Bỏ trống nếu không đổi)" /></td>
		</tr>
		<tr>
			<td style="color: blueviolet;">Quyền hạn:</td>
			<td>
				<select name="QuyenHan">
					<option value="1" <?php if($dong['QuyenHan']==1) echo "selected"; ?>>Quản trị</option>
					<option value="2" <?php if($dong['QuyenHan']==2) echo "selected"; ?>>Thành viên</option>
				</select>
			</td>
		</tr>
		<tr>
			<td style="color: blueviolet;">Trạng thái:</td>
			<td>
				<select name="Khoa">
					<option value="0" <?php if($dong['Khoa']==0) echo "selected"; ?>>Hoạt động</option>
					<option value="1" <?php if($dong['Khoa']==1) echo "selected"; ?>>Bị khóa</option>
				</select>
			</td>
		</tr>
	</table>
	<input type="submit" value="Cập nhật người dùng" />
</form>