@php
    $openHour = (string) config('gumi.operating_hours.open', '08:00');
    $closeHour = (string) config('gumi.operating_hours.close', '22:00');
    $nowTime = now('Asia/Jakarta')->format('H:i');
    $isClosed = $nowTime < $openHour || $nowTime > $closeHour;
    $isOrdersActive = request()->routeIs('admin.orders.*') || request()->routeIs('admin.dashboard');
    $isMenusActive = request()->routeIs('admin.menus.*');
    $isProfileActive = request()->routeIs('profile.*');
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Backoffice Admin - ' . config('app.name', 'Gumi Coffee') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data="{ sidebarOpen: false }"
          @keydown.escape.window="sidebarOpen = false"
          class="admin-shell min-h-screen flex bg-zinc-50 text-zinc-900 antialiased selection:bg-[#b22e3b] selection:text-white">

        <aside class="hidden lg:flex lg:flex-col lg:w-64 xl:w-72 shrink-0 bg-zinc-900 text-zinc-100 border-r border-zinc-800 justify-between">
            <div class="p-4 space-y-6">
                <div class="flex items-center justify-between px-2 pt-1 pb-4 border-b border-zinc-800">
                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center gap-2.5 focus-visible:outline-white">
                        <span class="w-8 h-8 rounded-lg bg-[#b22e3b] text-white inline-flex items-center justify-center font-black text-base tracking-tight">
                            g
                        </span>
                        <div>
                            <span class="block text-sm font-bold tracking-tight text-white leading-none">
                                Gumi Coffee
                            </span>
                            <span class="mt-1 block text-[11px] font-semibold uppercase tracking-wider text-zinc-300 leading-none">
                                BACKOFFICE POS
                            </span>
                        </div>
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                        Operasional Kedai
                    </p>
                    <nav aria-label="Navigasi Panel Admin" class="space-y-1">
                        <a href="{{ route('admin.orders.index') }}"
                           @if($isOrdersActive) aria-current="page" @endif
                           class="flex items-center justify-between min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isOrdersActive ? 'bg-[#b22e3b] text-white font-semibold shadow-sm' : 'text-zinc-200 hover:bg-zinc-800 hover:text-white' }}">
                            <span>Antrean Pesanan</span>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md {{ $isOrdersActive ? 'bg-black/25 text-white' : 'bg-zinc-800 text-zinc-300' }}">
                                POS
                            </span>
                        </a>

                        <a href="{{ route('admin.menus.index') }}"
                           @if($isMenusActive) aria-current="page" @endif
                           class="flex items-center justify-between min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isMenusActive ? 'bg-[#b22e3b] text-white font-semibold shadow-sm' : 'text-zinc-200 hover:bg-zinc-800 hover:text-white' }}">
                            <span>Katalog &amp; Stok Menu</span>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md {{ $isMenusActive ? 'bg-black/25 text-white' : 'bg-zinc-800 text-zinc-300' }}">
                                Menu
                            </span>
                        </a>
                    </nav>
                </div>

                <div class="space-y-1 pt-2 border-t border-zinc-800">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                        Pintasan &amp; Akun
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.menus.create') }}"
                           class="flex items-center min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-200 hover:bg-zinc-800 hover:text-white transition-colors">
                            <span>+ Tambah Menu Baru</span>
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           @if($isProfileActive) aria-current="page" @endif
                           class="flex items-center min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isProfileActive ? 'bg-zinc-800 text-white font-semibold' : 'text-zinc-200 hover:bg-zinc-800 hover:text-white' }}">
                            <span>Pengaturan Profil Admin</span>
                        </a>
                        <a href="{{ route('home') }}"
                           class="flex items-center justify-between min-h-[44px] px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-200 hover:bg-zinc-800 hover:text-white transition-colors">
                            <span>Lihat Storefront Publik</span>
                            <span class="text-xs text-zinc-300">↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-zinc-800 space-y-3 bg-zinc-950/50">
                <div class="px-2 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-xs space-y-1">
                    <div class="flex items-center justify-between text-zinc-300">
                        <span class="font-medium">Status Kedai</span>
                        <span class="font-semibold text-white">{{ $isClosed ? 'Sedang Tutup' : 'Sedang Buka' }}</span>
                    </div>
                    <p class="text-[11px] text-zinc-300 truncate">
                        Layanan Takeaway &amp; Pick-up POS
                    </p>
                </div>

                <div class="flex items-center justify-between gap-2 px-1">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-white truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-[11px] text-zinc-300 truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="min-h-[44px] inline-flex items-center px-3 py-1.5 rounded-lg bg-zinc-800 text-zinc-100 text-xs font-semibold border border-zinc-700 hover:bg-zinc-700 hover:text-white transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="w-full bg-white border-b border-zinc-200 sticky top-0 z-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between min-h-[64px] py-2 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="lg:hidden flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#b22e3b] text-white inline-flex items-center justify-center font-black text-base">
                                    g
                                </span>
                                <div>
                                    <span class="block text-sm font-bold text-zinc-900 leading-none">Gumi Coffee</span>
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-600 mt-0.5">BACKOFFICE POS</span>
                                </div>
                            </div>

                            <div class="hidden lg:flex items-center gap-2 text-xs font-medium text-zinc-600">
                                <span class="px-2.5 py-1 rounded-md bg-zinc-100 text-zinc-800 font-semibold">
                                    Status Kedai: {{ $isClosed ? 'Sedang Tutup' : 'Sedang Buka' }}
                                </span>
                                <span aria-hidden="true">•</span>
                                <span>Takeaway &amp; Pick-up POS</span>
                            </div>
                        </div>

                        <div class="hidden lg:flex items-center gap-3">
                            <a href="{{ route('home') }}"
                               class="admin-btn-secondary text-xs py-2 px-3.5">
                                Lihat Storefront Publik
                            </a>
                            <a href="{{ route('profile.edit') }}"
                               class="min-h-[44px] inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-zinc-100 text-zinc-900 text-xs font-semibold hover:bg-zinc-200 transition-colors">
                                <span>{{ Auth::user()->name }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-zinc-900 text-white text-[10px] font-bold uppercase">
                                    Admin
                                </span>
                            </a>
                        </div>

                        <div class="flex items-center gap-2 lg:hidden">
                            <a href="{{ route('home') }}"
                               class="admin-btn-secondary text-xs px-3 py-2">
                                Toko
                            </a>
                            <button type="button"
                                    @click="sidebarOpen = !sidebarOpen"
                                    :aria-expanded="sidebarOpen.toString()"
                                    aria-controls="admin-mobile-drawer"
                                    aria-label="Buka menu navigasi admin"
                                    class="min-h-[44px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-semibold hover:bg-zinc-800 transition-colors">
                                <span x-show="!sidebarOpen">Menu Admin</span>
                                <span x-show="sidebarOpen" x-cloak>Tutup</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:hidden bg-zinc-50 border-t border-zinc-200 px-4 py-2">
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.orders.index') }}"
                           @if($isOrdersActive) aria-current="page" @endif
                           class="min-h-[44px] inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold border transition-colors {{ $isOrdersActive ? 'bg-[#b22e3b] text-white border-[#b22e3b]' : 'bg-white text-zinc-800 border-zinc-300 hover:bg-zinc-100' }}">
                            Antrean Pesanan
                        </a>
                        <a href="{{ route('admin.menus.index') }}"
                           @if($isMenusActive) aria-current="page" @endif
                           class="min-h-[44px] inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold border transition-colors {{ $isMenusActive ? 'bg-[#b22e3b] text-white border-[#b22e3b]' : 'bg-white text-zinc-800 border-zinc-300 hover:bg-zinc-100' }}">
                            Katalog &amp; Stok Menu
                        </a>
                    </div>
                </div>

                <div id="admin-mobile-drawer"
                     x-show="sidebarOpen"
                     x-cloak
                     class="lg:hidden bg-zinc-900 text-zinc-100 border-t border-zinc-800 px-4 pt-4 pb-6 space-y-4">
                    <div class="text-xs font-medium text-zinc-300">
                        Status Kedai: <strong class="text-white">{{ $isClosed ? 'Sedang Tutup' : 'Sedang Buka' }}</strong>
                    </div>

                    <nav aria-label="Navigasi Operasional Mobile" class="space-y-1.5">
                        <a href="{{ route('admin.orders.index') }}"
                           @if($isOrdersActive) aria-current="page" @endif
                           class="flex items-center justify-between min-h-[44px] px-3.5 py-2.5 rounded-lg text-sm font-medium {{ $isOrdersActive ? 'bg-[#b22e3b] text-white font-semibold' : 'text-zinc-200 hover:bg-zinc-800' }}">
                            <span>Antrean Pesanan &amp; Kasir</span>
                            <span class="px-2 py-0.5 rounded bg-black/25 text-xs">POS</span>
                        </a>
                        <a href="{{ route('admin.menus.index') }}"
                           @if($isMenusActive) aria-current="page" @endif
                           class="flex items-center justify-between min-h-[44px] px-3.5 py-2.5 rounded-lg text-sm font-medium {{ $isMenusActive ? 'bg-[#b22e3b] text-white font-semibold' : 'text-zinc-200 hover:bg-zinc-800' }}">
                            <span>Katalog &amp; Stok Menu</span>
                            <span class="px-2 py-0.5 rounded bg-black/25 text-xs">Menu</span>
                        </a>
                        <a href="{{ route('admin.menus.create') }}"
                           class="flex items-center min-h-[44px] px-3.5 py-2.5 rounded-lg text-sm font-medium text-zinc-200 hover:bg-zinc-800">
                            <span>+ Tambah Menu Baru</span>
                        </a>
                    </nav>

                    <div class="pt-3 border-t border-zinc-800 space-y-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center justify-between min-h-[44px] px-3.5 py-2.5 rounded-lg bg-zinc-800 text-white text-xs font-semibold">
                            <span>Profil: {{ Auth::user()->name }}</span>
                            <span class="px-2 py-0.5 rounded bg-zinc-700 text-[10px] uppercase">Admin</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full min-h-[44px] px-3.5 py-2.5 rounded-lg bg-[#b22e3b] text-white text-xs font-semibold text-center hover:bg-[#962430]">
                                Keluar dari Panel Admin
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                {{ $slot }}
            </main>

            <footer class="w-full bg-white border-t border-zinc-200 py-4 px-4 sm:px-6 lg:px-8 mt-auto">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-600">
                    <span class="font-medium">Gumi Coffee Backoffice Panel</span>
                    <span>Sistem Manajemen Pesanan Takeaway</span>
                </div>
            </footer>
        </div>
    </body>
</html>
