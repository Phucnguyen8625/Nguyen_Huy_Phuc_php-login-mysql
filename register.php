<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Ký</h2>

        <?php
        if (isset($_GET['error'])) {
            echo "<div class='message error'>Tên đăng nhập đã tồn tại!</div>";
        }
        ?>

        <form action="process_register.php" method="POST">
            <label>Tên đăng nhập</label>
            <input type="text" name="username" required>

            <label>Mật khẩu</label>
            <input type="password" name="password" required>

            <button type="submit">Đăng Ký</button>
        </form>

        <p>Đã có tài khoản? <a href="index.php">Đăng nhập</a></p>
    </div>
</body>
</html>