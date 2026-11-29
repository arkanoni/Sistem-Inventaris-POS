<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir POS - {{ auth()->user()->name }} - SiTOKO</title>
    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: #f4f5f7;
            color: #1e293b;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 18px;
            color: #0f172a;
        }
        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 16px;
        }
        .user-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }
        .btn {
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover:not(:disabled) {
            background: #1d4ed8;
        }
        .btn-primary:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
        }
        .btn-dark {
            background: #1e293b;
            color: #ffffff;
        }
        .btn-dark:hover {
            background: #0f172a;
        }
        .btn-soft {
            background: #f1f5f9;
            color: #334155;
        }
        .btn-soft:hover {
            background: #e2e8f0;
        }
        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }
        .btn-danger:hover {
            background: #fecaca;
        }
        .container {
            max-width: 1360px;
            margin: 20px auto;
            padding: 0 20px 36px;
        }
        .alert-ok {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-err {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .pos-layout {
            display: grid;
            grid-template-columns: 1fr 390px;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .pos-layout {
                grid-template-columns: 1fr;
            }
        }
        .panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .search-input {
            width: 260px;
            max-width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
        }
        .cat-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .cat-tab {
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .cat-tab.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
            gap: 14px;
        }
        .product-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
        }
        .product-card:hover {
            transform: translateY(-2px);
            border-color: #93c5fd;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
        }
        .product-thumb {
            height: 82px;
            border-radius: 9px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 22px;
            color: #1d4ed8;
            letter-spacing: 1px;
        }
        .cat-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 999px;
            margin-bottom: 4px;
        }
        .product-name {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
            margin: 2px 0;
        }
        .product-price {
            font-weight: 800;
            font-size: 15px;
            color: #2563eb;
        }
        .product-stock {
            font-size: 12px;
            color: #64748b;
        }
        .cart-panel {
            position: sticky;
            top: 74px;
        }
        .cart-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }
        .cart-items {
            max-height: 290px;
            overflow-y: auto;
            margin-bottom: 14px;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .qty-box {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .qty-val {
            min-width: 24px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
        }
        .field {
            margin-bottom: 12px;
        }
        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 5px;
        }
        .field input, .field select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }
        .quick-cash {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 6px;
        }
        .summary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            margin: 14px 0;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
            color: #475569;
        }
        .summary-line.total {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            margin-top: 8px;
            margin-bottom: 6px;
        }
        .summary-line.change {
            font-size: 14px;
            font-weight: 700;
            color: #15803d;
            margin-bottom: 0;
        }
        .history-section {
            margin-top: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th, td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }
        th {
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .empty-state {
            text-align: center;
            padding: 28px 12px;
            color: #94a3b8;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-badge">S</div>
            <span>{{ config('app.name', 'SiTOKO') }}</span>
        </div>
        <div class="user-meta">
            <span>Pegawai: <strong>{{ auth()->user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-dark">Logout</button>
            </form>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="pos-layout">
            <section class="panel">
                <div class="toolbar">
                    <h2 style="margin:0; font-size:17px;">Katalog Produk</h2>
                    <input
                        type="text"
                        id="search-input"
                        class="search-input"
                        placeholder="Cari nama produk..."
                        oninput="filterProducts()"
                    >
                </div>

                <div class="cat-tabs">
                    <button type="button" class="cat-tab active" data-cat="all" onclick="setCategory('all', this)">
                        Semua Menu
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" class="cat-tab" data-cat="{{ $category->id }}" onclick="setCategory('{{ $category->id }}', this)">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <div class="product-grid" id="product-grid">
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
                                <div class="product-thumb">{{ $initials ?: 'PR' }}</div>
                                <div style="margin-top:8px;">
                                    <span class="cat-pill">{{ $product->category->name ?? 'Umum' }}</span>
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-stock">Stok: <strong>{{ $product->stock }}</strong></div>
                                </div>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                                <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    style="padding:6px 11px;"
                                    onclick="addToCart({{ $product->id }}, @js($product->name), {{ (int) $product->price }}, {{ (int) $product->stock }})"
                                    @disabled($product->stock <= 0)
                                >
                                    {{ $product->stock > 0 ? '+ Tambah' : 'Habis' }}
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" style="grid-column: 1 / -1;">
                            Belum ada produk tersedia. Admin dapat menambahkannya di menu Produk.
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="panel cart-panel">
                <div class="cart-title">
                    <h2 style="margin:0; font-size:17px;">Pesanan Aktif</h2>
                    <button type="button" class="btn btn-soft" style="padding:5px 10px; font-size:12px;" onclick="clearCart()">
                        Reset
                    </button>
                </div>

                <form method="POST" action="{{ route('pos.store') }}" id="pos-form">
                    @csrf

                    <div class="cart-items" id="cart-items">
                        <div class="empty-state">Belum ada item dipilih. Klik produk di sebelah kiri.</div>
                    </div>

                    <div id="hidden-inputs"></div>

                    <div class="field">
                        <label for="customer_name">Nama Pelanggan (Opsional)</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Pelanggan Umum">
                    </div>

                    <div class="field">
                        <label for="payment_method_id">Metode Pembayaran</label>
                        <select id="payment_method_id" name="payment_method_id" required>
                            @forelse ($paymentMethods as $method)
                                <option value="{{ $method->id }}" @selected(old('payment_method_id') == $method->id)>
                                    {{ $method->name }} ({{ $method->code }})
                                </option>
                            @empty
                                <option value="">Belum ada metode pembayaran aktif</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="field">
                        <label for="paid-amount">Uang Diterima (Rp)</label>
                        <input type="number" id="paid-amount" name="paid_amount" min="0" step="1" value="{{ old('paid_amount', 0) }}" oninput="renderSummary()" required>
                        <div class="quick-cash">
                            <button type="button" class="btn btn-soft" style="padding:4px 9px; font-size:11px;" onclick="setExactCash()">Uang Pas</button>
                            <button type="button" class="btn btn-soft" style="padding:4px 9px; font-size:11px;" onclick="addCash(10000)">+10rb</button>
                            <button type="button" class="btn btn-soft" style="padding:4px 9px; font-size:11px;" onclick="addCash(20000)">+20rb</button>
                            <button type="button" class="btn btn-soft" style="padding:4px 9px; font-size:11px;" onclick="addCash(50000)">+50rb</button>
                            <button type="button" class="btn btn-soft" style="padding:4px 9px; font-size:11px;" onclick="addCash(100000)">+100rb</button>
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="summary-line">
                            <span>Jumlah Item</span>
                            <span id="qty-count">0 pcs</span>
                        </div>
                        <div class="summary-line total">
                            <span>Total</span>
                            <span id="total-display">Rp 0</span>
                        </div>
                        <div class="summary-line change">
                            <span>Kembalian</span>
                            <span id="change-display">Rp 0</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        id="submit-btn"
                        class="btn btn-primary"
                        style="width:100%; padding:12px; font-size:15px;"
                        @disabled($paymentMethods->isEmpty())
                        disabled
                    >
                        Bayar & Selesaikan Pesanan
                    </button>
                </form>
            </aside>
        </div>

        <section class="panel history-section">
            <h3 style="margin:0 0 12px; font-size:16px;">Transaksi Terakhir</h3>
            <table>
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
                                <span style="color:#64748b; font-size:12px;">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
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

    <script>
        const cart = new Map();
        let activeCategory = 'all';

        function formatRp(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function setCategory(catId, el) {
            activeCategory = String(catId);
            document.querySelectorAll('.cat-tab').forEach(btn => btn.classList.remove('active'));
            el.classList.add('active');
            filterProducts();
        }

        function filterProducts() {
            const keyword = (document.getElementById('search-input').value || '').trim().toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.dataset.name || '';
                const cat = card.dataset.category || '';
                const matchName = name.includes(keyword);
                const matchCat = activeCategory === 'all' || cat === activeCategory;
                card.style.display = (matchName && matchCat) ? 'flex' : 'none';
            });
        }

        function addToCart(id, name, price, maxStock) {
            const existing = cart.get(id);
            const nextQty = existing ? existing.qty + 1 : 1;

            if (nextQty > maxStock) {
                alert('Stok ' + name + ' hanya tersedia ' + maxStock + '.');
                return;
            }

            cart.set(id, { id, name, price, maxStock, qty: nextQty });
            renderCart();
        }

        function changeQty(id, delta) {
            const item = cart.get(id);
            if (!item) return;

            const nextQty = item.qty + delta;
            if (nextQty <= 0) {
                cart.delete(id);
            } else if (nextQty > item.maxStock) {
                alert('Maksimal stok ' + item.name + ' adalah ' + item.maxStock + '.');
                return;
            } else {
                item.qty = nextQty;
                cart.set(id, item);
            }
            renderCart();
        }

        function removeItem(id) {
            cart.delete(id);
            renderCart();
        }

        function clearCart() {
            cart.clear();
            document.getElementById('paid-amount').value = 0;
            renderCart();
        }

        function getTotal() {
            let total = 0;
            cart.forEach(item => {
                total += item.price * item.qty;
            });
            return total;
        }

        function setExactCash() {
            document.getElementById('paid-amount').value = getTotal();
            renderSummary();
        }

        function addCash(amount) {
            const input = document.getElementById('paid-amount');
            const current = parseInt(input.value, 10) || 0;
            input.value = current + amount;
            renderSummary();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const hiddenInputs = document.getElementById('hidden-inputs');
            container.innerHTML = '';
            hiddenInputs.innerHTML = '';

            if (cart.size === 0) {
                container.innerHTML = '<div class="empty-state">Belum ada item dipilih. Klik produk di sebelah kiri.</div>';
                renderSummary();
                return;
            }

            let idx = 0;
            cart.forEach(item => {
                const subtotal = item.price * item.qty;

                const row = document.createElement('div');
                row.className = 'cart-item';
                row.innerHTML = `
                    <div style="flex:1; min-width:0;">
                        <div style="font-weight:700; font-size:13px; color:#0f172a;">${item.name}</div>
                        <div style="font-size:12px; color:#64748b;">${formatRp(item.price)} • <strong>${formatRp(subtotal)}</strong></div>
                    </div>
                    <div class="qty-box">
                        <button type="button" class="btn btn-soft" style="padding:3px 8px;" onclick="changeQty(${item.id}, -1)">-</button>
                        <span class="qty-val">${item.qty}</span>
                        <button type="button" class="btn btn-soft" style="padding:3px 8px;" onclick="changeQty(${item.id}, 1)">+</button>
                        <button type="button" class="btn btn-danger" style="padding:3px 8px;" onclick="removeItem(${item.id})">×</button>
                    </div>
                `;
                container.appendChild(row);

                hiddenInputs.innerHTML += `
                    <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                `;
                idx++;
            });

            renderSummary();
        }

        function renderSummary() {
            let total = 0;
            let totalQty = 0;
            cart.forEach(item => {
                total += item.price * item.qty;
                totalQty += item.qty;
            });

            const paid = parseInt(document.getElementById('paid-amount').value, 10) || 0;
            const change = Math.max(0, paid - total);
            const hasPaymentMethod = document.getElementById('payment_method_id').value !== '';

            document.getElementById('qty-count').textContent = totalQty + ' pcs';
            document.getElementById('total-display').textContent = formatRp(total);
            document.getElementById('change-display').textContent = formatRp(change);

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = cart.size === 0 || !hasPaymentMethod || paid < total;
        }
    </script>
</body>
</html>