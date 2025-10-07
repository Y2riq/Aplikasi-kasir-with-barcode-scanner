<?php 

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-barang.php";

$title = "Barang";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert = '';
if ($msg == 'deleted'){
    $id = $_GET['id'];
    $gbr = $_GET['gbr'];
    delete($id, $gbr);
    $alert = "<script>
                $(document).ready(function(){
                    $(document).Toasts('create', {
                        class: 'bg-success toast-large', 
                        title: 'Success',
                        subtitle: '',
                        body: 'Data barang berhasil dihapus..',
                        icon: 'fas fa-check-circle',
                        autohide: true,
                        delay: 1800
                    });
                });
              </script>";
}

if ($msg == 'updated'){
    $user = userLogin()['username'];
    $gbrUser = userLogin()['foto'];
    $alert = "<script>
                $(document).ready(function(){
                    $(document).Toasts('create', {
                        class: 'bg-success toast-large', 
                        title: '$user',
                        subtitle: '',
                        body: 'Data barang berhasil dihapus..',
                        image : '../asset/image/$gbrUser',
                        autohide: true,
                        delay: 1800
                    });
                });
              </script>";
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
              <li class="breadcrumb-item active">Barang</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card ">
                <?php if ($alert != ''){ echo $alert; } ?>
                <script>
                    if (window.location.search.includes('msg=')) {
                        // Hapus parameter msg dari URL tanpa reload
                        const url = new URL(window.location);
                        url.searchParams.delete('msg');
                        window.history.replaceState({}, document.title, url.pathname + url.search);
                    }
                </script>
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-list-stars"></i>Data Barang</h3>
                    <div style="width: 100%; padding: 0px;">
                        <div class="float-right-group">
                            <a href="<?= $main_url ?>barang/form-barang.php" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle button-icon-space"></i>Tambah Barang
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-3">
                    <table class="table table-hover text-nowrap table-bordered" id="tblData">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>ID Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $barang = getData("SELECT * FROM barang"); 
                            foreach ($barang as $brg) : 
                            ?>
                            <tr>
                                <td><img src="../asset/image/<?= $brg['gambar']; ?>" class="profile-user-img img-fluid mb-2" alt="" width="50px"></td>
                                <td><?= $brg['id_barang']; ?></td>
                                <td><?= $brg['nama_barang']; ?></td>
                                <td class="text-center"><?= number_format($brg['harga_beli'],0,',','.'); ?></td>
                                <td class="text-center"><?= number_format($brg['harga_jual'],0,',','.'); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" id="btnCetakBarcode" data-barcode="<?= $brg['barcode'] ?>" data-nama="<?= $brg['nama_barang']?>" title="cetak barcode"><i class="bi bi-printer button-icon-space"></i>Cetak</button>
                                    <a href="edit-barang.php?id=<?= $brg['id_barang'] ?>&msg=editing" title="edit barang" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square button-icon-space"></i>Edit
                                    </a>
                                    <a href="?id=<?= $brg['id_barang']; ?>&gbr=<?= $brg['gambar'] ?>&msg=deleted" class="btn btn-sm btn-danger" title="hapus barang" onclick="return confirm('Yakin ingin menghapus data ini?');">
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


    <div class="modal fade" id="mdlCetakBarcode">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Cetak Barcode</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group row">
                <label for="nmBrg" class="col-sm-3 col-form-label">Nama Barang</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nmBrg" readonly>
                    </div>
              </div>
              <div class="form-group row">
                <label for="barcode" class="col-sm-3 col-form-label">Barcode</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="barcode" readonly>
                    </div>
              </div>
              <div class="form-group row">
                <label for="jmlCetak" class="col-sm-3 col-form-label">Jumlah Cetak</label>
                    <div class="col-sm-9">
                        <input type="number" min="1" max="10" class="form-control" id="jmlCetak" value="1" title="maximal 10">
                    </div>
              </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" id="preview"><i class="bi bi-printer button-icon-space"></i>Cetak</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>

      <script>
        $(document).ready(function(){

            $(document).on('click', '#btnCetakBarcode', function(){
                var barcode = $(this).data('barcode');
                var nama = $(this).data('nama');
                $('#barcode').val(barcode);
                $('#nmBrg').val(nama);
                $('#jmlCetak').val(1);
                $('#mdlCetakBarcode').modal('show');
            });

            $(document).on('click', '#preview', function(){
                var barcode = $('#barcode').val();
                var jmlCetak = $('#jmlCetak').val();
                if (jmlCetak > 0 && jmlCetak <= 10){
                    window.open("../report/r-barcode.php?barcode=" + barcode + "&jmlCetak=" + jmlCetak)
                }
            });
        });
      </script>


<?php

require "../template/footer.php";

?>