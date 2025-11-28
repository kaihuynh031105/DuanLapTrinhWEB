<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

$sql_da = "SELECT lienhe.*, user.HoTen, user.Email, user.sdt 
           FROM lienhe
           JOIN user ON lienhe.idUser = user.idUser
           WHERE lienhe.phanhoi IS NOT NULL AND lienhe.phanhoi != ''
           ORDER BY lienhe.ngaygui DESC";
$result_da = $conn->query($sql_da);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử phản hồi</title>
    <style>
        .history-box {
            border:1px solid #ccc;
            border-radius:8px;
            padding:12px;
            margin-bottom:15px;
            background:#f9f9f9;
        }
        .shop-reply {
            margin-top:8px;
            background:#eaf9f0;
            border-left:5px solid green;
            padding:8px;
        }
    </style>
</head>
<body>
    <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại</a>
    <h2>Lịch sử liên hệ và phản hồi</h2>
    <?php while($row = $result_da->fetch_assoc()) { ?>
        <div class="history-box">
            <strong>Ngày gửi:</strong> <?= htmlspecialchars($row['ngaygui']); ?><br>
            <strong>Họ tên:</strong> <?= htmlspecialchars($row['HoTen']); ?><br>
            <strong>Email:</strong> <?= htmlspecialchars($row['Email']); ?><br>
            <strong>SĐT:</strong> <?= htmlspecialchars($row['sdt']); ?><br>
            <strong>Nội dung:</strong> <?= nl2br(htmlspecialchars($row['noidung'])); ?><br>
            <div class="shop-reply">
                <strong>Phản hồi từ shop:</strong> <?= nl2br(htmlspecialchars($row['phanhoi'])); ?>
            </div>
        </div>
    <?php } ?>
</body>
</html>
