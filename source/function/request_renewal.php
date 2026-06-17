<?php
session_start();
include 'connect_database.php';
$conn = connect_database();

$user_id = $_SESSION['user_id'];
$transaction_id = (int)$_POST['transaction_id'];

// Kiểm tra số lần gia hạn đã có
$sql = "SELECT renewal_count FROM borrow_transactions WHERE transaction_id=? AND user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ii',$transaction_id,$user_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row){
    die('Không tìm thấy giao dịch.');
}

// Nếu đã gia hạn 1 lần thì từ chối
if($row['renewal_count']>=1){
    $conn->query("UPDATE borrow_transactions SET renewal_status='rejected' WHERE transaction_id=$transaction_id");
    echo "<script>alert('Bạn đã gia hạn 1 lần, không thể xin nữa');window.location='borrow-list.php';</script>";
    exit;
}

// Cập nhật trạng thái xin gia hạn
$conn->query("UPDATE borrow_transactions SET renewal_request=1,renewal_status='pending' WHERE transaction_id=$transaction_id");

echo "<script>alert('Đã gửi yêu cầu gia hạn đến admin');window.location='../borrow_list.php';</script>";
