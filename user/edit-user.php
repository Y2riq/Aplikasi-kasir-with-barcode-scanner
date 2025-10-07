<?php 


session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-user.php";

$title = "Update User";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$id = $_GET['id'];

$sql = "SELECT * FROM user WHERE user_id = $id";
$user = getData($sql)[0];
$level = $user['level'];

if (isset($_POST['simpan'])) {
    if (update($_POST)) {
        echo "<script>
                alert('Data user berhasil diupdate!');
                document.location.href = 'data-user.php';
              </script>";
    } else {
        echo "<script>
                alert('Data user gagal diupdate!');
                document.location.href = 'data-user.php';
              </script>";
    }
}

?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Edit User</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item"><a href="<?= $main_url ?>user/data-user.php">Users</a></li>
              <li class="breadcrumb-item active">Edit User</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card card">
                <form action="" method="post" enctype="multipart/form-data">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-pen-fill"></i></i>Edit User
                    </h3>
                <div style="width: 100%; padding: 0px;">
                    <div class="float-right-group">
                        <button type="submit" name="simpan" class="btn btn-sm btn-primary">
                            <i class="bi bi-floppy button-icon-space"></i>Simpan
                        </button>
                        <button type="reset" name="reset" class="btn btn-sm btn-secondary btn-space" onclick="window.location.href='<?= $main_url ?>user'">
                            <i class="bi bi-arrow-left button-icon-space"></i>Kembali
                        </button>
                    </div>
                </div>
                </div>

                <div>
                    <div class="card-body">
                        <div class="row">
                            <input type="hidden" name="id" value="<?= $user['user_id'] ?>">
                            <div class="col-lg-8 mb-3">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" placeholder="Masukkan username" name="username" autofocus autocomplete="off" value="<?= $user['username'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="fullname">Fullname</label>
                                    <input type="text" class="form-control" id="fullname" placeholder="Masukkan nama lengkap" name="fullname" value="<?= $user['fullname'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="level">Level</label>
                                    <select class="form-control" id="level" name="level" required>
                                        <option value="" disabled selected>Pilih Level</option>
                                        <option value="1" <?= selectUser1($level) ?>>Admin</option>
                                        <option value="2" <?= selectUser2($level) ?>>Supervisor</option>
                                        <option value="3" <?= selectUser3($level) ?>>Operator</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea class="form-control" id="address" rows="3" placeholder="Masukkan alamat" name="address" required><?= $user['address'] ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-4 text-center">
                                <input type="hidden" name="fotoLama" value="<?= $user['foto'] ?>">
                                <div class="form-group">
                                    <label for="foto">Foto</label>
                                    <div class="mb-2">
                                        <img src="<?= $main_url ?>asset/image/<?= $user['foto'] ?>" alt="" class="profile-user-img img-fluid mb-2" id="preview-foto" style="max-height: 700px;">
                                    </div>
                                    <div class="custom-file">
                                        <input type="file" class="form-control" name="image" accept="image/*" onchange="previewFoto(event)">
                                        <span class="text-sm">Type file gambar JPG | PNG | GIF</span><br></br>
                                        <label class="btn btn-block" for="foto"></label>
                                    </div>
                                </div>
                            </div>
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