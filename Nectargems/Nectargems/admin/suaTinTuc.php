<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

$id = intval($_GET['id']);
$sql = "SELECT * FROM tintuc WHERE id=$id";
$result = $conn->query($sql);
$tin = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieude = trim($_POST['tieude']);
    $noidung = trim($_POST['noidung']);
    if ($tieude && $noidung) {
        $stmt = $conn->prepare("UPDATE tintuc SET tieude=?, noidung=? WHERE id=?");
        $stmt->bind_param("ssi", $tieude, $noidung, $id);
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
    <title>Sửa Tin tức</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại</a>

    <h2 class="title-feedback">Sửa Tin</h2>
    <form method="post">
        <label>Tiêu đề:</label><br>
        <input type="text" name="tieude" class="textarea" value="<?= htmlspecialchars($tin['tieude']) ?>" required><br><br>
        <label>Nội dung:</label><br>
        <textarea name="noidung" rows="6" class="textarea" required><?= htmlspecialchars($tin['noidung']) ?></textarea><br><br>
        <button type="submit" class="btn-submit">Cập nhật</button>
    </form>
</body>
</html>
