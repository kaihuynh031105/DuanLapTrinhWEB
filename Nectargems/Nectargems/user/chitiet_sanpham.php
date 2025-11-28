<?php
$link = mysqli_connect("localhost", "root", "") or die("Kết nối lỗi");
mysqli_select_db($link, "webbanhang") or die("Lỗi chọn CSDL");
mysqli_set_charset($link, "utf8");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT idSP, TenSP, HinhanhSP, GiaSP, SL , SoLanMua FROM sanpham WHERE idSP = $id";
$rs = mysqli_query($link, $sql);
$sp = mysqli_fetch_assoc($rs);

if (!$sp) {
    die("Không tìm thấy sản phẩm.");
}
$id = (int)$sp['idSP'];
$ten = addslashes($sp['TenSP']);
$gia = (int)$sp['GiaSP'];
$hinh = addslashes($sp['HinhanhSP']);
$tonKho = (int)$sp['SL'];
$solanmua = (int)$sp['SoLanMua'];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm</title>
    <!-- Có thể bỏ dòng dưới nếu chỉ muốn dùng css trong file này -->
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <script src="localstorage.js"></script>
    <style>
        body {
            background: #f6f6f6;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .product-detail-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 70vh;
            padding: 48px 0 30px 0;
        }
        .product-detail-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 40px rgba(0,0,0,0.11);
            padding: 40px 32px 32px 32px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            margin: 0 12px;
        }
        .product-detail-card img {
            width: 100%;
            max-width: 320px;
            height: 320px;
            object-fit: contain;
            border-radius: 12px;
            margin-bottom: 18px;
            background: #f8f8f8;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .product-detail-card h2 {
            font-size: 1.6rem;
            margin: 18px 0 12px 0;
            font-weight: bold;
            color: #212121;
        }
        .product-detail-card p {
            font-size: 1.11rem;
            margin: 10px 0;
        }
        .product-detail-card strong {
            color: #b97d10;
        }
        .product-detail-card button {
            background: #ff6600;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 8px 20px;
            margin-top: 12px;
            margin-bottom: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.18s;
        }
        .product-detail-card button:hover {
            background: #e65c00;
        }
        .soluong-box {
            margin-top: 12px;
        }
        .chinhsl {
            height: 32px !important;
            width: 50px !important;
            font-size: 1.1rem;
            text-align: center !important;
            margin-right: 6px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        @media (max-width:600px) {
            .product-detail-card {
                padding: 22px 4vw 18px 4vw;
            }
            .product-detail-card img {
                width: 80vw;
                height: 80vw;
                max-width: 300px;
                max-height: 300px;
            }
        }
    </style>
</head>

<body>
    <div class="product-detail-container">
        <div class="product-detail-card">
            <h2><?= htmlentities($ten) ?></h2>
            <img src="<?= htmlentities($hinh) ?>" alt="<?= htmlentities($ten) ?>">
            <p><strong>Giá:</strong> <?= number_format($gia, 0, ',', '.') ?> đ</p>
            <p><strong>Số lượt bán:</strong> <?= $solanmua ?></p>
            <p><strong>Số lượng còn lại:</strong> <?= $tonKho ?></p>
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
                 <a href="javascript:history.back()" style="text-decoration:none; color:#222; font-size:18px;">&larr; Quay lại</a>
            </div>
        </div>
    </div>
</body>
</html>

<?php mysqli_close($link); ?>
