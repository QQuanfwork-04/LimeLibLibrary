<?php
session_start();
include 'function/connect_database.php';

if ($_SESSION['role'] !== 1) {
    header("Location: login.php");
    exit;
}

$conn = connect_database();
// Lấy tất cả giao dịch mượn (bao gồm đang mượn, đã trả, quá hạn)
$sqlAll = "SELECT bt.transaction_id, u.username, b.title, bt.status, bt.due_date, bt.return_date
           FROM borrow_transactions bt
           JOIN users u ON bt.user_id = u.user_id
           JOIN books b ON bt.book_id = b.book_id
           WHERE bt.status IN ('approved','borrowed','returned','overdue')
           ORDER BY bt.due_date ASC";

$resultAll = $conn->query($sqlAll);
$statusMap = [
    'pending'  => 'Chờ duyệt',
    'approved' => 'Đã duyệt',
    'rejected' => 'Bị từ chối',
    'borrowed' => 'Đang mượn',
    'returned' => 'Đã trả',
    'overdue'  => 'Quá hạn'
];
$sqlCount = "SELECT COUNT(*) as totalBorrowed
             FROM borrow_transactions
             WHERE status IN ('approved','borrowed','overdue')";
$countResult = $conn->query($sqlCount);
$totalBorrowed = 0;
if ($countResult && $rowCount = $countResult->fetch_assoc()) {
    $totalBorrowed = $rowCount['totalBorrowed'];
}
?>
<head>
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<h2>Danh sách tất cả sách đã mượn</h2>
<p><strong>Tổng số sách đang được mượn: <?php echo $totalBorrowed; ?></strong></p>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Sách</th>
        <th>Hạn trả</th>
        <th>Ngày trả (nếu có)</th>
        <th>Trạng thái</th>
    </tr>

    <?php if ($resultAll->num_rows > 0): ?>
        <?php while($row = $resultAll->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['transaction_id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo $row['due_date'] ?: "-"; ?></td>
                <td><?php echo $row['return_date'] ?: "-"; ?></td>
                <td>
                    <?php
                        $statusKey = $row['status'];
                        echo htmlspecialchars($statusMap[$statusKey] ?? 'Không xác định');
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="6">Chưa có giao dịch mượn sách nào</td>
        </tr>
    <?php endif; ?>
    
</table>
<a href = "admin_borrow.php">Quay lại trang Duyệt Mượn</a>