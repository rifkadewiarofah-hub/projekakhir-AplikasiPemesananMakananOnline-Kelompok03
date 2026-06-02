<?php
require_once '../auth.php';
wajib_admin();

include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_pesanan = isset($_POST['id_pesanan']) ? intval($_POST['id_pesanan']) : 0;
    $status_baru = isset($_POST['status_baru']) ? trim($_POST['status_baru']) : '';

    $status_valid = [
        'Diproses',
        'Sedang Dimasak',
        'Selesai / Diantar'
    ];

    if ($id_pesanan <= 0) {
        die("ID pesanan tidak valid!");
    }

    if (!in_array($status_baru, $status_valid)) {
        die("Status pesanan tidak valid!");
    }

    $stmt = $conn->prepare("UPDATE pesanan SET status_pesanan = ? WHERE id = ?");
    $stmt->bind_param("si", $status_baru, $id_pesanan);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit;
    } else {
        die("Gagal memperbarui status pesanan!");
    }

} else {
    header("Location: dashboard.php");
    exit;
}
?>