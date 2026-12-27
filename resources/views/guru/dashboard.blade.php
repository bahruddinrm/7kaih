@extends('layouts.guru.app')
@section('title', 'Dashboard Guru')
@section('content')

<style>
    .dashboard-guru {
        padding: 20px;
    }

    .welcome-card {
        background: linear-gradient(120deg, #123c69, #2878b5);
        color: white;
        padding: 28px;
        border-radius: 18px;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .welcome-card h3 {
        font-size: 25px;
        font-weight: 700;
        color: white;
    }

    .welcome-card p {
        color: #e4efff;
        margin-bottom: 5px;
    }

    .welcome-icon {
        position: absolute;
        right: 35px;
        top: 15px;
        font-size: 85px;
        opacity: .15;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 22px;
        box-shadow: 0 4px 18px rgba(0,0,0,.05);
        height: 100%;
        border: 1px solid #edf0f5;
        transition: .3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,.09);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #243247;
    }

    .stat-card p {
        color: #8491a5;
        margin: 0;
        font-size: 13px;
    }

    .dashboard-panel {
        background: white;
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
        height: 100%;
    }

    .dashboard-panel h5 {
        font-weight: 700;
        color: #26364a;
        margin-bottom: 20px;
    }

    .habit-item {
        margin-bottom: 19px;
    }

    .habit-item:last-child {
        margin-bottom: 0;
    }

    .habit-progress {
        height: 9px;
        background: #edf1f7;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 8px;
    }

    .habit-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #2878b5, #38bdf8);
        border-radius: 20px;
    }

    .class-badge {
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.3);
        color: white;
        padding: 7px 13px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 10px;
        font-size: 13px;
    }

    .habit-number {
        font-size: 12px;
        color: #8491a5;
    }

    @media(max-width:768px) {
        .dashboard-guru {
            padding: 10px;
        }

        .welcome-card h3 {
            font-size: 20px;
        }

        .welcome-icon {
            font-size: 55px;
            right: 15px;
        }
    }
</style>
<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid">

            <div class="dashboard-guru">

                {{-- HEADER --}}
                <div class="welcome-card">

                    <i class="fas fa-chalkboard-teacher welcome-icon"></i>

                    <p>SELAMAT DATANG DI SISTEM 7 KAIH</p>

                    <h3>
                        Halo, {{ Auth::user()->nama }}!
                        {{-- Halo, {{ $user->nama }}! --}}
                    </h3>

                    <p>
                        Selamat bertugas dalam mendampingi perkembangan
                        kebiasaan baik peserta didik.
                    </p>

                    <span>
                        <i class="far fa-calendar-alt"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>

                    <br>

                    @forelse($kelas as $item)
                        <span class="class-badge">
                            <i class="fas fa-school"></i>
                            Kelas {{ $item->nama_kelas }}
                        </span>
                    @empty
                        <span class="class-badge">
                            Belum memiliki kelas wali
                        </span>
                    @endforelse

                </div>


                {{-- STATISTIK --}}
                <div class="row g-3 mb-4">

                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card">
                            <div class="stat-icon"
                                style="background:#e8f1ff;color:#2878b5;">
                                <i class="fas fa-users"></i>
                            </div>

                            <h3>{{ number_format($siswa) }}</h3>
                            <p>Total Siswa</p>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card">
                            <div class="stat-icon"
                                style="background:#fff3df;color:#e69b22;">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <h3>{{ number_format($totalJurnal) }}</h3>
                            <p>Total Jurnal Masuk</p>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card">
                            <div class="stat-icon"
                                style="background:#fff0e8;color:#ef783c;">
                                <i class="fas fa-clock"></i>
                            </div>

                            <h3>{{ number_format($menungguVerifikasi) }}</h3>
                            <p>Menunggu Verifikasi</p>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card">
                            <div class="stat-icon"
                                style="background:#e5f8ef;color:#20a46b;">
                                <i class="fas fa-check-circle"></i>
                            </div>

                            <h3>{{ number_format($sudahDiverifikasi) }}</h3>
                            <p>Sudah Diperiksa</p>
                        </div>
                    </div>

                </div>


                {{-- GRAFIK DAN AKTIVITAS --}}
                <div class="row g-3">

                    {{-- GRAFIK --}}
                    <div class="col-xl-8 col-lg-7 col-12">

                        <div class="dashboard-panel">

                            <h5>
                                <i class="fas fa-chart-bar text-primary"></i>
                                Statistik 7 Kebiasaan Siswa
                            </h5>

                            <div style="height:330px;">
                                <canvas id="chartKebiasaan"></canvas>
                            </div>

                        </div>

                    </div>


                    {{-- RINGKASAN KEBIASAAN --}}
                    <div class="col-xl-4 col-lg-5 col-12">

                        <div class="dashboard-panel">

                            <h5>
                                <i class="fas fa-chart-pie text-success"></i>
                                Ringkasan Aktivitas
                            </h5>

                            @foreach($dataKebiasaan as $habit)

                                @php
                                    $persentase = $totalJurnal > 0
                                        ? ($habit['total'] / $totalJurnal) * 100
                                        : 0;
                                @endphp

                                <div class="habit-item">

                                    <div class="d-flex justify-content-between">

                                        <strong style="font-size:13px;">
                                            {{ $habit['nama'] }}
                                        </strong>

                                        <span class="habit-number">
                                            {{ $habit['total'] }} jurnal
                                        </span>

                                    </div>

                                    <div class="habit-progress">

                                        <div class="habit-progress-bar"
                                            style="width:{{ $persentase }}%;">
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>


                {{-- TABEL RINGKASAN --}}
                <div class="dashboard-panel mt-4">

                    <h5>
                        <i class="fas fa-clipboard-list text-primary"></i>
                        Rekapitulasi Jurnal 7 KAIH
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>No</th>
                                    <th>Nama Kebiasaan</th>
                                    <th>Total Jurnal</th>
                                    <th>Menunggu</th>
                                    <th>Sudah Diperiksa</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($dataKebiasaan as $index => $habit)

                                    <tr>

                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <strong>{{ $habit['nama'] }}</strong>
                                        </td>

                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $habit['total'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                {{ $habit['pending'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                {{ $habit['diverifikasi'] }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada data jurnal.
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


{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('chartKebiasaan');

    if (!canvas) return;

    const labels = @json(collect($dataKebiasaan)->pluck('nama'));

    const values = @json(collect($dataKebiasaan)->pluck('total'));

    new Chart(canvas, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{
                label: 'Jumlah Jurnal',

                data: values,

                backgroundColor: [
                    '#2878b5',
                    '#20a46b',
                    '#e69b22',
                    '#8b5cf6',
                    '#ec4899',
                    '#06b6d4',
                    '#64748b'
                ],

                borderRadius: 8,

                borderSkipped: false
            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {

                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }

            }

        }

    });

});
</script>

@endsection