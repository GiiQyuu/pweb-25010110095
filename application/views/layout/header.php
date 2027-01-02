<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? html_escape($title) : 'Admin Panel' ?> | Rental Alat Camping</title>

  <!-- CSS Lokal (tanpa CDN) -->
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap5.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css') ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <!-- Navbar / Header -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
            <i class="bi bi-list"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-block">
          <span class="nav-link fw-semibold">Admin Rental Alat Camping</span>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item d-flex align-items-center me-3">
          <span class="small text-muted">
            <i class="bi bi-person-circle me-1"></i>
            <?= html_escape($this->session->userdata('user_name') ?? 'Admin') ?>
          </span>
        </li>
        <li class="nav-item">
          <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= site_url('produk') ?>" class="brand-link text-decoration-none">
        <i class="bi bi-compass brand-image fs-4"></i>
        <span class="brand-text fw-bold">Benteng Outdoor</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
          <li class="nav-item">
            <a href="<?= site_url('kategori') ?>" class="nav-link <?= $this->uri->segment(1) == 'kategori' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-tags"></i>
              <p>Kategori</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= site_url('produk') ?>" class="nav-link <?= $this->uri->segment(1) == 'produk' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-box-seam"></i>
              <p>Produk</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h3 class="mb-0"><?= isset($title) ? html_escape($title) : 'Dashboard' ?></h3>
      </div>
    </div>
    <div class="app-content">
      <div class="container-fluid">