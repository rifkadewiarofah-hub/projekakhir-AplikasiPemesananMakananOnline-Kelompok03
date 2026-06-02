<?php
require_once '../auth.php';
wajib_user();

include '../koneksi.php';

$user_id = $_SESSION['id'];

$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

$data = null;
$error_pesan = "";

if ($id_pesanan <= 0) {
    $error_pesan = "Akses ditolak. ID Pesanan tidak valid atau tidak disertakan.";
} else {
    $stmt = $conn->prepare("
        SELECT * FROM pesanan 
        WHERE id = ? AND user_id = ?
        LIMIT 1
    ");
    $stmt->bind_param("ii", $id_pesanan, $user_id);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $data = $hasil->fetch_assoc();

    if (!$data) {
        $error_pesan = "Pesanan dengan kode ID #$id_pesanan tidak terdaftar di akun Anda.";
    }
}

$step = 1;

if ($data) {
    if ($data['status_pesanan'] == 'Sedang Dimasak') {
        $step = 2;
    }

    if ($data['status_pesanan'] == 'Selesai / Diantar') {
        $step = 3;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php if ($data): ?>
        <meta http-equiv="refresh" content="10">
    <?php endif; ?>

    <title>Lacak Status Pesanan #<?= $id_pesanan; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

<div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md border border-gray-100">

    <?php if (!empty($error_pesan)): ?>

        <div class="text-center py-6">
            <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                !
            </div>

            <h1 class="font-bold text-xl text-gray-800">
                Waduh, Maaf!
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                <?= htmlspecialchars($error_pesan); ?>
            </p>

            <a href="dashboard.php" class="inline-block mt-6 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-xl font-semibold text-sm transition">
                Kembali ke Menu
            </a>
        </div>

    <?php else: ?>

        <div class="text-center">
            <span class="text-xs font-bold tracking-widest text-orange-500 uppercase">
                Status Pengantaran
            </span>

            <h1 class="font-black text-2xl text-gray-800 mt-1">
                KODE NOTA #<?= $id_pesanan; ?>
            </h1>

            <p class="text-xs text-gray-400 mt-1">
                Halaman ini otomatis memantau status pesanan
            </p>
        </div>

        <div class="mt-8 space-y-6 pl-6 relative border-l-2 border-gray-200">

            <div class="relative">
                <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white <?= ($step >= 1) ? 'bg-orange-500 ring-4 ring-orange-100' : 'bg-gray-300'; ?>"></div>
                <h4 class="font-bold text-sm <?= ($step >= 1) ? 'text-orange-600' : 'text-gray-400'; ?>">
                    Pesanan Masuk & Diterima
                </h4>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pesanan Anda sudah masuk ke sistem admin.
                </p>
            </div>

            <div class="relative">
                <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white <?= ($step >= 2) ? 'bg-blue-500 ring-4 ring-blue-100' : 'bg-gray-300'; ?>"></div>
                <h4 class="font-bold text-sm <?= ($step >= 2) ? 'text-blue-600' : 'text-gray-400'; ?>">
                    Sedang Dimasak
                </h4>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pesanan sedang diproses oleh dapur.
                </p>
            </div>

            <div class="relative">
                <div class="absolute -left-[31px] top-0.5 w-4 h-4 rounded-full border-4 border-white <?= ($step >= 3) ? 'bg-green-500 ring-4 ring-green-100' : 'bg-gray-300'; ?>"></div>
                <h4 class="font-bold text-sm <?= ($step >= 3) ? 'text-green-600' : 'text-gray-400'; ?>">
                    Selesai / Diantar
                </h4>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pesanan sudah selesai dan siap diterima.
                </p>
            </div>

        </div>

        <div class="mt-8 bg-gray-50 p-4 rounded-xl border border-gray-100 space-y-2 text-sm text-gray-700">

            <div>
                <span class="text-xs text-gray-400 block font-semibold uppercase">Penerima</span>
                <?= htmlspecialchars($data['nama_pelanggan']); ?>
            </div>

            <div>
                <span class="text-xs text-gray-400 block font-semibold uppercase">Menu yang Dibeli</span>
                <span class="font-medium text-orange-600">
                    <?= htmlspecialchars($data['detail_pesanan']); ?>
                </span>
            </div>

            <div>
                <span class="text-xs text-gray-400 block font-semibold uppercase">Metode</span>
                <?= htmlspecialchars($data['metode_kirim']); ?>
            </div>

            <div>
                <span class="text-xs text-gray-400 block font-semibold uppercase">Alamat Pengiriman</span>
                <?= htmlspecialchars($data['alamat']); ?>
            </div>

            <div class="pt-2 border-t font-bold flex justify-between">
                <span>Total Bayar:</span>
                <span class="text-green-600">
                    Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?>
                </span>
            </div>

        </div>

        <div class="mt-6 pt-4 border-t border-dashed border-gray-200 space-y-2">
            <a href="dashboard.php" class="block text-center bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-xl font-semibold transition text-xs">
                🛒 Kembali Ke Menu Utama
            </a>

            <a href="riwayat_pesanan.php" class="block text-center bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-xl font-semibold transition text-xs">
                📜 Lihat Riwayat Pesanan
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>