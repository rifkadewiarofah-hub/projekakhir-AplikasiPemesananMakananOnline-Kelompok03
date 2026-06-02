<?php
require_once '../auth.php';
wajib_user();

include '../koneksi.php';

$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$nama_pelanggan = trim($_POST['nama']);
$detail_pesanan = trim($_POST['detail_pesanan']);
$total_bayar = intval($_POST['total_bayar']);
$metode_kirim = trim($_POST['metode']);
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '-';
$menu_id = isset($_POST['menu_id']) ? intval($_POST['menu_id']) : 1;

$jumlah = 1;
$total = $total_bayar;
$status_pesanan = "Diproses";
$metode_pembayaran = "COD";

if (
    empty($nama_pelanggan) ||
    empty($detail_pesanan) ||
    empty($metode_kirim)
) {
    die("Data pesanan belum lengkap!");
}

if ($total_bayar <= 0) {
    die("Total bayar tidak valid!");
}

if ($metode_kirim == "Delivery" && empty($alamat)) {
    die("Alamat wajib diisi!");
}

$stmt = $conn->prepare("
INSERT INTO pesanan
(
    user_id,
    menu_id,
    nama_pelanggan,
    alamat,
    metode_kirim,
    detail_pesanan,
    jumlah,
    total,
    total_bayar,
    status_pesanan,
    metode_pembayaran
)
VALUES
(
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)
");

$stmt->bind_param(
    "iissssiiiss",
    $user_id,
    $menu_id,
    $nama_pelanggan,
    $alamat,
    $metode_kirim,
    $detail_pesanan,
    $jumlah,
    $total,
    $total_bayar,
    $status_pesanan,
    $metode_pembayaran
);

if ($stmt->execute()) {
    header("Location: riwayat_pesanan.php");
    exit;
} else {
    die("Gagal menyimpan pesanan: " . $stmt->error);
}
?>