<?php
session_start(); // ✅ session HARUS di paling atas
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ekstrakurikuler</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<section>
  <div class="max-w-2xl px-4 py-8 mx-auto lg:py-16">
      <h2 class="mb-4 text-xl text-center font-bold">Login</h2>
      <p class="text-sm text-center opacity-60">
        note: "hubungkan koneksi internet untuk style yang lebih baik"
      </p>

      <!-- 🔴 TAMPIL ERROR LOGIN -->
      <?php if (isset($_SESSION['error'])) { ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-900 p-2 rounded-lg text-xs font-semibold mb-3">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php } ?>

      <!-- 🔴 FORM LOGIN -->
      <form action="php/check-login.php" method="post">
        <div class="flex flex-col gap-3">

          <div>
            <label class="block mb-1 text-sm font-medium">Nama</label>
            <input type="text" name="nama" required
              class="w-full p-2 border rounded-lg"
              placeholder="Masukan nama lengkap kamu">
          </div>

          <div>
            <label class="block mb-1 text-sm font-medium">Password</label>
            <!-- 🔴 name="sandi" HARUS SAMA DENGAN PHP -->
            <input type="password" name="sandi" required
              class="w-full p-2 border rounded-lg"
              placeholder="Masukan password kamu">
          </div>

          <!-- ❌ KELAS TIDAK DIPAKAI SAAT LOGIN (HANYA UI) -->
          <div id="input-kelas">
            <label class="block mb-1 text-sm font-medium">Kelas</label>
            <select name="kelas" class="w-full p-2 border rounded-lg">
              <option value="">-- Pilih Kelas --</option>
              <option>7A</option><option>7B</option><option>7C</option>
              <option>8A</option><option>8B</option><option>8C</option>
              <option>9A</option><option>9B</option><option>9C</option>
            </select>
          </div>

          <!-- ❌ ROLE JUGA TIDAK DIPAKAI SAAT LOGIN -->
          <div>
            <label class="block mb-1 text-sm font-medium">Role</label>
            <select id="role" name="role" class="w-full p-2 border rounded-lg">
              <option value="siswa/i">siswa/i</option>
              <option value="pembina">pembina</option>
              <option value="guru">guru</option>
            </select>
          </div>

          <button type="submit" class="bg-green-500 text-white p-2 rounded-md">
            Login
          </button>

          <a href="daftar.php" class="text-sm text-center underline">
            tidak memiliki akun? register
          </a>

        </div>
      </form>
  </div>
</section>

<script>
  // UI saja (TIDAK MEMPENGARUHI LOGIN)
  const role = document.getElementById('role');
  const kelasField = document.getElementById('input-kelas');
  role.addEventListener('change', function () {
    kelasField.style.display = this.value === 'siswa/i' ? 'block' : 'none';
  });
</script>
</body>
</html>
