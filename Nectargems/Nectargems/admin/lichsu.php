<?php
include("../user/ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

// Lấy tất cả đơn đã hoàn thành hoặc không hoàn thành
$sql = "SELECT d.*, u.Username FROM donhang d 
        LEFT JOIN user u ON d.idUser = u.idUser
        WHERE d.trangthai IN ('Đã hoàn thành', 'Không hoàn thành')
        ORDER BY d.ngaydat DESC";
$result = mysqli_query($link, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử đơn hàng đã hoàn thành</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            margin-bottom: 20px;
        }
        .donhang {
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }
        .trangthai {
            font-style: italic;
            color: #555;
        }
        .lydo {
            color: #c00;
            font-style: italic;
            margin-top: 5px;
        }
        .sanpham-box {
            margin: 10px 0 15px 0;
            padding: 10px;
            background: #fafafa;
            border-radius: 6px;
        }
        .sanpham-list {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .sp-item {
            text-align: center;
            min-width: 120px;
        }
        .sp-item img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border: 1px solid #eee;
            border-radius: 6px;
            background: #fff;
        }
        .tongtien {
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
            color: #d35400;
        }
    </style>
</head>
<body>
    <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">
    &larr; Quay lại
</a>
    <h1>Lịch sử đơn hàng đã xử lý</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="donhang">
                🧾 <strong>Đơn hàng ID: <?= $row['idDonHang'] ?></strong><br>
                Người dùng: <?= $row['Username'] ? htmlspecialchars($row['Username']) : "(ID: " . $row['idUser'] . ")" ?><br>
                Người nhận: <?= htmlspecialchars($row['tennguoinhan']) ?><br>
                Địa chỉ: <?= htmlspecialchars($row['diachi']) ?><br>
                Số điện thoại: <?= htmlspecialchars($row['sdt']) ?><br>
                Ngày đặt: <?= $row['ngaydat'] ?><br>
                
                <!-- Hiển thị sản phẩm trong đơn hàng -->
                <?php
                    $idDonHang = $row['idDonHang'];
                    $sqlSP = "SELECT tenSP, hinhSP, giaSP, soluong FROM chitietdonhang WHERE idDonHang = $idDonHang";
                    $resultSP = mysqli_query($link, $sqlSP);
                    $tongtien = 0;
                ?>
                <div class="sanpham-box">
                    <strong>Sản phẩm trong đơn:</strong>
                    <div class="sanpham-list">
                        <?php while($sp = mysqli_fetch_assoc($resultSP)): 
                            $thanhtien = $sp['giaSP'] * $sp['soluong'];
                            $tongtien += $thanhtien;
                        ?>
                            <div class="sp-item">
                                <img src="<?= htmlspecialchars($sp['hinhSP']) ?>"><br>
                                <span style="font-size:15px; font-weight:bold;"><?= htmlspecialchars($sp['tenSP']) ?></span><br>
                                Số lượng: <?= (int)$sp['soluong'] ?><br>
                                <span style="color:#e65c00;">Tổng tiền: <?= number_format($thanhtien) ?>đ</span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="tongtien">
                        Tổng tiền đơn hàng: <?= number_format($tongtien) ?>đ
                    </div>
                </div>
                <span class="trangthai">Trạng thái: <?= $row['trangthai'] ?></span><br>
                <?php if ($row['trangthai'] === 'Không hoàn thành' && !empty($row['lydo'])): ?>
                    <div class="lydo">❗Lý do: <?= htmlspecialchars($row['lydo']) ?></div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Chưa có đơn hàng nào đã hoàn thành hoặc bị hủy.</p>
    <?php endif; ?>
</body>
</html>
