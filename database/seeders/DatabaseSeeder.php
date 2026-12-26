<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderIssue;
use App\Models\User;
use App\Notifications\OrderIssueReported;
use App\Support\LaundryCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        $admin = User::updateOrCreate(
            ['email' => 'admin@laundry.del'],
            [
                'name' => 'Admin Laundry Del',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'phone' => '081260001001',
                'dormitory' => 'Asrama Marie Curie',
                'email_verified_at' => now(),
            ]
        );

        // Default Student Account
        $student = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'nim' => '11S22001',
                'phone' => '081260002001',
                'dormitory' => 'Asrama Nikola Tesla',
                'room_number' => '204A',
                'program_studi' => 'S1 Informatika',
                'angkatan' => 2022,
                'email_verified_at' => now(),
            ]
        );

        $extraStudents = [
            [
                'name' => 'Clara Simanjuntak',
                'email' => 'clara@del.ac.id',
                'nim' => '12S22014',
                'phone' => '081370001122',
                'dormitory' => 'Asrama Marie Curie',
                'room_number' => '108B',
                'program_studi' => 'S1 Sistem Informasi',
                'angkatan' => 2022,
            ],
            [
                'name' => 'Daniel Hutabarat',
                'email' => 'daniel@del.ac.id',
                'nim' => '14S23007',
                'phone' => '082166003344',
                'dormitory' => 'Asrama Nikola Tesla',
                'room_number' => '210B',
                'program_studi' => 'S1 Teknik Elektro',
                'angkatan' => 2023,
            ],
            [
                'name' => 'Ester Nainggolan',
                'email' => 'ester@del.ac.id',
                'nim' => '11S23029',
                'phone' => '085277004455',
                'dormitory' => 'Asrama Lovelace',
                'room_number' => '211C',
                'program_studi' => 'S1 Informatika',
                'angkatan' => 2023,
            ],
            [
                'name' => 'Felix Situmorang',
                'email' => 'felix@del.ac.id',
                'nim' => '11324005',
                'phone' => '081288005566',
                'dormitory' => 'Asrama Archimedes',
                'room_number' => '115A',
                'program_studi' => 'D3 Teknologi Informasi',
                'angkatan' => 2024,
            ],
            [
                'name' => 'Grace Panjaitan',
                'email' => 'grace@del.ac.id',
                'nim' => '21S22018',
                'phone' => '081399006677',
                'dormitory' => 'Asrama Louise Pasteur',
                'room_number' => '205B',
                'program_studi' => 'S1 Manajemen Rekayasa',
                'angkatan' => 2022,
            ],
            [
                'name' => 'Hendra Sinaga',
                'email' => 'hendra@del.ac.id',
                'nim' => '11423012',
                'phone' => '082255007788',
                'dormitory' => 'Asrama Simon Laplace',
                'room_number' => '309A',
                'program_studi' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'angkatan' => 2023,
            ],
        ];

        $students = collect([$student]);
        foreach ($extraStudents as $data) {
            $students->push(User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ])
            ));
        }

        if (Order::count() > 0) {
            return;
        }

        // Realistic IT Del H+1 schedule dataset:
        // - Several confirmed Selesai orders from earlier days
        // - 2 orders from 2 days ago still 'Dijemput' -> triggers OVERDUE (Terlambat / Lupa Diantar) alert!
        // - 3 orders from yesterday still 'Dijemput' -> triggers WAJIB DIANTAR HARI INI!
        // - 2 orders already 'Diantar' -> awaiting student confirmation!
        // - 2 orders with real OrderIssues (1 pakaian_tertukar with same-day/same-dorm match + 1 belum_diantar)
        $sampleOrders = [
            ['userIdx' => 0, 'daysAgo' => 5, 'status' => 'Selesai', 'items' => ['kemeja_putih' => 2, 'celana_panjang' => 2, 'kaos_oblong' => 3, 'kaos_kaki' => 4]],
            ['userIdx' => 1, 'daysAgo' => 5, 'status' => 'Selesai', 'items' => ['kemeja_putih' => 2, 'kemeja_berwarna' => 2, 'rok' => 2, 'handuk' => 1]],
            ['userIdx' => 2, 'daysAgo' => 4, 'status' => 'Selesai', 'items' => ['kaos_oblong' => 4, 'celana_pendek' => 2, 'jaket_sweater' => 1, 'pakaian_dalam' => 4]],
            ['userIdx' => 3, 'daysAgo' => 4, 'status' => 'Selesai', 'items' => ['kemeja_putih' => 3, 'rok' => 2, 'sprei' => 1, 'kaos_kaki' => 3]],
            ['userIdx' => 4, 'daysAgo' => 3, 'status' => 'Selesai', 'items' => ['kaos_berkerah' => 2, 'celana_panjang' => 2, 'handuk' => 1, 'kaos_kutang' => 2]],
            ['userIdx' => 5, 'daysAgo' => 3, 'status' => 'Selesai', 'items' => ['kemeja_berwarna' => 2, 'kaos_oblong' => 3, 'selimut' => 1]],
            // Overdue (dropped 2 days ago, expected yesterday, still Dijemput!)
            ['userIdx' => 6, 'daysAgo' => 2, 'status' => 'Dijemput', 'items' => ['kemeja_putih' => 2, 'celana_panjang' => 1, 'jaket_sweater' => 1, 'kaos_kaki' => 4]],
            ['userIdx' => 4, 'daysAgo' => 2, 'status' => 'Ada Masalah', 'issue' => 'belum_diantar', 'items' => ['kaos_oblong' => 3, 'celana_panjang' => 2, 'handuk' => 1]],
            // Same-day Tesla pair (dropped 1 day ago): Budi reports swapped Kemeja Putih, Daniel has matching Kemeja Putih in same dorm!
            ['userIdx' => 0, 'daysAgo' => 1, 'status' => 'Ada Masalah', 'issue' => 'pakaian_tertukar', 'items' => ['kemeja_putih' => 2, 'kaos_oblong' => 2, 'celana_panjang' => 1, 'kaos_kaki' => 3]],
            ['userIdx' => 2, 'daysAgo' => 1, 'status' => 'Diantar', 'items' => ['kemeja_putih' => 2, 'celana_panjang' => 2, 'kaos_oblong' => 3]],
            // Delivered today, waiting for student verification
            ['userIdx' => 1, 'daysAgo' => 1, 'status' => 'Diantar', 'items' => ['kemeja_putih' => 1, 'kemeja_berwarna' => 2, 'rok' => 2, 'sprei' => 1]],
            // Due today (dropped yesterday, expected today sore s/d 20:00)
            ['userIdx' => 3, 'daysAgo' => 1, 'status' => 'Dijemput', 'items' => ['kemeja_putih' => 2, 'rompi_vest' => 1, 'celana_panjang' => 1, 'pakaian_dalam' => 3]],
            ['userIdx' => 5, 'daysAgo' => 1, 'status' => 'Dijemput', 'items' => ['kemeja_berwarna' => 2, 'rok' => 1, 'handuk' => 1, 'jaket_sweater' => 1]],
            // Dropped today sore (expected tomorrow H+1)
            ['userIdx' => 0, 'daysAgo' => 0, 'status' => 'Diantar', 'items' => ['kaos_berkerah' => 2, 'celana_pendek' => 2, 'kaos_kaki' => 3]],
            ['userIdx' => 1, 'daysAgo' => 0, 'status' => 'Dijemput', 'items' => ['kemeja_putih' => 2, 'kaos_oblong' => 2, 'handuk' => 1]],
            ['userIdx' => 6, 'daysAgo' => 0, 'status' => 'Dijemput', 'items' => ['kaos_berkerah' => 3, 'celana_pendek' => 2, 'selimut' => 1]],
        ];

        foreach ($sampleOrders as $idx => $spec) {
            $owner = $students[$spec['userIdx']];
            $items = $spec['items'];
            $weight = min(LaundryCatalog::MAX_WEIGHT_KG, max(0.5, LaundryCatalog::estimateWeight($items)));
            $createdAt = now()->subDays($spec['daysAgo'])->setHour(16 + ($idx % 4))->setMinute(($idx * 11) % 60);

            $order = new Order([
                'user_id' => $owner->id,
                'customer_name' => $owner->name,
                'dormitory' => $owner->dormitory,
                'room_number' => $owner->room_number,
                'clothing_items' => $items,
                'clothing_list' => LaundryCatalog::formatClothingList($items),
                'notes' => $idx % 3 === 0 ? 'Pisahkan kemeja putih saat dicuci.' : null,
                'weight' => $weight,
                'status' => 'Dijemput',
                'expected_delivery_at' => $createdAt->copy()->addDay()->toDateString(),
            ]);
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            if ($spec['status'] === 'Diantar') {
                $order->transitionStatus('Diantar', $admin, 'Laundry telah diantar ke lobby asrama (sore).', $spec['daysAgo'] <= 1);
            } elseif ($spec['status'] === 'Selesai') {
                $order->transitionStatus('Diantar', $admin, 'Laundry telah diantar ke lobby asrama.', false);
                $order->transitionStatus('Selesai', $owner, 'Mahasiswa mengonfirmasi seluruh pakaian lengkap & sesuai.', false);
            } elseif ($spec['status'] === 'Ada Masalah') {
                if (($spec['issue'] ?? '') === 'pakaian_tertukar') {
                    $order->transitionStatus('Diantar', $admin, 'Laundry telah diantar ke lobby asrama.', false);
                    $order->transitionStatus('Ada Masalah', $owner, 'Mahasiswa melaporkan pakaian tertukar.', false);

                    $issue = OrderIssue::create([
                        'order_id' => $order->id,
                        'user_id' => $owner->id,
                        'issue_type' => 'pakaian_tertukar',
                        'affected_items' => ['kemeja_putih' => 1],
                        'description' => '1 Kemeja Putih ukuran L saya tertukar dengan kemeja ukuran M (ada inisial D di kerah).',
                        'status' => 'Terbuka',
                    ]);
                    $admin->notify(new OrderIssueReported($issue));
                } elseif (($spec['issue'] ?? '') === 'belum_diantar') {
                    $order->transitionStatus('Ada Masalah', $owner, 'Mahasiswa melaporkan laundry belum diantar melewati H+1.', false);

                    $issue = OrderIssue::create([
                        'order_id' => $order->id,
                        'user_id' => $owner->id,
                        'issue_type' => 'belum_diantar',
                        'affected_items' => null,
                        'description' => 'Drop hari Senin sore tapi sampai Selasa jam 20:00 laundry bag belum ada di lobby Asrama Archimedes.',
                        'status' => 'Terbuka',
                    ]);
                    $admin->notify(new OrderIssueReported($issue));
                }
            }
        }
    }
}
