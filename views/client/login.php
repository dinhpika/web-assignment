<form id="loginForm" action="/login" method="POST">
    <input type="email" id="email" name="email" required>
    <input type="password" id="password" name="password" required minlength="6">
    <button type="submit">Đăng nhập</button>
    <p id="error-message" style="color:red;"></p>
</form>

<script>
// public/js/auth.js
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    let errorMsg = document.getElementById('error-message');
    
    // Client-side validation cơ bản
    if (!email.includes('@')) {
        e.preventDefault(); // Chặn submit
        errorMsg.innerText = "Email không hợp lệ!";
        return;
    }
    if (password.length < 8) {
        e.preventDefault();
        errorMsg.innerText = "Mật khẩu phải từ 6 ký tự!";
        return;
    }
});
</script>