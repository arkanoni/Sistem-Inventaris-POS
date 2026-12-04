@extends('layouts.app')

@section('title', 'Kasir POS - ' . auth()->user()->name)
@section('body-class', 'bg-page leading-[1.45] text-[#1e293b]')

@section('body')
    <header class="sticky top-0 z-20 flex flex-wrap items-center justify-between gap-4 border-b border-line bg-white px-6 py-3 print:hidden">
        <div class="flex items-center gap-2.5 text-[18px] font-extrabold text-ink">
            <div class="grid h-[34px] w-[34px] place-items-center rounded-[10px] bg-brand text-[16px] font-extrabold text-white">S</div>
            <span>{{ config('app.name', 'SiTOKO') }}</span>
        </div>
        <div class="flex items-center gap-3 text-[13px] text-muted">
            <span>Pegawai: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-dark px-3.5 py-2">Logout</button>
            </form>
        </div>
    </header>

    <main class="mx-auto my-5 max-w-[1360px] px-5 pb-9">
        @if (session('success'))
            <div class="alert-ok mb-4 text-[14px] font-medium">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err mb-4 text-[14px]">
                <ul class="m-0 list-disc pl-[18px]">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-5 min-[1025px]:grid-cols-[1fr_390px]">
            {{-- Katalog produk --}}
            <section class="panel">
                <div class="mb-3.5 flex flex-wrap items-center justify-between gap-2.5">
                    <h2 class="text-[17px] font-bold">Katalog Produk</h2>
                    <input type="text" id="search-input" class="form-control" placeholder="Cari nama produk...">
                </div>

                <div class="mb-4 flex flex-wrap gap-2">
                    <button type="button" class="cat-tab active" data-cat="all">Semua Menu</button>
                    @foreach ($categories as $category)
                        <button type="button" class="cat-tab" data-cat="{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <div class="grid grid-cols-[repeat(auto-fill,minmax(195px,1fr))] gap-3.5" id="product-grid">
                    @forelse ($products as $product)
                        @php
                            $initials = collect(explode(' ', trim($product->name)))
                                ->take(2)
                                ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
                                ->implode('');
                        @endphp
                        <div
                            class="product-card"
                            data-name="{{ strtolower($product->name) }}"
                            data-category="{{ $product->category_id }}"
                        >
                            <div>
                                <div class="flex h-[82px] items-center justify-center rounded-[9px] bg-[linear-gradient(135deg,#eff6ff_0%,#dbeafe_100%)] text-[22px] font-extrabold tracking-[1px] text-brand-dark">{{ $initials ?: 'PR' }}</div>
                                <div class="mt-2">
                                    <span class="mb-1 inline-block rounded-full bg-[#f1f5f9] px-2 py-0.5 text-[11px] font-semibold text-muted">{{ $product->category->name ?? 'Umum' }}</span>
                                    <div class="my-0.5 text-[14px] font-bold text-ink">{{ $product->name }}</div>
                                    <div class="text-[12px] text-muted">Stok: <strong>{{ $product->stock }}</strong></div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[15px] font-extrabold text-brand">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <button
                                    type="button"
                                    class="btn btn-primary js-add px-[11px] py-1.5"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ (int) $product->price }}"
                                    data-stock="{{ (int) $product->stock }}"
                                    @disabled($product->stock <= 0)
                                >
                                    {{ $product->stock > 0 ? '+ Tambah' : 'Habis' }}
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state col-span-full">
                            Belum ada produk tersedia. Admin dapat menambahkannya di menu Produk.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Keranjang / pesanan aktif --}}
            <aside class="panel sticky top-[74px]">
                <div class="mb-3.5 flex items-center justify-between border-b border-[#f1f5f9] pb-2.5">
                    <h2 class="text-[17px] font-bold">Pesanan Aktif</h2>
                    <button type="button" id="btn-clear" class="btn btn-soft px-2.5 py-[5px] text-[12px]">
                        Reset
                    </button>
                </div>

                <form method="POST" action="{{ route('pos.store') }}" id="pos-form">
                    @csrf

                    <div class="mb-3.5 max-h-[290px] overflow-y-auto" id="cart-items">
                        <div class="empty-state">Belum ada item dipilih. Klik produk di sebelah kiri.</div>
                    </div>

                    <div id="hidden-inputs"></div>

                    <div class="mb-3">
                        <label for="customer_name" class="form-label mb-[5px] text-[#475569]">Nama Pelanggan (Opsional)</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Pelanggan Umum" class="form-control px-[11px]">
                    </div>

                    <div class="mb-3">
                        <label for="payment_method_id" class="form-label mb-[5px] text-[#475569]">Metode Pembayaran</label>
                        <select id="payment_method_id" name="payment_method_id" class="form-control px-[11px]" required>
                            @forelse ($paymentMethods as $method)
                                <option value="{{ $method->id }}" @selected(old('payment_method_id') == $method->id)>
                                    {{ $method->name }} ({{ $method->code }})
                                </option>
                            @empty
                                <option value="">Belum ada metode pembayaran aktif</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="paid-amount" class="form-label mb-[5px] text-[#475569]">Uang Diterima (Rp)</label>
                        <input type="number" id="paid-amount" name="paid_amount" min="0" step="1" value="{{ old('paid_amount', 0) }}" class="form-control px-[11px]" required>
                        <div class="mt-1.5 flex flex-wrap gap-1.5" id="quick-cash">
                            <button type="button" class="btn btn-soft px-[9px] py-1 text-[11px]" data-amount="exact">Uang Pas</button>
                            <button type="button" class="btn btn-soft px-[9px] py-1 text-[11px]" data-amount="10000">+10rb</button>
                            <button type="button" class="btn btn-soft px-[9px] py-1 text-[11px]" data-amount="20000">+20rb</button>
                            <button type="button" class="btn btn-soft px-[9px] py-1 text-[11px]" data-amount="50000">+50rb</button>
                            <button type="button" class="btn btn-soft px-[9px] py-1 text-[11px]" data-amount="100000">+100rb</button>
                        </div>
                    </div>

                    <div class="my-3.5 rounded-[10px] border border-line bg-[#f8fafc] p-3">
                        <div class="mb-1.5 flex justify-between text-[13px] text-[#475569]">
                            <span>Jumlah Item</span>
                            <span id="qty-count">0 pcs</span>
                        </div>
                        <div class="mt-2 mb-1.5 flex justify-between border-t border-line pt-2 text-[17px] font-extrabold text-ink">
                            <span>Total</span>
                            <span id="total-display">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-[14px] font-bold text-[#15803d]">
                            <span>Kembalian</span>
                            <span id="change-display">Rp 0</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        id="submit-btn"
                        class="btn btn-primary w-full p-3 text-[15px]"
                        @disabled($paymentMethods->isEmpty())
                        disabled
                    >
                        Bayar & Selesaikan Pesanan
                    </button>
                </form>
            </aside>
        </div>

        {{-- Riwayat transaksi --}}
        <section class="panel mt-6">
            <h3 class="mb-3 text-[16px] font-bold">Transaksi Terakhir</h3>
            <table class="tbl tbl-compact">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentTransactions as $trx)
                        <tr>
                            <td>
                                <strong>{{ $trx->invoice_number }}</strong><br>
                                <span class="muted">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td>{{ $trx->customer_name ?? 'Umum' }}</td>
                            <td>{{ $trx->paymentMethod->name ?? '-' }}</td>
                            <td>
                                @foreach ($trx->items as $item)
                                    <div>{{ $item->product->name ?? 'Produk' }} × {{ $item->qty }}</div>
                                @endforeach
                            </td>
                            <td><strong>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</strong></td>
                            <td>Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Belum ada transaksi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
@endsection

@push('scripts')
    @vite('resources/js/pos.js')
@endpush
