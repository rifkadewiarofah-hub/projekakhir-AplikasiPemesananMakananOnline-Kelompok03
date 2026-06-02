<?php
include '../koneksi.php';

$query_omset = "SELECT SUM(total_bayar) AS total_omset FROM pesanan WHERE status_pesanan = 'Selesai / Diantar'";
$eksekusi_omset = mysqli_query($conn, $query_omset);
$data_omset = mysqli_fetch_array($eksekusi_omset);
$total_pendapatan = $data_omset['total_omset'] ?? 0;

$query_sukses = "SELECT COUNT(*) AS total_sukses FROM pesanan WHERE status_pesanan = 'Selesai / Diantar'";
$eksekusi_sukses = mysqli_query($conn, $query_sukses);
$data_sukses = mysqli_fetch_array($eksekusi_sukses);
$total_pesanan_sukses = $data_sukses['total_sukses'] ?? 0;

$query_riwayat = "SELECT * FROM pesanan WHERE status_pesanan = 'Selesai / Diantar' ORDER BY id DESC";
$eksekusi_riwayat = mysqli_query($conn, $query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan Restoran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-slate-800">

    <header class="bg-slate-800 text-white p-4 shadow mb-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="font-black tracking-wide text-lg">📊 LAPORAN KEUANGAN & PENJUALAN</h1>
            <a href="dashboard.php" class="text-xs bg-gray-600 hover:bg-gray-700 px-3 py-2 rounded-lg font-bold transition">⬅️ Kembali ke Dashboard Dapur</a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100 flex items-center justify-between">
                <div>
                    <span class="text-xs text-gray-400 font-bold block uppercase">Total Pendapatan (Omset)</span>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                </div>
                <span class="text-3xl bg-emerald-50 p-3 rounded-xl">💰</span>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-indigo-100 flex items-center justify-between">
                <div>
                    <span class="text-xs text-gray-400 font-bold block uppercase">Pesanan Berhasil Diselesaikan</span>
                    <h3 class="text-2xl font-black text-indigo-600 mt-1"><?php echo $total_pesanan_sukses; ?> Transaksi</h3>
                </div>
                <span class="text-3xl bg-indigo-50 p-3 rounded-xl">📦</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="p-4 bg-slate-50 border-b">
                <h4 class="font-bold text-slate-700">Daftar Nota Penjualan Sukses</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 uppercase text-[11px] font-bold border-b">
                            <th class="p-4">ID Nota</th>
                            <th class="p-4">Nama Pelanggan</th>
                            <th class="p-4">Menu yang Dibeli</th>
                            <th class="p-4">Metode</th>
                            <th class="p-4 text-right">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-gray-600">
                        <?php 
                        if (mysqli_num_rows($eksekusi_riwayat) == 0) {
                            echo '<tr><td colspan="5" class="p-8 text-center text-gray-400 italic">Belum ada data transaksi yang selesai.</td></tr>';
                        }
                        while ($row = mysqli_fetch_array($eksekusi_riwayat)) { 
                        ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-4 font-bold">#ORD-<?php echo $row['id']; ?></td>
                                <td class="p-4"><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                <td class="p-4 text-orange-600 font-medium"><?php echo htmlspecialchars($row['detail_pesanan']); ?></td>
                                <td class="p-4"><span class="bg-slate-100 px-2 py-0.5 rounded text-xs font-bold"><?php echo $row['metode_kirim']; ?></span></td>
                                <td class="p-4 text-right font-bold text-emerald-600">Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>