<?php 

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-supplier.php";

$title = "Edit Supplier";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$id = $_GET['id'];

$sqlEdit = "SELECT * FROM supplier WHERE id_supplier = $id";
$supplier = getData($sqlEdit)[0];

if (isset($_POST['simpan'])) {
    if (update($_POST)) {
        echo "<script>
                document.location.href = 'data-supplier.php?msg=updated';
              </script>";
    } else {
        echo "<script>
                alert('Data customer gagal diupdate!');
                document.location.href = 'data-supplier.php';
              </script>";
    }
}

?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Supplier</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= $main_url ?>supplier/data-supplier.php">Supplier</a></li>
              <li class="breadcrumb-item active">Edit Supplier</li>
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
                        <i class="bi bi-plus-circle"></i>Edit Supplier
                    </h3>
                <div style="width: 100%; padding: 0px;">
                    <div class="float-right-group">
                        <button type="submit" name="simpan" class="btn btn-sm btn-primary">
                            <i class="bi bi-floppy button-icon-space"></i>Simpan
                        </button>
                        <button type="reset" name="reset" class="btn btn-sm btn-secondary btn-space" onclick="window.location.href='<?= $main_url ?>supplier'">
                            <i class="bi bi-arrow-left button-icon-space"></i>Kembali
                        </button>
                    </div>
                </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <input type="hidden" name="id" value="<?= $supplier['id_supplier'] ?>">
                        <div class="col-lg-8 mb-3">
                            <div class="form-group">
                                <label for="name">Nama Supplier</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama supplier" autofocus value="<?= $supplier['nama'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="telpon">No. Telepon</label>
                                <input type="text" class="form-control" id="telpon" name="telpon" placeholder="Masukkan no. telepon" pattern="[0-9]{5,}" title="minimal 5 angka" value="<?= $supplier['telpon'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="ketr">Deskripsi</label>
                                <textarea class="form-control" id="ketr" name="ketr" rows="1" placeholder="Keterangan supplier" required><?= $supplier['deskripsi'] ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat" required><?= $supplier['alamat'] ?></textarea>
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