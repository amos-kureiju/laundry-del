@props([
    'title' => 'Laundry Del - Sistem Laundry Asrama IT Del',
    'subtitle' => 'Institut Teknologi Del',
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="antialiased bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Unified Responsive Navigation -->
    <nav x-data="{ mobileOpen: false, notifOpen: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-sm print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo-del.jpg') }}" alt="Logo IT Del"
                         class="w-9 h-9 rounded-xl object-contain ring-1 ring-slate-200 bg-white p-0.5 group-hover:scale-105 transition"
                         onerror="this.style.display='none'">
                    <div>
                        <div class="font-extrabold text-base text-slate-900 tracking-tight leading-none">Laundry Del</div>
                        <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $subtitle }}</div>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-100/80' }}">
                        Beranda
                    </a>
                    <a href="{{ route('home') }}#jadwal"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-blue-700 hover:bg-slate-100/80 transition">
                        Jadwal Asrama
                    </a>
                    @auth
                        <a href="{{ route('orders.create') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('orders.create') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-100/80' }}">
                            Input Laundry
                        </a>
                        <a href="{{ route('profile') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('profile') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:text-blue-700 hover:bg-slate-100/80' }}">
                            Riwayat &amp; Verifikasi
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-1.5 {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white shadow-sm' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                Admin Panel
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Right Controls -->
                <div class="flex items-center gap-2.5">
                    @auth
                        @php
                            $unreadCount = Auth::user()->unreadNotifications()->count();
                            $recentNotifications = Auth::user()->notifications()->latest()->take(6)->get();
                        @endphp

                        <!-- Notification Bell -->
                        <div class="relative">
                            <button @click="notifOpen = !notifOpen" @click.away="notifOpen = false" type="button"
                                    class="relative p-2 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-blue-700 transition"
                                    aria-label="Notifikasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="notifOpen" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                                <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                    <span class="font-bold text-sm text-slate-800">Notifikasi</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.readAll') }}">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                                                Tandai semua dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                                    @forelse($recentNotifications as $notif)
                                        <a href="{{ route('notifications.read', $notif->id) }}"
                                           class="block px-4 py-3 hover:bg-blue-50/50 transition {{ is_null($notif->read_at) ? 'bg-blue-50/30' : '' }}">
                                            <div class="flex items-start gap-2.5">
                                                <span class="mt-1.5 w-2 h-2 rounded-full flex-shrink-0 {{ is_null($notif->read_at) ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-slate-800">{{ $notif->data['title'] ?? 'Notifikasi Laundry' }}</p>
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $notif->data['message'] ?? '' }}</p>
                                                    <p class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center text-xs text-slate-400">
                                            Belum ada notifikasi. Update pengantaran &amp; komplain akan muncul di sini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- User Pill -->
                        <div class="hidden sm:flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full bg-slate-100/80 border border-slate-200/80">
                            <a href="{{ route('profile') }}" class="flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-blue-700 transition">
                                <img src="{{ Auth::user()->getProfilePhotoUrl() }}" alt="Foto" class="w-7 h-7 rounded-full object-cover ring-2 ring-white">
                                <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            </a>
                            <span class="text-slate-300">|</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-rose-500 hover:text-rose-700 transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-bold text-slate-700 hover:text-blue-700 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">
                                Daftar
                            </a>
                        @endif
                    @endauth

                    <!-- Mobile Toggle -->
                    <button @click="mobileOpen = !mobileOpen" type="button"
                            class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition" aria-label="Menu">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak x-transition class="md:hidden bg-white border-t border-slate-100 px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Beranda</a>
            <a href="{{ route('home') }}#jadwal" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Jadwal Asrama</a>
            @auth
                <a href="{{ route('orders.create') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Input Laundry</a>
                <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">Riwayat &amp; Verifikasi</a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-indigo-700 bg-indigo-50">Admin Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-bold text-rose-600 hover:bg-rose-50">Keluar ({{ Auth::user()->name }})</button>
                </form>
            @endauth
        </div>
    </nav>

    <!-- Global Flash Alerts -->
    @if (session('success') || session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition
             class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4 print:hidden">
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2.5 text-sm font-semibold">
                        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2.5 text-sm font-semibold">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-700">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-8 mt-16 border-t border-slate-800 print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2.5">
                <span class="font-bold text-white text-sm">Laundry Del</span>
                <span>&bull;</span>
                <span>Sistem Manajemen Laundry Asrama Institut Teknologi Del (Sore s/d 20:00 WIB &bull; Antar H+1)</span>
            </div>
            <div>&copy; {{ date('Y') }} Laundry Del. All rights reserved.</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
