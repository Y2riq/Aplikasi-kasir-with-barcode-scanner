<?php

function generateNo(){
    global $koneksi;
    $queryNo = mysqli_query($koneksi, "SELECT max(no_jual) as maxno FROM jual_head");
    $row = mysqli_fetch_assoc($queryNo);
    $maxNo = $row["maxno"];
    if ($maxNo === null) {
        return 'PJ0001';
    }
    $noUrut = (int) substr($maxNo, 2, 4);
    $noUrut++;
    $maxNo = 'PJ'.sprintf("%04s", $noUrut);
    return $maxNo;
}

function totalJual($noJual){
    global $koneksi;
    $totalJual = mysqli_query($koneksi, "SELECT SUM(jml_harga) as total FROM jual_detail WHERE no_jual = '$noJual'");
    $data = mysqli_fetch_assoc($totalJual);
    $total = $data['total'];

    return $total ?? 0;
    
}

function insert($data){
    global $koneksi;
    $no = mysqli_real_escape_string($koneksi, $data['nojual']);
    $tgl = mysqli_real_escape_string($koneksi, $data['tglNota']);
    $kode = mysqli_real_escape_string($koneksi, $data['barcode']);
    $nama = mysqli_real_escape_string($koneksi, $data['namaBrg']);
    $qty = mysqli_real_escape_string($koneksi, $data['qty']);
    $harga = mysqli_real_escape_string($koneksi, $data['harga']);
    $jmlHarga = mysqli_real_escape_string($koneksi, $data['jmlHarga']);
    $stok = mysqli_real_escape_string($koneksi, $data['stok']);

    
    
    $cekbrg = mysqli_query($koneksi, "SELECT * FROM jual_detail WHERE no_jual = '$no' AND barcode = '$kode'");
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
    } else if ($qty > $stok) {
        echo "<script>
                alert('Stok barang tidak mencukupi!');
              </script>";
        return false;
    } else {
        $sqlJual = "INSERT INTO jual_detail VALUES (null, '$no', '$tgl', '$kode', '$nama', '$qty', '$harga', '$jmlHarga')";
        mysqli_query($koneksi, $sqlJual);
    }

    mysqli_query($koneksi, "UPDATE barang SET stock = stock - $qty WHERE barcode = '$kode'");

    return mysqli_affected_rows($koneksi);
}

function delete($barcode, $idjual, $qty ){
    global $koneksi;
    $sqlDel = "DELETE FROM jual_detail WHERE barcode = '$barcode' AND no_jual = '$idjual'";
    mysqli_query($koneksi, $sqlDel);
    mysqli_query($koneksi, "UPDATE barang SET stock = stock + $qty WHERE barcode = '$barcode'");
    return mysqli_affected_rows($koneksi);
}

function simpan($data){
    global $koneksi;
    $nojual = mysqli_real_escape_string($koneksi, $data['nojual']);
    $tgl = mysqli_real_escape_string($koneksi, $data['tglNota']);
    $total = mysqli_real_escape_string($koneksi, $data['total']);
    $customer = mysqli_real_escape_string($koneksi, $data['customer']);
    $keterangan = mysqli_real_escape_string($koneksi, $data['ktr']);
    $bayar = mysqli_real_escape_string($koneksi, $data['bayarRaw']);
    $kembali = mysqli_real_escape_string($koneksi, $data['kembalianRaw']);


    $sqljual = "INSERT INTO jual_head VALUES ('$nojual', '$tgl', '$customer', '$total', '$keterangan' , '$bayar', '$kembali')";
    mysqli_query($koneksi, $sqljual);

    return mysqli_affected_rows($koneksi);
}

?>