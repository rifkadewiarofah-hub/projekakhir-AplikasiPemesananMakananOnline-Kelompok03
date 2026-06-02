<?php
require_once '../auth.php';
wajib_user();

include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Makanan Keren</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">

<header class="bg-orange-500 text-white p-4 shadow-md sticky top-0 z-50 flex justify-between items-center">
    <h1 class="text-xl font-bold">🍔 KEDAI MAKANAN KEREN</h1>

    <div class="flex gap-2 items-center">
        <span class="text-sm bg-orange-600 px-3 py-1 rounded-full">
            Halo, <?= htmlspecialchars($_SESSION['nama']); ?>
        </span>

        <a href="riwayat_pesanan.php" class="bg-orange-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-orange-700">
            📦 Riwayat
        </a>

        <a href="../logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-red-700">
            Logout
        </a>
    </div>
</header>

<main class="container mx-auto p-4 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl">

<section class="md:col-span-2 space-y-6">

    <h2 class="text-xl font-bold text-orange-600 border-b pb-2 mb-4">🍗 Menu Makanan</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <?php
        $menu = mysqli_query($conn, "SELECT * FROM menu WHERE stok > 0 ORDER BY id DESC");

        if (mysqli_num_rows($menu) == 0) {
            echo "<p class='text-gray-500'>Belum ada menu tersedia.</p>";
        }

        while ($m = mysqli_fetch_assoc($menu)) {
        ?>

        <div class="bg-white p-4 rounded-xl shadow-sm border flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-lg">
                    <?= htmlspecialchars($m['nama_menu']); ?>
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Stok tersedia: <?= $m['stok']; ?>
                </p>
            </div>

            <div class="flex justify-between items-center mt-4">
                <span class="font-bold text-orange-500">
                    Rp <?= number_format($m['harga'], 0, ',', '.'); ?>
                </span>

                <button 
                    onclick="tambahKeKeranjang('<?= htmlspecialchars($m['nama_menu']); ?>', <?= $m['harga']; ?>, <?= $m['id']; ?>)" 
                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">
                    Tambah
                </button>
            </div>
        </div>

        <?php } ?>

    </div>
</section>

<section class="bg-white p-6 rounded-xl shadow-md border h-fit sticky top-24">
    <h2 class="text-xl font-bold mb-4">🛒 Keranjang Belanja</h2>

    <div id="item-keranjang" class="space-y-3 mb-4 divide-y divide-gray-100 max-h-60 overflow-y-auto pr-2">
        <p class="text-gray-400 text-sm text-center py-4">
            Keranjang belanja Anda masih kosong.
        </p>
    </div>

    <div class="border-t pt-3 flex justify-between font-bold text-lg mb-6">
        <span>Total:</span>
        <span id="tampilan-total" class="text-orange-600">Rp 0</span>
    </div>

    <form action="proses_pesan.php" method="POST" class="space-y-4" onsubmit="return validasiPesanan()">

        <input type="hidden" name="menu_id" id="input_menu_id">
        <input type="hidden" name="detail_pesanan" id="input_detail">
        <input type="hidden" name="total_bayar" id="input_total" value="0">

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">
                Nama Lengkap
            </label>
            <input 
                type="text" 
                name="nama" 
                value="<?= htmlspecialchars($_SESSION['nama']); ?>" 
                required 
                minlength="3"
                class="w-full p-2.5 border rounded-lg text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">
                Nomor WhatsApp
            </label>
            <input 
                type="text"  name="hp" 
                id="hp_input"
                placeholder="Contoh: 08123456789" 
                required 
                minlength="10"
                oninput="validasiNomor(this)"
                class="w-full p-2.5 border rounded-lg text-sm">
            <p id="error-hp" class="text-red-500 text-xs mt-1 hidden">Hanya boleh menggunakan angka!</p>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">
                Metode Pengiriman
            </label>
            <select 
                name="metode" 
                id="metode_kirim" 
                onchange="aturAlamat()" 
                required
                class="w-full p-2.5 border rounded-lg text-sm">
                <option value="Delivery">Antar Sampai Rumah (Delivery)</option>
                <option value="Takeaway">Ambil Sendiri (Takeaway)</option>
            </select>
        </div>

        <div id="kolom_alamat">
            <label class="block text-xs font-semibold uppercase text-gray-500 mb-1">
                Alamat Lengkap
            </label>
            <textarea 
                name="alamat" 
                id="alamat"
                rows="2" 
                placeholder="Tulis alamat lengkap"
                class="w-full p-2.5 border rounded-lg text-sm"></textarea>
        </div>

        <button 
            type="submit" 
            class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl">
            Kirim Pesanan Sekarang
        </button>

    </form>
</section>

</main>

<script>
let keranjang = [];

function tambahKeKeranjang(namaMenu, harga, menuId) {
    let item = keranjang.find(i => i.id === menuId);

    if (item) {
        item.jumlah++;
    } else {
        keranjang.push({
            id: menuId,
            nama: namaMenu,
            harga: harga,
            jumlah: 1
        });
    }

    perbaruiKeranjang();
}

function perbaruiKeranjang() {
    const wadah = document.getElementById('item-keranjang');
    const tampilanTotal = document.getElementById('tampilan-total');

    if (keranjang.length === 0) {
        wadah.innerHTML = '<p class="text-gray-400 text-sm text-center py-4">Keranjang belanja Anda masih kosong.</p>';
        tampilanTotal.innerText = 'Rp 0';
        document.getElementById('input_detail').value = "";
        document.getElementById('input_total').value = 0;
        document.getElementById('input_menu_id').value = "";
        return;
    }

    wadah.innerHTML = '';
    let total = 0;
    let detail = [];

    keranjang.forEach((item, index) => {
        let subtotal = item.harga * item.jumlah;
        total += subtotal;
        detail.push(`${item.nama} (${item.jumlah}x)`);

        wadah.innerHTML += `
            <div class="flex justify-between items-center text-sm py-2">
                <div>
                    <span class="font-medium text-gray-800">${item.nama}</span>
                    <div class="flex items-center gap-2 mt-1">
                        <button type="button" onclick="ubahJumlah(${index}, -1)" class="bg-gray-200 px-2 rounded">-</button>
                        <span>${item.jumlah}</span>
                        <button type="button" onclick="ubahJumlah(${index}, 1)" class="bg-gray-200 px-2 rounded">+</button>
                    </div>
                </div>
                <b>Rp ${subtotal.toLocaleString('id-ID')}</b>
            </div>
        `;
    });

    tampilanTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('input_detail').value = detail.join(', ');
    document.getElementById('input_total').value = total;
    document.getElementById('input_menu_id').value = keranjang[0].id;
}

function ubahJumlah(index, perubahan) {
    keranjang[index].jumlah += perubahan;

    if (keranjang[index].jumlah <= 0) {
        keranjang.splice(index, 1);
    }

    perbaruiKeranjang();
}

function aturAlamat() {
    const metode = document.getElementById('metode_kirim').value;
    const kolomAlamat = document.getElementById('kolom_alamat');

    if (metode === 'Takeaway') {
        kolomAlamat.style.display = 'none';
        document.getElementById('alamat').value = '-';
    } else {
        kolomAlamat.style.display = 'block';
    }
}

function validasiPesanan() {
    const total = parseInt(document.getElementById('input_total').value);

    if (keranjang.length === 0 || total <= 0) {
        alert("Keranjang masih kosong!");
        return false;
    }

    return true;
}
function validasiNomor(input) {
    const errorPesan = document.getElementById('error-hp');
    
    if (/[^0-9]/.test(input.value)) {
        input.value = input.value.replace(/[^0-9]/g, '');
        errorPesan.classList.remove('hidden'); 
        
        setTimeout(() => {
            errorPesan.classList.add('hidden');
        }, 2000);
    }
}
</script>

</body>
</html>