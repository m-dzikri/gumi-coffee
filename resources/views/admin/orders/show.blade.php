@php
    $actionButtonLabels = [
        'preparing' => 'Proses Pesanan (Preparing)',
        'ready' => 'Tandai Siap Diambil (Ready)',
        'completed' => 'Selesaikan Pesanan (Completed)',
        'cancelled' => 'Batalkan Pesanan (Cancelled)',
    ];

    $statusBadgeClasses = [
        'pending' => 'bg-amber-50 text-amber-900 border-amber-300',
        'preparing' => 'bg-sky-50 text-sky-900 border-sky-300',
        'ready' => 'bg-emerald-50 text-emerald-900 border-emerald-300',
        'completed' => 'bg-zinc-100 text-zinc-800 border-zinc-300',
        'cancelled' => 'bg-rose-50 text-rose-900 border-rose-300',
    ];
@endphp
<x-admin-layout>
    <x-slot name="title">Detail Pesanan {{ $order->order_code }} - Backoffice Gumi Coffee</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-zinc-600">
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-zinc-900 underline underline-offset-4">
                        Antrean Pesanan
                    </a>
                    <span aria-hidden="true">/</span>
                    <span>Detail Transaksi</span>
                </div>
                <div class="mt-1.5 flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                        Pesanan {{ $order->order_code }}
                    </h1>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $statusBadgeClasses[$order->status] ?? 'bg-zinc-100 text-zinc-800 border-zinc-300' }}">
                        Status: {{ strtoupper($order->status) }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-900 border-emerald-300' : 'bg-amber-50 text-amber-900 border-amber-300' }}">
                        Bayar: {{ strtoupper($order->payment_status) }}
                    </span>
                </div>
            </div>

            <div>
                <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary text-xs">
                    Kembali ke Daftar Pesanan
                </a>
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-zinc-200 bg-zinc-50/50">
                        <h2 class="text-base font-bold text-zinc-900">
                            Informasi Pelanggan &amp; Pembayaran
                        </h2>
                    </div>

                    <div class="p-5 space-y-5">
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200">
                                <dt class="text-xs font-medium text-zinc-600">Pelanggan</dt>
                                <dd class="mt-1 font-semibold text-zinc-900">
                                    {{ $order->user?->name ?? 'Pelanggan' }}
                                    <span class="block text-xs font-normal text-zinc-600">
                                        {{ $order->user?->email ?? '-' }}
                                    </span>
                                </dd>
                            </div>

                            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200">
                                <dt class="text-xs font-medium text-zinc-600">Metode Pembayaran</dt>
                                <dd class="mt-1 font-semibold text-zinc-900">
                                    {{ $order->payment_method === 'qris_dummy' ? 'QRIS Dummy (qris_dummy)' : 'Tunai di Kasir (cash)' }}
                                </dd>
                            </div>

                            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200">
                                <dt class="text-xs font-medium text-zinc-600">Status Pembayaran</dt>
                                <dd class="mt-1 font-semibold text-zinc-900">
                                    {{ strtoupper($order->payment_status) }}
                                    @if($order->paid_at)
                                        <span class="block text-xs font-normal text-zinc-600">
                                            Lunas pada {{ $order->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                        </span>
                                    @endif
                                </dd>
                            </div>

                            <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200">
                                <dt class="text-xs font-medium text-zinc-600">Waktu Pemesanan</dt>
                                <dd class="mt-1 font-semibold text-zinc-900">
                                    {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </dd>
                            </div>
                        </dl>

                        @if($order->notes)
                            <div class="p-4 rounded-lg bg-amber-50 border border-amber-200">
                                <p class="text-xs font-semibold uppercase tracking-wider text-amber-900">
                                    Catatan Pelanggan
                                </p>
                                <p class="mt-1 text-sm font-medium text-amber-950">
                                    {{ $order->notes }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-zinc-200 bg-zinc-50/50">
                        <h2 class="text-base font-bold text-zinc-900">
                            Rincian Item Pesanan (Snapshot Transaksi)
                        </h2>
                    </div>

                    <div class="divide-y divide-zinc-200">
                        @foreach($order->items as $item)
                            <div class="px-5 py-4 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-bold text-zinc-900">
                                        {{ $item->menu_name }}
                                    </p>
                                    @if($item->customization)
                                        <p class="mt-0.5 text-xs font-medium text-[#b22e3b]">
                                            {{ $item->customization }}
                                        </p>
                                    @endif
                                    <p class="text-xs text-zinc-600">
                                        {{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <span class="text-sm font-bold text-zinc-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-5 py-4 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between">
                        <span class="text-sm font-semibold text-zinc-700">
                            Total Pembayaran
                        </span>
                        <span class="text-xl font-bold text-zinc-900">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                @if($order->canMarkCashPaidByAdmin())
                    <div class="bg-white border border-emerald-300 rounded-xl shadow-sm p-5 space-y-4">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-900 border border-emerald-300 text-xs font-semibold">
                                Kasir Tunai (Cash)
                            </span>
                            <h2 class="mt-2 text-base font-bold text-zinc-900">
                                Konfirmasi Pembayaran Tunai
                            </h2>
                            <p class="mt-1 text-xs text-zinc-600 leading-relaxed">
                                Tandai pesanan lunas setelah pelanggan membayar tunai sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> di kasir.
                            </p>
                        </div>

                        <form x-data="{ submitting: false }"
                              @submit="submitting = true"
                              method="POST"
                              action="{{ route('admin.orders.mark-paid', $order) }}">
                            @csrf
                            <button type="submit"
                                    :disabled="submitting"
                                    :aria-busy="submitting.toString()"
                                    class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-emerald-700 text-white text-sm font-semibold hover:bg-emerald-800 transition-colors">
                                <span x-show="!submitting">Tandai Lunas (Cash)</span>
                                <span x-show="submitting" x-cloak>Memproses...</span>
                            </button>
                        </form>
                    </div>
                @endif

                <div class="bg-white border border-zinc-200 rounded-xl shadow-sm p-5 space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-zinc-900">
                            Transisi Status Pesanan
                        </h2>
                        <p class="mt-1 text-xs text-zinc-600 leading-relaxed">
                            Alur maju berurutan: <strong>pending -> preparing -> ready -> completed</strong>. Pesanan berstatus <strong>paid</strong> terkunci dari pembatalan.
                        </p>
                    </div>

                    @php
                        $allowedTargets = $order->allowedAdminTargetStatuses();
                    @endphp

                    @if(count($allowedTargets) > 0)
                        <div class="space-y-2.5">
                            @foreach($allowedTargets as $targetStatus)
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
                                            class="w-full {{ $targetStatus === 'cancelled' ? 'admin-btn-danger' : 'admin-btn-primary' }}">
                                        <span x-show="!submitting">{{ $actionButtonLabels[$targetStatus] ?? ucfirst($targetStatus) }}</span>
                                        <span x-show="submitting" x-cloak>Memproses...</span>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3.5 rounded-lg bg-zinc-50 border border-zinc-200 text-xs text-zinc-700">
                            Tidak ada aksi transisi status lanjutan untuk pesanan ini (Status: <strong>{{ strtoupper($order->status) }}</strong>, Pembayaran: <strong>{{ strtoupper($order->payment_status) }}</strong>).
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-admin-layout>
