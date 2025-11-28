<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}
$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

$sql = "SELECT * FROM tintuc ORDER BY ngaydang DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Tin tức</title>
    <link rel="stylesheet" href="admin.css">
    <style>
            .feedback-table {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
                /* Quan trọng để giới hạn độ rộng cột */
            }

            .feedback-table th,
            .feedback-table td {
                border: 1px solid #ccc;
                padding: 8px;
                vertical-align: top;
                text-align: left;
            }

            .feedback-table th:nth-child(4),
            .feedback-table td:nth-child(4) {
                max-width: 300px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: normal;
                word-break: break-word;

            }

            .feedback-table th:nth-child(5),
            .feedback-table td:nth-child(5) {
                width: 120px;
                text-align: center;
            }
        </style>
</head>
<body>
    <h2 class="title-feedback">Quản lý Tin tức</h2>
    <a href="themTinTuc.php" class="btn-submit" style="margin-bottom: 12px; display:inline-block;">+ Thêm Tin mới</a>
    <table class="feedback-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Ngày đăng</th>
                <th>Nội dung</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['tieude']) ?></td>
                    <td><?= $row['ngaydang'] ?></td>
                    <td><?= nl2br(htmlspecialchars($row['noidung'])) ?></td>
                    <td>
                        <a href="suaTinTuc.php?id=<?= $row['id'] ?>" class="btn-submit">Sửa</a>
                        <a href="xoaTinTuc.php?id=<?= $row['id'] ?>" class="btn-submit" onclick="return confirm('Bạn chắc chắn xóa?')">Xóa</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
