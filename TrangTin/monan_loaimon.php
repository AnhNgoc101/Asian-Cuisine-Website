

<?php

// Lấy mã lĩnh vực
		 
		
		if(isset($_GET["limit"]) == true)
		{
			$_SESSION['limit'] += 3;
		}
		else
		{
			$_SESSION['limit'] = 6;
		}
		$limit_ok =  $_SESSION['limit'];
		//echo $limit_ok;
		
		$IdLoaiMon = $_GET["id_nsx"];

		$sql1 =  "select * from tbl_loaimon where IdLoaiMon='" . $IdLoaiMon . "'"; 
		$danhsach1 = $connect->query($sql1);
		$row1 = $danhsach1->fetch_array(MYSQLI_ASSOC);
    
        $sql2 =  "select * from tbl_monan where IdLoaiMon='" . $IdLoaiMon . "' ORDER by `IdMonAn` DESC  LIMIT 0, ".$limit_ok; 
		
		$danhsach = $connect->query($sql2);
		
		//Nếu kết quả kết nối không được thì xuất báo lỗi và thoát
		if (!$danhsach) {
			die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
			exit();
		}


		$sql3 =  "select * from tbl_monan where IdLoaiMon='" . $IdLoaiMon . "'"; 
		$danhsach2 = $connect->query($sql3);
		$count_sp_nsx = mysqli_num_rows($danhsach2);		
		
		
		while ($row = $danhsach->fetch_array(MYSQLI_ASSOC)) 		
		{				
			$giaban = $row['DonGia'] - (($row['TiLeGiamGia'] /100) * $row['DonGia']);
			echo "<div class='khungsanpham'>";
				echo "<div class='card'>";					
					echo "<a href='index.php?do=monan_chitiet&id_sp=" . $row['IdMonAn'] . "&id_nsx=" . $row['IdLoaiMon'] . "'>";
						echo "<img class='hinhanhphim' src=" . $row["HinhAnh"] . "  style='width: 190px; height: 140px;'>";
						echo "<span class='tenphim' ></span> <br />";
					echo "</a>";
					echo "<span class=\"luotxem\">". $row['LuotXem'] ." lượt xem </span><span class=\"giaban\">". number_format($giaban)." đ</span>";
					echo "<br /><span class=\"luotxem\"></span><span class=\"dongia\">". number_format($row['DonGia'])." đ</span>";
				echo "</div>";
				echo "<p><a  href='index.php?do=monan_chitiet&id_sp=" . $row['IdMonAn'] . "&id_nsx=" . $row['IdLoaiMon'] . "'>" . $row['TenMonAn'] . "</a></p>";
				
			echo "</div>";
			
		}
		


		if($count_sp_nsx > $_SESSION['limit'])
		{
			echo "<h3 class=\"xemthem\"><a href='index.php?do=monan_loaimon&id_nsx=" . $row1['IdLoaiMon'] . "&limit=ok'>Xem thêm các món ăn của <b>". $row1['TenLoaiMon']."</b></a></h3></td>";
		
		}

						
	
?>

</table>