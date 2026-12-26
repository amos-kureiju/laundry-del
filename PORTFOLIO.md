# 🧺 Laundry Del - Portfolio Project

> **Sistem Manajemen Laundry Asrama Institut Teknologi Del**  
> Platform web modern untuk mengelola layanan laundry mahasiswa dengan fitur lengkap untuk user dan admin

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Teknologi Stack](#-teknologi-stack)
- [Fitur Unggulan](#-fitur-unggulan)
- [Role & Responsibilities](#-role--responsibilities)
- [Challenges & Solutions](#-challenges--solutions)
- [Screenshots](#-screenshots)
- [Live Demo](#-live-demo)
- [Future Enhancements](#-future-enhancements)
- [Contact](#-contact)

---

## 🎯 Overview

**Laundry Del** adalah aplikasi web full-stack yang dikembangkan untuk memfasilitasi pengelolaan layanan laundry di asrama Institut Teknologi Del. Sistem ini dirancang dengan pendekatan user-centric untuk memenuhi kebutuhan dua jenis pengguna utama:

### Target Pengguna

1. **Mahasiswa Asrama** 
   - Mendaftarkan laundry bag secara online
   - Tracking status laundry real-time
   - Melihat riwayat pesanan lengkap
   - Mengelola data profil pribadi

2. **Admin Laundry**
   - Dashboard manajemen komprehensif
   - Update status pesanan secara bulk
   - Analytics dan reporting
   - Export data untuk keperluan administrasi

### Tujuan Proyek

- ✅ **Digitalisasi Proses**: Mengubah sistem manual menjadi digital untuk efisiensi
- ✅ **Transparansi**: Memberikan visibility penuh kepada mahasiswa tentang status laundry mereka
- ✅ **Pengelolaan Data**: Centralized database untuk tracking dan reporting
- ✅ **User Experience**: Interface modern dan intuitif dengan Tailwind CSS

---

## 🛠️ Teknologi Stack

### Backend
- **Laravel 12** - PHP Framework dengan fitur terbaru
- **Laravel Breeze** - Authentication scaffolding dengan modern UI
- **MySQL** - Relational database untuk data persistence
- **Eloquent ORM** - Database abstraction layer

### Frontend
- **Blade Templates** - Laravel's templating engine
- **Tailwind CSS 3** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript untuk interaktivitas
- **Vite** - Modern build tool untuk asset bundling

### Development Tools
- **Composer** - Dependency management untuk PHP
- **NPM** - Package manager untuk JavaScript dependencies
- **Git** - Version control system

---

## ⚡ Fitur Unggulan

### 1. Authentication & Authorization
- ✅ Login/Register dengan validasi lengkap
- ✅ Role-based access control (User vs Admin)
- ✅ Session management dengan Laravel Breeze
- ✅ Password hashing untuk keamanan

![Login Page](screenshots/login_page.png)

### 2. Order Management (CRUD)
- ✅ **Create**: Form input dengan validasi client & server side
- ✅ **Read**: Pagination, search, dan filter berdasarkan status
- ✅ **Update**: Edit pesanan dengan authorization check
- ✅ **Delete**: Soft delete dengan confirmation

![Create Order](screenshots/create_order.png)

### 3. Advanced Search & Filtering
```php
// Multi-field search implementation
$orders = Order::query()
    ->when($search, function($query) use ($search) {
        $query->where('customer_name', 'like', "%{$search}%")
              ->orWhere('dormitory', 'like', "%{$search}%");
    })
    ->when($status, function($query) use ($status) {
        $query->where('status', $status);
    })
    ->paginate(10);
```

### 4. Admin Dashboard dengan Analytics
- 📊 **Statistik Real-time**:
  - Total orders (hari ini, minggu ini, bulan ini)
  - Status breakdown (Pending, Diproses, Selesai)
  - Total berat laundry
  - Revenue tracking

- 📈 **Kategori Pakaian Analysis**:
  - 16 kategori pakaian terdeteksi otomatis
  - Visualisasi data dalam card layout
  - Most popular items tracking

![Admin Dashboard](screenshots/admin_dashboard.png)

### 5. Bulk Operations
- ✅ Bulk status update (multiple orders sekaligus)
- ✅ Bulk delete dengan confirmation
- ✅ Checkbox selection dengan "Select All"

```php
// Bulk update implementation
public function bulkUpdate(Request $request)
{
    $action = $request->action;
    $orderIds = $request->order_ids;
    
    if ($action === 'delete') {
        Order::whereIn('id', $orderIds)->delete();
    } elseif (in_array($action, ['Pending', 'Diproses', 'Selesai'])) {
        Order::whereIn('id', $orderIds)->update(['status' => $action]);
    }
}
```

### 6. RESTful API
Full API implementation dengan 5 endpoints utama:
- `GET /api/orders` - List dengan pagination
- `POST /api/orders` - Create new order
- `GET /api/orders/{id}` - Detail order
- `PUT /api/orders/{id}` - Update order
- `DELETE /api/orders/{id}` - Delete order

Response format:
```json
{
  "success": true,
  "message": "Pesanan berhasil diambil",
  "data": { ... }
}
```

### 7. Data Export
- 📥 Export ke CSV format
- 📊 Filtering sebelum export
- 📋 Include semua field penting

### 8. User Profile Management
- 👤 Profile page dengan statistics
- 📝 Update informasi lengkap (NIM, phone, dormitory, etc.)
- 📸 Profile photo upload
- 📊 Personal laundry statistics

![Profile Page](screenshots/profile_page.png)

---

## 👨‍💻 Role & Responsibilities

Sebagai **Full-Stack Developer** pada proyek ini, saya bertanggung jawab untuk:

### Backend Development
- ✅ Merancang database schema dengan relasi yang efisien
- ✅ Implementasi CRUD operations dengan Eloquent ORM
- ✅ Membuat RESTful API dengan proper error handling
- ✅ Implementasi authentication & authorization dengan Laravel Breeze
- ✅ Validasi data server-side untuk keamanan
- ✅ Query optimization untuk performa

### Frontend Development
- ✅ Desain UI/UX dengan Tailwind CSS
- ✅ Responsive design untuk mobile & desktop
- ✅ Interactive components dengan Alpine.js
- ✅ Form validation client-side
- ✅ Data visualization untuk analytics

### Features Implementation
- ✅ Search & filtering system
- ✅ Pagination untuk large datasets
- ✅ Bulk operations untuk admin
- ✅ Export functionality
- ✅ Real-time status tracking

---

## 🎯 Challenges & Solutions

### Challenge 1: Role-Based Access Control
**Problem**: Memisahkan akses antara mahasiswa dan admin dengan aman

**Solution**:
- Menambahkan kolom `is_admin` pada tabel users
- Implementasi middleware untuk checking role
- Policy-based authorization untuk resource access

```php
// Authorization check di controller
if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
    abort(403, 'Unauthorized action.');
}
```

### Challenge 2: Clothing Category Analysis
**Problem**: Mendeteksi kategori pakaian dari free-text input

**Solution**:
- Pattern matching dengan regex untuk 16 kategori
- Case-insensitive search
- Counting dan aggregation untuk statistics

```php
private function analyzeClothing($orders)
{
    $categories = [
        'Kemeja Putih' => 0,
        'Celana Panjang Kain' => 0, 
        // ... 14 kategori lainnya
    ];
    
    foreach ($orders as $order) {
        foreach ($categories as $category => $count) {
            if (preg_match("/{$category}/i", $order->clothing_list)) {
                $categories[$category]++;
            }
        }
    }
    
    return $categories;
}
```

### Challenge 3: Efficient Search & Filtering
**Problem**: Performance issue saat search pada large dataset

**Solution**:
- Database indexing pada kolom yang sering di-search
- Query optimization dengan Eloquent when() clause
- Pagination untuk limit result set

### Challenge 4: Bulk Operations UX
**Problem**: Memberikan feedback yang jelas untuk bulk actions

**Solution**:
- JavaScript confirmation dialog
- Success message dengan counter
- Proper error handling

---

## 📸 Screenshots

### 🏠 Landing Page
Halaman utama dengan informasi layanan, daftar asrama, cara kerja, dan jadwal penjemputan.

![Landing Page](screenshots/landing_page.png)

### 📝 Form Input Laundry
Form yang user-friendly dengan validasi real-time untuk membuat pesanan baru.

![Create Order](screenshots/create_order.png)

### 📊 Admin Dashboard
Dashboard lengkap dengan statistik, filtering, dan tabel management.

![Admin Dashboard](screenshots/admin_dashboard.png)

### 👤 User Profile
Halaman profil dengan statistik personal dan riwayat pesanan.

![Profile Page](screenshots/profile_page.png)

### 📋 Order Detail
Detail lengkap pesanan dengan opsi edit dan print.

![Order Detail](screenshots/order_detail.png)

### ✏️ Edit Order
Form edit dengan status update untuk admin.

![Edit Order](screenshots/edit_order.png)

---

## 🚀 Live Demo

### Installation

```bash
# Clone repository
git clone <repository-url>
cd laundry-del

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate

# Run development server
npm run dev
php artisan serve
```

### Demo Accounts

**Admin Account:**
- Email: admin@example.com
- Password: admin123

**User Account:**
- Email: user@example.com
- Password: user123

---

## 🔮 Future Enhancements

Rencana pengembangan untuk meningkatkan sistem:

### Phase 1: Notifikasi
- [ ] Email notification saat status berubah
- [ ] WhatsApp notification integration
- [ ] In-app notification system

### Phase 2: Payment Integration
- [ ] Online payment dengan Midtrans/Xendit
- [ ] Pricing calculator berdasarkan berat
- [ ] Invoice generation

### Phase 3: Analytics & Reporting
- [ ] Dashboard analytics yang lebih detail
- [ ] Chart visualization (Chart.js)
- [ ] Monthly/yearly reports

### Phase 4: Mobile App
- [ ] Flutter mobile app untuk mahasiswa
- [ ] Push notification
- [ ] Barcode/QR scanning

### Phase 5: Advanced Features
- [ ] Rating & review system
- [ ] Complaint management
- [ ] Loyality points program
- [ ] Multi-language support

---

## 📚 Documentation

Dokumentasi lengkap tersedia di:
- [Panduan Pengguna](PANDUAN_PENGGUNA.md) - User manual untuk mahasiswa dan admin
- [Dokumentasi Teknis](DOKUMENTASI_TEKNIS.md) - Arsitektur, database, dan API
- [Fitur & Screenshot](FITUR_DAN_SCREENSHOT.md) - Visual documentation lengkap
- [Laporan Proyek](LAPORAN_PROYEK.md) - Project report dengan ERD dan endpoint

---

## 📞 Contact

**Developer**: [Nama Anda]  
**Email**: [Email Anda]  
**LinkedIn**: [LinkedIn Profile]  
**GitHub**: [GitHub Profile]  

---

## 📄 License

This project is developed as part of academic coursework at Institut Teknologi Del.

---

**⭐ Key Takeaways:**
- Full-stack development dengan Laravel & Tailwind CSS
- RESTful API design & implementation
- Database design dengan proper normalization
- User authentication & authorization
- Modern UI/UX dengan responsive design
- Analytics & data visualization
- Production-ready code dengan best practices

