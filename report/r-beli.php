<?php 

session_start();


if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";

$tgl1 = $_GET['tgl1'];
$tgl2 = $_GET['tgl2'];
$dataBeli = getData("SELECT * FROM beli_head WHERE tgl_beli BETWEEN '$tgl1' AND '$tgl2'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian</title>
</head>
<body>
    <div style="text-align: center;">
        <h2 style="margin-bottom: -15px;">Laporan Pembelian</h2>
        <p>Periode : <?= date('d-m-Y', strtotime($tgl1)) ?> s/d <?= date('d-m-Y', strtotime($tgl2)) ?></p>
    </div>
    <table border="1" cellspacing="0" cellpadding="5" style="width: 100%; margin-top: 20px;">
        <thead>
            <tr>
                <th>No</th>
                <th>No Pembelian</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Total Item</th>
                <th>Total Harga</th>
                <th>Diskon</th>
                <th>Grand Total</th>
                <th>Bayar</th>
                <th>Kembali</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $totalHarga = 0;
            $totalDiskon = 0;
            $totalGrandTotal = 0;
            $totalBayar = 0;
            $totalKembali = 0;
            foreach ($dataBeli as $row) : 
                $totalHarga += $row['total_harga'];
                $totalDiskon += $row['diskon'];
                $totalGrandTotal += $row['grand_total'];
                $totalBayar += $row['bayar'];
                $totalKembali += $row['kembali'];
            ?>
            <tr>
                <td style="text-align: center;"><?= $no++; ?></td>
                <td style="text-align: center;"><?= $row['no_beli']; ?></td>
                <td style="text-align: center;"><?= date('d-m-Y', strtotime($row['tgl_beli'])); ?></td>
                <td><?= $row['supplier']; ?></td>
                <td style="text-align: center;"><?= $row['total_item']; ?></td>
                <td style="text-align: right;"><?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td style="text-align: right;"><?= number_format($row['diskon'], 0, ',', '.'); ?></td>
                <td style="text-align: right;"><?= number_format($row['grand_total'], 0, ',', '.'); ?></td>
                <td style="text-align: right;"><?= number_format($row['bayar'], 0, ',', '.'); ?></td>
                <td style="text-align: right;"><?= number_format($row['kembali'], 0, ',', '.'); ?></td>
                <td style="text-align: center;"><?= $row['user']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: center;">Total</th>
                <th style="text-align: right;"><?= number_format($totalHarga, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($totalDiskon, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($totalGrandTotal, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($totalBayar, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($totalKembali, 0, ',', '.'); ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</body>
</html>