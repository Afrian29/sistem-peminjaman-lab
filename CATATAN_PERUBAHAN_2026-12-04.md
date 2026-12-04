# Daftar Perubahan Kode (4 Desember 2026)

Berikut daftar lengkap seluruh file yang dibuat atau diubah hari ini beserta ringkasan perubahan di masing-masing file.

---

## 1. Konfigurasi (`config/`)
- **`config/akademik.php`** *(File Baru)*
  - Menyimpan daftar terpusat `kelas` (`SI-A` s.d. `PTI-B`) dan `angkatan` (`2022`–`2026`) agar seragam di form Register, Edit Akun Admin, Edit Akun Mahasiswa, dan Jadwal Tetap Aslab.
- **`config/app.php`** *(Diubah)*
  - Mengubah `'timezone'` dari `'UTC'` menjadi `'Asia/Makassar'` (WITA / UTC+8, sesuai waktu Gorontalo) agar pencocokan hari dan jam berjalan sesuai waktu lokal.

---

## 2. Database & Seeder (`database/`)
- **`database/migrations/2026_12_03_223651_add_selesai_and_dibatalkan_status_to_peminjamans_table.php`** *(File Baru)*
  - Menambahkan enum status `'selesai'` dan `'dibatalkan'` pada kolom `status` di tabel `peminjamans`.
- **`database/migrations/2026_12_03_223652_add_angkatan_to_users_table.php`** *(File Baru)*
  - Menambahkan kolom `angkatan` (`nullable`) setelah `kelas_jurusan` pada tabel `users`.
- **`database/migrations/2026_11_13_101304_create_peminjamans_table.php`** *(Diubah)*
  - Menambahkan `'selesai'` dan `'dibatalkan'` pada definisi enum `status`.
- **`database/seeders/UserSeeder.php`** *(Diubah)*
  - Menyeragamkan data seeder (`kelas_jurusan = 'SI-A'` dan `angkatan = '2024'`).

---

## 3. Model (`app/Models/`)
- **`app/Models/User.php`** *(Diubah)*
  - Menambahkan `'angkatan'` ke dalam array `$fillable`.

---

## 4. Route (`routes/`)
- **`routes/web.php`** *(Diubah)*
  - Menambahkan route mahasiswa:
    - `POST /mahasiswa/jadwal-tetap/{jadwal}/konfirmasi` (`mahasiswa.jadwal.konfirmasi`)
    - `POST /mahasiswa/jadwal-tetap/{jadwal}/batalkan` (`mahasiswa.jadwal.batalkan`)
    - `POST /mahasiswa/peminjaman/{peminjaman}/batalkan` (`mahasiswa.peminjaman.batalkan`)
    - `POST /mahasiswa/peminjaman/{peminjaman}/ambil-kunci` (`mahasiswa.peminjaman.ambil-kunci`)
    - `POST /mahasiswa/peminjaman/{peminjaman}/kembalikan-kunci` (`mahasiswa.peminjaman.kembalikan-kunci`)
    - `PUT /mahasiswa/akun/profil` (`mahasiswa.akun.profil`)
    - `PUT /mahasiswa/akun/password` (`mahasiswa.akun.password`)

---

## 5. Controller (`app/Http/Controllers/`)
- **`app/Http/Controllers/MahasiswaController.php`** *(Diubah)*
  - Mengelompokkan method berdasarkan halaman menggunakan komentar `//`.
  - **`beranda()`**: mendeteksi hari ini (`hariIni()`), mengambil jadwal tetap kelas & angkatan mahasiswa yang masih bisa dikonfirmasi, melacak status lab terjadwal (`$labTerjadwal`), dan memuat relasi `logKunci` pada `$peminjamanAktif`.
  - **`konfirmasiJadwal()` & `batalkanJadwal()`**: langsung menyetujui jadwal tetap tanpa persetujuan admin (`status = 'disetujui'`) atau membatalkannya (`status = 'dibatalkan'`), disertai validasi kepemilikan jadwal (`pastikanJadwalMilikMahasiswa()`).
  - **`batalkanPeminjaman()`**: mengubah status peminjaman aktif (`pending`/`disetujui`) menjadi `dibatalkan`.
  - **`ambilKunci()` & `kembalikanKunci()`**: mencatat pengambilan kunci (`sedang_dipinjam`, `waktu_diambil`) dan pengembalian kunci (`sudah_dikembalikan`, `waktu_dikembalikan`, `catatan_kondisi`) ke `log_kuncis`, serta mengubah status peminjaman menjadi `selesai`.
  - **`riwayat()`**: mengambil data peminjaman berstatus `selesai`, `ditolak`, dan `dibatalkan`.
  - **`akun()`, `updateProfil()`, `updatePassword()`**: menampilkan & memperbarui profil (`kelas_jurusan`, `angkatan`, dll.) serta password mahasiswa.
- **`app/Http/Controllers/RegisterController.php`** *(Diubah)*
  - Menambahkan validasi `Rule::in(config('akademik.kelas'))` untuk `kelas_jurusan` dan `Rule::in(config('akademik.angkatan'))` untuk `angkatan`.
- **`app/Http/Controllers/AdminController.php`** *(Diubah)*
  - Memperbarui validasi `update()` untuk `kelas_jurusan` dan `angkatan` menggunakan `Rule::in(config('akademik.*'))`.
- **`app/Http/Controllers/JadwalTetapController.php`** *(Diubah)*
  - Memperbarui validasi `store()` dan `update()` untuk `kelas_prodi` dan `angkatan` menggunakan `Rule::in(config('akademik.*'))`.

---

## 6. Views (`resources/views/`)
- **`resources/views/mahasiswa/beranda.blade.php`** *(Diubah)*
  - Menambahkan alert flash `session('success')` & `session('error')`.
  - Menghubungkan tombol **Batalkan** di card *Status Peminjaman* ke route pembatalan.
  - Mengubah tombol aksi pada card *Status Peminjaman* menjadi **Ambil Kunci** (memicu modal `#ambilKunciModal`) atau **Kembalikan Kunci** (memicu modal `#kembalikanKunciModal`) jika kunci sudah diambil.
  - Menampilkan daftar *Jadwal tetap kelas Anda hari ini* beserta tombol **Konfirmasi Jadwal** dan **Batalkan**.
  - Menampilkan status dinamis lab (*Tersedia*, *Terjadwal*, atau *Maintenance*) pada card *Lab tersedia hari ini*.
  - Menambahkan modal `#ambilKunciModal` dan `#kembalikanKunciModal`.
- **`resources/views/mahasiswa/riwayat.blade.php`** *(Diubah)*
  - Membuat tampilan tabel riwayat peminjaman (`table-bordered text-center align-middle`) berisi kolom `No`, `Lab`, `Mata Kuliah`, `Waktu`, dan `Status` (`Selesai`, `Ditolak`, `Dibatalkan`).
- **`resources/views/mahasiswa/akun.blade.php`** *(Diubah)*
  - Membuat halaman *Edit Informasi Akun* berisi form *Informasi akun* (`NIM`, `Nama lengkap`, `Kelas / Prodi`, `Angkatan`, `Email`, `Nomor WhatsApp`) dan form *Ubah password* dengan toggle ikon mata tanpa kotak border, serta kotak info peringatan KTM.
- **`resources/views/auth/register.blade.php`** *(Diubah)*
  - Mengubah input `kelas_jurusan` dan menambah input `angkatan` menjadi `<select>` dari `config('akademik.*')`.
- **`resources/views/admin/edit-akun.blade.php`** *(Diubah)*
  - Mengubah input `kelas_jurusan` dan menambah input `angkatan` menjadi `<select>` dari `config('akademik.*')`.
- **`resources/views/aslab/jadwal-tetap.blade.php`** *(Diubah)*
  - Mengubah input `kelas_prodi` dan `angkatan` pada modal Tambah dan Edit menjadi `<select>` dari `config('akademik.*')`.


