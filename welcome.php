<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Chào Mừng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng nhập thành công!</h2>
        <p>Xin chào, <b><?php echo $_SESSION["username"]; ?></b></p>
        <p>Đây là trang chào mừng.</p>
        <a href="logout.php"><button>Đăng xuất</button></a>
    </div>
</body>
</html>