@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <div class="row">


        <div class="container-fluid">

            {{-- HEADER --}}
            <div class="card border-0 shadow-sm mb-4"
                 style="background: linear-gradient(120deg, #2563eb, #1e40af); color:white; border-radius:15px;">

                <div class="card-body p-4">
                    <h5 class="mb-2">
                        Selamat Datang, {{ Auth::user()->nama }}
                    </h5>

                    <h3 class="fw-bold mb-1">
                        Dashboard Administrator
                    </h3>

                    <p class="mb-0">
                        Sistem Jurnal 7 Kebiasaan Anak Indonesia Hebat
                    </p>

                    <small>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </small>
                </div>
            </div>

            {{-- STATISTIK PENGGUNA --}}
            <div class="row">

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Siswa</p>
                                    <h3 class="fw-bold">
                                        {{ number_format($totalSiswa) }}
                                    </h3>
                                </div>
                                <i class="ti ti-users fs-1 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Guru</p>
                                    <h3 class="fw-bold">
                                        {{ number_format($totalGuru) }}
                                    </h3>
                                </div>
                                <i class="ti ti-user-check fs-1 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Orang Tua</p>
                                    <h3 class="fw-bold">
                                        {{ number_format($totalOrangTua) }}
                                    </h3>
                                </div>
                                <i class="ti ti-users-group fs-1 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Kelas</p>
                                    <h3 class="fw-bold">
                                        {{ number_format($totalKelas) }}
                                    </h3>
                                </div>
                                <i class="ti ti-school fs-1 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- STATISTIK JURNAL --}}
            <div class="row">

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Seluruh Jurnal</p>
                            <h3 class="fw-bold text-primary">
                                {{ number_format($totalJurnal) }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-1">Terverifikasi</p>
                            <h3 class="fw-bold text-success">
                                {{ number_format($totalTerverifikasi) }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-1">Menunggu Verifikasi</p>
                            <h3 class="fw-bold text-warning">
                                {{ number_format($totalPending) }}
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-1">Ditolak</p>
                            <h3 class="fw-bold text-danger">
                                {{ number_format($totalDitolak) }}
                            </h3>
                        </div>
                    </div>
                </div>

            </div>

            {{-- PERKEMBANGAN 7 KEBIASAAN --}}
            <div class="card border-0 shadow-sm mt-3">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        Rekapitulasi 7 Kebiasaan
                    </h5>
                    <small class="text-muted">
                        Data jurnal dan status verifikasi setiap kebiasaan
                    </small>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kebiasaan</th>
                                    <th>Total Jurnal</th>
                                    <th>Terverifikasi</th>
                                    <th>Pending</th>
                                    <th>Ditolak</th>
                                    <th style="min-width:150px;">Persentase</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($perkembangan as $index => $item)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $item['nama'] }}
                                        </td>

                                        <td>
                                            {{ number_format($item['total']) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                {{ $item['terverifikasi'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                {{ $item['pending'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-danger">
                                                {{ $item['ditolak'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1"
                                                     style="height:8px;">
                                                    <div class="progress-bar bg-success"
                                                         role="progressbar"
                                                         style="width: {{ $item['persentase'] }}%">
                                                    </div>
                                                </div>

                                                <small class="fw-bold">
                                                    {{ $item['persentase'] }}%
                                                </small>
                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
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

@endsection
