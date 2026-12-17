@extends('layouts.app')

    @section('content')

    @vite('resources/css/cart.css')

    @php

        $cart = $cart ?? session('cart', []);

        // Produk yang diarsipkan tetap dipertahankan di keranjang,
        // tetapi tidak boleh dipilih untuk checkout.
        // Gunakan slug produk asli dari isi item, bukan cartKey.
        // cartKey dapat berisi gabungan slug, jenis pembelian, dan warna.
        $cartSlugs = collect($cart)
            ->pluck('slug')
            ->filter()
            ->unique()
            ->values();

        $archivedCartSlugs = $cartSlugs->isEmpty()
            ? []
            : \App\Models\Product::query()
                ->whereIn('slug', $cartSlugs)
                ->whereNotNull('archived_at')
                ->pluck('slug')
                ->all();

        $user = auth()->user();

        $isAgent = $user && (

            (method_exists($user, 'isAgen') && $user->isAgen())

            || (method_exists($user, 'isAgent') && $user->isAgent())

            || (method_exists($user, 'isMembershipAgent') && $user->isMembershipAgent())

            || in_array(

                strtolower((string) ($user->role ?? '')),

                ['agen', 'agent'],

                true

            )

        );

        $total = 0;

        $itemCount = 0;

        foreach ($cart as $item) {

            $quantity = max(1, (int) ($item['quantity'] ?? 1));

            $price = (float) ($item['price'] ?? 0);

            // Harga Agen sudah merupakan harga per karung.

            // Pengguna lain menggunakan harga per pcs.

            $total += $price * $quantity * ($isAgent ? max(1, (int) ($item['pcs_per_bag'] ?? 1)) : 1);

            $itemCount += $quantity;

        }

    @endphp

    <div class="ibex-cart-page">

        <div class="ibex-cart-container">

            <div class="ibex-cart-header">

                <div>

                    <span class="ibex-cart-eyebrow">IBEX RAINWEAR</span>

                    <h1>Keranjang Belanja</h1>

                    <p>Pilih produk yang ingin kamu checkout.</p>

                </div>

                <a href="{{ route('new') }}" class="ibex-cart-continue">

                    ← Lanjut Belanja

                </a>

            </div>

            @if (session('success'))

                <div class="ibex-cart-alert ibex-cart-alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>{{ session('success') }}</span>

                </div>

            @endif

            @if (session('error'))

                <div class="ibex-cart-alert ibex-cart-alert-error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>{{ session('error') }}</span>

                </div>

            @endif

            @if (empty($cart))

                <div class="ibex-cart-empty">

                    <div class="ibex-cart-empty-icon">

                        <i class="fa-solid fa-bag-shopping"></i>

                    </div>

                    <h2>Keranjang Masih Kosong</h2>

                    <p>Belum ada produk yang kamu masukkan ke dalam keranjang.</p>

                    <a href="{{ route('new') }}" class="ibex-cart-shop-button">

                        Mulai Belanja

                    </a>

                </div>

            @else

                <div class="ibex-cart-layout">

                    <div class="ibex-cart-products">

                        <div class="ibex-cart-products-header">

                            <div class="ibex-cart-select-all-wrapper">

                                <label class="ibex-select-all">

                                    <input type="checkbox" id="selectAllCart">

                                    <span class="ibex-custom-check"></span>

                                    <span>Pilih Semua</span>

                                </label>

                                <span class="ibex-cart-item-count">

                                    {{ $itemCount }} {{ $isAgent ? 'karung' : 'item' }}

                                </span>

                            </div>

                            <form

                                action="{{ route('cart.clear') }}"

                                method="POST"

                                onsubmit="return confirm('Yakin ingin mengosongkan keranjang?');"

                            >

                                @csrf

                                @method('DELETE')

                                <button type="submit" class="ibex-cart-clear">

                                    Kosongkan Keranjang

                                </button>

                            </form>

                        </div>

                        <div class="ibex-cart-list">

                            @foreach ($cart as $slug => $item)

                                @php

                                $image = trim((string) ($item['image'] ?? ''));

                                if ($image === '') {

                                        $image = 'images/product/jaket1.png';

                                    }

                                if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {

                                        $imageUrl = $image;

                                } elseif (str_starts_with($image, 'images/') || str_starts_with($image, 'storage/')) {

                                        $imageUrl = asset($image);

                                    } else {

                                        // Gambar produk tersimpan di storage/app/public/products.

                                        $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($image);

                                    }

                                    $name = $item['name'] ?? 'Produk IBEX Rainwear';

                                    $brand = $item['brand'] ?? 'IBEX Rainwear';

                                    $color = trim((string) ($item['color'] ?? ''));

                                    $purchaseType = strtolower((string) ($item['purchase_type'] ?? 'regular'));

                                    if (!in_array($purchaseType, ['regular', 'clearance', 'flash_sale'], true)) {

                                        $purchaseType = 'regular';

                                    }

                                    $price = (float) ($item['price'] ?? 0);

                                    $normalPrice = (float) ($item['normal_price'] ?? $price);

                                    $quantity = max(1, (int) ($item['quantity'] ?? 1));

                                    // Batas pembelian disimpan oleh CartController untuk tiap item.

                                    // Null berarti tidak ada batas khusus selain stok yang tersedia.

                                    $purchaseLimit = isset($item['purchase_limit']) && $item['purchase_limit'] !== ''

                                        ? max(1, (int) $item['purchase_limit'])

                                        : null;

                                    // Minimal pembelian Agen dalam satuan karung.
                                    $purchaseMinimum = $isAgent
                                        ? max(1, (int) ($item['purchase_minimum'] ?? 1))
                                        : 1;
    $stock = max(0, (int) ($item['stock'] ?? 0));

                                    // Jangan menetapkan jumlah pcs per karung secara manual.

                                    $pcsPerBag = $isAgent

                                        ? max(1, (int) ($item['pcs_per_bag'] ?? 1))

                                        : 1;

                                    $quantityInPieces = $quantity * $pcsPerBag;

                                    // Agen: harga per karung x jumlah karung.

                                    // Customer/Member/Premium: harga per pcs x jumlah pcs.

                                    $subtotal = $price * $quantity * $pcsPerBag;

                                    $showNormalPrice = !$isAgent

                                        && $normalPrice > $price;

                                    $hasPriceError = !empty($item['price_error']);

                                    $hasPriceUnavailable = $price <= 0;

                                    $productSlug = (string) ($item['slug'] ?? $slug);
                                    $isArchived = in_array($productSlug, $archivedCartSlugs, true);

                                    $canSelect = !$isArchived
                                        && !$hasPriceError
                                        && !$hasPriceUnavailable
                                        && $stock > 0;

                                @endphp

                                <div

                                    class="ibex-cart-item"

                                    data-cart-slug="{{ $slug }}"

                                    data-cart-subtotal="{{ $subtotal }}"

                                >

                                    <div class="ibex-cart-checkbox">

                                        <label class="ibex-product-check" title="Pilih produk">

                                            <input

                                                type="checkbox"

                                                class="cart-product-checkbox"

                                                value="{{ $slug }}"

                                                data-subtotal="{{ $subtotal }}"

                                                @disabled(!$canSelect)

                                            >

                                            <span class="ibex-custom-check"></span>

                                        </label>

                                    </div>

                                    <div class="ibex-cart-item-image">

                                        <img

                                            src="{{ $imageUrl }}"

                                            alt="{{ $name }}"

                                        >

                                    </div>

                                    <div class="ibex-cart-item-info">

                                        <span class="ibex-cart-brand">{{ $brand }}</span>

                                        <h3>{{ $name }}</h3>

                                        @if ($color !== '')
                                            <div class="ibex-cart-color" style="display:flex;align-items:center;gap:6px;margin:7px 0 2px;font-size:13px;color:#555;">
                                                <span>Warna:</span>
                                                <strong style="color:#222;font-weight:600;">{{ $color }}</strong>
                                            </div>
                                        @endif

                                        @if ($purchaseType === 'clearance')

                                            <span class="ibex-cart-stock" style="display:inline-block;margin-top:6px;background:#fff1f0;color:#b42318;border:1px solid #fecdca;padding:4px 8px;border-radius:5px;">

                                                Cuci Gudang Premium

                                            </span>

                                        @elseif ($purchaseType === 'flash_sale')

                                            <span class="ibex-cart-stock" style="display:inline-block;margin-top:6px;background:#fff1f0;color:#b42318;border:1px solid #fecdca;padding:4px 8px;border-radius:5px;">

                                                Flash Sale Premium

                                            </span>

                                        @endif

    <div class="ibex-cart-price">

        @if ($showNormalPrice)
            <span style="text-decoration:line-through;color:#888;margin-right:6px;">
                Rp{{ number_format($normalPrice, 0, ',', '.') }}
            </span>
        @endif

        @if ($isAgent)
            <strong>
                Rp{{ number_format($price * $pcsPerBag, 0, ',', '.') }}
            </strong>

            <small style="display:block;color:#777;">
                Harga per karung
                · 1 karung = {{ $pcsPerBag }} pcs
            </small>
        @else
            <strong>
                Rp{{ number_format($price, 0, ',', '.') }}
            </strong>

            <small style="display:block;color:#777;">
                Harga per pcs
            </small>
        @endif

    </div>

                                        @if ($isArchived)

                                            <span class="ibex-cart-stock ibex-cart-stock-empty">
                                                Produk Tidak Tersedia
                                            </span>

                                        @elseif ($hasPriceError)

                                            <span class="ibex-cart-stock ibex-cart-stock-empty">

                                                {{ $item['price_error'] }}

                                            </span>

                                        @elseif ($hasPriceUnavailable)

                                            <span class="ibex-cart-stock ibex-cart-stock-empty">

                                                Harga tidak tersedia

                                            </span>

                                        @elseif ($stock > 0)

                                            <span class="ibex-cart-stock">

                                                Tersedia

                                            </span>

                                        @else

                                            <span class="ibex-cart-stock ibex-cart-stock-empty">

                                                Habis

                                            </span>

                                        @endif

                                    </div>

                                    <div class="ibex-cart-quantity-section">

                                        <span>

                                            {{ $isAgent ? 'Jumlah Karung' : 'Kuantitas' }}

                                        </span>

                                        <form

                                            action="{{ route('cart.update', $slug) }}"

                                            method="POST"

                                            class="ibex-cart-quantity-form"

                                        >

                                            @csrf

                                            @method('PUT')

                                            <button

                                                type="button"

                                                class="ibex-quantity-button"

                                                onclick="changeCartQuantity(this, -1)"

                                                @disabled(!$canSelect)

                                            >−</button>

                                            <input

                                                type="number"

                                                name="quantity"

                                                value="{{ $quantity }}"

                                                min="1"

                                                max="{{ max(1, $purchaseLimit !== null ? min($stock, (int) $purchaseLimit) : $stock) }}" data-minimum="{{ $purchaseMinimum }}"
                                                class="ibex-quantity-input"
                                                inputmode="numeric"
                                                autocomplete="off"
                                                aria-label="Jumlah produk"
                                                @disabled(!$canSelect)
                                                >

                                            <button

                                                type="button"

                                                class="ibex-quantity-button"

                                                onclick="changeCartQuantity(this, 1)"

                                                @disabled(!$canSelect)

                                            >+</button>

                                        </form>

                                        <small
                                            class="ibex-quantity-error"
                                            role="alert"
                                            aria-live="polite"
                                            style="display:none;color:#b42318;font-size:12px;margin-top:6px;"
                                        ></small>
    @if ($isAgent)

                                            <small>{{ $quantityInPieces }} pcs total</small>

                                        @endif

                                    </div>

                                    <div class="ibex-cart-item-total">

                                        <span>Subtotal</span>

                                        <strong>

                                            Rp{{ number_format($subtotal, 0, ',', '.') }}

                                        </strong>

                                    </div>

                                    <form

                                        action="{{ route('cart.remove', $slug) }}"

                                        method="POST"

                                        class="ibex-cart-remove-form"

                                        onsubmit="return confirm('Hapus produk ini dari keranjang?');"

                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button

                                            type="submit"

                                            class="ibex-cart-remove"

                                            title="Hapus produk"

                                        >

                                            <i class="fa-regular fa-trash-can"></i>

                                        </button>

                                    </form>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <aside class="ibex-cart-summary">

                        <div class="ibex-cart-summary-card">

                            <h2>Ringkasan Pesanan</h2>

                            <div class="ibex-summary-row">

                                <span>Produk Dipilih</span>

                                <strong id="selectedItemCount">0 produk</strong>

                            </div>

                            <div class="ibex-summary-row">

                                <span>Subtotal</span>

                                <strong id="selectedSubtotal">Rp0</strong>

                            </div>

                            @if ($isAgent && (float) ($agentDiscountPercentage ?? 0) > 0)

                                <div class="ibex-summary-row">

                                    <span>Diskon Agen ({{ rtrim(rtrim(number_format((float) $agentDiscountPercentage, 2, ',', '.'), '0'), ',') }}%)</span>

                                    <strong id="selectedDiscount" style="color:#16a34a;">-Rp0</strong>

                                </div>

                            @endif

                            <div class="ibex-summary-divider"></div>

                            <div class="ibex-summary-total">

                                <span>Total</span>

                                <strong id="selectedTotal">Rp0</strong>

                            </div>

                            <button

                                type="button"

                                id="checkoutSelectedButton"

                                class="ibex-checkout-button"

                                disabled

                            >

                                Lanjut ke Checkout

                                <i class="fa-solid fa-arrow-right"></i>

                            </button>

                            <div class="ibex-payment-info">

                                <div>

                                    <i class="fa-solid fa-circle-info"></i>

                                </div>

                                <p>Pilih produk yang ingin kamu checkout.</p>

                            </div>

                        </div>

                    </aside>

                </div>

            @endif

        </div>

    </div>

    <script>

        function formatRupiah(number) {

            return 'Rp' + Number(number).toLocaleString('id-ID');

        }

        function updateSelectedSummary() {

            const checkboxes = document.querySelectorAll('.cart-product-checkbox');

            const checked = document.querySelectorAll(

                '.cart-product-checkbox:checked:not(:disabled)'

            );

            let total = 0;

            const discountPercentage = {{ (float) ($isAgent ? ($agentDiscountPercentage ?? 0) : 0) }};

            checked.forEach(function (checkbox) {

                total += Number(checkbox.dataset.subtotal) || 0;

            });

            const selectedItemCount = document.getElementById('selectedItemCount');

            const selectedSubtotal = document.getElementById('selectedSubtotal');

            const selectedTotal = document.getElementById('selectedTotal');

            const selectedDiscount = document.getElementById('selectedDiscount');

            const discountAmount = Math.round(total * discountPercentage / 100);

            const checkoutButton = document.getElementById('checkoutSelectedButton');

            const selectAll = document.getElementById('selectAllCart');

            if (selectedItemCount) {

                selectedItemCount.textContent = checked.length + ' produk';

            }

            if (selectedSubtotal) {

                selectedSubtotal.textContent = formatRupiah(total);

            }

            if (selectedDiscount) {

                selectedDiscount.textContent = '-' + formatRupiah(discountAmount);

            }

            if (selectedTotal) {

                selectedTotal.textContent = formatRupiah(Math.max(0, total - discountAmount));

            }

            if (checkoutButton) {

                checkoutButton.disabled = checked.length === 0;

            }

            if (selectAll) {

                const selectable = Array.from(checkboxes).filter(function (checkbox) {

                    return !checkbox.disabled;

                });

                selectAll.checked =

                    selectable.length > 0

                    && selectable.every(function (checkbox) {

                        return checkbox.checked;

                    });

            }

        }

        const selectAllCart = document.getElementById('selectAllCart');

        if (selectAllCart) {

            selectAllCart.addEventListener('change', function () {

                document.querySelectorAll('.cart-product-checkbox').forEach(function (checkbox) {

                    if (!checkbox.disabled) {

                        checkbox.checked = selectAllCart.checked;

                    }

                });

                updateSelectedSummary();

            });

        }

        document.querySelectorAll('.cart-product-checkbox').forEach(function (checkbox) {

            checkbox.addEventListener('change', updateSelectedSummary);

        });

        const checkoutSelectedButton = document.getElementById('checkoutSelectedButton');

        if (checkoutSelectedButton) {

            checkoutSelectedButton.addEventListener('click', function () {

                const selected = document.querySelectorAll(

                    '.cart-product-checkbox:checked:not(:disabled)'

                );

                if (selected.length === 0) {

                    alert('Silakan pilih minimal 1 produk untuk checkout.');

                    return;

                }

                const params = new URLSearchParams();

                selected.forEach(function (checkbox) {

                    params.append('selected[]', checkbox.value);

                });

                const checkoutUrl = @json(route('checkout.index'));

                window.location.href = checkoutUrl + '?' + params.toString();

            });

        }

        function normalizeCartQuantity(input) {
            const min = parseInt(input.getAttribute('min'), 10) || 1;
            const max = parseInt(input.getAttribute('max'), 10) || 999;
            let value = parseInt(input.value, 10);

            if (!Number.isFinite(value)) {
                value = min;
            }

            value = Math.min(max, Math.max(min, value));
            input.value = value;
            return value;
        }

        function validateMinimumCartQuantity(input, autoAdjust = false) {
            const minimum = Math.max(1, parseInt(input.dataset.minimum, 10) || 1);
            const value = parseInt(input.value, 10);
            const section = input.closest('.ibex-cart-quantity-section');
            const message = section ? section.querySelector('.ibex-quantity-error') : null;

            if (!Number.isFinite(value) || value < minimum) {
                if (autoAdjust) {
                    input.value = minimum;
                }

                if (message) {
                    message.textContent = 'Jumlah pembelian belum memenuhi minimal ' + minimum
                        + ' karung. Jumlah disesuaikan menjadi ' + minimum + ' karung.';
                    message.style.display = 'block';
                }

                input.setAttribute('aria-invalid', 'true');
                return false;
            }

            if (message) {
                message.textContent = '';
                message.style.display = 'none';
            }

            input.removeAttribute('aria-invalid');
            return true;
        }

        function submitCartQuantity(input) {
            const form = input.closest('.ibex-cart-quantity-form');
            if (!form || input.disabled) return;

            // Jika di bawah minimum, sesuaikan angka dan pertahankan pesan.
            // Jangan reload halaman agar pesan merah tetap terlihat.
            if (!validateMinimumCartQuantity(input, true)) return;

            normalizeCartQuantity(input);

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }

        function changeCartQuantity(button, amount) {
            const form = button.closest('.ibex-cart-quantity-form');
            if (!form) return;

            const input = form.querySelector('.ibex-quantity-input');
            if (!input || input.disabled) return;

            const current = parseInt(input.value, 10);
            input.value = (Number.isFinite(current) ? current : 1) + amount;

            // Jika tombol minus melewati minimum, set ke minimum dan tampilkan pesan.
            if (!validateMinimumCartQuantity(input, true)) return;

            normalizeCartQuantity(input);

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateSelectedSummary();

            document.querySelectorAll('.ibex-quantity-input').forEach(function (input) {
                input.addEventListener('change', function () {
                    submitCartQuantity(input);
                });

                input.addEventListener('blur', function () {
                    validateMinimumCartQuantity(input, true);
                });
            });
        });

    </script>

    @endsection
