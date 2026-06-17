<?php
session_start();
require_once "dataProfile.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$fullname = $_POST['fullname'] ?? '';
$birthday = $_POST['birthday'] ?? '';
$gender   = $_POST['gender'] ?? '';
$avatar   = null;

// xử lý upload avatar nếu có
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = "avatar_img/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileTmp  = $_FILES['avatar']['tmp_name'];
    $fileName = time() . "_" . basename($_FILES['avatar']['name']);
    $filePath = $uploadDir . $fileName;

    $fileType = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $allowed  = ["jpg"];

    if (in_array($fileType, $allowed)) {
        if (move_uploaded_file($fileTmp, $filePath)) {
            $avatar = $filePath;
        }
    }
}

update_user_profile($user_id, $fullname, $birthday, $gender, $avatar);

header("Location:../profile.php");
exit;
