<?php
session_start();
require_once 'function/connect_database.php';
$conn = connect_database();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: login.php'); exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID không hợp lệ");
}
$author_id = (int)$_GET['id'];

// Lấy thông tin hiện tại
$stmt = $conn->prepare("SELECT * FROM authors WHERE author_id = ?");
$stmt->bind_param('i', $author_id);
$stmt->execute();
$author = $stmt->get_result()->fetch_assoc();
if (!$author) die("Không tìm thấy tác giả");

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $bio  = trim($_POST['bio']);

    // Upload ảnh mới (nếu có)
    $imagePath = $author['image'];
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext,$allow)) {
            $errors[] = "Định dạng ảnh không hợp lệ.";
        } else {
            $newName = uniqid('author_',true).'.'.$ext;
            $uploadDir = 'uploadimg/authors/';
            if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
            $imagePath = $uploadDir.$newName;
            move_uploaded_file($_FILES['image']['tmp_name'],$imagePath);
        }
    }

    if (empty($errors)) {
        $up = $conn->prepare("UPDATE authors SET name=?, image=?, Bio=? WHERE author_id=?");
        $up->bind_param('sssi', $name, $imagePath, $bio, $author_id);
        if ($up->execute()) {
            header("Location: manage_authors.php?msg=updated");
            exit();
        } else {
            $errors[] = "Lỗi: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chỉnh sửa tác giả</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<div class="edit-book-container">
<h2>Chỉnh sửa tác giả</h2>
<?php if($errors): ?>
    <ul style="color:red"><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
    <label>Tên:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($author['name']) ?>" required>

    <label>Ảnh hiện tại:</label><br>
    <?php if ($author['image']): ?>
        <img src="<?= htmlspecialchars($author['image']) ?>" alt="" width="120"><br>
    <?php else: ?>
        <em>Chưa có ảnh</em><br>
    <?php endif; ?>

    <label>Chọn ảnh mới:</label>
    <input type="file" name="image" accept="image/*">

    <label>Tiểu sử:</label>
    <textarea name="bio" rows="5"><?= htmlspecialchars($author['Bio']) ?></textarea>

    <button type="submit">Lưu thay đổi</button>
</form>
<a href="manage_authors.php" class="back-link">← Quay lại danh sách</a>
</div>
</body>
</html>
