<?php
session_start();
include 'connect_database.php';

$conn = connect_database();

// Luôn trả JSON
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        echo json_encode([
            "success" => false,
            "message" => "Vui lòng nhập đầy đủ thông tin!"
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                "success" => true,
                "role" => (int)$user['role'],
                "message" => $user['role'] == 1 ? "Admin đăng nhập thành công!" : "User đăng nhập thành công!"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Sai mật khẩu!"
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Người dùng không tồn tại!"
        ]);
    }
}

$conn->close();
