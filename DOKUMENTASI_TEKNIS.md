# 🔧 Dokumentasi Teknis - Laundry Del

**Technical Documentation untuk Sistem Manajemen Laundry Asrama IT Del**

Dokumentasi lengkap tentang arsitektur, database design, API, dan implementasi teknis.

---

## 📑 Daftar Isi

- [Arsitektur Sistem](#-arsitektur-sistem)
- [Database Design](#-database-design)
- [API Documentation](#-api-documentation)
- [Features Implementation](#-features-implementation)
- [Security](#-security)
- [Performance Optimization](#-performance-optimization)

---

## 🏗️ Arsitektur Sistem

### MVC Pattern dengan Laravel

Laundry Del menggunakan arsitektur **Model-View-Controller (MVC)** yang merupakan pattern default Laravel:

```mermaid
graph TB
    User[User/Browser] -->|HTTP Request| Router[Router]
    Router -->|Route Matching| Controller[Controller]
    Controller -->|Query/Manipulate| Model[Model - Eloquent ORM]
    Model -->|Database Query| DB[(MySQL Database)]
    DB -->|Data| Model
    Model -->|Data| Controller
    Controller -->|Pass Data| View[View - Blade Templates]
    View -->|HTML Response| User
    
    Controller -->|API Response| API[JSON API Response]
    API -->|JSON| User
```

### Layer Architecture

```
┌─────────────────────────────────────┐
│      Presentation Layer             │
│  (Blade Views + Tailwind CSS)       │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│      Application Layer              │
│  (Controllers + Requests)           │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│      Business Logic Layer           │
│  (Models + Services)                │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│      Data Access Layer              │
│  (Eloquent ORM + Migrations)        │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│      Database Layer                 │
│  (MySQL)                            │
└─────────────────────────────────────┘
```

### Request Lifecycle

```mermaid
sequenceDiagram
    participant U as User
    participant R as Router
    participant M as Middleware
    participant C as Controller
    participant Mo as Model
    participant DB as Database
    participant V as View
    
    U->>R: HTTP Request
    R->>M: Route Matched
    M->>M: Auth Check
    M->>C: Authorized
    C->>Mo: Query Data
    Mo->>DB: Eloquent Query
    DB->>Mo: Result Set
    Mo->>C: Collection
    C->>V: Pass Data
    V->>U: HTML Response
```

### Directory Structure

```
laundry-del/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   └── OrderApiController.php    # API endpoints
│   │   │   ├── AdminController.php           # Admin dashboard logic
│   │   │   ├── OrderController.php           # CRUD operations
│   │   │   └── Controller.php                # Base controller
│   │   ├── Middleware/
│   │   │   └── Authenticate.php              # Auth middleware
│   │   └── Requests/
│   │       └── ProfileUpdateRequest.php      # Form validation
│   ├── Models/
│   │   ├── User.php                          # User model
│   │   └── Order.php                         # Order model
│   └── Providers/
│       └── AppServiceProvider.php            # Service providers
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2025_11_28_122220_create_orders_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   │   └── dashboard.blade.php           # Admin dashboard view
│   │   ├── orders/
│   │   │   ├── create.blade.php              # Create form
│   │   │   ├── edit.blade.php                # Edit form
│   │   │   ├── index.blade.php               # List view
│   │   │   └── show.blade.php                # Detail view
│   │   ├── profile/
│   │   │   └── index.blade.php               # Profile page
│   │   ├── layouts/
│   │   │   ├── app.blade.php                 # Main layout
│   │   │   └── navigation.blade.php          # Nav component
│   │   └── welcome.blade.php                 # Landing page
│   ├── css/
│   │   └── app.css                           # Tailwind imports
│   └── js/
│       └── app.js                            # Alpine.js entry
├── routes/
│   ├── web.php                               # Web routes
│   ├── api.php                               # API routes
│   └── auth.php                              # Auth routes (Breeze)
├── public/
│   ├── index.php                             # Entry point
│   └── build/                                # Compiled assets
├── storage/
│   ├── app/                                  # File uploads
│   ├── framework/                            # Cache, sessions
│   └── logs/                                 # Application logs
├── config/
│   ├── app.php                               # App config
│   ├── database.php                          # DB config
│   └── auth.php                              # Auth config
├── .env                                      # Environment variables
├── composer.json                             # PHP dependencies
└── package.json                              # JS dependencies
```

---

## 🗄️ Database Design

### ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "has many"
    
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        boolean is_admin
        string nim
        string phone
        string dormitory
        string room_number
        string program_studi
        integer angkatan
        string profile_photo
        integer total_orders
        decimal total_weight
        timestamp created_at
        timestamp updated_at
    }
    
    ORDERS {
        bigint id PK
        bigint user_id FK
        string customer_name
        string dormitory
        text clothing_list
        decimal weight
        string status
        timestamp created_at
        timestamp updated_at
    }
```

### Tabel: `users`

**Deskripsi**: Menyimpan data pengguna (mahasiswa dan admin)

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `id` | BIGINT UNSIGNED | NO | AUTO_INCREMENT | Primary key |
| `name` | VARCHAR(255) | NO | - | Nama lengkap |
| `email` | VARCHAR(255) | NO | - | Email (unique) |
| `email_verified_at` | TIMESTAMP | YES | NULL | Email verification |
| `password` | VARCHAR(255) | NO | - | Hashed password |
| `is_admin` | BOOLEAN | NO | 0 | Role flag |
| `nim` | VARCHAR(255) | YES | NULL | Nomor Induk Mahasiswa |
| `phone` | VARCHAR(255) | YES | NULL | Nomor telepon |
| `dormitory` | VARCHAR(255) | YES | NULL | Nama asrama |
| `room_number` | VARCHAR(255) | YES | NULL | Nomor kamar |
| `program_studi` | VARCHAR(255) | YES | NULL | Jurusan/prodi |
| `angkatan` | INTEGER | YES | NULL | Tahun masuk |
| `profile_photo` | VARCHAR(255) | YES | NULL | Path foto profil |
| `total_orders` | INTEGER | YES | 0 | Cached total orders |
| `total_weight` | DECIMAL(10,2) | YES | 0 | Cached total weight |
| `remember_token` | VARCHAR(100) | YES | NULL | Session token |
| `created_at` | TIMESTAMP | YES | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | YES | NULL | Waktu diupdate |

**Indexes:**
- PRIMARY KEY: `id`
- UNIQUE KEY: `email`
- INDEX: `is_admin` (untuk filtering cepat)

**Migration Code:**
```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->boolean('is_admin')->default(0);
    $table->string('nim')->nullable();
    $table->string('phone')->nullable();
    $table->string('dormitory')->nullable();
    $table->string('room_number')->nullable();
    $table->string('program_studi')->nullable();
    $table->integer('angkatan')->nullable();
    $table->string('profile_photo')->nullable();
    $table->integer('total_orders')->default(0);
    $table->decimal('total_weight', 10, 2)->default(0);
    $table->rememberToken();
    $table->timestamps();
});
```

### Tabel: `orders`

**Deskripsi**: Menyimpan data pesanan laundry

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `id` | BIGINT UNSIGNED | NO | AUTO_INCREMENT | Primary key |
| `user_id` | BIGINT UNSIGNED | NO | - | Foreign key ke users |
| `customer_name` | VARCHAR(255) | NO | - | Nama pemesan |
| `dormitory` | VARCHAR(255) | NO | - | Asrama |
| `clothing_list` | TEXT | NO | - | Daftar pakaian |
| `weight` | DECIMAL(8,2) | NO | - | Berat (kg) |
| `status` | VARCHAR(255) | NO | 'Pending' | Status order |
| `created_at` | TIMESTAMP | YES | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | YES | NULL | Waktu diupdate |

**Indexes:**
- PRIMARY KEY: `id`
- FOREIGN KEY: `user_id` REFERENCES `users(id)` ON DELETE CASCADE
- INDEX: `status` (untuk filtering)
- INDEX: `created_at` (untuk sorting)

**Status Values:**
- `Pending` / `Menunggu`: Order baru, menunggu pickup
- `Diproses`: Sedang dicuci
- `Selesai`: Sudah selesai, siap diambil

**Migration Code:**
```php
Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('customer_name');
    $table->string('dormitory');
    $table->text('clothing_list');
    $table->decimal('weight', 8, 2);
    $table->string('status')->default('Pending');
    $table->timestamps();
});
```

### Relasi Database

#### One-to-Many: Users → Orders

**User Model (app/Models/User.php):**
```php
public function orders()
{
    return $this->hasMany(Order::class);
}
```

**Order Model (app/Models/Order.php):**
```php
public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}
```

**Usage Example:**
```php
// Get all orders dari satu user
$user = User::find(1);
$orders = $user->orders; // Collection of Order

// Get user dari satu order
$order = Order::find(1);
$userName = $order->user->name; // String
```

---

## 🔌 API Documentation

### Base URL
```
Development: http://localhost:8000/api
Production: https://your-domain.com/api
```

### Authentication
Saat ini API tidak memerlukan authentication token (public access). Untuk production, disarankan implement:
- Laravel Sanctum untuk token-based auth
- API Key validation
- Rate limiting

### Standard Response Format

**Success Response:**
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

**Error Response:**
```json
{
  "success": false,
  "message": "Error message",
  "errors": { ... }
}
```

### Endpoints

#### 1. GET /api/orders
**Deskripsi**: Mengambil daftar semua order dengan pagination

**Query Parameters:**
- `search` (string, optional): Search by name or dormitory
- `status` (string, optional): Filter by status
- `per_page` (integer, optional): Items per page (default: 10)
- `page` (integer, optional): Page number

**Request Example:**
```bash
GET /api/orders?search=amos&status=Pending&per_page=5
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Daftar pesanan berhasil diambil",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "customer_name": "Amos Bakkara",
        "dormitory": "Asrama Marie Curie",
        "clothing_list": "2 Kemeja Putih, 3 Celana",
        "weight": "2.50",
        "status": "Pending",
        "created_at": "2026-02-12T10:00:00.000000Z",
        "updated_at": "2026-02-12T10:00:00.000000Z"
      }
    ],
    "first_page_url": "http://localhost:8000/api/orders?page=1",
    "from": 1,
    "last_page": 3,
    "per_page": 10,
    "to": 10,
    "total": 25
  }
}
```

---

#### 2. POST /api/orders
**Deskripsi**: Membuat order baru

**Request Body:**
```json
{
  "user_id": 1,
  "customer_name": "John Doe",
  "dormitory": "Asrama Nikola Tesla",
  "clothing_list": "3 Kemeja Putih, 2 Celana Panjang",
  "weight": 3.5,
  "status": "Pending"
}
```

**Validation Rules:**
- `user_id`: required, exists in users table
- `customer_name`: required, string, max 255
- `dormitory`: required, string
- `clothing_list`: required, string, min 5 characters
- `weight`: required, numeric, min 0.1
- `status`: optional, in:Pending,Menunggu,Diproses,Selesai

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Pesanan berhasil dibuat",
  "data": {
    "id": 26,
    "user_id": 1,
    "customer_name": "John Doe",
    "dormitory": "Asrama Nikola Tesla",
    "clothing_list": "3 Kemeja Putih, 2 Celana Panjang",
    "weight": "3.50",
    "status": "Pending",
    "created_at": "2026-02-12T12:00:00.000000Z",
    "updated_at": "2026-02-12T12:00:00.000000Z"
  }
}
```

**Error Response (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "Validasi gagal",
  "errors": {
    "customer_name": ["The customer name field is required."],
    "weight": ["The weight must be at least 0.1."]
  }
}
```

---

#### 3. GET /api/orders/{id}
**Deskripsi**: Mengambil detail satu order beserta relasi user

**Request Example:**
```bash
GET /api/orders/1
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Detail pesanan",
  "data": {
    "id": 1,
    "user_id": 1,
    "customer_name": "Amos Bakkara",
    "dormitory": "Asrama Marie Curie",
    "clothing_list": "2 Kemeja Putih, 3 Celana",
    "weight": "2.50",
    "status": "Diproses",
    "created_at": "2026-02-12T10:00:00.000000Z",
    "updated_at": "2026-02-12T11:30:00.000000Z",
    "user": {
      "id": 1,
      "name": "Amos Bakkara",
      "email": "amos@student.del.ac.id",
      "nim": "11S21001"
    }
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Pesanan tidak ditemukan"
}
```

---

#### 4. PUT/PATCH /api/orders/{id}
**Deskripsi**: Mengupdate order yang sudah ada

**Request Body (partial update allowed):**
```json
{
  "status": "Selesai",
  "weight": 3.2
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Pesanan berhasil diupdate",
  "data": {
    "id": 1,
    "user_id": 1,
    "customer_name": "Amos Bakkara",
    "dormitory": "Asrama Marie Curie",
    "clothing_list": "2 Kemeja Putih, 3 Celana",
    "weight": "3.20",
    "status": "Selesai",
    "created_at": "2026-02-12T10:00:00.000000Z",
    "updated_at": "2026-02-12T13:00:00.000000Z"
  }
}
```

---

#### 5. DELETE /api/orders/{id}
**Deskripsi**: Menghapus order (hard delete)

**Request Example:**
```bash
DELETE /api/orders/1
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Pesanan berhasil dihapus"
}
```

---

## ⚙️ Features Implementation

### 1. Authentication & Authorization

**Technology**: Laravel Breeze (Blade + Tailwind)

**Auth Routes (routes/auth.php):**
```php
Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::get('/login', [AuthenticatedSessionController::class, 'create']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
```

**Middleware Protection:**
```php
// routes/web.php
Route::middleware('auth')->group(function () {
    Route::resource('orders', OrderController::class);
    Route::get('/profile', [OrderController::class, 'profile']);
});
```

**Role Check (User Model):**
```php
public function isAdmin(): bool
{
    return $this->is_admin == 1;
}
```

**Authorization in Controller:**
```php
public function edit(Order $order)
{
    // Only admin or owner can edit
    if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('orders.edit', compact('order'));
}
```

---

### 2. CRUD Operations

**Controller: OrderController.php**

#### Create
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string|max:255',
        'dormitory' => 'required|string',
        'clothing_list' => 'required|string|min:5',
        'weight' => 'required|numeric|min:0.1',
    ]);
    
    $order = Order::create([
        'user_id' => Auth::id(),
        'customer_name' => $validated['customer_name'],
        'dormitory' => $validated['dormitory'],
        'clothing_list' => $validated['clothing_list'],
        'weight' => $validated['weight'],
        'status' => 'Pending',
    ]);
    
    return redirect()->route('home')
        ->with('success', 'Order berhasil dibuat!');
}
```

#### Read with Search & Filter
```php
public function index(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status');
    
    $orders = Order::query()
        ->when($search, function($query) use ($search) {
            $query->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('dormitory', 'like', "%{$search}%");
        })
        ->when($status, function($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10);
    
    return view('orders.index', compact('orders'));
}
```

#### Update
```php
public function update(Request $request, Order $order)
{
    // Authorization check
    if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
        abort(403);
    }
    
    $validated = $request->validate([
        'customer_name' => 'required|string|max:255',
        'dormitory' => 'required|string',
        'clothing_list' => 'required|string',
        'weight' => 'required|numeric|min:0.1',
        'status' => 'required|in:Pending,Menunggu,Diproses,Selesai',
    ]);
    
    $order->update($validated);
    
    return redirect()->route('orders.index')
        ->with('success', 'Order berhasil diupdate!');
}
```

#### Delete
```php
public function destroy(Order $order)
{
    if (!Auth::user()->isAdmin() && $order->user_id !== Auth::id()) {
        abort(403);
    }
    
    $order->delete();
    
    return redirect()->route('orders.index')
        ->with('success', 'Order berhasil dihapus!');
}
```

---

### 3. Bulk Operations

**Implementation:**
```php
public function bulkUpdate(Request $request)
{
    $action = $request->action;
    $orderIds = $request->order_ids;
    
    if (!$orderIds || count($orderIds) == 0) {
        return back()->with('error', 'Pilih minimal satu order');
    }
    
    if ($action === 'delete') {
        Order::whereIn('id', $orderIds)->delete();
        $message = count($orderIds) . ' orders berhasil dihapus';
    } elseif (in_array($action, ['Pending', 'Diproses', 'Selesai'])) {
        Order::whereIn('id', $orderIds)->update(['status' => $action]);
        $message = count($orderIds) . ' orders diupdate ke ' . $action;
    }
    
    return back()->with('success', $message);
}
```

**JavaScript (Blade):**
```javascript
function confirmBulkAction() {
    const action = document.querySelector('[name="action"]').value;
    const  checkboxes = document.querySelectorAll('input[name="order_ids[]"]:checked');
    
    if (checkboxes.length === 0) {
        alert('Pilih minimal satu order');
        return false;
    }
    
    if (action === 'delete') {
        return confirm(`Hapus ${checkboxes.length} orders?`);
    }
    
    return true;
}
```

---

### 4. Clothing Analysis

**Admin Controller Method:**
```php
private function analyzeClothing($orders)
{
    $categories = [
        'Kemeja Putih' => 0,
        'Celana Panjang Kain' => 0,
        'Jaket' => 0,
        'Kaos Oblong' => 0,
        'Celana Pendek' => 0,
        // ... 11 more categories
    ];
    
    foreach ($orders as $order) {
        $clothingList = strtolower($order->clothing_list);
        
        foreach ($categories as $category => $count) {
            $pattern = '/' . strtolower($category) . '/';
            if (preg_match($pattern, $clothingList)) {
                $categories[$category]++;
            }
        }
    }
    
    return $categories;
}
```

---

### 5. CSV Export

**Implementation:**
```php
public function export(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status');
    
    $orders = Order::with('user')
        ->when($search, function($q) use ($search) {
            $q->where('customer_name', 'like', "%{$search}%");
        })
        ->when($status, function($q) use ($status) {
            $q->where('status', $status);
        })
        ->get();
    
    $filename = 'laundry-orders-' . date('Y-m-d') . '.csv';
    
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];
    
    $callback = function() use ($orders) {
        $file = fopen('php://output', 'w');
        
        // Header
        fputcsv($file, ['ID', 'Customer', 'Asrama', 'Clothing', 'Weight', 'Status', 'Date']);
        
        // Data rows
        foreach ($orders as $order) {
            fputcsv($file, [
                $order->id,
                $order->customer_name,
                $order->dormitory,
                $order->clothing_list,
                $order->weight,
                $order->status,
                $order->created_at->format('Y-m-d H:i'),
            ]);
        }
        
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
}
```

---

## 🔒 Security

### 1. Password Security
- Automatic hashing dengan bcrypt (Laravel default)
- Min 8 characters validation
- Never store plain text passwords

```php
protected function casts(): array
{
    return [
        'password' => 'hashed',
    ];
}
```

### 2. CSRF Protection
- Token di semua forms
- Automatic validation oleh middleware

```blade
<form method="POST">
    @csrf
    <!-- form fields -->
</form>
```

### 3. SQL Injection Prevention
- Eloquent ORM dengan prepared statements
- Validation pada input

### 4. XSS Protection
- Blade templating auto-escape output
- Use `{!! !!}` hanya untuk trusted HTML

```blade
{{ $user->name }}  <!-- Auto-escaped -->
{!! $html !!}      <!-- Raw output, dangerous! -->
```

### 5. Mass Assignment Protection
```php
protected $fillable = [
    'customer_name',
    'dormitory',
    'clothing_list',
    'weight',
    'status',
];
```

---

## ⚡ Performance Optimization

### 1. Database Indexing
```php
// Migration
$table->index('status');
$table->index('created_at');
$table->index(['user_id', 'status']); // Composite index
```

### 2. Eager Loading
```php
// Avoid N+1 queries
$orders = Order::with('user')->paginate(10);

// Instead of:
$orders = Order::all();
foreach ($orders as $order) {
    echo $order->user->name; // N+1 problem!
}
```

### 3. Pagination
```php
// Always paginate large datasets
$orders = Order::latest()->paginate(10);
```

### 4. Query Optimization
```php
// Use when() untuk conditional queries
$query = Order::query();

if ($search) {
    $query->where('customer_name', 'like', "%{$search}%");
}

$results = $query->get();
```

### 5. Caching (Future Enhancement)
```php
// Cache frequently accessed data
$stats = Cache::remember('admin.stats', 300, function() {
    return [
        'total_today' => Order::whereDate('created_at', today())->count(),
        'total_week' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
    ];
});
```

---

## 🧪 Testing

### Example Unit Test
```php
// tests/Unit/OrderTest.php
public function test_order_belongs_to_user()
{
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    
    $this->assertEquals($user->id, $order->user->id);
}
```

### Example Feature Test
```php
// tests/Feature/OrderControllerTest.php
public function test_authenticated_user_can_create_order()
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)->post('/orders', [
        'customer_name' => 'Test User',
        'dormitory' => 'Test Dorm',
        'clothing_list' => '2 Kemeja, 1 Celana',
        'weight' => 2.5,
    ]);
    
    $response->assertRedirect();
    $this->assertDatabaseHas('orders', [
        'customer_name' => 'Test User',
    ]);
}
```

---

## 📦 Deployment

### Environment Setup
```bash
# .env production
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=laundry_del
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

### Optimization Commands
```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

---

## 📚 Tech Stack Summary

| Component | Technology | Version |
|-----------|------------|---------|
| Backend Framework | Laravel | 12 |
| PHP | PHP | 8.2+ |
| Database | MySQL | 8.0+ |
| Frontend | Blade + Tailwind CSS | 3.x |
| Authentication | Laravel Breeze | Latest |
| Build Tool | Vite | 5.x |
| JavaScript | Alpine.js | 3.x |

---

**Last Updated**: February 2026  
**Version**: 1.0
