<?php

require "../config/config.php";
require "../config/function.php";
require('../asset/fpdf/vendor/autoload.php');

$stockBrg = getData("SELECT * FROM barang");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Laporan Stock Barang',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,10,'','B',1);
$pdf->Cell(10,10,'No',1,0,'C');
$pdf->Cell(40,10,'Kode Barang',1,0,'C');
$pdf->Cell(60,10,'Nama Barang',1,0,'C');
$pdf->Cell(25,10,'Satuan',1,0,'C');
$pdf->Cell(15,10,'Stock',1,0,'C');
$pdf->Cell(40,10,'Status',1,1,'C'); 
$pdf->SetFont('Arial','',12);
$no = 1;
foreach($stockBrg as $stock){
    $pdf->Cell(10,10,$no,1,0,'C');
    $pdf->Cell(40,10,$stock['id_barang'],1,0,'C');
    $pdf->Cell(60,10,$stock['nama_barang'],1,0,'L');
    $pdf->Cell(25,10,$stock['satuan'],1,    0,'C');
    $pdf->Cell(15,10,$stock['stock'],1,0,'C');
    if($stock['stock'] <= $stock['stock_minimal']){
        $pdf->Cell(40,10,'Stock Kurang',1,1,'C');
    } else {
        $pdf->Cell(40,10,'Stock Aman',1,1,'C');
    }
    $no++;
}



$pdf->Output();
?>