<?php
$conn = mysqli_connect("localhost", "root", "", "webbanhang");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

$sql_loai = "SELECT * FROM loaisp";
$res_loai = mysqli_query($conn, $sql_loai);

$msg = "";

function getFolderByLoai($idLoai) {
    switch ($idLoai) {
        case 1: return "../hinh/BÔNG TAI/";
        case 2: return "../hinh/VÒNG TAY/";
        case 3: return "../hinh/VÒNG CỔ/";
        case 4: return "../hinh/NHẪN/";
        default: return "../hinh/";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = mysqli_real_escape_string($conn, $_POST["ten"]);
    $loai = intval($_POST["loai"]);
    $gia = floatval($_POST["gia"]);
    $sl = intval($_POST["sl"]);
    $mota = mysqli_real_escape_string($conn, $_POST["mota"]);
    $folder = getFolderByLoai($loai) . str_replace("/", "-", $ten);
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }

    $target_file = $folder . "/anhdaidien.png";
    $save_path_in_db = $target_file; // lưu nguyên ../hinh/... vào DB

    if (move_uploaded_file($_FILES["hinh"]["tmp_name"], $target_file)) {
        $sql_insert = "INSERT INTO sanpham (idLSP, TenSP, HinhanhSP, MotaSP, GiaSP, SL)
                       VALUES ($loai, '$ten', '$save_path_in_db', '$mota', $gia, $sl)";
        if (mysqli_query($conn, $sql_insert)) {
           $msg = "<div class='msg-success'>Thêm sản phẩm thành công!<br>
            <a href='chinhSLSP.php' class='btn-back'>← Quay lại </a>
        </div>";
        } else {
            $msg = "<div class='msg-error'>Lỗi DB: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $msg = "<div class='msg-error'>Upload thất bại. Kiểm tra quyền thư mục.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Thêm sản phẩm mới</title>
    <link rel="stylesheet" href="capnhatsanpham.css">
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>
    <?= $msg ?>
    <form method="POST" enctype="multipart/form-data" class="form-main">
        <label>Tên sản phẩm</label>
        <input type="text" name="ten" required>

        <label>Loại sản phẩm</label>
        <select name="loai" required>
            <?php while ($row = mysqli_fetch_assoc($res_loai)) { ?>
                <option value="<?= $row['idLSP'] ?>"><?= htmlspecialchars($row['TenLoaisp']) ?></option>
            <?php } ?>
        </select>

        <label>Giá</label>
        <input type="number" name="gia" step="0.01" required>

        <label>Số lượng</label>
        <input type="number" name="sl" required>

        <label>Mô tả</label>
        <textarea name="mota" rows="3"></textarea>

        <label>Hình ảnh</label>
        <input type="file" name="hinh" accept="image/*" required>

        <div style="text-align:right">
              <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">
    &larr; Quay lại</a>
            <button type="submit" class="btn-submit">Thêm sản phẩm</button>
        </div>
    </form>
</body>
</html>
