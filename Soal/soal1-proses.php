<?php
$saldo = $_POST['saldo'];
$n = $_POST['bulan'];
for ($i = 1; $i <= $n; $i++)
{
    if ($saldo < 1100000) 
    {
        $bunga = 0.03; // 3%
    }
    else
    {
        $bunga = 0.04; // 4%
    }
    $saldo += ($saldo * $bunga / 12);
    $saldo -= 9000;
}
echo "<h2>Saldo akhir setelah $n bulan adalah: Rp " . number_format($saldo, 0, ',', '.') . "</h2>";
?>

