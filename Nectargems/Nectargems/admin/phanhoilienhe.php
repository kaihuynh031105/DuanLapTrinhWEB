<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

// Lấy liên hệ chưa phản hồi
$sql_chua = "SELECT lienhe.*, user.HoTen, user.Email, user.sdt 
             FROM lienhe
             JOIN user ON lienhe.idUser = user.idUser
             WHERE lienhe.phanhoi IS NULL OR lienhe.phanhoi = ''
             ORDER BY lienhe.ngaygui DESC";
$result_chua = $conn->query($sql_chua);

// Lấy lịch sử đã phản hồi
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
    <title>Phản hồi khách hàng</title>
    <link rel="stylesheet" href="admin.css">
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
    <h2 class="title-feedback">Phản hồi khách hàng</h2>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h3 style="margin: 0;">Danh sách liên hệ chưa phản hồi</h3>
    <a href="lichsuphanhoi.php" style="padding: 6px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px;">Xem lịch sử phản hồi</a>
</div>

    <table class="feedback-table">
        <thead>
            <tr>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Nội dung</th>
                <th>Ngày gửi</th>
                <th>Phản hồi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result_chua->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['HoTen']); ?></td>
                    <td><?= htmlspecialchars($row['Email']); ?></td>
                    <td><?= htmlspecialchars($row['sdt']); ?></td>
                    <td><?= nl2br(htmlspecialchars($row['noidung'])); ?></td>
                    <td><?= htmlspecialchars($row['ngaygui']); ?></td>
                    <td>
                        <form method="POST" action="guiphanhoi.php">
                            <input type="hidden" name="id_lienhe" value="<?= $row['id']; ?>">
                            <textarea name="traloi" rows="2" class="textarea" required></textarea><br>
                            <button type="submit" class="btn-submit">Lưu phản hồi</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
