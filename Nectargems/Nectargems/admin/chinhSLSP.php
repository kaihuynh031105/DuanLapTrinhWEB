<?php
// Kết nối CSDL
$conn = mysqli_connect("localhost", "root", "", "webbanhang");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// Xử lý cập nhật số lượng
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Xử lý xóa sản phẩm và xóa file ảnh
    if (isset($_POST['delete_id'])) {
        $idDel = intval($_POST['delete_id']);

        // Lấy đường dẫn ảnh
        $sql_img = "SELECT HinhanhSP FROM sanpham WHERE idSP = $idDel";
        $result_img = mysqli_query($conn, $sql_img);
        if ($row = mysqli_fetch_assoc($result_img)) {
            $imagePath = $row['HinhanhSP'];
            if (file_exists($imagePath)) {
                unlink($imagePath); // ❗ Xóa file ảnh sản phẩm
            }
        }

        // Xóa bản ghi
        mysqli_query($conn, "DELETE FROM sanpham WHERE idSP = $idDel");
        echo "<p style='color:red; text-align:center;'>🗑️ Đã xóa sản phẩm ID: $idDel và ảnh liên quan!</p>";
    }
}

// Lấy danh sách loại sản phẩm
$sql_loai = "SELECT * FROM loaisp";
$result_loai = mysqli_query($conn, $sql_loai);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sản phẩm</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <h2 style="overflow: hidden;">
        Cập nhật sản phẩm
        <a href="themsanpham.php" class="them">+ Thêm sản phẩm</a>
    </h2>

    <form method="post">
        <?php while ($loai = mysqli_fetch_assoc($result_loai)): ?>
            <?php
            $idLSP = $loai['idLSP'];
            $tenLSP = $loai['TenLoaisp'];
            $sql_sp = "SELECT * FROM sanpham WHERE idLSP = $idLSP";
            $result_sp = mysqli_query($conn, $sql_sp);
            ?>
            <div class="accordion">📦 <?= htmlspecialchars($tenLSP) ?> (ID: <?= $idLSP ?>)</div>
            <div class="panel">
                <?php if (mysqli_num_rows($result_sp) > 0): ?>
                    <table>
    <tr>
        <th>ID</th>
        <th>Tên sản phẩm</th>
        <th>Hình ảnh</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Mô tả</th>
        <th>cập nhật</th>
        <th>Xóa</th>
    </tr>
    <?php while ($sp = mysqli_fetch_assoc($result_sp)): ?>
        <tr>
            <td><?= $sp['idSP'] ?></td>
            <td><?= htmlspecialchars($sp['TenSP']) ?></td>
            <td><img src="<?= htmlspecialchars($sp['HinhanhSP']) ?>" alt="SP"></td>
            <td><?= number_format($sp['GiaSP'], 0, ',', '.') ?> đ</td>
            <td><?= (int)$sp['SL'] ?></td>
            <td style="max-width:250px; white-space:pre-line;"><?= htmlspecialchars($sp['MotaSP']) ?></td>
            <td>
                <a href="capnhatsanpham.php?id=<?= $sp['idSP'] ?>" onclick="return confirm('Bạn có chắc muốn cập nhật lại sản phẩm này?');" class="btn-update">cập nhật</a>
            </td>
            <td>
                <a href="xoasanpham.php?id=<?= $sp['idSP'] ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');" class="btn-delete">🗑️ Xóa</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
                <?php else: ?>
                    <p>Không có sản phẩm nào trong loại này.</p>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </form>

    <script>
        const acc = document.getElementsByClassName("accordion");
        for (let i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function () {
                this.classList.toggle("active");
                const panel = this.nextElementSibling;
                panel.style.display = (panel.style.display === "block") ? "none" : "block";
            });
        }
    </script>
</body>
</html>
