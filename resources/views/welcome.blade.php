<x-laundry-layout title="Laundry Del - Sistem Laundry Asrama IT Del" subtitle="Fasilitas Asrama IT Del">
    @php
        $dormitories = \App\Support\LaundryCatalog::DORMITORIES;
        $pickupGroups = \App\Support\LaundryCatalog::PICKUP_GROUPS;
        $todayIdx = \App\Support\LaundryCatalog::todayPickupIndex();
    @endphp

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-800 via-blue-900 to-slate-900 text-white pt-16 pb-24">
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 right-0 w-96 h-96 bg-indigo-500 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-xs font-bold text-blue-100 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Penjemputan Sore s/d 20:00 WIB &bull; Pengantaran Besoknya (H+1)
            </span>

            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight mb-5 leading-tight">
                Fokus Kuliah,<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-cyan-200">Pakaian Aman &amp; Tepat Waktu.</span>
            </h1>

            <p class="text-base sm:text-lg text-blue-100/90 max-w-2xl mx-auto leading-relaxed mb-9">
                Catat 16 kategori pakaian saat drop sore, terima pengantaran kembali besok harinya (H+1), dan verifikasi kesesuaian isi cucian — anti lupa diantar, anti tertukar.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-3.5">
                <a href="{{ route('orders.create') }}"
                   class="bg-white text-blue-900 hover:bg-blue-50 font-extrabold px-8 py-4 rounded-xl shadow-xl shadow-slate-900/20 transition inline-flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Input Daftar Laundry Sore Ini
                </a>
                <a href="#jadwal"
                   class="bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold px-8 py-4 rounded-xl backdrop-blur-sm transition">
                    Lihat Jadwal Asrama
                </a>
            </div>
        </div>
    </section>

    <!-- Live Campus Stats Strip -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 -mt-10 relative z-20">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
            <div class="bg-white rounded-2xl p-5 shadow-lg shadow-slate-200/60 border border-slate-100 text-center">
                <div class="text-2xl font-extrabold text-slate-900">{{ $campusStats['total_orders'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Total Order Tercatat</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-lg shadow-slate-200/60 border border-slate-100 text-center">
                <div class="text-2xl font-extrabold text-amber-600">{{ $campusStats['delivered_today'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Menunggu Konfirmasi Isi</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-lg shadow-slate-200/60 border border-slate-100 text-center">
                <div class="text-2xl font-extrabold text-emerald-600">{{ $campusStats['completed_orders'] ?? 0 }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Selesai &amp; Sesuai</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-lg shadow-slate-200/60 border border-slate-100 text-center">
                <div class="text-2xl font-extrabold text-indigo-600">H+1 Sore</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Target Antar (s/d 20:00)</div>
            </div>
        </div>
    </section>

    <!-- Logged-in Student Active & Verification Cards -->
    @auth
        @if(!Auth::user()->isAdmin() && $activeUserOrders->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Laundry Anda yang Perlu Diperhatikan</h2>
                        <p class="text-xs text-slate-500">Klik untuk konfirmasi isi pakaian sudah sesuai atau laporkan jika belum diantar / tertukar.</p>
                    </div>
                    <a href="{{ route('profile') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua Riwayat &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($activeUserOrders as $ao)
                        @php $aMeta = $ao->statusMeta(); @endphp
                        <a href="{{ route('orders.show', $ao) }}"
                           class="bg-white rounded-2xl p-5 border {{ $ao->isOverdue() ? 'border-rose-300 bg-rose-50/30' : ($ao->normalizedStatus() === 'Diantar' ? 'border-amber-300 bg-amber-50/20' : 'border-slate-200') }} hover:shadow-md transition block">
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="font-mono font-extrabold text-xs text-blue-700">{{ $ao->tracking_code }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $aMeta['badge'] }}">{{ $ao->normalizedStatus() }}</span>
                            </div>
                            <div class="text-xs text-slate-700 font-bold">{{ $ao->totalItemsCount() }} pakaian &bull; {{ $ao->weight }} kg</div>
                            <div class="text-[11px] text-slate-500 mt-1">
                                Target Antar: <strong>{{ $ao->expected_delivery_at?->format('d M Y') ?? 'H+1' }}</strong>
                            </div>
                            @if($ao->isOverdue())
                                <div class="mt-3 text-[11px] font-extrabold text-rose-600">Lewat jadwal H+1 — Klik untuk lapor &rarr;</div>
                            @elseif($ao->normalizedStatus() === 'Diantar')
                                <div class="mt-3 text-[11px] font-extrabold text-amber-700">Sudah diantar — Cek &amp; konfirmasi isi &rarr;</div>
                            @elseif($ao->normalizedStatus() === 'Ada Masalah')
                                <div class="mt-3 text-[11px] font-extrabold text-rose-700">Lihat status penanganan laporan &rarr;</div>
                            @else
                                <div class="mt-3 text-[11px] font-semibold text-blue-600">Lihat daftar pakaian &rarr;</div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Admin Quick Overview -->
        @if(Auth::user()->isAdmin())
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-900">Ringkasan Order Terbaru</h2>
                        <p class="text-xs text-slate-500">Buka Admin Command Center untuk melihat alarm terlambat H+1 &amp; pusat komplain pakaian tertukar.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if(($campusStats['open_issues'] ?? 0) > 0)
                            <a href="{{ route('admin.dashboard', ['tab' => 'issues']) }}"
                               class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-sm transition">
                                {{ $campusStats['open_issues'] }} Laporan Masalah Aktif
                            </a>
                        @endif
                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-sm transition">
                            Buka Admin Command Center &rarr;
                        </a>
                    </div>
                </div>

                @if($orders->count() > 0)
                    <div class="overflow-x-auto bg-white shadow-sm rounded-2xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="py-3 px-4 text-left">Kode</th>
                                    <th class="py-3 px-4 text-left">Mahasiswa</th>
                                    <th class="py-3 px-4 text-left">Asrama</th>
                                    <th class="py-3 px-4 text-center">Target Antar (H+1)</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($orders as $order)
                                    @php $oMeta = $order->statusMeta(); @endphp
                                    <tr class="{{ $order->isOverdue() ? 'bg-rose-50/40' : 'hover:bg-slate-50' }}">
                                        <td class="py-3.5 px-4 font-mono font-bold text-xs text-blue-700">{{ $order->tracking_code ?? '#' . $order->id }}</td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-800 text-xs">{{ $order->customer_name }}</td>
                                        <td class="py-3.5 px-4 text-slate-600 text-xs">{{ str_replace('Asrama ', '', $order->dormitory) }}</td>
                                        <td class="py-3.5 px-4 text-center text-xs">
                                            <span class="font-semibold {{ $order->isOverdue() ? 'text-rose-600' : 'text-slate-600' }}">
                                                {{ $order->expected_delivery_at?->format('d M Y') ?? '-' }}
                                            </span>
                                            @if($order->isOverdue())
                                                <span class="ml-1 px-1.5 py-0.5 rounded bg-rose-600 text-white text-[9px] font-extrabold">TERLAMBAT</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $oMeta['badge'] }}">{{ $order->normalizedStatus() }}</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right text-xs font-bold">
                                            <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif
    @endauth

    <!-- Dormitories Grid -->
    <section id="lokasi" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Melayani Seluruh Asrama IT Del</h2>
            <p class="text-sm text-slate-500 mb-10">Penjemputan sore s/d jam 20:00 WIB dan pengantaran langsung keesokan harinya.</p>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3.5">
                @foreach($dormitories as $fullName => $info)
                    <div class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-blue-400 hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 font-extrabold text-xs flex items-center justify-center mx-auto mb-2.5">
                            {{ $info['short'] }}
                        </div>
                        <h3 class="font-bold text-slate-800 text-sm">{{ $info['name'] }}</h3>
                        <p class="text-[11px] font-semibold text-blue-600 mt-1">{{ $info['schedule'] }}</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Antar: H+1 sore</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works + Pickup Schedule -->
    <section id="jadwal" class="py-16 bg-white border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">Alur Laundry Asrama IT Del</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-11 h-11 bg-blue-600 rounded-xl flex-shrink-0 flex items-center justify-center text-white font-extrabold">1</div>
                            <div>
                                <h4 class="font-bold text-slate-900">Catat 16 Kategori &amp; Drop Sore (s/d 20:00 WIB)</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Isi checklist pakaian sebelum meletakkan laundry bag di lobby asrama sesuai jadwal sore hingga jam 8 malam.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-11 h-11 bg-blue-600 rounded-xl flex-shrink-0 flex items-center justify-center text-white font-extrabold">2</div>
                            <div>
                                <h4 class="font-bold text-slate-900">Diantar Kembali Besok Sorenya (H+1)</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Keesokan harinya laundry langsung diantar kembali ke asrama. Sistem memberi alarm jika ada cucian yang terlewat.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-11 h-11 bg-emerald-600 rounded-xl flex-shrink-0 flex items-center justify-center text-white font-extrabold">3</div>
                            <div>
                                <h4 class="font-bold text-slate-900">Cek Isi &amp; Konfirmasi (Atau Lapor Kendala)</h4>
                                <p class="text-sm text-slate-600 mt-0.5">Cocokkan isi pakaian dengan daftar kemarin. Jika lengkap klik <strong>Sesuai</strong>; jika kurang, tertukar, atau belum diantar, langsung laporkan dengan 1 klik.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-extrabold text-slate-900">Jadwal Jemput &amp; Antar H+1</h3>
                        <span class="text-[11px] font-bold bg-blue-600 text-white px-2.5 py-1 rounded-full">16:00 - 20:00 WIB</span>
                    </div>
                    <div class="space-y-3">
                        @foreach($pickupGroups as $i => $sch)
                            <div class="flex items-center justify-between gap-3 p-4 rounded-xl border {{ $i === $todayIdx ? 'bg-blue-50 border-blue-300' : 'bg-white border-slate-200' }}">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm text-slate-900">Jemput: {{ $sch['day'] }}</span>
                                        @if($i === $todayIdx)
                                            <span class="text-[10px] font-extrabold bg-blue-600 text-white px-2 py-0.5 rounded-full">HARI INI</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-600 mt-0.5">{{ $sch['label'] }}</div>
                                    <div class="text-[11px] font-semibold text-emerald-700 mt-0.5">{{ $sch['delivery_day'] }}</div>
                                </div>
                                <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100 whitespace-nowrap">{{ $sch['time'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 p-3.5 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-xs">
                        <strong>Tips Anti-Tertukar:</strong> Pastikan laundry bag tertutup rapat, ditempel label nama/kamar, dan rincian pakaian dicatat lengkap di sistem.
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-laundry-layout>
