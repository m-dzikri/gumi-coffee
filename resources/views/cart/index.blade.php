<x-app-layout>
    <x-slot name="title">Keranjang Belanja - Gumi Coffee Club</x-slot>

    <section class="w-full bg-[#e9bfd2] text-[#202729] py-10 sm:py-14 px-4 sm:px-6 lg:px-8 border-b-2 border-[#202729]/15">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#202729]">
                    GUMI COFFEE CLUB • TAKEAWAY CART
                </p>
                <h1 class="mt-2 text-4xl sm:text-5xl font-black uppercase tracking-tight leading-[0.95] text-[#b22e3b]">
                    KERANJANG <span class="italic text-[#202729]">BELANJA.</span>
                </h1>
                <p class="mt-3 text-sm sm:text-base font-medium text-[#202729] max-w-2xl">
                    Periksa kembali pilihan menu takeaway Anda sebelum melanjutkan ke proses checkout ({{ $estimatedPickupText }}).
                </p>
            </div>

            <a href="{{ route('menus.index') }}" class="pop-btn-outline-dark bg-[#fffaee]">
                + Tambah Menu Lain
            </a>
        </div>
    </section>

    <section class="w-full bg-[#fffaee] text-[#202729] py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            @if(session('status'))
                <div role="status" class="p-4 bg-[#e9bfd2] border-2 border-[#202729] text-sm font-black uppercase tracking-wider text-[#202729]">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="p-4 bg-[#b22e3b] text-[#fffaee] border-2 border-[#202729] space-y-1">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-[#fffaee]">PERHATIAN</p>
                    @foreach($errors->all() as $error)
                        <p class="text-sm font-bold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(count($cartItems) > 0)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-8 space-y-4">
                        @foreach($cartItems as $item)
                            @php
                                $isDrink = in_array($item['category'], ['Coffee', 'Non-Coffee'], true);
                                $currentTemp = $item['temperature'] ?? ($isDrink ? 'Iced' : 'Warm');
                                $currentSugar = $item['sugar_level'] ?? ($isDrink ? 'Normal Sugar' : '');
                                $currentIce = $item['ice_level'] ?? ($isDrink ? 'Normal Ice' : '');
                                $currentNotes = $item['item_notes'] ?? '';
                            @endphp
                            <article x-data="{ editCustom: false, temperature: @js($currentTemp), sugarLevel: @js($currentSugar), iceLevel: @js($currentIce) }"
                                     class="bg-[#fffaee] border-2 border-[#202729] p-5 space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-[11px] font-black uppercase tracking-[0.18em] text-[#b22e3b]">
                                                {{ $item['category'] }}
                                            </span>
                                            @if(!$item['is_available'])
                                                <span class="px-2 py-0.5 bg-[#202729] text-[#fffaee] text-[10px] font-black uppercase tracking-wider">
                                                    Tidak Tersedia
                                                </span>
                                            @endif
                                        </div>
                                        <h2 class="text-xl font-black uppercase tracking-tight text-[#202729]">
                                            {{ $item['menu_name'] }}
                                        </h2>
                                        @if($item['exists'])
                                            <p class="text-sm font-bold text-[#202729]/80">
                                                Harga Satuan: Rp {{ number_format($item['unit_price'], 0, ',', '.') }}
                                            </p>
                                            <div class="pt-1 flex flex-wrap items-center gap-2">
                                                <span class="inline-block px-2.5 py-1 bg-[#e9bfd2]/60 border border-[#202729] text-xs font-bold text-[#202729]">
                                                    {{ $item['customization'] ?? 'Racikan Standar Barista' }}
                                                </span>
                                                @if($item['is_available'])
                                                    <button type="button"
                                                            @click="editCustom = !editCustom"
                                                            :aria-expanded="editCustom.toString()"
                                                            class="min-h-[44px] inline-flex items-center px-2.5 text-xs font-black uppercase tracking-wider underline text-[#b22e3b] hover:text-[#202729]">
                                                        <span x-show="!editCustom">Ubah Kustomisasi</span>
                                                        <span x-show="editCustom" x-cloak>Tutup Kustomisasi</span>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <p class="text-xs font-bold text-[#b22e3b]">
                                                Menu ini sudah tidak tersedia di katalog. Silakan hapus dari keranjang.
                                            </p>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-4 sm:justify-end">
                                        @if($item['is_available'])
                                            <div class="inline-flex items-center" role="group" aria-label="Atur jumlah {{ $item['menu_name'] }}">
                                                <form method="POST" action="{{ route('cart.update', $item['menu_id']) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" />
                                                    <button type="submit"
                                                            @disabled($item['quantity'] <= 1)
                                                            aria-label="Kurangi jumlah {{ $item['menu_name'] }}"
                                                            class="pop-stepper-btn">
                                                        -
                                                    </button>
                                                </form>

                                                <span class="min-w-[48px] min-h-[44px] px-3 inline-flex items-center justify-center bg-[#fffaee] text-[#202729] border-y-2 border-[#202729] font-black text-sm text-center">
                                                    {{ $item['quantity'] }}
                                                </span>

                                                <form method="POST" action="{{ route('cart.update', $item['menu_id']) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ min(99, $item['quantity'] + 1) }}" />
                                                    <button type="submit"
                                                            @disabled($item['quantity'] >= 99)
                                                            aria-label="Tambah jumlah {{ $item['menu_name'] }}"
                                                            class="pop-stepper-btn">
                                                        +
                                                    </button>
                                                </form>
                                            </div>
                                        @endif

                                        <div class="min-w-[110px] sm:text-right">
                                            <span class="block text-[10px] font-black uppercase tracking-wider text-[#202729]/70">
                                                Subtotal
                                            </span>
                                            <span class="text-base font-black text-[#202729]">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <form x-data="{ submitting: false }"
                                              @submit="submitting = true"
                                              method="POST"
                                              action="{{ route('cart.destroy', $item['menu_id']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    :disabled="submitting"
                                                    :aria-busy="submitting.toString()"
                                                    class="min-h-[44px] px-4 py-2 bg-[#202729] text-[#fffaee] text-xs font-black uppercase tracking-wider hover:bg-[#b22e3b] transition-colors">
                                                <span x-show="!submitting">Hapus</span>
                                                <span x-show="submitting" x-cloak>Menghapus...</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @if($item['is_available'])
                                    <form x-show="editCustom"
                                          x-cloak
                                          method="POST"
                                          action="{{ route('cart.update', $item['menu_id']) }}"
                                          class="pt-4 border-t-2 border-[#202729]/15 space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item['quantity'] }}" />

                                        @if($isDrink)
                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                                <fieldset class="space-y-1.5">
                                                    <legend class="text-[11px] font-black uppercase tracking-wider text-[#202729]">
                                                        Suhu Penyajian
                                                    </legend>
                                                    <div class="grid grid-cols-2 gap-1.5">
                                                        @foreach(['Iced' => 'Iced', 'Hot' => 'Hot'] as $tempVal => $tempLabel)
                                                            <label class="min-h-[44px] flex items-center justify-center px-2 py-1.5 border-2 text-xs font-black uppercase text-center"
                                                                   :class="temperature === '{{ $tempVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729]'">
                                                                <input type="radio" name="temperature" value="{{ $tempVal }}" x-model="temperature" class="sr-only" />
                                                                <span>{{ $tempLabel }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </fieldset>

                                                <fieldset class="space-y-1.5">
                                                    <legend class="text-[11px] font-black uppercase tracking-wider text-[#202729]">
                                                        Takaran Gula
                                                    </legend>
                                                    <div class="grid grid-cols-3 gap-1.5">
                                                        @foreach(['Normal Sugar' => 'Normal', 'Less Sugar' => 'Less', 'No Sugar' => 'No Sugar'] as $sugarVal => $sugarLabel)
                                                            <label class="min-h-[44px] flex items-center justify-center px-1.5 py-1.5 border-2 text-[10px] font-black uppercase text-center"
                                                                   :class="sugarLevel === '{{ $sugarVal }}' ? 'bg-[#b22e3b] text-[#fffaee] border-[#b22e3b]' : 'bg-[#fffaee] text-[#202729] border-[#202729]'">
                                                                <input type="radio" name="sugar_level" value="{{ $sugarVal }}" x-model="sugarLevel" class="sr-only" />
                                                                <span>{{ $sugarLabel }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </fieldset>

                                                <fieldset x-show="temperature === 'Iced'" class="space-y-1.5">
                                                    <legend class="text-[11px] font-black uppercase tracking-wider text-[#202729]">
                                                        Takaran Es
                                                    </legend>
                                                    <div class="grid grid-cols-3 gap-1.5">
                                                        @foreach(['Normal Ice' => 'Normal', 'Less Ice' => 'Less', 'No Ice' => 'No Ice'] as $iceVal => $iceLabel)
                                                            <label class="min-h-[44px] flex items-center justify-center px-1.5 py-1.5 border-2 text-[10px] font-black uppercase text-center"
                                                                   :class="iceLevel === '{{ $iceVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729]'">
                                                                <input type="radio" name="ice_level" value="{{ $iceVal }}" x-model="iceLevel" :disabled="temperature !== 'Iced'" class="sr-only" />
                                                                <span>{{ $iceLabel }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </fieldset>
                                            </div>
                                        @else
                                            <fieldset class="space-y-1.5 max-w-xs">
                                                <legend class="text-[11px] font-black uppercase tracking-wider text-[#202729]">
                                                    Penyajian Pastry
                                                </legend>
                                                <div class="grid grid-cols-2 gap-2">
                                                    @foreach(['Warm' => 'Hangatkan', 'Normal' => 'Suhu Ruang'] as $tempVal => $tempLabel)
                                                        <label class="min-h-[44px] flex items-center justify-center px-3 py-1.5 border-2 text-xs font-black uppercase text-center"
                                                               :class="temperature === '{{ $tempVal }}' ? 'bg-[#202729] text-[#fffaee] border-[#202729]' : 'bg-[#fffaee] text-[#202729] border-[#202729]'">
                                                            <input type="radio" name="temperature" value="{{ $tempVal }}" x-model="temperature" class="sr-only" />
                                                            <span>{{ $tempLabel }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </fieldset>
                                        @endif

                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                                            <div class="flex-1">
                                                <label for="cart-notes-{{ $item['menu_id'] }}" class="block text-[11px] font-black uppercase tracking-wider text-[#202729] mb-1">
                                                    Catatan Item (Opsional)
                                                </label>
                                                <input id="cart-notes-{{ $item['menu_id'] }}"
                                                       name="item_notes"
                                                       type="text"
                                                       maxlength="200"
                                                       value="{{ $currentNotes }}"
                                                       placeholder="Contoh: Es dipisah, potong dua..."
                                                       class="pop-input text-xs" />
                                            </div>
                                            <button type="submit" class="pop-btn-crimson px-5 py-2.5 text-xs">
                                                Simpan Kustomisasi
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <aside class="lg:col-span-4 bg-[#e9bfd2] border-2 border-[#202729] p-6 space-y-5">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-[#202729]">
                                RINGKASAN TAKEAWAY
                            </p>
                            <h2 class="mt-1 text-2xl font-black uppercase tracking-tight text-[#202729]">
                                TOTAL SEMENTARA
                            </h2>
                        </div>

                        <dl class="space-y-3 border-y-2 border-[#202729]/20 py-4 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="font-bold text-[#202729]">Tipe Pesanan</dt>
                                <dd class="font-black uppercase text-[#202729]">Takeaway / Pick-up</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="font-bold text-[#202729]">Estimasi Siap</dt>
                                <dd class="font-bold text-[#202729] text-right">{{ $estimatedPickupText }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="font-bold text-[#202729]">Status Kedai</dt>
                                <dd class="font-bold text-[#202729]">{{ !empty($isClosed) ? 'Sedang Tutup' : 'Sedang Buka' }}</dd>
                            </div>
                        </dl>

                        <div class="flex items-baseline justify-between">
                            <span class="text-sm font-black uppercase tracking-wider text-[#202729]">
                                Total Pembayaran
                            </span>
                            <span class="text-2xl font-black text-[#b22e3b]">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="pop-btn-crimson w-full text-center">
                            Lanjut ke Checkout
                        </a>
                    </aside>
                </div>
            @else
                <div class="bg-[#e9bfd2] border-2 border-[#202729] p-10 text-center space-y-4">
                    <h2 class="text-2xl font-black uppercase tracking-tight text-[#202729]">
                        Keranjang Belanja Anda Masih Kosong
                    </h2>
                    <p class="text-sm font-medium text-[#202729] max-w-md mx-auto">
                        Pilih racikan kopi atau pastry favorit Anda dari katalog menu untuk mulai memesan takeaway.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('menus.index') }}" class="pop-btn-crimson">
                            Lihat Katalog Menu
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
