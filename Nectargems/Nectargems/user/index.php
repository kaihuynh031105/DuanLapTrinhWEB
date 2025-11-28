<?php
include("ktradn.php");

$conn = mysqli_connect("localhost", "root", "", "webbanhang");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// Lấy 8 sản phẩm ngẫu nhiên
$sql = "SELECT * FROM sanpham ORDER BY RAND() LIMIT 16";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Trang sức Nectar Gems</title>
        <link rel="stylesheet" href="styles.css">
        <script src="js/jquery.min.js"></script>
        <script src="localstorage.js"></script>
        <style>
            .product-container {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                /* giảm khoảng cách giữa các sản phẩm */
                margin: 20px auto;
                justify-content: flex-start;
                /* canh trái thay vì dàn đều */
                max-width: 1000px;
                /* không cho tràn full màn hình */
            }

            /* mỗi sản phẩm */
            .product {
                width: 200px;
                /* giảm chiều rộng từng sản phẩm */
                border: 1px solid #ccc;
                padding: 10px;
                text-align: center;
                box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
                position: relative;
            }

            /* hình ảnh */
            .product img {
                width: 140px;
                height: auto;
                object-fit: cover;
            }

            /* hộp số lượng */
            .soluong-box {
                margin-top: 5px;
            }

            /* input chỉnh số lượng */
            .chinhsl {
                height: 25px !important;
                width: 40px !important;
                text-align: center !important;
            }

            /* ẩn spinner trình duyệt */
            input[type=number]::-webkit-inner-spin-button,
            input[type=number]::-webkit-outer-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            input[type=number] {
                -moz-appearance: textfield;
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

        <!-- Menu chính -->
        <nav class="main-menu">
            <ul>
                <li>
                <a href="<?php 
                    if (isset($_SESSION['user_idUser']) && $_SESSION['user_role'] === 'nguoidung') {
                        echo 'index.php';
                    } else {
                        echo 'trangchu.php';
                    }
                ?>">
                    Trang chủ
                </a>
            </li>
                <li class="menu-item">
                <a href="sanpham.php">Sản phẩm</a>
                <ul class="submenu">
                    <li><a href="sanpham.php?loai=nhan">Nhẫn</a></li>
                    <li><a href="sanpham.php?loai=vongtay">Vòng Tay</a></li>
                    <li><a href="sanpham.php?loai=vongco">Vòng Cổ</a></li>
                    <li><a href="sanpham.php?loai=bongtai">Bông Tai</a></li>
                </ul>
            </li>
                <li><a href="contact.php">Liên hệ</a></li>
                <li><a href="news.php">Tin tức</a></li>
                <li><a href="cart.php"> Giỏ hàng</a></li>
                <li><a href="my_order.php"> Đơn Hàng</a></li>
                <!-- Kiểm tra đăng nhập -->
                <ul class="account-links">
                    <?php if (isset($_SESSION['user_idUser']) && $_SESSION['user_role'] ==='nguoidung'): ?>
                        <li><a class="welcome" href="hoso.php">Xin chào,<?= htmlspecialchars($_SESSION['user_HoTen']) ?></a></li>
                        <li><a href="logout.php">Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a href="register.php">Đăng ký</a></li>
                        <li><a href="login.php">Đăng nhập</a></li>
                    <?php endif; ?>
                </ul>

            </ul>
        </nav>

        <!-- Khu vực giới thiệu -->
        <main>
            <section class="hero">
                <h1>Chào mừng đến với Trang sức Nectar Gems</h1>
                <p>Khám phá bộ sưu tập trang sức cao cấp của chúng tôi.</p>
            </section>
        </main>
        <!-- poster banner -->
        <div class="banner-slider">
            <div class="slide active">
                <img src="../hinh/poster1.jpg" alt="Banner 1">
            </div>
            <div class="slide">
                <img src="../hinh/poster2.jpg" alt="Banner 2">
            </div>
            <div class="slide">
                <img src="../hinh/poster3.jpg" alt="Banner 3">
            </div>
            <div class="slide">
                <img src="../hinh/poster4.jpg" alt="Banner 4">
            </div>

        </div>
        <div class="product-container">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="product">
            <img src="<?= $row['HinhanhSP'] ?>" alt="<?= htmlspecialchars($row['TenSP']) ?>">
            <h3><?= htmlspecialchars($row['TenSP']) ?></h3>
            <p><?= number_format($row['GiaSP']) ?> đ</p>
            <a href="chitiet_sanpham.php?id=<?= $row['idSP'] ?>">Xem chi tiết</a>
        </div>
    <?php endwhile; ?>
</div>
        <!-- Footer -->
        <footer>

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

                setInterval(showNextSlide, 4000); // 4 giây đổi ảnh
            }
        </script>

    </body>

</html>