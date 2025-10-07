<?php

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-supplier.php";

$id = $_GET['id'];

if (delete($id)) {
    echo "<script>
            alert('Data supplier berhasil dihapus!');
            document.location.href = 'data-supplier.php?msg=deleted';
          </script>";
} else {
    echo "<script>
            alert('Data supplier gagal dihapus!');
            document.location.href = 'data-supplier.php?msg=aborted';
          </script>";
}
?>