<div class="d-flex justify-content-end mb-3 gap-2">
  <a href="<?= site_url('produk/edit/' . $produk->produk_id) ?>" class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square me-1"></i> Ubah
  </a>
  <a href="<?= site_url('produk') ?>" class="btn btn-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4 text-center mb-3">
        <img src="<?= gambar_url($produk->produk_gambar) ?>" alt="<?= html_escape($produk->produk_name) ?>" class="img-fluid rounded border shadow-sm" style="max-height: 350px; object-fit: cover;">
      </div>
      <div class="col-md-8">
        <h3 class="fw-bold mb-1"><?= html_escape($produk->produk_name) ?></h3>
        <p class="text-muted mb-3">Kode: <code><?= html_escape($produk->produk_kode) ?></code></p>

        <table class="table table-bordered table-sm mb-3">
          <tr>
            <th style="width: 180px;">Kategori</th>
            <td><?= html_escape($produk->kategori_name ?? '-') ?></td>
          </tr>
          <tr>
            <th>Harga</th>
            <td class="fw-bold text-primary"><?= rupiah($produk->produk_harga) ?></td>
          </tr>
          <tr>
            <th>Stok</th>
            <td><?= (int) $produk->produk_stok ?></td>
          </tr>
          <tr>
            <th>Kondisi</th>
            <td>
              <span class="badge bg-info text-dark"><?= ucfirst(html_escape($produk->produk_kondisi)) ?></span>
            </td>
          </tr>
          <tr>
            <th>Status</th>
            <td>
              <?php if ($produk->produk_status == 1): ?>
                <span class="badge bg-success">Dijual</span>
              <?php else: ?>
                <span class="badge bg-secondary">Tidak dijual</span>
              <?php endif; ?>
            </td>
          </tr>
        </table>

        <h6 class="fw-bold">Deskripsi</h6>
        <div class="p-3 bg-light rounded border">
          <?= !empty($produk->produk_deskripsi) ? $produk->produk_deskripsi : '<span class="text-muted">Tidak ada deskripsi.</span>' ?>
        </div>
      </div>
    </div>
  </div>
</div>