<?php

function uploadImage($url = null, $name = null)
{
    $namaFile = $_FILES['image']['name'];
    $ukuranFile = $_FILES['image']['size'];
    $tmp = $_FILES['image']['tmp_name'];


    // Cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        if ($url != null) {
            echo "<script>
                    alert('Yang anda upload bukan gambar!, Data gagal diubah');
                    document.location.href = '" . $url . "';
                  </script>";
            die();
        } else {
        echo "<script>
                alert('Yang anda upload bukan gambar!');
              </script>";
            return false; }
    }

    // Cek jika ukurannya terlalu besar
    if ($ukuranFile > 2000000) {
        if ($url != null) {
            echo "<script>
                    alert('Ukuran gambar tidak boleh lebih dari 2MB!, Data gagal diubah');
                    document.location.href = '" . $url . "';
                  </script>";
            die();
        } else {
        echo "<script>
                alert('Ukuran gambar tidak boleh lebih dari 2MB!');
              </script>";
        return false; }
    }

    if ($name != null) {
        $namaFileBaru = $name . '.' . $ekstensiGambar;
    } else {
        $namaFileBaru = rand(10, 1000) . '-' . $namaFile;
    }

    move_uploaded_file($tmp, '../asset/image/' . $namaFileBaru);

    return $namaFileBaru;
}


function getData($sql){
    global $koneksi;
    $result = mysqli_query($koneksi, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function userLogin(){
    $userActive = $_SESSION["ssUserPOS"];
    $dataUser = getData("SELECT * FROM user WHERE username = '$userActive'")[0];
    return $dataUser;
}

function userMenu(){
    $uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri_segments = explode('/', $uri_path);
    $menu = $uri_segments[2];
    return $menu;
}

function menuHome(){
    if (userMenu() == 'dashboard.php') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuSettings(){
    if (userMenu() == 'user') {
        $result = 'menu-is-opening menu-open';
    } else {
        $result = null;
    }
    return $result;
}

function menuUser(){
    if (userMenu() == 'user') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuSupplier(){
    if (userMenu() == 'supplier') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuCustomer(){
    if (userMenu() == 'customer') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuBarang(){
    if (userMenu() == 'barang') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuMaster(){
    if (userMenu() == 'supplier' || userMenu() == 'customer' || userMenu() == 'barang') {
        $result = 'menu-is-opening menu-open';
    } else {
        $result = null;
    }
    return $result;
}

function menuPembelian(){
    if (userMenu() == 'pembelian') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuPenjualan(){
    if (userMenu() == 'penjualan') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuLappembelian(){
    if (userMenu() == 'laporan-pembelian') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}
function menuLappenjualan(){
    if (userMenu() == 'laporan-penjualan') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function menuLapstok(){
    if (userMenu() == 'laporan-stok') {
        $result = 'active';
    } else {
        $result = null;
    }
    return $result;
}

function in_date($tgl){
    $tg = substr($tgl, 8, 2);
    $bln = substr($tgl, 5, 2);
    $thn = substr($tgl, 0, 4);
    return $tg . '-' . $bln . '-' . $thn;
}

function omzet(){
    global $koneksi;
    $queryOmzet = mysqli_query($koneksi, "SELECT SUM(total) AS omzet FROM jual_head");
    $data = mysqli_fetch_assoc($queryOmzet);
    $omzet = number_format($data['omzet'], 0, ',', '.');
    return $omzet;
}

?>