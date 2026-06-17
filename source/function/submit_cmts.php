<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Ẩn toàn bộ warning/notice để không phá JSON
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');

include 'connect_database.php';

// ---------------------
// 1. Kiểm tra đăng nhập
// ---------------------
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Bạn cần đăng nhập để bình luận.'
    ]);
    exit;
}

// ---------------------
// 2. Kết nối database
// ---------------------
$conn = connect_database();
if (!$conn || $conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Không kết nối được cơ sở dữ liệu.'
    ]);
    exit;
}

// ---------------------
// 3. Lấy dữ liệu từ form
// ---------------------
$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$book_id = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
$user_id = (int)$_SESSION['user_id'];

// ---------------------
// 4. Validate dữ liệu
// ---------------------
if ($rating < 1 || $rating > 5) {
    echo json_encode([
        'success' => false,
        'message' => 'Đánh giá phải từ 1 đến 5 sao.'
    ]);
    exit;
}
if ($book_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Thiếu thông tin sách.'
    ]);
    exit;
}
if ($name === '' || $comment === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Vui lòng nhập đầy đủ tên và bình luận.'
    ]);
    exit;
}

// ---------------------
// 5. Thêm bình luận
// ---------------------
$sql = "INSERT INTO comments (book_id, user_id, name, rating, cmt, create_at) 
        VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi prepare: ' . $conn->error
    ]);
    exit;
}

$stmt->bind_param("iisis", $book_id, $user_id, $name, $rating, $comment);

if (!$stmt->execute()) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi khi thêm bình luận: ' . $stmt->error
    ]);
    exit;
}

// ---------------------
// 6. Cập nhật rating sách
// ---------------------
$sql2 = "SELECT rating_count, rating_avg FROM books WHERE book_id = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $book_id);
$stmt2->execute();
$result = $stmt2->get_result();
$book = $result->fetch_assoc();

if ($book) {
    $currentCount = (int)$book['rating_count'];
    $currentAvg   = (float)$book['rating_avg'];

    $newCount = $currentCount + 1;
    $totalRating = ($currentAvg * $currentCount) + $rating;
    $newAvg = $totalRating / $newCount;

    $updateSql = "UPDATE books SET rating_count = ?, rating_avg = ? WHERE book_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("idi", $newCount, $newAvg, $book_id);
    $updateStmt->execute();
    $updateStmt->close();
}

$stmt->close();
$stmt2->close();
$conn->close();

// ---------------------
// 7. Trả về JSON thành công
// ---------------------
echo json_encode(['success' => true]);
exit;
