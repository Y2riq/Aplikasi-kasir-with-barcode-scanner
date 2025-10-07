<?php

date_default_timezone_set('Asia/Jakarta');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_pos';

$koneksi = mysqli_connect($host, $user, $pass, $dbname);
// if (!$koneksi) {
//     die("Koneksi database gagal: " . mysqli_connect_error());
// } else {
//     echo "<pre>Koneksi database berhasil!</pre>";
// }

$main_url = 'http://localhost/line/';
?>