<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pencarian Dokumen Internal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f6f7f9;
            color: #111827;
            line-height: 1.5;
        }
        .wrap {
            max-width: 720px;
            margin: 3rem auto;
            padding: 0 1.25rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 1.75rem;
        }
        .title {
            margin: 0 0 0.35rem 0;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #111827;
        }
        .subtitle {
            margin: 0 0 1.5rem 0;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .field-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.45rem;
        }
        .form-row {
            display: flex;
            gap: 0.65rem;
            flex-wrap: wrap;
        }
        .input-field {
            flex: 1;
            min-width: 220px;
            min-height: 44px;
            padding: 0 0.9rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.875rem;
            color: #111827;
            background: #ffffff;
        }
        .input-field:focus-visible {
            outline: 2px solid #0f172a;
            outline-offset: 1px;
            border-color: #0f172a;
        }
        .btn-submit {
            min-height: 44px;
            padding: 0 1.35rem;
            border: none;
            border-radius: 6px;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-submit:hover {
            background: #1e293b;
        }
        .btn-submit:focus-visible {
            outline: 2px solid #0f172a;
            outline-offset: 2px;
        }
        .flag-box {
            margin-bottom: 1.25rem;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 1.15rem 1.25rem;
        }
        .flag-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #065f46;
            margin-bottom: 0.45rem;
        }
        .flag-code {
            display: inline-block;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.95rem;
            font-weight: 600;
            color: #064e3b;
            background: #ffffff;
            border: 1px solid #6ee7b7;
            border-radius: 6px;
            padding: 0.45rem 0.75rem;
            word-break: break-all;
        }
        .result-box {
            margin-top: 1.5rem;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.15rem 1.25rem;
        }
        .result-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        .result-content {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 0.9rem 1rem;
            font-size: 0.925rem;
            color: #111827;
            word-break: break-word;
        }
        .result-empty {
            margin: 0.65rem 0 0 0;
            font-size: 0.825rem;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <main class="wrap">
        <div class="card">
            <h1 class="title">Pencarian Dokumen Internal</h1>
            <p class="subtitle">
                Masukkan kata kunci untuk mencari berkas dan catatan operasional di portal ini.
            </p>

            @if($flag)
            <div class="flag-box">
                <div class="flag-label">Eksekusi XSS Terdeteksi, Flag Ditemukan</div>
                <code class="flag-code">{{ $flag }}</code>
            </div>
            @endif

            <form method="GET" action="{{ route('lab.xss') }}">
                <label for="searchQuery" class="field-label">Kata Kunci Pencarian</label>
                <div class="form-row">
                    <input
                        id="searchQuery"
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Contoh: laporan bulanan"
                        class="input-field"
                        autocomplete="off"
                    >
                    <button type="submit" class="btn-submit">Cari Dokumen</button>
                </div>
            </form>

            @if($search !== '')
            <div class="result-box">
                <div class="result-label">Hasil Pencarian</div>
                <div class="result-content">
                    Menampilkan hasil untuk: {!! $search !!}
                </div>
                <p class="result-empty">Tidak ditemukan dokumen yang cocok di arsip saat ini.</p>
            </div>
            @endif
        </div>
    </main>
</body>
</html>
