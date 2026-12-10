@extends('tablar::page')

@section('content')
@php
    // Format rupiah, angka negatif tampil sebagai -Rp 6.200.000
    $rp = fn ($n) => ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
    $tone = fn ($n) => $n < 0 ? 'text-danger' : 'text-success';
    $isSuperAdmin = $user->hasRole('Super-Admin');
    $namaSapaan = trim(($isSuperAdmin ? '' : $user->readable_title . ' ') . ($user->fullname ?: 'Member'));
@endphp

<style>
    .dash-stat {
        display: block;
        height: 100%;
        padding: 1rem 1.25rem;
        border: 1px solid var(--tblr-border-color);
        border-radius: .75rem;
        background: var(--tblr-bg-surface);
        color: inherit;
        text-decoration: none;
    }
    a.dash-stat:hover { border-color: var(--tblr-primary); color: inherit; }
    .dash-stat-label { font-size: .8125rem; color: var(--tblr-secondary); }
    .dash-stat-value { margin-top: .25rem; font-size: 1.375rem; font-weight: 700; line-height: 1.2; }

    .dash-total {
        height: 100%;
        padding: 1.25rem 1.5rem;
        border-radius: .75rem;
        background: var(--tblr-primary-lt);
    }
    .dash-total-value { margin-top: .25rem; font-size: 1.875rem; font-weight: 700; line-height: 1.2; }

    .dash-account {
        display: flex;
        align-items: center;
        gap: .875rem;
        height: 100%;
        padding: .875rem 1rem;
        border: 1px solid var(--tblr-border-color);
        border-radius: .75rem;
    }
    .dash-account-icon {
        flex: none;
        display: grid;
        place-items: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: .625rem;
        background: var(--tblr-bg-surface-secondary);
        font-size: 1.25rem;
    }
    .dash-account-name { font-size: .875rem; color: var(--tblr-secondary); overflow-wrap: anywhere; }
    .dash-account-balance { font-weight: 600; white-space: nowrap; }

    .footer.footer-transparent {
        display: flex;
        margin-left: 0;
        flex-direction: column;
        padding: 20px 20px 20px 16px;
        transition: all .3s ease;
    }
    .sidebar-collapsed .footer.footer-transparent {
        padding-left: 20px;
        padding-right: 18px;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .member-greeting {
        text-align: center;
        margin: 2rem 0 1.75rem;
    }
    .member-greeting h2 {
        margin: 0 0 .25rem;
        font-size: clamp(1.25rem, 1.1rem + .8vw, 1.625rem);
        line-height: 1.3;
        overflow-wrap: anywhere;
    }
    .member-greeting .member-greeting-sub {
        font-size: .9375rem;
        color: var(--tblr-secondary);
    }

    /* Layar kecil: header melayang lebih tinggi, jadi judul diturunkan */
    @media (max-width: 991.98px) {
        .member-greeting {
            margin-top: calc(4.5rem + env(safe-area-inset-top, 0px));
        }
    }
</style>

<div class="page-body">
    <div class="container-xl pt-4">

        <div class="member-greeting">
            <h2>Assalamualaikum, {{ $namaSapaan }}</h2>
            <div class="member-greeting-sub">Selamat Datang di Sistem Ruang Kembali</div>
        </div>

        <div class="row g-4">

        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header"><h5 class="mb-0">🎟 Event</h5></div>
                <div class="card-body p-4">

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4 col-xl">
                            <a href="{{ route('events.index') }}" class="dash-stat">
                                <div class="dash-stat-label">Total Event</div>
                                <div class="dash-stat-value text-primary">{{ $totalEvent }}</div>
                            </a>
                        </div>
                        <div class="col-6 col-md-4 col-xl">
                            <div class="dash-stat">
                                <div class="dash-stat-label">Event Mendatang</div>
                                <div class="dash-stat-value text-info">{{ $upcomingEvent }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl">
                            <div class="dash-stat">
                                <div class="dash-stat-label">Total Peserta</div>
                                <div class="dash-stat-value text-success">{{ $totalRegistration }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6 col-xl">
                            <div class="dash-stat">
                                <div class="dash-stat-label">Menunggu Pembayaran</div>
                                <div class="dash-stat-value text-warning">{{ $totalPending }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-xl">
                            <a href="{{ route('transactions.index') }}" class="dash-stat">
                                <div class="dash-stat-label">Menunggu Konfirmasi</div>
                                <div class="dash-stat-value text-primary">{{ $totalConfirming }}</div>
                            </a>
                        </div>
                        <div class="col-12 col-md-6 col-xl">
                            <div class="dash-stat">
                                <div class="dash-stat-label">Sudah Check-in</div>
                                <div class="dash-stat-value">{{ $totalCheckedIn }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr>
                                    <th>Nama Event</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th class="text-end">Peserta / Kuota</th>
                                    <th class="text-end">Menunggu Bayar</th>
                                    <th class="text-end">Menunggu Konfirmasi</th>
                                    <th class="text-end">Check-in</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $event)
                                    <tr>
                                        <td>
                                            <a href="{{ route('events.manage', $event->slug) }}" class="text-reset fw-medium">
                                                {{ $event->name }}
                                            </a>
                                        </td>
                                        <td>{{ $event->start_at->translatedFormat('d M Y') }}</td>
                                        <td>{{ $event->status_label }}</td>
                                        <td class="text-end fw-bold">
                                            {{ $event->registrations_count }}{{ $event->quota ? ' / '.$event->quota : '' }}
                                        </td>
                                        <td class="text-end text-warning">{{ $event->pending_count }}</td>
                                        <td class="text-end text-primary">{{ $event->confirming_count }}</td>
                                        <td class="text-end">{{ $event->checked_in_count }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-secondary">Belum ada event.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
            @can('lihat data analitik')
                @include('dashboard.partials.traffic-analytics')
            @endcan
            @can('lihat akun-akuntansi')
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">💰 Finance</h5>
                        <span class="text-secondary">
                            {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                        </span>
                    </div>

                    <div class="card-body p-4">

                        {{-- Ringkasan: total kas & bank + angka bulan ini --}}
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <div class="dash-total">
                                    <div class="text-secondary">Total Kas &amp; Bank</div>
                                    <div class="dash-total-value {{ $totalCashBank < 0 ? 'text-danger' : 'text-primary' }}">
                                        {{ $rp($totalCashBank) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-8">
                                <div class="row g-3 h-100">
                                    <div class="col-sm-4">
                                        <a href="{{ route('journals.general') }}" class="dash-stat">
                                            <div class="dash-stat-label">📈 Pendapatan</div>
                                            <div class="dash-stat-value {{ $tone($monthlyRevenue) }}">
                                                {{ $rp($monthlyRevenue) }}
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="dash-stat">
                                            <div class="dash-stat-label">📥 Kas Masuk</div>
                                            <div class="dash-stat-value text-success">
                                                {{ $rp($cashInThisMonth) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="dash-stat">
                                            <div class="dash-stat-label">📤 Kas Keluar</div>
                                            <div class="dash-stat-value text-danger">
                                                {{ $rp($cashOutThisMonth) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Saldo per akun --}}
                        <h6 class="mt-4 mb-3">Saldo per akun</h6>

                        <div class="row g-3">
                            @forelse($cashAccounts as $account)
                                <div class="col-sm-6 col-xl-4">
                                    <div class="dash-account">
                                        <div class="dash-account-icon">
                                            {{ str_contains(strtolower($account['account_name']), 'bank') ? '🏦' : '💵' }}
                                        </div>
                                        <div class="flex-fill">
                                            <div class="dash-account-name">{{ $account['account_name'] }}</div>
                                            <div class="dash-account-balance {{ $account['balance'] < 0 ? 'text-danger' : '' }}">
                                                {{ $rp($account['balance']) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-secondary">Belum ada akun kas atau bank.</div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
            @endcan

        </div>
    </div>
</div>
@endsection