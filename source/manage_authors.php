<?php
// manage_authors.php
include 'function/connect_database.php';

$conn = connect_database();
// Lấy danh sách tác giả
$sql = "SELECT * FROM authors ORDER BY author_id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý Tác Giả</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<div class="container">
    <h1>Quản lý Tác Giả</h1>

    <a href="add_author.php" class="btn-add">+ Thêm tác giả</a>

    <table class="authors-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Ảnh</th>
                <th>Tiểu sử</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['author_id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <?php if(!empty($row['image'])): ?>
                            <img src="<?= htmlspecialchars($row['image']) ?>" class="author-img" alt="">
                        <?php else: ?>
                            <span class="no-img">Không ảnh</span>
                        <?php endif; ?>
                    </td>
                    <td class="bio-col"><?= nl2br(htmlspecialchars($row['Bio'])) ?></td>
                    <td class="actions">
                        <a href="edit_author.php?id=<?= $row['author_id'] ?>" class="btn-edit">Sửa</a>
                        <a href="function/delete_author.php?id=<?= $row['author_id'] ?>"
                           onclick="return confirm('Xóa tác giả này và toàn bộ sách của họ?');"
                           class="btn-delete">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Chưa có tác giả nào</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php"> Quay lại trang Admin </a>
</div>
</body>
</html>
