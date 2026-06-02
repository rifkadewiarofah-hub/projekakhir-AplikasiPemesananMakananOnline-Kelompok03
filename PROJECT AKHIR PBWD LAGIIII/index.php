<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Makanan Keren</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<header class="bg-orange-500 text-white shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center p-4">

        <h1 class="font-bold text-xl">
            🍔 Kedai Makanan Keren
        </h1>

        <div class="space-x-3 text-sm">

            <a href="index.php" class="hover:underline">
                Home
            </a>

            <a href="login.php" class="hover:underline">
                Menu
            </a>

            <a href="login.php" class="hover:underline">
                Lacak Pesanan
            </a>

            <a href="login.php"
               class="bg-white text-orange-500 px-3 py-1 rounded-lg font-bold">
                Login
            </a>

        </div>

    </div>
</header>

<section class="max-w-6xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-10 items-center">

    <div>

        <h2 class="text-4xl font-black text-gray-800 leading-tight">
            Makanan Enak,
            <span class="text-orange-500">
                Cepat & Hangat
            </span>
        </h2>

        <p class="mt-4 text-gray-600">
            Pesan makanan favoritmu tanpa ribet.
            Bisa delivery, takeaway, atau makan di tempat.
        </p>

        <div class="mt-6 flex gap-3">

            <a href="login.php"
               class="bg-orange-500 text-white px-5 py-3 rounded-xl font-bold shadow hover:bg-orange-600">
                Pesan Sekarang
            </a>

            <a href="register.php"
               class="bg-gray-200 px-5 py-3 rounded-xl font-bold hover:bg-gray-300">
                Daftar Akun
            </a>

        </div>

    </div>

    <div>

        <img
            src="https://images.unsplash.com/photo-1504674900247-0877df9cc836"
            alt="Makanan"
            class="rounded-2xl shadow-lg w-full">

    </div>

</section>

<section class="bg-white py-14">

    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-6 px-4">

        <div class="p-6 border rounded-xl">
            <h3 class="font-bold text-lg">
                ⚡ Cepat Diproses
            </h3>

            <p class="text-gray-500 mt-2 text-sm">
                Pesanan langsung masuk dapur tanpa delay.
            </p>
        </div>

        <div class="p-6 border rounded-xl">
            <h3 class="font-bold text-lg">
                🚚 Delivery & Takeaway
            </h3>

            <p class="text-gray-500 mt-2 text-sm">
                Bisa antar atau ambil langsung.
            </p>
        </div>

        <div class="p-6 border rounded-xl">
            <h3 class="font-bold text-lg">
                📊 Tracking Real-Time
            </h3>

            <p class="text-gray-500 mt-2 text-sm">
                Pantau status pesanan secara langsung.
            </p>
        </div>

    </div>

</section>

<section class="bg-orange-500 text-white text-center py-16">

    <h2 class="text-3xl font-black">
        Siap Memesan Makanan?
    </h2>

    <p class="mt-2">
        Klik tombol di bawah untuk mulai order.
    </p>

    <a href="login.php"
       class="mt-6 inline-block bg-white text-orange-500 px-6 py-3 rounded-xl font-bold hover:bg-gray-100">
        Mulai Order
    </a>

</section>

<footer class="text-center p-6 text-gray-500 text-sm">
    © 2026 Kedai Makanan Keren | Sistem Pemesanan Makanan Online
</footer>

</body>
</html>