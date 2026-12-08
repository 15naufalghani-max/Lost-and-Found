@extends('layouts.app')

@section('title', 'Ringkasan')
@section('description', 'Ringkasan statistik laporan barang hilang dan temuan SEEKLY FIK UPNVJ menggunakan agregat Eloquent.')

@push('styles')
<style>
    .sum-page {
        padding: 40px 0 64px;
    }
    .sum-header {
        margin-bottom: 28px;
    }
    .sum-eyebrow {
        display: inline-block;
        padding: 4px 12px;
        border-radius: var(--radius-pill);
        border: var(--border-default);
        background: var(--amber-200);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    .sum-title {
        font-family: var(--font-display);
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.1;
        margin: 0 0 8px;
        color: var(--ink);
    }
    .sum-subtitle {
        color: var(--text-soft);
        margin: 0;
        max-width: 66ch;
    }
    .sum-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .sum-card {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-chunky-sm);
        padding: 20px;
    }
    .sum-card--accent {
        background: var(--peach-50);
    }
    .sum-card__label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-soft);
        margin: 0 0 6px;
    }
    .sum-card__value {
        font-family: var(--font-display);
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 4px;
    }
    .sum-card__hint {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0;
    }
    .sum-subgrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .sum-mini {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-md);
        padding: 14px 16px;
    }
    .sum-mini__label {
        font-size: 12px;
        color: var(--text-muted);
        margin: 0 0 4px;
    }
    .sum-mini__num {
        font-family: var(--font-display);
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        color: var(--ink);
    }
    .sum-table-card {
        background: var(--white);
        border: var(--border-default);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-chunky-md);
        padding: 20px 24px;
    }
    .sum-table-card h2 {
        font-family: var(--font-display);
        font-size: 22px;
        margin: 0 0 14px;
    }
    .sum-table-wrap {
        overflow-x: auto;
    }
    .sum-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .sum-table th,
    .sum-table td {
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .sum-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-soft);
        border-bottom: 2px solid var(--ink);
    }
    .sum-table td.num,
    .sum-table th.num {
        text-align: right;
    }
</style>
@endpush

@section('content')
@php
    $formatRp = fn ($value) => $value === null
        ? '–'
        : 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="site-container sum-page">
    <header class="sum-header">
        <span class="sum-eyebrow">Ringkasan Data</span>
        <h1 class="sum-title">Ringkasan &amp; Statistik Barang FIK</h1>
        <p class="sum-subtitle">
            Rekap jumlah laporan barang hilang/temuan dan statistik perkiraan nilai barang menggunakan fungsi agregat Eloquent (<code>count</code>, <code>avg</code>, <code>min</code>, <code>max</code>).
        </p>
    </header>

    {{-- 4 Agregat Utama Eloquent --}}
    <section aria-label="Agregat utama Eloquent" class="sum-grid">
        <article class="sum-card sum-card--accent">
            <p class="sum-card__label">Total Laporan Barang (Count)</p>
            <p class="sum-card__value">{{ number_format($totalItems, 0, ',', '.') }}</p>
            <p class="sum-card__hint"><code>Item::count()</code></p>
        </article>

        <article class="sum-card">
            <p class="sum-card__label">Rata-rata Perkiraan Nilai (Avg)</p>
            <p class="sum-card__value">{{ $formatRp($avgEstimatedValue) }}</p>
            <p class="sum-card__hint"><code>Item::avg('estimated_value')</code></p>
        </article>

        <article class="sum-card">
            <p class="sum-card__label">Nilai Terendah (Min)</p>
            <p class="sum-card__value">{{ $formatRp($minEstimatedValue) }}</p>
            <p class="sum-card__hint"><code>Item::min('estimated_value')</code></p>
        </article>

        <article class="sum-card">
            <p class="sum-card__label">Nilai Tertinggi (Max)</p>
            <p class="sum-card__value">{{ $formatRp($maxEstimatedValue) }}</p>
            <p class="sum-card__hint"><code>Item::max('estimated_value')</code></p>
        </article>
    </section>

    {{-- Rincian Status & Aktivitas --}}
    <section aria-label="Rincian status dan aktivitas" class="sum-subgrid">
        <div class="sum-mini">
            <p class="sum-mini__label">Barang Hilang</p>
            <p class="sum-mini__num">{{ $lostCount }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Barang Temuan</p>
            <p class="sum-mini__num">{{ $foundCount }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Masih Aktif (Open)</p>
            <p class="sum-mini__num">{{ $openCount }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Sudah Selesai</p>
            <p class="sum-mini__num">{{ $resolvedCount }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Pengguna Terdaftar</p>
            <p class="sum-mini__num">{{ $totalUsers }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Total Klaim</p>
            <p class="sum-mini__num">{{ $totalClaims }}</p>
        </div>
        <div class="sum-mini">
            <p class="sum-mini__label">Total Komentar</p>
            <p class="sum-mini__num">{{ $totalComments }}</p>
        </div>
    </section>

    {{-- Tabel Agregat per Kategori --}}
    <section class="sum-table-card" aria-labelledby="judul-kategori">
        <h2 id="judul-kategori">Ringkasan per Kategori</h2>
        @if ($byCategory->isEmpty())
            <p>Belum ada data barang yang tercatat.</p>
        @else
            <div class="sum-table-wrap">
                <table class="sum-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="num">Jumlah (Count)</th>
                            <th class="num">Rata-rata Nilai (Avg)</th>
                            <th class="num">Minimum (Min)</th>
                            <th class="num">Maksimum (Max)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($byCategory as $row)
                            <tr>
                                <td>{{ $row->category }}</td>
                                <td class="num">{{ $row->total }}</td>
                                <td class="num">{{ $formatRp($row->avg_value) }}</td>
                                <td class="num">{{ $formatRp($row->min_value) }}</td>
                                <td class="num">{{ $formatRp($row->max_value) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
