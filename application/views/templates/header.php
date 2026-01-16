<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LaundryTracker | Dashboard</title>

  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/jqvmap/jqvmap.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/plugins/summernote/summernote-bs4.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
  
  <style>
    /* Styling Nama Brand */
    .brand-text {
      font-weight: 600;
      color: #f1c40f !important;
    }

    /* ==========================================================
       FIX: MEMATIKAN EFEK MEKAR & TEKS MUNCUL SAAT SIDEBAR MINIMIZE
       ========================================================== */
    
    /* 1. Kunci Lebar Sidebar agar tetap kecil saat disentuh mouse */
    body.sidebar-collapse .main-sidebar:hover {
        width: 4.6rem !important;
    }
    
    /* 2. Sembunyikan Tulisan Logo "LaundryTracker" */
    body.sidebar-collapse .main-sidebar:hover .brand-text {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
    }
    
    /* 3. Atur posisi Logo Icon biar pas di tengah */
    body.sidebar-collapse .main-sidebar:hover .brand-image {
        margin-left: 0.8rem !important;
        margin-right: 0 !important;
    }

    /* 4. Sembunyikan Nama User & Role */
    body.sidebar-collapse .main-sidebar:hover .user-panel > .info {
        display: none !important;
        opacity: 0 !important;
    }

    /* 5. Sembunyikan Teks Menu (Dashboard, Data Laundry, dll) */
    body.sidebar-collapse .main-sidebar:hover .nav-sidebar .nav-link p {
        display: none !important;
        width: 0 !important;
        visibility: hidden !important;
    }
    
    /* 6. Sembunyikan Panah Dropdown (>) */
    body.sidebar-collapse .main-sidebar:hover .nav-sidebar .nav-link .right {
        display: none !important;
    }

    /* 7. Sembunyikan Judul Kategori (TRANSAKSI, PENGATURAN) */
    body.sidebar-collapse .main-sidebar:hover .nav-header {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="nav-link font-weight-bold text-dark">Sistem Informasi Laundry</span>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <?php 
            $img = $this->session->userdata('image');
            if(empty($img)) $img = 'default.jpg';
          ?>
          <img src="<?= base_url('assets/dist/img/') . $img; ?>" class="user-image img-circle elevation-2" alt="User Image" style="width: 30px; height: 30px; object-fit: cover;">
          <span class="d-none d-md-inline"><?= $this->session->userdata('nama_user'); ?></span>
        </a>
        
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <li class="user-header bg-primary">
            <img src="<?= base_url('assets/dist/img/') . $img; ?>" class="img-circle elevation-2" alt="User Image" style="object-fit: cover;">
            <p>
              <?= $this->session->userdata('nama_user'); ?>
              <small><?= ucfirst($this->session->userdata('role')); ?></small>
            </p>
          </li>
          
          <li class="user-footer">
            <a href="<?= base_url('profil') ?>" class="btn btn-default btn-flat btn-block">
                <i class="fas fa-user-circle mr-1"></i> Lihat Profil Saya
            </a>
          </li>
        </ul>
      </li>

    </ul>
  </nav>