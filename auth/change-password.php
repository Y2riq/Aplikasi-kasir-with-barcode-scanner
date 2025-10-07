<?php
session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-password.php";

$title = "Change Password";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";  

if (isset($_POST['simpan'])) {
    if (update($_POST)) {
        echo "<script>
                alert('Password berhasil diubah!');
                document.location.href = 'change-password.php';
              </script>";
    }
}

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert1 = '<small class="text-danger pl-2 font-italic">konfirmasi password tidak sama dengan password baru</small>';
$alert2 = '<small class="text-danger pl-2 font-italic">current password tidak sama</small>';
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Password</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= $main_url ?>dashboard.php">Home</a>
                        </li>
                        <li class="breadcrumb-item active">Password</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content"> 
        <div class="container-fluid">
            <div class="card">
                <form action="" method="post">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-key-fill"></i>Change Password
                        </h3>
                        <div style="width: 100%; padding: 0px;">
                        <div class ="float-right-group">
                            <button type="submit" name="simpan" class="btn btn-sm btn-primary">
                                <i class="bi bi-floppy button-icon-space"></i> Simpan
                            </button>
                            <button type="reset" name="reset" class="btn btn-sm btn-secondary btn-space" onclick="window.location.href='<?= $main_url ?>dashboard.php'">
                            <i class="bi bi-arrow-left button-icon-space"></i>Kembali
                        </button>
                        </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-lg-6 mb-3">
                            <div class="form-group">
                                <label for="curPass">Current Password</label>
                            <input type="password" name="curPass" id="curPass" class="form-control" placeholder="masukkan password anda saat ini" required>
                            <?php
                            if ($msg == "err2") {
                                echo $alert2;
                            }
                            ?>
                            </div>
                            <div class="form-group">
                            <label for="newPass">New Password</label>
                            <input type="password" name="newPass" id="newPass" class="form-control" placeholder="masukkan password baru anda" required>
                            </div>
                            <div class="form-group">
                            <label for="ConfPass">Confirm Password</label>
                            <input type="password" name="confPass" id="confPass" class="form-control" placeholder="masukkan lagi password anda" required>
                            <?php
                            if ($msg == "err1") {
                                echo $alert1;
                            }
                            ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
<?php
require "../template/footer.php";
?>