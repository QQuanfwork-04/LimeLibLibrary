<?php
session_start();
require_once 'function/connect_database.php';
$conn = connect_database();

// Chỉ cho admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: login.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $bio   = trim($_POST['bio'] ?? '');
    $image = $_FILES['image'] ?? null;

    if ($name === '') {
        $errors[] = "Vui lòng nhập tên tác giả.";
    }

    $imagePath = '';
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Định dạng ảnh không hợp lệ.";
        } else {
            $newName = uniqid('author_', true) . '.' . $ext;
            $uploadDir = 'author_img/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $imagePath = $uploadDir . $newName;
            move_uploaded_file($image['tmp_name'], $imagePath);
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO authors (name, image, Bio) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $imagePath, $bio);
        if ($stmt->execute()) {
            $success = "Thêm tác giả thành công!";
        } else {
            $errors[] = "Lỗi: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm Tác Giả</title>
</head>
<body>
<h2>Thêm Tác Giả Mới</h2>

<?php if ($errors): ?>
<ul style="color:red">
    <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
</ul>
<?php endif; ?>

<?php if ($success): ?>
<p style="color:green"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Tên tác giả:<span style="color:red">*</span></label>
    <input type="text" name="name" required><br><br>

    <label>Ảnh (tùy chọn):</label>
    <input type="file" name="image" accept="image/*"><br><br>

    <label>Tiểu sử:</label><br>
    <textarea name="bio" rows="5" cols="40"></textarea><br><br>

    <button type="submit">Thêm Tác Giả</button>
</form>
<p><a href="add_book.php">← Quay lại Trang Thêm Sách</a></p>
<p><a href="admin_dashboard.php">← Quay lại Trang Quản Trị</a></p>
</body>
</html>
