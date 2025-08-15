# Website Sekolah SMA Negeri 1 Ternate

Website resmi SMA Negeri 1 Ternate yang dibangun menggunakan PHP dengan arsitektur MVC (Model-View-Controller).

## 🚀 Fitur Utama

### 📱 Frontend
- **Homepage** - Informasi umum sekolah, berita terbaru, dan kegiatan
- **Tentang Kami** - Profil sekolah, visi misi, dan fasilitas
- **Berita** - Artikel berita sekolah dengan halaman detail
- **Kegiatan** - Informasi kegiatan sekolah dengan halaman detail
- **Kontak** - Form kontak dengan validasi dan penyimpanan database

### 👨‍💼 Admin Panel
- **Dashboard** - Overview data website
- **Manajemen Kontak** - Melihat dan mengelola pesan dari pengunjung
- **Autentikasi** - Login/logout sistem untuk admin

## 🛠️ Teknologi

- **Backend**: PHP 8+ dengan arsitektur MVC
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Server**: Apache (XAMPP)

## 🏗️ Struktur Project

```
├── app/
│   ├── config/          # Konfigurasi database dan aplikasi
│   ├── controllers/     # Controller MVC
│   ├── core/           # Core classes (App, Controller, Database)
│   ├── models/         # Model MVC
│   ├── views/          # View MVC (templates)
│   └── init.php        # Autoloader dan konfigurasi
├── public/             # Public assets dan entry point
│   ├── css/           # Bootstrap dan custom CSS
│   ├── js/            # JavaScript files
│   ├── img/           # Images dan media
│   └── index.php      # Entry point aplikasi
└── vendor/            # Dependencies
```

## ⚙️ Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/Abburizal/Website-Anyar-Smansa.git
   cd Website-Anyar-Smansa
   ```

2. **Setup Database**
   - Buat database `db_sekolah` di MySQL
   - Import file `db_sekolah.sql`

3. **Konfigurasi**
   - Edit `app/config/config.php` sesuai environment
   - Pastikan XAMPP Apache dan MySQL berjalan

4. **Akses Website**
   - URL: `http://localhost/website-sekolah-mvc/public/`
   - Admin: `http://localhost/website-sekolah-mvc/public/admin/`

## 📊 Database Schema

### Tabel Kontak
- `id` - Primary key
- `nama` - Nama pengirim
- `email` - Email pengirim
- `telepon` - Nomor telepon (optional)
- `subjek` - Subjek pesan
- `pesan` - Isi pesan
- `status` - Status pesan (unread/read/replied)
- `created_at` - Timestamp pembuatan
- `ip_address` - IP address pengirim

## 🔐 Keamanan

- **CSRF Protection** - Token CSRF untuk form submission
- **Input Sanitization** - Validasi dan sanitasi input pengguna
- **SQL Injection Prevention** - Prepared statements
- **XSS Prevention** - HTML escaping
- **Rate Limiting** - Pembatasan submission form

## 📝 Penggunaan

### Form Kontak
1. Pengunjung mengisi form di halaman kontak
2. Validasi dilakukan di client-side dan server-side
3. Data disimpan ke database dengan status 'unread'
4. Admin dapat melihat pesan melalui panel admin

### Admin Panel
1. Login melalui `/admin/`
2. Dashboard menampilkan overview data
3. Kelola pesan kontak dengan status tracking
4. Logout untuk mengakhiri sesi

## 🎨 Desain

- **Responsive Design** - Mobile-friendly layout
- **Bootstrap 5** - Framework CSS modern
- **Custom Styling** - Tema khusus sekolah
- **Interactive Elements** - Hover effects dan transitions
- **Professional UI** - Design yang bersih dan modern

## 👨‍💻 Developer

**Abburizal**
- GitHub: [@Abburizal](https://github.com/Abburizal)
- Repository: [Website-Anyar-Smansa](https://github.com/Abburizal/Website-Anyar-Smansa)

## 📄 License

This project is licensed under the MIT License.

---

© 2025 SMA Negeri 1 Ternate. All rights reserved.
