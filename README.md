# Website Penjualan Desain Grafis

Website untuk penjualan jasa desain grafis dengan PHP, MySQL, dan Bootstrap 5.

## Fitur

- ✅ Sistem Login/Register (Admin & User)
- ✅ Dashboard Admin & User
- ✅ Custom Order System
- ✅ Portfolio Management
- ✅ Category Management
- ✅ File Upload untuk Order
- ✅ Responsive Design dengan Bootstrap 5

## Instalasi

### 1. Database Setup

1. Buka phpMyAdmin atau MySQL client
2. Import file `database.sql` untuk membuat database dan tabel
3. Atau jalankan SQL file melalui command line:
   ```sql
   mysql -u root -p < database.sql
   ```

### 2. Konfigurasi Database

Edit file `config/database.php` dan sesuaikan dengan konfigurasi database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'desain_grafis_db');
```

### 3. Web Server Setup

**Untuk Laragon:**
- Pastikan folder `desain` ada di `C:\laragon\www\desain`
- Akses melalui: `http://localhost/desain` atau buat virtual host

**Untuk XAMPP:**
- Copy folder ke `C:\xampp\htdocs\desain`
- Akses melalui: `http://localhost/desain`

### 4. Folder Permissions

Pastikan folder `uploads` memiliki permission write:
```bash
chmod 755 uploads
chmod 755 uploads/orders
```

## Default Login

**Admin:**
- Username: `admin`
- Password: `password`

**User:**
- Username: `user`
- Password: `password`

## Struktur Folder

```
desain/
├── admin/              # Halaman admin
├── assets/            # CSS, JS, Images
│   ├── css/
│   └── js/
├── config/            # Konfigurasi
│   ├── config.php     # Base URL config
│   ├── database.php   # Database config
│   └── session.php    # Session management
├── includes/          # Header & Footer
├── uploads/           # File uploads
│   └── orders/        # Order files
├── user/              # Halaman user
├── custom-order.php   # Halaman custom order
├── index.php          # Halaman beranda
├── login.php          # Halaman login
├── register.php       # Halaman register
├── portfolio.php      # Halaman portfolio
└── database.sql       # Database schema
```

## Teknologi

- PHP 7.4+
- MySQL 5.7+
- Bootstrap 5.3
- Bootstrap Icons
- Vanilla JavaScript

## Catatan

- Pastikan PHP extension `mysqli` dan `gd` sudah aktif
- Untuk production, ubah password default dan gunakan password yang kuat
- Sesuaikan `config/config.php` untuk base URL jika menggunakan virtual host

## License

Free to use for personal and commercial projects.


