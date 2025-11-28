<?php
include("../user/ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

// Xử lý xóa người dùng
if (isset($_GET['xoa']) && is_numeric($_GET['xoa'])) {
    $id = intval($_GET['xoa']);
    mysqli_query($link, "DELETE FROM user WHERE idUser = $id AND role = 'nguoidung'");
    echo "<script>alert('Đã xóa người dùng có ID: $id'); window.location.href='khachhang.php';</script>";
    exit;
}

// Lấy danh sách người dùng
$sql = "SELECT idUser, HoTen, Username, Email, sdt, Diachi FROM user WHERE role = 'nguoidung'";
$result = mysqli_query($link, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý khách hàng</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 8px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .btn-xoa {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .btn-xoa:hover {
            background-color: #c0392b;
        }

        h1 {
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Danh sách khách hàng</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $user['idUser'] ?></td>
                        <td><?= htmlspecialchars($user['HoTen']) ?></td>
                        <td><?= htmlspecialchars($user['Username']) ?></td>
                        <td><?= htmlspecialchars($user['Email']) ?></td>
                        <td><?= htmlspecialchars($user['sdt']) ?></td>
                        <td><?= htmlspecialchars($user['Diachi']) ?></td>
                        <td>
                            <button class="btn-xoa" onclick="xoaNguoiDung(<?= $user['idUser'] ?>)">Xóa</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Không có khách hàng nào trong hệ thống.</p>
    <?php endif; ?>

    <script>
        function xoaNguoiDung(id) {
            if (confirm("Bạn có chắc chắn muốn xóa người dùng có ID " + id + " không?")) {
                window.location.href = "khachhang.php?xoa=" + id;
            }
        }
    </script>
</body>
</html>
