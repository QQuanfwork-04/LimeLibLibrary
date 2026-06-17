<?php
session_start();
require_once 'connect_database.php';
$conn = connect_database();

// Chỉ admin được quyền xóa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: ../login.php');
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $author_id = (int)$_GET['id'];

    // Xóa toàn bộ sách của tác giả
    $stmt2 = $conn->prepare("DELETE FROM books WHERE author_id = ?");
    $stmt2->bind_param("i", $author_id);
    $stmt2->execute();
    $stmt2->close();

    // Xóa tác giả
    $stmt3 = $conn->prepare("DELETE FROM authors WHERE author_id = ?");
    $stmt3->bind_param("i", $author_id);
    $result = $stmt3->execute();
    $stmt3->close();

    if ($result) {
        header("Location: ../manage_authors.php");
        exit();
    } else {
        echo "Lỗi khi xóa tác giả: " . $conn->error;
    }
} else {
    echo "ID không hợp lệ.";
}
