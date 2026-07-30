<?php
    $MaND = $_GET['id'];
    $sql = "DELETE FROM tbl_nguoidung WHERE MaNguoiDung = $MaND";

    $ketqua = $connect->query($sql);
    if (!$ketqua) {
        die("Không thể thực hiện lệnh xóa: " . $connect->connect_error);
    } else {
        echo "<script>alert('Xóa người dùng thành công!'); window.location='index.php?do=nguoidung';</script>";
    }
?>
