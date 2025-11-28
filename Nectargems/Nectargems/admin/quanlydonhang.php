<?php
include("../user/ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

// Xử lý hoàn thành đơn hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ✅ Hoàn thành
    if (isset($_POST['hoanthanh']) && isset($_POST['idDonHang'])) {
        $idDonHang = intval($_POST['idDonHang']);

        // Đánh dấu hoàn thành
        mysqli_query($link, "UPDATE donhang SET trangthai = 'Đã hoàn thành' WHERE idDonHang = $idDonHang");

        // Lấy từng sản phẩm trong đơn hàng đó
        $sp_in_order = mysqli_query($link, "SELECT idSP, soluong FROM chitietdonhang WHERE idDonHang = $idDonHang");

        if ($sp_in_order) {
            while ($sp = mysqli_fetch_assoc($sp_in_order)) {
                $idSP = intval($sp['idSP']);
                $soLuongMua = intval($sp['soluong']);

                // Tăng SoLanMua và giảm SL tồn kho chỉ trong 1 câu truy vấn
                mysqli_query($link, 
                    "UPDATE sanpham SET 
                        SoLanMua = SoLanMua + $soLuongMua, 
                        SL = GREATEST(SL - $soLuongMua, 0) 
                    WHERE idSP = $idSP"
                );
            }
        }

        echo "<script>alert('Đã đánh dấu hoàn thành đơn hàng ID: $idDonHang'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
}


    // ✅ Không hoàn thành
    if (isset($_POST['khonghoanthanh']) && isset($_POST['idDonHang']) && isset($_POST['lydo'])) {
        $idDonHang = intval($_POST['idDonHang']);
        $lydo = mysqli_real_escape_string($link, $_POST['lydo']);
        mysqli_query($link, "UPDATE donhang SET trangthai = 'Không hoàn thành', lydo = '$lydo' WHERE idDonHang = $idDonHang");
        echo "<script>alert('Đã cập nhật đơn hàng ID: $idDonHang là KHÔNG HOÀN THÀNH'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }

    // ✅ Xác nhận đơn hàng (chuyển sang "Đang giao")
    if (isset($_POST['xacnhandon']) && isset($_POST['idDonHang'])) {
        $idDonHang = intval($_POST['idDonHang']);
        mysqli_query($link, "UPDATE donhang SET trangthai = 'Đang giao' WHERE idDonHang = $idDonHang");
        echo "<script>alert('Đã xác nhận đơn hàng ID: $idDonHang và chuyển sang trạng thái ĐANG GIAO'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
}

// Lấy danh sách người dùng
$sql_users = "SELECT idUser, Username FROM user WHERE role = 'nguoidung'";
$result_users = mysqli_query($link, $sql_users);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { margin-bottom: 20px; }

        .accordion {
            margin-bottom: 10px;
            cursor: pointer;
            background-color: #f2f2f2;
            padding: 10px;
            border: 1px solid #ccc;
            font-weight: bold;
            border-radius: 8px;
        }

        .panel {
            display: none;
            padding: 10px;
            border-left: 3px solid #888;
            background-color: #fafafa;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .donhang-item {
            margin-bottom: 8px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
        }

        .chitiet {
            margin-left: 20px;
            display: none;
        }

        .toggle-btn {
            color: blue;
            cursor: pointer;
            text-decoration: underline;
            font-size: 14px;
        }

        img {
            width: 60px;
        }

        .btn-hoanthanh, .btn-khonghoanthanh, .btn-xacnhan {
            margin-top: 8px;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 5px;
            color: white;
        }

        .btn-hoanthanh {
            background-color: #4CAF50;
        }

        .btn-hoanthanh:hover {
            background-color: #45a049;
        }

        .btn-khonghoanthanh {
            background-color: #dc3545;
            margin-left: 10px;
        }

        .btn-khonghoanthanh:hover {
            background-color: #c82333;
        }

        .btn-xacnhan {
            background-color: #fd7e14;
            margin-top: 5px;
        }

        .btn-xacnhan:hover {
            background-color: #e8590c;
        }

        .hoanthanh {
            background-color: #e0ffe0;
        }

        .trangthai {
            font-style: italic;
            color: #555;
        }

        .lichsu {
            float: right;
            border-radius: 10px;
            border: none;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            box-shadow: 2px 4px 8px rgba(11, 3, 26, 0.2);
            cursor: pointer;
        }

        .lichsu:hover {
            background-color: #0056b3;
            box-shadow: 4px 6px 12px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <h1>Quản lý đơn hàng</h1>

    <a href="lichsu.php">
        <button type="button" class="lichsu"><i class="fas fa-clipboard-list mr-3"></i> Đơn đã hoàn thành</button>
    </a>

    <div style="clear: both; margin-bottom: 20px;"></div>

    <?php while ($user = mysqli_fetch_assoc($result_users)): ?>
        <?php
        $idUser = $user['idUser'];
        $sql_orders = "SELECT * FROM donhang WHERE idUser = $idUser AND trangthai NOT IN ('Đã hoàn thành', 'Không hoàn thành') ORDER BY ngaydat DESC";
        $result_orders = mysqli_query($link, $sql_orders);
        ?>
        <div class="accordion">👤 Người dùng: <?= htmlspecialchars($user['Username']) ?> (ID: <?= $user['idUser'] ?>)</div>
        <div class="panel">
            <?php if (mysqli_num_rows($result_orders) > 0): ?>
                <?php while ($order = mysqli_fetch_assoc($result_orders)): ?>
                    <div class="donhang-item">
                        🧾 <strong>Đơn hàng ID: <?= $order['idDonHang'] ?></strong><br>
                        Người nhận: <?= htmlspecialchars($order['tennguoinhan']) ?><br>
                        Địa chỉ: <?= htmlspecialchars($order['diachi']) ?><br>
                        Ngày đặt: <?= $order['ngaydat'] ?><br>
                        <span class="trangthai">Trạng thái: <?= $order['trangthai'] ?></span><br>

                        <?php if (strtolower($order['trangthai']) === 'chờ xác nhận'): ?>
                            <form method="post" onsubmit="return confirm('Bạn có chắc muốn xác nhận đơn hàng này không?');" style="display:inline;">
                                <input type="hidden" name="idDonHang" value="<?= $order['idDonHang'] ?>">
                                <button type="submit" name="xacnhandon" class="btn-xacnhan">📦 Xác nhận đơn</button>
                            </form>
                            <br>
                        <?php endif; ?>

                        <span class="toggle-btn" onclick="toggleChiTiet(this)">Xem chi tiết đơn hàng ▼</span>
                        <div class="chitiet">
                            <?php
                            $idDonHang = $order['idDonHang'];
                            $sql_chitiet = "SELECT * FROM chitietdonhang WHERE idDonHang = $idDonHang";
                            $result_chitiet = mysqli_query($link, $sql_chitiet);
                            if (mysqli_num_rows($result_chitiet) > 0):
                            ?>
                                <ul>
                                    <?php while ($ct = mysqli_fetch_assoc($result_chitiet)): ?>
                                        <li>
                                            <strong><?= htmlspecialchars($ct['tenSP']) ?></strong><br>
                                            Giá: <?= number_format($ct['giaSP']) ?> đ<br>
                                            Số lượng: <?= $ct['soluong'] ?><br>
                                            <img src="<?= htmlspecialchars($ct['hinhSP']) ?>" alt="SP">
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php else: ?>
                                <p>Không có sản phẩm trong đơn hàng này.</p>
                            <?php endif; ?>
                        </div>

                        <form method="post" onsubmit="return confirm('Bạn có chắc muốn hoàn thành đơn hàng này?');" style="display:inline;">
                            <input type="hidden" name="idDonHang" value="<?= $order['idDonHang'] ?>">
                            <button type="submit" name="hoanthanh" class="btn-hoanthanh">✅ Hoàn thành đơn</button>
                        </form>

                        <form method="post" onsubmit="return nhapLyDo(this);" style="display:inline;">
                            <input type="hidden" name="idDonHang" value="<?= $order['idDonHang'] ?>">
                            <input type="hidden" name="lydo">
                            <button type="submit" name="khonghoanthanh" class="btn-khonghoanthanh">❌ Không hoàn thành</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Không có đơn hàng chưa hoàn thành cho người dùng này.</p>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>

    <script>
        const acc = document.getElementsByClassName("accordion");
        for (let i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function () {
                this.classList.toggle("active");
                const panel = this.nextElementSibling;
                panel.style.display = (panel.style.display === "block") ? "none" : "block";
            });
        }

        function toggleChiTiet(el) {
            const panel = el.nextElementSibling;
            const showing = panel.style.display === "block";
            panel.style.display = showing ? "none" : "block";
            el.innerText = showing ? "Xem chi tiết đơn hàng ▼" : "Ẩn chi tiết đơn hàng ▲";
        }

        function nhapLyDo(form) {
            const lydo = prompt("Nhập lý do không hoàn thành đơn hàng:");
            if (!lydo || lydo.trim() === "") {
                alert("Bạn phải nhập lý do!");
                return false;
            }
            form.querySelector('input[name="lydo"]').value = lydo;
            return true;
        }
    </script>
</body>
</html>
