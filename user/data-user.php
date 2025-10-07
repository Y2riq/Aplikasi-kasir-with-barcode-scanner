<?php

session_start();

if (!isset($_SESSION["ssLoginPOS"])) {
    header("Location: ../auth/login.php");
    exit;
}

require "../config/config.php";
require "../config/function.php";
require "../module/mode-user.php";

$title = "Users";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";  


?>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Users</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">User</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-person-lines-fill"></i>Data User</h3>
                    <div style="width: 100%; padding: 0px;">
                        <div class="float-right-group">
                            <a href="<?= $main_url ?>user/tambah-user.php" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle button-icon-space"></i>Tambah User
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-3">
                        <table class="table table-bordered table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th style="width: 10px;">No</th>
                                    <th>Foto</th>
                                    <th>Username</th>
                                    <th>Fullname</th>
                                    <th>Alamat</th>
                                    <th>User Level</th>
                                    <th style="width: 10%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php $users = getData("SELECT * FROM user"); foreach ($users as $user) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><img src="../asset/image/<?= $user['foto']; ?>" class="profile-user-img img-fluid mb-2" alt="" width="50px"></td>
                                        <td><?= $user['username']; ?></td>
                                        <td><?= $user['fullname']; ?></td>
                                        <td><?= $user['address']; ?></td>
                                        <td><?php if ($user['level'] == 1){
                                            echo "Admin";
                                        } else if ($user['level'] == 2){
                                            echo "Supervisor";
                                        } else {
                                            echo "Opertator";
                                        }
                                        ?></td>
                                        <td>
                                            <a href="edit-user.php?id=<?= $user['user_id'] ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pen-fill button-icon-space"></i>Edit
                                            </a>
                                            <a href="del-user.php?id=<?= $user['user_id'] ?>&foto=<?= $user['foto'] ?>" class="btn btn-sm btn-danger" title="hapus user" onclick="return confirm('Yakin ingin menghapus user?');">
                                                <i class="bi bi-trash3-fill button-icon-space"></i>Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
            </div>
        </div>
    </section>

                

<?php


require "../template/footer.php";


?>