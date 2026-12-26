<x-laundry-layout title="Admin Command Center - Laundry Del" subtitle="Admin Command Center">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @endpush

    @php
        $initialTab = request('tab', 'orders');
        $todayIdx = \App\Support\LaundryCatalog::todayPickupIndex();
        $pickupGroups = \App\Support\LaundryCatalog::PICKUP_GROUPS;
        $categories = \App\Support\LaundryCatalog::CLOTHING_CATEGORIES;
        $issueStatuses = \App\Support\LaundryCatalog::ISSUE_STATUSES;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            tab: @js($initialTab),
            toast: { show: false, message: '', type: 'success' },
            showToast(msg, type = 'success') {
                this.toast = { show: true, message: msg, type };
                setTimeout(() => { this.toast.show = false; }, 4000);
            },
            async updateOrderStatus(orderId, selectEl) {
                const newStatus = selectEl.value;
                selectEl.disabled = true;
                try {
                    const res = await fetch(`/orders/${orderId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify({ status: newStatus })
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Gagal mengubah status');
                    selectEl.className = 'text-xs font-bold rounded-lg border px-2.5 py-1.5 cursor-pointer transition focus:ring-2 focus:ring-blue-500 ' + data.badge_class;
                    this.showToast(data.message, 'success');
                } catch (err) {
                    this.showToast(err.message || 'Terjadi kesalahan saat mengubah status.', 'error');
                } finally {
                    selectEl.disabled = false;
                }
            }
         }">

        <!-- Live AJAX Toast -->
        <div x-show="toast.show" x-cloak x-transition
             class="fixed bottom-6 right-6 z-50 max-w-sm px-4 py-3 rounded-xl shadow-2xl border text-sm font-bold flex items-center gap-2.5"
             :class="toast.type === 'success' ? 'bg-slate-900 text-white border-slate-700' : 'bg-rose-600 text-white border-rose-500'">
            <span class="w-2.5 h-2.5 rounded-full" :class="toast.type === 'success' ? 'bg-emerald-400' : 'bg-white'"></span>
            <span x-text="toast.message"></span>
        </div>

        <!-- Header & Tabs -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Admin Command Center</h1>
                <p class="text-sm text-slate-500 mt-0.5">Operasional Sore s/d 20:00 WIB &bull; Pengantaran H+1 &bull; Penanganan Komplain &amp; Pakaian Tertukar.</p>
            </div>
            <div class="inline-flex flex-wrap bg-white p-1 rounded-xl border border-slate-200 shadow-sm self-start gap-1">
                <button type="button" @click="tab = 'orders'"
                        :class="tab === 'orders' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-2 rounded-lg text-xs font-bold transition">
                    Daftar Order ({{ $stats['total'] }})
                </button>
                <button type="button" @click="tab = 'issues'"
                        :class="tab === 'issues' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    <span>Pusat Komplain</span>
                    @if($stats['open_issues'] > 0)
                        <span :class="tab === 'issues' ? 'bg-white text-rose-600' : 'bg-rose-600 text-white'"
                              class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold">
                            {{ $stats['open_issues'] }}
                        </span>
                    @endif
                </button>
                <button type="button" @click="tab = 'analytics'"
                        :class="tab === 'analytics' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-2 rounded-lg text-xs font-bold transition">
                    Analitik
                </button>
                <button type="button" @click="tab = 'users'"
                        :class="tab === 'users' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="px-3.5 py-2 rounded-lg text-xs font-bold transition">
                    Pengguna ({{ $users->count() }})
                </button>
            </div>
        </div>

        <!-- Operational Priority Alert Strip (Anti-Lupa Antar & Komplain) -->
        @if($stats['overdue'] > 0 || $stats['due_today'] > 0 || $stats['open_issues'] > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
                @if($stats['overdue'] > 0)
                    <a href="{{ route('admin.dashboard', ['delivery' => 'overdue']) }}"
                       class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-rose-600 text-white shadow-md hover:bg-rose-700 transition">
                        <div>
                            <div class="text-[11px] uppercase tracking-wider font-bold text-rose-100">Alarm Lupa Antar (Lewat H+1)</div>
                            <div class="text-sm font-extrabold mt-0.5">{{ $stats['overdue'] }} Laundry Terlambat Diantar!</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-white/20 text-xs font-extrabold">Lihat &rarr;</span>
                    </a>
                @endif

                @if($stats['due_today'] > 0)
                    <a href="{{ route('admin.dashboard', ['delivery' => 'due_today']) }}"
                       class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-blue-600 text-white shadow-md hover:bg-blue-700 transition">
                        <div>
                            <div class="text-[11px] uppercase tracking-wider font-bold text-blue-100">Target Sore Ini (s/d 20:00)</div>
                            <div class="text-sm font-extrabold mt-0.5">{{ $stats['due_today'] }} Laundry Wajib Diantar Hari Ini</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-white/20 text-xs font-extrabold">Filter &rarr;</span>
                    </a>
                @endif

                @if($stats['open_issues'] > 0)
                    <button type="button" @click="tab = 'issues'"
                            class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-amber-500 text-white shadow-md hover:bg-amber-600 transition text-left">
                        <div>
                            <div class="text-[11px] uppercase tracking-wider font-bold text-amber-100">Laporan Mahasiswa Aktif</div>
                            <div class="text-sm font-extrabold mt-0.5">{{ $stats['open_issues'] }} Kendala Perlu Ditindaklanjuti</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-white/20 text-xs font-extrabold">Buka &rarr;</span>
                    </button>
                @endif
            </div>
        @endif

        <!-- KPI Strip -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5 mb-7">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">Total Order</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
                <div class="text-[11px] mt-1 font-semibold {{ $laundryManagement['trend'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    Hari ini: {{ $laundryManagement['orders_today'] }} ({{ $laundryManagement['trend'] >= 0 ? '+' : '' }}{{ $laundryManagement['trend'] }})
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-blue-200/80 shadow-sm">
                <div class="text-xs font-semibold text-blue-700">Dijemput / Proses</div>
                <div class="text-2xl font-extrabold text-blue-600 mt-1">{{ $stats['dijemput'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $stats['due_today'] }} antar hari ini</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-amber-200/80 shadow-sm">
                <div class="text-xs font-semibold text-amber-700">Sudah Diantar</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['diantar'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Tunggu cek mahasiswa</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-emerald-200/80 shadow-sm">
                <div class="text-xs font-semibold text-emerald-700">Selesai (Sesuai)</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Terkonfirmasi lengkap</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-rose-200/80 shadow-sm">
                <div class="text-xs font-semibold text-rose-700">Ada Masalah</div>
                <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $stats['ada_masalah'] }}</div>
                <div class="text-[11px] text-rose-500 mt-1 font-semibold">{{ $stats['open_issues'] }} laporan terbuka</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-xs font-semibold text-slate-500">Total Berat</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $laundryManagement['total_weight'] }} <span class="text-xs font-semibold text-slate-400">kg</span></div>
                <div class="text-[11px] text-slate-400 mt-1">Rata-rata {{ $laundryManagement['avg_weight'] }} kg</div>
            </div>
        </div>

        <!-- TAB 1: ORDERS MANAGEMENT -->
        <div x-show="tab === 'orders'" class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-slate-900">Manajemen Pengantaran &amp; Order</h2>
                        <p class="text-xs text-slate-500">Tandai <strong>Diantar</strong> saat sore s/d 20:00 WIB agar mahasiswa langsung mendapat notifikasi untuk mengecek isi pakaiannya.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('orders.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl font-bold text-xs shadow-sm transition">
                            + Order Baru
                        </a>
                        <a href="{{ route('admin.export', request()->query()) }}"
                           class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-3.5 py-2 rounded-xl font-bold text-xs transition flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Export CSV
                        </a>
                    </div>
                </div>

                <!-- Advanced Filter Bar -->
                <form action="{{ route('admin.dashboard') }}" method="GET" class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 space-y-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach(array_merge(['Semua'], $statuses) as $st)
                            @php
                                $active = (request('status') === $st || (!request('status') && $st === 'Semua')) && !request('delivery');
                            @endphp
                            <a href="{{ route('admin.dashboard', array_merge(request()->except('status', 'delivery', 'page'), $st !== 'Semua' ? ['status' => $st] : [])) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $active ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                                {{ $st }}
                            </a>
                        @endforeach

                        <span class="text-slate-300 mx-1">|</span>

                        <a href="{{ route('admin.dashboard', ['delivery' => 'due_today']) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('delivery') === 'due_today' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200' }}">
                            Antar Hari Ini ({{ $stats['due_today'] }})
                        </a>
                        <a href="{{ route('admin.dashboard', ['delivery' => 'overdue']) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('delivery') === 'overdue' ? 'bg-rose-600 text-white shadow-sm' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200' }}">
                            Terlambat H+1 ({{ $stats['overdue'] }})
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                        @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                        @if(request('delivery')) <input type="hidden" name="delivery" value="{{ request('delivery') }}"> @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, NIM..."
                               class="lg:col-span-2 border-slate-200 rounded-xl px-3.5 py-2 text-xs font-medium focus:border-blue-500">
                        <select name="dormitory" class="border-slate-200 rounded-xl px-3 py-2 text-xs font-medium focus:border-blue-500">
                            <option value="">Semua Asrama</option>
                            @foreach($dormitories as $dorm)
                                <option value="{{ $dorm }}" @selected(request('dormitory') === $dorm)>{{ $dorm }}</option>
                            @endforeach
                        </select>
                        <div class="flex gap-1.5">
                            <input type="date" name="date_from" value="{{ request('date_from') }}" title="Dari tanggal"
                                   class="w-1/2 border-slate-200 rounded-xl px-2 py-2 text-xs focus:border-blue-500">
                            <input type="date" name="date_to" value="{{ request('date_to') }}" title="Sampai tanggal"
                                   class="w-1/2 border-slate-200 rounded-xl px-2 py-2 text-xs focus:border-blue-500">
                        </div>
                        <div class="flex gap-1.5">
                            <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white rounded-xl px-3 py-2 text-xs font-bold transition">
                                Filter
                            </button>
                            @if(request()->hasAny(['search', 'status', 'dormitory', 'delivery', 'date_from', 'date_to']))
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 bg-white border border-slate-200 hover:bg-slate-100 rounded-xl text-xs font-bold text-slate-600">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                <!-- Bulk Action Bar & Table -->
                <form action="{{ route('orders.bulk') }}" method="POST" id="bulkForm">
                    @csrf
                    <div class="px-6 py-2.5 bg-white border-b border-slate-100 flex flex-wrap items-center gap-2.5">
                        <span class="text-xs font-bold text-slate-500">Aksi Massal:</span>
                        <select name="action" required class="border-slate-200 rounded-lg text-xs font-semibold px-3 py-1.5">
                            <option value="">Pilih Aksi...</option>
                            @foreach($statuses as $st)
                                <option value="{{ $st }}">Tandai {{ $st }}</option>
                            @endforeach
                            <option value="Hapus">Hapus Terpilih</option>
                        </select>
                        <button type="submit" onclick="return confirm('Terapkan aksi massal pada order terpilih?')"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                            Terapkan
                        </button>
                    </div>

                    @if($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        <th class="py-3 px-4 w-10">
                                            <input type="checkbox" id="selectAll" class="rounded border-slate-300 text-blue-600">
                                        </th>
                                        <th class="py-3 px-4">Kode &amp; Target Antar</th>
                                        <th class="py-3 px-4">Mahasiswa</th>
                                        <th class="py-3 px-4">Asrama</th>
                                        <th class="py-3 px-4">Isi Pakaian</th>
                                        <th class="py-3 px-4 text-center">Berat</th>
                                        <th class="py-3 px-4 text-center">Status (1-Klik)</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm">
                                    @foreach($orders as $order)
                                        @php $oMeta = $order->statusMeta(); @endphp
                                        <tr class="transition {{ $order->isOverdue() ? 'bg-rose-50/50 hover:bg-rose-50' : 'hover:bg-blue-50/30' }}">
                                            <td class="py-3.5 px-4">
                                                <input type="checkbox" name="selected_orders[]" value="{{ $order->id }}" class="orderCheckbox rounded border-slate-300 text-blue-600">
                                            </td>
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <a href="{{ route('orders.show', $order) }}" class="font-mono font-extrabold text-blue-700 hover:underline text-xs block">
                                                    {{ $order->tracking_code ?? '#' . $order->id }}
                                                </a>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <span class="text-[11px] text-slate-500">Antar: {{ $order->expected_delivery_at?->format('d M') ?? '-' }}</span>
                                                    @if($order->isOverdue())
                                                        <span class="px-1.5 py-0.5 rounded bg-rose-600 text-white text-[9px] font-extrabold">TERLAMBAT</span>
                                                    @elseif($order->isDueToday())
                                                        <span class="px-1.5 py-0.5 rounded bg-blue-600 text-white text-[9px] font-extrabold">HARI INI</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <div class="font-bold text-slate-800 text-xs">{{ $order->customer_name }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $order->user->nim ?? $order->user->email ?? '-' }}</div>
                                            </td>
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <div class="text-xs font-semibold text-slate-700">{{ str_replace('Asrama ', '', $order->dormitory) }}</div>
                                                @if($order->room_number)
                                                    <div class="text-[11px] text-slate-400">Kamar {{ $order->room_number }}</div>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <div class="text-xs text-slate-700 font-semibold">{{ $order->totalItemsCount() }} item</div>
                                                <div class="text-[11px] text-slate-400 max-w-[190px] truncate" title="{{ $order->clothing_list }}">
                                                    {{ \Illuminate\Support\Str::limit(str_replace("\n", ', ', $order->clothing_list), 42) }}
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                                <span class="font-bold text-slate-800 text-xs">{{ $order->weight }}</span>
                                                <span class="text-[11px] text-slate-400">kg</span>
                                            </td>
                                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                                <select @change="updateOrderStatus({{ $order->id }}, $event.target)"
                                                        aria-label="Ubah status order {{ $order->tracking_code }}"
                                                        class="text-xs font-bold rounded-lg border px-2.5 py-1.5 cursor-pointer transition focus:ring-2 focus:ring-blue-500 {{ $oMeta['badge'] }}">
                                                    @foreach($statuses as $st)
                                                        <option value="{{ $st }}" @selected($order->normalizedStatus() === $st) class="bg-white text-slate-800">
                                                            {{ $st }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                <div class="inline-flex items-center gap-2 text-xs font-bold">
                                                    <a href="{{ route('orders.show', $order) }}" class="text-slate-600 hover:text-blue-700">Detail</a>
                                                    <a href="{{ route('orders.tag', $order) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">Label</a>
                                                    <a href="{{ route('orders.edit', $order) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                                    <button type="button"
                                                            onclick="submitSafeDelete('{{ route('orders.destroy', $order) }}', '{{ $order->tracking_code ?? '#' . $order->id }}')"
                                                            class="text-rose-500 hover:text-rose-700">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="p-14 text-center">
                            <h3 class="text-base font-bold text-slate-700">Tidak ada order ditemukan</h3>
                            <p class="text-xs text-slate-500 mt-1">Semua pengantaran pada filter ini sudah beres.</p>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- TAB 2: PUSAT KOMPLAIN & PENCOCOKAN PAKAIAN TERTUKAR -->
        <div x-show="tab === 'issues'" x-cloak class="space-y-4">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-bold text-slate-900">Pusat Laporan Masalah &amp; Pencocokan Pakaian Tertukar</h2>
                    <p class="text-xs text-slate-500">Sistem otomatis mencari order lain di hari &amp; asrama yang sama dengan jenis pakaian serupa untuk memudahkan penelusuran baju tertukar.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $stats['open_issues'] > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $stats['open_issues'] }} Laporan Aktif
                </span>
            </div>

            @forelse($issues as $issue)
                @php
                    $tMeta = $issue->typeMeta();
                    $sMeta = $issue->statusMeta();
                    $candidates = $swapCandidatesByIssue[$issue->id] ?? collect();
                @endphp
                <div class="bg-white rounded-2xl shadow-sm border {{ $issue->isResolved() ? 'border-slate-200 opacity-85' : 'border-rose-200' }} overflow-hidden">
                    <div class="px-6 py-4 {{ $issue->isResolved() ? 'bg-slate-50' : 'bg-rose-50/50' }} border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold border {{ $tMeta['badge'] }}">{{ $tMeta['label'] }}</span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $sMeta['badge'] }}">{{ $sMeta['label'] }}</span>
                            @if($issue->order)
                                <a href="{{ route('orders.show', $issue->order) }}" class="font-mono font-extrabold text-xs text-blue-700 hover:underline">
                                    {{ $issue->order->tracking_code }}
                                </a>
                            @endif
                        </div>
                        <span class="text-xs text-slate-400">Dilaporkan {{ $issue->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Issue Details & Swap Matcher -->
                        <div class="lg:col-span-2 space-y-4">
                            <div class="flex flex-wrap items-center gap-4 text-xs">
                                <div><span class="text-slate-400">Pelapor:</span> <strong class="text-slate-900">{{ $issue->reporter->name ?? '-' }}</strong> ({{ $issue->reporter->nim ?? '-' }})</div>
                                <div><span class="text-slate-400">Asrama:</span> <strong class="text-slate-900">{{ $issue->order->dormitory ?? '-' }}</strong> @if($issue->order?->room_number) ({{ $issue->order->room_number }}) @endif</div>
                                @if($issue->reporter?->phone)
                                    <div><span class="text-slate-400">WA:</span> <strong class="text-emerald-700">{{ $issue->reporter->phone }}</strong></div>
                                @endif
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800">
                                {{ $issue->description }}
                            </div>

                            @if(!empty($issue->affected_items))
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-xs font-bold text-slate-500 mr-1">Item Bermasalah:</span>
                                    @foreach($issue->affected_items as $aKey => $aQty)
                                        @if(isset($categories[$aKey]))
                                            <span class="px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                                                {{ $aQty }}x {{ $categories[$aKey]['label'] }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if($issue->photoUrl())
                                <div>
                                    <p class="text-xs font-bold text-slate-500 mb-1.5">Foto Bukti Mahasiswa:</p>
                                    <a href="{{ $issue->photoUrl() }}" target="_blank" class="inline-block">
                                        <img src="{{ $issue->photoUrl() }}" alt="Bukti" class="h-36 rounded-xl border border-slate-200 object-cover">
                                    </a>
                                </div>
                            @endif

                            <!-- Smart Swap Matcher (Same-Day / Same-Dorm Orders) -->
                            @if($candidates->isNotEmpty())
                                <div class="p-4 rounded-xl bg-purple-50/70 border border-purple-200">
                                    <div class="text-xs font-extrabold text-purple-900 mb-2">
                                        Kandidat Pencocokan Pakaian Tertukar (Drop Hari yang Sama):
                                    </div>
                                    <div class="space-y-2">
                                        @foreach($candidates as $match)
                                            @php $cand = $match['order']; @endphp
                                            <div class="flex flex-wrap items-center justify-between gap-2 bg-white px-3 py-2 rounded-lg border border-purple-100 text-xs">
                                                <div>
                                                    <a href="{{ route('orders.show', $cand) }}" class="font-mono font-bold text-blue-700 hover:underline">{{ $cand->tracking_code }}</a>
                                                    &bull; <strong>{{ $cand->customer_name }}</strong>
                                                    ({{ str_replace('Asrama ', '', $cand->dormitory) }}@if($cand->room_number) {{ $cand->room_number }}@endif)
                                                    @if($match['same_dorm'])
                                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-purple-600 text-white text-[10px] font-bold">1 ASRAMA</span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-purple-700 font-semibold">
                                                    Sama: {{ collect($match['overlap_keys'])->map(fn($k) => $categories[$k]['label'] ?? $k)->implode(', ') }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Admin Resolution Form -->
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 self-start">
                            <h3 class="text-xs font-extrabold text-slate-800 mb-3">Tindak Lanjut Petugas</h3>
                            <form action="{{ route('admin.issues.update', $issue) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Status Laporan</label>
                                    <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold bg-white">
                                        @foreach($issueStatuses as $isKey => $isMeta)
                                            <option value="{{ $isKey }}" @selected($issue->status === $isKey)>{{ $isMeta['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Update Status Order (Opsional)</label>
                                    <select name="order_status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold bg-white">
                                        <option value="">Otomatis (Diantar jika selesai)</option>
                                        @foreach($statuses as $st)
                                            <option value="{{ $st }}">{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Penyelesaian <span class="text-rose-600">*</span></label>
                                    <textarea name="admin_resolution" rows="3" required
                                              placeholder="Contoh: Kemeja putih ditemukan tertukar di kamar 210B, sudah ditukar kembali dan diantar ke kamar Anda sore ini."
                                              class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs bg-white">{{ old('admin_resolution', $issue->admin_resolution) }}</textarea>
                                </div>
                                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 rounded-lg text-xs transition">
                                    Simpan &amp; Kabari Mahasiswa
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-14 text-center">
                    <h3 class="text-base font-bold text-slate-700">Tidak Ada Laporan Masalah</h3>
                    <p class="text-xs text-slate-500 mt-1">Semua pengantaran laundry berjalan sesuai jadwal dan isi pakaian lengkap.</p>
                </div>
            @endforelse
        </div>

        <!-- TAB 3: ANALYTICS & CHARTS -->
        <div x-show="tab === 'analytics'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="font-bold text-slate-900 text-sm">Tren Order 7 Hari Terakhir</h2>
                    <p class="text-xs text-slate-500 mb-4">Jumlah order dan total berat harian</p>
                    <div class="h-64"><canvas id="trendChart"></canvas></div>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h2 class="font-bold text-slate-900 text-sm">Distribusi Order per Asrama</h2>
                    <p class="text-xs text-slate-500 mb-4">Asrama dengan volume cucian tertinggi</p>
                    <div class="h-64"><canvas id="dormChart"></canvas></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-slate-900 text-sm">Analitik 16 Kategori Pakaian</h2>
                            <p class="text-xs text-slate-500">Data akurat dari checklist digital mahasiswa</p>
                        </div>
                        <span class="text-xs font-extrabold text-blue-700 bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                            Total: {{ $clothingStats['total'] ?? 0 }} pcs
                        </span>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($categories as $key => $meta)
                            @php
                                $count = $clothingStats[$key] ?? 0;
                                $pct = ($clothingStats['total'] ?? 0) > 0 ? round(($count / $clothingStats['total']) * 100, 1) : 0;
                            @endphp
                            <div class="px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-bold text-slate-700">{{ $meta['label'] }}</span>
                                    <span class="font-extrabold text-slate-900">{{ $count }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                                </div>
                                <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ min(100, $pct * 2.5) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="font-bold text-slate-900 text-sm">Jadwal Jemput &amp; Antar H+1</h2>
                    </div>
                    <div class="p-4 space-y-2.5">
                        @foreach($pickupGroups as $i => $sch)
                            <div class="p-4 rounded-xl border {{ $i === $todayIdx ? 'border-blue-300 bg-blue-50/70' : 'border-slate-200/80 bg-white' }}">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-slate-900">Jemput: {{ $sch['day'] }}</span>
                                    @if($i === $todayIdx)
                                        <span class="text-[10px] font-extrabold bg-blue-600 text-white px-2 py-0.5 rounded-full">HARI INI</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 mt-1">{{ $sch['label'] }}</p>
                                <p class="text-[11px] font-semibold text-emerald-700 mt-1">{{ $sch['delivery_day'] }}</p>
                                <p class="text-[11px] font-semibold text-blue-700 mt-0.5">{{ $sch['time'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: USER & ROLE MANAGEMENT -->
        <div x-show="tab === 'users'" x-cloak>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="font-bold text-slate-900">Manajemen Pengguna &amp; Peran Admin</h2>
                    <p class="text-xs text-slate-500">Promosikan atau cabut hak akses admin secara aman langsung dari panel ini.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-6">Pengguna</th>
                                <th class="py-3 px-4">NIM &amp; Prodi</th>
                                <th class="py-3 px-4">Asrama</th>
                                <th class="py-3 px-4 text-center">Order</th>
                                <th class="py-3 px-4 text-center">Peran</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($users as $u)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3.5 px-6">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $u->getProfilePhotoUrl() }}" alt="" class="w-9 h-9 rounded-full object-cover ring-1 ring-slate-200">
                                            <div>
                                                <div class="font-bold text-slate-900 text-xs">{{ $u->name }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs">
                                        <div class="font-semibold text-slate-700">{{ $u->nim ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $u->program_studi ?? '-' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-slate-600">
                                        {{ $u->dormitory ? str_replace('Asrama ', '', $u->dormitory) : '-' }}
                                        @if($u->room_number) ({{ $u->room_number }}) @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-bold text-xs text-slate-700">{{ $u->orders_count }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if($u->isAdmin())
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Admin</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">Mahasiswa</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        @if($u->id === Auth::id())
                                            <span class="text-xs text-slate-400 italic">Akun Anda</span>
                                        @else
                                            <form action="{{ route('admin.users.toggleAdmin', $u) }}" method="POST"
                                                  onsubmit="return confirm('Ubah peran {{ $u->name }} menjadi {{ $u->isAdmin() ? 'Mahasiswa' : 'Admin' }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $u->isAdmin() ? 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200' }}">
                                                    {{ $u->isAdmin() ? 'Cabut Admin' : 'Jadikan Admin' }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Dedicated CSRF-protected Delete Form -->
    <form id="safeDeleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
    <script>
        document.getElementById('selectAll')?.addEventListener('change', function () {
            document.querySelectorAll('.orderCheckbox').forEach(cb => cb.checked = this.checked);
        });

        function submitSafeDelete(url, label) {
            if (!confirm(`Yakin ingin menghapus order ${label}? Tindakan ini tidak dapat dibatalkan.`)) return;
            const form = document.getElementById('safeDeleteForm');
            form.action = url;
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof Chart === 'undefined') return;

            const trendCtx = document.getElementById('trendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @js($trendLabels),
                        datasets: [
                            {
                                label: 'Jumlah Order',
                                data: @js($trendCounts),
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                            },
                            {
                                label: 'Total Berat (kg)',
                                data: @js($trendWeights),
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                                fill: false,
                                tension: 0.35,
                                borderWidth: 2,
                                borderDash: [5, 5],
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            }

            const dormCtx = document.getElementById('dormChart');
            if (dormCtx) {
                const dormEntries = @js($ordersByDorm);
                new Chart(dormCtx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(dormEntries).map(d => d.replace('Asrama ', '')),
                        datasets: [{
                            label: 'Total Order',
                            data: Object.values(dormEntries),
                            backgroundColor: ['#2563eb', '#4f46e5', '#0284c7', '#0d9488', '#6366f1', '#3b82f6', '#8b5cf6'],
                            borderRadius: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                });
            }
        });
    </script>
    @endpush
</x-laundry-layout>
