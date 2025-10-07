<?php

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: auth/login.php");
    exit;
}



require "config/config.php";
require "config/function.php";

$title = "Dashboard";
require "template/header.php";
require "template/navbar.php";
require "template/sidebar.php";    

$users = getData("SELECT * FROM user");
$userNum = count($users);

$suppliers = getData("SELECT * FROM supplier");
$supplierNum = count($suppliers);

$customers = getData("SELECT * FROM customer");
$customerNum = count($customers);

$barangs = getData("SELECT * FROM barang");
$barangNum = count($barangs);

// Ambil data penjualan per bulan (misal tabel penjualan: tgl_jual, total)
$sales = getData("SELECT DATE_FORMAT(tgl_jual, '%Y-%m') AS bulan, SUM(total) AS omzet 
                  FROM jual_head
                  GROUP BY bulan 
                  ORDER BY bulan ASC");

$bulanArr = [];
$omzetArr = [];
foreach ($sales as $row) {
    $bulanArr[] = $row['bulan'];
    $omzetArr[] = $row['omzet'];
}



?>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $userNum ?></h3>

                <p>Users</p>
              </div>
              <div class="icon">
                <i class="bi bi-person-fill-add"></i>
              </div>
              <a href="<?= $main_url ?>user" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $supplierNum ?></h3>

                <p>Supplier</p>
              </div>
              <div class="icon">
                <i class="bi bi-bus-front-fill"></i>
              </div>
              <a href="<?= $main_url ?>supplier" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $customerNum ?></h3>

                <p>Customer</p>
              </div>
              <div class="icon">
                <i class="bi bi-person-raised-hand"></i>
              </div>
              <a href="<?= $main_url ?>customer" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?= $barangNum ?></h3>

                <p>Item Barang</p>
              </div>
              <div class="icon">
                <i class="bi bi-suitcase-lg-fill"></i>
              </div>
              <a href="<?= $main_url ?>barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card card-danger card-outline">
                    <div class="card-header text-info">
                        <h5 class="card-title">Info Stock Barang</h5>
                        <h5><a href="laporan-stok" class="float-right" title="laporan stock"><i class="bi bi-arrow-right-circle button-icon-space"></i></a></h5>
                    </div>
                    <table class="table">
                        <tbody>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Stock</th>
                                <th>Keterangan</th>
                            </tr>
                            <?php $i = 1; ?>
                            <?php
                            $barangs = getData("SELECT * FROM barang WHERE stock < stock_minimal"); 
                            foreach($barangs as $barang){ ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $barang["nama_barang"]; ?></td>
                                <td><?= $barang["stock"]; ?></td>
                                <td><span class="badge badge-danger">Stock Kurang</span></td>
                            </tr>
                            <?php $i++; ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-success card-outline">
                    <div class="card-header text-info">
                        <h5 class="card-title">Omset Penjualan</h5>
                    </div>
                    <div class="card-body text-center ">
                        <h2 class="display-4" style="font-size:3rem;">
                            <span class="h4">Rp. </span><?= omzet() ?>
                        </h2>
                    </div>
                </div>
              </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="card card-info card-outline">
              <div class="card-header">
                <h5 class="card-title">Grafik Penjualan Per Bulan</h5>
              </div>
              <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
              </div>
            </div>
          </div>
        </div>
  
    </div>
    </div>
    <!-- /.content -->

<?php

require "template/footer.php";

?>
