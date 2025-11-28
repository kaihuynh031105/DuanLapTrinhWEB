document.addEventListener("DOMContentLoaded", function () {
    let productMenu = document.getElementById("showProducts");
    let productSection = document.getElementById("productList");

    productMenu.addEventListener("click", function (event) {
        event.preventDefault(); // Ngăn chặn mở trang mới

        // Kích hoạt hiệu ứng xuất hiện sản phẩm
        productSection.style.display = "block";
        setTimeout(() => {
            productSection.style.opacity = "1";
            productSection.style.transform = "translateY(0)";
        }, 50);
    });
});
console.log("Trang đã tải xong!");
function toggleInput(id) {
    let box = document.getElementById(id);
    box.style.display = (box.style.display === "none") ? "block" : "none";
}

function muaHang(idSP, tenSP, giaSP, hinh) {
    let sl = parseInt(document.getElementById('sl_mua_' + idSP).value);
    if (isNaN(sl) || sl <= 0) return alert("Số lượng không hợp lệ");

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

function themVaoGio(idSP, tenSP, giaSP, hinh) {
    let sl = parseInt(document.getElementById('sl_gio_' + idSP).value);
    if (sl <= 0) return alert("Số lượng không hợp lệ");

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
