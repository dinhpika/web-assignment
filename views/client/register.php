<form id="registerForm" action="/register" method="POST">
    <input type="text" id="fullname" name="fullname" placeholder="Họ và tên" required>
    <input type="email" id="email" name="email" placeholder="Email" required>
    <input type="password" id="password" name="password" placeholder="Mật khẩu" required minlength="6">
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu" required minlength="6">
    <button type="submit">Đăng ký</button>
    <p id="reg-error-message" style="color:red;"></p>
</form>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    let errorMsg = document.getElementById('reg-error-message');
    
    if (password !== confirmPassword) {
        e.preventDefault(); // Chặn submit form
        errorMsg.innerText = "Mật khẩu nhập lại không khớp!";
    }
});
</script>