# 📦 Perancangan dan Implementasi Aplikasi CRUD Berbasis Web Menggunakan Framework Laravel

Aplikasi CRUD (Create, Read, Update, Delete) sederhana berbasis web menggunakan **Laravel 10** dengan tema **Manajemen Produk**. Dibuat untuk kebutuhan tugas / pembelajaran.

## ✨ Fitur
- ✅ **Create** – Tambah data produk
- ✅ **Read** – Lihat daftar & detail produk (dengan pagination)
- ✅ **Update** – Edit data produk
- ✅ **Delete** – Hapus data produk
- ✅ **Search** – Cari produk berdasarkan nama / kode
- ✅ Validasi form
- ✅ Notifikasi sukses
- ✅ UI modern dengan Bootstrap 5
- ✅ Database SQLite (tanpa perlu install MySQL/XAMPP)

## 🛠️ Persyaratan Sistem
- **PHP** >= 8.1
- **Composer** (https://getcomposer.org)
- Ekstensi PHP: `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`

## 🚀 Cara Instalasi & Menjalankan

### 1️⃣ Install Dependency
```bash
cd crud-laravel
composer install
```

### 2️⃣ Generate App Key
```bash
php artisan key:generate
```

### 3️⃣ Buat File Database SQLite
```bash
# Windows PowerShell
New-Item -ItemType File -Force -Path database\database.sqlite
```

### 4️⃣ Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```

### 5️⃣ Jalankan Server
```bash
php artisan serve
```

### 6️⃣ Buka di Browser
```
http://127.0.0.1:8000
```

## 📁 Struktur Project
```
crud-laravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── Controller.php
│   │   └── ProdukController.php
│   └── Models/
│       └── Produk.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_produks_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── produk/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── welcome.blade.php
├── routes/web.php
├── public/index.php
└── .env
```

## 📊 Struktur Tabel `produks`
| Field        | Tipe           | Keterangan            |
|--------------|----------------|------------------------|
| id           | bigint         | Primary key, auto      |
| kode_produk  | varchar (unique) | Kode unik produk     |
| nama_produk  | varchar        | Nama produk            |
| kategori     | varchar        | Kategori produk        |
| harga        | integer        | Harga (Rp)             |
| stok         | integer        | Jumlah stok            |
| deskripsi    | text (nullable)| Deskripsi produk       |
| created_at   | timestamp      | Tanggal dibuat         |
| updated_at   | timestamp      | Tanggal diperbarui     |

## 🌐 Route yang Tersedia
| Method | URI                  | Aksi                       |
|--------|----------------------|----------------------------|
| GET    | /                    | Redirect ke daftar produk  |
| GET    | /produk              | Menampilkan daftar produk  |
| GET    | /produk/create       | Form tambah produk         |
| POST   | /produk              | Simpan produk baru         |
| GET    | /produk/{id}         | Lihat detail produk        |
| GET    | /produk/{id}/edit    | Form edit produk           |
| PUT    | /produk/{id}         | Update produk              |
| DELETE | /produk/{id}         | Hapus produk               |

## 👨‍💻 Dibuat Oleh
Perancangan dan Implementasi Aplikasi CRUD Berbasis Web Menggunakan Framework Laravel.
