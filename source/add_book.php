<?php
session_start();
require_once 'function/connect_database.php';
$conn = connect_database();
// Kiểm tra quyền
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: login.php');
    exit();
}

// Lấy dữ liệu dropdown
$authors = $conn->query("SELECT author_id, name FROM authors")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT category_id, name FROM categories")->fetch_all(MYSQLI_ASSOC);
$tags       = $conn->query("SELECT tag_id, name FROM tags")->fetch_all(MYSQLI_ASSOC);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $author_id   = (int)($_POST['author_id'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status      = trim($_POST['status'] ?? '');
    $quantity    = (int)($_POST['quantity'] ?? 1);
    $description = trim($_POST['description'] ?? '');
    $image       = $_FILES['book_image'] ?? null;
    $tag_ids     = $_POST['tag_ids'] ?? []; 

    if ($title === '' || !$author_id || !$category_id || $status === '') {
        $errors[] = "Vui lòng nhập đầy đủ thông tin bắt buộc.";
    }

    // upload ảnh bìa
    $imagePath = '';
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext, $allowed)) {
            $errors[] = "Định dạng ảnh không hợp lệ.";
        } else {
            $newName = uniqid('book_', true) . '.' . $ext;
            $uploadDir = 'uploadimg/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $imagePath = $uploadDir . $newName;
            move_uploaded_file($image['tmp_name'], $imagePath);
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO books (title, author_id, category_id, description, book_image, quantity, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("siissis", $title, $author_id, $category_id, $description, $imagePath, $quantity, $status);
        if ($stmt->execute()) {
            $book_id = $stmt->insert_id;
            $stmt->close();

            // 2. Đồng thời thêm vào bảng book_category
            $bc = $conn->prepare("INSERT INTO book_categories (category_id,book_id ) VALUES (?, ?)");
            $bc->bind_param("ii", $category_id,$book_id );
            $bc->execute();
            $bc->close();
            // Gắn tag cho sách (bảng book_tag)
            if (!empty($tag_ids)) {
                $bt = $conn->prepare("INSERT INTO book_tags (book_id, tag_id) VALUES (?, ?)");
                foreach ($tag_ids as $tid) {
                    $tid = (int)$tid;
                    $bt->bind_param("ii", $book_id, $tid);
                    $bt->execute();
                }
                $bt->close();
            }

            $success = "Thêm sách thành công!";
        } else {
            $errors[] = "Lỗi: " . $stmt->error;
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm sách</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<h2>Thêm Sách Mới</h2>

<?php if ($errors): ?>
<ul style="color:red"><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
<?php endif; ?>
<?php if ($success): ?><p style="color:green"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Tiêu đề:<span style="color:red">*</span></label>
    <input type="text" name="title" required><br>

    <label>Tác giả:<span style="color:red">*</span></label>
    <select name="author_id" required>
        <option value="">--Chọn tác giả--</option>
        <?php foreach ($authors as $a): ?>
            <option value="<?= (int)$a['author_id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Danh mục:<span style="color:red">*</span></label>
    <select name="category_id" required>
        <option value="">--Chọn danh mục--</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['category_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Thể loại:<span style="color:red">*</span></label>
    <select name="tag_ids[]" multiple size="5" required>
        <option value="">--Chọn thể loại--</option>
        <?php foreach ($tags as $t): ?>
            <option value="<?= (int)$t['tag_id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
        <?php endforeach; ?>
    </select><br>
    <small>Giữ Ctrl (hoặc Cmd trên Mac) để chọn nhiều tag</small><br>

    <label>Số lượng:</label>
    <input type="number" name="quantity" value="1" min="0"><br>

    <label>Tình trạng:<span style="color:red">*</span></label>
    <select name="status" required>
        <option value="available">Còn hàng</option>
        <option value="out_of_stock">Hết hàng</option>
    </select><br>

    <label>Mô tả:</label>
    <textarea name="description" rows="5"></textarea><br>

    <label>Ảnh bìa:</label>
    <input type="file" name="book_image" accept="image/*"><br>

    <button type="submit">Thêm Sách</button>
    <a href = "manage_book.php">Quay về trang quản lý sách</a>
</form>
</body>
</html>