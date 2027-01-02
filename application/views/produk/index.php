<div class="d-flex justify-content-end mb-3">
  <a href="<?= site_url('produk/tambah') ?>" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table id="tabelProduk" class="table table-bordered table-striped table-hover align-middle w-100">
        <thead class="table-light">
          <tr>
            <th style="width: 50px;">No</th>
            <th style="width: 70px;" class="text-center">Gambar</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th class="text-end">Harga</th>
            <th style="width: 70px;" class="text-center">Stok</th>
            <th style="width: 110px;" class="text-center">Status</th>
            <th style="width: 140px;" class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($produk as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td class="text-center">
                <img src="<?= gambar_url($row->produk_gambar) ?>" alt="<?= html_escape($row->produk_name) ?>" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
              </td>
              <td><code><?= html_escape($row->produk_kode) ?></code></td>
              <td><?= html_escape($row->produk_name) ?></td>
              <td><?= html_escape($row->kategori_name ?? '-') ?></td>
              <td class="text-end"><?= rupiah($row->produk_harga) ?></td>
              <td class="text-center"><?= (int) $row->produk_stok ?></td>
              <td class="text-center">
                <?php if ($row->produk_status == 1): ?>
                  <span class="badge bg-success">Dijual</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Tidak dijual</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <a href="<?= site_url('produk/detail/' . $row->produk_id) ?>" class="btn btn-info btn-sm text-white" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= site_url('produk/edit/' . $row->produk_id) ?>" class="btn btn-warning btn-sm" title="Ubah">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <?= form_open('produk/hapus/' . $row->produk_id, array('class' => 'd-inline form-hapus')) ?>
                  <button type="submit" class="btn btn-danger btn-sm btn-hapus" data-nama="<?= html_escape($row->produk_name) ?>" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                <?= form_close() ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  $('#tabelProduk').DataTable({
    language: {
      url: '<?= base_url("assets/js/dataTables.id.json") ?>'
    }
  });

  $(document).on('click', '.btn-hapus', function (e) {
    e.preventDefault();
    const form = $(this).closest('form');
    const nama = $(this).data('nama');

    Swal.fire({
      title: 'Hapus produk?',
      text: 'Produk "' + nama + '" beserta gambarnya akan dihapus permanen.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });

  <?php if ($this->session->flashdata('success')): ?>
    Swal.fire({
      icon: 'success',
      title: 'Berhasil',
      text: <?= json_encode($this->session->flashdata('success')) ?>,
      timer: 2000,
      showConfirmButton: false
    });
  <?php endif; ?>
});
</script>