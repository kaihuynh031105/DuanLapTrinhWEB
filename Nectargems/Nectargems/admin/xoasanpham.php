<?php
$conn = mysqli_connect("localhost", "root", "", "webbanhang");
mysqli_set_charset($conn, "utf8");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Lấy ảnh
    $res = mysqli_query($conn, "SELECT HinhanhSP FROM sanpham WHERE idSP = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        if (file_exists($row['HinhanhSP'])) unlink($row['HinhanhSP']);
    }
    // Xóa DB
    mysqli_query($conn, "DELETE FROM sanpham WHERE idSP = $id");
}
header("Location: chinhSLSP.php?deleted=1&id=$id");
exit;

?>
