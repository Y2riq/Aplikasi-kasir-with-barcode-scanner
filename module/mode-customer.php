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
    $sqlCustomer = "INSERT INTO customer VALUE (null, '$nama', '$telpon', '$ketr', '$alamat')";
    mysqli_query($koneksi, $sqlCustomer);

    return mysqli_affected_rows($koneksi);
}

function delete($id){
    global $koneksi;

    $sqlDelete = "DELETE FROM customer WHERE id_customer = $id";
    mysqli_query($koneksi, $sqlDelete);
    return mysqli_affected_rows($koneksi);
}

function update($data){
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $data['id']);
    $nama = mysqli_real_escape_string($koneksi, $data['nama']);
    $telpon = mysqli_real_escape_string($koneksi, $data['telpon']);
    $ketr = mysqli_real_escape_string($koneksi, $data['ketr']);
    $alamat = mysqli_real_escape_string($koneksi, $data['alamat']);
    

    // Update data supplier di database
    $sqlCustomer = "UPDATE customer SET 
                    nama = '$nama',
                    telpon = '$telpon',
                    deskripsi = '$ketr',
                    alamat = '$alamat'
                  WHERE id_customer = $id";
    mysqli_query($koneksi, $sqlCustomer);

    return mysqli_affected_rows($koneksi);
}

?>