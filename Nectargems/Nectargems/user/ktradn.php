<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_idUser'])) {
    // Nếu chưa đăng nhập thì chuyển về trang đăng nhập
    header("Location:login.php");
    exit();
}
?>