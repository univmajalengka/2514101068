<?php
// Prosedur/fungsi untuk menghitung diskon berdasarkan total belanja
function hitungDiskon($totalBelanja) {
    if ($totalBelanja >= 100000) {
        return 0.10 * $totalBelanja;   // Diskon 10%
    } elseif ($totalBelanja >= 50000) {
        return 0.05 * $totalBelanja;   // Diskon 5%
    }
    return 0;                          // Tidak ada diskon
}

// Contoh penggunaan
$totalBelanja = 120000;                    // Total belanja Rp. 120.000
$diskon       = hitungDiskon($totalBelanja);
$totalBayar   = $totalBelanja - $diskon;

echo "Total belanja: Rp. " . number_format($totalBelanja, 0, ',', '.') . "<br>";
echo "Diskon: Rp. " . number_format($diskon, 0, ',', '.') . "<br>";
echo "Total yang harus dibayar: Rp. " . number_format($totalBayar, 0, ',', '.') . "<br>";
?>
