<?php

include("koneksi.php");

if (!isset($_POST['daftar'])) {
    die("Akses dilarang...");
}

// ambil data dari formulir
$nama    = trim($_POST['nama'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$jk      = $_POST['jenis_kelamin'] ?? '';
$agama   = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

// validasi data kosong
if ($nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah === '') {
    header('Location: index.php?status=gagal');
    exit;
}

try {
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
    mysqli_stmt_execute($stmt);
    header('Location: index.php?status=sukses');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    header('Location: index.php?status=gagal');
}
exit;
