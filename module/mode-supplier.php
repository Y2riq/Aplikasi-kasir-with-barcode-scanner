<?php

if(userLogin()['level'] == 3){
    header("Location: ".$main_url."error-page.php");
    exit;

}

function insert($data){
    global $koneksi;

    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $telpon = mysqli_real_escape_string($koneksi, $data['telpon']);
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat']);
    $ketr = mysqli_real_escape_string($koneksi, $data['ketr']);

    // Tambah supplier baru ke database
    $sqlSupplier = "INSERT INTO supplier VALUE (null, '$nama', '$telpon', '$ketr', '$alamat')";
    mysqli_query($koneksi, $sqlSupplier);

    return mysqli_affected_rows($koneksi);
}

function delete($id){
    global $koneksi;

    $sqlDelete = "DELETE FROM supplier WHERE id_supplier = $id";
    mysqli_query($koneksi, $sqlDelete);
    return mysqli_affected_rows($koneksi);
}

function update($data){
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $data['id']);
    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $telpon = mysqli_real_escape_string($koneksi, $data['telpon']);
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat']);
    $ketr = mysqli_real_escape_string($koneksi, $data['ketr']);

    // Update data supplier di database
    $sqlSupplier = "UPDATE supplier SET 
                    nama = '$nama',
                    telpon = '$telpon',
                    alamat = '$alamat',
                    deskripsi = '$ketr'
                  WHERE id_supplier = $id";
    mysqli_query($koneksi, $sqlSupplier);

    return mysqli_affected_rows($koneksi);
}

?>