<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Mitra API, Verifikasi Sesi JWT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f6f7f9;
            color: #111827;
            line-height: 1.5;
        }
        .wrap {
            max-width: 820px;
            margin: 3rem auto;
            padding: 0 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.75rem;
        }
        .title {
            margin: 0 0 0.35rem 0;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .subtitle {
            margin: 0 0 1.25rem 0;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }
        .textarea {
            width: 100%;
            min-height: 92px;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.8rem;
            color: #111827;
            resize: vertical;
            outline: none;
        }
        .textarea:focus { border-color: #0f172a; }
        .actions {
            display: flex;
            gap: 0.65rem;
            margin-top: 0.85rem;
            flex-wrap: wrap;
        }
        .btn-primary {
            height: 40px;
            padding: 0 1.15rem;
            border: none;
            border-radius: 6px;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-secondary {
            height: 40px;
            padding: 0 1rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            color: #111827;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1rem;
        }
        pre.json-box {
            margin: 0;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.85rem;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.78rem;
            overflow-x: auto;
        }
        .alert-err {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 6px;
            padding: 0.8rem 1rem;
            font-size: 0.84rem;
        }
        .flag-card {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 1.25rem 1.5rem;
        }
        .flag-val {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 1.05rem;
            font-weight: 700;
            color: #047857;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1 class="title">Portal Mitra API</h1>
            <p class="subtitle">
                Sesi saat ini berjalan dengan peran <strong>{{ $role }}</strong>. Hanya peran <strong>admin</strong> yang dapat membaca kunci otorisasi internal.
            </p>

            @if($error)
            <div class="alert-err" style="margin-bottom: 1rem;">{{ $error }}</div>
            @endif

            @if($flag)
            <div class="flag-card" style="margin-bottom: 1.25rem;">
                <div style="font-size: 0.875rem; font-weight: 700; color: #065f46; margin-bottom: 0.35rem;">
                    Hak akses admin terverifikasi
                </div>
                <code class="flag-val">{{ $flag }}</code>
            </div>
            @endif

            <form method="POST" action="{{ route('lab.jwt_portal') }}">
                @csrf
                <label for="token" class="label">Bearer / Session JWT</label>
                <textarea id="token" name="token" class="textarea">{{ $token }}</textarea>
                <div class="actions">
                    <button type="submit" class="btn-primary">Verifikasi Token</button>
                    <a href="{{ route('lab.jwt_portal') }}" class="btn-secondary">Reset Token Tamu</a>
                </div>
            </form>
        </div>

        @if($decodedHeader || $decodedPayload)
        <div class="card">
            <div class="grid-2">
                <div>
                    <div class="label">Header Terdekode</div>
                    <pre class="json-box">{{ json_encode($decodedHeader, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
                <div>
                    <div class="label">Payload Terdekode</div>
                    <pre class="json-box">{{ json_encode($decodedPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>
        @endif
    </div>
</body>
</html>
