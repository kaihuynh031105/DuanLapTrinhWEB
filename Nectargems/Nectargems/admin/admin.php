<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location:../user/login.php");
    exit();
}

// Kết nối DB
$conn = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($conn, "utf8");

// Lấy thống kê
$sql_sp = "SELECT COUNT(*) AS total_sp FROM sanpham";
$sql_dh = "SELECT COUNT(*) AS total_dh FROM donhang";
$total_sp = mysqli_fetch_assoc(mysqli_query($conn, $sql_sp))['total_sp'];
$total_dh = mysqli_fetch_assoc(mysqli_query($conn, $sql_dh))['total_dh'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin - Nectar Gems</title>
    <link rel="stylesheet" href="admin.css">
    <script>
        function loadPage(page) {
            document.getElementById('contentFrame').src = page;
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>Trang quản trị Nectar Gems</h1>
        <div class="account">
            Xin chào, <?= htmlspecialchars($_SESSION['user_HoTen']) ?> | 
            <a href="../user/logout.php">Đăng xuất</a>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <h3>Quản lý</h3>
            <ul>
               <li><a href="#" onclick="loadPage('chinhSLSP.php')">Sản phẩm</a></li>
               <li><a href="#" onclick="loadPage('quanlydonhang.php')">Đơn hàng</a></li>
               <li><a href="#" onclick="loadPage('khachhang.php')">Khách hàng</a></li>
               <li><a href="#" onclick="loadPage('phanhoiLienHe.php')">Phản hồi khách hàng</a></li>
               <li><a href="#" onclick="loadPage('capnhatTinTuc.php')">Cập nhật tin tức</a></li>
            </ul>
        </div>
        <div class="main">
            <div class="stats">
                <div class="box">Tổng sản phẩm: <span><?= $total_sp ?></span></div>
                <div class="box">Tổng đơn hàng: <span><?= $total_dh ?></span></div>
            </div>
            <iframe id="contentFrame" class="content-frame"></iframe>
        </div>
    </div>
</body>
</html>
