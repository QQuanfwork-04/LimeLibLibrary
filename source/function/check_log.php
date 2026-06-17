<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "Đã đăng nhập";
} else {
    echo "Chưa đăng nhập";
}
?>