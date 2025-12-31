# Aplikasi Penjualan Tas - UAS Web 1

Aplikasi web lengkap untuk manajemen penjualan tas dengan backend PHP API dan frontend Bootstrap.

## 🚀 Fitur Utama

### ✅ Backend (PHP API)
- **CRUD Tas**: Tambah, lihat, edit, hapus data tas
- **CRUD Kategori**: Manajemen kategori tas
- **CRUD Penjualan**: Pencatatan transaksi penjualan
- **Autentikasi**: Login/logout dengan session cookies
- **Export Laporan**: PDF dan Excel untuk data penjualan

### ✅ Frontend (Dashboard)
- **Dashboard Statistik**: Total tas, penjualan, pendapatan, stok rendah
- **Tabel Data**: Tampilan data tas dan penjualan
- **Form CRUD**: Interface untuk tambah/edit data
- **Responsive Design**: Menggunakan Bootstrap 5

### ✅ Keamanan
- Session management dengan token
- Cookie-based authentication
- CORS protection
- Input validation

## 📋 Persyaratan Sistem

- **PHP**: 7.4 atau lebih baru
- **MySQL**: 5.7 atau lebih baru
- **Web Server**: Apache/Nginx
- **Browser**: Modern browser dengan JavaScript enabled

## 🛠️ Instalasi & Setup

### 1. Clone/Download Project
```bash
# Project sudah ada di c:/xampp/htdocs/Pertemuan9/
```

### 2. Setup Database
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Buat database baru: `penjualan_tas`
3. Import file: `database_schema.sql`

### 3. Konfigurasi Database
Edit file `../koneksi/connection.php` jika perlu:
```php
$host = 'localhost';
$dbname = 'penjualan_tas';
$username = 'root';  // Ganti jika berbeda
$password = '';      // Ganti jika ada password
```

### 4. Jalankan Aplikasi
1. Start XAMPP (Apache & MySQL)
2. Akses: http://localhost/Pertemuan9/api/

## 📊 Struktur Database

### Tabel Utama
- `data_pendaftar`: Data user (sudah ada)
- `kategori_tas`: Kategori tas
- `tas`: Data produk tas
- `penjualan`: Transaksi penjualan

### Data Sample
Database sudah include data contoh untuk testing.

## 🔗 API Endpoints

### Tas Management
```
GET    /api/tas.php           # Get all tas
GET    /api/tas.php?id=1      # Get tas by ID
POST   /api/tas.php           # Create tas
PUT    /api/tas.php           # Update tas
DELETE /api/tas.php?id=1      # Delete tas
```

### Kategori Management
```
GET    /api/kategori.php      # Get all kategori
POST   /api/kategori.php      # Create kategori
PUT    /api/kategori.php      # Update kategori
DELETE /api/kategori.php?id=1 # Delete kategori
```

### Penjualan Management
```
GET    /api/penjualan.php     # Get all penjualan
POST   /api/penjualan.php     # Create penjualan
PUT    /api/penjualan.php     # Update penjualan
DELETE /api/penjualan.php?id=1 # Delete penjualan
```

### Authentication
```
POST   /api/Login.php         # Login
GET    /api/me.php            # Get user info
POST   /api/logout.php        # Logout
```

### Export
```
GET    /api/export_penjualan.php?type=pdf    # Export PDF
GET    /api/export_penjualan.php?type=excel  # Export Excel
```

## 🎯 Cara Penggunaan

### Login
1. Akses halaman login
2. Masukkan username & password dari tabel `data_pendaftar`
3. Akan redirect ke dashboard

### Manajemen Tas
1. **Lihat Data**: Dashboard menampilkan semua tas
2. **Tambah Tas**: Klik "Tambah Tas" → isi form → simpan
3. **Edit Tas**: Klik tombol Edit → ubah data → update
4. **Hapus Tas**: Klik tombol Delete → konfirmasi

### Manajemen Penjualan
- Data penjualan otomatis tercatat saat transaksi
- Lihat di tabel "Data Penjualan"
- Export laporan PDF/Excel

## 📁 Struktur File

```
Pertemuan9/
├── ../koneksi/
│   └── connection.php          # Database connection
├── database_schema.sql         # Database schema
├── api/
│   ├── index.php               # Redirect to dashboard
│   ├── dashboard.php           # Main dashboard
│   ├── tas.php                 # Tas API
│   ├── kategori.php            # Kategori API
│   ├── penjualan.php           # Penjualan API
│   ├── Login.php               # Login API
│   ├── me.php                  # User info API
│   ├── logout.php              # Logout API
│   ├── create_tas.php          # Form tambah tas
│   ├── edit_tas.php            # Form edit tas
│   ├── export_penjualan.php    # Export API
│   ├── header.php              # HTML header
│   ├── footer.php              # HTML footer
│   └── cors.php                # CORS config
├── api/web/                    # Additional web pages
├── bootstrap-5.3.8-dist/       # Bootstrap framework
└── README.md                   # This file
```

## 🧪 Testing API

### Menggunakan cURL
```bash
# Test get data tas
curl http://localhost/Pertemuan9/api/tas.php

# Test login
curl -X POST http://localhost/Pertemuan9/api/Login.php \
  -H "Content-Type: application/json" \
  -d '{"username":"your_username","password":"your_password"}'

# Test create tas
curl -X POST http://localhost/Pertemuan9/api/tas.php \
  -H "Content-Type: application/json" \
  -d '{
    "nama_tas":"Tas Test",
    "harga":100000,
    "stok":10,
    "kategori_id":1
  }'
```

### Menggunakan Postman
1. Import collection atau test manual
2. Set base URL: http://localhost/Pertemuan9/api/
3. Test endpoints sesuai dokumentasi

## 🚀 Deployment Online

### Hosting Requirements
- PHP hosting dengan MySQL
- Minimal PHP 7.4
- MySQL 5.7+

### Langkah Deployment
1. **Upload Files**: Upload semua file ke hosting
2. **Setup Database**: Buat database di hosting, import schema
3. **Update Config**: Edit `connection.php` dengan kredensial hosting
4. **Test**: Akses URL hosting dan test fungsionalitas

### Hosting Recommendations
- **Hostinger**: Murah, PHP ready
- **Niagahoster**: Indonesia, support baik
- **DigitalOcean**: VPS untuk kontrol penuh

## 🐛 Troubleshooting

### Error: Connection failed
- Pastikan database `penjualan_tas` sudah dibuat
- Cek kredensial di `connection.php`
- Pastikan MySQL service running

### Error: File not found
- Pastikan path file benar
- Cek permission folder

### API Return HTML Error
- Cek PHP error logs
- Pastikan semua file terupload dengan benar

## 📞 Support

Untuk pertanyaan atau masalah:
1. Cek dokumentasi ini
2. Test API menggunakan cURL/Postman
3. Cek PHP error logs
4. Pastikan semua dependencies terinstall

## 📝 Lisensi

Project ini dibuat untuk keperluan UAS Web 1.

---

**Dibuat dengan ❤️ untuk UAS Web Programming**
