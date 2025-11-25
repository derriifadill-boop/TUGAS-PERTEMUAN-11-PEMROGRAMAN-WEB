<?php
// Jika form disubmit, lakukan perhitungan
if (isset($_POST['hitung'])) {
    $saldo = $_POST['saldo'];
    $bulan = $_POST['bulan'];
    for ($i = 1; $i <= $bulan; $i++) {

        // Tentukan bunga per tahun berdasarkan saldo terakhir
        if ($saldo < 1100000) {
            $bunga = 0.03 / 12;   // 3% per tahun = 0.25% per bulan
        } else {
            $bunga = 0.04 / 12;   // 4% per tahun = 0.333% per bulan
        }
        // Hitung bunga bulan ini
        $bungaBulanIni = $saldo * $bunga;
        // Update saldo: saldo + bunga - biaya admin
        $saldo = $saldo + $bungaBulanIni - 9000;
    }
    $hasil = $saldo;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hitung Saldo Akhir Tabungan</title>
</head>
<body>
<h2>Hitung Saldo Akhir Tabungan</h2>
<form method="post" action="">
    Saldo Awal (Rp): <br>
    <input type="text" name="saldo" required><br><br>
    Jumlah Bulan: <br>
    <input type="number" name="bulan" required><br><br>
    <input type="submit" name="hitung" value="Hitung">
</form>

<?php
// Tampilkan hasil jika sudah dihitung
if (isset($hasil)) {
    echo "<h3>Hasil Perhitungan:</h3>";
    echo "<p>Saldo akhir setelah $bulan bulan adalah: <b>Rp " . number_format($hasil, 0, ',', '.') . "</b></p>";
}
?>
</body>
</html>