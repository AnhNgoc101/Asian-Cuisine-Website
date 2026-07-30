<?php
	$MaMA = $_GET['id'];
	$sql = "select * from `tbl_monan` where MaMonAn = '$MaMA'";
	
	$danhsach = $connect->query($sql);
	//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
	if (!$danhsach) {
		die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
		exit();
	}
	
	$dong = $danhsach->fetch_array(MYSQLI_ASSOC)
?>
<h3>Sửa món ăn</h3>
<form action="index.php?do=monan_sua_xuly" method="post">
	<table class="FormDangBaiViet">
		
		<input type="hidden" name="IdMonAn" value="<?php echo $dong['IdMonAn']; ?>" />
		<tr>
			<td>
				<span class="MyFormLabel">Mã món ăn:</span>
				<input type="text" name="MaMonAn" value="<?php echo $dong['MaMonAn']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Tên món ăn:</span>
				<input type="text" name="TenMonAn" value="<?php echo $dong['TenMonAn']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Loại món:</span>
				<select name="IdLoaiMon">
					<option value="">-- Chọn --</option>
					<?php
						$sql = "select * from `tbl_loaimon` where 1 ORDER BY TenLoaiMon";
						$danhsach = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$danhsach) {
							die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
							exit();
						}
						
						while($dong_nsx = $danhsach->fetch_array(MYSQLI_ASSOC))
						{
							if($dong['IdLoaiMon'] == $dong_nsx['IdLoaiMon'])
								echo "<option value='" . $dong_nsx['IdLoaiMon'] . "' selected='selected'>" . $dong_nsx['TenLoaiMon'] . "</option>";
							else
								echo "<option value='" . $dong_nsx['IdLoaiMon'] . "'>" . $dong_nsx['TenLoaiMon'] . "</option>";
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Mô tả:</span>
				<textarea name="MoTa"><?php echo $dong['MoTa']; ?></textarea>
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Đơn giá</span>
				<input type="text" name="DonGia" value="<?php echo $dong['DonGia']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Số lượng</span>
				<input type="text" name="SoLuong" value="<?php echo $dong['SoLuong']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Tỉ lệ giảm giá</span>
				<input type="text" name="TiLeGiamGia" value="<?php echo $dong['TiLeGiamGia']; ?>" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Nguyên liệu chính:</span>
				<textarea name="NguyenLieuChinh" id="NguyenLieuChinh"><?php echo $dong['NguyenLieuChinh']; ?></textarea>
				<script type="text/javascript">
					var editor = CKEDITOR.replace('NguyenLieuChinh');
					
					CKFinder.setupCKEditor(editor, '/trangtin_v0.6/scripts/ckfinder/');
				</script>
			</td>
		</tr>
	</table>
	
	<input type="submit" value="Cập nhật" />
</form>