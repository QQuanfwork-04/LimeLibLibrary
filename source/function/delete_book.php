<?php
session_start();
require_once 'connect_database.php';
$conn = connect_database();

// Chỉ admin mới được xóa
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $book_id = (int)$_GET['id'];

    // Xóa liên kết ở bảng phụ trước
    $conn->query("DELETE FROM book_categories WHERE book_id = $book_id");
    $conn->query("DELETE FROM book_tags WHERE book_id = $book_id");

    // Xóa bản ghi trong bảng books
    $delete = $conn->query("DELETE FROM books WHERE book_id = $book_id");

    if ($delete) {
        header("Location: ../manage_books.php");
        exit();
    } else {
        echo "Lỗi khi xóa sách: " . $conn->error;
    }
} else {
    echo "ID không hợp lệ.";
}
