<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "pendaftaran_siswa";

try {
    $db = mysqli_connect($server, $user, $password, $nama_database);
    mysqli_set_charset($db, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("Gagal terhubung dengan database.");
}
