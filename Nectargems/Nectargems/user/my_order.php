<?php
include("ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

$idUser = $_SESSION['user_idUser'];

$sql = "SELECT idDonHang, tennguoinhan, diachi, sdt, ngaydat, trangthai 
        FROM donhang 
        WHERE idUser = $idUser 
        ORDER BY ngaydat DESC";
$result = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng của tôi</title>
    <link rel="stylesheet" href="styles.css">
    <script src="js/jquery.min.js"></script>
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
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .accordion {
            width: 90%;
            margin: 10px auto;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
        }
        .accordion-header {
            padding: 15px;
            background-color: #f7f7f7;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
        }
        .accordion-header:hover {
            background-color: #e0e0e0;
        }
        .accordion-body {
            display: none;
            padding: 15px;
            background-color: #fff;
            border-top: 1px solid #ccc;
        }
        .status-tag {
            padding: 4px 10px;
            border-radius: 5px;
            color: #000;
            font-weight: bold;
        }
        .cho {
            background-color: #fff5cc;
        }
        .dang {
            background-color: #d0ebff;
        }
        .hoanthanh {
            background-color: #d3f9d8;
        }
        .khong {
            background-color: #ffe3e3;
        }
        .product-table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
        .product-table th,
        .product-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        .product-table th {
            background-color: #f2f2f2;
        }
        .product-image {
            width: 60px;
            height: auto;
        }
        .total-price {
            text-align: right;
            margin-top: 10px;
            font-weight: bold;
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
    <!-- Nút quay lại -->
<a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:30px;">&larr; Quay lại</a>

    <main>
        <section class="hero">
            <h1>Đơn hàng của bạn</h1>
        </section>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['idDonHang'];
                $trangthai = strtolower($row['trangthai']);
                $class = "";
                if ($trangthai == "chờ xác nhận")
                    $class = "cho";
                else if ($trangthai == "đang giao")
                    $class = "dang";
                else if ($trangthai == "đã hoàn thành")
                    $class = "hoanthanh";
                else if ($trangthai == "không hoàn thành")
                    $class = "khong";

                // Lấy chi tiết sản phẩm cho đơn hàng
                $sql_ct = "SELECT tenSP, giaSP, hinhSP, soluong FROM chitietdonhang WHERE idDonHang = $id";
                $res_ct = mysqli_query($link, $sql_ct);

                $productRows = "";
                $tongtien = 0;
                while ($ct = mysqli_fetch_assoc($res_ct)) {
                    $tenSP = $ct['tenSP'];
                    $giaSP = $ct['giaSP'];
                    $hinhSP = $ct['hinhSP'];
                    $soluong = $ct['soluong'];
                    $thanhtien = $giaSP * $soluong;
                    $tongtien += $thanhtien;

                    $productRows .= "
                    <tr>
                        <td><img src='$hinhSP' alt='$tenSP' class='product-image'></td>
                        <td>$tenSP</td>
                        <td>" . number_format($giaSP, 0, ',', '.') . "₫</td>
                        <td>$soluong</td>
                        <td>" . number_format($thanhtien, 0, ',', '.') . "₫</td>
                    </tr>
                ";
                }

                echo "
                <div class='accordion'>
                    <div class='accordion-header'>
                        <span>Đơn hàng #$id</span>
                        <span>+</span>
                    </div>
                    <div class='accordion-body'>
                        <p><strong>Người nhận:</strong> {$row['tennguoinhan']}</p>
                        <p><strong>Địa chỉ:</strong> {$row['diachi']}</p>
                        <p><strong>SĐT:</strong> {$row['sdt']}</p>
                        <p><strong>Ngày đặt:</strong> {$row['ngaydat']}</p>
                        <p><strong>Trạng thái:</strong> <span class='status-tag $class'>" . ucfirst($trangthai) . "</span></p>
                        <table class='product-table'>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Tên sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                            $productRows
                        </table>
                        <p class='total-price'>Tổng tiền đơn hàng: " . number_format($tongtien, 0, ',', '.') . "₫</p>
                    </div>
                </div>";
            }
        } else {
            echo "<p style='text-align:center;'>Bạn chưa có đơn hàng nào.</p>";
        }
        ?>
    </main>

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
            setInterval(showNextSlide, 4000); // 4 giây đổi ảnh
        }
    </script>
    <!-- hiệu ứng ẩn hiện -->
    <script>
        const headers = document.querySelectorAll('.accordion-header');
        headers.forEach(header => {
            header.addEventListener('click', () => {
                const body = header.nextElementSibling;
                body.style.display = (body.style.display === 'block') ? 'none' : 'block';
                const icon = header.querySelector('span:last-child');
                icon.textContent = (body.style.display === 'block') ? '−' : '+';
            });
        });
    </script>
</body>
</html>
