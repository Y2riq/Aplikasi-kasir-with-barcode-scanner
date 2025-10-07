<?php

if(userLogin()['level'] != 1){
    header("Location: ".$main_url."error-page.php");
    exit();

}




function insert($data){
    global $koneksi;

    $username = strtolower(mysqli_real_escape_string($koneksi, $data['username']));
    $fullname = mysqli_real_escape_string($koneksi, $data['fullname']);
    $password = mysqli_real_escape_string($koneksi, $data['password']);
    $password2 = mysqli_real_escape_string($koneksi, $data['password2']);
    $level = mysqli_real_escape_string($koneksi, $data['level']);
    $address = mysqli_real_escape_string($koneksi, $data['address']);
    $gambar = mysqli_real_escape_string($koneksi, $_FILES['image']['name']);

    // Cek username sudah ada atau belum
    $cekUsername = mysqli_query($koneksi, "SELECT username FROM user WHERE username = '$username'");
    if(mysqli_num_rows($cekUsername) > 0){
        echo "<script>
                alert('Username sudah terdaftar!');
              </script>";
        return false;
    }

    // Cek konfirmasi password
    if ($password !== $password2) {
        echo "<script>
                alert('Konfirmasi password tidak sesuai!');
              </script>";
        return false;
    }

    // Enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    if ($gambar != null) {
        $gambar = uploadImage();
    } else {
        $gambar = 'default.png';
    }

    if ($gambar == '') {
        return false;
    }

    // Tambah user baru ke database
    $sqlUser = "INSERT INTO user VALUE (null, '$username', '$fullname', '$password', '$address', '$level', '$gambar')";
    mysqli_query($koneksi, $sqlUser);

    return mysqli_affected_rows($koneksi);
}

function delete($id, $foto){
    global $koneksi;

    // Hapus user dari database
    $sqlDel = "DELETE FROM user WHERE user_id = $id";
    mysqli_query($koneksi, $sqlDel);

    // Cek jika ada foto yang diupload
    if ($foto != 'default.png') {
        unlink("../asset/image/$foto");
    }
    return mysqli_affected_rows($koneksi);
}

function selectUser1($level){
   $result = null;
   if ($level == 1) {
       $result = "selected";
}
return $result;
}

function selectUser2($level){
   $result = null;
   if ($level == 2) {
       $result = "selected";
}
return $result;
}

function selectUser3($level){
   $result = null;
   if ($level == 3) {
       $result = "selected";
}
return $result;
}


function update($data){
    global $koneksi;

    $id = mysqli_real_escape_string($koneksi, $data['id']);
    $username = strtolower(mysqli_real_escape_string($koneksi, $data['username']));
    $fullname = mysqli_real_escape_string($koneksi, $data['fullname']);
    $level = mysqli_real_escape_string($koneksi, $data['level']);
    $address = mysqli_real_escape_string($koneksi, $data['address']);
    $fotoLama = mysqli_real_escape_string($koneksi, $data['fotoLama']);
    $gambar = $_FILES['image']['name'];

    // Cek username lama
    $queryUsername = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id = $id");
    $dataUser = mysqli_fetch_assoc($queryUsername);
    $curUsername = $dataUser['username'];

    // Cek username baru apakah sudah dipakai
    $newUsername = mysqli_query($koneksi, "SELECT username FROM user WHERE username = '$username'");
    if ($username !== $curUsername) {
        if (mysqli_num_rows($newUsername)) {
            echo "<script>
                    alert('Username sudah terdaftar!, Data gagal diubah');
                    document.location.href = 'edit-user.php?id=$id';
                  </script>";
            return false;
        }
    }

    // Upload foto baru
    if ($gambar != null) {
        $url = "data-user.php";
        $imgUser = uploadImage($url);

        if ($fotoLama != 'default.png') {
            @unlink("../asset/image/$fotoLama");
        }
    } else {
        $imgUser = $fotoLama;
    }

    // Update user ke database
    mysqli_query($koneksi, "UPDATE user SET 
                username = '$username',
                fullname = '$fullname',
                address = '$address',
                level = '$level',
                foto = '$imgUser'
                WHERE user_id = $id");

    return mysqli_affected_rows($koneksi);
}
?>