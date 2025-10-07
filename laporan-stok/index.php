<?php 

session_start();


if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-barang.php";

$title = "Laporan Pembelian";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$stockBrg = getData("SELECT * FROM barang");

?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Stock Barang</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Stock</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-list-stars"></i>Stock</h3>
                        <div style="width: 100%; padding: 0px;">
                            <div class="float-right-group">
                                <a href="<?= $main_url ?>report/r-stock.php" class="btn btn-sm btn-primary" targer="_blank"><i class="bi bi-printer button-icon-space"></i> Cetak</a>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-3">
                        <table class="table table-hover text-nowrap table-bordered" id="tblData">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th> 
                                    <th>jumlah Stock</th>
                                    <th>Stock Minimal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach ($stockBrg as $stock){
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $stock['id_barang']; ?></td>
                                    <td><?= $stock['nama_barang']; ?></td>
                                    <td><?= $stock['satuan']; ?></td>
                                    <td class="text-center"><?= $stock['stock']; ?></td>
                                    <td class="text-center"><?= $stock['stock_minimal']; ?></td>
                                    <td class="text-center">
                                        <?php 
                                        if($stock['stock'] <= $stock['stock_minimal']){
                                            echo '<span class="badge badge-danger">Stock Kurang</span>';
                                        } else {
                                            echo '<span class="badge badge-success">Stock Aman</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </section>
<?php

require "../template/footer.php";

?>