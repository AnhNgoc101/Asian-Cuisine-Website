<?php
    header("Content-type: text/html; charset=utf-8");
    
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "amthuc"; 
    
    // Khởi tạo kết nối
    $connect = new mysqli($servername, $username, $password, $dbname);  
    
    // Kiểm tra kết nối
    if ($connect->connect_error) {
        die("Kết nối thất bại: " . $connect->connect_error);
    }   
    
    // Thiết lập bảng mã UTF-8 để không bị lỗi font tiếng Việt
    $connect->set_charset("utf8mb4");
?>