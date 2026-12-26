@props([
    'groupedCategories' => [],
    'initialItems' => [],
    'initialCustomText' => '',
    'initialWeight' => '',
    'maxWeight' => 5.0,
])

@php
    $flatCategories = \App\Support\LaundryCatalog::CLOTHING_CATEGORIES;
    $groupNames = array_keys($groupedCategories);
    $seedItems = [];
    foreach ($flatCategories as $key => $meta) {
        $seedItems[$key] = (int) ($initialItems[$key] ?? 0);
    }
@endphp

<div x-data="{
        activeGroup: 'Semua',
        groups: @js($groupNames),
        categories: @js($flatCategories),
        items: @js($seedItems),
        weight: @js($initialWeight !== '' && $initialWeight !== null ? (string) $initialWeight : ''),
        autoSyncWeight: @js($initialWeight === '' || $initialWeight === null),
        maxWeight: {{ $maxWeight }},
        increment(key) {
            if ((this.items[key] || 0) < 50) {
                this.items[key] = (this.items[key] || 0) + 1;
                if (this.autoSyncWeight) this.syncWeight();
            }
        },
        decrement(key) {
            if ((this.items[key] || 0) > 0) {
                this.items[key] = this.items[key] - 1;
                if (this.autoSyncWeight) this.syncWeight();
            }
        },
        resetAll() {
            Object.keys(this.items).forEach(k => this.items[k] = 0);
            if (this.autoSyncWeight) this.weight = '';
        },
        totalItems() {
            return Object.values(this.items).reduce((a, b) => a + (parseInt(b) || 0), 0);
        },
        groupCount(groupName) {
            return Object.entries(this.categories)
                .filter(([k, m]) => m.group === groupName)
                .reduce((sum, [k]) => sum + (parseInt(this.items[k]) || 0), 0);
        },
        estimatedWeight() {
            let total = 0;
            for (const [k, qty] of Object.entries(this.items)) {
                const n = parseInt(qty) || 0;
                if (n > 0 && this.categories[k]) {
                    total += n * parseFloat(this.categories[k].est_weight);
                }
            }
            return Math.round(total * 10) / 10;
        },
        syncWeight() {
            const est = this.estimatedWeight();
            if (est > 0) {
                this.weight = Math.min(this.maxWeight, Math.max(0.1, est)).toFixed(1);
            } else {
                this.weight = '';
            }
        },
        activeWeightNum() {
            return parseFloat(this.weight) || 0;
        },
        capacityPercent() {
            return Math.min(100, Math.round((this.activeWeightNum() / this.maxWeight) * 100));
        },
        selectedEntries() {
            return Object.entries(this.items)
                .filter(([k, qty]) => parseInt(qty) > 0)
                .map(([k, qty]) => ({ key: k, qty: parseInt(qty), label: this.categories[k].label }));
        }
    }"
    class="space-y-6">

    <!-- Section 3: Interactive 16-Category Clothing Builder -->
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <label class="flex items-center gap-2 font-bold text-slate-800 text-sm">
                <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">03</span>
                <span>Pilih Rincian Pakaian (16 Kategori Resmi Laundry Del)</span>
            </label>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200"
                      x-text="totalItems() + ' item dipilih'"></span>
                <button type="button" @click="resetAll()" x-show="totalItems() > 0" x-cloak
                        class="text-xs font-semibold text-rose-600 hover:text-rose-800 px-2 py-1 rounded-lg hover:bg-rose-50 transition">
                    Reset
                </button>
            </div>
        </div>

        <!-- Category Group Filter Tabs -->
        <div class="flex flex-wrap gap-1.5 mb-4">
            <button type="button" @click="activeGroup = 'Semua'"
                    :class="activeGroup === 'Semua' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                Semua (16)
            </button>
            <template x-for="g in groups" :key="g">
                <button type="button" @click="activeGroup = g"
                        :class="activeGroup === g ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    <span x-text="g"></span>
                    <span x-show="groupCount(g) > 0" x-cloak
                          :class="activeGroup === g ? 'bg-white/25 text-white' : 'bg-blue-600 text-white'"
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-extrabold"
                          x-text="groupCount(g)"></span>
                </button>
            </template>
        </div>

        <!-- 16-Item Stepper Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/80">
            @foreach($flatCategories as $key => $meta)
                <div x-show="activeGroup === 'Semua' || activeGroup === '{{ $meta['group'] }}'"
                     :class="(items['{{ $key }}'] || 0) > 0 ? 'border-blue-400 bg-blue-50/60 ring-1 ring-blue-200' : 'border-slate-200 bg-white hover:border-slate-300'"
                     class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl border transition">
                    <div class="min-w-0">
                        <div class="font-semibold text-sm text-slate-800 truncate">{{ $meta['label'] }}</div>
                        <div class="text-[11px] text-slate-400">~{{ number_format($meta['est_weight'], 2) }} kg/pcs &bull; {{ $meta['group'] }}</div>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <button type="button" @click="decrement('{{ $key }}')"
                                :disabled="(items['{{ $key }}'] || 0) <= 0"
                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-40 text-slate-700 font-bold flex items-center justify-center transition">
                            &minus;
                        </button>
                        <input type="number"
                               name="clothing_items[{{ $key }}]"
                               x-model.number="items['{{ $key }}']"
                               @input="if (autoSyncWeight) syncWeight()"
                               min="0" max="50"
                               class="w-12 h-8 px-1 py-0 text-center font-bold text-sm text-slate-900 border border-slate-200 rounded-lg focus:border-blue-500 focus:ring-0 bg-white [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button" @click="increment('{{ $key }}')"
                                class="w-8 h-8 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold flex items-center justify-center shadow-sm transition">
                            +
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Selected Summary Chips -->
        <div x-show="selectedEntries().length > 0" x-cloak class="mt-3 p-3.5 rounded-xl bg-blue-50/70 border border-blue-200/80">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-blue-900">Ringkasan Isi Laundry Bag:</span>
                <span class="text-xs font-bold text-blue-700" x-text="'Estimasi ~' + estimatedWeight().toFixed(1) + ' kg'"></span>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <template x-for="entry in selectedEntries()" :key="entry.key">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-blue-200 text-xs font-semibold text-slate-700 shadow-sm">
                        <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center" x-text="entry.qty"></span>
                        <span x-text="entry.label"></span>
                        <button type="button" @click="items[entry.key] = 0; if (autoSyncWeight) syncWeight()"
                                class="text-slate-400 hover:text-rose-500 ml-0.5 font-bold">&times;</button>
                    </span>
                </template>
            </div>
        </div>

        @error('clothing_items')
            <p class="text-rose-600 text-xs font-semibold mt-2">{{ $message }}</p>
        @enderror

        <!-- Optional Extra / Custom Items -->
        <div class="mt-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                Item Tambahan / Rincian Khusus <span class="font-normal text-slate-400">(opsional jika item tidak ada di daftar di atas)</span>
            </label>
            <textarea name="clothing_list" rows="2"
                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-700 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none"
                      placeholder="Contoh: 1 Jas Almamater IT Del, 1 Sarung Bantal...">{{ old('clothing_list', $initialCustomText) }}</textarea>
            @error('clothing_list') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Section 4: Weight + Live Capacity Bar -->
    <div>
        <div class="flex items-center justify-between mb-2">
            <label class="flex items-center gap-2 font-bold text-slate-800 text-sm">
                <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-extrabold flex items-center justify-center">04</span>
                <span>Estimasi Berat Cucian</span>
            </label>
            <button type="button" @click="autoSyncWeight = true; syncWeight()" x-show="estimatedWeight() > 0" x-cloak
                    class="text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-200 transition">
                Gunakan Estimasi (<span x-text="Math.min(maxWeight, estimatedWeight()).toFixed(1)"></span> kg)
            </button>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 items-center">
            <div>
                <div class="relative">
                    <input type="number" step="0.1" min="0.1" max="{{ $maxWeight }}" name="weight"
                           x-model="weight"
                           @input="autoSyncWeight = false"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 pr-12 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none text-slate-900 font-bold text-lg"
                           placeholder="0.0" required>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Kg</span>
                </div>
                @error('weight') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-xl p-3.5 border transition"
                 :class="estimatedWeight() > maxWeight ? 'bg-rose-50 border-rose-200' : (activeWeightNum() >= 4 ? 'bg-amber-50 border-amber-200' : 'bg-slate-50 border-slate-200')">
                <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                    <span class="text-slate-700">Kapasitas Bag</span>
                    <span :class="estimatedWeight() > maxWeight ? 'text-rose-600' : 'text-slate-600'"
                          x-text="activeWeightNum().toFixed(1) + ' / ' + maxWeight.toFixed(1) + ' kg'"></span>
                </div>
                <div class="w-full h-2.5 bg-white rounded-full overflow-hidden border border-slate-200">
                    <div class="h-full rounded-full transition-all duration-300"
                         :class="activeWeightNum() > maxWeight ? 'bg-rose-500' : (activeWeightNum() >= 4 ? 'bg-amber-500' : 'bg-emerald-500')"
                         :style="'width: ' + capacityPercent() + '%'"></div>
                </div>
                <p class="text-[11px] mt-1.5"
                   :class="estimatedWeight() > maxWeight ? 'text-rose-700 font-semibold' : 'text-slate-500'"
                   x-text="estimatedWeight() > maxWeight ? 'Estimasi pakaian melebihi 5 kg! Pertimbangkan membagi menjadi 2 bag.' : 'Batas maksimal 5.0 kg per laundry bag.'"></p>
            </div>
        </div>
    </div>
</div>

