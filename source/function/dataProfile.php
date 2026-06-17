<?php
require_once "connect_database.php"; // file kết nối DB

// Lấy thông tin user + profile
function get_user_profile($user_id) {
    $conn = connect_database();
    $sql = "
        SELECT u.user_id, u.email, 
               p.fullname, p.birthday, p.gender, p.avatar
        FROM users u
        LEFT JOIN profiles p ON u.user_id = p.user_id
        WHERE u.user_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $profile = $result->fetch_assoc();

    $stmt->close();
    $conn->close();
    return $profile;
}
function update_user_profile($user_id, $fullname, $birthday, $gender, $avatar = null) {
    $conn = connect_database();

    if ($avatar) {
        // Nếu có avatar upload mới
        $sql = "
            INSERT INTO profiles (user_id, fullname, birthday, gender, avatar, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                fullname   = VALUES(fullname), 
                birthday   = VALUES(birthday), 
                gender     = VALUES(gender),
                avatar     = VALUES(avatar),
                updated_at = NOW()
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $user_id, $fullname, $birthday, $gender, $avatar);
    } else {
        // Nếu không có avatar mới
        $sql = "
            INSERT INTO profiles (user_id, fullname, birthday, gender, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                fullname   = VALUES(fullname), 
                birthday   = VALUES(birthday), 
                gender     = VALUES(gender),
                updated_at = NOW()
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $user_id, $fullname, $birthday, $gender);
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Lấy danh sách sách đã mượn
function get_borrowed_books($user_id, $limit = 100, $offset = 0) {
    $conn = connect_database();

    $sql = "
        SELECT 
            bt.transaction_id,
            bt.request_date,
            bt.approve_date,
            bt.due_date,
            bt.return_date,
            bt.status,
            b.book_id,
            b.title,
            b.book_image,
            a.author_id,
            a.name AS author_name
        FROM borrow_transactions bt
        JOIN books b ON bt.book_id = b.book_id
        JOIN authors a ON b.author_id = a.author_id
        WHERE bt.user_id = ?
        ORDER BY bt.request_date DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
     $statusMap = [
    'pending'  => 'Đang chờ duyệt',
    'approved' => 'Đã duyệt',
    'rejected' => 'Bị từ chối',
    'borrowed' => 'Đang mượn',
    'returned' => 'Đã trả',
    'overdue'  => 'Quá hạn'
];


    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
    <div class="book">
        <div class="book-image">
            <a href="detail_book.php?id=' . $row['book_id'] . '">
                <img src="' . htmlspecialchars($row['book_image']) . '" alt="' . htmlspecialchars($row['title']) . '">
            </a>
        </div>
        <p><strong><a href="detail_book.php?id=' . $row['book_id'] . '">' . htmlspecialchars($row['title']) . '</a></strong></p>
        <p><strong>Tác giả: <a href="author_book.php?id=' . $row['author_id'] . '">'  . htmlspecialchars($row['author_name']) . '</a></strong></p>
        <p><strong>Tình trạng:</strong> ' . htmlspecialchars($statusMap[$row['status']] ?? $row['status']) . '</p>
    </div>
';

        }
    } else {
        echo '<p>Chưa có sách nào được mượn.</p>';
    }

    $stmt->close();
    $conn->close();
}


// Lấy danh sách sách yêu thích
function get_favorite_books($user_id, $limit = 100, $offset = 0) {
    $conn = connect_database();

    $sql = "
        SELECT 
            b.book_id,
            b.title,
            b.book_image,
            a.name AS author_name,
            a.author_id,
            b.status,
            f.created_at
        FROM favorites f
        JOIN books b ON f.book_id = b.book_id
        JOIN authors a ON b.author_id = a.author_id
        WHERE f.user_id = ?
        ORDER BY f.created_at DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $statusMap = [
    'available' => 'Có sẵn',
    'borrowed' => 'Đã mượn',
    'unavailable'=> 'Hết hàng',
];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="book">
                <div class="book-image">
                    <a href="detail_book.php?id=' . $row['book_id'] . '">
                        <img src="' . htmlspecialchars($row['book_image']) . '" alt="' . htmlspecialchars($row['title']) . '">
                    </a>
                </div>
                <p><strong><a href="detail_book.php?id=' . $row['book_id'] . '">' . htmlspecialchars($row['title']) . '</a></strong></p>
                <p><strong>Tác giả: <a href="author_book.php?id=' . $row['author_id'] . '">'  . htmlspecialchars($row['author_name']) . '</a></strong></p>
                <p><strong>Tình trạng:</strong> ' . htmlspecialchars($statusMap[$row['status']] ?? $row['status']) . '</p>
                <a href="detail_book.php?id=' . $row['book_id'] . '" class="btn-detail">Chi tiết</a>
            </div>';
        }
    } else {
        echo '<p>Bạn chưa thêm sách nào vào danh sách yêu thích.</p>';
    }

    $stmt->close();
    $conn->close();
}
