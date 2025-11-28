<?php
include("ktradn.php");

$link = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($link, "utf8");

$idUser = $_SESSION['user_idUser'];

$ten = $_POST['tennguoinhan'] ?? '';
$diachi = $_POST['diachi'] ?? '';
$sdt = $_POST['sdt'] ?? '';

if ($ten && $diachi && $sdt) {
    $ten = mysqli_real_escape_string($link, $ten);
    $diachi = mysqli_real_escape_string($link, $diachi);
    $sdt = mysqli_real_escape_string($link, $sdt);

    $sql = "INSERT INTO inforuser (idUser, tennguoinhan, diachi, sdt)
            VALUES ($idUser, '$ten', '$diachi', '$sdt')";
    mysqli_query($link, $sql);

    // Sau khi thêm xong → quay về trang thanh toán
    header("Location: thanhtoan.php");
    exit();
} else {
    echo "Vui lòng nhập đầy đủ thông tin.";
}
?>
