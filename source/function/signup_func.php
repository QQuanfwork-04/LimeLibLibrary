<?php
include 'connect_database.php'; 
$conn = connect_database();

// Nhận dữ liệu từ form
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass1    = isset($_POST['pass1']) ? $_POST['pass1'] : '';
$pass2    = isset($_POST['pass2']) ? $_POST['pass2'] : '';
$phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';

// Kiểm tra dữ liệu bắt buộc
if (empty($username) || empty($email) || empty($pass1) || empty($pass2) || empty($phone)) {
    echo "Vui lòng điền đầy đủ thông tin.";
    exit;
}

// Kiểm tra mật khẩu nhập lại
if ($pass1 !== $pass2) {
    echo "Mật khẩu nhập lại không khớp.";
    exit;
}

// Hash mật khẩu trước khi lưu
$password_hashed = password_hash($pass1, PASSWORD_DEFAULT);

// Kiểm tra username hoặc email đã tồn tại
$sql_check = "SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ss", $username, $email);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    echo "Tên người dùng hoặc email đã được đăng ký.";
    exit;
}

// Thêm người dùng mới (role mặc định là 'user')
$sql_insert = "INSERT INTO users (username, email, password, phone, role) 
               VALUES (?, ?, ?, ?, '0')";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("ssss", $username, $email, $password_hashed, $phone);

if ($stmt_insert->execute()) {
    // Đăng ký thành công → chuyển hướng sang login
    echo "Success";
    exit;
} else {
    echo "Lỗi: " . $stmt_insert->error;
}

$conn->close();
?>
