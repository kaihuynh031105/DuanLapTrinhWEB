// Hiện/ẩn khung nhập số lượng
function toggleInput(id) {
    let box = document.getElementById(id);
    if (box) {
        box.style.display = (box.style.display === "none") ? "block" : "none";
    }
}

// Mua hàng ngay (chuyển sang trang thanh toán)
function muaHang(idSP, tenSP, giaSP, hinh, tonKho) {
    let slInput = document.getElementById('sl_mua_' + idSP);
    if (!slInput) return alert("Không tìm thấy ô nhập số lượng.");

    let sl = parseInt(slInput.value);
    if (isNaN(sl) || sl <= 0) {
        return alert("Số lượng không hợp lệ");
    }

    if (tonKho <= 0) {
        return alert("Sản phẩm đã hết hàng!");
    }

    if (sl > tonKho) {
        return alert("Số lượng vượt quá tồn kho!");
    }

    // Tạo đơn hàng mới
    let buy = {};
    buy[idSP] = {
        ten: tenSP,
        gia: giaSP,
        hinh: hinh,
        soluong: sl
    };

    localStorage.setItem('buy', JSON.stringify(buy));
    window.location.href = 'thanhtoan.php';
}

// Thêm sản phẩm vào giỏ hàng (localStorage)
function themVaoGio(idSP, tenSP, giaSP, hinh, tonKho) {
    let slInput = document.getElementById('sl_gio_' + idSP);
    if (!slInput) return alert("Không tìm thấy ô nhập số lượng.");

    let sl = parseInt(slInput.value);
    if (isNaN(sl) || sl <= 0) {
        return alert("Số lượng không hợp lệ");
    }

    if (tonKho <= 0) {
        return alert("Sản phẩm đã hết hàng!");
    }

    if (sl > tonKho) {
        return alert("Số lượng vượt quá tồn kho!");
    }

    let cart = JSON.parse(localStorage.getItem('cart')) || {};

    if (cart[idSP]) {
        cart[idSP].soluong += sl;
    } else {
        cart[idSP] = {
            ten: tenSP,
            gia: giaSP,
            hinh: hinh,
            soluong: sl
        };
    }

    localStorage.setItem('cart', JSON.stringify(cart));
    alert("Đã thêm vào giỏ hàng!");
}
