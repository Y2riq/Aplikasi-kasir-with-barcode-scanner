<?php


session_start();


if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-jual.php";

$title = "Penjualan";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

if(isset($_POST['simpan'])){
    $nota = $_POST['nojual'];
    if (simpan($_POST)){
        echo "<script>
                alert('Data penjualan berhasil disimpan!');
                window.onload = function() {
                    let win = window.open('../report/r-struk.php?nota=$nota', 'Struk Belanjan','width=260,height=400,left=100,top=10','_blank');
                    if (win) {
                        win.focus();
                        window.location.href = 'index.php';
                    } 
                }
              </script>";
    }
    else {
        echo "❌ Gagal simpan!";
    }
}


if ($msg == 'deleted'){
    $barcode = $_GET['barcode'];
    $idjual = $_GET['idjual'];
    $qty = $_GET['qty'];
    $tgl = $_GET['tgl'];
   delete($barcode, $idjual, $qty);
   echo "<script>
                alert('Data berhasil dihapus!');
                document.location.href = '?tgl=$tgl';
              </script>";
}

$kode = @$_GET['barcode'] ? $_GET['barcode'] : '';
if ($kode) {
    $tgl = $_GET['tgl'];
    $dataBrg = mysqli_query($koneksi, "SELECT * FROM barang WHERE barcode = '$kode'");
    $selectBrg = mysqli_fetch_assoc($dataBrg);
    if (!mysqli_num_rows($dataBrg)) {
        echo "<script>
                alert('Barang tidak ditemukan!');
                document.location.href = '?tgl=$tgl';
              </script>";
    }
}

if (isset($_POST['addbrg'])) {
    $tgl = $_POST['tglNota'];
    if (insert($_POST)){
        echo "<script>
                document.location.href = '?tgl=$tgl';
              </script>";
    }
}

$noJual = generateNo();


?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Penjulan</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Tambah Penjualan</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section>
    <div class="container-fluid">
        <form action="" method="post">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card card-outline card-warning p-3">
                        <div class="form-group row mb-2">
                            <label for="noNota" class="col-sm-2 col-form-label">No. Nota</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="noNota" name="nojual" value="<?= $noJual ?>">
                            </div>
                            <label for="tglNota" class="col-sm-2 col-form-label">Tgl. Nota</label>
                            <div class="col-sm-4">
                                <input type="date" class="form-control" id="tglNota" name="tglNota" value="<?= @$_GET ['tgl'] ? $_GET ['tgl'] : date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="form-group row mb-2">
                            <label for="barcode" class="col-sm-2 col-form-label">Barcode</label>
                            <div class="col-sm-10 input-group">
                                <input type="text" id="barcode" name="barcode" value="<?= @$_GET ['barcode'] ? $_GET['barcode'] : '' ?>" class="form-control" placeholder="Masukkan barcode barang..." >
                                <div class="input-group-append">
                                    <span class="input-group-text" id="icon-barcode"><i class="bi bi-upc"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-outline card-danger pt-3 px-3 pb-2">
                       <h6 class="font-weight-bold text-right">Total Penjualan</h6>
                          <h1 class="font-weight-bold text-right" style="font-size: 40pt;">
                            <input type="hidden" name="total" id="total" value="<?= totalJual($noJual)?>">
                            <?=number_format(totalJual($noJual),0,',','.') ?>
                          </h1>
                    </div>
                </div>
            </div>
            <div class="card pt-1 pb-2 px-3">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <input type="hidden" value="<?= @$_GET['barcode'] ? $selectBrg['barcode'] : '' ?>" name ="barcode">
                            <label for="namaBrg">Nama Barang</label>
                            <input type="text" class="form-control form-control-sm" id="namaBrg" name="namaBrg" value="<?= @$_GET['barcode'] ? $selectBrg['nama_barang'] : '' ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-1">
                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" class="form-control form-control-sm" id="stok" name="stok" value="<?= @$_GET['barcode'] ? $selectBrg['stock'] : '' ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-1">
                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <input type="text" class="form-control form-control-sm" id="satuan" name="satuan" value="<?= @$_GET['barcode'] ? $selectBrg['satuan'] : '' ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="harga">Harga</label>
                            <input type="number" class="form-control form-control-sm" id="harga" name="harga" value="<?= @$_GET['barcode'] ? $selectBrg['harga_jual'] : '' ?>" readonly>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="qty">Qty</label>
                            <input type="number" class="form-control form-control-sm" id="qty" name="qty" value="<?= @$_GET['barcode'] ? 1 : '' ?>">
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="jmlHarga">Jumlah Harga</label>
                            <input type="number" class="form-control form-control-sm" id="jmlHarga" name="jmlHarga" value="<?= @$_GET['barcode'] ? $selectBrg['harga_jual'] : '' ?>" readonly>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-sm btn-info btn-block" name="addbrg"><i class="bi bi-plus-circle button-icon-space"></i>Tambah Barang</button>
            </div>
            <div class="card card-outline card-success table-bordered table-responsive px-2">
                <table class="table table-sm table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barcode</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Jumlah Harga</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                       <?php
                        $no = 1;
                        $brgDetail = getData("SELECT * FROM jual_detail WHERE no_jual = '$noJual'");
                        foreach($brgDetail as $detail) { ?> 
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $detail['barcode']; ?></td>
                            <td><?= $detail['nama_brg']; ?></td>
                            <td class="text-right"><?= number_format($detail['harga_jual'],0,',','.'); ?></td>
                            <td class="text-right"><?= $detail['qty']; ?></td>
                            <td class="text-right"><?= number_format($detail['jml_harga'],0,',','.'); ?></td>
                            <td class="text-center">
                                <a href="?barcode=<?= $detail['barcode'] ?>&idjual=<?= $detail['no_jual'] ?>&qty=<?= $detail['qty'] ?>&tgl=<?= $detail['tgl_jual'] ?>&msg=deleted" class="btn btn-sm btn-danger" title="hapus barang" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                    <i class="bi bi-trash button-icon-space"></i>Hapus
                                </a>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="row">
                <div class="col-lg-4 p-2">
                    <div class="form-group row mb-2">
                    <label for="customer" class="col-sm-3 col-form-label col-form-label-sm">Customer</label>
                    <div class="col-sm-9">
                        <select name="customer" id="customer" class="form-control form-control-sm">
                            <option value="">-- Pilih Customer --</option>
                            <?php
                              $customers = getData("SELECT * FROM customer");  
                              foreach($customers as $customer){
                            ?>
                                <option value="<?= $customer['nama'] ?>"><?= $customer['nama'] ?></option>
                            <?php

                              }
                            ?>
                        </select>
                    </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="ktr" class="col-sm-3 col-form-label">Keterangan</label>
                        <div class="col-sm-9">
                            <textarea name="ktr" id="ktr" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                </div>
                    <div class="col-lg-4 py-2 px-3">
                        <div class="form-group row mb-2">
                            <label for="bayar" class="col-sm-3 col-form-label">Bayar</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm text-right" id="bayar" name="bayar" value="" autocomplete="off" placeholder="Rp. 0">
                                <input type="hidden" id="bayarRaw" name="bayarRaw" value="">
                            </div>
                        </div>
                        <div class="form-group row mb-2">
                            <label for="kembalian" class="col-sm-3 col-form-label">Kembalian</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm text-right" id="kembalian" name="kembalian" readonly>
                                <input type="hidden" id="kembalianRaw" name="kembalianRaw">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 p-2">
                    <button type="submit" name="simpan" id="simpan" class="btn btn-primary btn-block btn-sm"><i class="bi bi-floppy button-icon-space"></i>Simpan</button>
                </div>
            </div>
        </form>
    </div>
    </section>

    <script>
        function formatRupiah(angka) {
            if (!angka) return '';
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa  = split[0].length % 3,
                rupiah  = split[0].substr(0, sisa),
                ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                rupiah += (sisa ? '.' : '') + ribuan.join('.');
            }
            rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
            return 'Rp. ' + rupiah;
        }

        let barcode = document.getElementById('barcode');
        let tgl = document.getElementById('tglNota');
        let qty = document.getElementById('qty');
        let harga = document.getElementById('harga');
        let jmlHarga = document.getElementById('jmlHarga');
        let bayar = document.getElementById('bayar');
        let kembalian = document.getElementById('kembalian');
        let total = document.getElementById('total');

        barcode.addEventListener('change', function() {
            document.location.href = '?barcode=' + barcode.value + '&tgl=' + tgl.value;
        })

        qty.addEventListener('input', function() {
            jmlHarga.value = qty.value * harga.value;
        })

        bayar.addEventListener('input', function() {
            // Ambil angka asli tanpa titik dan huruf
            let raw = bayar.value.replace(/[^0-9]/g, '');
            bayarRaw.value = raw;
            bayar.value = formatRupiah(raw);

            // Hitung kembalian
            let totalVal = parseInt(total.value) || 0;
            let bayarVal = parseInt(raw) || 0;
            let kembaliVal = bayarVal - totalVal;
            kembalianRaw.value = kembaliVal;
            kembalian.value = formatRupiah(kembaliVal.toString());
        })
    </script>

<?php

require "../template/footer.php";

?>