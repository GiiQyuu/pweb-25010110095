<div class="d-flex justify-content-end mb-3">
  <a href="<?= site_url('kategori/tambah') ?>" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table id="tabelKategori" class="table table-bordered table-striped table-hover align-middle w-100">
        <thead class="table-light">
          <tr>
            <th style="width: 60px;">No</th>
            <th>Nama</th>
            <th>Keterangan</th>
            <th style="width: 140px;" class="text-center">Jumlah Produk</th>
            <th style="width: 130px;" class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($kategori as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= html_escape($row->kategori_name) ?></td>
              <td><?= html_escape($row->kategori_keterangan ?? '-') ?></td>
              <td class="text-center">
                <span class="badge bg-info text-dark"><?= (int) $row->jumlah_produk ?></span>
              </td>
              <td class="text-center">
                <a href="<?= site_url('kategori/edit/' . $row->kategori_id) ?>" class="btn btn-warning btn-sm" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <?= form_open('kategori/hapus/' . $row->kategori_id, array('class' => 'd-inline form-hapus')) ?>
                  <button type="submit" class="btn btn-danger btn-sm btn-hapus" data-nama="<?= html_escape($row->kategori_name) ?>" title="Hapus">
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
  $('#tabelKategori').DataTable({
    language: {
      url: '<?= base_url("assets/js/dataTables.id.json") ?>'
    }
  });

  $(document).on('click', '.btn-hapus', function (e) {
    e.preventDefault();
    const form = $(this).closest('form');
    const nama = $(this).data('nama');

    Swal.fire({
      title: 'Hapus kategori?',
      text: 'Kategori "' + nama + '" akan dihapus permanen.',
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

  <?php if ($this->session->flashdata('error')): ?>
    Swal.fire({
      icon: 'error',
      title: 'Gagal',
      text: <?= json_encode($this->session->flashdata('error')) ?>
    });
  <?php endif; ?>
});
</script>