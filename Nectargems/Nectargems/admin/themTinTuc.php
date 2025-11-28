<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieude = trim($_POST['tieude']);
    $noidung = trim($_POST['noidung']);
    if ($tieude && $noidung) {
        $stmt = $conn->prepare("INSERT INTO tintuc (tieude, noidung) VALUES (?, ?)");
        $stmt->bind_param("ss", $tieude, $noidung);
        $stmt->execute();
        header("Location:capnhatTinTuc.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Tin tức</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại</a>
    <h2 class="title-feedback">Thêm Tin mới</h2>
    <form method="post">
        <label>Tiêu đề:</label><br>
        <input type="text" name="tieude" class="textarea" required><br><br>
        <label>Nội dung:</label><br>
        <textarea name="noidung" rows="6" class="textarea" required></textarea><br><br>
        <button type="submit" class="btn-submit">Thêm</button>
    </form>
</body>
</html>
