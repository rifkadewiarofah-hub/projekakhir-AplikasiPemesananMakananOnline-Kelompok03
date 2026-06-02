<?php
require_once '../auth.php';
wajib_user();

include '../koneksi.php';

$user_id = $_SESSION['id'];

$stmt = $conn->prepare("
SELECT *
FROM pesanan
WHERE user_id = ?
ORDER BY id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$query = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pesanan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-4">

<div class="max-w-2xl mx-auto">

    <a href="dashboard.php"
       class="text-blue-500 font-bold mb-4 block">
        ← Kembali ke Dashboard
    </a>

    <h2 class="text-2xl font-bold mb-4">
        📜 Riwayat Pesanan
    </h2>

    <?php if ($query->num_rows > 0) { ?>

        <?php while ($r = $query->fetch_assoc()) { ?>

        <div class="bg-white p-6 rounded-lg shadow-md mb-4 border-l-4 border-orange-500">

            <div class="flex justify-between items-center mb-2">

                <span class="font-bold text-gray-700">
                    Order #<?= $r['id']; ?>
                </span>

                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold uppercase">
                    <?= htmlspecialchars($r['status_pesanan']); ?>
                </span>

            </div>

            <p class="text-gray-700">
                <?= htmlspecialchars($r['detail_pesanan']); ?>
            </p>

            <div class="mt-2 text-sm text-gray-500">
                Metode Kirim:
                <b><?= htmlspecialchars($r['metode_kirim']); ?></b>
            </div>

            <div class="mt-1 text-sm text-gray-500">
                Alamat:
                <b><?= htmlspecialchars($r['alamat']); ?></b>
            </div>

            <div class="mt-1 text-sm text-gray-500">
                Pembayaran:
                <b><?= htmlspecialchars($r['metode_pembayaran']); ?></b>
            </div>

            <div class="mt-3 pt-2 border-t font-bold text-orange-600">
                Total: Rp <?= number_format($r['total_bayar'], 0, ',', '.'); ?>
            </div>

        </div>

        <?php } ?>

    <?php } else { ?>

        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            Belum ada riwayat pesanan.
        </div>

    <?php } ?>

</div>

</body>
</html>