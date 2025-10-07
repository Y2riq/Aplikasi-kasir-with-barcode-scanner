<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= $main_url ?>asset/plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= $main_url ?>asset/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= $main_url ?>asset/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= $main_url ?>asset/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <script src="<?= $main_url ?>asset/plugins/jquery/jquery.min.js"></script>
  <!-- SweetAlert2 -->
<script src="<?= $main_url ?>asset/plugins/sweetalert2/sweetalert2.min.js"></script>
 

  <link rel="shortcut icon" href="<?= $main_url ?>asset/image/bunga.jpeg" type="image/x-icon">
  <!-- ...existing code... -->
<style>
 /* .card.card-danger {
  background-color: #dc3545;
  color: #fff;
} */
  /* .card-primary .card-header .btn-light {
    color: #000 !important;   
    background-color: #f8f9fa !important; 
    border-color: #ddd !important;
} */
    

    .nav-sidebar .nav-link p {
        margin-left: 10px;
    }

   
    .nav-sidebar .nav-link i,
    .nav-sidebar .nav-link p {
        font-size: 1.1em;
    }

    
    .nav-item {
        margin-bottom: 12px;
    }

    
    .nav-treeview .nav-item {
        margin-bottom: 5px;
    }

    
    .nav-treeview {
        margin-left: 1.5rem;
    }
  </style>
  <style>
        .card-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 500;
        }

        
        .card-title i {
            margin-right: 8px; 
        }
        .btn-space {
            margin-left: 10px;
        }
        .button-icon-space {
            margin-right: 5px; 
        }
        .float-right-group {
            float: right;
        }

        .toast-large {
    font-size: 20px;
    min-width: 350px;
    padding: 15px 20px;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 9999;
}

#salesChart {
    width: 100% !important;
    min-height: 250px;
    max-height: 400px;
}

/* Animasi tooltip */
.chartjs-tooltip {
  opacity: 3;
  position: absolute;
  transform: translate(-50%, -120%) scale(0.8);
  background: rgba(0, 0, 0, 0.8);
  color: #fff;
  border-radius: 6px;
  padding: 6px 10px;
  pointer-events: none;
  transition: all 0.3s ease;
  white-space: nowrap;
  font-size: 13px;
}
.chartjs-tooltip.show {
  opacity: 5;
  transform: translate(-50%, -120%) scale(1);
}


    </style>
</head>
