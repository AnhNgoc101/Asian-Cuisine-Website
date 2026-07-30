<h3>Đổi mật khẩu</h3>
<form action="index.php?do=doimatkhau_xuly" method="post">
	<table class="Form">
		<input type="hidden" value="<?php echo $_SESSION['MaND']; ?>" name="MaNguoiDung" />
		<tr>
			<td style="color: red;">Mật khẩu cũ:</td>
			<td><input type="password" name="MatKhauCu" /></td>
		</tr>
		<tr>
			<td style="color: red;">Mật khẩu mới:</td>
			<td><input type="password" name="MatKhauMoi" /></td>
		</tr>
		<tr>
			<td style="color: red;">Xác nhận mật khẩu mới:</td>
			<td><input type="password" name="XacNhanMatKhauMoi" /></td>
		</tr>
	</table>
	
	<input type="submit" value="Cập nhật mật khẩu" />
</form>