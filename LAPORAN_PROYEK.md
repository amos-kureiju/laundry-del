# 📄 Laporan Proyek: Laundry Del

**Sistem Manajemen Laundry Asrama Institut Teknologi Del**

---

## 1. Informasi Proyek

| Item | Detail |
|------|--------|
| **Nama Proyek** | Laundry Del |
| **Deskripsi** | Sistem manajemen laundry berbasis web untuk mahasiswa asrama IT Del |
| **Framework** | Laravel 12 dengan Breeze Authentication |
| **Styling** | Tailwind CSS |
| **Tanggal** | Desember 2025 |

---

## 2. Deskripsi Singkat

**Laundry Del** adalah aplikasi web yang memudahkan pengelolaan layanan laundry di asrama Institut Teknologi Del. Aplikasi ini memiliki dua jenis pengguna:

1. **Mahasiswa (User)**: Dapat mendaftarkan laundry bag, melihat riwayat order, dan mengelola profil
2. **Admin**: Dapat mengelola semua order, melihat statistik, update status, dan export data

### Fitur Utama:
- ✅ Pendaftaran laundry bag online
- ✅ Status tracking (Pending → Diproses → Selesai)
- ✅ Dashboard admin dengan statistik lengkap
- ✅ Pencarian dan filter order
- ✅ Export data ke CSV
- ✅ RESTful API untuk integrasi

---

## 3. ERD (Entity Relationship Diagram)

```
┌─────────────────────┐         ┌─────────────────────────┐
│       users         │         │        orders           │
├─────────────────────┤         ├─────────────────────────┤
│ id (PK)             │◄───────┤│ id (PK)                 │
│ name                │    1:N  │ user_id (FK)            │
│ email               │         │ customer_name           │
│ password            │         │ dormitory               │
│ is_admin            │         │ clothing_list           │
│ nim                 │         │ weight                  │
│ phone               │         │ status                  │
│ dormitory           │         │ created_at              │
│ room_number         │         │ updated_at              │
│ program_studi       │         └─────────────────────────┘
│ angkatan            │
│ profile_photo       │
│ created_at          │
│ updated_at          │
└─────────────────────┘
```

### Relasi:
- **users → orders**: One-to-Many (1 user dapat memiliki banyak order)

### Tabel Orders (Entitas Utama):
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint | Primary Key |
| **user_id** | bigint | Foreign Key ke users |
| customer_name | varchar(255) | Nama pelanggan |
| dormitory | varchar(255) | Nama asrama |
| clothing_list | text | Daftar pakaian |
| weight | decimal(8,2) | Berat dalam kg |
| status | varchar(255) | Status order |
| **created_at** | timestamp | Waktu dibuat |
| **updated_at** | timestamp | Waktu diupdate |

---

## 4. Screenshot Halaman Aplikasi

### 4.1 Landing Page
Halaman utama menampilkan informasi layanan, daftar asrama, cara kerja, dan jadwal penjemputan.

![Landing Page](screenshots/landing_page.png)

### 4.2 Halaman Login
Autentikasi menggunakan Laravel Breeze dengan form login yang profesional.

![Login Page](screenshots/login_page.png)

### 4.3 Form Input Laundry
Form untuk mendaftarkan laundry bag dengan validasi lengkap.

![Create Order](screenshots/create_order.png)

### 4.4 Halaman Profil User
Menampilkan statistik order pribadi dan riwayat laundry.

![Profile Page](screenshots/profile_page.png)

### 4.5 Admin Dashboard
Dashboard admin dengan statistik, kategori pakaian, jadwal, dan tabel order.

![Admin Dashboard](screenshots/admin_dashboard.png)

### 4.6 Halaman Detail Order
Menampilkan detail lengkap satu order dengan opsi edit dan cetak.

![Order Detail](screenshots/order_detail.png)

### 4.7 Form Edit Order
Form untuk mengedit order dengan opsi status untuk admin.

![Edit Order](screenshots/edit_order.png)

---

## 5. Daftar Endpoint API

Base URL: `http://localhost:8000/api`

### 5.1 Order Endpoints

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| **GET** | `/api/orders` | Mengambil semua order (dengan pagination) |
| **POST** | `/api/orders` | Membuat order baru |
| **GET** | `/api/orders/{id}` | Mengambil detail satu order |
| **PUT/PATCH** | `/api/orders/{id}` | Mengupdate order |
| **DELETE** | `/api/orders/{id}` | Menghapus order |

### 5.2 Contoh Request & Response

#### GET /api/orders
```json
// Response
{
  "success": true,
  "message": "Daftar pesanan berhasil diambil",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "customer_name": "Amos",
        "dormitory": "Asrama Marie Curie",
        "clothing_list": "2 Kemeja, 1 Celana",
        "weight": "2.50",
        "status": "Pending",
        "created_at": "2025-12-20T10:00:00.000000Z",
        "updated_at": "2025-12-20T10:00:00.000000Z"
      }
    ],
    "per_page": 10,
    "total": 1
  }
}
```

#### POST /api/orders
```json
// Request Body
{
  "user_id": 1,
  "customer_name": "John Doe",
  "dormitory": "Asrama Nikola Tesla",
  "clothing_list": "3 Kemeja Putih, 2 Celana",
  "weight": 3.5,
  "status": "Pending"
}

// Response (201 Created)
{
  "success": true,
  "message": "Pesanan berhasil dibuat",
  "data": {
    "id": 4,
    "user_id": 1,
    "customer_name": "John Doe",
    ...
  }
}
```

#### GET /api/orders/{id}
```json
// Response
{
  "success": true,
  "message": "Detail pesanan",
  "data": {
    "id": 1,
    "user_id": 1,
    "customer_name": "Amos",
    "dormitory": "Asrama Marie Curie",
    "clothing_list": "2 Kemeja, 1 Celana",
    "weight": "2.50",
    "status": "Diproses",
    "user": {
      "id": 1,
      "name": "Amos",
      "email": "amos@example.com"
    }
  }
}
```

#### PUT /api/orders/{id}
```json
// Request Body
{
  "status": "Selesai"
}

// Response
{
  "success": true,
  "message": "Pesanan berhasil diupdate",
  "data": { ... }
}
```

#### DELETE /api/orders/{id}
```json
// Response
{
  "success": true,
  "message": "Pesanan berhasil dihapus"
}
```

### 5.3 Query Parameters (GET /api/orders)

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| `search` | string | Cari berdasarkan nama atau asrama |
| `status` | string | Filter by status (Pending/Menunggu/Diproses/Selesai) |
| `per_page` | int | Jumlah item per halaman (default: 10) |
| `page` | int | Nomor halaman |

Contoh: `GET /api/orders?search=Amos&status=Pending&per_page=5`

---

## 6. Struktur Folder Proyek

```
laundry-del/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/
│   │   │   └── OrderApiController.php    # API Controller
│   │   ├── AdminController.php           # Admin Dashboard
│   │   └── OrderController.php           # Web CRUD
│   └── Models/
│       ├── Order.php                     # Model Order
│       └── User.php                      # Model User
├── database/migrations/
│   ├── create_users_table.php
│   └── create_orders_table.php
├── resources/views/
│   ├── admin/dashboard.blade.php         # Admin Dashboard
│   ├── orders/
│   │   ├── create.blade.php              # Form Create
│   │   ├── edit.blade.php                # Form Edit
│   │   ├── index.blade.php               # List Orders
│   │   └── show.blade.php                # Detail Order
│   ├── profile/index.blade.php           # User Profile
│   └── welcome.blade.php                 # Landing Page
└── routes/
    ├── api.php                           # API Routes
    └── web.php                           # Web Routes
```

---

## 7. Teknologi yang Digunakan

| Komponen | Teknologi |
|----------|-----------|
| Backend | Laravel 12 |
| Authentication | Laravel Breeze |
| Frontend | Blade Templates + Tailwind CSS |
| Database | MySQL/SQLite |
| API | RESTful JSON API |
| Build Tool | Vite |

---

## 8. Cara Menjalankan Aplikasi

```bash
# 1. Clone repository
git clone <repository-url>

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Setup database
php artisan migrate

# 5. Jalankan server
npm run dev
php artisan serve

# 6. Akses di browser
http://localhost:8000
```

---

## 9. Kesimpulan

Proyek Laundry Del telah memenuhi semua komponen wajib:

| No | Komponen | Status |
|----|----------|--------|
| 1 | Autentikasi (Laravel Breeze) | ✅ |
| 2 | CRUD dengan 4+ kolom + user_id + timestamps | ✅ |
| 3 | Search & Pagination | ✅ |
| 4 | Tampilan rapi (Tailwind) | ✅ |
| 5 | API Endpoint (5 endpoints) | ✅ |
| 6 | Laporan Proyek | ✅ |

---

**Dibuat oleh**: [Nama Kelompok]  
**Tanggal**: Desember 2025
