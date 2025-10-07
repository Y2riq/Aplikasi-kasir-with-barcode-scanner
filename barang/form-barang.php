<?php 

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-barang.php";

$title = "Form Barang";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$alert = '';
if (isset($_POST['simpan'])) {
    if (insert($_POST)) {
        $alert = '<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h5><i class="icon fas fa-check"></i>Alert!</h5>
    Barang berhasil ditambahkan..
  </div>';
    } else {
        $alert = '<div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h5><i class="icon fas fa-check"></i>Alert!</h5>
    Barang gagal ditambahkan..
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
            <h1 class="m-0">Barang</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= $main_url ?>barang">Barang</a></li>
              <li class="breadcrumb-item active">Add Barang</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <form action="" method="post" enctype="multipart/form-data">
                    <?php if ($alert != '') {
                        echo $alert;
                    }
                    ?>
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-plus-circle"></i>Add Barang
                    </h3>
                    <div style="width: 100%; padding: 0px;">
                    <div class="float-right-group">
                        <button type="submit" name="simpan" class="btn btn-sm btn-primary">
                            <i class="bi bi-floppy button-icon-space"></i>Simpan
                        </button>
                        <button type="reset" name="reset" class="btn btn-sm btn-secondary btn-space" onclick="window.location.href='<?= $main_url ?>barang'">
                            <i class="bi bi-arrow-left button-icon-space"></i>Kembali
                        </button>
                    </div>
                </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8 mb-3 pr-3">
                            <div class="form-group">
                                <label for="kode">Kode Barang</label>
                                <input type="text" name="kode" id="kode" class="form-control" value="<?= generateId() ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label for="barcode">Barcode *</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" placeholder="barcode" autofocus autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label for="name">Nama *</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="nama barang" autofocus autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label for="satuan">Satuan *</label>
                                <select id="satuan" name="satuan"  class="form-control" required>
                                    <option value="" disabled selected>-- Pilih Satuan --</option>
                                    <option value="piece">piece</option>
                                    <option value="botol">botol</option>
                                    <option value="kaleng">kaleng</option>
                                    <option value="pouch">pouch</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="harga_beli">Harga Beli *</label>
                                <input type="number" class="form-control" id="harga_beli" name="harga_beli" placeholder="Rp 0" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label for="harga_jual">Harga Jual *</label>
                                <input type="number" class="form-control" id="harga_jual" name="harga_jual" placeholder="Rp 0" autocomplete="off" required>
                            </div>
                            <div class="form-group">
                                <label for="stock_minimal">Stok Minimal *</label>
                                <input type="number" class="form-control" id="stock_minimal" name="stock_minimal" placeholder="0" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-lg-4 text-center">
                                <div class="form-group">
                                    <label for="foto">Foto</label>
                                    <div class="mb-2">
                                        <img src="<?= $main_url ?>asset/image/default-brg.jpg" alt="" class="profile-user-img img-fluid mb-2" id="preview-foto" style="max-height: 700px;">
                                    </div>
                                    <div class="custom-file">
                                        <input type="file" class="form-control" name="image" accept="image/*" onchange="previewFoto(event)">
                                        <span class="text-sm">Type file gambar JPG | PNG | GIF</span><br></br>
                                        <label class="btn btn-block" for="foto"></label>
                                    </div>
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