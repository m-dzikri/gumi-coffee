@php
    $statusLabels = [
        'pending' => 'Pending',
        'preparing' => 'Preparing',
        'ready' => 'Ready',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    $statusBadgeClasses = [
        'pending' => 'bg-amber-50 text-amber-900 border-amber-300',
        'preparing' => 'bg-sky-50 text-sky-900 border-sky-300',
        'ready' => 'bg-emerald-50 text-emerald-900 border-emerald-300',
        'completed' => 'bg-zinc-100 text-zinc-800 border-zinc-300',
        'cancelled' => 'bg-rose-50 text-rose-900 border-rose-300',
    ];

    $actionButtonLabels = [
        'preparing' => 'Proses',
        'ready' => 'Siap Diambil',
        'completed' => 'Selesaikan',
        'cancelled' => 'Batalkan',
    ];

    $counts = $statusCounts ?? [];
    $allCount = $totalOrdersCount ?? $orders->count();
@endphp
<x-admin-layout>
    <x-slot name="title">Manajemen Pesanan Admin - Gumi Coffee</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">
                    MANAJEMEN OPERASIONAL • POS &amp; KASIR
                </p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                    Antrean Pesanan Masuk
                </h1>
                <p class="mt-1 text-sm text-zinc-600">
                    Kelola pembayaran tunai di kasir dan jalankan status pesanan takeaway secara berurutan.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.menus.index') }}" class="admin-btn-secondary text-xs">
                    Katalog &amp; Stok Menu
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-white border border-zinc-200 rounded-xl p-3.5 shadow-sm">
                <span class="block text-xs font-medium text-zinc-600">Total Pesanan</span>
                <span class="mt-1 block text-2xl font-bold text-zinc-900">{{ $allCount }}</span>
            </div>
            @foreach($validStatuses as $statusKey)
                <div class="bg-white border {{ $activeStatus === $statusKey ? 'border-[#b22e3b] ring-1 ring-[#b22e3b]' : 'border-zinc-200' }} rounded-xl p-3.5 shadow-sm">
                    <span class="block text-xs font-medium text-zinc-600">{{ $statusLabels[$statusKey] ?? ucfirst($statusKey) }}</span>
                    <span class="mt-1 block text-2xl font-bold text-zinc-900">{{ $counts[$statusKey] ?? 0 }}</span>
                </div>
            @endforeach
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
            <div class="p-4 sm:p-5 border-b border-zinc-200 space-y-4 bg-zinc-50/50">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-1.5" role="navigation" aria-label="Filter status pesanan">
                        <a href="{{ route('admin.orders.index', array_filter(['search' => $search !== '' ? $search : null])) }}"
                           class="min-h-[40px] inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $activeStatus === null ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-700 border-zinc-300 hover:bg-zinc-100' }}">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded text-[11px] {{ $activeStatus === null ? 'bg-zinc-700 text-white' : 'bg-zinc-100 text-zinc-700' }}">{{ $allCount }}</span>
                        </a>
                        @foreach($validStatuses as $statusKey)
                            <a href="{{ route('admin.orders.index', array_filter(['status' => $statusKey, 'search' => $search !== '' ? $search : null])) }}"
                               class="min-h-[40px] inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $activeStatus === $statusKey ? 'bg-[#b22e3b] text-white border-[#b22e3b]' : 'bg-white text-zinc-700 border-zinc-300 hover:bg-zinc-100' }}">
                                <span>{{ $statusLabels[$statusKey] ?? ucfirst($statusKey) }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[11px] {{ $activeStatus === $statusKey ? 'bg-black/20 text-white' : 'bg-zinc-100 text-zinc-700' }}">{{ $counts[$statusKey] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>

                    <form x-data="{ submitting: false }"
                          @submit="submitting = true"
                          method="GET"
                          action="{{ route('admin.orders.index') }}"
                          class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                        @if($activeStatus)
                            <input type="hidden" name="status" value="{{ $activeStatus }}" />
                        @endif

                        <div class="sm:w-64">
                            <label for="admin-order-search" class="sr-only">
                                Cari Kode Pesanan (order_code)
                            </label>
                            <input id="admin-order-search"
                                   name="search"
                                   type="search"
                                   value="{{ $search }}"
                                   placeholder="Cari kode (misal: GM-0042)..."
                                   class="admin-input" />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                    :disabled="submitting"
                                    :aria-busy="submitting.toString()"
                                    class="admin-btn-primary text-xs px-4">
                                <span x-show="!submitting">Cari</span>
                                <span x-show="submitting" x-cloak>Mencari...</span>
                            </button>
                            @if($activeStatus || $search !== '')
                                <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary text-xs px-3.5">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="hidden md:grid md:grid-cols-12 gap-4 px-5 py-3 bg-zinc-50 border-b border-zinc-200 text-xs font-semibold uppercase tracking-wider text-zinc-600">
                <div class="col-span-2">Kode &amp; Waktu</div>
                <div class="col-span-2">Pelanggan</div>
                <div class="col-span-3">Item &amp; Catatan</div>
                <div class="col-span-2">Total &amp; Bayar</div>
                <div class="col-span-1">Status</div>
                <div class="col-span-2 text-right">Aksi Cepat</div>
            </div>

            <div class="divide-y divide-zinc-200">
                @forelse($orders as $order)
                    <article class="p-4 sm:px-5 sm:py-4 grid grid-cols-1 md:grid-cols-12 gap-4 items-start md:items-center hover:bg-zinc-50/70 transition-colors">
                        <div class="md:col-span-2 space-y-0.5">
                            <div class="flex items-center justify-between md:block">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="text-base font-bold text-zinc-900 hover:text-[#b22e3b] transition-colors">
                                    {{ $order->order_code }}
                                </a>
                                <span class="md:hidden text-xs text-zinc-600">
                                    {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </span>
                            </div>
                            <p class="hidden md:block text-xs text-zinc-600">
                                {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        <div class="md:col-span-2 min-w-0">
                            <p class="text-sm font-semibold text-zinc-900 truncate">
                                {{ $order->user?->name ?? 'Pelanggan' }}
                            </p>
                            <p class="text-xs text-zinc-600 truncate">
                                {{ $order->user?->email ?? '-' }}
                            </p>
                        </div>

                        <div class="md:col-span-3 space-y-1 text-sm">
                            <p class="font-medium text-zinc-800 leading-snug">
                                @foreach($order->items as $item)
                                    <span>{{ $item->quantity }}x {{ $item->menu_name }}{{ $item->customization ? ' (' . $item->customization . ')' : '' }}</span>@if(! $loop->last), @endif
                                @endforeach
                            </p>
                            @if($order->notes)
                                <p class="text-xs font-medium text-amber-900 bg-amber-50 border border-amber-200 rounded px-2 py-0.5 inline-block">
                                    Catatan: "{{ $order->notes }}"
                                </p>
                            @endif
                        </div>

                        <div class="md:col-span-2 space-y-1">
                            <p class="text-sm font-bold text-zinc-900">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </p>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-zinc-100 text-zinc-800 border border-zinc-300">
                                    {{ $order->payment_method === 'qris_dummy' ? 'QRIS' : 'CASH' }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-amber-50 text-amber-900 border-amber-300' }}">
                                    {{ strtoupper($order->payment_status) }}
                                </span>
                            </div>
                        </div>

                        <div class="md:col-span-1">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusBadgeClasses[$order->status] ?? 'bg-zinc-100 text-zinc-800 border-zinc-300' }}">
                                {{ $statusLabels[$order->status] ?? strtoupper($order->status) }}
                            </span>
                        </div>

                        <div class="md:col-span-2 flex flex-wrap md:justify-end items-center gap-1.5">
                            @if($order->canMarkCashPaidByAdmin())
                                <form x-data="{ submitting: false }"
                                      @submit="submitting = true"
                                      method="POST"
                                      action="{{ route('admin.orders.mark-paid', $order) }}">
                                    @csrf
                                    <button type="submit"
                                            :disabled="submitting"
                                            :aria-busy="submitting.toString()"
                                            class="min-h-[38px] px-3 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition-colors">
                                        <span x-show="!submitting">Tandai Lunas</span>
                                        <span x-show="submitting" x-cloak>...</span>
                                    </button>
                                </form>
                            @endif

                            @foreach($order->allowedAdminTargetStatuses() as $targetStatus)
                                <form x-data="{ submitting: false }"
                                      @submit="submitting = true"
                                      method="POST"
                                      action="{{ route('admin.orders.update-status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $targetStatus }}" />
                                    <button type="submit"
                                            :disabled="submitting"
                                            :aria-busy="submitting.toString()"
                                            class="min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $targetStatus === 'cancelled' ? 'bg-white text-rose-800 border-rose-300 hover:bg-rose-50' : 'bg-[#b22e3b] text-white border-[#b22e3b] hover:bg-[#962430]' }}">
                                        <span x-show="!submitting">{{ $actionButtonLabels[$targetStatus] ?? ucfirst($targetStatus) }}</span>
                                        <span x-show="submitting" x-cloak>...</span>
                                    </button>
                                </form>
                            @endforeach

                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="min-h-[38px] inline-flex items-center px-3 py-1.5 rounded-lg bg-white text-zinc-700 border border-zinc-300 text-xs font-semibold hover:bg-zinc-50 transition-colors">
                                Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="p-10 text-center space-y-3">
                        <h2 class="text-base font-bold text-zinc-900">
                            Tidak Ada Pesanan Ditemukan
                        </h2>
                        <p class="text-sm text-zinc-600 max-w-md mx-auto">
                            Belum ada data pesanan yang cocok dengan filter status atau kata kunci kode pesanan saat ini.
                        </p>
                        @if($activeStatus || $search !== '')
                            <div class="pt-1">
                                <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary text-xs">
                                    Tampilkan Semua Pesanan
                                </a>
                            </div>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
