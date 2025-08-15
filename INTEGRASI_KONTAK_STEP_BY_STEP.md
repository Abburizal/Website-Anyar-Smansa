# 🚀 PANDUAN LENGKAP INTEGRASI FORM KONTAK KE ADMIN PANEL

## 📝 OVERVIEW
Panduan ini akan memandu Anda untuk:
1. ✅ Setup database tabel kontak
2. ✅ Test form kontak submission  
3. ✅ Verifikasi data muncul di admin panel
4. ✅ End-to-end testing

---

## 🗄️ STEP 1: SETUP DATABASE

### 1.1 Buka phpMyAdmin
- Akses: `http://localhost/phpmyadmin`
- Login dengan credentials MySQL Anda

### 1.2 Pilih Database
- Pilih database yang sama dengan konfigurasi di `app/config/config.php`
- Biasanya: `db_sekolah` atau nama database yang Anda gunakan

### 1.3 Jalankan Script SQL
- Klik tab "SQL" di phpMyAdmin
- Copy-paste isi file `create_kontak_table.sql`
- Klik "Go" untuk menjalankan
- ✅ Tabel `kontak` akan dibuat dengan data contoh

---

## 🧪 STEP 2: TEST FORM KONTAK

### 2.1 Buka Form Kontak
```
URL: http://localhost/website-sekolah-mvc/public/kontak
```

### 2.2 Isi Form dengan Data Test
```
Nama Lengkap: John Doe Test
Email: john.test@example.com  
Subjek: Test Integrasi Form Kontak
Pesan: Ini adalah test untuk memastikan form kontak terintegrasi dengan admin panel. Data ini harus muncul di manajemen kontak admin.
```

### 2.3 Submit Form
- Klik tombol "Kirim Pesan"
- ✅ Harus muncul notifikasi "Pesan berhasil dikirim!"

---

## 👨‍💼 STEP 3: VERIFIKASI DI ADMIN PANEL

### 3.1 Login Admin
```
URL: http://localhost/website-sekolah-mvc/public/admin/login
Kredensial: (gunakan yang sudah di-setup sebelumnya)
```

### 3.2 Akses Manajemen Kontak
```
URL: http://localhost/website-sekolah-mvc/public/admin/kontak
```

### 3.3 Verifikasi Data
- ✅ Data yang baru disubmit harus muncul di bagian atas daftar
- ✅ Status: "unread" (belum dibaca)
- ✅ Waktu: baru saja (beberapa detik/menit yang lalu)

---

## 🔄 STEP 4: TEST COMPLETE WORKFLOW

### 4.1 Test Multiple Submissions
1. Submit 2-3 pesan berbeda dari form kontak
2. Refresh halaman admin kontak
3. ✅ Semua pesan harus muncul berurutan (terbaru di atas)

### 4.2 Test Admin Actions
1. Klik tombol "Lihat" pada salah satu pesan
2. ✅ Detail pesan terbuka di modal/halaman detail
3. Status berubah dari "unread" ke "read"

### 4.3 Test Filtering & Search
1. Di halaman admin kontak, coba filter berdasarkan status
2. Coba search berdasarkan nama atau email
3. ✅ Hasil filter harus sesuai

---

## 🐛 TROUBLESHOOTING

### Jika Form Kontak Error:
```bash
# Cek PHP error log:
tail -f C:\xampp\apache\logs\error.log

# Atau cek di browser Console (F12) untuk error JavaScript
```

### Jika Data Tidak Muncul di Admin:
1. **Cek Database**: Buka phpMyAdmin, cek tabel `kontak`
2. **Cek Log**: Lihat error log untuk pesan debug
3. **Refresh**: Refresh halaman admin kontak

### Jika Database Error:
```sql
-- Cek apakah tabel ada:
SHOW TABLES LIKE 'kontak';

-- Cek struktur tabel:
DESCRIBE kontak;

-- Cek data:
SELECT * FROM kontak ORDER BY created_at DESC;
```

---

## ✅ CHECKLIST VERIFIKASI

- [ ] Database tabel `kontak` sudah dibuat
- [ ] Form kontak bisa disubmit tanpa error
- [ ] Notifikasi sukses muncul setelah submit
- [ ] Data baru muncul di admin panel
- [ ] Data terurut dengan terbaru di atas
- [ ] Status "unread" untuk pesan baru
- [ ] Detail pesan bisa dibuka di admin
- [ ] Filter dan search berfungsi

---

## 🎯 EXPECTED RESULTS

### Form Kontak (Gambar 1):
- ✅ Form validation bekerja
- ✅ Submit berhasil dengan notifikasi
- ✅ Data tersimpan ke database

### Admin Panel (Gambar 2):
- ✅ Daftar kontak menampilkan data real dari database
- ✅ Counter "total pesan" update otomatis
- ✅ Status dan timestamp akurat
- ✅ Semua fitur CRUD berfungsi

---

## 🔗 QUICK LINKS

| Fungsi | URL |
|--------|-----|
| Form Kontak | `http://localhost/website-sekolah-mvc/kontak` |
| Admin Login | `http://localhost/website-sekolah-mvc/admin/login` |
| Admin Kontak | `http://localhost/website-sekolah-mvc/admin/kontak` |
| phpMyAdmin | `http://localhost/phpmyadmin` |
| Debug Form | `http://localhost/website-sekolah-mvc/debug_form.html` |

---

## 🆘 BANTUAN

Jika mengalami masalah:
1. Jalankan debug form terlebih dahulu
2. Cek browser developer tools (F12)
3. Periksa PHP error logs
4. Pastikan XAMPP Apache & MySQL running
5. Verifikasi konfigurasi database di `config.php`

**Integrasi ini sudah didesain robust dengan fallback mechanisms, jadi seharusnya berfungsi dengan baik setelah setup database selesai.**
