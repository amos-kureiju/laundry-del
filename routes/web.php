<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [OrderController::class, 'welcome'])->name('home');

// Post-login redirect
Route::get('/dashboard', function () {
    return Auth::user()?->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('profile');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin-only Routes (Protected by 'admin' middleware & CSRF)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');
    Route::patch('/admin/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('admin.users.toggleAdmin');
    Route::patch('/admin/issues/{issue}', [AdminController::class, 'updateIssue'])->name('admin.issues.update');

    // Bulk actions & quick AJAX status update (defined before resource)
    Route::post('/orders/bulk', [OrderController::class, 'bulkUpdate'])->name('orders.bulk');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Authenticated Student & Admin Routes
Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}/tag', [OrderController::class, 'tag'])->name('orders.tag');
    Route::post('/orders/{order}/confirm', [OrderController::class, 'confirmReceipt'])->name('orders.confirm');
    Route::post('/orders/{order}/issues', [OrderController::class, 'reportIssue'])->name('orders.issues.store');
    Route::resource('orders', OrderController::class);

    // Profile
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [OrderController::class, 'updateProfile'])->name('profile.update');

    // Notifications
    Route::post('/notifications/read-all', [OrderController::class, 'markAllNotificationsRead'])->name('notifications.readAll');
    Route::get('/notifications/{id}/read', [OrderController::class, 'markNotificationRead'])->name('notifications.read');
});

require __DIR__.'/auth.php';
