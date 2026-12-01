<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetDiag Portal, Utilitas Diagnostik Jaringan</title>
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
            max-width: 760px;
            margin: 3rem auto;
            padding: 0 1.25rem;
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
            margin: 0 0 1.5rem 0;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .form-row {
            display: flex;
            gap: 0.65rem;
            flex-wrap: wrap;
        }
        .input-field {
            flex: 1;
            min-width: 220px;
            height: 42px;
            padding: 0 0.9rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.875rem;
            color: #111827;
            background: #ffffff;
            outline: none;
        }
        .input-field:focus { border-color: #0f172a; }
        .btn-run {
            height: 42px;
            padding: 0 1.25rem;
            border: none;
            border-radius: 6px;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }
        .btn-run:hover { opacity: 0.9; }
        .terminal-out {
            margin-top: 1.5rem;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 6px;
            padding: 1.1rem 1.25rem;
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.82rem;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-word;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1 class="title">NetDiag Infrastruktur</h1>
            <p class="subtitle">
                Uji konektivitas ICMP menuju alamat IP atau nama host internal untuk memeriksa latensi jaringan.
            </p>

            <form method="POST" action="{{ route('lab.cmd_ping') }}" class="form-row">
                @csrf
                <input
                    type="text"
                    name="host"
                    value="{{ $host }}"
                    placeholder="127.0.0.1"
                    class="input-field"
                    autocomplete="off"
                >
                <button type="submit" class="btn-run">Jalankan Ping</button>
            </form>

            @if($output !== null)
            <pre class="terminal-out">{{ $output }}</pre>
            @endif
        </div>
    </div>
</body>
</html>
