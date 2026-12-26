# 📖 Panduan Pengguna - Laundry Del

**Sistem Manajemen Laundry Asrama IT Del**

Panduan lengkap untuk menggunakan aplikasi Laundry Del, baik untuk Mahasiswa maupun Admin.

---

## 📑 Daftar Isi

- [Untuk Mahasiswa](#-panduan-untuk-mahasiswa)
  - [Cara Login](#1-cara-login)
  - [Membuat Order Baru](#2-membuat-order-laundry-baru)
  - [Melihat Status Laundry](#3-melihat-status-laundry)
  - [Mengelola Profil](#4-mengelola-profil)
  - [Melihat Riwayat](#5-melihat-riwayat-order)
- [Untuk Admin](#-panduan-untuk-admin)
  - [Dashboard Admin](#1-mengakses-dashboard-admin)
  - [Mengelola Order](#2-mengelola-semua-order)
  - [Update Status](#3-mengupdate-status-order)
  - [Bulk Actions](#4-bulk-actions-operasi-massal)
  - [Export Data](#5-export-data-ke-csv)
  - [Analytics](#6-melihat-statistik-dan-analytics)

---

## 👨‍🎓 Panduan untuk Mahasiswa

### 1. Cara Login

#### Langkah-langkah:

1. **Buka website** Laundry Del di browser
   - URL: `http://localhost:8000` (development)
   - Atau URL production yang diberikan admin

2. **Klik tombol "Login"** di pojok kanan atas halaman landing

3. **Masukkan kredensial**:
   - **Email**: Email yang terdaftar (contoh: `amos@student.del.ac.id`)
   - **Password**: Password yang dibuat saat registrasi

4. **Klik "Log in"**

5. **Setelah berhasil login**, Anda akan diarahkan ke halaman utama dengan status login

#### Lupa Password?

Jika lupa password, hubungi admin untuk reset password.

---

### 2. Membuat Order Laundry Baru

#### Langkah-langkah:

1. **Setelah login**, klik tombol **"Daftar Laundry Bag"** atau **"+ Order Baru"** di halaman utama

2. **Isi form pendaftaran** dengan lengkap:

   | Field | Keterangan | Contoh |
   |-------|------------|--------|
   | **Nama Lengkap** | Nama Anda | Amos Bakkara |
   | **Asrama** | Pilih dari dropdown | Asrama Marie Curie |
   | **Daftar Pakaian** | List detail pakaian | 2 Kemeja Putih, 3 Celana Panjang, 1 Jaket |
   | **Berat (kg)** | Estimasi berat | 3.5 |

3. **Tips Mengisi Daftar Pakaian**:
   - Gunakan format: `[jumlah] [jenis pakaian]`
   - Pisahkan dengan koma untuk item berbeda
   - Semakin detail, semakin baik untuk tracking

   ✅ **Contoh yang baik**:
   ```
   2 Kemeja Putih, 3 Celana Panjang Kain, 1 Jaket Tebal, 
   4 Kaos Oblong, 2 Celana Pendek
   ```

4. **Klik tombol "Daftarkan"** untuk submit

5. **Konfirmasi**:
   - Anda akan melihat notifikasi sukses
   - Order baru akan muncul dengan status **"Pending"** atau **"Menunggu"**

#### Validasi Form:

Sistem akan melakukan validasi:
- ✅ Nama tidak boleh kosong
- ✅ Asrama harus dipilih
- ✅ Daftar pakaian minimal 5 karakter
- ✅ Berat harus berupa angka positif

---

### 3. Melihat Status Laundry

#### Status yang Tersedia:

| Status | Arti | Keterangan |
|--------|------|------------|
| 🔵 **Pending** / **Menunggu** | Order baru | Menunggu diambil petugas |
| 🟡 **Diproses** | Sedang dikerjakan | Laundry sedang dicuci |
| 🟢 **Selesai** | Sudah selesai | Siap diambil |

#### Cara Cek Status:

**Opsi 1: Dari Halaman Utama**
- Status terbaru langsung terlihat di halaman home
- Filter berdasarkan status dengan dropdown

**Opsi 2: Dari Profil**
- Klik nama Anda di pojok kanan atas → **Profile**
- Lihat semua riwayat dengan status lengkap
- Statistik personal (total order, completed, pending)

**Opsi 3: Pencarian**
- Gunakan search bar untuk cari berdasarkan nama atau asrama
- Filter dengan dropdown status

---

### 4. Mengelola Profil

#### Mengakses Profil:

1. **Klik nama Anda** di navigation bar (pojok kanan atas)
2. **Pilih "Profile"** dari dropdown menu

#### Informasi di Halaman Profil:

**📊 Statistik Personal:**
- Total Order: Jumlah keseluruhan pesanan Anda
- Selesai: Pesanan yang sudah complete
- Pending: Pesanan yang masih dalam proses
- Total Berat: Akumulasi berat semua laundry

**📝 Informasi Profil:**
- Nama Lengkap
- Email
- NIM (Nomor Induk Mahasiswa)
- Nomor HP/WhatsApp
- Asrama
- Nomor Kamar
- Program Studi
- Angkatan

#### Update Profil:

1. **Scroll ke bagian "Edit Profile"**
2. **Update informasi** yang ingin diubah
3. **Upload foto profil** (opsional):
   - Klik area upload foto
   - Pilih gambar (JPG, PNG, max 2MB)
   - Preview akan muncul
4. **Klik "Update Profile"** untuk menyimpan

---

### 5. Melihat Riwayat Order

#### Dari Halaman Profil:

1. **Buka halaman Profile**
2. **Scroll ke bawah** ke section "Riwayat Order Saya"
3. **Lihat tabel lengkap** dengan:
   - Nomor Order
   - Asrama
   - Daftar Pakaian
   - Berat
   - Status (dengan badge warna)
   - Tanggal
   - Aksi (View Detail / Edit / Hapus)

#### Filter & Search:

- **Search**: Cari berdasarkan nama asrama atau daftar pakaian
- **Filter Status**: Tampilkan hanya status tertentu
- **Pagination**: Navigasi jika order banyak (10 per halaman)

#### Aksi yang Tersedia:

| Aksi | Icon | Fungsi |
|------|------|--------|
| **View** | 👁️ | Lihat detail lengkap order |
| **Edit** | ✏️ | Edit informasi order (jika masih Pending) |
| **Hapus** | 🗑️ | Hapus order (jika masih Pending) |

> ⚠️ **Catatan**: Order dengan status "Diproses" atau "Selesai" hanya bisa diedit oleh Admin

---

## 👨‍💼 Panduan untuk Admin

### 1. Mengakses Dashboard Admin

#### Login sebagai Admin:

1. **Login** dengan akun admin
   - Email admin yang diberikan
   - Password admin

2. **Akses Dashboard**:
   - Setelah login, klik **"Orders"** di navigation
   - Atau langsung ke URL: `/orders` atau `/admin`

#### Tampilan Dashboard:

Dashboard admin menampilkan:
- 📊 **Statistik Utama** (4 card):
  - Total Order Hari Ini
  - Total Order Minggu Ini
  - Total Order Bulan Ini
  - Total Berat Keseluruhan

- 📈 **Analisis Kategori Pakaian**:
  - 16 kategori pakaian (Kemeja, Celana, Jaket, dll.)
  - Jumlah item per kategori
  - Visual card dengan icon

- 📅 **Jadwal Penjemputan**:
  - Schedule per hari
  - Daftar asrama yang dilayani

- 📋 **Tabel Management**:
  - Semua order dari semua user
  - Tools untuk filter, search, bulk actions

---

### 2. Mengelola Semua Order

#### Melihat Semua Order:

Dashboard admin menampilkan tabel dengan kolom:
- ☑️ Checkbox (untuk bulk action)
- 🆔 ID Order
- 👤 Nama Customer
- 🏠 Asrama
- 👕 Daftar Pakaian
- ⚖️ Berat (kg)
- 🟢 Status (badge dengan warna)
- 📅 Tanggal
- ⚡ Aksi (View/Edit/Delete)

#### Fitur Pencarian & Filter:

**Search Bar:**
```
🔍 [Search by nama atau asrama...]
```
- Ketik nama mahasiswa atau asrama
- Real-time search
- Case-insensitive

**Filter Status:**
```
[Semua Status ▼]
├── Semua
├── Pending
├── Menunggu  
├── Diproses
└── Selesai
```

**Pagination:**
- 10 items per halaman
- Navigate dengan Previous/Next
- Jump ke halaman tertentu

---

### 3. Mengupdate Status Order

#### Metode 1: Edit Detail Order

1. **Klik icon "Edit" (✏️)** pada order yang ingin diupdate
2. **Form edit** akan terbuka
3. **Update field "Status"** dengan pilihan:
   - Pending
   - Menunggu
   - Diproses
   - Selesai
4. **Klik "Update"**

#### Metode 2: Quick Status Update (Khusus Admin)

1. **Klik nama status** pada tabel (badge warna)
2. **Pilih status baru** dari dropdown yang muncul
3. **Status langsung terupdate** via AJAX (tanpa reload)

**Color Coding:**
- 🔵 **Biru** = Pending/Menunggu
- 🟡 **Kuning** = Diproses
- 🟢 **Hijau** = Selesai

---

### 4. Bulk Actions (Operasi Massal)

Fitur powerful untuk mengupdate banyak order sekaligus.

#### Langkah-langkah:

1. **Pilih orders yang ingin diproses**:
   - Centang checkbox di sebelah kiri setiap row
   - Atau gunakan **"Select All"** untuk pilih semua di halaman

2. **Pilih aksi** dari dropdown "Bulk Action":
   ```
   [Pilih Aksi ▼]
   ├── Update ke Pending
   ├── Update ke Menunggu
   ├── Update ke Diproses
   ├── Update ke Selesai
   └── Hapus Terpilih
   ```

3. **Klik tombol "Terapkan"**

4. **Konfirmasi**:
   - Untuk bulk delete, akan ada confirmation dialog
   - Klik "OK" untuk konfirmasi atau "Cancel" untuk batal

5. **Hasil**:
   - Notifikasi sukses dengan jumlah order yang terproses
   - Contoh: "5 orders berhasil diupdate ke status Diproses"

#### Tips Bulk Actions:

✅ **DO:**
- Pilih orders dengan kriteria sama (misalnya semua dari asrama yang sama)
- Double-check sebelum bulk delete
- Gunakan untuk efisiensi saat processing banyak order

❌ **DON'T:**
- Bulk update tanpa memeriksa dulu
- Bulk delete tanpa backup jika data penting

---

### 5. Export Data ke CSV

#### Cara Export:

1. **Klik tombol "📥 Export CSV"** di dashboard admin

2. **Data yang ter-export**:
   - Semua order sesuai filter yang aktif
   - Jika ada filter/search, hanya data terfilter yang di-export
   - Format CSV yang kompatibel dengan Excel/Google Sheets

3. **File akan otomatis terdownload**:
   - Nama file: `laundry-orders-YYYY-MM-DD.csv`
   - Lokasi: folder Downloads browser Anda

#### Kolom yang Di-export:

| Kolom | Keterangan |
|-------|------------|
| ID | Nomor unik order |
| Customer | Nama mahasiswa |
| Asrama | Nama asrama |
| Daftar Pakaian | List detail pakaian |
| Berat (kg) | Berat laundry |
| Status | Status saat ini |
| Tanggal | Waktu order dibuat |
| User ID | ID user pembuat |

#### Use Case:

- 📊 **Reporting**: Buat laporan bulanan/semesteran
- 📈 **Analysis**: Analisis data di Excel/Google Sheets
- 💾 **Backup**: Backup data untuk arsip
- 📋 **Akuntansi**: Data untuk keperluan administrasi

---

### 6. Melihat Statistik dan Analytics

#### Statistik Overview (Top Cards):

**📊 Total Order Hari Ini**
- Menampilkan jumlah order yang dibuat hari ini
- Update real-time setiap ada order baru

**📊 Total Order Minggu Ini**
- Agregasi order dalam 7 hari terakhir
- Membantu tracking volume mingguan

**📊 Total Order Bulan Ini**
- Total order dalam bulan berjalan
- Untuk monthly reporting

**⚖️ Total Berat**
- Akumulasi berat dari semua order (dalam kg)
- Membantu estimasi kapasitas mesin

#### Analisis Kategori Pakaian:

Dashboard menganalisis otomatis 16 kategori pakaian:

1. 👔 Kemeja Putih
2. 👖 Celana Panjang Kain
3. 🧥 Jaket
4. 👕 Kaos Oblong
5. 🩳 Celana Pendek
6. 🧤 Kaos Kaki
7. 🩲 Celana Dalam
8. 👗 Batik
9. 🧥 Jas
10. 👔 Dasi
11. 🧣 Selendang
12. 🎽 Kaos Kutang
13. 🧥 Sweater
14. 🥼 Jas Lab
15. 👚 Baju Olahraga
16. 🥾 Sepatu

**Cara Kerja:**
- Sistem scan semua "Daftar Pakaian" di orders aktif
- Pattern matching untuk deteksi kategori
- Counting otomatis
- Display dalam card layout dengan jumlah

**Manfaat:**
- 📊 Tahu jenis pakaian paling populer
- 📦 Planning inventory detergent khusus
- ⏱️ Estimasi waktu processing

#### Status Breakdown:

Lihat distribusi orders berdasarkan status:
- 🔵 Berapa yang Pending
- 🟡 Berapa yang Diproses
- 🟢 Berapa yang Selesai

Membantu prioritas dan workforce allocation.

---

## ❓ FAQ (Frequently Asked Questions)

### Untuk Mahasiswa:

**Q: Bagaimana cara registrasi akun baru?**  
A: Hubungi admin untuk dibuatkan akun. Admin akan memberikan email dan password awal, yang bisa Anda ubah setelah login pertama kali.

**Q: Apakah bisa edit order yang sudah "Diproses"?**  
A: Tidak. Order yang sudah diproses hanya bisa diedit oleh admin untuk menjaga integritas data.

**Q: Berapa berat maksimal per order?**  
A: Tidak ada batasan teknis, tapi disarankan maksimal 5kg per bag untuk kemudahan handling.

**Q: Bagaimana cara menghubungi admin jika ada masalah?**  
A: Informasi kontak admin tersedia di halaman landing atau hubungi petugas laundry secara langsung.

### Untuk Admin:

**Q: Bagaimana cara menambah user baru?**  
A: Saat ini registrasi manual. User bisa register sendiri di `/register`, atau admin bisa create via database.

**Q: Apakah ada backup otomatis?**  
A: Backup database sesuai setting server. Disarankan export CSV secara berkala untuk backup manual.

**Q: Bagaimana jika salah delete order?**  
A: Saat ini tidak ada fitur restore. Pastikan selalu konfirmasi sebelum delete atau gunakan soft delete dengan status "Cancelled".

**Q: Bisa tidak custom kategori pakaian?**  
A: Kategori saat ini hardcoded. Untuk custom, perlu modifikasi di `AdminController.php` method `analyzeClothing()`.

---

## 📞 Bantuan & Dukungan

Jika mengalami kesulitan:

1. **Cek FAQ** di atas terlebih dahulu
2. **Hubungi Admin** melalui:
   - Email: [admin-email]
   - WhatsApp: [admin-phone]
   - Atau datang langsung ke kantor laundry

3. **Laporkan Bug**:
   - Screenshot halaman error
   - Jelaskan langkah yang dilakukan
   - Browser dan device yang digunakan

---

## 🎯 Tips & Best Practices

### Untuk Mahasiswa:
✅ Selalu cek status laundry secara berkala  
✅ Isi daftar pakaian sedetail mungkin  
✅ Update profil dengan informasi kontak yang benar  
✅ Simpan nomor order untuk referensi  

### Untuk Admin:
✅ Update status secepat mungkin agar mahasiswa informed  
✅ Gunakan bulk actions untuk efisiensi  
✅ Export data secara berkala untuk backup  
✅ Monitor statistik untuk planning kapasitas  
✅ Double-check sebelum bulk delete  

---

**Terakhir diupdate**: Februari 2026  
**Versi Panduan**: 1.0

