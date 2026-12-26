<x-laundry-layout title="Profil & Riwayat Laundry - Laundry Del" subtitle="Profil & Verifikasi">
    <!-- Hero Header -->
    <div class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 pt-10 pb-28 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="relative group">
                    <img src="{{ $user->getProfilePhotoUrl() }}" alt="Foto Profil"
                         class="w-28 h-28 rounded-full border-4 border-white/20 shadow-2xl object-cover">
                    <label for="photo-upload"
                           class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <span class="text-white text-xs font-bold">Ubah Foto</span>
                    </label>
                </div>

                <div class="text-center md:text-left flex-1">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $user->name }}</h1>
                        @if($user->isAdmin())
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-500 text-white">Admin</span>
                        @endif
                    </div>
                    <p class="text-slate-300 text-sm mt-1">
                        {{ $user->email }}
                        @if($user->nim) &bull; NIM {{ $user->nim }} @endif
                    </p>
                    <div class="flex flex-wrap gap-2 justify-center md:justify-start mt-3">
                        @if($user->dormitory)
                            <span class="bg-white/10 text-blue-100 text-xs font-semibold px-3 py-1 rounded-lg border border-white/15">
                                {{ $user->dormitory }} @if($user->room_number) ({{ $user->room_number }}) @endif
                            </span>
                        @endif
                        @if($user->program_studi)
                            <span class="bg-white/10 text-blue-100 text-xs font-semibold px-3 py-1 rounded-lg border border-white/15">
                                {{ $user->program_studi }}
                            </span>
                        @endif
                        @if($user->angkatan)
                            <span class="bg-white/10 text-blue-100 text-xs font-semibold px-3 py-1 rounded-lg border border-white/15">
                                Angkatan {{ $user->angkatan }}
                            </span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('orders.create') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Input Laundry Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Main Overlapping Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10 pb-12">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-200/80">
                <div class="text-xs font-semibold text-slate-500">Total Order</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_orders'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-md border border-amber-200/80">
                <div class="text-xs font-semibold text-amber-600">Menunggu Verifikasi</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['awaiting_confirmation'] ?? 0 }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-200/80">
                <div class="text-xs font-semibold text-emerald-600">Selesai &amp; Sesuai</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['completed_orders'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-md border border-slate-200/80">
                <div class="text-xs font-semibold text-blue-600">Total Berat</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($stats['total_weight'], 1) }} <span class="text-xs text-slate-400">kg</span></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Edit Profile -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100">
                        <h2 class="font-bold text-slate-900 text-sm">Edit Profil Mahasiswa</h2>
                        <p class="text-xs text-slate-500">Data asrama &amp; kamar otomatis terisi di form drop laundry.</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                        @csrf
                        <input type="file" name="profile_photo" id="photo-upload" class="hidden" accept="image/*" onchange="this.form.submit()">
                        @error('profile_photo') <p class="text-rose-600 text-xs font-semibold">{{ $message }}</p> @enderror

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:border-blue-500 outline-none">
                            @error('name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">NIM</label>
                                <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" placeholder="11S22001"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:border-blue-500 outline-none">
                                @error('nim') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">No. Kamar</label>
                                <input type="text" name="room_number" value="{{ old('room_number', $user->room_number) }}" placeholder="204A"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:border-blue-500 outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08123456789"
                                   class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Asrama</label>
                            <select name="dormitory" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:border-blue-500 outline-none">
                                <option value="">Pilih Asrama</option>
                                @foreach($dormitories as $dorm)
                                    <option value="{{ $dorm }}" @selected(old('dormitory', $user->dormitory) === $dorm)>{{ $dorm }}</option>
                                @endforeach
                            </select>
                            @error('dormitory') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Program Studi</label>
                            <select name="program_studi" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:border-blue-500 outline-none">
                                <option value="">Pilih Program Studi</option>
                                @foreach($studyPrograms as $prodi)
                                    <option value="{{ $prodi }}" @selected(old('program_studi', $user->program_studi) === $prodi)>{{ $prodi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Angkatan</label>
                            <select name="angkatan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:border-blue-500 outline-none">
                                <option value="">Pilih Tahun</option>
                                @for($year = date('Y'); $year >= 2015; $year--)
                                    <option value="{{ $year }}" @selected((int) old('angkatan', $user->angkatan) === $year)>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl text-sm shadow-sm transition">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Laundry History & Verification -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-slate-900 text-sm">Riwayat &amp; Verifikasi Laundry</h2>
                            <p class="text-xs text-slate-500">Buka detail order saat cucian kembali untuk konfirmasi isi atau laporkan kendala.</p>
                        </div>
                        <span class="text-xs font-bold bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                            {{ $allOrders->total() }} Order
                        </span>
                    </div>

                    @if($allOrders->isEmpty())
                        <div class="p-14 text-center">
                            <h3 class="text-base font-bold text-slate-700">Belum Ada Riwayat Laundry</h3>
                            <p class="text-xs text-slate-500 mt-1 mb-5">Mulai catat daftar laundry bag Anda sore ini.</p>
                            <a href="{{ route('orders.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-sm transition">
                                + Input Laundry Pertama
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        <th class="py-3 px-5">Kode &amp; Target Antar</th>
                                        <th class="py-3 px-4">Rincian</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-sm">
                                    @foreach($allOrders as $order)
                                        @php $oMeta = $order->statusMeta(); @endphp
                                        <tr class="{{ $order->isOverdue() ? 'bg-rose-50/40' : 'hover:bg-blue-50/30' }} transition">
                                            <td class="py-3.5 px-5 whitespace-nowrap">
                                                <a href="{{ route('orders.show', $order) }}" class="font-mono font-extrabold text-xs text-blue-700 hover:underline block">
                                                    {{ $order->tracking_code ?? '#' . $order->id }}
                                                </a>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <span class="text-[11px] text-slate-400">Antar: {{ $order->expected_delivery_at?->format('d M') ?? '-' }}</span>
                                                    @if($order->isOverdue())
                                                        <span class="px-1.5 py-0.5 rounded bg-rose-600 text-white text-[9px] font-extrabold">TERLAMBAT</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <div class="text-xs font-bold text-slate-700">{{ $order->totalItemsCount() }} item &bull; {{ $order->weight }} kg</div>
                                                <div class="text-[11px] text-slate-400 max-w-[200px] truncate">{{ str_replace("\n", ', ', $order->clothing_list) }}</div>
                                            </td>
                                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $oMeta['badge'] }}">
                                                    {{ $order->normalizedStatus() }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-5 text-right whitespace-nowrap text-xs font-bold">
                                                <div class="inline-flex items-center gap-2.5">
                                                    @if($order->normalizedStatus() === 'Diantar')
                                                        <a href="{{ route('orders.show', $order) }}" class="px-2.5 py-1 rounded-lg bg-amber-500 hover:bg-amber-600 text-white">Cek &amp; Konfirmasi</a>
                                                    @elseif($order->isOverdue())
                                                        <a href="{{ route('orders.show', ['order' => $order, 'report' => 1]) }}" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white">Lapor Belum Antar</a>
                                                    @else
                                                        <a href="{{ route('orders.show', $order) }}" class="text-slate-700 hover:text-blue-700">Detail</a>
                                                    @endif
                                                    <a href="{{ route('orders.tag', $order) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">Label</a>
                                                    @can('update', $order)
                                                        <a href="{{ route('orders.edit', $order) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($allOrders->hasPages())
                            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                                {{ $allOrders->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-laundry-layout>
