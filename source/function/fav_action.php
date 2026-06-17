<?php
session_start();
header('Content-Type: application/json'); 
include 'connect_database.php';

function fav_action() {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "message" => "Bạn cần đăng nhập trước."]);
        exit;
    }

    if (isset($_POST['book_id'])) {
        $user_id = $_SESSION['user_id'];
        $book_id = intval($_POST['book_id']);

        $conn = connect_database();

        // Kiểm tra đã tồn tại chưa
        $sql = "SELECT * FROM favorites WHERE user_id=? AND book_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $book_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Nếu đã có thì xóa => toggle chức năng
            $sql_delete = "DELETE FROM favorites WHERE user_id=? AND book_id=?";
            $stmt = $conn->prepare($sql_delete);
            $stmt->bind_param("ii", $user_id, $book_id);
            $stmt->execute();
            echo json_encode(["status" => "removed"]);
        } else {
            // Nếu chưa có thì thêm mới
            $sql_insert = "INSERT INTO favorites (user_id, book_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql_insert);
            $stmt->bind_param("ii", $user_id, $book_id);
            $stmt->execute();
            echo json_encode(["status" => "added"]);
        }

        $stmt->close();
        $conn->close();
        exit; // đảm bảo không in thêm rác HTML
    }

    // Nếu POST mà không có book_id
    echo json_encode(["status" => "error", "message" => "Thiếu book_id"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_fav') {
    fav_action();
} else {
    echo json_encode(["status" => "error", "message" => "Request không hợp lệ"]);
}
