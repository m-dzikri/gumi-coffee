<x-admin-layout>
    <x-slot name="title">Tambah Menu Baru - Backoffice Gumi Coffee</x-slot>

    <div class="max-w-3xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-zinc-600">
                    <a href="{{ route('admin.menus.index') }}" class="hover:text-zinc-900 underline underline-offset-4">
                        Katalog Menu
                    </a>
                    <span aria-hidden="true">/</span>
                    <span>Tambah Baru</span>
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                    Tambah Menu Baru
                </h1>
                <p class="mt-1 text-sm text-zinc-600">
                    Slug URL unik dibuat otomatis dari nama menu. Harga satuan minimal Rp 1.000.
                </p>
            </div>

            <a href="{{ route('admin.menus.index') }}" class="admin-btn-secondary text-xs">
                Kembali ke Katalog
            </a>
        </div>

        @if($errors->any())
            <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="text-sm font-semibold">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form x-data="{ submitting: false }"
              @submit="submitting = true"
              method="POST"
              action="{{ route('admin.menus.store') }}"
              class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
            @csrf

            <div class="p-6 space-y-5">
                <div>
                    <label for="menu-name" class="block text-xs font-semibold text-zinc-800 mb-1.5">
                        Nama Menu
                    </label>
                    <input id="menu-name"
                           name="name"
                           type="text"
                           value="{{ old('name') }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Es Kopi Susu Gula Aren"
                           class="admin-input" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="menu-category" class="block text-xs font-semibold text-zinc-800 mb-1.5">
                            Kategori Menu
                        </label>
                        <select id="menu-category" name="category" required class="admin-input">
                            @foreach($categories as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="menu-price" class="block text-xs font-semibold text-zinc-800 mb-1.5">
                            Harga Satuan (Rupiah, minimal 1000)
                        </label>
                        <input id="menu-price"
                               name="price"
                               type="number"
                               min="1000"
                               step="500"
                               value="{{ old('price', 20000) }}"
                               required
                               class="admin-input" />
                    </div>
                </div>

                <div>
                    <label for="menu-image-path" class="block text-xs font-semibold text-zinc-800 mb-1.5">
                        Path Gambar Statis / URL Gambar (Opsional)
                    </label>
                    <input id="menu-image-path"
                           name="image_path"
                           type="text"
                           value="{{ old('image_path') }}"
                           maxlength="2048"
                           placeholder="Contoh: images/menus/es-kopi-susu-gula-aren.svg"
                           class="admin-input" />
                </div>

                <div>
                    <label for="menu-description" class="block text-xs font-semibold text-zinc-800 mb-1.5">
                        Deskripsi Menu (Opsional)
                    </label>
                    <textarea id="menu-description"
                              name="description"
                              rows="3"
                              maxlength="1000"
                              placeholder="Deskripsi singkat komposisi dan karakter rasa menu..."
                              class="admin-input">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center gap-3 p-4 rounded-lg bg-zinc-50 border border-zinc-200">
                    <input type="hidden" name="is_available" value="0" />
                    <input id="menu-is-available"
                           name="is_available"
                           type="checkbox"
                           value="1"
                           @checked(old('is_available', '1') == '1')
                           class="w-4 h-4 rounded accent-[#b22e3b] border-zinc-300" />
                    <label for="menu-is-available" class="min-h-[36px] inline-flex items-center text-sm font-semibold text-zinc-800">
                        Menu tersedia untuk dipesan pelanggan
                    </label>
                </div>
            </div>

            <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-200 flex flex-wrap items-center gap-3">
                <button type="submit"
                        :disabled="submitting"
                        :aria-busy="submitting.toString()"
                        class="admin-btn-primary">
                    <span x-show="!submitting">Simpan Menu</span>
                    <span x-show="submitting" x-cloak>Menyimpan...</span>
                </button>
                <a href="{{ route('admin.menus.index') }}" class="admin-btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
