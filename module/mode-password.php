<?php

function update($data){
    global $koneksi;

    $userActive = userLogin()['username'];
    $curPass = trim(mysqli_real_escape_string($koneksi, $_POST['curPass']));
    $newPass = trim(mysqli_real_escape_string($koneksi, $_POST['newPass']));
    $confPass = trim(mysqli_real_escape_string($koneksi, $_POST['confPass']));

    // Cek current password

    if (!password_verify($curPass, userLogin()['password'])) {
        echo "<script>
                alert('Password gagal diubah..');
                document.location.href = '?msg=err2';
              </script>";
        return false;
    }
    // Cek new password dan confirm password
    if ($newPass !== $confPass) {
        echo "<script>
                alert('Password baru dan konfirmasi password tidak sama!, Password gagal diubah');
                document.location.href = '?msg=err1';
              </script>";
        return false;
    } else {
    
    $pass = password_hash($newPass, PASSWORD_DEFAULT);
    mysqli_query($koneksi, "UPDATE user SET password = '$pass' WHERE username = '$userActive'");
    return mysqli_affected_rows($koneksi);
}
}


?>