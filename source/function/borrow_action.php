<?php
session_start();
include 'connect_database.php';

header('Content-Type: application/json');
ob_clean();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Bạn cần đăng nhập để mượn sách"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = intval($_POST['book_id']);

    $conn = connect_database();

    
    // Thêm vào bảng borrow_transactions với status = 'pending'
    $sql = "INSERT INTO borrow_transactions (user_id, book_id, status, request_date) 
            VALUES (?, ?, 'pending', NOW())";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ii", $user_id, $book_id);
        if ($stmt->execute()) {
            echo json_encode([
                "success" => true,
                "message" => "Thêm yêu cầu thành công"]);
        } else {
            echo json_encode(["success" => false, "message" => "Không thể thêm vào danh sách mượn"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Lỗi truy vấn"]);
    }

    $conn->close();
} else {
    echo json_encode(["success" => false, $stmt->error]);
}
