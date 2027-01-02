# Tugas 4 Pemrograman Web: Rental Alat Camping

- Nama  : Baginda Ahmadianta
- NIM   : 25010110095
- Kelas : Ilkom B
- Toko  : Rental Alat Camping "Benteng Outdoor"

## Cara Menjalankan
1. Clone repo ini ke folder `htdocs` XAMPP:
   git clone [https://github.com/giiqyuu/pweb-25010110095.git]
2. Buat database `pweb_tugas` di phpMyAdmin, lalu impor file `database/pweb_tugas.sql`.
3. Pastikan Apache dan MySQL di XAMPP sudah berjalan.
4. Buka di browser: http://localhost/pweb-25010110095/
5. Login menggunakan akun admin: `admin@pweb.test` / `admin123`

## Struktur Tabel

Relasi antar tabel: **Satu kategori memiliki banyak produk (`kategori 1 : N produk`)**, dihubungkan melalui foreign key `kategori_id` pada tabel `produk`.

### 1. Tabel `kategori`
| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `kategori_id` | INT (PK, Auto Increment) | ID unik kategori |
| `kategori_name` | VARCHAR(50) | Nama kategori (unik) |
| `kategori_keterangan` | VARCHAR(255) | Deskripsi singkat kategori (opsional) |

### 2. Tabel `produk`
| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `produk_id` | INT (PK, Auto Increment) | ID unik produk |
| `kategori_id` | INT (FK) | Relasi ke `kategori.kategori_id` |
| `produk_kode` | VARCHAR(10) | Kode unik produk (alfanumerik) |
| `produk_name` | VARCHAR(100) | Nama produk |
| `produk_harga` | INT | Harga produk/sewa (Rp) |
| `produk_stok` | INT | Jumlah stok tersedia |
| `produk_kondisi` | ENUM('baru','bekas') | Kondisi barang |
| `produk_deskripsi` | TEXT | Deskripsi berformat HTML (Summernote) |
| `produk_status` | TINYINT(1) | Status tampil (`1` = Dijual, `0` = Tidak dijual) |
| `produk_gambar` | VARCHAR(255) | Nama file gambar (tersimpan di `assets/img/produk/`) |

## Tangkapan Layar

### 1. Halaman Login
![Login](docs/1-login.png)

### 2. Daftar Kategori
![Daftar Kategori](docs/2-kategori.png)

### 3. Daftar Produk
![Daftar Produk](docs/3-produk.png)

### 4. Form Produk (Select2 & Summernote)
![Form Produk](docs/4-form-produk.png)

### 5. Detail Produk
![Detail Produk](docs/5-detail-produk.png)

### 6. Konfirmasi Hapus (SweetAlert2)
![Konfirmasi Hapus](docs/6-konfirmasi-hapus.png)

## Tabel Uji Fungsi

| No | Skenario | Langkah | Hasil yang Diharapkan | Hasil |
|----|----------|---------|-----------------------|-------|
| 1 | Login, password salah | Masukkan email benar dan password salah di halaman login | Muncul pesan error "Email atau password salah." dan tetap di halaman login | Sesuai |
| 2 | Login, akun benar | Masukkan email dan password admin yang valid | Berhasil masuk dan diarahkan ke halaman admin | Sesuai |
| 3 | Tambah kategori, nama kembar | Isi nama kategori yang sudah ada lalu klik Simpan | Ditolak validasi server (`is_unique`) | Sesuai |
| 4 | Tambah kategori berhasil | Isi nama baru (min 3 karakter) dan keterangan lalu Simpan | Kategori tersimpan dan muncul di tabel DataTables | Sesuai |
| 5 | Hapus kategori yang masih punya produk | Klik tombol Hapus pada kategori dengan Jumlah Produk > 0 | Penghapusan dibatalkan, muncul error SweetAlert2 | Sesuai |
| 6 | Akses URL hapus langsung (GET) | Buka `/kategori/delete/1` atau `/produk/hapus/1` di address bar | Server menampilkan halaman **404 Not Found** | Sesuai |
| 7 | Tambah produk, kode kembar | Isi `produk_kode` yang sudah dipakai produk lain lalu Simpan | Ditolak validasi server (`is_unique`) | Sesuai |
| 8 | Upload file bukan gambar (PDF) | Pilih file `.pdf` pada input gambar produk lalu Simpan | Upload ditolak dan pesan error tampil di bawah form | Sesuai |
| 9 | Tambah produk lengkap + gambar | Isi semua field, deskripsi Summernote, potong gambar 1:1 di Cropper, lalu Simpan | Produk tersimpan, gambar muncul di tabel, format harga `Rp ...`, dan Jumlah Produk di Kategori bertambah | Sesuai |
| 10 | Detail produk dengan ID tidak ada | Buka `/produk/detail/99999` di address bar | Server menampilkan halaman **404 Not Found** | Sesuai |
| 11 | Ubah produk tanpa ganti gambar | Edit nama/harga produk lalu Simpan tanpa memilih file baru | Data terbarui dan gambar lama tetap dipakai | Sesuai |
| 12 | Hapus produk via POST + SweetAlert2 | Klik tombol Hapus pada produk lalu konfirmasi "Ya, hapus!" | Produk terhapus dari database dan file gambar ikut terhapus dari folder `assets/img/produk/` | Sesuai |