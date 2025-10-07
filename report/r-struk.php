<?php
session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";

$nota = $_GET['nota'];
$itemJual = getData("SELECT * FROM jual_detail WHERE no_jual = '$nota'");
$dataJual = getData("SELECT * FROM jual_head WHERE no_jual = '$nota'")[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=240, initial-scale=1.0">
    <title>Struk Belanja</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 13px; }
        .struk-container { width: 240px; margin: auto; }
        .toko { text-align: center; font-weight: bold; font-size: 16px; }
        .alamat, .kontak { text-align: center; font-size: 12px; }
        .garis { border-bottom: 1px dashed #333; margin: 6px 0; }
        .info { font-size: 12px; margin-bottom: 6px; }
        .items td { padding: 2px 0; }
        .total { font-weight: bold; font-size: 14px; }
        .footer { text-align: center; font-size: 12px; margin-top: 10px; }
        .right { text-align: right; }
        .left { text-align: left; }
        @media print {
            body { margin: 0; }
            .struk-container { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="struk-container">
        <div class="toko">TAMPAN STORE</div>
        <div class="alamat">Jl. Raya Cibaduyut No. 123</div>
        <div class="kontak">Bandung, Jawa Barat<br>Telp. 022-1234567</div>
        <div class="garis"></div>
        <div class="info">
            Tanggal : <?= date('d-m-Y H:i:s') ?><br>
            No. Nota : <?= $dataJual['no_jual'] ?><br>
            Kasir : <?= $_SESSION['ssLoginPOS'] ?>
        </div>
        <div class="garis"></div>
        <table class="items" width="100%">
            <?php foreach ($itemJual as $item) : ?>
            <tr>
                <td class="left"><?= htmlspecialchars($item['nama_brg']) ?></td>
                <td class="right"><?= $item['qty'] ?> x <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td></td>
                <td class="right">= <?= number_format($item['jml_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="garis"></div>
        <table width="100%">
            <tr>
                <td class="left">Total</td>
                <td class="right total"><?= number_format($dataJual['total'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="left">Bayar</td>
                <td class="right"><?= number_format($dataJual['jml_bayar'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="left">Kembali</td>
                <td class="right"><?= number_format($dataJual['kembalian'], 0, ',', '.') ?></td>
            </tr>
        </table>
        <div class="garis"></div>
        <div class="footer">
            --- Terima Kasih ---<br>
            Atas Kunjungan Anda
        </div>
    </div>
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>