<?php
session_start();
include 'function/connect_database.php';

if ($_SESSION['role'] !== 1) {
    header("Location: login.php");
    exit;
}

$conn = connect_database();

$sql = "SELECT bt.transaction_id, bt.request_date, u.username, b.title, bt.status, 
               bt.due_date, bt.renewal_request
        FROM borrow_transactions bt
        JOIN users u ON bt.user_id = u.user_id
        JOIN books b ON bt.book_id = b.book_id
        WHERE bt.status IN ('pending','approved' , 'returned' , 'overdue' , 'rejected')
        ORDER BY bt.request_date ASC";

$result = $conn->query($sql);
$statusMap = [
    'pending'  => 'Chờ duyệt',
    'approved' => 'Đã duyệt',
    'rejected' => 'Bị từ chối',
    'borrowed' => 'Đang mượn',
    'returned' => 'Đã trả',
    'overdue'  => 'Quá hạn'
];
?>
<head>
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<h2>Danh sách mượn chờ duyệt</h2>
<a href="borrowAdmin_list.php"> Danh sách sách đã cho mượn </a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Sách</th>
        <th>Ngày yêu cầu</th>
        <th>Hạn trả</th>
        <th>Trạng thái</th>
        <th>Hành động</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['transaction_id']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['request_date']; ?></td>
            <td>
                <?php echo $row['due_date'] ?: "-"; ?>
                <?php if ($row['renewal_request']==1): ?>
                    <span style="color:orange;font-weight:bold;"> (Xin gia hạn)</span>
                <?php endif; ?>
            </td>
            <td><?php
        // Lấy giá trị trạng thái, nếu không khớp thì hiển thị 'Không xác định'
            $statusKey = $row['status'];
            echo htmlspecialchars($statusMap[$statusKey] ?? 'Không xác định');
            ?></td>
            <td>
                <button class="approve-btn" 
                        data-id="<?php echo $row['transaction_id']; ?>"
                        data-action="approve"
                        <?php echo ($row['status'] !== 'pending') ? 'disabled' : ''; ?>>Duyệt</button>

                <button class="reject-btn" 
                        data-id="<?php echo $row['transaction_id']; ?>" 
                        data-action="reject" 
                        <?php echo ($row['status'] === 'rejected' || $row['status'] === 'returned') ? 'disabled' : ''; ?>>Từ chối</button>

                <button class="return-btn"
                        data-id="<?php echo $row['transaction_id']; ?>"
                        data-action="return" 
                        <?php echo ($row['status'] !== 'approved') ? 'disabled' : ''; ?>>Đã trả</button>

                <?php if ($row['renewal_request']==1 && $row['status']=='approved'): ?>
                    <button class="renew-approve-btn" 
                            data-id="<?php echo $row['transaction_id']; ?>" 
                            data-action="renewapprove">Duyệt gia hạn</button>
                    <button class="renew-reject-btn" 
            data-id="<?php echo $row['transaction_id']; ?>" 
            data-action="renewreject">Từ chối gia hạn</button>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<a href = "admin_dashboard.php">Quay về trang admin</a>

<!-- load jQuery trước -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- file js xử lý -->
<script src="js/apprej.js"></script>
