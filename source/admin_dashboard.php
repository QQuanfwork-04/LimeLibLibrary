<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header("Location: login.php"); // chặn nếu không phải admin
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <h1>Xin chào 🍋 <?php echo $_SESSION['username']; ?></h1>
    <nav>
        <a href="manage_authors.php">Quản lý tác giả</a> |
        <a href="manage_book.php">Quản lý sách</a> |
        <a href="admin_borrow.php">Duyệt mượn</a> |
        <a href="admin_chart.php">Thống kê</a>
    </nav>
</body>
</html>
