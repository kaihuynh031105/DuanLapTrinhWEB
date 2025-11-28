<?php
include("ktradn.php");
$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idUser = $_SESSION['user_idUser'];

    // Lấy ID địa chỉ được chọn
    $id_diachi = $_POST['id_diachi'];
    $sql_get_address = "SELECT tennguoinhan, diachi, sdt FROM inforuser WHERE STT = $id_diachi AND idUser = $idUser";
    $result = mysqli_query($link, $sql_get_address);
    $row = mysqli_fetch_assoc($result);

    $tennguoinhan = $row['tennguoinhan'];
    $diachi = $row['diachi'];
    $sdt = $row['sdt'];
    $ngaydat = date("Y-m-d H:i:s");

    // Thêm đơn hàng mới vào bảng donhang
    $sql_insert_order = "INSERT INTO donhang (idUser, tennguoinhan, diachi, sdt, ngaydat, trangthai) 
    VALUES ('$idUser', '$tennguoinhan', '$diachi', '$sdt', '$ngaydat', 'chờ xác nhận')";
    mysqli_query($link, $sql_insert_order);

    $idDonHang = mysqli_insert_id($link); // Lấy ID đơn hàng mới vừa thêm

   foreach ($_POST as $key => $value) {
    if (strpos($key, 'ten_') === 0) {
        $idSP = substr($key, 4); // Lấy ID sản phẩm từ tên input

        $tenSP = mysqli_real_escape_string($link, $_POST['ten_' . $idSP]);
        $gia = (int)$_POST['gia_' . $idSP];
        $hinh = mysqli_real_escape_string($link, $_POST['hinh_' . $idSP]);
        $soluong = (int)$_POST['soluong_' . $idSP];

        // ***THÊM idSP VÀO***
        $sql_insert_detail = "INSERT INTO chitietdonhang (idDonHang, idSP, tenSP, giaSP, hinhSP, soluong)
                              VALUES ('$idDonHang', '$idSP', '$tenSP', '$gia', '$hinh', '$soluong')";
        mysqli_query($link, $sql_insert_detail);
    }
}

    // ✅ THÊM ĐOẠN SCRIPT DƯỚI ĐÂY để:
    // 1. Xóa các sản phẩm đã mua khỏi localStorage.buy và localStorage.cart
    // 2. Hiển thị alert thành công và chuyển hướng về index.php
    echo "<script>
        // Lấy sản phẩm đã mua
        let buy = JSON.parse(localStorage.getItem('buy')) || {};
        let cart = JSON.parse(localStorage.getItem('cart')) || {};

        // Xóa từng sản phẩm đã mua khỏi cart
        for (let id in buy) {
            delete cart[id];
        }

        // Cập nhật lại localStorage.cart
        localStorage.setItem('cart', JSON.stringify(cart));

        // Xóa localStorage.buy
        localStorage.removeItem('buy');

        alert('Đặt hàng thành công!');
        window.location.href = 'index.php';
    </script>";
}
?>
