<x-laundry-layout title="Edit Order {{ $order->tracking_code ?? '#' . $order->id }} - Laundry Del" subtitle="Edit Order Laundry">
    @php
        $meta = $order->statusMeta();
        $isAdmin = Auth::user()->isAdmin();
    @endphp

    <div class="bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 pt-10 pb-20 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Edit Pesanan</p>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">{{ $order->tracking_code ?? '#' . $order->id }}</h1>
                <p class="text-sm text-blue-100/90 mt-1">Dibuat {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-bold text-sm {{ $meta['solid'] }} shadow-md self-start">
                {{ $order->normalizedStatus() }}
            </span>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 -mt-12 pb-8"
         x-data="{
            dormitory: @js(old('dormitory', $order->dormitory)),
            dormMap: @js($dormitories),
            selectedSchedule() {
                return this.dormMap[this.dormitory] || null;
            }
         }">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 overflow-hidden">
            @if ($errors->any())
                <div class="mx-6 mt-6 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                    <div class="font-bold mb-1">Terdapat kesalahan:</div>
                    <ul class="list-disc ml-5 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.update', $order) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- 01. Nama & Kamar -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">01</span>
                        <span>Nama Lengkap &amp; No. Kamar</span>
                    </label>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required
                                   class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium">
                        </div>
                        <div>
                            <input type="text" name="room_number" value="{{ old('room_number', $order->room_number) }}" placeholder="No. Kamar"
                                   class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium">
                        </div>
                    </div>
                </div>

                <!-- 02. Asrama -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">02</span>
                        <span>Asrama</span>
                    </label>
                    <select name="dormitory" x-model="dormitory" required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-800 font-medium">
                        @foreach($dormitories as $dormName => $info)
                            <option value="{{ $dormName }}" @selected(old('dormitory', $order->dormitory) === $dormName)>{{ $dormName }} ({{ $info['schedule'] }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- 03 & 04. Clothing Builder -->
                <x-clothing-builder
                    :grouped-categories="$groupedCategories"
                    :initial-items="old('clothing_items', $existingItems)"
                    :initial-custom-text="old('clothing_list', empty($existingItems) ? $order->clothing_list : '')"
                    :initial-weight="old('weight', $order->weight)"
                />

                <!-- 05. Catatan -->
                <div>
                    <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-2">
                        <span class="w-6 h-6 rounded-lg bg-slate-700 text-white text-xs font-extrabold flex items-center justify-center">05</span>
                        <span>Catatan Khusus</span>
                    </label>
                    <input type="text" name="notes" value="{{ old('notes', $order->notes) }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none"
                           placeholder="Catatan tambahan untuk petugas...">
                </div>

                <!-- 06. Status (Admin Only) -->
                @if($isAdmin)
                    <div class="pt-4 border-t border-slate-200">
                        <label class="flex items-center gap-2 font-bold text-slate-800 text-sm mb-3">
                            <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white text-xs font-extrabold flex items-center justify-center">06</span>
                            <span>Status Order</span>
                            <span class="text-[11px] font-bold bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full">Admin Only</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @foreach(\App\Support\LaundryCatalog::statusKeys() as $st)
                                @php $checked = old('status', $order->normalizedStatus()) === $st; @endphp
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="{{ $st }}" class="sr-only peer" @checked($checked)>
                                    <div class="px-3 py-2.5 rounded-xl border-2 text-center text-xs font-bold transition border-slate-200 text-slate-600 hover:border-indigo-300 peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-600">
                                        {{ $st }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <input type="text" name="status_note" value="{{ old('status_note') }}"
                               placeholder="Catatan perubahan status (opsional, akan tercatat di timeline)..."
                               class="mt-3 w-full border border-slate-300 rounded-xl px-4 py-2.5 text-xs text-slate-700 focus:border-indigo-500 outline-none">
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-md transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ $isAdmin ? route('admin.dashboard') : route('orders.show', $order) }}"
                       class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-center transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-laundry-layout>