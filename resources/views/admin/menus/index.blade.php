@php
    $totalMenus = $menus->count();
    $availableMenus = $menus->where('is_available', true)->count();
    $unavailableMenus = $totalMenus - $availableMenus;
@endphp
<x-admin-layout>
    <x-slot name="title">Manajemen Katalog Menu Admin - Gumi Coffee</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">
                    MANAJEMEN KATALOG &amp; INVENTARIS
                </p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                    Katalog &amp; Ketersediaan Menu
                </h1>
                <p class="mt-1 text-sm text-zinc-600">
                    Kelola daftar menu, harga satuan, dan ubah status ketersediaan menu secara instan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.menus.create') }}" class="admin-btn-primary text-xs">
                    + Tambah Menu Baru
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-sm">
                <span class="block text-xs font-medium text-zinc-600">Total Item Katalog</span>
                <span class="mt-1 block text-2xl font-bold text-zinc-900">{{ $totalMenus }}</span>
            </div>
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-sm">
                <span class="block text-xs font-medium text-zinc-600">Menu Tersedia (Aktif)</span>
                <span class="mt-1 block text-2xl font-bold text-emerald-800">{{ $availableMenus }}</span>
            </div>
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-sm">
                <span class="block text-xs font-medium text-zinc-600">Menu Habis (Nonaktif)</span>
                <span class="mt-1 block text-2xl font-bold text-rose-800">{{ $unavailableMenus }}</span>
            </div>
        </div>

        @if(session('status'))
            <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-sm font-semibold text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="text-sm font-semibold">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
            <div class="hidden md:grid md:grid-cols-12 gap-4 px-5 py-3 bg-zinc-50 border-b border-zinc-200 text-xs font-semibold uppercase tracking-wider text-zinc-600">
                <div class="col-span-4">Nama Menu &amp; Slug</div>
                <div class="col-span-2">Kategori</div>
                <div class="col-span-2">Harga Satuan</div>
                <div class="col-span-2">Status Stok</div>
                <div class="col-span-2 text-right">Aksi</div>
            </div>

            <div class="divide-y divide-zinc-200">
                @forelse($menus as $menu)
                    <article class="p-4 sm:px-5 sm:py-4 grid grid-cols-1 md:grid-cols-12 gap-4 items-start md:items-center hover:bg-zinc-50/70 transition-colors">
                        <div class="md:col-span-4 space-y-1 min-w-0">
                            <h2 class="text-sm font-bold text-zinc-900">
                                {{ $menu->name }}
                            </h2>
                            <p class="text-xs text-zinc-600 font-mono">
                                {{ $menu->slug }}
                            </p>
                            @if($menu->description)
                                <p class="text-xs text-zinc-600 line-clamp-2">
                                    {{ $menu->description }}
                                </p>
                            @endif
                        </div>

                        <div class="md:col-span-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-zinc-100 text-zinc-800 border border-zinc-300">
                                {{ $menu->category }}
                            </span>
                        </div>

                        <div class="md:col-span-2">
                            <span class="text-sm font-bold text-zinc-900">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="md:col-span-2 flex items-center gap-2">
                            @if($menu->is_available)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-900 border border-emerald-300">
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-900 border border-rose-300">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </div>

                        <div class="md:col-span-2 flex flex-wrap md:justify-end items-center gap-1.5">
                            <form x-data="{ submitting: false }"
                                  @submit="submitting = true"
                                  method="POST"
                                  action="{{ route('admin.menus.toggle-availability', $menu) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        :disabled="submitting"
                                        :aria-busy="submitting.toString()"
                                        class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $menu->is_available ? 'bg-white text-zinc-800 border-zinc-300 hover:bg-zinc-100' : 'bg-emerald-700 text-white border-emerald-700 hover:bg-emerald-800' }}">
                                    <span x-show="!submitting">{{ $menu->is_available ? 'Set Habis' : 'Set Tersedia' }}</span>
                                    <span x-show="submitting" x-cloak>...</span>
                                </button>
                            </form>

                            <a href="{{ route('admin.menus.edit', $menu) }}"
                               class="min-h-[38px] inline-flex items-center px-3 py-1.5 rounded-lg bg-white text-zinc-700 border border-zinc-300 text-xs font-semibold hover:bg-zinc-50 transition-colors">
                                Ubah
                            </a>

                            <form x-data="{ submitting: false }"
                                  @submit="submitting = true"
                                  method="POST"
                                  action="{{ route('admin.menus.destroy', $menu) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        :disabled="submitting"
                                        :aria-busy="submitting.toString()"
                                        class="min-h-[38px] px-3 py-1.5 rounded-lg bg-white text-rose-800 border border-rose-300 text-xs font-semibold hover:bg-rose-50 transition-colors">
                                    <span x-show="!submitting">Hapus</span>
                                    <span x-show="submitting" x-cloak>...</span>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center space-y-3">
                        <h2 class="text-base font-bold text-zinc-900">
                            Belum Ada Data Menu
                        </h2>
                        <p class="text-sm text-zinc-600">
                            Tambahkan item menu pertama ke katalog Gumi Coffee.
                        </p>
                        <div>
                            <a href="{{ route('admin.menus.create') }}" class="admin-btn-primary text-xs">
                                + Tambah Menu Baru
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
