<?php 

session_start();


if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-beli.php";

$title = "Laporan Pembelian";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";


$id = $_GET["id"];
$tgl = $_GET["tgl"];
$pembelian = getData("SELECT * FROM beli_detail WHERE no_beli = '$id'");

?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Detail Pembelian</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= $main_url ?>laporan-pembelian">Pembelian</a></li>
              <li class="breadcrumb-item active">Detail</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-list-stars"></i>Rincian Barang</h3>
                    <div style="width: 100%; padding: 0px;">
                        <div class="float-right-group">
                            <a href="<?= $main_url ?>laporan-pembelian" class="btn btn-sm btn-secondary float-right"><i class="bi bi-arrow-left button-icon-space"> Kembali</i></a>
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-3">
                    <table class="table table-hover text-nowrap table-bordered">
                        <tr>
                            <th style="width: 200px;">No Pembelian</th>
                            <td style="width: 10px;">:</td>
                            <td><?= $id ?></td>
                        </tr>
                        <tr>
                            <th style="width: 200px;">Tanggal Pembelian</th>
                            <td style="width: 10px;">:</td>
                            <td><?= $tgl ?></td>
                        </tr>
                    </table>
                    <br>
                    <table class="table table-hover text-nowrap table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga Beli</th>
                                <th class="text-center">Qty</th>
                                <th>Subtotal</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total = 0;
                            foreach($pembelian as $beli){
                                $total += $beli['jml_harga'];
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $beli['kode_brg'] ?></td>
                                <td><?= $beli['nama_brg'] ?></td>
                                <td class="text-center">Rp <?= number_format($beli['harga_beli'],0,',','.') ?></td>
                                <td class="text-center"><?= $beli['qty'] ?></td>
                                <td class="text-center">Rp <?= number_format($beli['jml_harga'],0,',','.') ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <th colspan="5" class="text-center">Total</th>
                                <th class="text-center">Rp <?= number_format($total,0,',','.') ?></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.container-fluid -->  
    </section>

<?php 

require "../template/footer.php";

?>