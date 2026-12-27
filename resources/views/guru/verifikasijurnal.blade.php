@extends('layouts.guru.app')
@section('title', 'Verifikasi Jurnal Siswa')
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
    box-shadow: 0 4px 12px rgba(0,0,0,.06);
}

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

/* PANEL */
.verifikasi-panel {
    background: #fff;
    border: 1px solid #e9edf2;
    border-radius: 12px;
    overflow: hidden;
}

.verifikasi-header {
    padding: 18px 20px;
    border-bottom: 1px solid #edf0f4;
}

.verifikasi-header h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #263238;
}

.verifikasi-header p {
    margin: 5px 0 0;
    font-size: 12px;
    color: #89919b;
}

/* FILTER */
.filter-verifikasi {
    padding: 15px 20px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}

.filter-verifikasi .form-control,
.filter-verifikasi .form-select {
    min-height: 39px;
    border-radius: 8px;
    font-size: 12px;
}

/* TABLE */
.table-verifikasi {
    margin: 0;
    vertical-align: middle;
}

.table-verifikasi thead th {
    padding: 13px 15px;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid #edf0f4;
}

.table-verifikasi tbody td {
    padding: 14px 15px;
    font-size: 12px;
    color: #475569;
    border-bottom: 1px solid #f1f3f5;
}

.table-verifikasi tbody tr:hover {
    background: #fafcff;
}

.nama-siswa {
    font-weight: 700;
    color: #263b80;
    font-size: 12px;
}

.kelas-siswa {
    display: block;
    margin-top: 3px;
    font-size: 10px;
    color: #94a3b8;
}

/* BADGE STATUS */
.status-verifikasi {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-pending {
    color: #b7791f;
    background: #fff5df;
}

.status-diterima {
    color: #15803d;
    background: #dcfce7;
}

.status-ditolak {
    color: #dc2626;
    background: #fee2e2;
}

/* BUTTON */
.btn-aksi {
    width: 29px;
    height: 29px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    cursor: pointer;
}

.btn-detail {
    background: #eaf1ff;
    color: #2563eb;
}

.btn-terima {
    background: #e8f7ef;
    color: #16a34a;
}

.btn-tolak {
    background: #fdecec;
    color: #dc2626;
}

.empty-verifikasi {
    padding: 45px 15px !important;
    text-align: center;
    color: #94a3b8 !important;
}

.empty-verifikasi i {
    font-size: 35px;
    display: block;
    margin-bottom: 10px;
}

/* RESPONSIVE */
@media(max-width:576px) {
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
    }

    .kaih-card-info span {
        font-size: 10px;
    }

    .kaih-card-info h3 {
        font-size: 20px;
    }

    .verifikasi-header {
        padding: 14px;
    }

    .filter-verifikasi {
        padding: 12px;
    }
}
</style>

@php
    $data = $data ?? collect();

    $total = $total ?? $data->count();

    $menunggu = $menunggu ?? $data->filter(function ($item) {
        return ($item->verifikasi->status ?? 'pending') === 'pending';
    })->count();

    $diterima = $diterima ?? $data->filter(function ($item) {
        return ($item->verifikasi->status ?? 'pending') === 'diterima';
    })->count();

    $ditolak = $ditolak ?? $data->filter(function ($item) {
        return ($item->verifikasi->status ?? 'pending') === 'ditolak';
    })->count();
@endphp

<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid">

            {{-- JUDUL --}}
            <div class="page-header mb-4">
                <div>
                    <h4 class="mb-1 fw-bold">Verifikasi Jurnal Siswa</h4>
                    <p class="text-muted mb-0" style="font-size:12px">
                        Kelola dan verifikasi jurnal 7 Kebiasaan Anak Indonesia Hebat.
                    </p>
                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="row g-3 mb-4">

                <div class="col-6 col-md-3">
                    <div class="kaih-card card-total">
                        <div class="kaih-card-icon">
                            <i class="ti ti-notebook"></i>
                        </div>
                        <div class="kaih-card-info">
                            <span>Total Jurnal</span>
                            <h3>{{ $total }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="kaih-card card-warning">
                        <div class="kaih-card-icon">
                            <i class="ti ti-clock-hour-4"></i>
                        </div>
                        <div class="kaih-card-info">
                            <span>Menunggu</span>
                            <h3>{{ $menunggu }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="kaih-card card-success">
                        <div class="kaih-card-icon">
                            <i class="ti ti-circle-check"></i>
                        </div>
                        <div class="kaih-card-info">
                            <span>Diterima</span>
                            <h3>{{ $diterima }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="kaih-card card-danger">
                        <div class="kaih-card-icon">
                            <i class="ti ti-circle-x"></i>
                        </div>
                        <div class="kaih-card-info">
                            <span>Ditolak</span>
                            <h3>{{ $ditolak }}</h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="alert alert-primary d-flex align-items-center mb-4">
                <i class="ti ti-school me-2 fs-4"></i>

                <div>
                    <strong>Kelas yang Diampu</strong>

                    <div class="small mt-1">
                        @forelse($kelas as $itemKelas)
                            <span class="badge bg-primary me-1">
                                {{ $itemKelas->nama_kelas }}
                            </span>
                        @empty
                            <span class="text-muted">
                                Belum ada kelas yang diampu.
                            </span>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- TABEL VERIFIKASI --}}
            <div class="verifikasi-panel">

                <div class="verifikasi-header">
                    <h5>
                        <i class="ti ti-clipboard-check me-1"></i>
                        Daftar Jurnal Siswa
                    </h5>
                    <p>
                        Periksa aktivitas jurnal siswa sebelum memberikan verifikasi.
                    </p>
                </div>

                {{-- FILTER --}}
                <div class="filter-verifikasi">

                    <div style="flex:2;min-width:180px">
                        <input type="text"
                               id="cariJurnal"
                               class="form-control"
                               placeholder="Cari nama siswa...">
                    </div>

                    <div style="flex:1;min-width:140px">
                        <select id="filterStatus" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div style="flex:1;min-width:140px">
                        <select id="filterJenis" class="form-select">
                            <option value="">Semua Jurnal</option>
                            <option value="bangun_pagi">Bangun Pagi</option>
                            <option value="beribadah">Beribadah</option>
                            <option value="berolahraga">Berolahraga</option>
                            <option value="makan_sehat">Makan Sehat dan Bergizi</option>
                            <option value="kebiasaan_belajar">Kebiasaan Belajar</option>
                            <option value="bermasyarakat">Bermasyarakat</option>
                            <option value="tidur_lebih_awal">Tidur Lebih Awal</option>
                        </select>
                    </div>

                </div>

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table class="table table-verifikasi" id="tabelVerifikasi">

                        <thead>
                            <tr>
                                <th width="45">No</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Jurnal</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="bodyVerifikasi">

                            @forelse($data as $item)

                                @php
                                    $jurnal = $item->jurnal;
                                    $status = $item->status;
                                    $nama = $jurnal->user->nama ?? '-';
                                    $kelasSiswa = $jurnal->user->siswa->kelas->nama_kelas ?? '-';
                                    $jenis = class_basename($item->jurnal_type);
                                    $tanggal = $jurnal->tanggal
                                        ? \Carbon\Carbon::parse($jurnal->tanggal)->format('d-m-Y')
                                        : '-';
                                    $deskripsi = $jurnal->deskripsi
                                        ?? $jurnal->catatan
                                        ?? '-';
                                    $catatanVerifikasi = $item->catatan ?? '';
                                @endphp

                                <tr class="baris-jurnal"
                                    data-nama="{{ strtolower($nama) }}"
                                    data-status="{{ $status }}"
                                    data-jenis="{{ strtolower($jenis) }}">

                                    <td>{{ $loop->iteration }}</td>

                                    @php
                                        $nama = $item->jurnal->user->nama ?? '-';
                                        $kelas = $item->jurnal->user->siswa->kelas->nama_kelas ?? '-';
                                    @endphp

                                    <td>
                                        <span class="nama-siswa">
                                            {{ $nama }}
                                        </span>

                                        <span class="kelas-siswa">
                                            {{ $kelas }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ ucwords(str_replace('_', ' ', $jenis)) }}
                                    </td>

                                    <td>{{ $tanggal }}</td>

                                    <td>
                                        @if($status === 'diterima')
                                            <span class="status-verifikasi status-diterima">
                                                <i class="ti ti-check"></i> Diterima
                                            </span>
                                        @elseif($status === 'ditolak')
                                            <span class="status-verifikasi status-ditolak">
                                                <i class="ti ti-x"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="status-verifikasi status-pending">
                                                <i class="ti ti-clock"></i> Menunggu
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">

                                            {{-- DETAIL --}}
                                            <button type="button"
                                                    class="btn-aksi btn-detail"
                                                    title="Detail"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#detailJurnal{{ $item->id }}">
                                                <i class="ti ti-eye"></i>
                                            </button>

                                            {{-- TERIMA --}}
                                            @if($status === 'pending')
                                                <form action="{{ route('guru.verifikasi.update', $item->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="diterima">

                                                    <button type="submit"
                                                            class="btn-aksi btn-terima"
                                                            title="Terima">
                                                        <i class="ti ti-check"></i>
                                                    </button>
                                                </form>

                                                {{-- TOLAK --}}
                                                <button type="button"
                                                        class="btn-aksi btn-tolak"
                                                        title="Tolak"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#tolakJurnal{{ $item->id }}">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL DETAIL JURNAL --}}
                                @php
                                    $jurnal = $item->jurnal;
                                    $siswa = $jurnal?->user;
                                    $nama = $siswa?->nama ?? 'Nama tidak tersedia';
                                    $kelasSiswa = $siswa?->siswa?->kelas?->nama_kelas ?? '-';
                                    $tanggal = $jurnal?->tanggal
                                        ? $jurnal->tanggal->format('d-m-Y')
                                        : '-';
                                @endphp

                                <div class="modal fade"
                                    id="detailJurnal{{ $item->id }}"
                                    tabindex="-1"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content border-0 shadow rounded-4">

                                            {{-- HEADER --}}
                                            <div class="modal-header border-0 pb-2">
                                                <div>
                                                    <h5 class="fw-bold mb-1">Detail Jurnal Siswa</h5>
                                                    <small class="text-muted">
                                                        Informasi aktivitas dan hasil jurnal siswa
                                                    </small>
                                                </div>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body px-4">

                                                @if($jurnal)

                                                    {{-- IDENTITAS SISWA --}}
                                                    <div class="p-3 rounded-3 bg-light mb-4">
                                                        <div class="d-flex align-items-center gap-3">

                                                            <div class="rounded-circle bg-primary text-white
                                                                        d-flex align-items-center justify-content-center"
                                                                style="width:52px;height:52px;min-width:52px;">
                                                                <i class="ti ti-user fs-3"></i>
                                                            </div>

                                                            <div>
                                                                <h6 class="fw-bold mb-1">
                                                                    {{ $nama }}
                                                                </h6>

                                                                <div class="text-muted small">
                                                                    Kelas {{ $kelasSiswa }}
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    {{-- INFORMASI UMUM --}}
                                                    <div class="row g-3 mb-4">

                                                        <div class="col-md-6">
                                                            <div class="border rounded-3 p-3 h-100">
                                                                <small class="text-muted d-block mb-1">
                                                                    JENIS KEGIATAN
                                                                </small>

                                                                <div class="fw-bold text-primary">
                                                                    {{ ucwords(str_replace('_', ' ', $item->jurnal_type)) }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="border rounded-3 p-3 h-100">
                                                                <small class="text-muted d-block mb-1">
                                                                    TANGGAL KEGIATAN
                                                                </small>

                                                                <div class="fw-bold">
                                                                    {{ $tanggal }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    {{-- RINCIAN AKTIVITAS --}}
                                                    <div class="mb-3">

                                                        <h6 class="fw-bold mb-3">
                                                            <i class="ti ti-clipboard-list me-2 text-primary"></i>
                                                            Rincian Aktivitas
                                                        </h6>

                                                        <div class="border rounded-3 p-3">

                                                            @switch($item->jurnal_type)

                                                                {{-- BANGUN PAGI --}}
                                                                @case('bangun_pagi')

                                                                    <div class="row">
                                                                        <div class="col-6 text-muted">
                                                                            Jam Bangun
                                                                        </div>
                                                                        <div class="col-6 fw-semibold">
                                                                            {{ $jurnal->jam_bangun ?? '-' }}
                                                                        </div>
                                                                    </div>

                                                                    @break

                                                                {{-- BERIBADAH --}}
                                                                @case('beribadah')

                                                                    @if($jurnal->nama_ibadah || $jurnal->waktu_ibadah)

                                                                        <div class="mb-3">
                                                                            <div class="text-muted small">
                                                                                Jenis Ibadah
                                                                            </div>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->nama_ibadah ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <div class="text-muted small">
                                                                                Waktu Ibadah
                                                                            </div>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->waktu_ibadah ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                    @else

                                                                        <div class="fw-semibold mb-3">
                                                                            Catatan Pelaksanaan Sholat
                                                                        </div>

                                                                        <div class="row g-3">

                                                                            @foreach([
                                                                                'subuh' => 'Subuh',
                                                                                'dzuhur' => 'Dzuhur',
                                                                                'ashar' => 'Ashar',
                                                                                'maghrib' => 'Maghrib',
                                                                                'isya' => 'Isya',
                                                                                'sholat_sunnah' => 'Sholat Sunnah'
                                                                            ] as $field => $label)

                                                                                <div class="col-6 col-md-4">
                                                                                    <div class="p-2 bg-light rounded-3">
                                                                                        <small class="text-muted d-block">
                                                                                            {{ $label }}
                                                                                        </small>

                                                                                        <strong>
                                                                                            {{ $jurnal->$field ?: '-' }}
                                                                                        </strong>
                                                                                    </div>
                                                                                </div>

                                                                            @endforeach

                                                                        </div>

                                                                    @endif

                                                                    @break

                                                                {{-- BEROLAHRAGA --}}
                                                                @case('berolahraga')

                                                                    <div class="row g-3">

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Jenis Olahraga
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->jenis_olahraga ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Durasi
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->durasi !== null ? $jurnal->durasi . ' menit' : '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Intensitas
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->intensitas ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Status Aktivitas
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->status ? 'Selesai' : 'Belum selesai' }}
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    @break

                                                                {{-- MAKAN SEHAT --}}
                                                                @case('makan_sehat_dan_bergizi')

                                                                    <div class="mb-2">
                                                                        <small class="text-muted">
                                                                            Menu Makanan
                                                                        </small>

                                                                        <div class="p-3 bg-light rounded-3 mt-1"
                                                                            style="white-space: pre-line;">
                                                                            @if (is_array($jurnal->menu_makanan))
                                                                                @if (count($jurnal->menu_makanan) > 0)
                                                                                    @foreach ($jurnal->menu_makanan as $menu)
                                                                                        • {{ $menu }}{{ !$loop->last ? "\n" : '' }}
                                                                                    @endforeach
                                                                                @else
                                                                                    Belum ada menu makanan.
                                                                                @endif
                                                                            @elseif (is_string($jurnal->menu_makanan))
                                                                                {{ $jurnal->menu_makanan ?: 'Belum ada menu makanan.' }}
                                                                            @else
                                                                                Belum ada menu makanan.
                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    @break

                                                                {{-- KEBIASAAN BELAJAR --}}
                                                                @case('kebiasaan_belajar')

                                                                    <div class="row g-3">

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Materi yang Dipelajari
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->materi ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Durasi Belajar
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->durasi !== null ? $jurnal->durasi . ' menit' : '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Tempat Belajar
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->tempat ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Sumber Belajar
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->sumber ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <small class="text-muted">
                                                                                Status Belajar
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->status ? 'Selesai' : 'Belum selesai' }}
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    @break

                                                                {{-- BERMASYARAKAT --}}
                                                                @case('bermasyarakat')

                                                                    <div class="row g-3">

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Jenis Kegiatan
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->jenis_kegiatan ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Lokasi
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->lokasi ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Durasi
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->durasi !== null ? $jurnal->durasi . ' menit' : '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <small class="text-muted">
                                                                                Deskripsi Kegiatan
                                                                            </small>

                                                                            <div class="p-3 bg-light rounded-3 mt-1"
                                                                                style="white-space: pre-line;">
                                                                                {{ $jurnal->deskripsi ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <small class="text-muted">
                                                                                Status
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->status ? 'Selesai' : 'Belum selesai' }}
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    @break

                                                                {{-- TIDUR LEBIH AWAL --}}
                                                                @case('tidur_lebih_awal')

                                                                    <div class="row g-3">

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Jam Tidur
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->jam_tidur ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <small class="text-muted">
                                                                                Status
                                                                            </small>
                                                                            <div class="fw-semibold">
                                                                                {{ $jurnal->status ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12">
                                                                            <small class="text-muted">
                                                                                Alasan
                                                                            </small>
                                                                            <div>
                                                                                {{ $jurnal->alasan ?: '-' }}
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    @break

                                                                @default

                                                                    <div class="text-muted">
                                                                        Rincian kegiatan tidak tersedia.
                                                                    </div>

                                                            @endswitch

                                                        </div>
                                                    </div>

                                                    {{-- CATATAN SISWA --}}
                                                    @if(filled($jurnal->catatan))
                                                        <div class="mb-3">
                                                            <h6 class="fw-bold mb-2">
                                                                <i class="ti ti-notes me-2 text-primary"></i>
                                                                Catatan Siswa
                                                            </h6>

                                                            <div class="p-3 rounded-3 bg-light"
                                                                style="white-space: pre-line;">
                                                                {{ $jurnal->catatan }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    {{-- CATATAN GURU --}}
                                                    @if(filled($item->catatan))
                                                        <div class="mb-3">
                                                            <h6 class="fw-bold mb-2">
                                                                <i class="ti ti-message-circle me-2 text-warning"></i>
                                                                Catatan Verifikasi Guru
                                                            </h6>

                                                            <div class="p-3 rounded-3 border border-warning">
                                                                {{ $item->catatan }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                @else

                                                    <div class="alert alert-warning">
                                                        Data jurnal tidak ditemukan.
                                                    </div>

                                                @endif

                                            </div>

                                            {{-- FOOTER --}}
                                            <div class="modal-footer border-0">
                                                <button type="button"
                                                        class="btn btn-secondary px-4"
                                                        data-bs-dismiss="modal">
                                                    Tutup
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                {{-- MODAL TOLAK --}}
                                @if($status === 'pending')
                                    <div class="modal fade"
                                         id="tolakJurnal{{ $item->id }}"
                                         tabindex="-1">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <form action="{{ route('guru.verifikasi.update', $item->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden"
                                                           name="status"
                                                           value="ditolak">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Tolak Jurnal Siswa
                                                        </h5>
                                                        <button type="button"
                                                                class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <p class="small text-muted">
                                                            Berikan alasan agar siswa mengetahui
                                                            bagian jurnal yang perlu diperbaiki.
                                                        </p>

                                                        <textarea name="catatan"
                                                                  class="form-control"
                                                                  rows="3"
                                                                  placeholder="Tuliskan alasan penolakan..."
                                                                  required></textarea>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button"
                                                                class="btn btn-light btn-sm"
                                                                data-bs-dismiss="modal">
                                                            Batal
                                                        </button>

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm">
                                                            Tolak Jurnal
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                @endif

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-verifikasi">
                                        <i class="ti ti-inbox"></i>
                                        Belum ada jurnal siswa yang perlu ditampilkan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
                <div class="p-3 text-muted" style="font-size:11px">
                    {{-- PAGINATION --}}
                    <div class="d-flex flex-column flex-md-row
                                justify-content-between align-items-center
                                gap-3 mt-4 mb-3">
    
                        <div class="text-muted small">
                            Menampilkan
                            <strong>{{ $data->firstItem() ?? 0 }}</strong>
                            sampai
                            <strong>{{ $data->lastItem() ?? 0 }}</strong>
                            dari
                            <strong>{{ $data->total() }}</strong>
                            jurnal
                        </div>
    
                        <div>
                            {{ $data->links('pagination::bootstrap-5') }}
                        </div>
                    </div>                    
                </div>

            </div>

        </div>
    </div>
</div>

{{-- FILTER JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const cari = document.getElementById('cariJurnal');
    const status = document.getElementById('filterStatus');
    const jenis = document.getElementById('filterJenis');

    function filterJurnal() {

        const keyword = cari.value.toLowerCase();
        const filterStatus = status.value.toLowerCase();
        const filterJenis = jenis.value.toLowerCase();

        document.querySelectorAll('.baris-jurnal').forEach(function (row) {

            const nama = row.dataset.nama || '';
            const statusData = row.dataset.status || '';
            const jenisData = row.dataset.jenis || '';

            const cocokNama = nama.includes(keyword);
            const cocokStatus = !filterStatus || statusData === filterStatus;
            const cocokJenis = !filterJenis || jenisData.includes(filterJenis);

            row.style.display =
                cocokNama && cocokStatus && cocokJenis ? '' : 'none';
        });
    }

    cari.addEventListener('input', filterJurnal);
    status.addEventListener('change', filterJurnal);
    jenis.addEventListener('change', filterJurnal);

});
</script>

@endsection
