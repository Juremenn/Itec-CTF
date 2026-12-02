<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Profil Karyawan, Portal Internal</title>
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
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 0.75rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .title {
            margin: 0 0 0.3rem 0;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #111827;
        }
        .subtitle {
            margin: 0;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .query-pill {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.8rem;
            font-weight: 500;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.35rem 0.65rem;
            white-space: nowrap;
        }
        .profile-head {
            display: flex;
            align-items: center;
            gap: 1.15rem;
            margin-bottom: 1.25rem;
        }
        .avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #0f172a;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .username {
            margin: 0 0 0.3rem 0;
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
        }
        .role-tag {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.2rem 0.55rem;
            border-radius: 4px;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }
        .role-tag--admin {
            background: #fff7ed;
            color: #9a3412;
            border-color: #fed7aa;
        }
        .bio-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem 1.15rem;
            font-size: 0.9rem;
            color: #374151;
            margin-bottom: 1.25rem;
        }
        .bio-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
            margin-bottom: 0.35rem;
        }
        .secret-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 1.15rem 1.25rem;
        }
        .secret-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #065f46;
            margin-bottom: 0.45rem;
        }
        .secret-code {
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
        .empty-state {
            text-align: center;
            padding: 2.25rem 1rem;
            color: #4b5563;
            background: #f8fafc;
            border: 1px dashed #d1d5db;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        .empty-state code {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            color: #111827;
            background: #e5e7eb;
            padding: 0.1rem 0.4rem;
            border-radius: 4px;
        }
        .nav-hint {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            font-size: 0.8rem;
            color: #6b7280;
        }
        .nav-links {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            min-height: 36px;
            padding: 0 0.75rem;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
        }
        .nav-link:hover {
            background: #f3f4f6;
        }
        .nav-link:focus-visible {
            outline: 2px solid #0f172a;
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <main class="wrap">
        <div class="card">
            <div class="header-row">
                <div>
                    <h1 class="title">Direktori Profil Internal</h1>
                    <p class="subtitle">Layanan informasi akun pengguna berdasarkan nomor ID profil.</p>
                </div>
                <span class="query-pill">?id={{ $id }}</span>
            </div>

            @if($profile)
                <div class="profile-head">
                    <div class="avatar" aria-hidden="true">{{ strtoupper(substr($profile->username, 0, 1)) }}</div>
                    <div>
                        <h2 class="username">{{ $profile->username }}</h2>
                        <span class="role-tag {{ $profile->role === 'admin' ? 'role-tag--admin' : '' }}">
                            Peran: {{ $profile->role }}
                        </span>
                    </div>
                </div>

                <div class="bio-box">
                    <div class="bio-label">Biografi</div>
                    <div>{{ $profile->bio ?? 'Tidak ada data biografi yang terdaftar.' }}</div>
                </div>

                @if(!empty($profile->secret))
                <div class="secret-box">
                    <div class="secret-label">Catatan Rahasia Administrator</div>
                    <code class="secret-code">{{ $profile->secret }}</code>
                </div>
                @endif
            @else
                <div class="empty-state">
                    Profil pengguna dengan ID <code>{{ $id }}</code> tidak ditemukan di direktori.
                </div>
            @endif

            <div class="nav-hint">
                <span>Akses cepat direktori publik:</span>
                <div class="nav-links">
                    <a class="nav-link" href="{{ route('lab.idor', ['id' => 1]) }}">Profil #1</a>
                    <a class="nav-link" href="{{ route('lab.idor', ['id' => 2]) }}">Profil #2</a>
                    <a class="nav-link" href="{{ route('lab.idor', ['id' => 3]) }}">Profil #3</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
