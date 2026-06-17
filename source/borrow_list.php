<?php
session_start();
include 'function/connect_database.php';

// Lấy user_id đang đăng nhập
$user_id = $_SESSION['user_id'];
$conn = connect_database();

// Nếu bạn có bảng books thì join để lấy tên sách
$sql = "SELECT bt.transaction_id, b.title AS book_title, 
               bt.request_date, bt.approve_date, bt.due_date, bt.return_date, bt.status
        FROM borrow_transactions bt
        JOIN books b ON bt.book_id = b.book_id
        WHERE bt.user_id = '$user_id'
        ORDER BY bt.request_date DESC";

$result = mysqli_query($conn, $sql);
$statusMap = [
    'pending'  => 'Chờ duyệt',
    'approved' => 'Đã duyệt',
    'rejected' => 'Bị từ chối',
    'borrowed' => 'Đang mượn',
    'returned' => 'Đã trả',
    'overdue'  => 'Quá hạn'
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách mượn sách</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 30px auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }
        .notice-red {
            color:red; font-weight:bold;
        }
        .notice-orange {
            color:orange; font-weight:bold;
        }
        .renew-button {
            padding:5px 8px;
            background:#4CAF50;
            color:white;
            border:none;
            cursor:pointer;
            margin-left:5px;
        }
        .renew-button:hover {
            background:#45a049;
        }
    </style>
</head>
<body>
    <h2>Danh sách sách đã mượn</h2>
    <table>
        <tr>
            <th>Tên sách</th>
            <th>Ngày yêu cầu</th>
            <th>Ngày duyệt</th>
            <th>Ngày hết hạn</th>
            <th>Ngày trả</th>
            <th>Tình trạng</th>
        </tr>
        <?php 
        while($row = mysqli_fetch_assoc($result)) { 
            $due_date = $row['due_date'] ? strtotime($row['due_date']) : null;
            $return_date = $row['return_date'] ? strtotime($row['return_date']) : null;
            $now = time();
            $notice = '';

            // Cảnh báo tới hạn hoặc quá hạn
            if ($due_date && !$return_date) {
                if ($due_date < $now) {
                    $notice = '<span class="notice-red"> (Quá hạn!)</span>';
                } elseif (($due_date - $now) < (3*24*60*60)) { 
                    // <=3 ngày
                    $notice = '<span class="notice-orange"> (Sắp tới hạn)</span>';
                }
            }
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['book_title']); ?></td>
            <td><?php echo $row['request_date']; ?></td>
            <td><?php echo $row['approve_date'] ?: "-"; ?></td>
            <td>
                <?php 
                    echo $row['due_date'] ?: "-"; 
                    echo $notice; 
                ?>
            </td>
            <td><?php echo $row['return_date'] ?: "-"; ?></td>
            <td>
                <?php 
                    if ($row['status'] == 'approved') {
                        // Nếu chưa trả
                        if (empty($row['return_date'])) {
                            echo "Đang mượn";

                            // Nút xin gia hạn
                            ?>
                            <form action="function/request_renewal.php" method="POST" style="display:inline;">
                                <input type="hidden" name="transaction_id" value="<?php echo $row['transaction_id']; ?>">
                                <button type="submit" class="renew-button">Xin gia hạn</button>
                            </form>
                            <?php

                        } else {
                            echo "Đã trả";
                        }
                    } elseif ($row['status'] == 'rejected') {
                        echo "Từ chối (Đã mượn quá 5 cuốn)";
                    } else {
                        echo ucfirst($statusMap[$row['status']]); 
                    }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
