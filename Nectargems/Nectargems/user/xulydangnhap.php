<?php
session_start();

if (isset($_SESSION['user_idUser'])) {
    // Đã đăng nhập rồi thì chuyển thẳng về trang index
    header("Location:index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $link = @mysqli_connect("localhost", "root", "") or die("Không thể kết nối đến server");
    mysqli_select_db($link, "webbanhang") or die("Không tồn tại DB");

    $Username = trim($_POST['u']);
    $Password = $_POST['p'];

    // Chuẩn bị câu truy vấn
    $stmt = mysqli_prepare($link, "SELECT idUser, HoTen, Username, Password, role FROM user WHERE Username = ?");
    mysqli_stmt_bind_param($stmt, "s", $Username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($Password === $row['Password']) {
            // Lưu thông tin vào session
            $_SESSION['user_idUser'] = $row['idUser'];
            $_SESSION['user_HoTen'] = $row['HoTen'];
            $_SESSION['user_Username'] = $row['Username'];
            $_SESSION['user_role'] = $row['role'];
        if ($row['role'] === 'admin') {
            header("Location:../admin/admin.php");
        } else if ($row['role'] === 'nguoidung') {
            header("Location:index.php");
        } else {
        // Nếu role không xác định, chuyển về trang login hoặc trang mặc định
            header("Location:login.php?error=role_invalid");
        }
    exit();
    } else {
            header("Location:login.php?error=sai_mat_khau");
            exit();
        }
    } else {
        header("Location:login.php?error=khong_tontai");
        exit();
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else {
    // Nếu truy cập không phải POST, chuyển về trang login
    header("Location:index.php");
    exit();
}
?>
