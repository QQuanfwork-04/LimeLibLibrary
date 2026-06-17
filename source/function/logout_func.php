<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Xóa tất cả session
session_unset();
session_destroy();

// Chuyển hướng về trang login hoặc index
echo "Đăng xuất thành công";
?>
