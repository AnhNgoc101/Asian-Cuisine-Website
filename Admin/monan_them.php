<h3>Thêm Món Ăn Mới</h3>
<form enctype="multipart/form-data"  action="index.php?do=monan_them_xuly" method="post">
	<table class="FormDangBaiViet">
		<tr>
			<td>
				<span class="MyFormLabel">Mã món ăn:</span>
				<input type="text" name="MaMonAn" size = " 60" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Tên món ăn:</span>
				<input type="text" name="TenMonAn" size = " 60" />
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Loại Món:</span>
				<select name="IdLoaiMon">
					<option value="">-- Chọn --</option>
					<?php
						$sql = "SELECT * FROM `tbl_loaimon` WHERE 1 ORDER BY TenLoaiMon";
						$danhsach = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$danhsach) {
							die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
							exit();
						}

						
						while ($dong = $danhsach->fetch_array(MYSQLI_ASSOC)) 
						{
							echo "<option value='" . $dong['IdLoaiMon'] . "'>" 
							.$dong['TenLoaiMon'] . "</option>";
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Mô Tả:</span>
				<textarea name="MoTa" cols="50"></textarea>
			</td>
		</tr>
		<tr>        
			<td>Hình ảnh<input type="file" name="HinhAnh"></td>
		</tr>		
		
		<tr>
       
			<td>Đơn Giá<input type="text" name="DonGia" size="50"></td>
		</tr>
		<tr>
       
			<td>Số Lượng<input type="text" name="SoLuong" size="50"></td>
		</tr>
		<tr>
       
			<td>Tỉ Lệ Giảm Giá<input type="text" name="TiLeGiamGia" size="50"></td>
		</tr>
		<tr>
			<td>
				<span class="MyFormLabel">Nguyên liệu chính:</span>
				
				<textarea name="NguyenLieuChinh" id="NguyenLieuChinh"></textarea>				
				<script>CKEDITOR.replace('NguyenLieuChinh');</script>
				
			</td>
		</tr>
		    

	</table>
	
	<input type="submit" value="Đăng bài" />
</form>