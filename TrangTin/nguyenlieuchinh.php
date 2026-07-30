<?php
    header("Content-type: text/html; charset=utf-8");
    $servername = "localhost";
    $username   = "root";
    $password   = "";
	$dbname     = "amthuc";
    
    $connect = new mysqli($servername, $username, $password, $dbname);   
    
    // Nếu kết nối bị lỗi thì xuất báo lỗi và thoát
    if ($connect->connect_error) {
        die("Không kết nối: " . $connect->connect_error); // Đã sửa $conn thành $connect
    }   
    
    // Thiết lập bảng mã UTF-8
    $connect->set_charset("utf8mb4");
?>