<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Laundry Bag - {{ $order->tracking_code }}</title>
    @vite(['resources/css/app.css'])
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .tag-card { box-shadow: none !important; border: 2px dashed #1e293b !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center justify-center p-6 font-sans">

    <div class="no-print mb-5 flex items-center gap-3">
        <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 font-bold text-sm hover:bg-slate-50">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow">
            Cetak Label Laundry Bag
        </button>
    </div>

    <!-- Printable Bag Label -->
    <div class="tag-card w-full max-w-md bg-white rounded-2xl shadow-xl border-2 border-dashed border-slate-300 overflow-hidden">
        <div class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
            <div>
                <div class="text-xs uppercase tracking-widest text-blue-300 font-bold">LABEL LAUNDRY BAG &bull; IT DEL</div>
                <div class="text-2xl font-black tracking-tight mt-0.5 font-mono">{{ $order->tracking_code }}</div>
            </div>
            <div class="text-right">
                <div class="text-[10px] uppercase text-slate-400 font-bold">Berat</div>
                <div class="text-xl font-extrabold text-emerald-400">{{ $order->weight }} kg</div>
            </div>
        </div>

        <div class="p-6 flex gap-5 items-center border-b border-slate-200">
            <div id="qrcode" class="p-2 bg-white border border-slate-200 rounded-xl flex-shrink-0"></div>
            <div class="space-y-1.5 min-w-0">
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Nama Mahasiswa</div>
                    <div class="font-extrabold text-slate-900 text-base leading-tight">{{ $order->customer_name }}</div>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Asrama &amp; Kamar</div>
                    <div class="font-bold text-blue-700 text-sm">
                        {{ $order->dormitory }}
                        @if($order->room_number) &bull; Kamar {{ $order->room_number }} @endif
                    </div>
                </div>
                @if($order->user?->nim)
                    <div class="text-xs font-semibold text-slate-500">NIM: {{ $order->user->nim }}</div>
                @endif
                <div class="text-[11px] font-bold text-emerald-700">
                    Target Antar (H+1): {{ $order->expected_delivery_at?->format('d M Y') ?? 'Besok Sore' }}
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Checklist Pakaian (Anti-Tertukar)</span>
                <span class="text-xs font-extrabold text-slate-800">{{ $order->totalItemsCount() }} pcs</span>
            </div>
            <pre class="whitespace-pre-wrap text-xs text-slate-700 font-medium leading-relaxed font-sans">{{ $order->clothing_list }}</pre>
            @if($order->notes)
                <div class="mt-2 pt-2 border-t border-slate-200 text-xs font-semibold text-amber-800">
                    Ciri Khusus: {{ $order->notes }}
                </div>
            @endif
        </div>

        <div class="px-6 py-3 bg-white border-t border-slate-200 text-center text-[11px] text-slate-500">
            Scan QR untuk membuka daftar pakaian &amp; verifikasi isi di Laundry Del
        </div>
    </div>

    <script>
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('qrcode'), {
                text: @js(route('orders.show', $order)),
                width: 112,
                height: 112,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    </script>
</body>
</html>
