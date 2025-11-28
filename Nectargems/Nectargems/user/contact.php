<?php
include("ktradn.php"); // kiểm tra đăng nhập

$link = mysqli_connect("localhost", "root", "", "webbanhang") or die("Lỗi kết nối CSDL");

$hoten = $email = $sdt = "";
$success = false;

if (isset($_SESSION['user_idUser'])) {
    $user_id = $_SESSION['user_idUser'];
    $sql = "SELECT HoTen, Email, sdt FROM user WHERE idUser = $user_id";
    $result = mysqli_query($link, $sql) or die("Lỗi query: " . mysqli_error($link));
    if ($row = mysqli_fetch_assoc($result)) {
        $hoten = $row['HoTen'];
        $email = $row['Email'];
        $sdt = $row['sdt'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $noidung = trim($_POST['noidung'] ?? '');
    if ($noidung) {
        $stmt = mysqli_prepare($link, "INSERT INTO lienhe (idUser, noidung) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "is", $user_id, $noidung);
        mysqli_stmt_execute($stmt);
        $success = true;
    } else {
        echo "<p style='color:red;text-align:center;'>Vui lòng nhập nội dung liên hệ.</p>";
    }
}

// Lấy lịch sử liên hệ của user
$lienhe_list = [];
if (isset($user_id)) {
    $sql_lh = "SELECT * FROM lienhe WHERE idUser = $user_id ORDER BY ngaygui DESC";
    $res_lh = mysqli_query($link, $sql_lh);
    while ($lh = mysqli_fetch_assoc($res_lh)) {
        $lienhe_list[] = $lh;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ - Nectar Gems</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .back-link {
            display: inline-block;
            margin: 20px 0 0 20px;
            text-decoration: none;
            background: #3498db;
            color: #fff;
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: bold;
        }
        .contact-form { max-width: 700px; margin: auto; }
        .lienhe-history { margin-top: 40px; border-top: 1px solid #ccc; padding-top: 20px; }
        .lienhe-item {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .lienhe-item strong { display: inline-block; width: 100px; }
        .phanhoi {
            margin-top: 10px;
            background: #e7f9ed;
            border-left: 4px solid seagreen;
            padding: 10px;
        }
        .cho-phanhoi {
            margin-top: 10px;
            color: #888;
            font-style: italic;
        }
    </style>
</head>
<body>
  <header>
            <div class="logo">
                <img src="../hinh/logo.jpg" alt="Logo">
                <h1>Trang sức Nectar Gems</h1>
            </div>

            <form onsubmit="return checksearch();" id="formtim" name="formtim" action="#" method="get">
                <input onclick="if (this.value == 'Tìm kiếm') this.value=''"
                    onblur="if (this.value == '') this.value='Tìm kiếm'" name="tukhoa" id="tukhoa" type="text"
                    value="Tìm kiếm" />
                <input name="btntim" id="btntim" type="submit" value="TÌM" />
            </form>
        </header>
<a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:30px;">&larr; Quay lại</a>
<main style="margin-top: 40px;">
    <div class="contact-form">
        <h2>Liên hệ với shop</h2>
        <?php if ($success): ?>
            <p style="color:green; text-align:center; font-weight:bold;">✅ Cảm ơn bạn đã liên hệ!</p>
        <?php endif; ?>

        <form method="post">
            <p><strong>Họ tên:</strong> <?= htmlspecialchars($hoten) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>SĐT:</strong> <?= htmlspecialchars($sdt) ?></p>

            <label for="noidung">Nội dung:</label>
            <textarea name="noidung" id="noidung" rows="5" required></textarea>

            <button type="submit">Gửi</button>
        </form>

        <?php if (!empty($lienhe_list)): ?>
            <div class="lienhe-history">
                <h3>Lịch sử liên hệ và phản hồi</h3>
                <?php foreach ($lienhe_list as $lh): ?>
                    <div class="lienhe-item">
                        <div><strong>Ngày gửi:</strong> <?= htmlspecialchars($lh['ngaygui']) ?></div>
                        <div><strong>Họ tên:</strong> <?= htmlspecialchars($hoten) ?></div>
                        <div><strong>Email:</strong> <?= htmlspecialchars($email) ?></div>
                        <div><strong>SĐT:</strong> <?= htmlspecialchars($sdt) ?></div>
                        <div><strong>Nội dung:</strong> <?= nl2br(htmlspecialchars($lh['noidung'])) ?></div>

                        <?php if (!empty($lh['phanhoi'])): ?>
                            <div class="phanhoi">
                                <strong>Phản hồi từ shop:</strong> <?= nl2br(htmlspecialchars($lh['phanhoi'])) ?>
                            </div>
                        <?php else: ?>
                            <div class="cho-phanhoi">⏳ Vui lòng chờ phản hồi của shop.</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-column">
            <img src="../hinh/logo.jpg" alt="Logo Nectar Gems" class="footer-logo">
            <p>&copy; 2025 Trang sức Nectar Gems. Mọi quyền được bảo lưu.</p>
        </div>
        <div class="footer-column">
            <h4>VỀ CHÚNG TÔI</h4>
            <ul>
                <li><a href="#">Giới thiệu</a></li>
                <li><a href="#">Tuyển dụng</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>HỖ TRỢ KHÁCH HÀNG</h4>
            <ul>
                <li><a href="#">Hướng dẫn mua hàng</a></li>
                <li><a href="#">Chính sách đổi trả</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>KẾT NỐI VỚI CHÚNG TÔI</h4>
            <a href="#"><img src="../hinh/logofb.avif" alt="Facebook"></a>
        </div>
    </div>
</footer>
</body>
</html>
