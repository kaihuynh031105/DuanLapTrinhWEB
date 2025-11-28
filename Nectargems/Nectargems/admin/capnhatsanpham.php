<?php
$conn = mysqli_connect("localhost", "root", "", "webbanhang");
if (!$conn) die("Kết nối thất bại: " . mysqli_connect_error());
mysqli_set_charset($conn, "utf8");

// Lấy danh sách loại sp cho dropdown
$sql_loai = "SELECT * FROM loaisp";
$res_loai = mysqli_query($conn, $sql_loai);

// Lấy ID sản phẩm
$idSP = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Xử lý cập nhật
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = mysqli_real_escape_string($conn, $_POST["ten"]);
    $loai = intval($_POST["loai"]);
    $gia = floatval($_POST["gia"]);
    $sl = intval($_POST["sl"]);
    $mota = mysqli_real_escape_string($conn, $_POST["mota"]);
    $hasImg = isset($_FILES["hinh"]) && $_FILES["hinh"]["error"] == 0;

    // Lấy ảnh cũ
    $old_img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT HinhanhSP FROM sanpham WHERE idSP = $idSP"))['HinhanhSP'];

    // Nếu có upload ảnh mới
    if ($hasImg) {
        // Xóa ảnh cũ nếu tồn tại
        if (file_exists($old_img)) unlink($old_img);

        // Thư mục upload ảnh mới
        function getFolderByLoai($idLoai) {
            switch ($idLoai) {
                case 1: return "../hinh/BÔNG TAI/";
                case 2: return "../hinh/VÒNG TAY/";
                case 3: return "../hinh/VÒNG CỔ/";
                case 4: return "../hinh/NHẪN/";
                default: return "../hinh/";
            }
        }
        $folder = getFolderByLoai($loai) . str_replace("/", "-", $ten);
        if (!file_exists($folder)) mkdir($folder, 0777, true);

        $target_file = $folder . "/anhdaidien.png";
        move_uploaded_file($_FILES["hinh"]["tmp_name"], $target_file);
    } else {
        $target_file = $old_img; // Không đổi ảnh
    }

    // Update
    $sql_update = "UPDATE sanpham SET idLSP=$loai, TenSP='$ten', HinhanhSP='$target_file', MotaSP='$mota', GiaSP=$gia, SL=$sl WHERE idSP = $idSP";
    if (mysqli_query($conn, $sql_update)) {
        $msg = "<div class='msg-success'>Cập nhật sản phẩm thành công! <a href='chinhSLSP.php' class='btn-back'>← Quay lại</a></div>";
    } else {
        $msg = "<div class='msg-error'>Lỗi DB: " . mysqli_error($conn) . "</div>";
    }
}

// Lấy thông tin sản phẩm cũ để show lên form
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sanpham WHERE idSP = $idSP"));
if (!$row) die("<div class='msg-error'>Không tìm thấy sản phẩm!</div>");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Cập nhật sản phẩm</title>
    <link rel="stylesheet" href="capnhatsanpham.css">
</head>
<body>
    <h1>Cập nhật sản phẩm</h1>
    <?= $msg ?>
    <form method="POST" enctype="multipart/form-data" class="form-main">
        <label>Tên sản phẩm</label>
        <input type="text" name="ten" required value="<?= htmlspecialchars($row['TenSP']) ?>">

        <label>Loại sản phẩm</label>
        <select name="loai" required>
            <?php mysqli_data_seek($res_loai, 0); while ($lo = mysqli_fetch_assoc($res_loai)) { ?>
                <option value="<?= $lo['idLSP'] ?>" <?= $lo['idLSP']==$row['idLSP']?'selected':'' ?>>
                    <?= htmlspecialchars($lo['TenLoaisp']) ?>
                </option>
            <?php } ?>
        </select>

        <label>Giá</label>
        <input type="number" name="gia" step="0.01" required value="<?= $row['GiaSP'] ?>">

        <label>Số lượng</label>
        <input type="number" name="sl" required value="<?= $row['SL'] ?>">

        <label>Mô tả</label>
        <textarea name="mota" rows="3"><?= htmlspecialchars($row['MotaSP']) ?></textarea>

        <label>Hình ảnh hiện tại</label><br>
        <img src="<?= htmlspecialchars($row['HinhanhSP']) ?>" style="width:90px; border:1px solid #ccc; border-radius:7px; margin-bottom:10px;"><br>
        <label>Cập nhật hình ảnh mới (nếu muốn)</label>
        <input type="file" name="hinh" accept="image/*">

        <div style="text-align:center; margin-top: 10px;">
            <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại
</a>
        <button type="submit" class="btn-submit">Cập nhật</button>
</div>

    </form>
</body>
</html>
