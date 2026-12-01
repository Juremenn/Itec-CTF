@extends('layouts.app')

@section('title', $pageTitle . ' • ITEC CyberLab')

@push('styles')
<style>
    html {
        scroll-behavior: smooth;
    }

    .legal-shell {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-bottom: -1.5rem;
    }

    .legal-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: start;
    }

    .legal-main {
        grid-column: span 8 / span 8;
        background: var(--surface-card);
        border: 1px solid var(--border-hairline);
        border-radius: 10px;
        padding: 1.75rem 2rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        font-size: 0.9rem;
        color: var(--text-secondary);
        line-height: 1.7;
    }

    .legal-section {
        max-width: 72ch;
        scroll-margin-top: 5.5rem;
    }

    .legal-sidebar {
        grid-column: span 4 / span 4;
        position: sticky;
        top: 5.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .legal-side-card {
        background: var(--surface-card);
        border: 1px solid var(--border-hairline);
        border-radius: 10px;
        padding: 1.35rem 1.5rem;
    }

    .legal-toc-link {
        display: block;
        padding: 0.45rem 0;
        font-size: 0.85rem;
        color: var(--text-secondary);
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: color 0.15s ease;
    }

    .legal-toc-link:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .legal-toc-link:hover {
        color: var(--accent-orange);
    }

    @media (max-width: 960px) {
        .legal-main,
        .legal-sidebar {
            grid-column: span 12 / span 12;
            position: static;
        }

        .legal-main {
            padding: 1.35rem 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="legal-shell">
    <div style="border-bottom: 1px solid var(--border-hairline); padding-bottom: 1rem;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.35rem 0; letter-spacing: -0.02em;">
            {{ $pageTitle }}
        </h1>
        <p style="margin: 0 0 0.25rem 0; font-size: 0.875rem; color: var(--text-secondary);">
            {{ $subtitle }}
        </p>
        <p style="margin: 0; font-size: 0.78rem; color: var(--text-muted);">
            Terakhir diperbarui: {{ $updatedAt }}
        </p>
    </div>

    <div class="legal-grid">
        <!-- Left Column (8 cols): Main Document Content -->
        <div class="legal-main">
            @foreach($sections as $section)
            <section class="legal-section" id="{{ $section['id'] }}">
                <h2 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.45rem 0;">
                    {{ $section['heading'] }}
                </h2>
                <p style="margin: 0;">
                    {{ $section['body'] }}
                </p>
            </section>
            @endforeach
        </div>

        <!-- Right Column (4 cols): Sticky Sidebar -->
        <aside class="legal-sidebar" aria-label="Navigasi {{ $pageTitle }}">
            <div class="legal-side-card">
                <div style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 0.65rem;">
                    Daftar Isi
                </div>
                <nav aria-label="Daftar isi {{ strtolower($pageTitle) }}">
                    @foreach($sections as $section)
                    <a href="#{{ $section['id'] }}" class="legal-toc-link">{{ $section['heading'] }}</a>
                    @endforeach
                </nav>
            </div>

            <div class="legal-side-card">
                <div style="font-size: 0.925rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.45rem;">
                    Bantuan &amp; Kontak
                </div>
                <p style="margin: 0 0 0.75rem 0; font-size: 0.825rem; color: var(--text-secondary); line-height: 1.55;">
                    {{ $contactNote }}
                </p>
                <a href="{{ $relatedRoute }}" style="font-size: 0.8rem; font-weight: 600; color: var(--accent-orange); text-decoration: none;">
                    {{ $relatedLabel }} &rarr;
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection
