<?php
include("ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

$idUser = $_SESSION['user_idUser'];
$ds_diachi = [];

$sql = "SELECT STT, tennguoinhan, diachi, sdt FROM inforuser WHERE idUser = $idUser";
$result = mysqli_query($link, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $ds_diachi[] = $row;
}

if (count($ds_diachi) === 0) {
    header("Location: nhap_diachi.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

    <head>
        <meta charset="UTF-8">
        <title>Thanh Toán</title>
        <link rel="stylesheet" href="styles.css">
        <style>
            #donhang {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            #formThanhToan {
                display: flex;
                flex-direction: column;
                align-items: center;
                margin-top: 30px;
            }

            .sp {
                border: 1px solid #ccc;
                padding: 10px;
                width: 200px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-sizing: border-box;
                background-color: #fff;
                height: 300px;
            }

            .sp img {
                width: 100px;
                height: auto;
                margin: 0 auto;
            }

            .sp strong {
                display: block;
                margin: 10px 0 5px;
            }

            .chinhsl {
                height: 20px;
                width: 20px;
                text-align: center;
            }

            input[type=number]::-webkit-inner-spin-button,
            input[type=number]::-webkit-outer-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            input[type=number] {
                -moz-appearance: textfield;
            }

            .tongtien {
                font-weight: bold;
                margin-top: 20px;
                font-size: 18px;
            }

            .btns {
                margin-top: 20px;
                align-self: flex-start;
            }

            .btns button,
            .btns a {
                margin-right: 10px;
                padding: 8px 12px;
                font-size: 14px;
            }
            h3{
                float: left;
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
                <li><a href="contact.html">Liên hệ</a></li>
                <li><a href="news.html">Tin tức</a></li>
                <li><a href="cart.php"> Giỏ hàng</a></li>
                <li><a href="my_order.php"> Đơn Hàng</a></li>
                <ul class="account-links">
                    <?php if (isset($_SESSION['user_idUser']) && $_SESSION['user_role'] === 'nguoidung'): ?>
                        <li><a class="welcome" href="hoso.php">Xin chào,
                                <?= htmlspecialchars($_SESSION['user_HoTen']) ?></a></li>
                        <li><a href="logout.php">Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a href="register.php">Đăng ký</a></li>
                        <li><a href="login.php">Đăng nhập</a></li>
                    <?php endif; ?>
                </ul>
            </ul>
        </nav>

        <main>
            <section class="hero">
                <h1>Thông tin đơn hàng</h1>
            </section>
        </main>
        <form id="formThanhToan" method="POST" action="xulydonhang.php">
            <div id="donhang"></div>
            <div class="tongtien" id="tongtien"></div>

            <!-- ✅ Địa chỉ nhận hàng nằm dưới tổng tiền -->
            <h3>Chọn địa chỉ nhận hàng</h3>
            <div class="thongtin-nguoinhan">
                <?php foreach ($ds_diachi as $diachi): ?>
                    <div style="margin-bottom: 15px; border: 1px solid #ccc; padding: 10px; border-radius: 5px; float:left;">
                        <label style="display: block;">
                            <input type="radio" name="id_diachi" value="<?= $diachi['STT'] ?>" required>
                            <div style="margin-left: 10px; display: inline-block;">
                                <div><strong>Tên người nhận:</strong> <?= htmlentities($diachi['tennguoinhan']) ?></div>
                                <div><strong>Địa chỉ:</strong> <?= htmlentities($diachi['diachi']) ?></div>
                                <div><strong>Số điện thoại:</strong> <?= htmlentities($diachi['sdt']) ?></div>
                            </div>
                        </label>
                    </div>
                <?php endforeach; ?>

            </div>
            <div class="btns">
                <a href="index.php">← Về trang chủ</a>
                <button type="submit">Mua hàng</button>
            </div>
        </form>

        <!-- thêm địa chỉ mới -->
        <form action="nhap_diachi.php" method="get" style="margin-top: 10px;">
            <button type="submit">+ Thêm địa chỉ nhận hàng mới</button>
        </form>

        <script>
            function capNhatDonHang() {
                let buy = JSON.parse(localStorage.getItem('buy'));
                let output = "";
                let tong = 0;

                if (buy && Object.keys(buy).length > 0) {
                    for (let id in buy) {
                        let sp = buy[id];
                        let thanhtien = sp.gia * sp.soluong;
                        tong += thanhtien;

                        output += `
                <div class="sp" id="sp_${id}">
                    <img src="${sp.hinh}" alt="${sp.ten}">
                    <strong>${sp.ten}</strong>
                    <p>Giá: ${sp.gia.toLocaleString()} đ</p>
                    <label>Số lượng:
                        <input class="chinhsl" type="number" name="soluong_${id}" value="${sp.soluong}" min="0"
                            onchange="doiSoLuong(${id}, this.value)">
                    </label>
                    <p>Thành tiền: <span id="thanhtien_${id}">${thanhtien.toLocaleString()} đ</span></p>
                    <input type="hidden" name="ten_${id}" value="${sp.ten}">
                    <input type="hidden" name="gia_${id}" value="${sp.gia}">
                    <input type="hidden" name="hinh_${id}" value="${sp.hinh}">
                </div>
            `;
                    }
                    document.getElementById("tongtien").innerText = "Tổng tiền: " + tong.toLocaleString() + " đ";
                } else {
                    output = "<p>Không có sản phẩm nào được chọn để thanh toán.</p>";
                    document.getElementById("tongtien").innerText = "";
                }

                document.getElementById("donhang").innerHTML = output;
            }

            function doiSoLuong(idSP, soLuongMoi) {
                let buy = JSON.parse(localStorage.getItem('buy')) || {};
                soLuongMoi = parseInt(soLuongMoi);

                if (soLuongMoi <= 0) {
                    delete buy[idSP];
                    document.getElementById("sp_" + idSP).remove();
                } else {
                    buy[idSP].soluong = soLuongMoi;
                    document.getElementById("thanhtien_" + idSP).innerText =
                        (buy[idSP].gia * soLuongMoi).toLocaleString() + " đ";
                }

                localStorage.setItem('buy', JSON.stringify(buy));
                capNhatDonHang();

                if (Object.keys(buy).length === 0) {
                    document.getElementById("donhang").innerHTML = "<p>Không có sản phẩm nào được chọn để thanh toán.</p>";
                    document.getElementById("tongtien").innerText = "";
                }
            }

            capNhatDonHang();
        </script>

        <footer class="footer">
            <div class="footer-container">
                <div class="footer-column">
                    <img src="../hinh/logo.jpg" alt="Logo Nectar Gems" class="footer-logo">
                    <p>&copy; 2025 Trang sức Nectar Gems. Mọi quyền được bảo lưu.</p>
                    <p><strong>Công Ty Trang Sức Nectar Gems</strong></p>
                    <p>Địa chỉ: 123 Đường Trang Sức, TP.HCM</p>
                    <p>Hotline: <a href="tel:0123456789">0123 456 789</a></p>
                    <p>Email: <a href="mailto:trangsuc@nectargems.vn">trangsuc@nectargems.vn</a></p>
                </div>
                <div class="footer-column">
                    <h4>VỀ CHÚNG TÔI</h4>
                    <ul>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Đối tác</a></li>
                        <li><a href="#">Hệ thống cửa hàng</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>HỖ TRỢ KHÁCH HÀNG</h4>
                    <ul>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Chính sách bảo hành</a></li>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                    </ul>
                </div>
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

    </body>

</html>