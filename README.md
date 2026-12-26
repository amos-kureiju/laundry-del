# 🧺 Laundry Del

> **Sistem Manajemen Laundry Asrama Institut Teknologi Del**

Platform web modern untuk mengelola layanan laundry mahasiswa dengan fitur lengkap untuk user dan admin.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)

---

## 📖 Tentang Proyek

**Laundry Del** adalah aplikasi web full-stack yang dikembangkan untuk memfasilitasi pengelolaan layanan laundry di asrama Institut Teknologi Del. Sistem ini menyediakan platform digital untuk mahasiswa mendaftarkan laundry bag secara online dan admin mengelola semua pesanan dengan efisien.

### ✨ Fitur Utama

- ✅ **Authentication & Authorization** - Laravel Breeze dengan role-based access
- ✅ **Order Management (CRUD)** - Create, Read, Update, Delete dengan validasi lengkap
- ✅ **Advanced Search & Filtering** - Multi-field search dengan status filter
- ✅ **Admin Dashboard** - Analytics, statistics, dan clothing category analysis
- ✅ **Bulk Operations** - Update/delete multiple orders sekaligus
- ✅ **RESTful API** - 5 endpoints dengan JSON response
- ✅ **Data Export** - Export orders ke CSV format
- ✅ **Profile Management** - User profile dengan statistics dan photo upload
- ✅ **Responsive Design** - Mobile-friendly dengan Tailwind CSS

### 🎯 Target Pengguna

1. **Mahasiswa Asrama** - Mendaftar laundry, tracking status, lihat riwayat
2. **Admin Laundry** - Kelola semua order, update status, analytics & reporting

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| **Backend** | Laravel 12, PHP 8.2+ |
| **Frontend** | Blade Templates, Tailwind CSS 3, Alpine.js |
| **Database** | MySQL 8.0+ |
| **Authentication** | Laravel Breeze |
| **Build Tool** | Vite 5.x |
| **API** | RESTful JSON API |

---

## 📋 Prerequisites

Pastikan sistem Anda sudah terinstall:

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL atau MariaDB
- Git

---

## 🚀 Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd laundry-del
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration

Edit file `.env` dan sesuaikan dengan database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_del
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Database Migrations

```bash
# Create database tables
php artisan migrate
```

**Atau import SQL file yang sudah tersedia:**

```bash
# Import laravel.sql ke database
mysql -u root -p laundry_del < laravel.sql
```

### 6. Build Assets

```bash
# Development (with hot reload)
npm run dev

# Production build
npm run build
```

### 7. Run Development Server

```bash
# Start Laravel development server
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

---

## 👥 Demo Accounts

### Admin Account
- **Email**: admin@example.com
- **Password**: admin123
- **Role**: Admin (is_admin = 1)

### User Account
- **Email**: user@example.com
- **Password**: user123
- **Role**: Mahasiswa (is_admin = 0)

---

## 📚 Dokumentasi Lengkap

Dokumentasi detail tersedia di file-file berikut:

| Dokumen | Deskripsi |
|---------|-----------|
| [**PORTFOLIO.md**](PORTFOLIO.md) | 🎨 Showcase proyek untuk portfolio dengan highlights, challenges, dan solutions |
| [**PANDUAN_PENGGUNA.md**](PANDUAN_PENGGUNA.md) | 📖 User manual lengkap untuk mahasiswa dan admin |
| [**DOKUMENTASI_TEKNIS.md**](DOKUMENTASI_TEKNIS.md) | 🔧 Technical documentation: arsitektur, database, API, implementasi |
| [**FITUR_DAN_SCREENSHOT.md**](FITUR_DAN_SCREENSHOT.md) | 📸 Visual documentation setiap halaman dengan screenshot |
| [**LAPORAN_PROYEK.md**](LAPORAN_PROYEK.md) | 📄 Laporan proyek dengan ERD dan API endpoints |

---

## 🗂️ Project Structure

```
laundry-del/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/OrderApiController.php      # API endpoints
│   │   ├── AdminController.php             # Admin dashboard
│   │   └── OrderController.php             # CRUD operations
│   └── Models/
│       ├── User.php                        # User model
│       └── Order.php                       # Order model
├── database/
│   └── migrations/                         # Database migrations
├── resources/
│   ├── views/
│   │   ├── welcome.blade.php               # Landing page
│   │   ├── orders/                         # Order views (CRUD)
│   │   ├── profile/                        # Profile page
│   │   └── admin/                          # Admin dashboard
│   ├── css/app.css                         # Tailwind imports
│   └── js/app.js                           # Alpine.js
├── routes/
│   ├── web.php                             # Web routes
│   └── api.php                             # API routes
├── public/                                 # Public assets
└── storage/                                # File uploads & logs
```

---

## 🔌 API Endpoints

Base URL: `http://localhost:8000/api`

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/orders` | List all orders (with pagination) |
| POST | `/api/orders` | Create new order |
| GET | `/api/orders/{id}` | Get order details |
| PUT/PATCH | `/api/orders/{id}` | Update order |
| DELETE | `/api/orders/{id}` | Delete order |

**Query Parameters** (GET /api/orders):
- `search` - Search by name or dormitory
- `status` - Filter by status (Pending/Diproses/Selesai)
- `per_page` - Items per page (default: 10)

**Response Format**:
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

📖 **Detail API documentation**: Lihat [DOKUMENTASI_TEKNIS.md](DOKUMENTASI_TEKNIS.md#-api-documentation)

---

## 🗄️ Database Schema

### Tabel: `users`
- Menyimpan data pengguna (mahasiswa dan admin)
- Fields: id, name, email, password, is_admin, nim, phone, dormitory, dll.

### Tabel: `orders`
- Menyimpan data pesanan laundry
- Fields: id, user_id (FK), customer_name, dormitory, clothing_list, weight, status, timestamps

### Relasi:
- **users**  `1:N`  **orders** (One user has many orders)

📊 **Full ERD & Database Design**: Lihat [DOKUMENTASI_TEKNIS.md](DOKUMENTASI_TEKNIS.md#-database-design)

---

## 🧪 Testing

### Run Tests

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter OrderTest
```

### Example Tests

- Unit Tests: Model relationships, helper methods
- Feature Tests: CRUD operations, authentication, authorization

---

## 🚀 Deployment

### Production Build

```bash
# Install production dependencies
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm run build

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations on production
php artisan migrate --force
```

### Environment Variables

Update `.env` untuk production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

---

## 📦 Features Checklist

Proyek ini memenuhi semua requirement:

- [x] Autentikasi dengan Laravel Breeze
- [x] CRUD dengan 4+ kolom + user_id + timestamps
- [x] Search & Pagination
- [x] Tampilan rapi dengan Tailwind CSS
- [x] RESTful API (5 endpoints)
- [x] Responsive design
- [x] Role-based authorization
- [x] Bulk operations
- [x] Data export (CSV)
- [x] Profile management

---

## 🔮 Future Enhancements

Rencana pengembangan selanjutnya:

- [ ] Email/WhatsApp notification untuk status changes
- [ ] Online payment integration (Midtrans/Xendit)
- [ ] Advanced analytics dengan chart visualization
- [ ] Flutter mobile app
- [ ] Rating & review system
- [ ] Barcode/QR scanning untuk pickup

---

## 🤝 Contributing

Jika ingin berkontribusi:

1. Fork repository ini
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📝 License

Project ini dikembangkan sebagai bagian dari tugas kuliah di Institut Teknologi Del.

---

## 👨‍💻 Developer

**Nama**: [Nama Anda]  
**Email**: [Email Anda]  
**GitHub**: [GitHub Profile]  
**LinkedIn**: [LinkedIn Profile]

---

## 📞 Support

Jika ada pertanyaan atau issue:

- 📧 Email: [your-email]
- 💬 WhatsApp: [your-phone]
- 🐛 Issues: [GitHub Issues](link-to-issues)

---

## 🙏 Acknowledgments

- Laravel Team untuk framework yang powerful
- Tailwind CSS untuk utility-first CSS framework
- Institut Teknologi Del untuk learning opportunity

---

**⭐ Jika project ini membantu, jangan lupa kasih star!**

