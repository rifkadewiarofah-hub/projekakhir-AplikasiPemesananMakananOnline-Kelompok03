<?php 
require_once '../auth.php';
wajib_admin();

include '../koneksi.php';

if (isset($_POST['tambah_menu'])) {
    $nama = trim($_POST['nama_menu']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if ($nama == "" || $harga <= 0 || $stok < 0) {
        die("Data menu tidak valid!");
    }

    $stmt = $conn->prepare("INSERT INTO menu (nama_menu, harga, stok) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $nama, $harga, $stok);
    $stmt->execute();

    header("Location: admin_menu.php");
    exit();
}

if (isset($_POST['edit_menu'])) {
    $id = intval($_POST['id_menu']);
    $nama = trim($_POST['nama_menu']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);

    if ($id <= 0 || $nama == "" || $harga <= 0 || $stok < 0) {
        die("Data menu tidak valid!");
    }

    $stmt = $conn->prepare("UPDATE menu SET nama_menu=?, harga=?, stok=? WHERE id=?");
    $stmt->bind_param("siii", $nama, $harga, $stok, $id);
    $stmt->execute();

    header("Location: admin_menu.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    if ($id <= 0) {
        die("ID menu tidak valid!");
    }

    $stmt = $conn->prepare("DELETE FROM menu WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: admin_menu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

    <div class="max-w-4xl mx-auto">

        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">⚙️ Manajemen Menu</h1>
            <a href="dashboard.php" class="bg-slate-700 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
        
        <div class="bg-white p-4 rounded shadow mb-4">
            <form action="admin_menu.php" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-2">
                <input 
                    type="text" 
                    name="nama_menu" 
                    placeholder="Nama Menu" 
                    required 
                    minlength="3"
                    class="border p-2 rounded">

                <input 
                    type="number" 
                    name="harga" 
                    placeholder="Harga" 
                    required 
                    min="1"
                    class="border p-2 rounded">

                <input 
                    type="number" 
                    name="stok" 
                    placeholder="Stok" 
                    required 
                    min="0"
                    class="border p-2 rounded">

                <button 
                    type="submit" 
                    name="tambah_menu" 
                    class="bg-emerald-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </form>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="p-3 text-left">Nama Menu</th>
                        <th class="p-3 text-left">Harga</th>
                        <th class="p-3 text-left">Stok</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");

                    if (mysqli_num_rows($res) == 0) {
                        echo "<tr><td colspan='4' class='p-4 text-center text-gray-500'>Belum ada menu.</td></tr>";
                    }

                    while ($r = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr class="border-b">
                        <td class="p-3">
                            <?= htmlspecialchars($r['nama_menu']); ?>
                        </td>

                        <td class="p-3">
                            Rp <?= number_format($r['harga'], 0, ',', '.'); ?>
                        </td>

                        <td class="p-3">
                            <?= $r['stok']; ?>
                        </td>

                        <td class="p-3">
                            <button 
                                onclick='buka(<?= json_encode($r); ?>)' 
                                class="text-blue-600 mr-2 font-bold">
                                Edit
                            </button>

                            <a 
                                href="?hapus=<?= $r['id']; ?>" 
                                onclick="return confirm('Yakin mau hapus menu ini?')"
                                class="text-red-600 font-bold">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>
    </div>

    <div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4">

        <div class="bg-white p-6 rounded w-full max-w-sm">

            <h2 class="font-bold text-lg mb-4">Edit Menu</h2>

            <form action="admin_menu.php" method="POST">

                <input type="hidden" name="id_menu" id="mid">

                <input 
                    type="text" 
                    name="nama_menu" 
                    id="mnama" 
                    required
                    class="w-full border p-2 mb-2 rounded">

                <input 
                    type="number" 
                    name="harga" 
                    id="mharga" 
                    required
                    min="1"
                    class="w-full border p-2 mb-2 rounded">

                <input 
                    type="number" 
                    name="stok" 
                    id="mstok" 
                    required
                    min="0"
                    class="w-full border p-2 mb-4 rounded">

                <button 
                    type="submit" 
                    name="edit_menu" 
                    class="bg-blue-600 text-white w-full py-2 rounded mb-2">
                    Update
                </button>

                <button 
                    type="button" 
                    onclick="tutup()" 
                    class="bg-gray-400 text-white w-full py-2 rounded">
                    Batal
                </button>

            </form>
        </div>
    </div>

    <script>
        function buka(d) {
            document.getElementById('mid').value = d.id;
            document.getElementById('mnama').value = d.nama_menu;
            document.getElementById('mharga').value = d.harga;
            document.getElementById('mstok').value = d.stok;

            const modal = document.getElementById('modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutup() {
            const modal = document.getElementById('modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>