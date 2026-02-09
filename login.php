<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="dist/css/stylelogin.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <h2>Login Admin</h2>
        <p>Silakan masuk untuk melanjutkan</p>

        <form action="process_login.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <div class="options">
                <label>
                    <input type="checkbox"> Ingat saya
                </label>
                <a href="#">Lupa password?</a>
            </div>

            <button type="submit">Login</button>
        </form>

        <small>© 2026 Aplikasi Pinjaman</small>
    </div>
</div>

</body>
</html>
