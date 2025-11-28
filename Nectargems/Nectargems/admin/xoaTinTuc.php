<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "webbanhang");
$id = intval($_GET['id']);
$conn->query("DELETE FROM tintuc WHERE id=$id");
header("Location:capnhatTinTuc.php");
exit();
?>
