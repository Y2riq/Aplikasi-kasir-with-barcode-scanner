<?php

if(userLogin()['level'] == 3){
    header("Location: ".$main_url."error-page.php");
    exit;

}

function generateId() {
    global $koneksi;

    $queryId = mysqli_query($koneksi, "SELECT MAX(id_barang) AS maxid FROM barang");
    $data = mysqli_fetch_array($queryId);
    $maxid = $data['maxid'];

    if ($maxid) {
        // ambil angka terakhir setelah tanda "-"
        $parts = explode("-", $maxid);

        if (count($parts) === 2 && is_numeric($parts[1])) {
            $noUrut = (int) $parts[1];
        } else {
            // kalau format salah, paksa mulai dari 0
            $noUrut = 0;
        }

        $noUrut++;
    } else {
        // kalau tabel masih kosong
        $noUrut = 1;
    }

    // hasil: BRG-001, BRG-002, dst
    return "BRG-" . sprintf("%03s", $noUrut);
}


function insert($data){
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $data['kode']);
    $barcode = mysqli_real_escape_string($koneksi, $data['barcode']);
    $name = mysqli_real_escape_string($koneksi, $data['name']);
    $satuan = mysqli_real_escape_string($koneksi, $data['satuan']);
    $harga_beli = mysqli_real_escape_string($koneksi, $data['harga_beli']);
    $harga_jual = mysqli_real_escape_string($koneksi, $data['harga_jual']);
    $stockmin = mysqli_real_escape_string($koneksi, $data['stock_minimal']);
    $gambar = mysqli_real_escape_string($koneksi, $_FILES['image']['name']);

    $cekBarcode = mysqli_query($koneksi, "SELECT * FROM barang WHERE barcode = '$barcode'"); 
    if (mysqli_num_rows($cekBarcode)) {
        echo "<script>
                alert('Barcode sudah terdaftar, silahkan gunakan barcode lain!');
              </script>";
        return false; // Barcode sudah ada, hentikan proses insert
    }   

    // Upload foto baru
    if ($gambar != null) {
        $gambar = uploadImage(null, $id);
    } else {
        $gambar = 'default-brg.jpg';
    }

    if ($gambar == '') {
        return false;
    }

    // Tambah barang baru ke database
    $sqlBrg = "INSERT INTO barang VALUE ('$id', '$barcode', '$name', $harga_beli, $harga_jual, 0,'$satuan', $stockmin, '$gambar')";
    mysqli_query($koneksi, $sqlBrg);

    return mysqli_affected_rows($koneksi);
}

function delete($id, $gbr){
    global $koneksi;

    $sqlDel = "DELETE FROM barang WHERE id_barang = '$id'";

    mysqli_query($koneksi, $sqlDel);
    if ($gbr != 'default-brg.jpg') {
        unlink('../asset/image/' . $gbr);
    }
    return mysqli_affected_rows($koneksi);
}

function updateBarang($data){
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $data['kode']);
    $barcode = mysqli_real_escape_string($koneksi, $data['barcode']);
    $name = mysqli_real_escape_string($koneksi, $data['name']);
    $satuan = mysqli_real_escape_string($koneksi, $data['satuan']);
    $harga_beli = mysqli_real_escape_string($koneksi, $data['harga_beli']);
    $harga_jual = mysqli_real_escape_string($koneksi, $data['harga_jual']);
    $stockmin = mysqli_real_escape_string($koneksi, $data['stock_minimal']);
    $gbrLama = mysqli_real_escape_string($koneksi, $data['oldImg']);
    $gambar = mysqli_real_escape_string($koneksi, $_FILES['image']['name']);

    $queryBarcode = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = '$id'");
    $dataBrg = mysqli_fetch_assoc($queryBarcode);
    $curBarcode = $dataBrg['barcode'];

    $cekBarcode = mysqli_query($koneksi, "SELECT * FROM barang WHERE barcode = '$barcode'"); 

    if($barcode !== $curBarcode){
        if (mysqli_num_rows($cekBarcode)) {
        echo "<script>
                alert('Barcode sudah terdaftar, silahkan gunakan barcode lain!');
              </script>";
        return false; // Barcode sudah ada, hentikan proses insert
    }   
    }

    if ($gambar != null) {
        $url = "index.php";
        if ($gbrLama == 'default-brg.jpg') {
            $nmgbr = $id;
        } else {
            $nmgbr = $id . "-" . rand(10, 1000);
        }
        $imgBrg = uploadImage($url, $nmgbr);
        if($gbrLama != 'default-brg.jpg'){
            unlink('../asset/image/' . $gbrLama);
        }
    } else {
        $imgBrg = $gbrLama;
    }


   mysqli_query($koneksi, "UPDATE barang SET 
                    barcode = '$barcode',
                    nama_barang = '$name',
                    satuan = '$satuan',
                    harga_beli = $harga_beli,
                    harga_jual = $harga_jual,
                    stock_minimal = $stockmin,
                    gambar = '$imgBrg'
                  WHERE id_barang = '$id'");
        
    return mysqli_affected_rows($koneksi);
}





?>