<x-laundry-layout title="Formulir Drop Laundry - Laundry Del" subtitle="Formulir Drop Laundry">
    <!-- Hero Banner -->
    <div class="bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 pt-10 pb-20 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-blue-100 text-xs font-bold mb-4">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                </span>
                Drop Sore s/d 20:00 WIB &bull; Antar Kembali Besok (H+1)
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-2">
                Formulir Drop Laundry
            </h1>
            <p class="text-sm sm:text-base text-blue-100/90 max-w-xl mx-auto">
                Catat rincian 16 kategori pakaian Anda secara akurat agar mudah dicek saat diantar besok dan mencegah pakaian tertukar atau kurang.
            </p>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 -mt-12 pb-8"
         x-data="{
            dormitory: @js(old('dormitory', $user->dormitory ?? '')),
            dormMap: @js($dormitories),
            selectedSchedule() {
                return this.dormMap[this.dormitory] || null;
            }
         }">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
            @if ($errors->any())
                <div class="mx-6 mt-6 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                    <div class="font-bold mb-1">Periksa kembali data Anda:</div>
                    <ul class="list-disc ml-5 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf

                <!-- 01. Identitas Mahasiswa -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">01</span>
                        <span>Nama Lengkap &amp; Kamar</span>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full ml-auto">Auto-terisi dari profil</span>
                    </label>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <input type="text" name="customer_name"
                                   value="{{ old('customer_name', $user->name) }}"
                                   class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium"
                                   placeholder="Nama lengkap sesuai KTM" required>
                            @error('customer_name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <input type="text" name="room_number"
                                   value="{{ old('room_number', $user->room_number) }}"
                                   class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium"
                                   placeholder="No. Kamar (mis. 204A)">
                        </div>
                    </div>
                </div>

                <!-- 02. Asrama + Live Pickup & H+1 Delivery Schedule -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">02</span>
                        <span>Pilih Lokasi Asrama</span>
                    </label>
                    <select name="dormitory" x-model="dormitory" required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium cursor-pointer">
                        <option value="" disabled>-- Pilih Lokasi Asrama Anda --</option>
                        @foreach($dormitories as $dormName => $info)
                            <option value="{{ $dormName }}">{{ $dormName }} ({{ $info['schedule'] }})</option>
                        @endforeach
                    </select>
                    @error('dormitory') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror

                    <div x-show="selectedSchedule()" x-cloak x-transition
                         class="mt-2.5 flex items-start gap-3 px-4 py-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div>
                                <span class="font-bold">Jadwal Jemput <span x-text="dormitory"></span>:</span>
                                <span class="font-semibold text-blue-700" x-text="selectedSchedule()?.schedule + ' • ' + selectedSchedule()?.time"></span>
                            </div>
                            <div class="text-blue-700 mt-0.5">
                                <span class="font-bold">Pengantaran Kembali:</span>
                                <span x-text="selectedSchedule()?.delivery_schedule + ' (sore s/d 20:00 WIB)'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 03 & 04. Interactive 16-Category Clothing Builder + Weight -->
                <x-clothing-builder
                    :grouped-categories="$groupedCategories"
                    :initial-items="old('clothing_items', [])"
                    :initial-custom-text="old('clothing_list', '')"
                    :initial-weight="old('weight', '')"
                />

                <!-- 05. Optional Notes -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-slate-700 text-white text-xs font-extrabold flex items-center justify-center">05</span>
                        <span>Ciri Khusus Pakaian / Catatan Petugas</span>
                        <span class="text-xs font-normal text-slate-400">(opsional — membantu mencegah tertukar)</span>
                    </label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-sm text-slate-700"
                           placeholder="Contoh: Kemeja putih ada inisial 'B' di kerah, pisahkan baju putih...">
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-base py-4 rounded-xl shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Daftar Laundry &amp; Jadwalkan Antar H+1
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-laundry-layout>
