<?php
$connect = new mysqli("localhost", "root", "", "amthuc"); 
if ($connect->connect_error) {
    die("Kết nối CSDL thất bại: " . $connect->connect_error);
}
$connect->set_charset("utf8mb4");
?>