<x-app-layout>
    <x-slot name="title">Katalog Menu - Gumi Coffee Club</x-slot>

    <section class="w-full bg-[#e9bfd2] text-[#202729] py-12 sm:py-16 px-4 sm:px-6 lg:px-8 border-b-2 border-[#202729]/15">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#202729]">
                    GUMI COFFEE CLUB • TAKEAWAY CATALOG
                </p>
                <h1 class="mt-2 text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tight leading-[0.95] text-[#b22e3b]">
                    KATALOG <span class="italic text-[#202729]">MENU.</span>
                </h1>
                <p class="mt-3 text-sm sm:text-base font-medium text-[#202729] max-w-2xl">
                    Seluruh minuman kopi, non-kopi, donat, dan roti disiapkan segar untuk layanan takeaway / pick-up di kasir.
                </p>
                @if(!empty($isClosed))
                    <p class="mt-3 inline-block px-3.5 py-2 bg-[#b22e3b] text-[#fffaee] text-xs font-black uppercase tracking-wider">
                        {{ $closedMessage ?? 'Mohon maaf, kedai sedang tutup saat ini.' }}
                    </p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2.5">
                @foreach($categories as $category)
                    <a href="#kategori-{{ \Illuminate\Support\Str::slug($category) }}"
                       class="pop-btn-outline-dark bg-[#fffaee]">
                        {{ strtoupper($category) }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="w-full bg-[#fffaee] text-[#202729] py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-12">
            @if(session('status'))
                <div role="status" class="p-4 bg-[#e9bfd2] border-2 border-[#202729] flex flex-wrap items-center justify-between gap-4">
                    <span class="text-sm font-black uppercase tracking-wider text-[#202729]">
                        {{ session('status') }}
                    </span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('cart.index') }}" class="pop-btn-outline-dark bg-[#fffaee] py-2 px-4 text-xs">
                            Lihat Keranjang
                        </a>
                        <a href="{{ route('checkout.index') }}" class="pop-btn-crimson py-2 px-5 text-xs">
                            Lanjut Checkout
                        </a>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="p-4 bg-[#b22e3b] text-[#fffaee] border-2 border-[#202729] space-y-1">
                    @foreach($errors->all() as $error)
                        <p class="text-sm font-bold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-16">
            @forelse($menusByCategory as $category => $menus)
                <div id="kategori-{{ \Illuminate\Support\Str::slug($category) }}" class="scroll-mt-24">
                    <div class="flex flex-wrap items-baseline justify-between gap-4 pb-4 border-b-2 border-[#202729]">
                        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-[#b22e3b]">
                            {{ $category }}
                        </h2>
                        <span class="text-xs font-black uppercase tracking-[0.18em] text-[#202729]">
                            {{ $menus->count() }} MENU
                        </span>
                    </div>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($menus as $menu)
                            @php
                                $cartEntry = $cart[$menu->id] ?? null;
                                $inCartQty = $cartEntry ? (int) ($cartEntry['quantity'] ?? 0) : 0;
                                $isDrink = in_array($menu->category, ['Coffee', 'Non-Coffee'], true);
                                $defaultTemp = $cartEntry['temperature'] ?? ($isDrink ? 'Iced' : 'Warm');
                                $defaultSugar = $cartEntry['sugar_level'] ?? ($isDrink ? 'Normal Sugar' : '');
                                $defaultIce = $cartEntry['ice_level'] ?? ($isDrink ? 'Normal Ice' : '');
                                $defaultNotes = $cartEntry['item_notes'] ?? '';
                            @endphp
                            <article id="menu-card-{{ $menu->id }}"
                                     x-data="{
                                         openModal: false,
                                         qty: 1,
                                         unitPrice: {{ (int) $menu->price }},
                                         temperature: @js($defaultTemp),
                                         sugarLevel: @js($defaultSugar),
                                         iceLevel: @js($defaultIce),
                                         submitting: false,
                                         formatRupiah(val) {
                                             return 'Rp ' + Number(val).toLocaleString('id-ID');
                                         }
                                     }"
                                     @keydown.escape.window="openModal = false"
                                     class="scroll-mt-24 flex flex-col bg-[#fffaee] border-2 {{ $inCartQty > 0 ? 'border-[#202729]' : 'border-[#202729]/15' }} p-5 transition-colors hover:border-[#b22e3b]">
                                <div class="relative w-full aspect-[4/3] bg-[#fffaee] border border-[#202729]/15 flex items-center justify-center overflow-hidden">
                                    @if($menu->image_path)
                                        <img src="{{ asset($menu->image_path) }}"
                                             alt="{{ $menu->name }}"
                                             width="800"
                                             height="600"
                                             loading="lazy"
                                             class="w-full h-full object-cover {{ $menu->is_available ? '' : 'opacity-60 grayscale' }}" />
                                    @else
                                        <div data-testid="menu-image-placeholder"
                                             class="w-full h-full bg-[#e9bfd2] flex flex-col items-center justify-center p-6 text-center">
                                            <svg class="w-12 h-12 text-[#b22e3b]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path d="M16 44 A16 16 0 0 1 48 44 Z" fill="currentColor"/>
                                                <line x1="32" y1="20" x2="32" y2="10" stroke="currentColor" stroke-width="4"/>
                                                <line x1="18" y1="26" x2="10" y2="18" stroke="currentColor" stroke-width="4"/>
                                                <line x1="46" y1="26" x2="54" y2="18" stroke="currentColor" stroke-width="4"/>
                                            </svg>
                                            <span class="mt-2 text-xs font-black uppercase tracking-wider text-[#202729]">
                                                Gambar Belum Tersedia
                                            </span>
                                        </div>
                                    @endif

                                    <div class="absolute top-2 right-2 flex flex-col items-end gap-1.5">
                                        @if($menu->is_available)
                                            <span class="inline-block px-3 py-1 bg-[#b22e3b] text-[#fffaee] text-[11px] font-black uppercase tracking-wider">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="inline-block px-3 py-1 bg-[#202729] text-[#fffaee] text-[11px] font-black uppercase tracking-wider">
                                                Habis / Tidak Tersedia
                                            </span>
                                        @endif

                                        @if($inCartQty > 0)
                                            <span class="inline-block px-2.5 py-1 bg-[#202729] text-[#fffaee] text-[10px] font-black uppercase tracking-wider">
                                                Di Keranjang: {{ $inCartQty }}x
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                                            {{ $menu->category }} • {{ $isDrink ? 'PILIH SUHU, GULA & ES' : 'PILIH PENYAJIAN' }}
                                        </p>
                                        <h3 class="mt-1 text-xl font-black uppercase tracking-tight text-[#202729]">
                                            {{ $menu->name }}
                                        </h3>
                                        @if($menu->description)
                                            <p class="mt-2 text-sm text-[#202729]/80 leading-relaxed">
                                                {{ $menu->description }}
                                            </p>
                                        @endif

                                        @if($inCartQty > 0 && !empty($cartEntry['customization']))
                                            <p class="mt-2.5 px-2.5 py-1.5 bg-[#e9bfd2]/50 border border-[#202729]/30 text-[11px] font-bold text-[#202729]">
                                                Pilihan Anda: {{ $cartEntry['customization'] }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-5 pt-4 border-t border-[#202729]/15 space-y-4">
                                        <div class="flex items-center justify-between">
                                            <span class="text-lg font-black text-[#202729]">
                                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                                            </span>
                                            <span class="text-xs font-black uppercase tracking-wider {{ $menu->is_available ? 'text-[#b22e3b]' : 'text-[#202729]/70' }}">
                                                {{ $menu->is_available ? 'Siap Dipesan' : 'Stok Habis' }}
                                            </span>
                                        </div>

                                        @if($menu->is_available)
                                            <button type="button"
                                                    @click="openModal = true"
                                                    aria-haspopup="dialog"
                                                    :aria-expanded="openModal.toString()"
                                                    class="pop-btn-crimson w-full px-4 py-2.5 text-xs">
                                                {{ $inCartQty > 0 ? '+ Tambah / Kustomisasi Lagi' : '+ Pesan & Kustomisasi' }}
                                            </button>

                                            <div x-show="openModal"
                                                 x-cloak
                                                 role="dialog"
                                                 aria-modal="true"
                                                 aria-labelledby="modal-title-{{ $menu->id }}"
                                                 class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-[#202729]/75 p-0 sm:p-4 overflow-y-auto">
                                                <div @click.outside="openModal = false"
                                                     class="w-full max-w-lg bg-[#fffaee] text-[#202729] border-t-2 sm:border-2 border-[#202729] p-5 sm:p-7 space-y-5 max-h-[92dvh] overflow-y-auto">
                                                    <div class="flex items-start justify-between gap-4 border-b-2 border-[#202729]/15 pb-4">
                                                        <div>
                                                            <p class="text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                                                                KUSTOMISASI PESANAN • {{ strtoupper($menu->category) }}
                                                            </p>
                                                            <h4 id="modal-title-{{ $menu->id }}" class="mt-1 text-2xl font-black uppercase tracking-tight text-[#202729]">
                                                                {{ $menu->name }}
                                                            </h4>
                                                            <p class="mt-0.5 text-sm font-black text-[#b22e3b]">
                                                                Rp {{ number_format($menu->price, 0, ',', '.') }} / porsi
                                                            </p>
                                                        </div>

                                                        <button type="button"
                                                                @click="openModal = false"
                                                                aria-label="Tutup modal kustomisasi {{ $menu->name }}"
                                                                class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center border-2 border-[#202729] bg-[#fffaee] text-[#202729] text-xs font-black uppercase px-3 hover:bg-[#202729] hover:text-[#fffaee]">
                                                            Tutup
                                                        </button>
                                                    </div>

                                                    <form method="POST"
                                                          action="{{ route('cart.store') }}"
                                                          @submit="submitting = true"
                                                          class="space-y-5">
                                                        @csrf
                                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}" />

                                                        @if($isDrink)
                                                            <fieldset class="space-y-2">
                                                                <legend class="text-xs font-black uppercase tracking-wider text-[#202729]">
                                                                    1. Pilih Suhu Penyajian
                                                                </legend>
                                                                <div class="grid grid-cols-2 gap-2.5">
                                                                    @foreach(['Iced' => 'Iced (Dingin)', 'Hot' => 'Hot (Panas)'] as $tempVal => $tempLabel)
                                                                        <label class="min-h-[44px] flex items-center justify-center px-3 py-2.5 border-2 text-xs font-black uppercase tracking-wider text-center transition-colors"
                                                                               :class="temperature === '{{ $tempVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729] hover:bg-[#e9bfd2]'">
                                                                            <input type="radio"
                                                                                   name="temperature"
                                                                                   value="{{ $tempVal }}"
                                                                                   x-model="temperature"
                                                                                   class="sr-only" />
                                                                            <span>{{ $tempLabel }}</span>
                                                                        </label>
                                                                    @endforeach
                                                                </div>
                                                            </fieldset>

                                                            <fieldset class="space-y-2">
                                                                <legend class="text-xs font-black uppercase tracking-wider text-[#202729]">
                                                                    2. Pilih Takaran Gula (Sugar Level)
                                                                </legend>
                                                                <div class="grid grid-cols-3 gap-2">
                                                                    @foreach(['Normal Sugar' => 'Normal (100%)', 'Less Sugar' => 'Less (50%)', 'No Sugar' => 'No Sugar (0%)'] as $sugarVal => $sugarLabel)
                                                                        <label class="min-h-[44px] flex items-center justify-center px-2 py-2 border-2 text-[11px] font-black uppercase tracking-wider text-center transition-colors"
                                                                               :class="sugarLevel === '{{ $sugarVal }}' ? 'bg-[#b22e3b] text-[#fffaee] border-[#b22e3b]' : 'bg-[#fffaee] text-[#202729] border-[#202729] hover:bg-[#e9bfd2]'">
                                                                            <input type="radio"
                                                                                   name="sugar_level"
                                                                                   value="{{ $sugarVal }}"
                                                                                   x-model="sugarLevel"
                                                                                   class="sr-only" />
                                                                            <span>{{ $sugarLabel }}</span>
                                                                        </label>
                                                                    @endforeach
                                                                </div>
                                                            </fieldset>

                                                            <fieldset x-show="temperature === 'Iced'" class="space-y-2">
                                                                <legend class="text-xs font-black uppercase tracking-wider text-[#202729]">
                                                                    3. Pilih Takaran Es (Ice Level)
                                                                </legend>
                                                                <div class="grid grid-cols-3 gap-2">
                                                                    @foreach(['Normal Ice' => 'Normal Ice', 'Less Ice' => 'Less Ice', 'No Ice' => 'No Ice'] as $iceVal => $iceLabel)
                                                                        <label class="min-h-[44px] flex items-center justify-center px-2 py-2 border-2 text-[11px] font-black uppercase tracking-wider text-center transition-colors"
                                                                               :class="iceLevel === '{{ $iceVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729] hover:bg-[#e9bfd2]'">
                                                                            <input type="radio"
                                                                                   name="ice_level"
                                                                                   value="{{ $iceVal }}"
                                                                                   x-model="iceLevel"
                                                                                   :disabled="temperature !== 'Iced'"
                                                                                   class="sr-only" />
                                                                            <span>{{ $iceLabel }}</span>
                                                                        </label>
                                                                    @endforeach
                                                                </div>
                                                            </fieldset>
                                                        @else
                                                            <fieldset class="space-y-2">
                                                                <legend class="text-xs font-black uppercase tracking-wider text-[#202729]">
                                                                    1. Pilihan Penyajian Pastry
                                                                </legend>
                                                                <div class="grid grid-cols-2 gap-2.5">
                                                                    @foreach(['Warm' => 'Hangatkan (Warm)', 'Normal' => 'Suhu Ruang'] as $tempVal => $tempLabel)
                                                                        <label class="min-h-[44px] flex items-center justify-center px-3 py-2.5 border-2 text-xs font-black uppercase tracking-wider text-center transition-colors"
                                                                               :class="temperature === '{{ $tempVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729] hover:bg-[#e9bfd2]'">
                                                                            <input type="radio"
                                                                                   name="temperature"
                                                                                   value="{{ $tempVal }}"
                                                                                   x-model="temperature"
                                                                                   class="sr-only" />
                                                                            <span>{{ $tempLabel }}</span>
                                                                        </label>
                                                                    @endforeach
                                                                </div>
                                                            </fieldset>
                                                        @endif

                                                        <div>
                                                            <label for="item-notes-{{ $menu->id }}" class="block text-xs font-black uppercase tracking-wider text-[#202729] mb-1.5">
                                                                Catatan Khusus Item Ini (Opsional)
                                                            </label>
                                                            <input id="item-notes-{{ $menu->id }}"
                                                                   name="item_notes"
                                                                   type="text"
                                                                   maxlength="200"
                                                                   value="{{ $defaultNotes }}"
                                                                   placeholder="{{ $isDrink ? 'Contoh: Es dipisah, aduk rata...' : 'Contoh: Potong dua, kantong terpisah...' }}"
                                                                   class="pop-input text-xs" />
                                                        </div>

                                                        <div class="pt-3 border-t-2 border-[#202729]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                                            <div>
                                                                <label for="qty-menu-{{ $menu->id }}" class="block text-xs font-black uppercase tracking-wider text-[#202729] mb-1.5">
                                                                    Jumlah Porsi
                                                                </label>
                                                                <div class="inline-flex items-center">
                                                                    <button type="button"
                                                                            @click="if (qty > 1) qty--"
                                                                            :disabled="qty <= 1"
                                                                            aria-label="Kurangi jumlah {{ $menu->name }}"
                                                                            class="pop-stepper-btn">
                                                                        -
                                                                    </button>
                                                                    <input id="qty-menu-{{ $menu->id }}"
                                                                           name="quantity"
                                                                           type="number"
                                                                           min="1"
                                                                           max="99"
                                                                           x-model.number="qty"
                                                                           readonly
                                                                           class="w-14 min-h-[44px] bg-[#fffaee] text-[#202729] border-y-2 border-[#202729] font-black text-base text-center focus:outline-none" />
                                                                    <button type="button"
                                                                            @click="if (qty < 99) qty++"
                                                                            :disabled="qty >= 99"
                                                                            aria-label="Tambah jumlah {{ $menu->name }}"
                                                                            class="pop-stepper-btn">
                                                                        +
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <button type="submit"
                                                                    :disabled="submitting"
                                                                    :aria-busy="submitting.toString()"
                                                                    class="pop-btn-crimson flex-1 py-3.5 px-5 text-xs sm:text-sm">
                                                                <span x-show="!submitting" x-text="'+ Keranjang • ' + formatRupiah(qty * unitPrice)">+ Keranjang</span>
                                                                <span x-show="submitting" x-cloak>Menambahkan...</span>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @else
                                            <button type="button"
                                                    disabled
                                                    class="w-full min-h-[44px] px-4 py-2.5 bg-[#202729]/15 text-[#202729]/70 border-2 border-[#202729]/20 font-black uppercase tracking-wider text-xs">
                                                Tidak Tersedia
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-12 px-6 bg-[#e9bfd2] border-2 border-[#202729] text-center">
                    <h2 class="text-xl font-black uppercase text-[#202729]">
                        Belum Ada Menu Tersedia
                    </h2>
                    <p class="mt-2 text-sm font-medium text-[#202729]">
                        Katalog menu Gumi Coffee sedang diperbarui. Silakan kembali beberapa saat lagi.
                    </p>
                </div>
            @endforelse
            </div>
        </div>
    </section>

    @if(($cartSummaryCount ?? 0) > 0)
        <div role="region"
             aria-label="Ringkasan Keranjang Belanja"
             class="sticky bottom-0 z-30 w-full bg-[#202729] text-[#fffaee] border-t-2 border-[#fffaee] px-4 py-3.5 shadow-lg">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 bg-[#e9bfd2] text-[#202729] text-xs font-black uppercase tracking-wider">
                        {{ $cartSummaryCount }} Item
                    </span>
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-wider text-[#e9bfd2]">
                            Total Sementara Takeaway
                        </p>
                        <p class="text-base sm:text-lg font-black text-[#fffaee]">
                            Rp {{ number_format($cartSummaryTotal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('cart.index') }}" class="pop-btn-outline-light px-4 py-2 text-xs">
                        Lihat Keranjang
                    </a>
                    <a href="{{ route('checkout.index') }}" class="pop-btn-crimson px-5 py-2 text-xs">
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
