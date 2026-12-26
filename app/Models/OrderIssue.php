<?php

namespace App\Models;

use App\Support\LaundryCatalog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'issue_type',
        'affected_items',
        'description',
        'photo_path',
        'status',
        'admin_resolution',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'affected_items' => 'array',
            'resolved_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function typeMeta(): array
    {
        return LaundryCatalog::issueTypeMeta($this->issue_type);
    }

    public function statusMeta(): array
    {
        return LaundryCatalog::issueStatusMeta($this->status);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    public function isResolved(): bool
    {
        return $this->status === 'Terselesaikan';
    }
}
