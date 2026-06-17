<?php
session_start();
require_once 'function/connect_database.php';
$conn = connect_database();

// Chỉ admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: login.php');
    exit();
}

$result = $conn->query("SELECT book_id, title, quantity, status FROM books ORDER BY book_id DESC");

$statusMap = [
    'available'   => 'Có sẵn',
    'borrowed'    => 'Đã mượn',
    'unavailable' => 'Hết hàng'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý sách</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<h2>Danh sách Sách</h2>
<?php if (!empty($_GET['msg']) && $_GET['msg']==='deleted'): ?>
    <p style="color:green">Đã xóa sách thành công!</p>
<?php endif; ?>
<p><a href="add_book.php">+ Thêm sách mới</a></p>
<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Tiêu đề</th><th>Số lượng</th><th>Trạng thái</th><th>Hành động</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= (int)$row['book_id'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= (int)$row['quantity'] ?></td>
    <td><?= htmlspecialchars($statusMap[$row['status']] ?? $row['status']) ?></td>
    <td class="action-cell">
    <a href="edit_book.php?id=<?= (int)$row['book_id']; ?>" class="edit-link">Chỉnh sửa</a>
    <a href="function/delete_book.php?id=<?= (int)$row['book_id']; ?>"
       class="delete-link"
       onclick="return confirm('Bạn chắc chắn muốn xóa sách này?')">
       Xóa
    </a>
</td>
</tr>
<?php endwhile; ?>
</table>

<p><a href="admin_dashboard.php">Quay về trang Admin</a></p>
</body>
</html>
