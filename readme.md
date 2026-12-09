# SIPERPUS — Sistem Informasi Perpustakaan Digital

**SIPERPUS** adalah aplikasi sistem informasi perpustakaan berbasis web yang dikembangkan untuk mendukung proses administrasi, sirkulasi peminjaman dan pengembalian buku, pengelolaan data anggota siswa, serta pemantauan stok dan keterlambatan secara digital pada **Perpustakaan SMA Negeri 1 Lemong**.

Aplikasi ini dikembangkan sebagai proyek **Ujian Akhir Semester (UAS)** mata kuliah **Administrasi Digital**, Program Studi S-1 Pendidikan Teknologi Informasi, Fakultas Keguruan dan Ilmu Pengetahuan Alam (FKIP), Universitas Lampung.

---

## Tautan Penting

- **Live Demo Aplikasi:** `https://siperpuss.free.nf/`
- **Repositori GitHub:** https://www.google.com/search?q=https://github.com/RahmaNovita15/Login-Sistem-Informasi-Perpustakaan-Sekolah

---

## Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP (Native PHP + `mysqli`), JavaScript
- **Markup & Styling:** HTML5, CSS3
- **Framework & Ikon UI:** [Bootstrap 5.3.3](https://getbootstrap.com/), [Bootstrap Icons 1.11.3](https://icons.getbootstrap.com/)
- **Tipografi:** [Google Fonts — Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)
- **Basis Data:** MySQL / MariaDB

---

## Fitur Utama

Aplikasi memiliki dua hak akses pengguna dengan alur dan menu masing-masing:

### 1. Peran Petugas Perpustakaan
- **Autentikasi & Registrasi Petugas:** Login petugas (`login_petugas.php`), pendaftaran akun petugas baru (`daftar_petugas.php`), dan reset kata sandi (`lupa_sandi.php`).
- **Dashboard Petugas (`dashboard.php`):** Ringkasan statistik harian (total judul buku, buku sedang dipinjam, terlambat, kembali hari ini) dan daftar peminjaman aktif yang belum dikembalikan.
- **Manajemen Data Buku — CRUD (`buku.php`, `buku_form.php`):** Tambah, cari, ubah, hapus data buku beserta upload cover (JPG/PNG/WEBP, maks. 2 MB), lokasi rak, ISBN, kategori, dan stok.
- **Manajemen Data Siswa — CRUD (`siswa.php`, `siswa_form.php`):** Tambah, cari, ubah, hapus akun anggota siswa beserta foto profil dan pengaturan status keaktifan/sanksi.
- **Sirkulasi Peminjaman & Pengembalian (`pinjam.php`, `kembali.php`):** Pencatatan transaksi peminjaman berdurasi 7 hari kalender dengan validasi status sanksi, ketersediaan stok, serta pembaruan stok otomatis saat buku dipinjam maupun dikembalikan.
- **Riwayat Transaksi (`riwayat.php`):** Daftar seluruh transaksi peminjaman dan pengembalian lengkap dengan filter status (*Semua, Sedang Dipinjam, Terlambat, Sudah Dikembalikan*).
- **Notifikasi & Pengingat WhatsApp (`notifikasi.php`):** Pemantauan buku yang mendekati/melewati jatuh tempo beserta tombol kirim pesan pengingat langsung via WhatsApp, serta peringatan stok buku habis.
- **Profil Saya (`profil.php`):** Pengaturan biodata, foto profil, dan ubah kata sandi akun.

### 2. Peran Siswa
- **Autentikasi Siswa (`login_siswa.php`):** Masuk menggunakan NIS dan kata sandi, dilengkapi fitur lupa kata sandi.
- **Beranda Siswa (`beranda.php`):** Kolom pencarian cepat ke katalog, ringkasan jumlah pinjaman aktif dan keterlambatan, daftar buku populer, serta pengingat tenggat pengembalian.
- **Katalog Buku (`katalog.php`):** Pencarian buku berdasarkan judul, pengarang, kode buku, ISBN, atau kategori, filter ketersediaan stok, serta modal detail buku (sinopsis dan lokasi rak).
- **Peminjaman Saya (`pinjaman.php`):** Daftar buku yang sedang dipinjam beserta status jatuh tempo dan riwayat peminjaman siswa.
- **Notifikasi (`notifikasi.php`) & Profil Saya (`profil.php`):** Pemantauan pengingat pengembalian buku dan pengelolaan data profil siswa.

---

## Struktur Basis Data

Basis data (`database.sql`) terdiri atas 3 tabel utama:
1. `user` — Menyimpan data akun `petugas` dan `siswa` (username/NIS, password, nama, role, kelas, no_hp, alamat, foto, status sanksi).
2. `buku` — Menyimpan data koleksi buku (kode_buku, isbn, judul, pengarang, penerbit, tahun, kategori, rak, stok, ringkasan, cover).
3. `peminjaman` — Menyimpan transaksi sirkulasi (kode_transaksi, id_siswa, id_buku, tgl_pinjam, tgl_jatuh_tempo, tgl_kembali, status).

---

## Petunjuk Instalasi & Penggunaan (Lokal)

1. **Clone repositori atau ekstrak source code:**
   ```bash
   git clone https://github.com/RahmaNovita15/Login-Sistem-Informasi-Perpustakaan-Sekolah.git
   ```
   Letakkan folder proyek ke dalam direktori web server lokal (misalnya `C:\xampp\htdocs\siperpus`).

2. **Jalankan Apache dan MySQL** melalui XAMPP / Laragon / MAMP.

3. **Import Basis Data:**
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru bernama `siperpus` (atau langsung import file `database.sql` yang sudah menyertakan `CREATE DATABASE IF NOT EXISTS siperpus`).
   - Pilih tab **Import**, lalu unggah file `database.sql`.

4. **Sesuaikan Koneksi Database (`koneksi.php`):**
   Pastikan kredensial pada `koneksi.php` sesuai dengan server lokal atau hosting Anda:
   ```php
   $koneksi = mysqli_connect("localhost", "root", "", "siperpus");
   ```
   > **Catatan Keamanan:** Jangan mengunggah password database hosting produksi atau kode rahasia sensitif ke repositori publik. Pastikan folder `uploads/` memiliki izin tulis (*write permission*) agar fitur unggah foto profil dan cover buku berjalan dengan baik.

5. **Akses Aplikasi:**
   Buka browser dan kunjungi `http://localhost/siperpus/`.

### Akun Demo (Bawaan `database.sql`)
- **Petugas:** Username `admin` | Kata sandi `admin`
- **Siswa:** NIS `2513025045` | Kata sandi `123`

---

## Dokumentasi / Tangkapan Layar Aplikasi

| Halaman | Pratinjau |
| :--- | :--- |
| Halaman Login | `![Halaman Login](screenshots/login.png)` |
| Dashboard Petugas | `![Dashboard Petugas](screenshots/dashboard-petugas.png)` |
| Kelola Data Buku & Siswa | `![Data Buku](screenshots/data-buku.png)` |
| Transaksi Peminjaman & Pengembalian | `![Transaksi](screenshots/transaksi.png)` |
| Beranda & Katalog Siswa | `![Beranda Siswa](screenshots/beranda-siswa.png)` |

---

## Sumber Pustaka & Referensi

- Bootstrap 5 Framework — https://getbootstrap.com/
- Bootstrap Icons — https://icons.getbootstrap.com/
- Google Fonts (Plus Jakarta Sans) — https://fonts.google.com/
