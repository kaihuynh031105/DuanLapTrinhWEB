<?php
include("ktradn.php");
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <script src="js/jquery.min.js"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        .wrapper {
            max-width: 900px;
            width: 100%;
        }
        #cart-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        .sp-wrapper {
            flex: 1 1 250px;
            max-width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 10px;
        }
        .sp {
            width: 100%;
            border: 1px solid #ccc;
            padding: 10px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sp img {
            width: 100px;
            margin: 0 auto;
        }
        .sp h3 {
            font-size: 14px;
            margin: 5px 0;
            height: 2.8em;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        .sp p {
            margin: 5px 0;
        }
        .chinhsl {
            height: 20px;
            width: 40px;
            text-align: center;
        }
        .checkbox-wrapper {
            margin-top: 5px;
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
        form {
            text-align: center;
        }
        button {
            padding: 8px 16px;
            margin-top: 20px;
        }
        .back-link {
            display: inline-block;
            margin: 20px 0 0 0;
            text-decoration: none;
            background: #3498db;
            color: #fff;
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: bold;
        }
        #tong-tien {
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
<a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:30px;">&larr; Quay lại</a>
    <main>
        <section class="hero">
            <h1>Giỏ hàng của bạn</h1>
        </section>
        <div class="wrapper">
            <form id="formCart" method="POST" action="thanhtoan.php" onsubmit="return chonMua();">
                <div id="cart-container"></div>
                <div id="tong-tien"></div>
                <br>
                <button type="submit">Mua sản phẩm đã chọn</button>
            </form>
        </div>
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
        let cart = JSON.parse(localStorage.getItem('cart')) || {};
        const container = document.getElementById("cart-container");

        function renderCart() {
            container.innerHTML = "";
            if (Object.keys(cart).length === 0) {
                container.innerHTML = "<p>Giỏ hàng đang trống.</p>";
                document.getElementById("tong-tien").innerText = "";
                return;
            }
            for (let id in cart) {
                let sp = cart[id];
                let wrapper = document.createElement("div");
                wrapper.classList.add("sp-wrapper");
                let div = document.createElement("div");
                div.classList.add("sp");
                div.innerHTML = `
                    <img src="${sp.hinh}" alt="">
                    <h3>${sp.ten}</h3>
                    <p>Giá: ${sp.gia.toLocaleString()} đ</p>
                    <label>Số lượng: 
                        <input class="chinhsl" type="number" name="soluong_${id}" value="${sp.soluong}" min="0" onchange="capNhatSL(${id}, this.value)">
                    </label>
                    <input type="hidden" name="ten_${id}" value="${sp.ten}">
                    <input type="hidden" name="gia_${id}" value="${sp.gia}">
                    <input type="hidden" name="hinh_${id}" value="${sp.hinh}">
                `;
                let checkbox = document.createElement("div");
                checkbox.classList.add("checkbox-wrapper");
                checkbox.innerHTML = `
                    <input type="checkbox" name="chonmua[]" value="${id}" onchange="capNhatTongTien()"> Chọn mua
                `;
                wrapper.appendChild(div);
                wrapper.appendChild(checkbox);
                container.appendChild(wrapper);
            }
            capNhatTongTien();
        }

        function capNhatSL(id, value) {
            value = parseInt(value);
            if (isNaN(value) || value <= 0) {
                delete cart[id];
            } else {
                cart[id].soluong = value;
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function capNhatTongTien() {
            let tong = 0;
            for (let id in cart) {
                let checkbox = document.querySelector(`input[name="chonmua[]"][value="${id}"]`);
                if (checkbox && checkbox.checked) {
                    tong += cart[id].gia * cart[id].soluong;
                }
            }
            document.getElementById("tong-tien").innerText = "Tổng tiền: " + tong.toLocaleString() + " đ";
        }

        function chonMua() {
            if (Object.keys(cart).length === 0) {
                alert("Giỏ hàng của bạn đang trống.");
                return false; // ngăn submit
            }
            let buy = {};
            let daChon = false;
            for (let id in cart) {
                let checkbox = document.querySelector(`input[name="chonmua[]"][value="${id}"]`);
                if (checkbox && checkbox.checked) {
                    buy[id] = cart[id];
                    daChon = true;
                }
            }
            if (!daChon) {
                alert("Vui lòng chọn ít nhất 1 sản phẩm để mua.");
                return false; // ngăn submit
            }
            localStorage.setItem('buy', JSON.stringify(buy));
            localStorage.setItem('cart', JSON.stringify(cart));
            return true; // cho phép submit
        }
        renderCart();
    </script>
</body>
</html>
