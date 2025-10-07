  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= $main_url?>dashboard.php" class="brand-link">
      <img src="<?= $main_url?>asset/image/flower.jpg" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Codingline POS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?= $main_url ?>asset/image/<?= userLogin()['foto'] ?>" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= 'ariq fadhilah'?></a>
        </div>
      </div>

      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item ">
            <a href="<?= $main_url?>dashboard.php" class="nav-link <?= menuHome() ?>">
              <i class="bi bi-speedometer"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
          <?php
          if(userLogin()['level'] != 3){

          
          ?>
            <li class="nav-item <?= menuMaster() ?>">
            <a href="#" class="nav-link ">
              <i class="bi bi-border"></i>
              <p>Master<i class="bi bi-caret-left-fill right"></i></p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="<?= $main_url ?>supplier/data-supplier.php" class="nav-link <?= menuSupplier() ?>">
                    <i class="bi bi-bag-plus"></i>
                    <p>Supplier</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $main_url ?>customer/data-customer.php" class="nav-link <?= menuCustomer() ?>">
                    <i class="bi bi-person-vcard"></i>
                    <p>Customer</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $main_url ?>barang" class="nav-link <?= menuBarang() ?>">
                    <i class="bi bi-box2"></i>
                    <p>Barang</p>
                    </a>
                </li>
            </ul>
          </li>
          <?php } ?>
            <li class="nav-header">TRANSAKSI</li>
            <li class="nav-item">
                <a href="<?= $main_url ?>pembelian" class="nav-link <?= menuPembelian() ?>">
                <i class="bi bi-cart-plus"></i>
                <p>
                    Pembelian
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $main_url ?>penjualan" class="nav-link <?= menuPenjualan() ?>">
                <i class="bi bi-cart-dash"></i>
                <p>
                    Penjualan
                </p>
                </a>
            </li>
            <li class="nav-header">REPORT</li>
            <li class="nav-item">
                <a href="<?= $main_url ?>laporan-pembelian" class="nav-link <?= menuLappembelian() ?>">
                <i class="bi bi-clipboard2-heart"></i>
                <p>
                    Laporan Pembelian
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $main_url ?>laporan-penjualan" class="nav-link <?= menuLappenjualan() ?>">
                <i class="bi bi-clipboard2-data"></i>
                <p>
                    Laporan Penjualan
                </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $main_url ?>laporan-stok" class="nav-link <?= menuLapstok() ?>">
                <i class="bi bi-house-door"></i>
                <p>
                    Stock
                </p>
                </a>
            </li>
            <?php
            if(userLogin()['level'] == 1){
            
            ?>
            <li class="nav-item <?= menuSettings() ?>">
            <a href="#" class="nav-link ">
              <i class="bi bi-gear-wide-connected"></i>
              <p>Pengaturan<i class="bi bi-caret-left-fill right"></i></p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="<?= $main_url ?>user/data-user.php" class="nav-link <?= menuUser() ?>">
                    <i class="bi bi-person-badge-fill"></i>
                    <p>Users</p>
                    </a>
                </li>
            </ul>
          </li>
          <?php } ?>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>