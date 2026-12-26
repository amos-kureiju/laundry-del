# 📸 Fitur dan Screenshot - Laundry Del

**Dokumentasi Visual Lengkap Setiap Halaman dan Fitur**

Panduan lengkap dengan screenshot untuk setiap halaman dalam aplikasi Laundry Del.

---

## 📑 Daftar Isi

- [Landing Page (Welcome)](#-landing-page-welcome)
- [Authentication](#-authentication)
- [Dashboard User/Home](#-dashboard-userhome)
- [Order Management](#-order-management)
- [Profile Management](#-profile-management)
- [Admin Dashboard](#-admin-dashboard)

---

## 🏠 Landing Page (Welcome)

**Route**: `/`  
**View**: `resources/views/welcome.blade.php`  
**Access**: Public (tidak perlu login)

### Deskripsi
Halaman utama yang menyambut pengunjung dengan informasi lengkap tentang layanan Laundry Del. Dirancang dengan Tailwind CSS yang modern dan responsif.

### Fitur yang Tersedia

#### 1. Navigation Bar
- **Logo** "Laundry Del" di kiri
- **Menu Links**: Home, Tentang, Layanan, Kontak
- **Auth Buttons** di kanan:
  - Login (untuk user yang belum login)
  - User dropdown (untuk user yang sudah login)

#### 2. Hero Section
**Konten**:
- Judul: "Laundry Del - Layanan Laundry Asrama IT Del"
- Subtitle: Deskripsi singkat tentang layanan
- Call-to-Action Buttons:
  - **"Daftar Laundry Bag"** → Redirect ke form create order
  - **"Lihat Jadwal"** → Scroll ke section jadwal

**Design**:
- Gradient background (indigo to purple)
- White text dengan shadow
- Large, bold typography
- Responsive layout

#### 3. Daftar Asrama Section
**Konten**: Grid card menampilkan 7 asrama yang dilayani:
1. 🏛️ Asrama Marie Curie
2. 🏛️ Asrama Nikola Tesla
3. 🏛️ Asrama Albert Einstein
4. 🏛️ Asrama Isaac Newton
5. 🏛️ Asrama Aristoteles
6. 🏛️ Asrama Thomas Alva Edison
7. 🏛️ Asrama Alexander Graham Bell

**Design**:
- Grid layout (3 columns on desktop, 1 on mobile)
- Card dengan icon, nama, dan border
- Hover effect dengan scale transform

#### 4. Cara Kerja Section
**Steps**:
1. 📝 **Daftar Online** - Isi form laundry bag
2. 📦 **Serahkan Laundry** - Sesuai jadwal penjemputan
3. 🧼 **Kami Proses** - Laundry dikerjakan dengan profesional
4. ✅ **Ambil Laundry** - Setelah status "Selesai"

**Design**:
- Timeline layout dengan numbering
- Icon untuk setiap step
- Clear, concise descriptions

#### 5. Jadwal Penjemputan
**Konten**: Tabel jadwal per hari
| Hari | Asrama | Waktu |
|------|--------|-------|
| Senin | Marie Curie, Nikola Tesla | 08:00 - 10:00 |
| Selasa | Albert Einstein, Isaac Newton | 08:00 - 10:00 |
| ... | ... | ... |

**Design**:
- Responsive table dengan borders
- Alternating row colors untuk readability
- Mobile-friendly (stack pada small screens)

#### 6. Footer
**Konten**:
- Copyright information
- Contact links
- Social media icons (optional)

### Screenshot

![Landing Page](screenshots/landing_page.png)

### User Flow

```mermaid
graph LR
    A[Visitor] -->|Browse| B[Landing Page]
    B -->|Click "Daftar"| C[Login/Register]
    C -->|Authenticated| D[Create Order Form]
    B -->|Click "Login"| C
    B -->|Scroll| E[View Jadwal & Info]
```

### Technical Details

**Controller**: `OrderController@welcome`

```php
public function welcome()
{
    if (Auth::check()) {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $stats = [
                'total_today' => Order::whereDate('created_at', today())->count(),
                'recent_orders' => Order::latest()->take(5)->get(),
            ];
            return view('welcome', compact('user', 'stats'));
        }
        
        $userOrders = $user->orders()->latest()->take(5)->get();
        return view('welcome', compact('user', 'userOrders'));
    }
    
    return view('welcome');
}
```

**Responsive Design**:
- Mobile: Single column, stacked elements
- Tablet: 2-column grid
- Desktop: Full 3-column layout

---

## 🔐 Authentication

### Login Page

**Route**: `/login`  
**View**: `resources/views/auth/login.blade.php`  
**Access**: Guest (redirect jika sudah login)

#### Deskripsi
Halaman login dengan design modern menggunakan Laravel Breeze default dengan customization Tailwind CSS.

#### Fitur

**Form Fields**:
- **Email**: Input dengan validation
- **Password**: Input dengan show/hide toggle
- **Remember Me**: Checkbox untuk session persistence

**Actions**:
- **Log in** button → Submit form
- **Forgot password?** link → Reset password flow
- **Don't have account?** → Link ke register

#### Validasi
- Email format validation
- Password minimum 8 characters
- Error messages display di atas form

#### Screenshot

![Login Page](screenshots/login_page.png)

### Register Page

**Route**: `/register`  
**View**: `resources/views/auth/register.blade.php`

#### Form Fields:
- Name (required)
- Email (required, unique)
- Password (required, min:8)
- Confirm Password (required, same:password)

---

## 🏡 Dashboard User/Home

**Route**: `/` (after login)  
**View**: `resources/views/welcome.blade.php` (with auth context)  
**Access**: Authenticated users

### Untuk Mahasiswa (Non-Admin)

#### Fitur Ditampilkan:

**1. Personalized Greeting**
```blade
Selamat datang, {{ Auth::user()->name }}!
```

**2. Quick Stats Card**
- Total Orders: X
- Completed: Y
- Pending: Z

**3. Recent Orders (5 terbaru)**
Table dengan kolom:
- Asrama
- Daftar Pakaian (truncated)
- Status (dengan badge warna)
- Tanggal
- Action (View detail)

**4. Quick Actions**
- ➕ Create New Order
- 👤 View Profile
- 📋 View All Orders

### Technical Implementation

```php
if (Auth::check()) {
    $user = Auth::user();
    
    $stats = [
        'total' => $user->orders()->count(),
        'completed' => $user->orders()->where('status', 'Selesai')->count(),
        'pending' => $user->orders()->whereIn('status', ['Pending', 'Menunggu', 'Diproses'])->count(),
    ];
    
    $recentOrders = $user->orders()->latest()->take(5)->get();
    
    return view('welcome', compact('stats', 'recentOrders'));
}
```

---

## 📦 Order Management

### 1. Create Order (Form Input)

**Route**: `/orders/create`  
**View**: `resources/views/orders/create.blade.php`  
**Access**: Authenticated users

#### Deskripsi
Form untuk mendaftarkan laundry bag baru dengan validasi lengkap.

#### Form Fields

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| **Nama Lengkap** | Text input | ✅ | max:255 |
| **Asrama** | Dropdown select | ✅ | - |
| **Daftar Pakaian** | Textarea | ✅ | min:5 |
| **Berat (kg)** | Number input | ✅ | min:0.1, numeric |

#### Dropdown Asrama Options:
- Asrama Marie Curie
- Asrama Nikola Tesla
- Asrama Albert Einstein
- Asrama Isaac Newton
- Asrama Aristoteles
- Asrama Thomas Alva Edison
- Asrama Alexander Graham Bell

#### UI Features
- **Auto-fill nama** dari user yang login
- **Textarea dengan counter** untuk daftar pakaian
- **Number input dengan step 0.1** untuk berat
- **Validation errors** display in red below fields
- **Submit button** dengan loading state

#### Screenshot

![Create Order](screenshots/create_order.png)

#### Validation Rules (Server-side)

```php
$request->validate([
    'customer_name' => 'required|string|max:255',
    'dormitory' => 'required|string',
    'clothing_list' => 'required|string|min:5',
    'weight' => 'required|numeric|min:0.1',
]);
```

---

### 2. Order List/Index

**Route**: `/orders`  
**View**: `resources/views/orders/index.blade.php`  
**Access**: Authenticated users

#### Deskripsi
Halaman untuk melihat semua order dengan fitur search, filter, dan pagination.

#### Features

**Search Bar**:
- Placeholder: "Cari berdasarkan nama atau asrama..."
- Real-time search (on submit)
- Search fields: customer_name, dormitory

**Filter Dropdown**:
- Semua Status (default)
- Pending
- Menunggu
- Diproses
- Selesai

**Data Table**:

| Column | Description |
|--------|-------------|
| ID | Order ID # |
| Nama | Customer name |
| Asrama | Dormitory name |
| Pakaian | Clothing list (truncated with "...") |
| Berat | Weight in kg |
| Status | Badge dengan color coding |
| Tanggal | Created date (d-m-Y format) |
| Aksi | View/Edit/Delete buttons |

**Status Badge Colors**:
- 🔵 Pending/Menunggu: Blue background
- 🟡 Diproses: Yellow background
- 🟢 Selesai: Green background

**Pagination**:
- Show 10 items per page
- Previous/Next buttons
- Page numbers
- Laravel pagination links

#### Access Control
**Mahasiswa (non-admin)**:
- Hanya melihat order milik sendiri
- Edit/Delete hanya untuk order status "Pending"

**Admin**:
- Melihat semua order dari semua user
- Edit/Delete semua order
- Bulk actions tersedia

---

### 3. Order Detail

**Route**: `/orders/{id}`  
**View**: `resources/views/orders/show.blade.php`  
**Access**: Owner atau Admin

#### Deskripsi
Menampilkan detail lengkap dari satu order.

#### Informasi Ditampilkan

**Order Information Card**:
- **Order ID**: #12345
- **Status**: Badge dengan warna
- **Tanggal**: 12 Februari 2026, 19:30

**Customer Information**:
- Nama Lengkap
- Asrama
- (Jika admin view) Email & NIM dari user

**Laundry Details**:
- **Daftar Pakaian**: Full list (not truncated)
- **Berat**: X.XX kg

**Timeline** (optional future feature):
- Created at: timestamp
- Last updated: timestamp
- Status changes history

#### Actions Available

**Untuk Owner (Mahasiswa)**:
- ✏️ Edit (jika status Pending)
- 🗑️ Delete (jika status Pending)
- 🖨️ Print (future feature)

**Untuk Admin**:
- ✏️ Edit (semua status)
- 🗑️ Delete
- 🔄 Quick Status Change
- 🖨️ Print

#### Screenshot

![Order Detail](screenshots/order_detail.png)

---

### 4. Edit Order

**Route**: `/orders/{id}/edit`  
**View**: `resources/views/orders/edit.blade.php`  
**Access**: Owner atau Admin

#### Deskripsi
Form untuk mengedit order yang sudah ada.

#### Form Fields (Pre-filled)

Sama seperti create form, tapi:
- **All fields pre-filled** dengan data existing
- **Status dropdown** (hanya untuk admin):
  - Pending
  - Menunggu
  - Diproses
  - Selesai

#### Access Control

**Mahasiswa**:
- Hanya bisa edit order sendiri
- Hanya bisa edit jika status Pending
- Tidak bisa ubah status

**Admin**:
- Bisa edit semua order
- Bisa ubah status
- Bisa edit meskipun status Diproses/Selesai

#### Screenshot

![Edit Order](screenshots/edit_order.png)

#### Delete Confirmation

```javascript
function confirmDelete() {
    return confirm('Apakah Anda yakin ingin menghapus order ini?');
}
```

---

## 👤 Profile Management

**Route**: `/profile`  
**View**: `resources/views/profile/index.blade.php`  
**Access**: Authenticated users

### Deskripsi
Halaman profil user dengan statistik personal dan riwayat order lengkap.

### Sections

#### 1. Profile Header
- **Profile Photo**: Avatar (upload atau default dari UI Avatars)
- **Name**: Display name
- **Email**: User email
- **NIM**: Nomor Induk Mahasiswa
- **Role Badge**: "Mahasiswa" atau "Admin"

#### 2. Statistics Cards (4 Cards)

| Card | Value | Icon |
|------|-------|------|
| Total Orders | 25 | 📋 |
| Selesai | 20 | ✅ |
| Pending | 5 | ⏳ |
| Total Berat | 45.5 kg | ⚖️ |

**Design**: Grid layout, gradient backgrounds, large numbers

#### 3. Profile Information Form

**Display Fields**:
- Nama Lengkap
- Email
- NIM
- Nomor HP/WhatsApp
- Asrama
- Nomor Kamar
- Program Studi
- Angkatan

**Edit Mode**:
- Klik "Edit Profile" button
- All fields become editable
- Upload foto profil (max 2MB, jpg/png)
- Submit untuk save

#### 4. Riwayat Order Section

**Features**:
- Full table of user's orders
- Search bar (filter own orders)
- Status filter dropdown
- Pagination
- Actions: View/Edit/Delete (dengan authorization check)

**Empty State**:
Jika belum ada order:
```
Anda belum memiliki order.
[+ Buat Order Baru]
```

#### Screenshot

![Profile Page](screenshots/profile_page.png)

### Technical Implementation

```php
public function profile()
{
    $user = Auth::user();
    $stats = $user->getStats(); // Helper method dari User model
    $orders = $user->orders()->latest()->paginate(10);
    
    return view('profile.index', compact('user', 'stats', 'orders'));
}
```

**Update Profile**:
```php
public function updateProfile(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . Auth::id(),
        'nim' => 'nullable|string',
        'phone' => 'nullable|string',
        'dormitory' => 'nullable|string',
        'room_number' => 'nullable|string',
        'program_studi' => 'nullable|string',
        'angkatan' => 'nullable|integer',
        'profile_photo' => 'nullable|image|max:2048',
    ]);
    
    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        $validated['profile_photo'] = $path;
    }
    
    Auth::user()->update($validated);
    
    return back()->with('success', 'Profile updated successfully!');
}
```

---

## 👨‍💼 Admin Dashboard

**Route**: `/orders` atau `/admin`  
**View**: `resources/views/admin/dashboard.blade.php` (atau orders/index dengan admin context)  
**Access**: Admin only

### Deskripsi
Dashboard lengkap untuk admin mengelola semua order dengan analytics dan bulk operations.

### Sections

#### 1. Statistics Overview (4 Cards)

**Cards**:
1. **📊 Total Order Hari Ini**
   - Count: X orders
   - Subtitle: "Pesanan masuk hari ini"
   - Color: Blue gradient

2. **📊 Total Order Minggu Ini**
   - Count: Y orders
   - Subtitle: "7 hari terakhir"
   - Color: Green gradient

3. **📊 Total Order Bulan Ini**
   - Count: Z orders
   - Subtitle: "Bulan berjalan"
   - Color: Purple gradient

4. **⚖️ Total Berat**
   - Weight: W.WW kg
   - Subtitle: "Keseluruhan berat laundry"
   - Color: Orange gradient

#### 2. Clothing Category Analysis

**16 Kategori Pakaian** (grid layout):
1. 👔 Kemeja Putih: 45
2. 👖 Celana Panjang: 38
3. 🧥 Jaket: 12
4. 👕 Kaos Oblong: 67
5. 🩳 Celana Pendek: 29
6. 🧤 Kaos Kaki: 54
7. 🩲 Celana Dalam: 48
8. 👗 Batik: 8
9. 🧥 Jas: 3
10. 👔 Dasi: 2
11. 🧣 Selendang: 1
12. 🎽 Kaos Kutang: 15
13. 🧥 Sweater: 22
14. 🥼 Jas Lab: 11
15. 👚 Baju Olahraga: 33
16. 🥾 Sepatu: 5

**Design**: Small cards dengan icon, nama kategori, dan count

#### 3. Jadwal Penjemputan Table

Display jadwal per hari dalam table format (sama seperti di landing page tapi dengan admin styling).

#### 4. Order Management Table

**Toolbar**:
- **Search Bar**: "Cari berdasarkan nama atau asrama..."
- **Status Filter**: Dropdown (Semua/Pending/Diproses/Selesai)
- **Bulk Actions**:
  - Dropdown: "Pilih Aksi"
    - Update ke Pending
    - Update ke Menunggu
    - Update ke Diproses
    - Update ke Selesai
    - Hapus Terpilih
  - Button: "Terapkan"
- **Export CSV**: Button untuk download

**Table Columns**:
| Column | Features |
|--------|----------|
| ☑️ Checkbox | Select untuk bulk action |
| ID | Order number |
| Nama | Customer name |
| Asrama | Dormitory |
| Pakaian | Truncated list |
| Berat | Weight in kg |
| Status | Badge (clickable untuk quick update) |
| Tanggal | Created date |
| Aksi | View/Edit/Delete icons |

**Table Features**:
- **Select All**: Checkbox di header untuk select all visible items
- **Row Highlighting**: Hover effect
- **Sortable Columns** (future enhancement)
- **Responsive**: Stack pada mobile

#### Screenshot

![Admin Dashboard](screenshots/admin_dashboard.png)

### Bulk Actions Flow

```mermaid
sequenceDiagram
    participant A as Admin
    participant F as Form
    participant C as Controller
    participant DB as Database
    
    A->>F: Select checkboxes
    A->>F: Choose action (dropdown)
    A->>F: Click "Terapkan"
    F->>F: Validate (min 1 selected)
    F->>C: POST /orders/bulk
    C->>C: Validate action & IDs
    C->>DB: Update/Delete whereIn(ids)
    DB->>C: Success
    C->>F: Redirect with success message
    F->>A: Display: "5 orders updated to Selesai"
```

### Quick Status Update (AJAX)

**Feature**: Click status badge untuk langsung ubah status tanpa reload page

```javascript
function quickUpdateStatus(orderId, currentStatus) {
    // Show status options
    const statuses = ['Pending', 'Menunggu', 'Diproses', 'Selesai'];
    const newStatus = prompt(`Update status (current: ${currentStatus}):\n${statuses.join(', ')}`);
    
    if (newStatus && statuses.includes(newStatus)) {
        fetch(`/orders/${orderId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Or update DOM dynamically
            }
        });
    }
}
```

### Export CSV Feature

**Button**: "📥 Export CSV"

**Functionality**:
- Export filtered/searched results
- Include all visible orders (sesuai filter aktif)
- Auto-download dengan filename: `laundry-orders-2026-02-12.csv`

**Columns Exported**:
- ID, Customer, Asrama, Clothing List, Weight, Status, Date, User ID

---

## 🎨 Design System

### Color Palette

**Primary Colors**:
- Indigo: `#4F46E5` (buttons, links)
- Purple: `#7C3AED` (accents)

**Status Colors**:
- Blue: `#3B82F6` (Pending/Menunggu)
- Yellow: `#EAB308` (Diproses)
- Green: `#22C55E` (Selesai)
- Red: `#EF4444` (errors, delete)

**Neutral Colors**:
- Gray scale: 50-900 (Tailwind default)

### Typography

**Font Family**: 
- Sans-serif (Tailwind default: Inter, system fonts)

**Sizes**:
- Heading 1: `text-4xl` (36px)
- Heading 2: `text-3xl` (30px)
- Heading 3: `text-2xl` (24px)
- Body: `text-base` (16px)
- Small: `text-sm` (14px)

### Components

**Buttons**:
```html
<!-- Primary -->
<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">

<!-- Secondary -->
<button class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">

<!-- Danger -->
<button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
```

**Badges**:
```html
<span class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-800">
    Pending
</span>
```

**Cards**:
```html
<div class="bg-white shadow rounded-lg p-6">
    <!-- Content -->
</div>
```

---

## 📱 Responsive Design

### Breakpoints

- **Mobile**: < 640px (1 column)
- **Tablet**: 640px - 1024px (2 columns)
- **Desktop**: > 1024px (3+ columns)

### Mobile Optimizations

**Navigation**:
- Hamburger menu pada mobile
- Slide-out drawer

**Tables**:
- Horizontal scroll dengan overflow
- Atau card layout untuk mobile

**Forms**:
- Full-width inputs
- Stacked labels

**Grid Layouts**:
- Auto-responsive dengan Tailwind grid
- `grid-cols-1 md:grid-cols-2 lg:grid-cols-3`

---

## 🔄 User Flows

### Mahasiswa: Create Order Flow

```mermaid
graph TD
    A[Landing Page] -->|Login| B[Authenticated]
    B -->|Click "Daftar Laundry"| C[Create Order Form]
    C -->|Fill Form| D[Validation]
    D -->|Invalid| C
    D -->|Valid| E[Submit]
    E --> F[Order Created - Status: Pending]
    F --> G[Redirect to Home]
    G --> H[See Order in Recent List]
```

### Admin: Bulk Update Flow

```mermaid
graph TD
    A[Admin Dashboard] -->|View Table| B[Select Orders]
    B -->|Check Checkboxes| C[Choose Bulk Action]
    C -->|Click Terapkan| D[Confirmation]
    D -->|Confirm| E[Process Bulk Action]
    E --> F[Update Database]
    F --> G[Success Message]
    G --> H[Table Refreshed]
```

---

**Last Updated**: February 2026  
**Version**: 1.0  
**Total Screenshots**: 7

