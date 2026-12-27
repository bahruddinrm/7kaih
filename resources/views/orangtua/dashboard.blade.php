@extends('layouts.orangtua.app')
@section('title', 'Dashboard Orang Tua')
@section('content')

<style>
    .ortu-dashboard {
        padding: 24px;
        color: #243044;
    }

    .ortu-welcome {
        background: linear-gradient(120deg, #14532d, #16a34a);
        color: white;
        padding: 28px;
        border-radius: 18px;
        margin-bottom: 24px;
    }

    .ortu-welcome h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .ortu-card {
        background: #fff;
        border: 1px solid #e9eef2;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .ortu-stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #ecfdf5;
        color: #16a34a;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .ortu-stat-number {
        font-size: 28px;
        font-weight: 750;
        margin: 5px 0;
    }

    .ortu-stat-label {
        font-size: 13px;
        color: #84909e;
    }

    .ortu-section {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .ortu-progress {
        height: 9px;
        background: #edf1f4;
        border-radius: 20px;
        overflow: hidden;
    }

    .ortu-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #16a34a, #4ade80);
        border-radius: 20px;
    }

    .ortu-habit {
        padding: 15px 0;
        border-bottom: 1px solid #f0f2f5;
    }

    .ortu-habit:last-child {
        border-bottom: none;
    }

    .ortu-habit-icon {
        width: 40px;
        height: 40px;
        background: #f0fdf4;
        color: #16a34a;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ortu-table th {
        color: #84909e;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px;
        white-space: nowrap;
    }

    .ortu-table td {
        padding: 15px 14px;
        vertical-align: middle;
        font-size: 13px;
    }

    .status-verified {
        background: #dcfce7;
        color: #15803d;
    }

    .status-pending {
        background: #fef3c7;
        color: #a16207;
    }

    .status-other {
        background: #f1f5f9;
        color: #64748b;
    }

    .ortu-badge {
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    @media(max-width: 768px) {
        .ortu-dashboard {
            padding: 12px;
        }
    }
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="container-fluid">


        <div class="ortu-dashboard">

            {{-- HEADER --}}
            <div class="ortu-welcome">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="mb-2" style="opacity:.8">
                            DASHBOARD ORANG TUA · 7 KAIH
                        </p>

                        <h3>
                            Selamat Datang,
                            {{ $user->nama }}!
                        </h3>

                        <p class="mb-0" style="opacity:.85">
                            Pantau perkembangan dan kebiasaan baik
                            putra/putri Anda setiap hari.
                        </p>
                    </div>

                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div style="font-size:14px;opacity:.85">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </div>

                        <div class="mt-2">
                            <i class="fas fa-graduation-cap"></i>
                            Monitoring 7 Kebiasaan
                        </div>
                    </div>
                </div>
            </div>

            {{-- IDENTITAS SISWA --}}
            <div class="ortu-card mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-3">
                            <div class="ortu-stat-icon mb-0"
                                style="width:55px;height:55px;font-size:25px">
                                <i class="fas fa-user-graduate"></i>
                            </div>

                            <div>
                                <small class="text-muted">
                                    ANAK YANG DIPANTAU
                                </small>

                                <h5 class="fw-bold mb-1">
                                    {{ $siswa->user->nama ?? '-' }}
                                </h5>

                                <small class="text-muted">
                                    NISN: {{ $siswa->nisn ?? '-' }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                        <span class="badge bg-success px-3 py-2">
                            <i class="fas fa-check-circle"></i>
                            Terhubung dengan akun anak
                        </span>
                    </div>
                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">
                    <div class="ortu-card">
                        <div class="ortu-stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <div class="ortu-stat-label">
                            Total Jurnal Bulan Ini
                        </div>

                        <div class="ortu-stat-number">
                            {{ $totalJurnal }}
                        </div>

                        <small class="text-muted">Seluruh kebiasaan</small>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ortu-card">
                        <div class="ortu-stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="ortu-stat-label">
                            Terverifikasi
                        </div>

                        <div class="ortu-stat-number text-success">
                            {{ $totalTerverifikasi }}
                        </div>

                        <small class="text-muted">Sudah diperiksa guru</small>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ortu-card">
                        <div class="ortu-stat-icon"
                            style="background:#fffbeb;color:#d97706">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div class="ortu-stat-label">
                            Menunggu Verifikasi
                        </div>

                        <div class="ortu-stat-number"
                            style="color:#d97706">
                            {{ $totalPending }}
                        </div>

                        <small class="text-muted">Menunggu pemeriksaan</small>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ortu-card">
                        <div class="ortu-stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>

                        <div class="ortu-stat-label">
                            Capaian Verifikasi
                        </div>

                        <div class="ortu-stat-number text-success">
                            {{ $persentaseKeseluruhan }}%
                        </div>

                        <small class="text-muted">Dari seluruh jurnal</small>
                    </div>
                </div>

            </div>

            <div class="row g-3">

                {{-- PERKEMBANGAN 7 KEBIASAAN --}}
                <div class="col-lg-7">
                    <div class="ortu-card">

                        <h5 class="ortu-section">
                            <i class="fas fa-chart-bar text-success me-2"></i>
                            Perkembangan 7 Kebiasaan
                        </h5>

                        <p class="text-muted small">
                            Persentase jurnal yang sudah diverifikasi
                            pada bulan {{ now()->translatedFormat('F Y') }}.
                        </p>

                        @foreach($perkembangan as $item)
                            <div class="ortu-habit">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="ortu-habit-icon">
                                        <i class="fas fa-leaf"></i>
                                    </div>

                                    <div class="flex-grow-1">

                                        <div class="d-flex justify-content-between mb-2">
                                            <strong style="font-size:13px">
                                                {{ $item['nama'] }}
                                            </strong>

                                            <strong class="text-success"
                                                    style="font-size:13px">
                                                {{ $item['persentase'] }}%
                                            </strong>
                                        </div>

                                        <div class="ortu-progress">
                                            <div class="ortu-progress-bar"
                                                style="width:{{ $item['persentase'] }}%">
                                            </div>
                                        </div>

                                        <small class="text-muted">
                                            {{ $item['terverifikasi'] }}
                                            dari {{ $item['total'] }}
                                            jurnal terverifikasi
                                        </small>

                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                {{-- INFORMASI CAPAIAN --}}
                <div class="col-lg-5">
                    <div class="ortu-card">

                        <h5 class="ortu-section">
                            <i class="fas fa-award text-success me-2"></i>
                            Ringkasan Perkembangan
                        </h5>

                        <div class="text-center py-4">

                            <div style="
                                width:145px;
                                height:145px;
                                border-radius:50%;
                                border:12px solid #dcfce7;
                                border-top-color:#16a34a;
                                display:flex;
                                flex-direction:column;
                                align-items:center;
                                justify-content:center;
                                margin:auto;
                            ">
                                <h2 class="fw-bold text-success mb-0">
                                    {{ $persentaseKeseluruhan }}%
                                </h2>

                                <small class="text-muted">
                                    Terverifikasi
                                </small>
                            </div>

                            <h6 class="fw-bold mt-4">
                                Progres Jurnal Anak
                            </h6>

                            <p class="text-muted small">
                                Pantau dan berikan dukungan kepada anak
                                agar semakin konsisten menjalankan
                                tujuh kebiasaan baik.
                            </p>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">
                                Total jurnal
                            </span>
                            <strong>{{ $totalJurnal }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">
                                Sudah diperiksa
                            </span>
                            <strong class="text-success">
                                {{ $totalTerverifikasi }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">
                                Belum diperiksa
                            </span>
                            <strong class="text-warning">
                                {{ $totalPending }}
                            </strong>
                        </div>

                    </div>
                </div>

            </div>

            {{-- AKTIVITAS TERBARU --}}
            <div class="ortu-card mt-4">

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <h5 class="ortu-section mb-0">
                        <i class="fas fa-history text-success me-2"></i>
                        Aktivitas Jurnal Terbaru
                    </h5>

                </div>

                <div class="table-responsive">
                    <table class="table ortu-table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kebiasaan</th>
                                <th>Tanggal</th>
                                <th>Status Verifikasi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($aktivitasTerbaru as $index => $aktivitas)

                                @php
                                    $status = strtolower($aktivitas['status']);

                                    $badgeClass = match($status) {
                                        'diterima', 'terverifikasi', 'disetujui'
                                            => 'status-verified',
                                        'pending'
                                            => 'status-pending',
                                        'ditolak'
                                            => 'status-rejected',
                                        default
                                            => 'status-other',
                                    };

                                    $labelStatus = match($status) {
                                        'diterima', 'terverifikasi', 'disetujui'
                                            => 'Diterima',
                                        'pending'
                                            => 'Menunggu Verifikasi',
                                        'ditolak'
                                            => 'Ditolak',
                                        default
                                            => 'Belum Diverifikasi',
                                    };
                                @endphp

                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $aktivitas['nama'] }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse(
                                            $aktivitas['tanggal']
                                        )->translatedFormat('d F Y') }}
                                    </td>

                                    <td>
                                        <span class="ortu-badge {{ $badgeClass }}">
                                            {{ $labelStatus }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4"
                                        class="text-center text-muted py-5">
                                        <i class="fas fa-folder-open fa-2x mb-3 d-block"></i>
                                        Belum ada aktivitas jurnal anak.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
  </div>
</div>
@endsection
