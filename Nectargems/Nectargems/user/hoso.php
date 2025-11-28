<?php
include("ktradn.php");

// Kết nối DB
$link = mysqli_connect("localhost", "root", "", "webbanhang");
if (!$link) {
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());
}
mysqli_set_charset($link, "utf8");

$idUser = $_SESSION['user_idUser'];
$message = "";

// Nếu người dùng submit form cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = $_POST['hoten'];
    $email = $_POST['email'];
    $sdt = $_POST['sdt'];
    $diachi = $_POST['diachi'];

    $sql_update = "UPDATE user SET HoTen=?, Email=?, sdt=?, Diachi=? WHERE idUser=?";
    $stmt_update = mysqli_prepare($link, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "ssssi", $hoten, $email, $sdt, $diachi, $idUser);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);

    $message = "✅ Cập nhật hồ sơ thành công!";
}

// Lấy lại thông tin user
$sql = "SELECT * FROM user WHERE idUser=?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $idUser);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($link);

if (!$user) {
    echo "<p>Không tìm thấy hồ sơ người dùng.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ sơ người dùng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .hoso-box {
            width: 400px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .hoso-box h2 {
            text-align: center;
            color: #e65c00;
            margin-bottom: 20px;
        }
        .hoso-box label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        .hoso-box input[type="text"],
        .hoso-box input[type="email"] {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 4px;
        }
        .message {
            color: seagreen;
            text-align: center;
            margin-bottom: 10px;
        }
        .btn {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #e65c00;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }
        .btn:hover {
            background: #d35400;
        }
        .links {
            margin-top: 15px;
            text-align: center;
        }
        .links a {
            margin: 0 10px;
            color: #333;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="hoso-box">
    <h2>Hồ sơ của tôi</h2>

    <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Họ tên:</label>
        <input type="text" name="hoten" value="<?= htmlspecialchars($user['HoTen']) ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['Email']) ?>" >

        <label>Số điện thoại:</label>
        <input type="text" name="sdt" value="<?= htmlspecialchars($user['sdt']) ?>" >

        <label>Địa chỉ:</label>
        <input type="text" name="diachi" value="<?= htmlspecialchars($user['Diachi']) ?>">

        <button type="submit" class="btn">Cập nhật hồ sơ</button>
    </form>

    <div class="links">
<a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại</a>
        <a href="logout.php">Đăng xuất</a>
    </div>
</div>

</body>
</html>
