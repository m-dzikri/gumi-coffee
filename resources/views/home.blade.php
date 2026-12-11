<x-app-layout>
    <x-slot name="title">Gumi Coffee Club - Beranda &amp; Brand Profile</x-slot>

    <section class="w-full bg-[#fffaee] text-[#202729] py-10 sm:py-14 lg:py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-6 space-y-6">
                <h1 class="text-6xl sm:text-7xl lg:text-[5.4rem] font-black uppercase tracking-tight leading-[0.9]">
                    <span class="block text-[#202729]">GOOD <br>COFFEE.</span>
                    <span class="block italic text-[#b22e3b] mt-1">ZERO <br>SNOOZE.</span>
                </h1>

                <p class="text-lg sm:text-xl font-bold text-[#202729] max-w-md leading-snug">
                    Rasa berani. Karakter penuh warna.<br>
                    Ritual kopi, donat, dan roti harianmu.
                </p>

                @if($isClosed)
                    <div role="status" class="p-4 bg-[#e9bfd2] border-2 border-[#202729] max-w-md">
                        <span class="block text-xs font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                            KEDAI SEDANG TUTUP
                        </span>
                        <p class="mt-1 text-sm font-bold text-[#202729]">
                            {{ $closedMessage }}
                        </p>
                    </div>
                @endif

                <div class="pt-1">
                    <a href="{{ route('menus.index') }}" class="pop-btn-crimson text-sm sm:text-base px-8 py-4">
                        Lihat Menu
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 flex items-center justify-center">
                <div class="relative w-full max-w-[440px] sm:max-w-[500px] lg:max-w-[540px] flex items-center justify-center">
                    <img src="{{ asset('images/hero-coffee-bag.png') }}"
                         alt="Kemasan kopi Gumi Coffee Club Daybreak Arabica House Blend dan cup takeaway"
                         width="804"
                         height="820"
                         fetchpriority="high"
                         class="w-full h-auto object-contain select-none" />

                    <div class="absolute bottom-2 left-0 sm:bottom-6 sm:left-2 lg:-left-4 z-20 w-36 h-36 sm:w-40 sm:h-40 flex items-center justify-center -rotate-12 select-none">
                        <svg class="absolute inset-0 w-full h-full text-[#b22e3b] drop-shadow-md" viewBox="0 0 200 200" fill="currentColor" aria-hidden="true">
                            <polygon points="100,4 119.2,28.5 148,16.9 152.3,47.7 183.1,52 171.5,80.8 196,100 171.5,119.2 183.1,148 152.3,152.3 148,183.1 119.2,171.5 100,196 80.8,171.5 52,183.1 47.7,152.3 16.9,148 28.5,119.2 4,100 28.5,80.8 16.9,52 47.7,47.7 52,16.9 80.8,28.5" />
                        </svg>
                        <span class="relative z-10 text-center font-black uppercase tracking-wider text-[#fffaee] text-xs sm:text-[13px] leading-[1.12]">
                            <span class="block">YOUR</span>
                            <span class="block">DAILY</span>
                            <span class="block">DOSE OF</span>
                            <span class="block">GOOD.</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-label="Karakter Utama Gumi Coffee" class="w-full bg-[#b22e3b] text-[#fffaee] py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="hidden lg:flex items-center justify-between gap-4 text-xs xl:text-sm font-black uppercase tracking-[0.14em] whitespace-nowrap">
                <span>100% BIJI ARABIKA PILIHAN</span>
                <svg class="w-5 h-5 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"/>
                    <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                </svg>
                <span>DISEDUH SEGAR SETIAP HARI</span>
                <svg class="w-5 h-5 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"/>
                    <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                </svg>
                <span>TAKEAWAY TANPA ANTRE</span>
                <svg class="w-5 h-5 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"/>
                    <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                </svg>
                <span>DONAT &amp; ROTI PANGGANG SEGAR</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-6 lg:hidden text-xs font-black uppercase tracking-[0.14em]">
                <span class="inline-flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                    <span>100% BIJI ARABIKA PILIHAN</span>
                </span>
                <span class="inline-flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                    <span>DISEDUH SEGAR SETIAP HARI</span>
                </span>
                <span class="inline-flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                    <span>TAKEAWAY TANPA ANTRE</span>
                </span>
                <span class="inline-flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#e9bfd2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                    <span>DONAT &amp; ROTI PANGGANG SEGAR</span>
                </span>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#fffaee] text-[#202729] py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#b22e3b]">
                    PILIHAN FAVORIT PELANGGAN
                </p>
                <h2 class="mt-2 text-3xl sm:text-5xl font-black uppercase tracking-tight text-[#b22e3b] leading-none">
                    MEET YOUR <span class="italic">MORNING PEOPLE.</span>
                </h2>
            </div>

            @if($featuredMenus->isNotEmpty())
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10 items-stretch">
                    @foreach($featuredMenus as $menu)
                        <article class="flex flex-col items-center text-center group {{ $loop->first ? 'bg-[#e9bfd2]/35 border-2 border-[#202729] p-6' : 'p-4 border-2 border-transparent' }}">
                            @if($loop->first)
                                <span class="mb-2 px-3 py-1 bg-[#b22e3b] text-[#fffaee] text-[10px] font-black uppercase tracking-[0.18em]">
                                    RACIKAN UTAMA GUMI
                                </span>
                            @endif
                            <div class="w-full aspect-[4/3] bg-[#fffaee] border-2 border-[#202729]/15 flex items-center justify-center overflow-hidden">
                                @if($menu->image_path)
                                    <img src="{{ asset($menu->image_path) }}"
                                         alt="{{ $menu->name }}"
                                         width="800"
                                         height="600"
                                         loading="lazy"
                                         class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-105" />
                                @else
                                    <div class="w-48 h-48 rounded-full bg-[#e9bfd2] flex items-center justify-center text-xs font-black uppercase tracking-wider text-[#202729]">
                                        GUMI MENU
                                    </div>
                                @endif
                            </div>

                            <h3 class="mt-4 text-xl sm:text-2xl font-black uppercase tracking-tight text-[#202729]">
                                {{ $menu->name }}
                            </h3>

                            <p class="mt-1.5 text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                                {{ strtoupper($menu->category) }} • FRESH BREW • TAKEAWAY
                            </p>

                            @if($menu->description)
                                <p class="mt-2 text-sm text-[#202729]/80 max-w-xs leading-relaxed">
                                    {{ $menu->description }}
                                </p>
                            @endif

                            <p class="mt-3 text-base font-black text-[#202729]">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>

                            <div class="mt-4 pt-2">
                                <a href="{{ route('menus.index') }}#menu-card-{{ $menu->id }}"
                                   class="pop-btn-outline-dark px-5 py-2 text-xs">
                                    Pesan &amp; Kustomisasi
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-10 text-center py-8 bg-[#e9bfd2] border-2 border-[#202729]">
                    <p class="text-sm font-bold text-[#202729]">
                        Daftar menu unggulan siap dilihat langsung di halaman Katalog Menu.
                    </p>
                </div>
            @endif

            <div class="mt-12 text-center">
                <a href="{{ route('menus.index') }}" class="pop-btn-crimson">
                    Jelajahi Seluruh Menu
                </a>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#202729] text-[#fffaee] py-16 sm:py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#e9bfd2]">
                    PILIH KARAKTER RACIKANMU
                </p>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tight leading-[0.95] text-[#fffaee]">
                    <span class="block">WHAT'S YOUR</span>
                    <span class="block italic text-[#e9bfd2]">TYPE?</span>
                </h2>
                <p class="text-sm sm:text-base text-[#fffaee]/85 max-w-lg leading-relaxed">
                    Dari espresso klasik yang tegas, racikan non-kopi yang lembut, hingga donat empuk dan roti hangat. Pilih kategori di bawah untuk langsung menuju bagian katalog yang Anda inginkan.
                </p>

                <div class="pt-2 flex flex-wrap gap-3 sm:gap-4">
                    @foreach($categories as $category)
                        <a href="{{ route('menus.index') }}#kategori-{{ \Illuminate\Support\Str::slug($category) }}"
                           class="pop-btn-outline-light">
                            {{ strtoupper($category) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 flex items-center justify-center">
                <div class="w-full max-w-xs sm:max-w-sm p-6 flex flex-col items-center">
                    <svg class="w-56 h-48" viewBox="0 0 240 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <line x1="110" y1="36" x2="110" y2="12" stroke="#e9bfd2" stroke-width="5"/>
                        <line x1="68" y1="48" x2="50" y2="30" stroke="#e9bfd2" stroke-width="5"/>
                        <line x1="152" y1="48" x2="170" y2="30" stroke="#e9bfd2" stroke-width="5"/>
                        <line x1="46" y1="80" x2="22" y2="72" stroke="#e9bfd2" stroke-width="5"/>
                        <line x1="174" y1="80" x2="198" y2="72" stroke="#e9bfd2" stroke-width="5"/>
                        <path d="M52 88 H168 V126 C168 158 142 178 110 178 C78 178 52 158 52 126 Z" fill="#b22e3b"/>
                        <path d="M78 140 A32 32 0 0 1 142 140 Z" fill="#fffaee"/>
                        <path d="M168 98 H184 C196 98 204 106 204 118 C204 130 196 138 184 138 H168" stroke="#b22e3b" stroke-width="12" fill="none"/>
                        <rect x="36" y="180" width="148" height="10" rx="5" fill="#e9bfd2"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <section id="cerita-kami" class="w-full bg-[#e9bfd2] text-[#202729]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-6 bg-[#202729] text-[#fffaee] p-8 sm:p-12 lg:p-16 flex flex-col justify-between min-h-[340px]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-[0.22em] text-[#e9bfd2]">
                        GUMI COFFEE CLUB • DAILY TAKEAWAY BAR
                    </span>
                    <span class="px-3 py-1 bg-[#b22e3b] text-[#fffaee] text-xs font-black uppercase tracking-wider">
                        100% ARABIKA
                    </span>
                </div>

                <div class="my-8 flex items-center justify-center">
                    <svg class="w-64 h-52" viewBox="0 0 280 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="140" cy="115" r="88" fill="#b22e3b"/>
                        <path d="M98 76 L182 76 L156 132 L124 132 Z" fill="#fffaee"/>
                        <rect x="108" y="132" width="64" height="10" fill="#202729"/>
                        <rect x="112" y="142" width="56" height="48" rx="6" fill="#e9bfd2"/>
                        <path d="M126 52 Q140 28 154 52" stroke="#fffaee" stroke-width="5" fill="none"/>
                    </svg>
                </div>

                <p class="text-xs font-black uppercase tracking-[0.18em] text-[#e9bfd2]">
                    GUMI COFFEE CLUB • FRESHLY ROASTED &amp; BREWED
                </p>
            </div>

            <div class="lg:col-span-6 bg-[#e9bfd2] text-[#202729] p-8 sm:p-12 lg:p-16 flex flex-col justify-center space-y-6">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#202729]">
                    CERITA SINGKAT GUMI COFFEE
                </p>

                <h2 class="text-4xl sm:text-5xl font-black uppercase tracking-tight leading-[0.95] text-[#b22e3b]">
                    <span class="block">LESS GUESS.</span>
                    <span class="block italic text-[#202729]">MORE YES.</span>
                </h2>

                <p class="text-sm sm:text-base font-medium text-[#202729] leading-relaxed">
                    Cerita singkat Gumi Coffee lahir untuk menyederhanakan ritual kopi harian Anda. Tanpa daftar menu yang membingungkan dan tanpa antrean kasir yang menguras waktu: pesan kopi, minuman non-kopi, donat, atau roti favorit Anda secara daring, dan ambil langsung di bar kami dalam kondisi segar.
                </p>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t-2 border-[#202729]/20">
                    <div class="bg-[#fffaee] p-4">
                        <dt class="text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                            LAYANAN PESANAN
                        </dt>
                        <dd class="mt-1 text-sm sm:text-base font-black text-[#202729]">
                            Takeaway &amp; Pick-up Kasir
                        </dd>
                    </div>
                    <div class="bg-[#fffaee] p-4">
                        <dt class="text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                            STATUS &amp; WAKTU SIAP
                        </dt>
                        <dd class="mt-1 text-sm sm:text-base font-black text-[#202729]">
                            {{ $isClosed ? 'Kedai Sedang Tutup' : $estimatedPickupText }}
                        </dd>
                    </div>
                </dl>

                <div class="pt-2">
                    <a href="{{ route('menus.index') }}" class="pop-btn-crimson">
                        Pesan Takeaway Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
