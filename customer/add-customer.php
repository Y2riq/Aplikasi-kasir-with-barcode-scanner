<?php 

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-customer.php";

$title = "Tambah Customer";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$alert = '';

if (isset($_POST['simpan'])) {
    if (insert($_POST)) {
        $alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <i class="icon fas fa-check"></i>Customer berhasil ditambahkan..
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
    }
}



?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Customer</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= $main_url ?>customer/data-customer.php">Customer</a></li>
              <li class="breadcrumb-item active">Add Customer</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card">
                <form action="" method="post">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-plus-circle"></i>Add Customer
                    </h3>
                <div style="width: 100%; padding: 0px;">
                    <div class="float-right-group">
                        <button type="submit" name="simpan" class="btn btn-sm btn-primary">
                            <i class="bi bi-floppy button-icon-space"></i>Simpan
                        </button>
                        <button type="reset" name="reset" class="btn btn-sm btn-secondary btn-space" onclick="window.location.href='<?= $main_url ?>customer'">
                            <i class="bi bi-arrow-left button-icon-space"></i>Kembali
                        </button>
                    </div>
                </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8 mb-3">
                            <?php
                        if ($alert != '') {
                            echo $alert;
                        }
                        ?>
                            <div class="form-group">
                                <label for="name">Nama Customer</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama customer" autofocus autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label for="telpon">No. Telepon</label>
                                <input type="text" class="form-control" id="telpon" name="telpon" placeholder="Masukkan no. telepon" pattern="[0-9]{5,}" title="minimal 5 angka" required>
                            </div>
                            <div class="form-group">
                                <label for="ketr">Deskripsi</label>
                                <textarea class="form-control" id="ketr" name="ketr" rows="1" placeholder="Keterangan customer" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>
<?php

require "../template/footer.php";

?>