<div id="KhungDangKy">
    <h2>Đăng Ký</h2>
    <form action="index.php?do=dangky_xuly" method="post">
        <input type="text" name="HoVaTen" placeholder="Họ và tên" required />
        <input type="text" name="TenDangNhap" placeholder="Tên đăng nhập" required />

        <input type="password" id="password" name="MatKhau" placeholder="Mật khẩu" required />
        <input type="password" id="confirm_password" name="XacNhanMatKhau" placeholder="Nhập lại mật khẩu" required />
        <button type="button" class="toggle" onclick="togglePassword()">Hiển thị mật khẩu</button>
        <input type="submit" value="Đăng ký" />
    </form>
    <div class="footer-link">
        Đã có tài khoản? <a href="index.php?do=dangnhap">Đăng nhập ngay</a>
    </div>
	<script>
    function togglePassword() {
        const pwd1 = document.getElementById("password");
        const pwd2 = document.getElementById("confirm_password");
        const type = pwd1.type === "password" ? "text" : "password";
        pwd1.type = type;
        pwd2.type = type;
    }
</script>
</div>
