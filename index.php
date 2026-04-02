<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập</h2>

        <?php
        if (isset($_GET['error'])) {
            echo "<div class='message error'>Đăng nhập thất bại!</div>";
        }
        if (isset($_GET['register']) && $_GET['register'] == 'success') {
            echo "<div class='message success'>Đăng ký thành công! Hãy đăng nhập.</div>";
        }
        ?>

        <form action="process_login.php" method="POST">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" required>

            <label>Mật khẩu</label>
            <input type="password" name="password" required>

            <button type="submit">Đăng Nhập</button>
        </form>

        <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
    </div>
</body>
</html>