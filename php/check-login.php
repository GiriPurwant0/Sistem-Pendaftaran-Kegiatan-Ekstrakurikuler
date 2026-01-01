<?php
session_start();
include "../db_conn.php";

/* =========================
   Fungsi sanitasi input
   ========================= */
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/* =========================
   Validasi input WAJIB
   ========================= */
if (!isset($_POST['nama']) || !isset($_POST['sandi'])) {
    header("Location: ../index.php");
    exit;
}

$nama     = test_input($_POST['nama']);
$password = test_input($_POST['sandi']);

if (empty($nama)) {
    $_SESSION['error'] = "Nama wajib diisi";
    header("Location: ../index.php");
    exit;
}

if (empty($password)) {
    $_SESSION['error'] = "Password wajib diisi";
    header("Location: ../index.php");
    exit;
}

/* =========================
   HASH PASSWORD (WAJIB)
   ========================= */
$password = md5($password);

/* =========================
   LOGIN HANYA BERDASARKAN
   NAMA + PASSWORD
   ========================= */
$sql = "SELECT * FROM users 
        WHERE nama = '$nama' 
        AND sandi = '$password'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {

    $row = mysqli_fetch_assoc($result);

    /* =========================
       SET SESSION
       ========================= */
    $_SESSION['id']    = $row['id'];
    $_SESSION['nama']  = $row['nama'];
    $_SESSION['role']  = $row['role'];
    $_SESSION['kelas'] = $row['kelas']; // boleh NULL

    header("Location: ../home.php");
    exit;

} else {
    $_SESSION['error'] = "Nama atau password salah";
    header("Location: ../index.php");
    exit;
}
