<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? html_escape($title) : 'Login' ?> | Benteng Outdoor</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
</head>
<body class="login-page bg-body-secondary">
  <div class="login-box">
    <div class="card card-outline card-primary shadow">
      <div class="card-header text-center">
        <h3 class="mb-0 fw-bold">Benteng Outdoor</h3>
        <small class="text-muted">Admin Panel Rental Alat Camping</small>
      </div>
      <div class="card-body login-card-body">
        <p class="login-box-msg">Silakan masuk untuk mengelola data toko</p>

        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger py-2 small">
            <?= html_escape($this->session->flashdata('error')) ?>
          </div>
        <?php endif; ?>

        <?= form_open('auth/login') ?>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?= set_value('email') ?>" placeholder="admin@pweb.test" required autofocus>
            <?= form_error('email', '<div class="text-danger small mt-1">', '</div>') ?>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            <?= form_error('password', '<div class="text-danger small mt-1">', '</div>') ?>
          </div>

          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
</body>
</html>