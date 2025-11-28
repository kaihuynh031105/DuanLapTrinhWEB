<?php
session_start();
if (!isset($_SESSION['user_idUser']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../user/login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "webbanhang");
$conn->set_charset("utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idLienHe = intval($_POST['id_lienhe'] ?? 0);
    $phanhoi = trim($_POST['traloi'] ?? '');

    if ($idLienHe > 0 && $phanhoi != "") {
        $stmt = $conn->prepare("UPDATE lienhe SET phanhoi = ? WHERE id = ?");
        $stmt->bind_param("si", $phanhoi, $idLienHe);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('✅ Đã  phản hồi đến khách hàng !'); window.history.back();</script>";
    } else {
        echo "<script>alert('❌ Vui lòng nhập phản hồi hợp lệ.'); window.history.back();</script>";
    }
}
?>
