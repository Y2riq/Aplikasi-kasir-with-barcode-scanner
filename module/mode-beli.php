<?php

function generateNo(){
    global $koneksi;
    $queryNo = mysqli_query($koneksi, "SELECT max(no_beli) as maxno FROM beli_head");
    $row = mysqli_fetch_assoc($queryNo);
    $maxNo = $row["maxno"];
    if ($maxNo === null) {
        return 'PB0001';
    }
    $noUrut = (int) substr($maxNo, 2, 4);
    $noUrut++;
    $maxNo = 'PB'.sprintf("%04s", $noUrut);
    return $maxNo;
}

function totalBeli($nobeli){
    global $koneksi;
    $totalBeli = mysqli_query($koneksi, "SELECT SUM(jml_harga) as total FROM beli_detail WHERE no_beli = '$nobeli'");
    $data = mysqli_fetch_assoc($totalBeli);
    $total = $data['total'];

    return $total ?? 0;
    
}

function insert($data){
    global $koneksi;
    $no = mysqli_real_escape_string($koneksi, $data['nobeli']);
    $tgl = mysqli_real_escape_string($koneksi, $data['tglNota']);
    $kode = mysqli_real_escape_string($koneksi, $data['kodeBrg']);
    $nama = mysqli_real_escape_string($koneksi, $data['namaBrg']);
    $qty = mysqli_real_escape_string($koneksi, $data['qty']);
    $harga = mysqli_real_escape_string($koneksi, $data['harga']);
    $jmlHarga = mysqli_real_escape_string($koneksi, $data['jmlHarga']);
    
    $cekbrg = mysqli_query($koneksi, "SELECT * FROM beli_detail WHERE no_beli = '$no' AND kode_brg = '$kode'");
    if (mysqli_num_rows($cekbrg)){
        echo "<script>
                alert('Barang sudah ada di daftar pembelian, anda harus mengapusnya dulu jika ingin mengubahnya!');
              </script>";
        return false;
    } if (empty($qty)) {
        echo "<script>
                alert('Qty tidak boleh kosong!');
              </script>";
        return false;
    } else {
        $sqlbeli = "INSERT INTO beli_detail VALUES (null, '$no', '$tgl', '$kode', '$nama', '$qty', '$harga', '$jmlHarga')";
        mysqli_query($koneksi, $sqlbeli);
    }

    mysqli_query($koneksi, "UPDATE barang SET stock = stock + $qty WHERE id_barang = '$kode'");

    return mysqli_affected_rows($koneksi);
}

function delete($idbrg, $idbeli, $qty ){
    global $koneksi;
    $sqlDel = "DELETE FROM beli_detail WHERE kode_brg = '$idbrg' AND no_beli = '$idbeli'";
    mysqli_query($koneksi, $sqlDel);
    mysqli_query($koneksi, "UPDATE barang SET stock = stock - $qty WHERE id_barang = '$idbrg'");
    return mysqli_affected_rows($koneksi);
}

function simpan($data){
    global $koneksi;
    $nobeli = mysqli_real_escape_string($koneksi, $data['nobeli']);
    $tgl = mysqli_real_escape_string($koneksi, $data['tglNota']);
    $total = mysqli_real_escape_string($koneksi, $data['total']);
    $suplier = mysqli_real_escape_string($koneksi, $data['suplier']);
    $keterangan = mysqli_real_escape_string($koneksi, $data['ktr']);

    // Cek apakah no_beli sudah ada
    $cek = mysqli_query($koneksi, "SELECT no_beli FROM beli_head WHERE no_beli = '$nobeli'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('No. Nota sudah pernah digunakan!');</script>";
        return false;
    }

    $sqlbeli = "INSERT INTO beli_head VALUES ('$nobeli', '$tgl', '$suplier', '$total', '$keterangan')";
    mysqli_query($koneksi, $sqlbeli);

    return mysqli_affected_rows($koneksi);
}
    
?>