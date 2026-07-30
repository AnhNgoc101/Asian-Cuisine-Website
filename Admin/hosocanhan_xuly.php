<?php
    // Giả sử bạn đã có kết nối $connect trước đó

    // Lấy dữ liệu từ form
    $MaNguoiDung = $_POST['MaNguoiDung'];
    $HoVaTen = $_POST['HoVaTen'];

    // Kiểm tra dữ liệu
    if(trim($HoVaTen) == "") {
        ThongBaoLoi("Họ và tên không được bỏ trống!");
    } else {
        // Câu lệnh cập nhật tên người dùng
        $sql = "UPDATE tbl_nguoidung SET TenNguoiDung = '$HoVaTen' WHERE MaNguoiDung = $MaNguoiDung";

        $danhsach = $connect->query($sql);

        if (!$danhsach) {
            die("Không thể thực hiện câu lệnh SQL: " . $connect->connect_error);
            exit();
        } else {
            // Cập nhật session để phần hiển thị tên mới lên luôn
            $_SESSION['HoTen'] = $HoVaTen;

            ThongBao("Cập nhật hồ sơ thành công!");
        }
    }
?>
