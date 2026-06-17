<?php
session_start();
include 'connect_database.php';
header('Content-Type: application/json');

// Check quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    echo json_encode(["success" => false, "message" => "Không có quyền"]);
    exit;
}

$conn = connect_database();

$transaction_id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null;

if (!$transaction_id || !$action) {
    echo json_encode(["success" => false, "message" => "Thiếu dữ liệu"]);
    exit;
}

// Lấy thông tin user + book_id từ transaction
$stmt = $conn->prepare("SELECT user_id, book_id FROM borrow_transactions WHERE transaction_id = ?");
$stmt->bind_param("i", $transaction_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "Không tìm thấy yêu cầu mượn"]);
    exit;
}
$user = $result->fetch_assoc();
$user_id = $user['user_id'];
$book_id = $user['book_id'];

if ($action === "approve") {
    // Đếm số sách user đang giữ
    $check = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM borrow_transactions 
        WHERE user_id = ? 
          AND status IN ('approved','borrowed','overdue')
          AND return_date IS NULL
    ");
    $check->bind_param("i", $user_id);
    $check->execute();
    $count = $check->get_result()->fetch_assoc()['total'];

    if ($count >= 5) {
        // Tự động reject
        $stmt = $conn->prepare("
            UPDATE borrow_transactions
            SET status = 'rejected',
                approve_date = NOW()
            WHERE transaction_id = ?
        ");
        $stmt->bind_param("i", $transaction_id);
        $stmt->execute();
        echo json_encode([
            "success" => true,
            "warning" => true,
            "message" => "Người dùng đã đạt giới hạn 5 sách. Yêu cầu bị từ chối!"
        ]);
        exit;
    }

    // Nếu chưa đạt 5 cuốn thì duyệt bình thường
    $stmt = $conn->prepare("
        UPDATE borrow_transactions
        SET status = 'approved',
            approve_date = NOW(),
            due_date = DATE_ADD(NOW(), INTERVAL 14 DAY)
        WHERE transaction_id = ?
    ");
    $stmt->bind_param("i", $transaction_id);
    $message = "Đã duyệt yêu cầu mượn!";

    // Giảm số lượng sách
    $updateBook = $conn->prepare("
        UPDATE books 
        SET quantity = quantity - 1 
        WHERE book_id = ? AND quantity > 0
    ");
    $updateBook->bind_param("i", $book_id);
    $updateBook->execute();
    $updateBook->close();

} elseif ($action === "reject") {
    $stmt = $conn->prepare("
        UPDATE borrow_transactions
        SET status = 'rejected',
            approve_date = NOW()
        WHERE transaction_id = ?
    ");
    $stmt->bind_param("i", $transaction_id);
    $message = "Đã từ chối yêu cầu mượn!";

} elseif ($action === "return") {
    // Đánh dấu đã trả và tăng lại số lượng sách
    $stmt = $conn->prepare("
        UPDATE borrow_transactions
        SET status = 'returned',
            return_date = NOW()
        WHERE transaction_id = ?
    ");
    $stmt->bind_param("i", $transaction_id);
    $message = "Đã xác nhận trả sách!";

    // Tăng số lượng sách
    $updateBook = $conn->prepare("
        UPDATE books 
        SET quantity = quantity + 1
        WHERE book_id = ?
    ");
    $updateBook->bind_param("i", $book_id);
    $updateBook->execute();
    $updateBook->close();

} elseif ($action === "renewapprove") {

    // Debug: in ra transaction_id xem có nhận không
    // echo "Transaction id: $transaction_id"; exit;

    $sql = "
        UPDATE borrow_transactions
        SET 
            due_date = DATE_ADD(COALESCE(due_date, NOW()), INTERVAL 7 DAY),
            renewal_request = 0,
            renewal_status = 'approved',
            status = 'approved'
        WHERE transaction_id = ?
          AND status IN ('approved','overdue')
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
        exit;
    }
    $stmt->bind_param("i", $transaction_id);
    $message = "Đã gia hạn thêm 7 ngày cho giao dịch này!";
} else {
    echo json_encode(["success" => false, "message" => "Hành động không hợp lệ"]);
    exit;
}

// --- Thực thi update ---
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => $message]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi khi cập nhật: " . $conn->error]);
}

$conn->close();
