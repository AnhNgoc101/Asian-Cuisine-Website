<?php
	if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
	
	include_once "nguyenlieuchinh.php";
	
	include_once "thuvien.php";
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Ẩm thực Hàn, Trung, Nhật </title>
		<meta charset="utf-8" />
		<link rel="stylesheet" type="text/css" href="css/style.css" />
	
		<script type="text/javascript" src="scripts/jquery-1.4.1.js"></script>
		<script type="text/javascript" src="scripts/basic.js"></script>
		
		<script type="text/javascript" src="scripts/ckeditor/ckeditor.js"></script>
		<script type="text/javascript" src="scripts/ckfinder/ckfinder.js"></script>
		
		
		
	</head>
	<body onload="htGio()">
		<div id="TrangWeb">
			<div id="PhanDau">
				
			</div>
			<div id="PhanMenu1">
				<a class = "menu" href="index.php?do=home">Trang chủ</a>  
				
		
			</div>
			<div id="PhanMenu2">
				
		
			</div>
			
			<div id="PhanMenu3">
				<form action="index.php?do=search_xuly" method="post">
					Tìm kiếm: <input type="text" name="search" />
					<input type="submit" name="ok" value="search" />
				</form>
			</div>
			<div id="PhanGiua">
				<div id="BenTrai">
				<h3>Loại món</h3>
					
					<?php

						$sql = "select * from `tbl_loaimon` WHERE 1";
						$danhsach = $connect->query($sql);
						//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
						if (!$danhsach) {
							die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
							exit();
						}
						
					?>
					<div id="menudung">
					  <ul>						
						
							<?php
							
								while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) 
								{
    								echo "<li><a href='index.php?do=monan_loaimon&id_nsx=" . $row['IdLoaiMon'] . "'>" . $row['TenLoaiMon'] . "</a></li>";   
  								}
							?>  
						  
					   </ul>
						
					</div>	
					
					
				
				
<h3>Thông tin </h3>
<ul>
    <?php
    if (isset($_SESSION['TenNguoiDung'])) {
        echo "<li>Xin chào, <strong>" . htmlspecialchars($_SESSION['TenNguoiDung']) . "</strong></li>";
        echo "<li><a href='hoso.php'>Xem hồ sơ</a></li>";  // Link đến trang hồ sơ cá nhân
        echo "<li><a href='dangxuat.php'>Đăng xuất</a></li>";
    } else {
        echo "<li><a href='dangnhap.php'>Đăng nhập</a></li>";
        echo "<li><a href='dangky.php'>Đăng ký</a></li>";
    }
    ?>
</ul>
					
								
					
					
					
				</div>	
				
				<div id="Giua">
					<table border="0" cellspacing="0" width="750" align="center" valign="top">
						<tr>
							<td>
								<?php include 'jquery.php'; ?>
							</td>
						</tr>
					</table>
				
				
					<?php
						
						$do = isset($_GET['do']) ? $_GET['do'] : "home";
						
						include $do . ".php";
					?>
					
					
				</div>
				
			<div id="PhanCuoi">
				<table>
					<tr>
						<td>
							<p>Giới thiệu về quán &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Thực đơn đặc biệt &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Cách đặt món online
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Chính sách giao hàng </p>
				
							<p>Hướng dẫn thanh toán &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Khuyến mãi hiện có &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Câu hỏi thường gặp
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Liên hệ & góp ý</p>
				
							<p>Chi nhánh và địa chỉ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Giờ mở cửa: 8 giờ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
								Giờ đóng cửa : 22 giờ </p>
			
						</td>
						<td >
							&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="images/mangxahoi.PNG" width =  "300" height = "70" />
						</td>
					</tr>
				</table>
				
			</div>
		</div>
	</body>
</html>