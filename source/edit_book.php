<?php
session_start();
require_once 'function/connect_database.php';
$conn = connect_database();

// Chỉ admin được chỉnh sửa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: ../login.php');
    exit();
}

// Lấy id sách
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID sách không hợp lệ.");
}
$book_id = (int)$_GET['id'];

// Lấy dữ liệu hiện tại
$stmt = $conn->prepare("SELECT title, author_id, category_id, quantity, description, status 
                        FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    die("Không tìm thấy sách.");
}

// Lấy dropdown
$authors    = $conn->query("SELECT author_id,name FROM authors")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT category_id,name FROM categories")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chỉnh sửa sách</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<h2>Chỉnh sửa sách: <?= htmlspecialchars($book['title']) ?></h2>

<form action="function/update_book.php" method="post">
    <input type="hidden" name="book_id" value="<?= $book_id ?>">

    <label>Tiêu đề:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required><br><br>

    <label>Tác giả:</label><br>
    <select name="author_id" required>
        <?php foreach ($authors as $a): ?>
            <option value="<?= (int)$a['author_id'] ?>"
                <?= $a['author_id']==$book['author_id'] ? 'selected':'' ?>>
                <?= htmlspecialchars($a['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Danh mục:</label><br>
    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['category_id'] ?>"
                <?= $c['category_id']==$book['category_id'] ? 'selected':'' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Số lượng:</label><br>
    <input type="number" name="quantity" min="0" value="<?= (int)$book['quantity'] ?>" required><br><br>

    <label>Mô tả:</label><br>
    <textarea name="description" rows="5"><?= htmlspecialchars($book['description']) ?></textarea><br><br>

    <label>Trạng thái:</label><br>
    <select name="status">
        <option value="available"   <?= $book['status']==='available'?'selected':'' ?>>Có sẵn</option>
        <option value="borrowed"    <?= $book['status']==='borrowed'?'selected':'' ?>>Đã mượn</option>
        <option value="unavailable" <?= $book['status']==='unavailable'?'selected':'' ?>>Hết hàng</option>
    </select><br><br>

    <button type="submit">Lưu thay đổi</button>
    <a href="manage_books.php">Hủy</a>
</form>
</body>
</html>
