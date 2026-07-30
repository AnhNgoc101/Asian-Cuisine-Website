<div id="KhungDangKy">
    <h2>Thêm Người Dùng</h2>
    <form action="index.php?do=dangky_xuly" method="post">
        <input type="text" name="HoVaTen" placeholder="Họ và tên" required />
        <input type="text" name="TenDangNhap" placeholder="Tên đăng nhập" required />
       
        <input type="password" id="password" name="MatKhau" placeholder="Mật khẩu" required />
        <input type="password" id="confirm_password" name="XacNhanMatKhau" placeholder="Nhập lại mật khẩu" required />
        
        <input type="submit" value="Thêm" />
    </form>
    <div class="footer-link">
       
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
