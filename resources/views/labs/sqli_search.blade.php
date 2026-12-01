<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEZ, Katalog Produk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f6f7f9;
            color: #111827;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }
        .store-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 20;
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
            gap: 0.6rem;
            text-decoration: none;
            color: #111827;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            flex-shrink: 0;
        }
        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 7px;
            background: #0f172a;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search-form {
            display: flex;
            gap: 0.5rem;
            flex: 1;
            max-width: 540px;
        }
        .search-input {
            flex: 1;
            height: 40px;
            padding: 0 0.9rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #f9fafb;
            color: #111827;
            font-size: 0.875rem;
            font-family: inherit;
            outline: none;
        }
        .search-input:focus {
            border-color: #0f172a;
            background: #ffffff;
        }
        .btn-search {
            height: 40px;
            padding: 0 1.1rem;
            border: none;
            border-radius: 6px;
            background: #ea580c;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-search:hover { background: #c2410c; }
        .main-content {
            flex: 1;
            padding: 2rem 0 3.5rem 0;
        }
        .page-head {
            margin-bottom: 1.5rem;
        }
        .page-title {
            margin: 0 0 0.3rem 0;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .page-sub {
            margin: 0;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .db-error {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-left: 3px solid #dc2626;
            border-radius: 6px;
            padding: 0.9rem 1.1rem;
            margin-bottom: 1.25rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.8rem;
            color: #991b1b;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .table-wrap {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.875rem;
        }
        th {
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.8rem 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
        }
        td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            vertical-align: top;
        }
        tr:last-child td { border-bottom: none; }
        .prod-name {
            font-weight: 600;
            color: #111827;
        }
        .prod-price {
            font-weight: 700;
            color: #111827;
            white-space: nowrap;
        }
        .store-footer {
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 1.5rem 0;
            font-size: 0.8125rem;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <header class="store-header">
        <div class="container header-inner">
            <a href="{{ route('lab.sqli_search') }}" class="brand">
                <span class="brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
                <span>ShopEZ</span>
            </a>

            <form method="GET" action="{{ route('lab.sqli_search') }}" class="search-form">
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari nama perangkat atau komponen..."
                    class="search-input"
                    autocomplete="off"
                >
                <button type="submit" class="btn-search">Cari</button>
            </form>
        </div>
    </header>

    <main class="container main-content">
        <div class="page-head">
            <h1 class="page-title">Katalog Gudang ShopEZ</h1>
            <p class="page-sub">
                @if($q !== '')
                    Menampilkan hasil pencarian untuk "{{ $q }}"
                @else
                    Daftar produk perangkat keras dan aksesoris yang tersedia di gudang.
                @endif
            </p>
        </div>

        @if($error)
        <div class="db-error">mysqli_sql_exception: {{ $error }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Spesifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $row)
                    @php
                        $rId = is_object($row) ? $row->id : $row['id'];
                        $rName = is_object($row) ? $row->name : $row['name'];
                        $rCat = is_object($row) ? $row->category : $row['category'];
                        $rPrice = is_object($row) ? $row->price : $row['price'];
                        $rDesc = is_object($row) ? $row->description : $row['description'];
                    @endphp
                    <tr>
                        <td>{{ $rId }}</td>
                        <td class="prod-name">{{ $rName }}</td>
                        <td>{{ $rCat }}</td>
                        <td class="prod-price">{{ is_numeric($rPrice) ? '$' . number_format((float) $rPrice, 2) : $rPrice }}</td>
                        <td>{{ $rDesc }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 2.25rem; text-align: center; color: #6b7280;">
                            Produk yang Anda cari tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <footer class="store-footer">
        <div class="container" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
            <span>ShopEZ Indonesia</span>
            <span>Layanan Pelanggan support@shopez.local</span>
        </div>
    </footer>

</body>
</html>
