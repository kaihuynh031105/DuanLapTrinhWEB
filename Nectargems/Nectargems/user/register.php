
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang sức Nectar Gems</title>
    <link rel="stylesheet" href="styles.css">
    <script src="js/jquery.min.js"></script>
    <style>
   body {
      background: url('../hinh/vongtay5.jpg') no-repeat center center fixed;
      background-size: cover;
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
             <!-- Kiểm tra đăng nhập -->
                <ul class="account-links">
                 <?php if (isset($_SESSION['user_idUser']) && $_SESSION['user_role'] === 'nguoidung'): ?>
                    <li><span class="welcome">Xin chào, <?= htmlspecialchars($_SESSION['user_HoTen']) ?></span></li>
                    <li><a href="logout.php">Đăng xuất</a></li>
                 <?php else: ?>
                    <li><a href="register.php">Đăng ký</a></li>
                    <li><a href="login.php">Đăng nhập</a></li>
                 <?php endif; ?>
                </ul>

    </nav>

    <!-- Khu vực giới thiệu -->
    <main>
         <div id="wrapper">
            <form onsubmit="return checkregister();" class="register" name="fregister" method="post"  action="xulydangky.php">
                <h1 class="heading"><B>ĐĂNG KÝ TÀI KHOẢN</B> </h1>
                <div class="group">
                    <input type="text" class="input" name ="hoten" placeholder="Họ Tên">
                </div>
                <div class="group">
                    <input type="number" class="input" name ="sdt" placeholder="Số Điện Thoại">
                </div>
                <div class="group">
                    <input type="email" class="input" name ="email" placeholder="email">
                </div>
                <div class="group">
                    <input type="text" class="input" name ="Diachi" placeholder="Địa Chỉ">
                </div>
                 <div class="group">
                    <input type="text" class="input" name ="u" placeholder="username">
                </div>
                <div class="group">
                    <input type="password" class="input" name ="p" placeholder="password">
                </div>
                <div class="group">
                    <input type="password" class="input" name="confirm_password" placeholder="Re-enter password">
                </div>
                <input type="submit" name="sub" value="xác nhận" class="submit">
                <input type="button" value="quay lại" class="submit" onclick="window.location.href='login.php';">
            </form>
        </div>
    </main>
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
<script src="checkregister.js"></script>
</html>