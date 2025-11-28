<?php
include("ktradn.php");
// Kết nối đến CSDL webbanhang
$link = mysqli_connect("localhost", "root", "", "webbanhang");

if (!$link) {
    die("Lỗi kết nối: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Tin Tức</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>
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
        /* Bài viết */
        .baiviet {
            border-bottom: 1px solid #ddd;
            padding: 20px;
            background-color: white;
            max-width: 800px;
            margin: 20px auto;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .tieude {
            font-weight: bold;
            font-size: 24px;
            color: #ff6600;
            margin-bottom: 5px;
        }
        .ngaydang {
            color: #666;
            font-size: 13px;
            font-style: italic;
            margin-bottom: 10px;
        }
        .noidung {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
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


    <main>
        <section class="hero">
            <h1>Danh sách tin tức hot</h1>
        </section>
        <?php
        // Truy vấn dữ liệu từ bảng tintuc trong CSDL webbanhang
        $sql = "SELECT * FROM tintuc ORDER BY ngaydang DESC";
        $result = mysqli_query($link, $sql);

        // Hiển thị dữ liệu
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='baiviet'>";
                echo "<div class='tieude'>" . htmlspecialchars($row['tieude']) . "</div>";
                echo "<div class='ngaydang'>Ngày đăng: " . $row['ngaydang'] . "</div>";
                echo "<div class='noidung'>" . nl2br(htmlspecialchars($row['noidung'])) . "</div>";
                echo "</div>";
            }
        } else {
            echo "<p>Không có bài viết nào.</p>";
        }

        // Đóng kết nối
        mysqli_close($link);
        ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Cột 1: Logo và thông tin liên hệ -->
            <div class="footer-column">
                <img src="../hinh/logo.jpg" alt="Logo Nectar Gems" class="footer-logo">
                <p>&copy; 2025 Trang sức Nectar Gems. Mọi quyền được bảo lưu.</p>
                <p><strong>Công Ty Trang Sức Nectar Gems</strong></p>
                <p>Địa chỉ: 123 Đường Trang Sức, TP.HCM</p>
                <p>Hotline: <a href="tel:0123456789">0123 456 789</a></p>
                <p>Email: <a href="mailto:trangsuc@nectargems.vn">trangsuc@nectargems.vn</a></p>
            </div>
            <!-- Cột 2: Giới thiệu -->
            <div class="footer-column">
                <h4>VỀ CHÚNG TÔI</h4>
                <ul>
                    <li><a href="#">Giới thiệu</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                    <li><a href="#">Đối tác</a></li>
                    <li><a href="#">Hệ thống cửa hàng</a></li>
                </ul>
            </div>
            <!-- Cột 3: Hướng dẫn -->
            <div class="footer-column">
                <h4>HỖ TRỢ KHÁCH HÀNG</h4>
                <ul>
                    <li><a href="#">Hướng dẫn mua hàng</a></li>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Chính sách bảo hành</a></li>
                    <li><a href="#">Câu hỏi thường gặp</a></li>
                </ul>
            </div>
            <!-- Cột 4: Mạng xã hội -->
            <div class="footer-column">
                <h4>KẾT NỐI VỚI CHÚNG TÔI</h4>
                <div class="social-icons">
                    <a href="#"><img src="../hinh/logofb.avif" alt="Facebook"></a>
                    <a href="#"><img src="../hinh/logoinsta.avif" alt="Instagram"></a>
                    <a href="#"><img src="../hinh/logoytb.png" alt="YouTube"></a>
                    <a href="#"><img src="../hinh/logoemail.avif" alt="Email"></a>
                </div>
                <p>Theo dõi Zalo để nhận khuyến mãi:</p>
                <img src="../hinh/logozalo.jpg" alt="Zalo" class="zalo-icon">
            </div>
        </div>
    </footer>

    <script>
        let current = 0;
        const slides = document.querySelectorAll('.banner-slider .slide');
        const total = slides.length;

        if (total > 1) {
            function showNextSlide() {
                slides[current].classList.remove('active');
                current = (current + 1) % total;
                slides[current].classList.add('active');
            }
            setInterval(showNextSlide, 4000);
        }
    </script>
</body>
</html>
