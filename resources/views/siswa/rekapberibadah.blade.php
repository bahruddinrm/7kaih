@extends('layouts.siswa.app')
@section('title', 'Rekap Jurnal Beribadah')
@section('content')

<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
    /* STATISTIK CARD */
    .kaih-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 95px;
        padding: 16px;
        border: 1px solid #e9edf2;
        border-radius: 10px;
        background: #ffffff;
        transition: all .2s ease;
    }

    .kaih-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
    }

    /* ICON */
    .kaih-card-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 23px;
    }

    /* WARNA ICON */
    .card-total .kaih-card-icon {
        background: #eaf1ff;
        color: #2563eb;
    }

    .card-success .kaih-card-icon {
        background: #e8f7ef;
        color: #16a34a;
    }

    .card-danger .kaih-card-icon {
        background: #fdecec;
        color: #dc2626;
    }

    .card-warning .kaih-card-icon {
        background: #fff5df;
        color: #d97706;
    }

    /* INFORMASI */
    .kaih-card-info {
        min-width: 0;
    }

    .kaih-card-info span {
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
    }

    .kaih-card-info h3 {
        margin: 0;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.2;
        color: #263238;
    }

    .kaih-card-info h3 small {
        font-size: 11px;
        font-weight: 400;
        color: #89919b;
    }

    /* PROGRESS */
    .kaih-progress {
        width: 90px;
        height: 5px;
        margin-top: 7px;
        overflow: hidden;
        border-radius: 10px;
        background: #f1e5c9;
    }

    .kaih-progress div {
        height: 100%;
        border-radius: 10px;
        background: #d97706;
    }

    /* TABEL */
    .jurnal-table th {
        background: #f8f9fa;
        white-space: nowrap;
        vertical-align: middle;
    }

    .jurnal-table td {
        vertical-align: middle;
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .kaih-card {
            min-height: 80px;
            padding: 10px;
            gap: 9px;
            border-radius: 8px;
        }

        .kaih-card-icon {
            width: 35px;
            height: 35px;
            min-width: 35px;
            font-size: 19px;
            border-radius: 8px;
        }

        .kaih-card-info span {
            font-size: 10px;
            margin-bottom: 4px;
        }

        .kaih-card-info h3 {
            font-size: 20px;
        }

        .kaih-card-info h3 small {
            font-size: 9px;
        }

        .kaih-progress {
            width: 65px;
            height: 4px;
        }
    }
</style>

@php
    use Carbon\Carbon;

    $totalJurnal = $total ?? (isset($data) ? $data->count() : 0);
    $jumlahTepat = $tepat ?? 0;
    $jumlahTerlambat = $terlambat ?? 0;
    $nilaiPersentase = $persentase ?? 0;
@endphp

<div class="pc-container">
    <div class="pc-content">
        <div class="row">
            <div class="container-fluid">

            {{-- STATISTIK --}}
            <div class="row g-3 mb-4">
                {{-- Total Jurnal --}}
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="kaih-card card-total">
                        <div class="kaih-card-icon">
                            <i class="ti ti-calendar"></i>
                        </div>

                        <div class="kaih-card-info">
                            <span>Total Jurnal</span>
                            <h3>{{ $totalJurnal }} <small>Hari</small></h3>
                        </div>
                    </div>
                </div>

                {{-- Tepat Waktu --}}
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="kaih-card card-success">
                        <div class="kaih-card-icon">
                            <i class="ti ti-alarm"></i>
                        </div>

                        <div class="kaih-card-info">
                            <span>Tepat Waktu</span>
                            <h3>{{ $jumlahTepat }} <small>Hari</small></h3>
                        </div>
                    </div>
                </div>

                {{-- Terlambat --}}
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="kaih-card card-danger">
                        <div class="kaih-card-icon">
                            <i class="ti ti-clock"></i>
                        </div>

                        <div class="kaih-card-info">
                            <span>Terlambat</span>
                            <h3>{{ $jumlahTerlambat }} <small>Hari</small></h3>
                        </div>
                    </div>
                </div>
                {{-- Ketepatan Waktu --}}
                <div class="col-xl-3 col-md-6 col-6">
                    <div class="kaih-card card-warning">
                        <div class="kaih-card-icon">
                            <i class="ti ti-chart-donut"></i>
                        </div>
                        <div class="kaih-card-info">
                            <span>Ketepatan Waktu</span>
                            <h3>{{ $nilaiPersentase }}<small>%</small></h3>
                            <div class="kaih-progress">
                                <div style="width: {{ min(100, max(0, $nilaiPersentase)) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- FILTER BULAN DAN TAHUN --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('siswa.rekapberibadah') }}">
                        <div class="row g-2 align-items-end">
                            <div class="col-lg-4 col-md-5 col-6">
                                <label class="form-label small fw-semibold mb-1">
                                    Bulan
                                </label>
                                <select name="bulan" class="form-select form-select-sm">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            {{ request('bulan', date('n')) == $i ? 'selected' : '' }}>
                                            {{ Carbon::create()->month($i)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 col-6">
                                <label class="form-label small fw-semibold mb-1">
                                    Tahun
                                </label>
                                <select name="tahun" class="form-select form-select-sm">
                                    @for($i = date('Y'); $i >= 2025; $i--)
                                        <option value="{{ $i }}"
                                            {{ request('tahun', date('Y')) == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-3 col-12">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="ti ti-search me-1"></i>
                                    Tampilkan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- REKAP IBADAH --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0 fw-bold">
                            @if(strtolower(trim($agama ?? '')) == 'islam')
                                Rekap Ibadah (Sholat)
                            @else
                                Rekap Ibadah
                            @endif
                        </h5>
                        <small class="text-muted">
                            Riwayat jurnal kebiasaan beribadah
                        </small>
                    </div>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="{{ strtolower(trim($agama ?? '')) === 'islam' ? '#modalIbadahIslam' : '#modalIbadahNonMuslim' }}">

                        <i class="ti ti-plus me-1"></i>
                        Tambah Jurnal
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        @if(strtolower(trim($agama ?? '')) == 'islam')

                        {{-- TABEL MUSLIM --}}
                        <table class="table table-hover table-bordered align-middle mb-0 jurnal-table">
                            <thead>
                                <tr class="text-center">
                                    <th width="55">No</th>
                                    <th>Tanggal</th>
                                    <th>Subuh</th>
                                    <th>Dzuhur</th>
                                    <th>Ashar</th>
                                    <th>Maghrib</th>
                                    <th>Isya</th>
                                    <th>Sholat Sunnah</th>
                                    <th>Status Verifikasi</th>
                                    <th width="90">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($data as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="text-center text-nowrap">
                                            {{ Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->subuh ?: '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->dzuhur ?: '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->ashar ?: '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->maghrib ?: '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->isya ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $item->sholat_sunnah ?: '-' }}
                                        </td>

                                        {{-- STATUS VERIFIKASI --}}
                                        <td class="text-center text-nowrap">
                                            @if ($item->verifikasi?->status === 'diterima')
                                                <span class="badge bg-success">
                                                    <i class="ti ti-circle-check"></i>
                                                    Sudah Diverifikasi
                                                </span>
                                            @elseif ($item->verifikasi?->status === 'ditolak')
                                                <span class="badge bg-danger">
                                                    <i class="ti ti-circle-x"></i>
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    <i class="ti ti-clock"></i>
                                                    Menunggu Verifikasi
                                                </span>
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">

                                                {{-- Tombol Edit --}}
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditIbadah{{ $item->id }}"
                                                    title="Edit jurnal">

                                                    <i class="ti ti-edit"></i>
                                                </button>

                                                {{-- Tombol Hapus --}}
                                                <form
                                                    action="{{ route('siswa.beribadah.destroy', $item->id) }}"
                                                    method="POST"
                                                    class="form-hapus-jurnal d-inline"
                                                    data-jenis="ibadah">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Hapus jurnal">

                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4 text-muted">
                                            <i class="ti ti-calendar-off fs-3 d-block mb-2"></i>
                                            Belum ada jurnal ibadah.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        @if ($data->hasPages())
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                                <div class="text-muted small">
                                    Menampilkan
                                    {{ $data->firstItem() }}
                                    sampai
                                    {{ $data->lastItem() }}
                                    dari
                                    {{ $data->total() }} jurnal
                                </div>
                                <div>
                                    {{ $data->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        @endif

                        {{-- MODAL EDIT JURNAL IBADAH --}}
                            @foreach($data as $item)

                            <div class="modal fade"
                                id="modalEditIbadah{{ $item->id }}"
                                tabindex="-1"
                                aria-labelledby="modalEditIbadahLabel{{ $item->id }}"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <form
                                            action="{{ route('siswa.beribadah.update', $item->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="modalEditIbadahLabel{{ $item->id }}">

                                                    <i class="ti ti-edit me-1"></i>
                                                    Edit Jurnal Ibadah
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                {{-- Tanggal --}}
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal</label>

                                                    <input
                                                        type="date"
                                                        name="tanggal"
                                                        class="form-control"
                                                        value="{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}"
                                                        required>
                                                </div>

                                                <div class="row">

                                                    {{-- Subuh --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Subuh</label>

                                                        <input
                                                            type="time"
                                                            name="subuh"
                                                            class="form-control"
                                                            value="{{ $item->subuh ? substr($item->subuh, 0, 5) : '' }}">
                                                    </div>

                                                    {{-- Dzuhur --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Dzuhur</label>

                                                        <input
                                                            type="time"
                                                            name="dzuhur"
                                                            class="form-control"
                                                            value="{{ $item->dzuhur ? substr($item->dzuhur, 0, 5) : '' }}">
                                                    </div>

                                                    {{-- Ashar --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Ashar</label>

                                                        <input
                                                            type="time"
                                                            name="ashar"
                                                            class="form-control"
                                                            value="{{ $item->ashar ? substr($item->ashar, 0, 5) : '' }}">
                                                    </div>

                                                    {{-- Maghrib --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Maghrib</label>

                                                        <input
                                                            type="time"
                                                            name="maghrib"
                                                            class="form-control"
                                                            value="{{ $item->maghrib ? substr($item->maghrib, 0, 5) : '' }}">
                                                    </div>

                                                    {{-- Isya --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Isya</label>

                                                        <input
                                                            type="time"
                                                            name="isya"
                                                            class="form-control"
                                                            value="{{ $item->isya ? substr($item->isya, 0, 5) : '' }}">
                                                    </div>

                                                    {{-- Sholat Sunnah --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Sholat Sunnah</label>

                                                        <input
                                                            type="text"
                                                            name="sholat_sunnah"
                                                            class="form-control"
                                                            value="{{ $item->sholat_sunnah }}"
                                                            placeholder="Contoh: Dhuha, Tahajud">
                                                    </div>

                                                </div>

                                                <div class="alert alert-info mb-0">
                                                    <i class="ti ti-info-circle me-1"></i>
                                                    Anda dapat melengkapi waktu salat yang masih kosong.
                                                    Data yang sudah terisi juga dapat diperbarui.
                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ti ti-device-floppy me-1"></i>
                                                    Simpan Perubahan
                                                </button>

                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                            @endforeach


                            {{-- TABEL NON-MUSLIM --}}
                        @else
                            <table class="table table-hover table-bordered align-middle mb-0 jurnal-table">
                                <thead>
                                    <tr class="text-center">
                                        <th width="55">No</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Nama Ibadah</th>
                                        <th width="90">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data as $item)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="text-center text-nowrap">
                                                {{ Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                            </td>
                                            <td class="text-center">
                                                {{ $item->waktu_ibadah ?: '-' }}
                                            </td>
                                            <td>
                                                {{ $item->nama_ibadah ?: '-' }}
                                            </td>
                                            <td class="text-center">
                                                <form
                                                    action="{{ route('siswa.beribadah.destroy', $item->id) }}"
                                                    method="POST"
                                                    class="form-hapus-jurnal d-inline"
                                                    data-jenis="ibadah">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Hapus jurnal">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="ti ti-calendar-off fs-3 d-block mb-2"></i>
                                                Belum ada jurnal ibadah.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH JURNAL MUSLIM --}}
<div class="modal fade" id="modalIbadahIslam" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('siswa.beribadah.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Jurnal Ibadah
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                            Agama: {{ $agama ?? 'NULL' }}
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="{{ date('Y-m-d') }}"
                                max="{{ date('Y-m-d') }}"
                                required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Subuh</label>
                            <input type="time" name="subuh" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Dzuhur</label>
                            <input type="time" name="dzuhur" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ashar</label>
                            <input type="time" name="ashar" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Maghrib</label>
                            <input type="time" name="maghrib" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Isya</label>
                            <input type="time" name="isya" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sholat Sunnah</label>
                            <input
                                type="text"
                                name="sholat_sunnah"
                                class="form-control"
                                placeholder="Dhuha, Tahajud, dll">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea
                            name="catatan"
                            rows="3"
                            class="form-control"
                            placeholder="Masukkan catatan jika ada..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH JURNAL NON-MUSLIM --}}
<div class="modal fade"
     id="modalIbadahNonMuslim"
     tabindex="-1"
     aria-labelledby="modalIbadahNonMuslimLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalIbadahNonMuslimLabel">
                    Tambah Jurnal Ibadah
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>
            <form action="{{ route('siswa.beribadah.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                            Agama: {{ $agama ?? 'NULL' }}
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Ibadah</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ date('Y-m-d') }}"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Ibadah</label>
                        <input type="time"
                               name="waktu_ibadah"
                               class="form-control"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Ibadah</label>
                        <input type="text"
                               name="nama_ibadah"
                               class="form-control"
                               placeholder="Contoh: Kebaktian"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Simpan Jurnal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- TOASTIFY CSS --}}
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

{{-- TOASTIFY JS --}}
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- NOTIFIKASI SUKSES --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Toastify({
        text: @json(session('success')),
        duration: 3000,
        gravity: "top",
        position: "right",
        close: true,
        stopOnFocus: true,
        style: {
            background: "#28a745",
            borderRadius: "8px"
        }
    }).showToast();
});
</script>
@endif

{{-- NOTIFIKASI ERROR --}}
@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Toastify({
        text: @json(session('error')),
        duration: 4000,
        gravity: "top",
        position: "right",
        close: true,
        style: {
            background: "#dc3545",
            borderRadius: "8px"
        }
    }).showToast();
});
</script>
@endif

{{-- NOTIFIKASI VALIDASI --}}
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    Toastify({
        text: @json($errors->first()),
        duration: 4000,
        gravity: "top",
        position: "right",
        close: true,
        style: {
            background: "#dc3545",
            borderRadius: "8px"
        }
    }).showToast();
});
</script>
@endif

{{-- KONFIRMASI HAPUS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-hapus-jurnal').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data jurnal Beribadah yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

{{-- DEBUG MODAL DAN AGAMA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const agama = @json($agama ?? null);

    const modalMuslim = document.getElementById('modalIbadahIslam');
    const modalNonMuslim = document.getElementById('modalIbadahNonMuslim');

    console.log('Agama:', agama);
    console.log('Modal Muslim:', modalMuslim);
    console.log('Modal Non-Muslim:', modalNonMuslim);
    console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? 'Tersedia' : 'Tidak tersedia');

    if (typeof bootstrap !== 'undefined') {
        console.log('Bootstrap Modal:', typeof bootstrap.Modal);
    }

});
</script>

@endsection