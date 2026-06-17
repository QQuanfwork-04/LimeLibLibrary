<?php
session_start();
require_once 'connect_database.php';
$conn = connect_database();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id     = (int)$_POST['book_id'];
    $title       = trim($_POST['title']);
    $author_id   = (int)$_POST['author_id'];
    $category_id = (int)$_POST['category_id'];
    $quantity    = (int)$_POST['quantity'];
    $description = trim($_POST['description']);
    $status      = $_POST['status'];

    // Nếu số lượng = 0 mà status vẫn là 'available' → tự đổi sang 'unavailable'
    if ($quantity <= 0 && $status === 'available') {
        $status = 'unavailable';
    }

    $stmt = $conn->prepare(
        "UPDATE books 
         SET title=?, author_id=?, category_id=?, quantity=?, description=?, status=? 
         WHERE book_id=?"
    );
    $stmt->bind_param("siiissi",
        $title, $author_id, $category_id, $quantity, $description, $status, $book_id
    );

    if ($stmt->execute()) {
        header("Location: ../manage_book.php");
        exit();
    } else {
        echo "Lỗi khi cập nhật: " . $conn->error;
    }
}
