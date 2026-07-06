# 📋 Sistem Informasi Absensi Uji Kompetensi BPS

Sistem Informasi Absensi berbasis **CodeIgniter 4** yang digunakan untuk membantu proses absensi peserta pada kegiatan **Uji Kompetensi Jabatan Fungsional Statistisi dan Pranata Komputer** di Badan Pusat Statistik (BPS).

## 📖 Deskripsi

Aplikasi ini mempermudah proses pendataan kehadiran peserta secara digital sehingga lebih cepat, akurat, dan mudah dikelola oleh panitia.

## ✨ Fitur

### Admin
- Login Admin
- Dashboard
- Kelola Data User (CRUD)
- Kelola Berita (CRUD)
- Melihat Data Absensi
- Menghapus Data Absensi
- Melihat Detail Absensi
- Export Data Absensi
- Manajemen Profil

### Peserta
- Login
- Melakukan Absensi
- Upload Bukti/Foto (jika tersedia)
- Melihat Riwayat Absensi
- Mengubah Profil

## 🛠️ Teknologi

- PHP 8.x
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 5
- JavaScript
- HTML5
- CSS3

## 📂 Struktur Project

```
app/
├── Controllers/
├── Models/
├── Views/
├── Config/

public/
├── assets/
├── uploads/

writable/

vendor/
```

## ⚙️ Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/absensi-bps.git
```

### 2. Masuk ke Folder Project

```bash
cd absensi-bps
```

### 3. Install Dependency

```bash
composer install
```

### 4. Copy File Environment

```bash
cp env .env
```

atau

```bash
copy env .env
```

### 5. Konfigurasi Database

Buka file `.env`

Ubah konfigurasi berikut:

```ini
database.default.hostname = localhost
database.default.database = nama_database
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

### 6. Import Database

Import file database SQL ke MySQL menggunakan phpMyAdmin atau MySQL Workbench.

### 7. Jalankan Project

```bash
php spark serve
```

Buka browser

```
http://localhost:8080
```

---

## 👤 Hak Akses

### Admin

- Mengelola User
- Mengelola Berita
- Mengelola Data Absensi
- Menghapus Data Absensi
- Melihat Laporan

### Peserta

- Login
- Melakukan Absensi
- Melihat Riwayat Absensi
- Mengubah Profil

---

## 📷 Tampilan

Tambahkan screenshot pada folder berikut:

```
docs/
```

Contoh:

```
docs/login.png
docs/dashboard.png
docs/absensi.png
```

Kemudian tampilkan di README:

```markdown
## Login

![Login](docs/login.png)

## Dashboard

![Dashboard](docs/dashboard.png)
```

---

## 📌 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Apache / XAMPP / Laragon

---

## 🤝 Kontribusi

Kontribusi sangat terbuka. Silakan lakukan:

1. Fork repository
2. Buat branch baru
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

---

## 📄 Lisensi

Project ini dibuat untuk keperluan akademik dan pengembangan sistem informasi di lingkungan Badan Pusat Statistik (BPS).

---

## 👨‍💻 Developer

**Kevin Saputra**

Program Studi Sistem Informasi

Universitas Indraprasta PGRI

Tahun 2026