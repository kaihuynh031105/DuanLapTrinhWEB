<?php
$link = mysqli_connect("localhost", "root", "") or die("Kết nối lỗi");
mysqli_select_db($link, "webbanhang") or die("Lỗi chọn CSDL");
mysqli_set_charset($link, "utf8");

$loai = $_GET['loai'] ?? '';
$idLSP = 0;
$title = "Tất cả sản phẩm";

if ($loai == '') {
    // Lấy tất cả sản phẩm, không có tiêu đề
    $sql = "SELECT idSP, TenSP, HinhanhSP, GiaSP, SL, SoLanMua FROM sanpham";
} else {
    // Lấy idLSP & tên loại động từ DB, không phân biệt hoa/thường/khoảng trắng
    $qrLoai = mysqli_query($link, "SELECT idLSP, TenLoaisp FROM loaisp WHERE 
        LOWER(REPLACE(TenLoaisp, ' ', '')) = '".strtolower(str_replace(' ', '', $loai))."'");
    $rowLoai = mysqli_fetch_assoc($qrLoai);
    if ($rowLoai) {
        $idLSP = $rowLoai['idLSP'];
        $title = $rowLoai['TenLoaisp'] . " Cao Cấp";
        $sql = "SELECT idSP, TenSP, HinhanhSP, GiaSP, SL, SoLanMua FROM sanpham WHERE idLSP = $idLSP";
    } else {
        echo "<h2 style='color:red;'>Không xác định được loại sản phẩm.</h2>";
        exit();
    }
}

$rs = mysqli_query($link, $sql);
?>
<?php if ($title): ?>
    <h2 class="section-title"><?= htmlentities($title) ?></h2>
<?php endif; ?>
<!-- HTML hiển thị sản phẩm -->
<div class="product-container">
    <h2 class="section-title"><?= htmlentities($title) ?></h2>

    <?php if (mysqli_num_rows($rs) > 0): ?>
        <?php while ($sp = mysqli_fetch_assoc($rs)): 
            $id = (int)$sp['idSP'];
            $ten = addslashes($sp['TenSP']);
            $gia = (int)$sp['GiaSP'];
            $hinh = addslashes($sp['HinhanhSP']);
            $tonKho = (int)$sp['SL'];
            $solanmua = (int) $sp['SoLanMua'];

        ?>
            <div class="product">
                <a href="chitiet_sanpham.php?id=<?= $id ?>">
                    <img src="<?= htmlentities($hinh) ?>" alt="<?= htmlentities($ten) ?>">
                    <h3><?= htmlentities($ten) ?></h3>
                </a>
                <p>Giá: <?= number_format($gia, 0, ',', '.') ?> đ</p>
                <p><strong>Số lượt bán:</strong> <?= $solanmua ?></p>
                <p><strong>Số lượng:</strong> <?= $tonKho ?></p>

                <?php if ($tonKho == 0): ?>
                    <p style="color:red;">Sản phẩm đã hết hàng</p>
                <?php endif; ?>

                <!-- Nút Mua hàng -->
                <button onclick='toggleInput("mua_<?= $id ?>")' <?= $tonKho == 0 ? "disabled style='opacity:0.6;'" : "" ?>>Mua hàng</button><br>
                <div class='soluong-box' id='mua_<?= $id ?>' style="display: none;">
                    SL: <input class="chinhsl" type='number' id='sl_mua_<?= $id ?>' value='1' min='1' <?= $tonKho == 0 ? "disabled" : "" ?>>
                    <button onclick='muaHang(<?= $id ?>, "<?= $ten ?>", <?= $gia ?>, "<?= $hinh ?>", <?= $tonKho ?>)' <?= $tonKho == 0 ? "disabled style='opacity:0.6;'" : "" ?>>OK</button>
                </div><br>

                <!-- Nút Thêm vào giỏ -->
                <button onclick='toggleInput("gio_<?= $id ?>")' <?= $tonKho == 0 ? "disabled style='opacity:0.6;'" : "" ?>>Thêm vào giỏ</button><br>
                <div class='soluong-box' id='gio_<?= $id ?>' style="display: none;">
                    SL: <input class="chinhsl" type='number' id='sl_gio_<?= $id ?>' value='1' min='1' <?= $tonKho == 0 ? "disabled" : "" ?>>
                    <button onclick='themVaoGio(<?= $id ?>, "<?= $ten ?>", <?= $gia ?>, "<?= $hinh ?>", <?= $tonKho ?>)' <?= $tonKho == 0 ? "disabled style='opacity:0.6;'" : "" ?>>OK</button>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Không có sản phẩm nào thuộc loại này.</p>
    <?php endif; ?>
</div>

<?php mysqli_close($link); ?>