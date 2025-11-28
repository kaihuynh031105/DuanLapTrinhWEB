<?php
$link = @mysqli_connect("localhost", "root", "") or die(" Lỗi kết nối DB");
mysqli_select_db($link, "webbanhang") or die(" Không tồn tại CSDL");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $HoTen    = $_POST["hoten"];
    $Username = $_POST["u"];
    $Password = $_POST["p"]; 
    $hashedPassword = $Password;
    $Email    = $_POST["email"];
    $sdt      = $_POST["sdt"];
    $Diachi      = $_POST["Diachi"];

    // Kiểm tra trùng username
    $checkQuery = "SELECT * FROM `user` WHERE `Username` = ?";
    $checkStmt = mysqli_prepare($link, $checkQuery);
    if (!$checkStmt) {
        die(" Lỗi khi chuẩn bị statement: " . mysqli_error($link));
    }
    mysqli_stmt_bind_param($checkStmt, "s", $Username);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($checkResult) > 0) {
        die(" Username đã tồn tại.");
    }

    // INSERT DỮ LIỆU
    $sql = "INSERT INTO `user` (HoTen, Username, Password , Email, sdt, Diachi, role) VALUES (?, ?, ?, ?, ?, ?,'nguoidung')";
    $stmt = mysqli_prepare($link, $sql);
    if (!$stmt) {
        die(" Lỗi khi prepare statement: " . mysqli_error($link));
    }

    mysqli_stmt_bind_param($stmt, "ssssss", $HoTen , $Username, $hashedPassword, $Email, $sdt,$Diachi);
    if (mysqli_stmt_execute($stmt)) {
        header("Location:login.php");
        exit();
    } else {
        echo " Đăng ký thất bại: " . mysqli_error($link);
    }

    mysqli_stmt_close($stmt);
    mysqli_stmt_close($checkStmt);
}
mysqli_close($link);
?>
