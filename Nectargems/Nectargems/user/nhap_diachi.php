<?php
include("ktradn.php");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập địa chỉ nhận hàng</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }
        .form-box {
            width: 400px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 12px;
            background-color: #f9f9f9;
        }
        .form-box h2 {
            margin-bottom: 15px;
        }
        .form-box label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        .form-box input[type="text"],
        .form-box input[type="tel"] {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .form-box button {
            margin-top: 15px;
            padding: 10px 15px;
            background-color: seagreen;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Thêm địa chỉ nhận hàng</h2>
    <form method="POST" action="luu_diachi.php">
        <label>Họ tên người nhận:</label>
        <input type="text" name="tennguoinhan" required>

        <label>Địa chỉ:</label>
        <input type="text" name="diachi" required>

        <label>Số điện thoại:</label>
        <input type="tel" name="sdt" required>

        <button type="submit">Lưu địa chỉ</button>
    </form>
</div>

</body>
</html>
