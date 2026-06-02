<?php 
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15"> <title>Monitor Antrean Dapur Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-slate-800">

    <header class="bg-slate-800 text-white p-4 shadow flex justify-between items-center">
        <div class="flex items-center gap-2">
            <span class="text-xl">🧑‍🍳</span>
            <h1 class="font-black tracking-wide text-lg">LAYAR PANTAU ANTRIAN MASAK</h1>
        </div>
        <div class="flex gap-2">
            <a href="admin.php" class="text-xs bg-blue-600 hover:bg-blue-700 px-3 py-2 rounded-lg font-bold transition">⚙️ Masuk Panel Admin (CRUD)</a>
            <a href="laporan.php" class="text-xs bg-indigo-600 hover:bg-indigo-700 px-3 py-2 rounded-lg font-bold transition">📊 Analisis Keuangan</a>
        </div>
    </header>

    <main class="p-6">
        <h2 class="text-xl font-bold mb-4 text-slate-700">Daftar Antrean Aktif Hari Ini</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $query_tampil = "SELECT * FROM pesanan ORDER BY id DESC";
            $eksekusi_tampil = mysqli_query($conn, $query_tampil);
            
            if (mysqli_num_rows($eksekusi_tampil) == 0) {
                echo '<div class="col-span-full bg-white p-8 rounded-xl border text-center text-gray-400 font-medium shadow-sm">Belum ada orderan masuk untuk saat ini. Halaman otomatis merespon pesanan baru.</div>';
            }

            while ($data = mysqli_fetch_array($eksekusi_tampil)) {
                $warna_badge = "bg-yellow-100 text-yellow-800 border-yellow-200";
                if ($data['status_pesanan'] == 'Sedang Dimasak') $warna_badge = "bg-blue-100 text-blue-800 border-blue-200";
                if ($data['status_pesanan'] == 'Selesai / Diantar') $warna_badge = "bg-green-100 text-green-800 border-green-200";
            ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex justify-between items-start border-b pb-3 mb-3">
                            <div>
                                <span class="text-xs text-gray-400 font-bold block uppercase">Kode Nota</span>
                                <b class="text-lg text-slate-800">#ORD-<?php echo $data['id']; ?></b>
                            </div>
                            <span class="text-xs px-2.5 py-1 font-bold rounded-full border <?php echo $warna_badge; ?>"><?php echo $data['status_pesanan']; ?></span>
                        </div>
                        
                        <div class="space-y-1.5 text-sm mb-4">
                            <p><span class="text-gray-400 font-medium inline-block w-20">Pemesan:</span> <strong><?php echo htmlspecialchars($data['nama_pelanggan']); ?></strong></p>
                            <p><span class="text-gray-400 font-medium inline-block w-20">Metode:</span> <span class="bg-slate-100 px-1.5 py-0.5 rounded text-xs font-bold"><?php echo $data['metode_kirim']; ?></span></p>
                            <p><span class="text-gray-400 font-medium inline-block w-20">Alamat:</span> <span class="text-gray-600 text-xs"><?php echo htmlspecialchars($data['alamat']); ?></span></p>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 p-3 rounded-lg text-amber-900 font-bold text-sm my-3">
                            <span class="text-[10px] text-amber-700 uppercase block tracking-wider font-semibold mb-0.5">Rincian Menu Masak:</span>
                            <?php echo htmlspecialchars($data['detail_pesanan']); ?>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-t flex justify-between items-center">
                        <span class="text-xs font-bold text-emerald-600">Rp <?php echo number_format($data['total_bayar'], 0, ',', '.'); ?></span>
                        
                        <form action="proses_status.php" method="POST">
                            <input type="hidden" name="id_pesanan" value="<?php echo $data['id']; ?>">
                            <input type="hidden" name="sumber_halaman" value="dashboard.php">
                            
                            <?php if ($data['status_pesanan'] == 'Diproses') { ?>
                                <button type="submit" name="status_baru" value="Sedang Dimasak" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-2 rounded-lg font-bold transition">🔥 Mulai Masak</button>
                            <?php } else if ($data['status_pesanan'] == 'Sedang Dimasak') { ?>
                                <button type="submit" name="status_baru" value="Selesai / Diantar" class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-2 rounded-lg font-bold transition">✅ Selesai Masak</button>
                            <?php } else { ?>
                                <span class="text-xs text-gray-400 italic font-semibold flex items-center gap-1">🍽️ Siap Dihidangkan</span>
                            <?php } ?>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

</body>
</html>