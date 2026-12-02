@extends('layouts.app')

@section('title', 'Detail Tantangan: ' . $challenge->title)

@section('content')
<div style="display: flex; flex-direction: column; gap: 1.5rem;">

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border-hairline); padding-bottom: 1.25rem;">
        <div>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.35rem;">
                <a href="{{ route('admin.challenges.index') }}" style="color: var(--accent-orange); text-decoration: none;">&larr; Kembali ke Daftar Tantangan</a>
            </div>
            <h1 style="font-size: 1.55rem; font-weight: 800; color: var(--text-primary); margin: 0;">
                {{ $challenge->title }}
            </h1>
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.35rem; font-family: 'JetBrains Mono', monospace;">
                slug: {{ $challenge->slug }} &bull; {{ strtoupper($challenge->category) }} &bull; {{ strtoupper($challenge->difficulty) }} &bull; {{ $challenge->points }} PTS
            </div>
        </div>

        <div style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
            <a href="{{ route('challenges.show', $challenge->slug) }}" target="_blank" class="btn-subtle">
                Pratinjau Halaman Peserta
            </a>
            <a href="{{ route('admin.challenges.edit', $challenge->id) }}" class="btn-orange">
                Edit Tantangan
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem;">
        <div style="background: var(--surface-card); border: 1px solid var(--border-hairline); border-radius: 10px; padding: 1.35rem;">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Token Flag Jawaban</div>
            <code style="display: block; padding: 0.65rem 0.85rem; background: var(--bg-base); border: 1px solid var(--border-input); border-radius: 6px; color: #4ade80; font-size: 0.85rem; word-break: break-all;">{{ $challenge->flag }}</code>
            <div style="margin-top: 1rem; font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6;">
                {{ $challenge->description }}
            </div>
        </div>

        <div style="background: var(--surface-card); border: 1px solid var(--border-hairline); border-radius: 10px; padding: 1.35rem;">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Writeup &amp; Solusi</div>
            <div style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6; white-space: pre-line;">{{ $challenge->solution ?: 'Belum ada writeup yang diisi untuk tantangan ini.' }}</div>
        </div>
    </div>

    <div style="background: var(--surface-card); border: 1px solid var(--border-hairline); border-radius: 10px; overflow-x: auto;">
        <div style="padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-hairline); font-weight: 700; color: var(--text-primary);">
            Daftar Penyelesai ({{ $challenge->solves->count() }})
        </div>
        <table style="width: 100%; min-width: 520px; border-collapse: collapse; text-align: left; font-size: 0.85rem;">
            <thead>
                <tr style="background: var(--surface-secondary); border-bottom: 1px solid var(--border-hairline); color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">
                    <th style="padding: 0.85rem 1.25rem;">Peserta</th>
                    <th style="padding: 0.85rem 1.25rem;">Mode</th>
                    <th style="padding: 0.85rem 1.25rem; text-align: right;">Waktu Selesai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($challenge->solves as $solve)
                <tr style="border-bottom: 1px solid var(--border-hairline);">
                    <td style="padding: 0.8rem 1.25rem; color: var(--text-primary);">
                        {{ $solve->user?->name ?? 'Akun Terhapus' }}
                        @if($solve->user)
                            <span style="color: var(--text-muted); font-size: 0.75rem;">({{ '@' . $solve->user->username }})</span>
                        @endif
                    </td>
                    <td style="padding: 0.8rem 1.25rem; color: var(--text-secondary); text-transform: uppercase; font-size: 0.75rem;">
                        {{ $solve->mode }}
                    </td>
                    <td style="padding: 0.8rem 1.25rem; text-align: right; color: var(--text-secondary);">
                        {{ $solve->solved_at?->format('d M Y H:i:s') ?? '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="padding: 2rem; text-align: center; color: var(--text-muted);">
                        Belum ada peserta yang menyelesaikan tantangan ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
