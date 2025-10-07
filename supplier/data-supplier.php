<?php 

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-supplier.php";

$title = "Data Supplier";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert = '';
if($msg == 'deleted'){
    $alert = '<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h5><i class="icon fas fa-check"></i>Alert!</h5>
    Data supplier berhasil dihapus..
  </div>';
}

if($msg == 'aborted'){
    $alert = '<div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h5><i class="icon fas fa-exclamation-triangle"></i>Alert!</h5>
    Data supplier gagal dihapus..
  </div>';
}

if($msg == 'updated'){
    $alert = '<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h5><i class="icon fas fa-check-circle"></i>Alert!</h5>
    Data supplier berhasil diperbarui..
  </div>';
}
?>

<!-- Content Wrapper. Contains page content -->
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
              <li class="breadcrumb-item active">Supplier</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <?php if ($alert != ''){
                    echo $alert;
                    }?>
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-list-stars"></i>Data Supplier</h3>
                    <div style="width: 100%; padding: 0px;">
                        <div class="float-right-group">
                            <a href="<?= $main_url ?>supplier/add-supplier.php" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle button-icon-space"></i>Tambah Supplier
                            </a>
                        </div>
                    </div>
                </div>
                 <div class="card-body table responsive p-3">
                        <table class="table table-bordered table-hover text-nowrap" id="tblData">
                            <thead>
                                <tr>
                                    <th style="width: 10px;">No</th>
                                    <th>Nama</th>
                                    <th>Telpon</th>
                                    <th>Alamat</th>
                                    <th>Deskripsi</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $suppliers = getData("SELECT * FROM supplier"); 
                                foreach ($suppliers as $supplier) : 
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $supplier['nama']; ?></td>
                                    <td><?= $supplier['telpon']; ?></td>
                                    <td><?= $supplier['alamat']; ?></td>
                                    <td><?= $supplier['deskripsi']; ?></td>
                                    <td>
                                        <a href="<?= $main_url ?>supplier/edit-supplier.php?id=<?= $supplier['id_supplier'] ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square button-icon-space"></i>Edit
                                        </a>
                                        <a href="<?= $main_url ?>supplier/del-supplier.php?id=<?= $supplier['id_supplier'] ?>" class="btn btn-sm btn-danger" title="hapus supplier" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                            <i class="bi bi-trash button-icon-space"></i>Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </section>
  
  <!-- /.content-wrapper -->



<?php

require "../template/footer.php";

?>