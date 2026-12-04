import $ from 'jquery';

// Logika halaman kasir (keranjang, filter produk, hitung total & kembalian) memakai jQuery
$(function () {
    const cart = new Map();
    let activeCategory = 'all';

    const $search = $('#search-input');
    const $paid = $('#paid-amount');
    const $cartItems = $('#cart-items');
    const $hiddenInputs = $('#hidden-inputs');
    const $submit = $('#submit-btn');

    const emptyCartHtml =
        '<div class="empty-state">Belum ada item dipilih. Klik produk di sebelah kiri.</div>';

    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    const getPaid = () => parseInt($paid.val(), 10) || 0;

    function getTotal() {
        let total = 0;
        cart.forEach((item) => {
            total += item.price * item.qty;
        });
        return total;
    }

    // ---------- Filter katalog ----------
    function filterProducts() {
        const keyword = ($search.val() || '').trim().toLowerCase();

        $('.product-card').each(function () {
            const $card = $(this);
            const name = String($card.attr('data-name') || '');
            const category = String($card.attr('data-category') || '');
            const matchName = name.includes(keyword);
            const matchCategory = activeCategory === 'all' || category === activeCategory;

            $card.toggleClass('hidden', !(matchName && matchCategory));
        });
    }

    // ---------- Keranjang ----------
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
        }

        renderCart();
    }

    function buildCartRow(item) {
        const $row = $(`
            <div class="flex items-center justify-between gap-2.5 border-b border-dashed border-line py-2.5">
                <div class="min-w-0 flex-1">
                    <div class="js-name text-[13px] font-bold text-ink"></div>
                    <div class="text-[12px] text-muted"><span class="js-price"></span> • <strong class="js-subtotal"></strong></div>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" class="btn btn-soft js-qty px-2 py-[3px]" data-delta="-1">-</button>
                    <span class="js-qty-val min-w-6 text-center text-[13px] font-bold"></span>
                    <button type="button" class="btn btn-soft js-qty px-2 py-[3px]" data-delta="1">+</button>
                    <button type="button" class="btn btn-danger-soft js-remove px-2 py-[3px]">×</button>
                </div>
            </div>
        `);

        // .text() dipakai agar nama produk selalu aman dari HTML injection
        $row.find('.js-name').text(item.name);
        $row.find('.js-price').text(formatRp(item.price));
        $row.find('.js-subtotal').text(formatRp(item.price * item.qty));
        $row.find('.js-qty-val').text(item.qty);
        $row.find('button').attr('data-id', item.id);

        return $row;
    }

    function renderCart() {
        $cartItems.empty();
        $hiddenInputs.empty();

        if (cart.size === 0) {
            $cartItems.html(emptyCartHtml);
            renderSummary();
            return;
        }

        let idx = 0;
        cart.forEach((item) => {
            $cartItems.append(buildCartRow(item));

            $hiddenInputs.append(
                $('<input>', { type: 'hidden', name: `items[${idx}][product_id]`, value: item.id }),
                $('<input>', { type: 'hidden', name: `items[${idx}][qty]`, value: item.qty })
            );
            idx++;
        });

        renderSummary();
    }

    function renderSummary() {
        let totalQty = 0;
        cart.forEach((item) => {
            totalQty += item.qty;
        });

        const total = getTotal();
        const paid = getPaid();
        const change = Math.max(0, paid - total);
        const hasPaymentMethod = $('#payment_method_id').val() !== '';

        $('#qty-count').text(totalQty + ' pcs');
        $('#total-display').text(formatRp(total));
        $('#change-display').text(formatRp(change));

        $submit.prop('disabled', cart.size === 0 || !hasPaymentMethod || paid < total);
    }

    // ---------- Event ----------
    $search.on('input', filterProducts);

    $(document).on('click', '.cat-tab', function () {
        activeCategory = String($(this).attr('data-cat'));
        $('.cat-tab').removeClass('active');
        $(this).addClass('active');
        filterProducts();
    });

    $('#product-grid').on('click', '.js-add', function () {
        const $btn = $(this);

        addToCart(
            parseInt($btn.attr('data-id'), 10),
            $btn.attr('data-name'),
            parseInt($btn.attr('data-price'), 10),
            parseInt($btn.attr('data-stock'), 10)
        );
    });

    $cartItems.on('click', '.js-qty', function () {
        changeQty(parseInt($(this).attr('data-id'), 10), parseInt($(this).attr('data-delta'), 10));
    });

    $cartItems.on('click', '.js-remove', function () {
        cart.delete(parseInt($(this).attr('data-id'), 10));
        renderCart();
    });

    $('#btn-clear').on('click', function () {
        cart.clear();
        $paid.val(0);
        renderCart();
    });

    $('#quick-cash').on('click', 'button', function () {
        const amount = $(this).attr('data-amount');
        $paid.val(amount === 'exact' ? getTotal() : getPaid() + parseInt(amount, 10));
        renderSummary();
    });

    $paid.on('input', renderSummary);
});
