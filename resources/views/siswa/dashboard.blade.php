@extends('layouts.siswa.app')
@section('title', 'Dashboard Siswa')
@section('content')

@php
    $user = auth()->user();
    $jam = (int) now()->format('H');
    $sapaan = $jam < 11
        ? 'Pagi'
        : ($jam < 15
            ? 'Siang'
            : ($jam < 18 ? 'Sore' : 'Malam'));

    $persentase = min(100, max(0, $persentaseKebiasaan ?? 0));
    $totalHariIni = $totalJurnalHariIni ?? 0;
    $daftarKebiasaan = [
        [
            'nama' => 'Bangun Pagi',
            'ikon' => 'ti-sunrise',
            'deskripsi' => 'Memulai hari lebih awal',
            'key' => 'bangun_pagi',
        ],
        [
            'nama' => 'Beribadah',
            'ikon' => 'ti-heart-handshake',
            'deskripsi' => 'Menjalankan ibadah',
            'key' => 'beribadah',
        ],
        [
            'nama' => 'Berolahraga',
            'ikon' => 'ti-run',
            'deskripsi' => 'Menjaga kebugaran tubuh',
            'key' => 'berolahraga',
        ],
        [
            'nama' => 'Makan Sehat',
            'ikon' => 'ti-salad',
            'deskripsi' => 'Mengonsumsi makanan bergizi',
            'key' => 'makan_sehat',
        ],
        [
            'nama' => 'Gemar Belajar',
            'ikon' => 'ti-book',
            'deskripsi' => 'Meluangkan waktu untuk belajar',
            'key' => 'gemar_belajar',
        ],
        [
            'nama' => 'Bermasyarakat',
            'ikon' => 'ti-users',
            'deskripsi' => 'Peduli terhadap sesama',
            'key' => 'bermasyarakat',
        ],
        [
            'nama' => 'Tidur Cepat',
            'ikon' => 'ti-moon',
            'deskripsi' => 'Menjaga waktu istirahat',
            'key' => 'tidur_cepat',
        ],
    ];

    $konfigurasiStatus = [
        'selesai' => [
            'label' => 'Sudah Diisi',
            'class' => 'bg-success',
            'ikon' => 'ti-check',
            'warna' => 'success',
        ],
        'proses' => [
            'label' => 'Dalam Proses',
            'class' => 'bg-warning text-dark',
            'ikon' => 'ti-clock',
            'warna' => 'warning',
        ],
        'belum' => [
            'label' => 'Belum Diisi',
            'class' => 'bg-secondary',
            'ikon' => 'ti-minus',
            'warna' => 'secondary',
        ],
    ];
@endphp

<div class="pc-container">
    <div class="pc-content">
        {{-- =====================================================
             HEADER DASHBOARD SISWA
        ====================================================== --}}
        <div class="row">
            <div class="col-12">
                <div class="card bg-primary-dark text-white overflow-hidden">
                    <span class="round small"></span>
                    <span class="round big"></span>

                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <small class="opacity-75">
                                    DASHBOARD SISWA
                                </small>

                                <h3 class="text-white mb-2 mt-2">
                                    Selamat {{ $sapaan }},
                                    {{ $user->nama ?? 'Siswa' }} 👋
                                </h3>

                                <p class="mb-0 opacity-75">
                                    Kelas
                                    {{ $user->siswa->kelas->nama_kelas ?? '-' }}
                                    <br>
                                    7 Kebiasaan Anak Indonesia Hebat
                                </p>
                            </div>

                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="avtar avtar-xl bg-white bg-opacity-25 ms-md-auto mb-2">
                                    <i class="ti ti-school text-white f-30"></i>
                                </div>

                                <h5 class="text-white mb-1">
                                    Hari Ini
                                </h5>

                                <p class="mb-0 opacity-75">
                                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- =====================================================
             STATISTIK DASHBOARD
        ====================================================== --}}
        <div class="row">

            
{{-- CARD 1: JURNAL HARI INI --}}
<div class="col-xl-4 col-md-6">
    <div class="card bg-secondary-dark dashnum-card text-white overflow-hidden">
        <span class="round small"></span>
        <span class="round big"></span>

        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div class="avtar avtar-lg">
                    <i class="ti ti-notebook text-white"></i>
                </div>

                <span class="badge bg-light text-dark">
                    Hari Ini
                </span>
            </div>

            <h3 class="text-white f-34 my-3">
                {{ $totalJurnalHariIni ?? 0 }}
                <span class="f-16 opacity-75">/ 7</span>
                <i class="ti ti-checklist opacity-50"></i>
            </h3>

            <p class="mb-0 opacity-75">
                Kebiasaan Sudah Diisi
            </p>

            <div class="progress mt-3"
                 style="height: 7px; background: rgba(255,255,255,.2);">

                <div class="progress-bar bg-white"
                     style="width: {{ min(100, (($totalJurnalHariIni ?? 0) / 7) * 100) }}%;">
                </div>
            </div>

            <small class="d-block mt-2 opacity-75">
                Target harian: 7 kebiasaan
            </small>
        </div>
    </div>
</div>

{{-- CARD 2: JURNAL BULANAN DAN TAHUNAN --}}
<div class="col-xl-4 col-md-6">
    <div class="card bg-primary-dark dashnum-card text-white overflow-hidden">
        <span class="round small"></span>
        <span class="round big"></span>

        <div class="card-body">

            <div class="d-flex align-items-center justify-content-between">

                <div class="avtar avtar-lg">
                    <i class="ti ti-calendar-stats text-white"></i>
                </div>

                <ul class="nav nav-pills mb-0">

                    <li class="nav-item">
                        <button
                            class="nav-link text-white active"
                            id="jurnal-bulan-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#jurnal-bulan"
                            type="button">
                            Bulan
                        </button>
                    </li>

                    <li class="nav-item">
                        <button
                            class="nav-link text-white"
                            id="jurnal-tahun-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#jurnal-tahun"
                            type="button">
                            Tahun
                        </button>
                    </li>

                </ul>
            </div>

            <div class="tab-content mt-3">

                {{-- BULANAN --}}
                <div
                    class="tab-pane fade show active"
                    id="jurnal-bulan">

                    <div class="row align-items-center">

                        <div class="col-7">
                            <h3 class="text-white f-34 my-2">
                                {{ $totalJurnalBulanIni ?? 0 }}
                                <i class="ti ti-trending-up opacity-50"></i>
                            </h3>

                            <p class="mb-0 opacity-75">
                                Jurnal Bulan Ini
                            </p>

                            <small class="opacity-50">
                                {{ now()->locale('id')->translatedFormat('F Y') }}
                            </small>
                        </div>

                        <div class="col-5 text-end">
                            <i class="ti ti-calendar-month"
                               style="font-size: 60px; opacity: .35;"></i>
                        </div>

                    </div>
                </div>


                {{-- TAHUNAN --}}
                <div
                    class="tab-pane fade"
                    id="jurnal-tahun">

                    <div class="row align-items-center">

                        <div class="col-7">
                            <h3 class="text-white f-34 my-2">
                                {{ $totalJurnalTahunIni ?? 0 }}
                                <i class="ti ti-chart-bar opacity-50"></i>
                            </h3>

                            <p class="mb-0 opacity-75">
                                Jurnal Tahun Ini
                            </p>

                            <small class="opacity-50">
                                Tahun {{ now()->year }}
                            </small>
                        </div>

                        <div class="col-5 text-end">
                            <i class="ti ti-calendar-stats"
                               style="font-size: 60px; opacity: .35;"></i>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- CARD 3: HARI AKTIF DAN PROGRES --}}
<div class="col-xl-4 col-md-12">

    {{-- HARI AKTIF --}}
    <div class="card bg-primary-dark dashnum-card dashnum-card-small text-white overflow-hidden">
        <span class="round bg-primary small"></span>
        <span class="round bg-primary big"></span>

        <div class="card-body p-3">

            <div class="d-flex align-items-center">

                <div class="avtar avtar-lg">
                    <i class="ti ti-calendar-check text-white"></i>
                </div>

                <div class="ms-3">
                    <h4 class="text-white mb-1">
                        {{ $totalHariAktif ?? 0 }}
                        <small class="f-14">hari</small>
                    </h4>

                    <p class="mb-0 opacity-75">
                        Hari Aktif Mengisi Jurnal
                    </p>
                </div>

            </div>
        </div>
    </div>


    {{-- PROGRES HARI INI --}}
    <div class="card dashnum-card dashnum-card-small overflow-hidden">
        <span class="round bg-warning small"></span>
        <span class="round bg-warning big"></span>

        <div class="card-body p-3">

            <div class="d-flex align-items-center">

                <div class="avtar avtar-lg bg-light-warning">
                    <i class="ti ti-award text-warning"></i>
                </div>

                <div class="ms-3 flex-grow-1">

                    <h4 class="mb-1">
                        {{ $persentaseKebiasaan ?? 0 }}%
                    </h4>

                    <p class="mb-2 text-muted">
                        Progres Kebiasaan Hari Ini
                    </p>

                    <div class="progress" style="height: 6px;">
                        <div
                            class="progress-bar bg-warning"
                            style="width: {{ min(100, $persentaseKebiasaan ?? 0) }}%;">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

{{-- =====================================================
    GRAFIK DAN PANEL INFORMASI
====================================================== --}}
<div class="row">
    {{-- GRAFIK PROGRES --}}
    <div class="col-xl-8 col-md-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <small class="text-muted">
                            ANALISIS KEBIASAAN
                        </small>
                        <h4 class="mb-1">
                            Progres 7 Kebiasaan
                        </h4>
                        <p class="text-muted mb-0">
                            Pantau pencapaian tujuh kebiasaan baik.
                        </p>
                    </div>
                    <div class="avtar avtar-lg bg-light-primary">
                        <i class="ti ti-chart-bar text-primary"></i>
                    </div>
                </div>
                {{-- RINGKASAN PROGRES --}}
                <div class="row g-3 mb-3">
                    <div class="col-sm-4 col-6">
                        <div class="p-3 rounded border h-100">
                            <small class="text-muted d-block mb-1">
                                Hari Ini
                            </small>
                            <h4 class="mb-0">
                                {{ $totalHariIni }}/7
                            </h4>
                            <small class="text-muted">
                                Kebiasaan terisi
                            </small>
                        </div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="p-3 rounded border h-100">
                            <small class="text-muted d-block mb-1">
                                Pencapaian
                            </small>
                            <h4 class="mb-0 text-primary">
                                {{ $persentase }}%
                            </h4>
                            <small class="text-muted">
                                Target harian
                            </small>
                        </div>
                    </div>
                    <div class="col-sm-4 col-12">
                        <div class="p-3 rounded border h-100">
                            <small class="text-muted d-block mb-1">
                                Konsistensi
                            </small>
                            <h4 class="mb-0 text-success">
                                {{ $totalHariAktif ?? 0 }} hari
                            </h4>
                            <small class="text-muted">
                                Hari mengisi jurnal
                            </small>
                        </div>
                    </div>
                </div>
                {{-- GRAFIK APEXCHARTS --}}
                <div id="habitChart" style="min-height: 320px;"></div>
            </div>
        </div>
    </div>

    {{-- PANEL INFORMASI --}}
    <div class="col-xl-4 col-md-12 mt-3 mt-xl-0">
        <div class="card h-100 overflow-hidden">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="avtar avtar-lg bg-light-success">
                        <i class="ti ti-bulb text-success"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-1">
                            Ayo Jadi Hebat!
                        </h5>
                        <small class="text-muted">
                            Mulai dari kebiasaan kecil
                        </small>
                    </div>
                </div>
                <div class="p-3 rounded bg-light mb-3">
                    <h6 class="mb-2">
                        <i class="ti ti-target text-primary me-1"></i>
                        Target Hari Ini
                    </h6>
                    <p class="text-muted mb-0">
                        Lengkapi jurnal tujuh kebiasaan untuk
                        membangun pola hidup yang sehat,
                        disiplin, dan bertanggung jawab.
                    </p>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-muted">
                        Penyelesaian Hari Ini
                    </span>
                    <strong>{{ $persentase }}%</strong>
                </div>
                <div class="progress mb-4" style="height: 8px;">
                    <div
                        class="progress-bar bg-success"
                        style="width: {{ $persentase }}%;">
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <i class="ti ti-check-circle text-success f-20 me-2"></i>
                    <div>
                        <h6 class="mb-1">
                            Konsisten Setiap Hari
                        </h6>
                        <small class="text-muted">
                            Kebiasaan baik akan lebih bermakna
                            jika dilakukan secara rutin.
                        </small>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <i class="ti ti-heart-handshake text-primary f-20 me-2"></i>
                    <div>
                        <h6 class="mb-1">
                            Mulai dari Diri Sendiri
                        </h6>
                        <small class="text-muted">
                            Catat kegiatan dengan jujur dan
                            lakukan perbaikan setiap hari.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =====================================================
        STATUS TUJUH KEBIASAAN HARI INI
====================================================== --}}
<div class="row mt-4">

    <div class="col-12">

        <div class="card">

            <div class="card-body">

                {{-- HEADER --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                    <div>
                        <small class="text-muted">
                            JURNAL HARIAN
                        </small>

                        <h4 class="mb-1">
                            7 Kebiasaan Hari Ini
                        </h4>

                        <p class="text-muted mb-0">
                            Periksa status kebiasaan yang sudah kamu lakukan.
                        </p>
                    </div>

                    <div class="mt-2 mt-md-0">

                        <span class="badge bg-light-primary text-primary p-2">

                            <i class="ti ti-calendar me-1"></i>

                            {{ now()->locale('id')->translatedFormat('d F Y') }}

                        </span>

                    </div>

                </div>


                {{-- DAFTAR KEBIASAAN --}}
                <div class="row g-3">

                    @foreach ($daftarKebiasaan as $kebiasaan)

                        @php
                            $status = $statusKebiasaan[$kebiasaan['key']] ?? 'belum';

                            $infoStatus = $konfigurasiStatus[$status]
                                ?? $konfigurasiStatus['belum'];
                        @endphp

                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6">

                            <div class="card border h-100 mb-0 habit-card">

                                <div class="card-body text-center p-3">

                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3"
                                            style="width: 65px; height: 65px;">

                                        <i class="ti {{ $kebiasaan['ikon'] }}"
                                            style="font-size: 30px;"></i>

                                    </div>


                                    <h6 class="mb-2">
                                        {{ $kebiasaan['nama'] }}
                                    </h6>


                                    <p class="text-muted small mb-3">
                                        {{ $kebiasaan['deskripsi'] }}
                                    </p>


                                    <span class="badge {{ $infoStatus['class'] }} px-3 py-2">

                                        <i class="ti {{ $infoStatus['ikon'] }} me-1"></i>

                                        {{ $infoStatus['label'] }}

                                    </span>

                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>


                {{-- KETERANGAN STATUS --}}
                <div class="d-flex flex-wrap gap-3 mt-4 small text-muted">

                    <span>
                        <i class="ti ti-circle-check text-success me-1"></i>
                        Sudah Diisi
                    </span>

                    <span>
                        <i class="ti ti-clock text-warning me-1"></i>
                        Dalam Proses
                    </span>

                    <span>
                        <i class="ti ti-circle-minus text-secondary me-1"></i>
                        Belum Diisi
                    </span>

                </div>

            </div>
        </div>
    </div>

</div>

    </div>
</div>

@endsection


{{-- =========================================================
     SCRIPT APEXCHARTS
========================================================= --}}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartElement = document.getElementById('habitChart');

    if (!chartElement || typeof ApexCharts === 'undefined') {
        return;
    }

    // Pastikan hanya satu grafik dibuat
    if (chartElement.dataset.chartInitialized === 'true') {
        return;
    }

    chartElement.dataset.chartInitialized = 'true';

    const progres = {{ Illuminate\Support\Js::from(
        $progresMingguan ?? [0, 0, 0, 0, 0, 0, 0]
    ) }};

    const options = {
        chart: {
            type: 'bar',
            height: 320,
            width: '100%',
            toolbar: {
                show: false
            },
            redrawOnParentResize: false,
            redrawOnWindowResize: true,
            animations: {
                enabled: false
            }
        },

        series: [{
            name: 'Progres Kebiasaan',
            data: progres
        }],

        xaxis: {
            categories: [
                'Bangun Pagi',
                'Beribadah',
                'Berolahraga',
                'Makan Sehat',
                'Gemar Belajar',
                'Bermasyarakat',
                'Tidur Cepat'
            ],
            labels: {
                rotate: -25,
                trim: true
            }
        },

        yaxis: {
            min: 0,
            max: 100,
            tickAmount: 5,
            title: {
                text: 'Pencapaian (%)'
            }
        },

        plotOptions: {
            bar: {
                columnWidth: '45%',
                borderRadius: 5
            }
        },

        dataLabels: {
            enabled: true,
            formatter: function(value) {
                return value + '%';
            }
        },

        tooltip: {
            y: {
                formatter: function(value) {
                    return value + '%';
                }
            }
        },

        noData: {
            text: 'Belum ada data kebiasaan'
        }
    };

    const chart = new ApexCharts(chartElement, options);

    chart.render();

});
</script>
@endpush

<script src="{{ asset('template/siswa/dist/assets/js/plugins/apexcharts.min.js') }}"></script>

@stack('scripts')