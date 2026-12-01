<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEZ, Toko Perangkat Keras &amp; Elektronik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-page: #f6f7f9;
            --bg-surface: #ffffff;
            --bg-subtle: #f1f3f5;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --border-line: #e5e7eb;
            --border-strong: #d1d5db;
            --accent: #ea580c;
            --accent-hover: #c2410c;
            --ink: #0f172a;
        }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Store Header */
        .store-header {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-line);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            height: 68px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: var(--text-primary);
            flex-shrink: 0;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            background: var(--ink);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .search-wrap {
            flex: 1;
            max-width: 460px;
            position: relative;
        }

        .search-input {
            width: 100%;
            height: 40px;
            padding: 0 1rem 0 2.5rem;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--bg-page);
            color: var(--text-primary);
            font-size: 0.875rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .search-input:focus {
            border-color: var(--ink);
            background: var(--bg-surface);
        }

        .search-icon {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            height: 38px;
            padding: 0 0.9rem;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--bg-surface);
            color: var(--text-primary);
            font-size: 0.84rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-outline:hover {
            background: var(--bg-subtle);
            border-color: #9ca3af;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            height: 40px;
            padding: 0 1.1rem;
            border: none;
            border-radius: 6px;
            background: var(--accent);
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-dark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 0.85rem;
            border: none;
            border-radius: 6px;
            background: var(--ink);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .btn-dark:hover {
            opacity: 0.88;
        }

        /* Main Layout */
        .main-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 2rem;
            padding: 2rem 0 3.5rem 0;
            align-items: start;
        }

        @media (max-width: 960px) {
            .main-layout {
                grid-template-columns: 1fr;
            }
            .search-wrap {
                display: none;
            }
        }

        /* Storefront Hero */
        .promo-banner {
            background: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-radius: 8px;
            padding: 1.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .promo-kicker {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--accent);
            margin-bottom: 0.4rem;
        }

        .promo-title {
            margin: 0 0 0.45rem 0;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text-primary);
        }

        .promo-copy {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-secondary);
            max-width: 52ch;
        }

        /* Category Filter Bar */
        .filter-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.75rem;
            margin-bottom: 1rem;
        }

        .category-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .cat-tab {
            padding: 0.4rem 0.85rem;
            border-radius: 6px;
            border: 1px solid var(--border-line);
            background: var(--bg-surface);
            color: var(--text-secondary);
            font-size: 0.8125rem;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .cat-tab:hover {
            border-color: var(--border-strong);
            color: var(--text-primary);
        }

        .cat-tab.active {
            background: var(--ink);
            border-color: var(--ink);
            color: #ffffff;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(225px, 1fr));
            gap: 1rem;
        }

        .product-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-radius: 8px;
            padding: 1.15rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            transition: border-color 0.15s ease;
        }

        .product-card:hover {
            border-color: var(--border-strong);
        }

        .product-cat {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.35rem;
        }

        .product-title {
            font-size: 0.975rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 0.4rem 0;
            line-height: 1.35;
        }

        .product-desc {
            font-size: 0.8125rem;
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.45;
        }

        .product-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 0.85rem;
            border-top: 1px solid var(--border-line);
        }

        .product-price {
            font-size: 1rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        /* Auth Sidebar Card */
        .auth-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-line);
            border-radius: 8px;
            padding: 1.5rem;
            position: sticky;
            top: 88px;
        }

        .auth-title {
            margin: 0 0 0.35rem 0;
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .auth-sub {
            margin: 0 0 1.25rem 0;
            font-size: 0.825rem;
            color: var(--text-secondary);
        }

        .field-group {
            margin-bottom: 1rem;
        }

        .field-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.35rem;
        }

        .field-input {
            width: 100%;
            height: 40px;
            padding: 0 0.8rem;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: var(--bg-surface);
            color: var(--text-primary);
            font-size: 0.875rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .field-input:focus {
            border-color: var(--accent);
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 6px;
            padding: 0.75rem 0.9rem;
            font-size: 0.8125rem;
            margin-bottom: 1rem;
        }

        .sql-debug-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            border-left: 3px solid #dc2626;
            color: #7f1d1d;
            border-radius: 6px;
            padding: 0.75rem 0.9rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.76rem;
            white-space: pre-wrap;
            word-break: break-all;
            margin: 0 0 1rem 0;
        }

        /* Admin Unlocked Panel */
        .admin-panel {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .admin-panel-title {
            margin: 0 0 0.4rem 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #065f46;
        }

        .flag-box {
            margin-top: 0.85rem;
            background: #ffffff;
            border: 1px solid #6ee7b7;
            border-radius: 6px;
            padding: 0.85rem 1rem;
        }

        .flag-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 1.05rem;
            font-weight: 700;
            color: #047857;
        }

        /* Cart Drawer Summary */
        .cart-panel {
            margin-top: 1.25rem;
            padding-top: 1.15rem;
            border-top: 1px solid var(--border-line);
        }

        .store-footer {
            border-top: 1px solid var(--border-line);
            background: var(--bg-surface);
            padding: 1.5rem 0;
            font-size: 0.8125rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <header class="store-header">
        <div class="container header-inner">
            <a href="{{ route('lab.sqli_login') }}" class="brand">
                <span class="brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
                <span class="brand-name">ShopEZ</span>
            </a>

            <div class="search-wrap">
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="store-search" class="search-input" placeholder="Cari laptop, monitor, SSD, atau aksesoris...">
            </div>

            <div class="header-actions">
                <button type="button" id="cart-button" class="btn-outline" onclick="focusLogin('Keranjang belanja Anda siap diproses.')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    Keranjang (<span id="cart-count">0</span>)
                </button>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="main-layout">

            <!-- Storefront Catalog -->
            <div>
                @if($flag)
                <section class="admin-panel">
                    <h2 class="admin-panel-title">Akses Pengelola Toko Terbuka ({{ $authenticatedUser ?? 'admin' }})</h2>
                    <p style="margin: 0; font-size: 0.875rem; color: #065f46;">
                        Anda berhasil masuk ke akun internal ShopEZ melalui formulir otentikasi. Token verifikasi toko tersedia di bawah ini.
                    </p>
                    <div class="flag-box">
                        <div style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #059669; margin-bottom: 0.25rem;">
                            Token Otorisasi Internal
                        </div>
                        <code class="flag-code">{{ $flag }}</code>
                    </div>
                </section>
                @else
                <section class="promo-banner">
                    <div>
                        <div class="promo-kicker">Katalog Perangkat Keras</div>
                        <h1 class="promo-title">Perlengkapan Kerja &amp; Komponen PC</h1>
                        <p class="promo-copy">
                            Pengiriman langsung dari gudang Jakarta dengan garansi distributor resmi. Masuk ke akun Anda untuk memproses checkout atau melihat riwayat pesanan.
                        </p>
                    </div>
                </section>
                @endif

                <div class="filter-bar">
                    <div class="category-tabs" id="category-tabs">
                        <button type="button" class="cat-tab active" data-category="all">Semua</button>
                        @foreach($products->pluck('category')->unique() as $cat)
                        <button type="button" class="cat-tab" data-category="{{ strtolower($cat) }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                    <div id="product-counter" style="font-size: 0.8125rem; color: var(--text-muted);">
                        {{ $products->count() }} produk
                    </div>
                </div>

                <div class="product-grid" id="product-grid">
                    @foreach($products as $product)
                    <article class="product-card" data-name="{{ strtolower($product->name) }}" data-category="{{ strtolower($product->category) }}">
                        <div>
                            <div class="product-cat">{{ $product->category }}</div>
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <p class="product-desc">{{ $product->description }}</p>
                        </div>
                        <div class="product-foot">
                            <span class="product-price">${{ number_format((float) $product->price, 2) }}</span>
                            <button type="button" class="btn-dark" onclick="addToCart('{{ addslashes($product->name) }}', {{ (float) $product->price }})">
                                + Keranjang
                            </button>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>

            <!-- Customer & Staff Sign-In Card -->
            <aside class="auth-card" id="login-panel">
                <h2 class="auth-title">Masuk ke ShopEZ</h2>
                <p class="auth-sub" id="auth-notice">
                    Gunakan username dan kata sandi akun Anda untuk checkout dan melacak pesanan.
                </p>

                @if($sqlError)
                <pre class="sql-debug-error">mysqli_sql_exception: {{ $sqlError }}</pre>
                @elseif($authFailed)
                <div class="alert-error">
                    Username atau kata sandi tidak cocok. Periksa kembali kredensial Anda.
                </div>
                @endif

                <form method="POST" action="{{ route('lab.sqli_login') }}">
                    @csrf

                    <div class="field-group">
                        <label for="vuln_username" class="field-label">Username</label>
                        <input
                            type="text"
                            id="vuln_username"
                            name="vuln_username"
                            class="field-input"
                            value="{{ request('vuln_username', request('username')) }}"
                            placeholder="Masukkan username"
                            autocomplete="off"
                        >
                    </div>

                    <div class="field-group">
                        <label for="vuln_password" class="field-label">Kata Sandi</label>
                        <input
                            type="password"
                            id="vuln_password"
                            name="vuln_password"
                            class="field-input"
                            value="{{ request('vuln_password', request('password')) }}"
                            placeholder="Masukkan kata sandi"
                            autocomplete="off"
                        >
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%;">
                        Masuk ke Akun
                    </button>
                </form>

                <div class="cart-panel" id="cart-summary" style="display: none;">
                    <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.4rem;">
                        Ringkasan Keranjang
                    </div>
                    <div id="cart-items-list" style="font-size: 0.8rem; color: var(--text-secondary); display: flex; flex-direction: column; gap: 0.25rem;"></div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 700; margin-top: 0.65rem; padding-top: 0.5rem; border-top: 1px solid var(--border-line);">
                        <span>Estimasi Total</span>
                        <span id="cart-total">$0.00</span>
                    </div>
                </div>
            </aside>

        </div>
    </main>

    <footer class="store-footer">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
            <span>ShopEZ Indonesia</span>
            <span>Layanan Pelanggan support@shopez.local</span>
        </div>
    </footer>

    <script>
        const cart = [];
        let activeCategory = 'all';

        function applyFilters() {
            const query = (document.getElementById('store-search')?.value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            let visible = 0;

            cards.forEach((card) => {
                const name = card.getAttribute('data-name') || '';
                const cat = card.getAttribute('data-category') || '';
                const matchCat = activeCategory === 'all' || cat === activeCategory;
                const matchQuery = !query || name.includes(query) || cat.includes(query);

                if (matchCat && matchQuery) {
                    card.style.display = 'flex';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            const counter = document.getElementById('product-counter');
            if (counter) {
                counter.textContent = visible + ' produk';
            }
        }

        document.getElementById('store-search')?.addEventListener('input', applyFilters);

        document.querySelectorAll('.cat-tab').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.cat-tab').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.getAttribute('data-category') || 'all';
                applyFilters();
            });
        });

        function addToCart(name, price) {
            cart.push({ name, price });
            document.getElementById('cart-count').textContent = String(cart.length);

            const summary = document.getElementById('cart-summary');
            const list = document.getElementById('cart-items-list');
            const totalEl = document.getElementById('cart-total');

            if (summary && list && totalEl) {
                summary.style.display = 'block';
                list.innerHTML = '';
                let sum = 0;
                cart.forEach((item) => {
                    sum += item.price;
                    const row = document.createElement('div');
                    row.style.display = 'flex';
                    row.style.justifyContent = 'space-between';
                    row.textContent = item.name + ' ($' + item.price.toFixed(2) + ')';
                    list.appendChild(row);
                });
                totalEl.textContent = '$' + sum.toFixed(2);
            }

            focusLogin('Masuk untuk melanjutkan checkout ' + name + '.');
        }

        function focusLogin(message) {
            const notice = document.getElementById('auth-notice');
            const input = document.getElementById('vuln_username');
            if (notice && message) {
                notice.textContent = message;
                notice.style.color = '#c2410c';
            }
            if (input) {
                input.focus();
            }
        }
    </script>
</body>
</html>
