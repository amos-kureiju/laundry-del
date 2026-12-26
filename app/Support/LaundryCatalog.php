<?php

namespace App\Support;

use App\Models\Order;

class LaundryCatalog
{
    public const MAX_WEIGHT_KG = 5.0;
    public const OPERATING_HOURS = '16:00 - 20:00 WIB (Sore s/d Jam 8 Malam)';

    public const STATUSES = [
        'Dijemput' => [
            'label' => 'Dijemput',
            'step' => 1,
            'description' => 'Terdaftar & dijadwalkan/dijemput sore s/d 20:00 WIB. Target antar kembali besok sore (H+1).',
            'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
            'dot' => 'bg-blue-500',
            'solid' => 'bg-blue-600 text-white',
        ],
        'Diantar' => [
            'label' => 'Diantar',
            'step' => 2,
            'description' => 'Laundry sudah diantar kembali ke asrama. Mohon cek isi pakaian & konfirmasi kesesuaian.',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dot' => 'bg-amber-500',
            'solid' => 'bg-amber-500 text-white',
        ],
        'Selesai' => [
            'label' => 'Selesai',
            'step' => 3,
            'description' => 'Mahasiswa telah memeriksa dan mengonfirmasi seluruh isi pakaian lengkap & sesuai.',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot' => 'bg-emerald-500',
            'solid' => 'bg-emerald-600 text-white',
        ],
        'Ada Masalah' => [
            'label' => 'Ada Masalah',
            'step' => 2,
            'description' => 'Terdapat laporan kendala (belum diantar / pakaian kurang / tertukar / rusak) yang sedang ditangani.',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
            'dot' => 'bg-rose-500',
            'solid' => 'bg-rose-600 text-white',
        ],
    ];

    public const ISSUE_TYPES = [
        'belum_diantar' => [
            'label' => 'Belum Diantar / Terlambat (Lewat H+1)',
            'short' => 'Belum Diantar',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
            'hint' => 'Laundry belum sampai di asrama padahal sudah melewati jadwal antar keesokan harinya.',
        ],
        'pakaian_kurang' => [
            'label' => 'Pakaian Kurang / Hilang',
            'short' => 'Pakaian Kurang',
            'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            'hint' => 'Jumlah atau jenis pakaian yang diterima lebih sedikit daripada catatan saat drop.',
        ],
        'pakaian_tertukar' => [
            'label' => 'Pakaian Tertukar (Bukan Milik Saya)',
            'short' => 'Pakaian Tertukar',
            'badge' => 'bg-purple-50 text-purple-700 border-purple-200',
            'hint' => 'Ada pakaian mahasiswa lain di dalam laundry bag atau pakaian Anda tertukar.',
        ],
        'rusak_kotor' => [
            'label' => 'Rusak / Luntur / Masih Kotor',
            'short' => 'Rusak / Kotor',
            'badge' => 'bg-slate-100 text-slate-700 border-slate-300',
            'hint' => 'Kondisi pakaian luntur, sobek, masih lembap/kotor, atau masalah kualitas lainnya.',
        ],
    ];

    public const ISSUE_STATUSES = [
        'Terbuka' => [
            'label' => 'Terbuka',
            'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
        ],
        'Ditangani' => [
            'label' => 'Sedang Ditangani',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
        ],
        'Terselesaikan' => [
            'label' => 'Terselesaikan',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        ],
    ];

    public const DORMITORIES = [
        'Asrama Marie Curie' => [
            'short' => 'MC',
            'name' => 'Marie Curie',
            'days' => [1, 4],
            'schedule' => 'Senin & Kamis',
            'delivery_schedule' => 'Selasa & Jumat (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Lovelace' => [
            'short' => 'LV',
            'name' => 'Lovelace',
            'days' => [1, 4],
            'schedule' => 'Senin & Kamis',
            'delivery_schedule' => 'Selasa & Jumat (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Nikola Tesla' => [
            'short' => 'NT',
            'name' => 'Nikola Tesla',
            'days' => [2, 5],
            'schedule' => 'Selasa & Jumat',
            'delivery_schedule' => 'Rabu & Sabtu (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Max Planck' => [
            'short' => 'MP',
            'name' => 'Max Planck',
            'days' => [2, 5],
            'schedule' => 'Selasa & Jumat',
            'delivery_schedule' => 'Rabu & Sabtu (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Simon Laplace' => [
            'short' => 'SL',
            'name' => 'Simon Laplace',
            'days' => [2, 5],
            'schedule' => 'Selasa & Jumat',
            'delivery_schedule' => 'Rabu & Sabtu (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Archimedes' => [
            'short' => 'AR',
            'name' => 'Archimedes',
            'days' => [3, 6],
            'schedule' => 'Rabu & Sabtu',
            'delivery_schedule' => 'Kamis & Minggu (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
        'Asrama Louise Pasteur' => [
            'short' => 'LP',
            'name' => 'Louise Pasteur',
            'days' => [3, 6],
            'schedule' => 'Rabu & Sabtu',
            'delivery_schedule' => 'Kamis & Minggu (H+1)',
            'time' => 'Sore s/d 20:00 WIB',
        ],
    ];

    public const PICKUP_GROUPS = [
        [
            'day' => 'Senin & Kamis',
            'delivery_day' => 'Antar: Selasa & Jumat (H+1)',
            'short' => 'Sen/Kam',
            'days' => [1, 4],
            'dorms' => ['Asrama Marie Curie', 'Asrama Lovelace'],
            'label' => 'Marie Curie & Lovelace',
            'time' => '16:00 - 20:00 WIB',
        ],
        [
            'day' => 'Selasa & Jumat',
            'delivery_day' => 'Antar: Rabu & Sabtu (H+1)',
            'short' => 'Sel/Jum',
            'days' => [2, 5],
            'dorms' => ['Asrama Nikola Tesla', 'Asrama Max Planck', 'Asrama Simon Laplace'],
            'label' => 'Tesla, Planck & Simon Laplace',
            'time' => '16:00 - 20:00 WIB',
        ],
        [
            'day' => 'Rabu & Sabtu',
            'delivery_day' => 'Antar: Kamis & Minggu (H+1)',
            'short' => 'Rab/Sab',
            'days' => [3, 6],
            'dorms' => ['Asrama Archimedes', 'Asrama Louise Pasteur'],
            'label' => 'Archimedes & Pasteur',
            'time' => '16:00 - 20:00 WIB',
        ],
    ];

    public const CLOTHING_CATEGORIES = [
        'kemeja_putih' => [
            'label' => 'Kemeja Putih',
            'group' => 'Atasan',
            'est_weight' => 0.25,
            'pattern' => 'kemeja\s*putih',
        ],
        'kemeja_berwarna' => [
            'label' => 'Kemeja Berwarna',
            'group' => 'Atasan',
            'est_weight' => 0.25,
            'pattern' => 'kemeja\s*berwarna|kemeja\s*warna',
        ],
        'kaos_berkerah' => [
            'label' => 'Kaos Berkerah',
            'group' => 'Atasan',
            'est_weight' => 0.22,
            'pattern' => 'kaos\s*berkerah|polo',
        ],
        'kaos_oblong' => [
            'label' => 'Kaos Oblong',
            'group' => 'Atasan',
            'est_weight' => 0.18,
            'pattern' => '(?:kaos\s*oblong|kaos|t-?shirt)(?!\s*kaki)(?!\s*kutang)(?!\s*berkerah)',
        ],
        'rompi_vest' => [
            'label' => 'Rompi / Vest',
            'group' => 'Atasan',
            'est_weight' => 0.30,
            'pattern' => 'rompi|vest',
        ],
        'jaket_sweater' => [
            'label' => 'Jaket / Sweater',
            'group' => 'Atasan',
            'est_weight' => 0.55,
            'pattern' => 'jaket|sweater|hoodie|jacket',
        ],
        'celana_panjang' => [
            'label' => 'Celana Panjang',
            'group' => 'Bawahan',
            'est_weight' => 0.45,
            'pattern' => 'celana\s*panjang|celana\s*dasar|jeans',
        ],
        'celana_pendek' => [
            'label' => 'Celana Pendek',
            'group' => 'Bawahan',
            'est_weight' => 0.22,
            'pattern' => 'celana\s*pendek|short',
        ],
        'rok' => [
            'label' => 'Rok',
            'group' => 'Bawahan',
            'est_weight' => 0.28,
            'pattern' => 'rok|skirt',
        ],
        'sarung' => [
            'label' => 'Sarung',
            'group' => 'Bawahan',
            'est_weight' => 0.30,
            'pattern' => 'sarung',
        ],
        'handuk' => [
            'label' => 'Handuk',
            'group' => 'Linen & Lainnya',
            'est_weight' => 0.45,
            'pattern' => 'handuk|towel',
        ],
        'sprei' => [
            'label' => 'Sprei',
            'group' => 'Linen & Lainnya',
            'est_weight' => 0.60,
            'pattern' => 'sprei|seprai|bed\s*sheet',
        ],
        'selimut' => [
            'label' => 'Selimut',
            'group' => 'Linen & Lainnya',
            'est_weight' => 0.90,
            'pattern' => 'selimut|blanket',
        ],
        'kaos_kaki' => [
            'label' => 'Kaos Kaki (Pasang)',
            'group' => 'Dalam & Aksesoris',
            'est_weight' => 0.06,
            'pattern' => 'kaos\s*kaki|kaus\s*kaki|sock',
        ],
        'pakaian_dalam' => [
            'label' => 'Pakaian Dalam',
            'group' => 'Dalam & Aksesoris',
            'est_weight' => 0.07,
            'pattern' => 'pakaian\s*dalam|celana\s*dalam|underwear|cd',
        ],
        'kaos_kutang' => [
            'label' => 'Kaos Kutang / Singlet',
            'group' => 'Dalam & Aksesoris',
            'est_weight' => 0.10,
            'pattern' => 'kaos\s*kutang|kutang|singlet|tank\s*top',
        ],
    ];

    public const STUDY_PROGRAMS = [
        'S1 Informatika',
        'S1 Sistem Informasi',
        'S1 Teknik Elektro',
        'S1 Manajemen Rekayasa',
        'S1 Teknik Bioproses',
        'S1 Metalurgi',
        'D4 Teknologi Rekayasa Perangkat Lunak',
        'D3 Teknologi Informasi',
        'D3 Teknologi Komputer',
    ];

    public static function statusKeys(): array
    {
        return array_keys(self::STATUSES);
    }

    public static function issueTypeKeys(): array
    {
        return array_keys(self::ISSUE_TYPES);
    }

    public static function issueStatusKeys(): array
    {
        return array_keys(self::ISSUE_STATUSES);
    }

    public static function dormitoryNames(): array
    {
        return array_keys(self::DORMITORIES);
    }

    public static function normalizeStatus(string $status): string
    {
        $trimmed = trim($status);
        if (array_key_exists($trimmed, self::STATUSES)) {
            return $trimmed;
        }

        return match (strtolower($trimmed)) {
            'pending', 'menunggu', 'diproses' => 'Dijemput',
            'diambil' => 'Selesai',
            default => 'Dijemput',
        };
    }

    public static function statusMeta(string $status): array
    {
        $normalized = self::normalizeStatus($status);
        return self::STATUSES[$normalized] ?? self::STATUSES['Dijemput'];
    }

    public static function issueTypeMeta(string $type): array
    {
        return self::ISSUE_TYPES[$type] ?? [
            'label' => $type,
            'short' => $type,
            'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
            'hint' => '',
        ];
    }

    public static function issueStatusMeta(string $status): array
    {
        return self::ISSUE_STATUSES[$status] ?? self::ISSUE_STATUSES['Terbuka'];
    }

    public static function sanitizeClothingItems(?array $items): array
    {
        if (empty($items)) {
            return [];
        }

        $sanitized = [];
        foreach (self::CLOTHING_CATEGORIES as $key => $meta) {
            $qty = isset($items[$key]) ? (int) $items[$key] : 0;
            if ($qty > 0) {
                $sanitized[$key] = min($qty, 50);
            }
        }

        return $sanitized;
    }

    public static function formatClothingList(array $items, ?string $customList = null): string
    {
        $lines = [];
        foreach ($items as $key => $qty) {
            if ($qty > 0 && isset(self::CLOTHING_CATEGORIES[$key])) {
                $lines[] = "• {$qty} " . self::CLOTHING_CATEGORIES[$key]['label'];
            }
        }

        $customList = trim((string) $customList);
        if ($customList !== '') {
            if (!empty($lines)) {
                $lines[] = "Catatan Tambahan: {$customList}";
            } else {
                $lines[] = $customList;
            }
        }

        return implode("\n", $lines);
    }

    public static function estimateWeight(array $items): float
    {
        $weight = 0.0;
        foreach ($items as $key => $qty) {
            if ($qty > 0 && isset(self::CLOTHING_CATEGORIES[$key])) {
                $weight += $qty * self::CLOTHING_CATEGORIES[$key]['est_weight'];
            }
        }

        return round($weight, 2);
    }

    public static function parseTextToItems(string $text): array
    {
        $counts = [];
        $lower = strtolower($text);

        foreach (self::CLOTHING_CATEGORIES as $key => $meta) {
            $pattern = $meta['pattern'];
            $qty = 0;

            if (preg_match_all('/(\d+)\s*(?:pasang\s*)?(?:' . $pattern . ')/i', $lower, $matches)) {
                $qty = array_sum(array_map('intval', $matches[1]));
            } elseif (preg_match('/(?:' . $pattern . ')/i', $lower)) {
                $qty = 1;
            }

            if ($qty > 0) {
                $counts[$key] = $qty;
            }
        }

        return $counts;
    }

    public static function extractOrderItems(Order $order): array
    {
        if (is_array($order->clothing_items) && !empty($order->clothing_items)) {
            return self::sanitizeClothingItems($order->clothing_items);
        }

        return self::parseTextToItems((string) $order->clothing_list);
    }

    public static function analyzeClothingCollection(iterable $orders): array
    {
        $totals = array_fill_keys(array_keys(self::CLOTHING_CATEGORIES), 0);
        $grandTotal = 0;

        foreach ($orders as $order) {
            $items = self::extractOrderItems($order);
            foreach ($items as $key => $qty) {
                $totals[$key] += $qty;
                $grandTotal += $qty;
            }
        }

        $totals['total'] = $grandTotal;
        return $totals;
    }

    public static function groupedCategories(): array
    {
        $groups = [];
        foreach (self::CLOTHING_CATEGORIES as $key => $meta) {
            $groups[$meta['group']][$key] = $meta;
        }
        return $groups;
    }

    public static function todayPickupIndex(): int
    {
        $dow = now()->dayOfWeek;
        foreach (self::PICKUP_GROUPS as $idx => $group) {
            if (in_array($dow, $group['days'], true)) {
                return $idx;
            }
        }
        return -1;
    }
}
