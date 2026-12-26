<?php

namespace App\Models;

use App\Notifications\OrderStatusChanged;
use App\Support\LaundryCatalog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'user_id',
        'customer_name',
        'dormitory',
        'room_number',
        'clothing_list',
        'clothing_items',
        'notes',
        'weight',
        'status',
        'expected_delivery_at',
        'delivered_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'clothing_items' => 'array',
            'weight' => 'decimal:2',
            'expected_delivery_at' => 'date',
            'delivered_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->tracking_code)) {
                $order->tracking_code = self::generateTrackingCode();
            }
            $order->status = LaundryCatalog::normalizeStatus((string) ($order->status ?: 'Dijemput'));

            if (empty($order->expected_delivery_at)) {
                $baseDate = $order->created_at ? $order->created_at->copy() : now();
                $order->expected_delivery_at = $baseDate->addDay()->toDateString();
            }
        });

        static::created(function (Order $order) {
            $order->statusHistories()->create([
                'changed_by' => $order->user_id,
                'from_status' => null,
                'to_status' => $order->status,
                'note' => 'Order laundry terdaftar. Target antar kembali: ' . ($order->expected_delivery_at?->format('d M Y') ?? 'H+1') . ' sore s/d 20:00 WIB.',
            ]);
        });
    }

    public static function generateTrackingCode(): string
    {
        $prefix = 'LD-' . now()->format('ymd') . '-';
        do {
            $code = $prefix . strtoupper(Str::random(4));
        } while (self::where('tracking_code', $code)->exists());

        return $code;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at', 'asc')->orderBy('id', 'asc');
    }

    public function issues()
    {
        return $this->hasMany(OrderIssue::class)->latest();
    }

    public function openIssues()
    {
        return $this->hasMany(OrderIssue::class)->where('status', '!=', 'Terselesaikan');
    }

    public function normalizedStatus(): string
    {
        return LaundryCatalog::normalizeStatus((string) $this->status);
    }

    public function statusMeta(): array
    {
        return LaundryCatalog::statusMeta((string) $this->status);
    }

    public function structuredItems(): array
    {
        return LaundryCatalog::extractOrderItems($this);
    }

    public function totalItemsCount(): int
    {
        return array_sum($this->structuredItems());
    }

    /**
     * Overdue = still in 'Dijemput' past its H+1 expected delivery date.
     */
    public function isOverdue(): bool
    {
        return $this->normalizedStatus() === 'Dijemput'
            && $this->expected_delivery_at !== null
            && $this->expected_delivery_at->lt(today());
    }

    /**
     * Due today = still in 'Dijemput' and scheduled to be delivered today (sore s/d 20:00).
     */
    public function isDueToday(): bool
    {
        return $this->normalizedStatus() === 'Dijemput'
            && $this->expected_delivery_at !== null
            && $this->expected_delivery_at->isToday();
    }

    public function canBeEditedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->user_id === $user->id
            && $this->normalizedStatus() === 'Dijemput'
            && $this->created_at?->isToday();
    }

    public function canBeConfirmedBy(User $user): bool
    {
        return $this->user_id === $user->id
            && in_array($this->normalizedStatus(), ['Diantar', 'Dijemput'], true);
    }

    public function transitionStatus(string $newStatus, ?User $actor = null, ?string $note = null, bool $notify = true): bool
    {
        $oldStatus = $this->normalizedStatus();
        $normalizedNew = LaundryCatalog::normalizeStatus($newStatus);

        if ($oldStatus === $normalizedNew && $this->status === $normalizedNew) {
            return false;
        }

        $updates = ['status' => $normalizedNew];
        if ($normalizedNew === 'Diantar' && !$this->delivered_at) {
            $updates['delivered_at'] = now();
        }
        if ($normalizedNew === 'Selesai' && !$this->confirmed_at) {
            $updates['confirmed_at'] = now();
        }

        $this->update($updates);

        $this->statusHistories()->create([
            'changed_by' => $actor?->id,
            'from_status' => $oldStatus,
            'to_status' => $normalizedNew,
            'note' => $note ?: LaundryCatalog::statusMeta($normalizedNew)['description'],
        ]);

        if ($notify && $this->user && (!$actor || $actor->id !== $this->user_id)) {
            $this->user->notify(new OrderStatusChanged($this, $oldStatus, $normalizedNew));
        }

        return true;
    }

    /**
     * Find same-day orders with overlapping clothing categories to help admin
     * trace swapped or missing garments across bags.
     */
    public function potentialSwapMatches(array $affectedKeys = [], int $limit = 5): Collection
    {
        $targetKeys = !empty($affectedKeys) ? $affectedKeys : array_keys($this->structuredItems());
        if (empty($targetKeys) || !$this->created_at) {
            return collect();
        }

        $sameDayOrders = self::with('user:id,name,nim,phone')
            ->where('id', '!=', $this->id)
            ->whereDate('created_at', $this->created_at->toDateString())
            ->get();

        return $sameDayOrders
            ->map(function (Order $candidate) use ($targetKeys) {
                $candidateItems = $candidate->structuredItems();
                $overlap = array_values(array_intersect($targetKeys, array_keys($candidateItems)));
                if (empty($overlap)) {
                    return null;
                }

                $sameDorm = $candidate->dormitory === $this->dormitory;
                return [
                    'order' => $candidate,
                    'same_dorm' => $sameDorm,
                    'overlap_keys' => $overlap,
                    'score' => count($overlap) * 10 + ($sameDorm ? 50 : 0),
                ];
            })
            ->filter()
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }
}
