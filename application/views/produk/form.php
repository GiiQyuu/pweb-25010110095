<div class="d-flex justify-content-end mb-3">
  <a href="<?= site_url('produk') ?>" class="btn btn-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php
      $is_edit = isset($produk) && $produk;
      $action  = $is_edit ? 'produk/update/' . $produk->produk_id : 'produk/simpan';
    ?>
    <?= form_open_multipart($action, array('id' => 'formProduk')) ?>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label for="produk_kode" class="form-label">Kode Produk <span class="text-danger">*</span></label>
          <input type="text" name="produk_kode" id="produk_kode" class="form-control" maxlength="10"
            value="<?= set_value('produk_kode', $is_edit ? $produk->produk_kode : '') ?>" placeholder="Contoh: TND01">
          <?= form_error('produk_kode', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>

        <div class="col-md-8 mb-3">
          <label for="produk_name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
          <input type="text" name="produk_name" id="produk_name" class="form-control"
            value="<?= set_value('produk_name', $is_edit ? $produk->produk_name : '') ?>" placeholder="Contoh: Tenda Dome 4 Orang">
          <?= form_error('produk_name', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4 mb-3">
          <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
          <select name="kategori_id" id="kategori_id" class="form-select select2">
            <option value="">-- Pilih Kategori --</option>
            <?php $sel_kat = set_value('kategori_id', $is_edit ? $produk->kategori_id : ''); ?>
            <?php foreach ($kategori as $k): ?>
              <option value="<?= $k->kategori_id ?>" <?= ($sel_kat == $k->kategori_id) ? 'selected' : '' ?>>
                <?= html_escape($k->kategori_name) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= form_error('kategori_id', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>

        <div class="col-md-4 mb-3">
          <label for="produk_harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
          <input type="number" name="produk_harga" id="produk_harga" class="form-control"
            value="<?= set_value('produk_harga', $is_edit ? $produk->produk_harga : '') ?>" placeholder="75000">
          <?= form_error('produk_harga', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>

        <div class="col-md-4 mb-3">
          <label for="produk_stok" class="form-label">Stok <span class="text-danger">*</span></label>
          <input type="number" name="produk_stok" id="produk_stok" class="form-control"
            value="<?= set_value('produk_stok', $is_edit ? $produk->produk_stok : '0') ?>">
          <?= form_error('produk_stok', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label d-block">Kondisi <span class="text-danger">*</span></label>
          <?php $sel_kondisi = set_value('produk_kondisi', $is_edit ? $produk->produk_kondisi : 'baru'); ?>
          <div class="btn-group" role="group">
            <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_baru" value="baru" <?= ($sel_kondisi === 'baru') ? 'checked' : '' ?>>
            <label class="btn btn-outline-primary" for="kondisi_baru">Baru</label>

            <input type="radio" class="btn-check" name="produk_kondisi" id="kondisi_bekas" value="bekas" <?= ($sel_kondisi === 'bekas') ? 'checked' : '' ?>>
            <label class="btn btn-outline-primary" for="kondisi_bekas">Bekas</label>
          </div>
          <?= form_error('produk_kondisi', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label d-block">Status</label>
          <?php $sel_status = set_value('produk_status', $is_edit ? $produk->produk_status : '1'); ?>
          <input type="hidden" name="produk_status" value="0">
          <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" role="switch" id="produk_status" name="produk_status" value="1" <?= ($sel_status == 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="produk_status">Dijual</label>
          </div>
          <?= form_error('produk_status', '<div class="text-danger small mt-1">', '</div>') ?>
        </div>
      </div>

      <div class="mb-3">
        <label for="produk_deskripsi" class="form-label">Deskripsi</label>
        <textarea name="produk_deskripsi" id="produk_deskripsi" class="form-control"><?= set_value('produk_deskripsi', $is_edit ? $produk->produk_deskripsi : '') ?></textarea>
        <?= form_error('produk_deskripsi', '<div class="text-danger small mt-1">', '</div>') ?>
      </div>

      <div class="mb-3">
        <label for="produk_gambar" class="form-label">Gambar Produk (JPG/PNG, Maks 2 MB, Potong 1:1)</label>
        <input type="file" name="produk_gambar" id="produk_gambar" class="form-control" accept=".jpg,.jpeg,.png">
        <?php if (!empty($upload_error)): ?>
          <div class="text-danger small mt-1"><?= $upload_error ?></div>
        <?php endif; ?>

        <div class="mt-2">
          <img id="previewGambar" src="<?= $is_edit ? gambar_url($produk->produk_gambar) : base_url('assets/img/default.png') ?>" alt="Preview" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-save me-1"></i> Simpan
      </button>
    <?= form_close() ?>
  </div>
</div>

<!-- Modal Cropper 1:1 -->
<div class="modal fade" id="modalCropper" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Potong Gambar (1:1)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <div style="max-height: 400px; overflow: hidden;">
          <img id="imageToCrop" src="" style="max-width: 100%;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary btn-sm" id="btnCrop">Potong & Gunakan</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  $('.select2').select2({ width: '100%' });

  $('#produk_deskripsi').summernote({
    height: 180,
    placeholder: 'Tulis deskripsi produk...'
  });

  // Custom rule alphaNumeric untuk jQuery Validation
  $.validator.addMethod('alphaNumeric', function (value, element) {
    return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
  }, 'Hanya boleh huruf dan angka tanpa spasi.');

  $('#formProduk').validate({
    ignore: ':hidden:not(#produk_deskripsi)',
    rules: {
      produk_kode: { required: true, alphaNumeric: true, maxlength: 10 },
      produk_name: { required: true, minlength: 3, maxlength: 100 },
      kategori_id: { required: true },
      produk_harga: { required: true, digits: true, min: 1 },
      produk_stok: { required: true, digits: true, min: 0 },
      produk_kondisi: { required: true },
      produk_deskripsi: { maxlength: 5000 }
    },
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (element) { $(element).addClass('is-invalid'); },
    unhighlight: function (element) { $(element).removeClass('is-invalid'); }
  });

  // Cropper 1:1 di Modal
  let cropper = null;
  const inputFile = document.getElementById('produk_gambar');
  const imageToCrop = document.getElementById('imageToCrop');
  const preview = document.getElementById('previewGambar');
  const modalEl = document.getElementById('modalCropper');
  const modal = new bootstrap.Modal(modalEl);

  inputFile.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
      imageToCrop.src = ev.target.result;
      modal.show();
    };
    reader.readAsDataURL(file);
  });

  modalEl.addEventListener('shown.bs.modal', function () {
    cropper = new Cropper(imageToCrop, {
      aspectRatio: 1,
      viewMode: 1
    });
  });

  modalEl.addEventListener('hidden.bs.modal', function () {
    if (cropper) {
      cropper.destroy();
      cropper = null;
    }
  });

  document.getElementById('btnCrop').addEventListener('click', function () {
    if (!cropper) return;
    cropper.getCroppedCanvas({ width: 600, height: 600 }).toBlob(function (blob) {
      const croppedFile = new File([blob], 'produk.jpg', { type: 'image/jpeg' });
      const dataTransfer = new DataTransfer();
      dataTransfer.items.add(croppedFile);
      inputFile.files = dataTransfer.files;
      preview.src = URL.createObjectURL(blob);
      modal.hide();
    }, 'image/jpeg', 0.9);
  });
});
</script>