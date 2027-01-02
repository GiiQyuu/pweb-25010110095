<div class="d-flex justify-content-end mb-3">
  <a href="<?= site_url('kategori') ?>" class="btn btn-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php
      $action = (isset($kategori) && $kategori)
        ? 'kategori/update/' . $kategori->kategori_id
        : 'kategori/simpan';
    ?>
    <?= form_open($action, array('id' => 'formKategori')) ?>
      <div class="mb-3">
        <label for="kategori_name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
        <input
          type="text"
          name="kategori_name"
          id="kategori_name"
          class="form-control"
          value="<?= set_value('kategori_name', isset($kategori) && $kategori ? $kategori->kategori_name : '') ?>"
          placeholder="Contoh: Tenda & Shelter"
          required
          autofocus
        >
        <?= form_error('kategori_name', '<div class="text-danger small mt-1">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label for="kategori_keterangan" class="form-label">Keterangan</label>
        <textarea
          name="kategori_keterangan"
          id="kategori_keterangan"
          class="form-control"
          rows="3"
          placeholder="Deskripsi singkat kategori (opsional)"
        ><?= set_value('kategori_keterangan', isset($kategori) && $kategori ? $kategori->kategori_keterangan : '') ?></textarea>
        <?= form_error('kategori_keterangan', '<div class="text-danger small mt-1">', '</div>') ?>
      </div>

      <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-save me-1"></i> Simpan
      </button>
    <?= form_close() ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  $('#formKategori').validate({
    rules: {
      kategori_name: {
        required: true,
        minlength: 3,
        maxlength: 50
      },
      kategori_keterangan: {
        maxlength: 255
      }
    },
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (element) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>