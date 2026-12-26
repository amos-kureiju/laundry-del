<x-laundry-layout title="Order {{ $order->tracking_code ?? '#' . $order->id }} - Laundry Del" subtitle="Detail & Verifikasi Laundry">
    @php
        $currentStatus = $order->normalizedStatus();
        $meta = $order->statusMeta();
        $structuredItems = $order->structuredItems();
        $categories = \App\Support\LaundryCatalog::CLOTHING_CATEGORIES;
        $issueTypes = \App\Support\LaundryCatalog::ISSUE_TYPES;
        $isAdmin = Auth::user()->isAdmin();
        $isOwner = $order->user_id === Auth::id();
        $defaultIssueType = old('issue_type', $order->isOverdue() ? 'belum_diantar' : 'pakaian_kurang');
        $dormMeta = \App\Support\LaundryCatalog::DORMITORIES[$order->dormitory] ?? null;

        $steps = [
            ['step' => 1, 'label' => 'Dijemput Sore', 'sub' => 'Drop s/d 20:00 WIB'],
            ['step' => 2, 'label' => 'Diantar Besok (H+1)', 'sub' => $order->expected_delivery_at ? $order->expected_delivery_at->format('d M Y') : 'Keesokan harinya'],
            ['step' => 3, 'label' => 'Konfirmasi Isi', 'sub' => 'Cek sesuai / lapor'],
        ];
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            showIssueForm: @js($errors->any() || request()->boolean('report')),
            issueType: @js($defaultIssueType)
         }">

        <!-- Breadcrumb & Print Actions -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('profile') }}"
               class="inline-flex items-center gap-2 text-slate-600 hover:text-blue-700 font-semibold text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                {{ $isAdmin ? 'Kembali ke Admin Panel' : 'Kembali ke Riwayat Saya' }}
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('orders.tag', $order) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Cetak Label Bag
                </a>
                <button onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition">
                    Cetak Daftar
                </button>
            </div>
        </div>

        <!-- Overdue Alert Banner -->
        @if($order->isOverdue())
            <div class="mb-6 bg-rose-50 border-2 border-rose-300 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0 font-extrabold">!</div>
                    <div>
                        <h3 class="font-extrabold text-rose-900 text-sm">Laundry Melewati Jadwal Pengantaran (H+1)</h3>
                        <p class="text-xs text-rose-700 mt-0.5">
                            Target antar kembali adalah <strong>{{ $order->expected_delivery_at->format('d M Y') }} (sore s/d 20:00 WIB)</strong>, namun belum tercatat diantar.
                        </p>
                    </div>
                </div>
                @if($isOwner)
                    <button type="button" @click="showIssueForm = true; issueType = 'belum_diantar'; $nextTick(() => document.getElementById('issueSection')?.scrollIntoView({behavior:'smooth'}))"
                            class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm flex-shrink-0 transition">
                        Laporkan Belum Diantar
                    </button>
                @endif
            </div>
        @endif

        <!-- Header & 3-Step Campus Flow Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 px-6 sm:px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Kode Laundry Bag</p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-mono tracking-tight">{{ $order->tracking_code ?? '#' . $order->id }}</h1>
                        <p class="text-blue-100/85 text-xs mt-1">
                            Drop: {{ $order->created_at->format('d M Y, H:i') }} WIB
                            @if($order->expected_delivery_at)
                                &bull; Target Antar: <strong>{{ $order->expected_delivery_at->format('d M Y') }} (sore s/d 20:00)</strong>
                            @endif
                        </p>
                    </div>
                    <div class="{{ $meta['solid'] }} px-5 py-2.5 rounded-xl shadow-md self-start sm:self-center">
                        <p class="text-[11px] uppercase tracking-wider opacity-85 font-semibold">Status</p>
                        <p class="text-lg font-extrabold">{{ $currentStatus }}</p>
                    </div>
                </div>
            </div>

            <!-- 3-Step Horizontal Campus Timeline -->
            <div class="px-6 sm:px-8 py-5 border-b border-slate-100 bg-slate-50/70">
                <div class="grid grid-cols-3 gap-3">
                    @foreach($steps as $s)
                        @php
                            $done = $currentStatus !== 'Ada Masalah' && $meta['step'] >= $s['step'];
                            $isIssueStep = $currentStatus === 'Ada Masalah' && $s['step'] === 3;
                        @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-extrabold text-xs
                                {{ $isIssueStep ? 'bg-rose-600 text-white ring-4 ring-rose-100' : ($done ? 'bg-blue-600 text-white' : 'bg-white text-slate-400 border-2 border-slate-200') }}">
                                @if($isIssueStep)
                                    !
                                @elseif($done && $meta['step'] > $s['step'])
                                    ✓
                                @else
                                    {{ $s['step'] }}
                                @endif
                            </div>
                            <span class="mt-2 text-xs font-bold {{ $isIssueStep ? 'text-rose-700' : ($done ? 'text-slate-900' : 'text-slate-400') }}">
                                {{ $isIssueStep ? 'Ada Laporan Masalah' : $s['label'] }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $s['sub'] }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-center text-xs text-slate-500 mt-4 font-medium">{{ $meta['description'] }}</p>
            </div>

            <!-- Metadata Grid -->
            <div class="px-6 sm:px-8 py-5 grid grid-cols-2 md:grid-cols-4 gap-5">
                <div>
                    <p class="text-slate-400 text-xs font-semibold mb-0.5">Mahasiswa</p>
                    <p class="font-bold text-slate-900 text-sm">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold mb-0.5">Asrama &amp; Kamar</p>
                    <p class="font-bold text-slate-900 text-sm">
                        {{ $order->dormitory }}
                        @if($order->room_number) <span class="text-blue-600">({{ $order->room_number }})</span> @endif
                    </p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold mb-0.5">Berat &amp; Total Item</p>
                    <p class="font-bold text-slate-900 text-sm">{{ $order->weight }} kg &bull; {{ $order->totalItemsCount() }} pcs</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs font-semibold mb-0.5">Jadwal Asrama</p>
                    <p class="font-bold text-slate-900 text-sm">{{ $dormMeta['schedule'] ?? '-' }}</p>
                    <p class="text-[11px] text-slate-500">{{ $dormMeta['time'] ?? 'Sore s/d 20:00 WIB' }}</p>
                </div>
            </div>
        </div>

        <!-- STUDENT VERIFICATION & ISSUE REPORTING ACTION PANEL -->
        @if($isOwner)
            <div id="issueSection" class="bg-white rounded-2xl shadow-sm border-2 {{ $currentStatus === 'Diantar' ? 'border-amber-300' : 'border-slate-200' }} overflow-hidden mb-6 print:hidden">
                <div class="px-6 py-4 {{ $currentStatus === 'Diantar' ? 'bg-amber-50/80 border-b border-amber-200' : 'bg-slate-50 border-b border-slate-100' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-extrabold text-slate-900 text-sm">
                            {{ $currentStatus === 'Diantar' ? 'Laundry Sudah Diantar! Periksa Isi Pakaian Anda' : 'Verifikasi Penerimaan & Laporan Kendala' }}
                        </h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Cocokkan pakaian yang kembali dengan daftar {{ $order->totalItemsCount() }} item di bawah. Jika ada yang kurang, tertukar, atau belum diantar, segera laporkan.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                        @if($order->canBeConfirmedBy(Auth::user()))
                            <form action="{{ route('orders.confirm', $order) }}" method="POST"
                                  onsubmit="return confirm('Konfirmasi seluruh isi pakaian sudah diterima lengkap dan sesuai?')">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    Konfirmasi Lengkap &amp; Sesuai
                                </button>
                            </form>
                        @endif
                        <button type="button" @click="showIssueForm = !showIssueForm"
                                class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-extrabold text-xs transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span x-text="showIssueForm ? 'Tutup Form Laporan' : 'Laporkan Masalah'"></span>
                        </button>
                    </div>
                </div>

                <!-- Expandable Issue Reporting Form -->
                <div x-show="showIssueForm" x-cloak x-transition class="p-6 bg-rose-50/30">
                    @if ($errors->any())
                        <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs">
                            <ul class="list-disc ml-4 space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.issues.store', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-2">1. Jenis Kendala</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($issueTypes as $tKey => $tMeta)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="issue_type" value="{{ $tKey }}" x-model="issueType" class="sr-only peer">
                                        <div class="p-3.5 rounded-xl border-2 bg-white border-slate-200 hover:border-rose-300 peer-checked:border-rose-600 peer-checked:bg-rose-50/60 transition">
                                            <div class="font-bold text-xs text-slate-900">{{ $tMeta['label'] }}</div>
                                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $tMeta['hint'] }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Affected Items Picker (shown for pakaian_kurang / pakaian_tertukar / rusak_kotor) -->
                        @if(!empty($structuredItems))
                            <div x-show="issueType !== 'belum_diantar'" x-cloak>
                                <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                                    2. Pakaian Mana yang Bermasalah / Selisih? <span class="font-normal text-slate-500">(opsional — membantu petugas mencocokkan pakaian tertukar)</span>
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 bg-white p-3 rounded-xl border border-slate-200">
                                    @foreach($structuredItems as $catKey => $origQty)
                                        @if(isset($categories[$catKey]))
                                            <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-slate-50 border border-slate-200/80">
                                                <div>
                                                    <div class="text-xs font-bold text-slate-800">{{ $categories[$catKey]['label'] }}</div>
                                                    <div class="text-[11px] text-slate-400">Tercatat saat drop: {{ $origQty }} pcs</div>
                                                </div>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-[11px] text-slate-500">Selisih:</span>
                                                    <input type="number" name="affected_items[{{ $catKey }}]" min="0" max="{{ $origQty }}"
                                                           value="{{ old('affected_items.' . $catKey, 0) }}"
                                                           class="w-14 h-8 px-1.5 py-0 text-center font-bold text-xs border border-slate-300 rounded-lg focus:border-rose-500 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                                Detail Kendala <span class="text-rose-600">*</span>
                            </label>
                            <textarea name="description" rows="3" required
                                      placeholder="Contoh: 1 Kemeja Putih ukuran L saya tertukar dengan kemeja ukuran M warna biru muda, atau laundry belum sampai di lobby asrama sampai jam 20:00..."
                                      class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 outline-none">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                                Foto Bukti <span class="font-normal text-slate-400">(opsional, maks 3MB — sangat membantu untuk pakaian tertukar/rusak)</span>
                            </label>
                            <input type="file" name="photo" accept="image/*"
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-slate-800 cursor-pointer">
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" @click="showIssueForm = false" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 text-xs font-bold">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition">
                                Kirim Laporan ke Petugas Laundry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 cols: Clothing Checklist + Issues Thread + History -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Reported Issues Card -->
                @if($order->issues->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-sm border border-rose-200 overflow-hidden">
                        <div class="px-6 py-4 bg-rose-50/70 border-b border-rose-100 flex items-center justify-between">
                            <h2 class="font-extrabold text-rose-900 text-sm">Riwayat Laporan Kendala ({{ $order->issues->count() }})</h2>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach($order->issues as $issue)
                                @php
                                    $tMeta = $issue->typeMeta();
                                    $sMeta = $issue->statusMeta();
                                @endphp
                                <div class="p-5 space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold border {{ $tMeta['badge'] }}">{{ $tMeta['label'] }}</span>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $sMeta['badge'] }}">{{ $sMeta['label'] }}</span>
                                    </div>
                                    <p class="text-sm text-slate-700">{{ $issue->description }}</p>

                                    @if(!empty($issue->affected_items))
                                        <div class="flex flex-wrap gap-1.5">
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
                                        <a href="{{ $issue->photoUrl() }}" target="_blank" class="inline-block">
                                            <img src="{{ $issue->photoUrl() }}" alt="Bukti kendala" class="h-32 rounded-xl border border-slate-200 object-cover hover:opacity-90 transition">
                                        </a>
                                    @endif

                                    @if($issue->admin_resolution)
                                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                                            <div class="font-extrabold mb-0.5">
                                                Tindak Lanjut Petugas
                                                @if($issue->resolver) ({{ $issue->resolver->name }}) @endif:
                                            </div>
                                            <p>{{ $issue->admin_resolution }}</p>
                                        </div>
                                    @endif

                                    <div class="text-[11px] text-slate-400">Dilaporkan {{ $issue->created_at->format('d M Y, H:i') }} WIB</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Structured Clothing Breakdown -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="font-bold text-slate-900 text-sm">Checklist Pakaian Saat Drop</h2>
                        <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full">
                            {{ $order->totalItemsCount() }} total item
                        </span>
                    </div>
                    <div class="p-6 space-y-4">
                        @if(!empty($structuredItems))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($structuredItems as $key => $qty)
                                    @if(isset($categories[$key]))
                                        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                            <div>
                                                <div class="font-semibold text-sm text-slate-800">{{ $categories[$key]['label'] }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $categories[$key]['group'] }}</div>
                                            </div>
                                            <span class="w-8 h-8 rounded-lg bg-blue-600 text-white font-extrabold text-xs flex items-center justify-center">
                                                {{ $qty }}x
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if($order->clothing_list)
                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/70">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ringkasan Teks</p>
                                <pre class="whitespace-pre-wrap text-slate-700 font-medium text-sm leading-relaxed font-sans">{{ $order->clothing_list }}</pre>
                            </div>
                        @endif

                        @if($order->notes)
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                                <p class="text-xs font-bold text-amber-800 mb-1">Catatan Khusus Petugas:</p>
                                <p class="text-sm text-amber-900">{{ $order->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Status Log -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="font-bold text-slate-900 text-sm">Catatan Aktivitas Order</h2>
                    </div>
                    <div class="p-6">
                        <ol class="relative border-l-2 border-slate-200 ml-3 space-y-5">
                            @forelse($order->statusHistories as $history)
                                @php $hMeta = \App\Support\LaundryCatalog::statusMeta($history->to_status); @endphp
                                <li class="ml-5">
                                    <span class="absolute -left-[9px] w-4 h-4 rounded-full {{ $hMeta['dot'] }} ring-4 ring-white"></span>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-bold border {{ $hMeta['badge'] }}">
                                            {{ $history->to_status }}
                                        </span>
                                        <span class="text-xs text-slate-400">{{ $history->created_at->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                    @if($history->note)
                                        <p class="text-sm text-slate-600 mt-1">{{ $history->note }}</p>
                                    @endif
                                    @if($history->changedBy)
                                        <p class="text-[11px] text-slate-400 mt-0.5">Oleh: {{ $history->changedBy->name }}</p>
                                    @endif
                                </li>
                            @empty
                                <li class="ml-5 text-sm text-slate-500">Order dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB.</li>
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                @if($order->user)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h2 class="font-bold text-slate-900 text-sm">Pemilik Laundry</h2>
                        </div>
                        <div class="p-5 space-y-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $order->user->getProfilePhotoUrl() }}" alt="Foto" class="w-11 h-11 rounded-full object-cover ring-2 ring-blue-100">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 text-sm truncate">{{ $order->user->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ $order->user->email }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                @if($order->user->nim)
                                    <div class="bg-slate-50 px-3 py-2 rounded-lg"><span class="text-slate-400 block">NIM</span><span class="font-bold text-slate-700">{{ $order->user->nim }}</span></div>
                                @endif
                                @if($order->user->phone)
                                    <div class="bg-slate-50 px-3 py-2 rounded-lg"><span class="text-slate-400 block">WhatsApp</span><span class="font-bold text-slate-700">{{ $order->user->phone }}</span></div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if($isAdmin)
                    <div class="bg-white rounded-2xl shadow-sm border border-indigo-200 overflow-hidden print:hidden">
                        <div class="px-6 py-4 border-b border-indigo-100 bg-indigo-50/50">
                            <h2 class="font-bold text-indigo-900 text-sm">Update Status (Admin)</h2>
                        </div>
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="p-5 space-y-3">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-800 focus:border-indigo-500 outline-none">
                                @foreach(\App\Support\LaundryCatalog::statusKeys() as $st)
                                    <option value="{{ $st }}" @selected($currentStatus === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="note" placeholder="Catatan opsional (mis. diantar ke lobby sore)..."
                                   class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-700 focus:border-indigo-500 outline-none">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-sm transition">
                                Simpan &amp; Notifikasi Mahasiswa
                            </button>
                        </form>
                    </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden print:hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="font-bold text-slate-900 text-sm">Aksi</h2>
                    </div>
                    <div class="p-5 space-y-2.5">
                        @can('update', $order)
                            <a href="{{ route('orders.edit', $order) }}"
                               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition text-sm">
                                Edit Daftar Pakaian
                            </a>
                        @endcan

                        @can('delete', $order)
                            <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus order {{ $order->tracking_code ?? '#' . $order->id }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold py-2.5 px-4 rounded-xl transition text-sm">
                                    Hapus Order
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-laundry-layout>
