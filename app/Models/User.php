<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'nim',
        'phone',
        'room_number',
        'dormitory',
        'program_studi',
        'angkatan',
        'profile_photo',
        'total_orders',
        'total_weight',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'angkatan' => 'integer',
            'total_orders' => 'integer',
            'total_weight' => 'decimal:2',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function orderIssues()
    {
        return $this->hasMany(OrderIssue::class);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function completedOrders()
    {
        return $this->orders()->whereIn('status', ['Selesai', 'Diambil']);
    }

    public function activeOrders()
    {
        return $this->orders()->whereIn('status', ['Dijemput', 'Diantar', 'Ada Masalah', 'Menunggu', 'Pending', 'Diproses']);
    }

    public function getStats(): array
    {
        $row = $this->orders()
            ->selectRaw("
                COUNT(*) as total_orders,
                SUM(CASE WHEN status IN ('Selesai', 'Diambil') THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN status IN ('Dijemput', 'Diantar', 'Ada Masalah', 'Menunggu', 'Pending', 'Diproses') THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN status = 'Diantar' THEN 1 ELSE 0 END) as awaiting_confirmation,
                COALESCE(SUM(weight), 0) as total_weight
            ")
            ->first();

        return [
            'total_orders' => (int) ($row->total_orders ?? 0),
            'completed_orders' => (int) ($row->completed_orders ?? 0),
            'pending_orders' => (int) ($row->pending_orders ?? 0),
            'awaiting_confirmation' => (int) ($row->awaiting_confirmation ?? 0),
            'total_weight' => (float) ($row->total_weight ?? 0),
        ];
    }

    public function getProfilePhotoUrl(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1d4ed8&color=fff&size=128';
    }
}
