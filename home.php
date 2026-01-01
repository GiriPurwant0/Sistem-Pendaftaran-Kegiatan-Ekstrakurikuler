<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Ekskul</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-white to-green-100 min-h-screen">

<header class="w-full bg-white shadow-md py-6 mb-10">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-green-700">
                Sistem Manajemen Ekstrakurikuler
            </h1>
            <p class="text-sm text-gray-500">
                Selamat datang kembali 👋
            </p>
        </div>
        <div class="text-right">
            <p class="font-semibold text-gray-700">
                <?= $_SESSION['nama']; ?>
            </p>
            <span class="text-xs px-3 py-1 rounded-full bg-green-100 text-green-700">
                <?= $_SESSION['role']; ?>
            </span>
            <div class="mt-2">
                <a href="logout.php" class="text-sm text-red-600 hover:underline font-medium">
                    Keluar
                </a>
            </div>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4">
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-700 text-xl">
                    📅
                </div>
                <h2 class="text-xl font-semibold">Jadwal</h2>
            </div>
            <p class="text-gray-600 text-sm mb-6">
                Manajemen dan pengaturan jadwal kegiatan ekstrakurikuler.
            </p>
            <button
                onclick="window.location.href='admin/manejemen_eskul.php'"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl transition">
                Masuk
            </button>
        </div>

        <?php if ($_SESSION['role'] === 'siswa/i') { ?>
        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-700 text-xl">
                    📝
                </div>
                <h2 class="text-xl font-semibold">Pendaftaran</h2>
            </div>
            <p class="text-gray-600 text-sm mb-6">
                Formulir pendaftaran kegiatan ekstrakurikuler siswa.
            </p>
            <button
                onclick="window.location.href='pendaftaran_eskul.php'"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl transition">
                Masuk
            </button>
        </div>
        <?php } ?>

        <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-700 text-xl">
                    📊
                </div>
                <h2 class="text-xl font-semibold">Laporan Data</h2>
            </div>
            <p class="text-gray-600 text-sm mb-6">
                Rekap data ekskul dan jumlah anggota.
            </p>
            <button
                onclick="window.location.href='daftar_anggota.php'"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-xl transition">
                Masuk
            </button>
        </div>

    </section>
</main>

<footer class="mt-16 py-6 text-center text-sm text-gray-500">
    © <?= date('Y'); ?> Sistem Ekstrakurikuler · Dibuat dengan ❤️
</footer>

</body>
</html>