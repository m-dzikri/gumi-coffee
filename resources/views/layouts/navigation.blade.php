@php
    $openHour = (string) config('gumi.operating_hours.open', '08:00');
    $closeHour = (string) config('gumi.operating_hours.close', '22:00');
    $nowTime = now('Asia/Jakarta')->format('H:i');
    $isClosed = $nowTime < $openHour || $nowTime > $closeHour;
    $tagline = config('gumi.tagline', 'FRESHLY BREWED TAKEAWAY • GOOD COFFEE. ZERO SNOOZE.');
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp
<header x-data="{ mobileOpen: false }" class="w-full">
    <div class="w-full bg-[#e9bfd2] text-[#202729] border-b border-[#202729]/15 px-4 py-2">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center text-[11px] sm:text-xs font-black uppercase tracking-[0.16em]">
            <span>{{ $tagline }}</span>
            @if($isClosed)
                <span aria-hidden="true">•</span>
                <span class="px-2 py-0.5 bg-[#b22e3b] text-[#fffaee]">SEDANG TUTUP</span>
            @endif
        </div>
    </div>

    <nav aria-label="Navigasi Utama" class="w-full bg-[#b22e3b] text-[#fffaee]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between min-h-[72px] py-3 gap-4 lg:gap-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 shrink-0 group focus-visible:outline-[#fffaee]">
                    <span class="text-3xl sm:text-4xl font-black tracking-tighter lowercase leading-none text-[#fffaee]">
                        gumi
                    </span>
                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-[0.2em] text-[#fffaee] border-l-2 border-[#fffaee]/50 pl-3 leading-tight">
                        COFFEE<br>CLUB
                    </span>
                </a>

                <div class="hidden lg:flex items-center justify-center flex-1 gap-4 xl:gap-6">
                    <a href="{{ route('home') }}"
                       class="min-h-[44px] inline-flex items-center whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] text-[#fffaee] transition-colors">
                        <span class="py-1 border-b-2 {{ request()->routeIs('home') ? 'border-[#fffaee]' : 'border-transparent hover:border-[#e9bfd2]' }}">
                            Beranda
                        </span>
                    </a>
                    <a href="{{ route('menus.index') }}"
                       class="min-h-[44px] inline-flex items-center whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] text-[#fffaee] transition-colors">
                        <span class="py-1 border-b-2 {{ request()->routeIs('menus.*') ? 'border-[#fffaee]' : 'border-transparent hover:border-[#e9bfd2]' }}">
                            Lihat Menu
                        </span>
                    </a>
                    <a href="{{ route('home') }}#cerita-kami"
                       class="min-h-[44px] inline-flex items-center whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] text-[#fffaee] transition-colors">
                        <span class="py-1 border-b-2 border-transparent hover:border-[#e9bfd2]">
                            Cerita Kami
                        </span>
                    </a>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.orders.index') }}"
                               class="min-h-[44px] inline-flex items-center whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] text-[#fffaee] transition-colors">
                                <span class="py-1 border-b-2 {{ request()->routeIs('admin.*') ? 'border-[#fffaee]' : 'border-transparent hover:border-[#e9bfd2]' }}">
                                    Panel Operasional Admin
                                </span>
                            </a>
                        @else
                            <a href="{{ route('orders.index') }}"
                               class="min-h-[44px] inline-flex items-center whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] text-[#fffaee] transition-colors">
                                <span class="py-1 border-b-2 {{ request()->routeIs('orders.*') ? 'border-[#fffaee]' : 'border-transparent hover:border-[#e9bfd2]' }}">
                                    Pesanan Saya
                                </span>
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="hidden lg:flex items-center gap-3 shrink-0">
                    @if(!Auth::check() || !Auth::user()->isAdmin())
                        <a href="{{ route('cart.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-2 px-3.5 py-2 border-2 whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] transition-colors {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'bg-[#fffaee] text-[#202729] border-[#fffaee]' : 'border-[#fffaee]/60 text-[#fffaee] hover:border-[#fffaee] hover:bg-[#202729]' }}">
                            <span>Keranjang</span>
                            <span class="px-1.5 py-0.5 bg-[#e9bfd2] text-[#202729] text-[11px] font-black leading-none">
                                {{ $cartCount }}
                            </span>
                        </a>

                        <div class="h-6 w-px bg-[#fffaee]/40" aria-hidden="true"></div>
                    @else
                        <a href="{{ route('admin.orders.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-2 px-4 py-2 bg-[#fffaee] text-[#202729] border-2 border-[#fffaee] whitespace-nowrap text-xs font-black uppercase tracking-[0.12em] hover:bg-[#e9bfd2] hover:border-[#e9bfd2] transition-colors">
                            <span>Buka Backoffice POS</span>
                        </a>

                        <div class="h-6 w-px bg-[#fffaee]/40" aria-hidden="true"></div>
                    @endif

                    @auth
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('profile.edit') }}"
                               class="min-h-[44px] inline-flex items-center gap-2 px-3.5 py-2 border-2 border-[#202729] bg-[#202729] text-[#fffaee] whitespace-nowrap text-xs font-black uppercase tracking-wider hover:bg-[#e9bfd2] hover:text-[#202729] transition-colors">
                                <span class="max-w-[130px] truncate">{{ Auth::user()->name }}</span>
                                <span class="px-1.5 py-0.5 bg-[#e9bfd2] text-[#202729] text-[10px] font-black leading-none">
                                    {{ strtoupper(Auth::user()->role) }}
                                </span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="min-h-[44px] inline-flex items-center px-3.5 py-2 border-2 border-[#fffaee] text-[#fffaee] whitespace-nowrap text-xs font-black uppercase tracking-wider hover:bg-[#fffaee] hover:text-[#202729] transition-colors">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('login') }}"
                               class="min-h-[44px] inline-flex items-center px-4 py-2 border-2 border-[#fffaee] text-[#fffaee] whitespace-nowrap text-xs font-black uppercase tracking-wider hover:bg-[#fffaee] hover:text-[#202729] transition-colors">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                               class="min-h-[44px] inline-flex items-center px-4 py-2 bg-[#fffaee] text-[#202729] border-2 border-[#fffaee] whitespace-nowrap text-xs font-black uppercase tracking-wider hover:bg-[#e9bfd2] hover:border-[#e9bfd2] transition-colors">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    @if(Auth::check() && Auth::user()->isAdmin())
                        <a href="{{ route('admin.orders.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-1.5 bg-[#fffaee] text-[#202729] border-2 border-[#fffaee] px-3 py-2 text-xs font-black uppercase tracking-wider whitespace-nowrap">
                            <span>Backoffice POS</span>
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}"
                           class="min-h-[44px] inline-flex items-center gap-1.5 border-2 border-[#fffaee] text-[#fffaee] px-3 py-2 text-xs font-black uppercase tracking-wider whitespace-nowrap">
                            <span>Keranjang</span>
                            <span class="px-1.5 py-0.5 bg-[#e9bfd2] text-[#202729] text-[10px] font-black leading-none">{{ $cartCount }}</span>
                        </a>
                    @endif
                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            :aria-expanded="mobileOpen.toString()"
                            aria-controls="mobile-nav-menu"
                            aria-label="Buka menu navigasi"
                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center border-2 border-[#fffaee] text-[#fffaee] px-3 py-2 text-xs font-black uppercase tracking-wider hover:bg-[#fffaee] hover:text-[#202729] transition-colors">
                        <span x-show="!mobileOpen">MENU</span>
                        <span x-show="mobileOpen" x-cloak>TUTUP</span>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-nav-menu"
             x-show="mobileOpen"
             x-cloak
             class="lg:hidden bg-[#202729] text-[#fffaee] border-t-2 border-[#fffaee]/20 px-4 pt-4 pb-6 space-y-3">
            <a href="{{ route('home') }}"
               class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('home') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                Beranda
            </a>
            <a href="{{ route('menus.index') }}"
               class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('menus.*') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                Lihat Menu
            </a>
            <a href="{{ route('home') }}#cerita-kami"
               @click="mobileOpen = false"
               class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm text-[#fffaee] hover:bg-[#b22e3b]/40">
                Cerita Kami
            </a>
            @if(!Auth::check() || !Auth::user()->isAdmin())
                <a href="{{ route('cart.index') }}"
                   class="flex items-center justify-between min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                    <span>Keranjang</span>
                    <span class="px-2 py-0.5 bg-[#e9bfd2] text-[#202729] text-xs font-black">{{ $cartCount }}</span>
                </a>
            @endif
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.orders.index') }}"
                       class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('admin.orders.*') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                        Panel Operasional Admin
                    </a>
                    <a href="{{ route('admin.menus.index') }}"
                       class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('admin.menus.*') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                        Kelola Katalog Menu
                    </a>
                @else
                    <a href="{{ route('orders.index') }}"
                       class="block min-h-[44px] py-2.5 px-3 font-black uppercase tracking-wider text-sm {{ request()->routeIs('orders.*') ? 'bg-[#b22e3b] text-[#fffaee]' : 'text-[#fffaee] hover:bg-[#b22e3b]/40' }}">
                        Pesanan Saya
                    </a>
                @endif
            @endauth

            <div class="pt-3 border-t border-[#fffaee]/20 space-y-2">
                @auth
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center justify-between min-h-[44px] py-2.5 px-3 bg-[#e9bfd2] text-[#202729] font-black uppercase text-xs tracking-wider">
                        <span>Profil: {{ Auth::user()->name }}</span>
                        <span class="px-2 py-0.5 bg-[#202729] text-[#fffaee]">{{ strtoupper(Auth::user()->role) }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full min-h-[44px] py-2.5 px-3 border-2 border-[#fffaee] text-[#fffaee] font-black uppercase text-xs tracking-wider text-center hover:bg-[#fffaee] hover:text-[#202729]">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}"
                           class="min-h-[44px] inline-flex items-center justify-center border-2 border-[#fffaee] text-[#fffaee] font-black uppercase text-xs tracking-wider">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="min-h-[44px] inline-flex items-center justify-center bg-[#e9bfd2] text-[#202729] font-black uppercase text-xs tracking-wider">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
