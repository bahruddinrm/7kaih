@extends('layouts.orangtua.app')
@section('title', 'Laporan Jurnal 7 KAIH')
@section('content')

<style>
    .laporan-wrapper {
        padding: 24px;
    }

    .laporan-card {
        background: #fff;
        padding: 25px;
        border-radius: 14px;
        border: 1px solid #e9ecef;
        margin-bottom: 20px;
    }

    .laporan-title {
        font-size: 21px;
        font-weight: 750;
        color: #14532d;
    }

    .filter-box {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .table-laporan {
        width: 100%;
        border-collapse: collapse;
    }

    .table-laporan th,
    .table-laporan td {
        border: 1px solid #dee2e6;
        padding: 10px;
        font-size: 12px;
        vertical-align: top;
    }

    .table-laporan th {
        background: #e8f5ec;
        color: #14532d;
        text-align: center;
    }

    .status {
        padding: 5px 9px;
        border-radius: 15px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-success {
        color: #166534;
        background: #dcfce7;
    }

    .status-warning {
        color: #92400e;
        background: #fef3c7;
    }

    .status-secondary {
        color: #475569;
        background: #e2e8f0;
    }

    .identitas {
        width: 100%;
        margin: 18px 0;
    }

    .identitas td {
        padding: 5px 3px;
        font-size: 13px;
    }

    .btn-cetak {
        background: #15803d;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
    }

    .btn-cetak:hover {
        background: #166534;
        color: white;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            background: white !important;
        }

        .no-print,
        .pc-sidebar,
        .pc-header,
        .pc-footer {
            display: none !important;
        }

        .pc-container,
        .pc-content,
        .laporan-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .laporan-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }

        .table-laporan {
            page-break-inside: auto;
        }

        .table-laporan tr {
            page-break-inside: avoid;
        }

        .table-laporan th {
            background: #e8f5ec !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .status {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .laporan-title {
            color: #14532d !important;
        }
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid">
            <div class="laporan-wrapper">

                {{-- HEADER HALAMAN --}}
                <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                    <div>
                        <h4 class="fw-bold mb-1">Laporan Jurnal 7 KAIH</h4>
                        <small class="text-muted">
                            Laporan perkembangan kebiasaan anak
                        </small>
                    </div>

                    <button onclick="window.print()" class="btn-cetak">
                        <i class="fas fa-print me-2"></i>
                        Cetak Laporan
                    </button>
                </div>

                {{-- FILTER --}}
                <div class="laporan-card no-print">

                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-filter text-success me-2"></i>
                        Filter Periode Laporan
                    </h6>

                    <form action="{{ route('orangtua.cetakjurnal') }}"
                        method="GET">

                        <div class="filter-box">

                            <div>
                                <label class="form-label">Bulan</label>

                                <select name="bulan" class="form-select">
                                    @foreach(range(1, 12) as $b)
                                        <option value="{{ $b }}"
                                            {{ (int)$bulan === $b ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label">Tahun</label>

                                <select name="tahun" class="form-select">
                                    @foreach(range(now()->year, now()->year - 5) as $t)
                                        <option value="{{ $t }}"
                                            {{ (int)$tahun === $t ? 'selected' : '' }}>
                                            {{ $t }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                Tampilkan
                            </button>

                        </div>
                    </form>
                </div>

                {{-- DOKUMEN LAPORAN --}}
                <div class="laporan-card">

                    {{-- KOP LAPORAN --}}
                    <div class="text-center mb-3">
                        <h5 class="fw-bold mb-1">
                            LAPORAN PERKEMBANGAN
                        </h5>

                        <h4 class="laporan-title">
                            7 KEBIASAAN ANAK INDONESIA HEBAT
                        </h4>

                        <p class="mb-0 small">
                            Periode:
                            {{ \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') }}
                            {{ $tahun }}
                        </p>
                    </div>

                    <hr>

                    {{-- IDENTITAS SISWA --}}
                    <h6 class="fw-bold mb-2">A. IDENTITAS SISWA</h6>

                    <table class="identitas">
                        <tr>
                            <td width="150">Nama Siswa</td>
                            <td width="15">:</td>
                            <td>
                                <strong>{{ $siswa->user->nama ?? '-' }}</strong>
                            </td>
                        </tr>

                        <tr>
                            <td>NISN</td>
                            <td>:</td>
                            <td>{{ $siswa->nisn ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td>Nama Orang Tua</td>
                            <td>:</td>
                            <td>{{ $user->nama }}</td>
                        </tr>

                        <tr>
                            <td>Hubungan</td>
                            <td>:</td>
                            <td>{{ $user->orangTua->hubungan ?? '-' }}</td>
                        </tr>
                    </table>

                    {{-- REKAPITULASI --}}
                    <h6 class="fw-bold mt-4 mb-3">
                        B. REKAPITULASI 7 KEBIASAAN
                    </h6>

                    <div class="table-responsive">
                        <table class="table-laporan">

                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Jenis Kebiasaan</th>
                                    <th width="13%">Total Jurnal</th>
                                    <th width="16%">Terverifikasi</th>
                                    <th width="16%">Menunggu</th>
                                    <th width="13%">Capaian</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($rekap as $index => $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>{{ $item['nama'] }}</td>

                                        <td class="text-center">
                                            {{ $item['total'] }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item['terverifikasi'] }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item['pending'] }}
                                        </td>

                                        <td class="text-center fw-bold">
                                            {{ $item['persentase'] }}%
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="2" class="text-center">
                                        TOTAL
                                    </td>

                                    <td class="text-center">
                                        {{ $totalJurnal }}
                                    </td>

                                    <td class="text-center">
                                        {{ $totalTerverifikasi }}
                                    </td>

                                    <td class="text-center">
                                        {{ $totalPending }}
                                    </td>

                                    <td class="text-center">
                                        {{ $persentaseKeseluruhan }}%
                                    </td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                    {{-- DETAIL JURNAL --}}
                    <h6 class="fw-bold mt-5 mb-3">
                        C. DETAIL JURNAL HARIAN
                    </h6>

                    <div class="table-responsive">
                        <table class="table-laporan">

                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="16%">Tanggal</th>
                                    <th width="21%">Kebiasaan</th>
                                    <th>Isi Jurnal</th>
                                    <th width="17%">Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($detailJurnal as $index => $item)

                                    @php
                                        $status = strtolower($item['status']);

                                        $statusClass = match ($status) {
                                            'diterima' => 'status-success',
                                            'pending' => 'status-warning',
                                            'ditolak' => 'status-danger',
                                            default => 'status-secondary',
                                        };

                                        $statusLabel = match ($status) {
                                            'diterima' => 'Diterima',
                                            'pending' => 'Menunggu Verifikasi',
                                            'ditolak' => 'Ditolak',
                                            default => 'Belum Diverifikasi',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                                        </td>

                                        <td>
                                            {{ $item['kebiasaan'] }}
                                        </td>

                                        <td>
                                            @forelse($item['isi'] as $isi)
                                                <div>{{ $isi }}</div>
                                            @empty
                                                <span class="text-muted">
                                                    Tidak ada keterangan
                                                </span>
                                            @endforelse

                                            @if($item['catatan_guru'])
                                                <div class="mt-2">
                                                    <strong>Catatan Guru:</strong>
                                                    {{ $item['catatan_guru'] }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <span class="status {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            Belum ada jurnal pada periode ini.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- TANDA TANGAN --}}
                    <div class="row mt-5 text-center">

                        <div class="col-6">
                            <p class="mb-5">
                                Mengetahui,<br>
                                Orang Tua/Wali
                            </p>

                            <br><br>

                            <strong>
                                {{ $user->nama }}
                            </strong>
                        </div>

                        <div class="col-6">
                            <p class="mb-5">
                                Pekalongan,
                                {{ now()->translatedFormat('d F Y') }}<br>
                                Wali Kelas
                            </p>

                            <br><br>

                            <strong>
                                ................................
                            </strong>
                        </div>

                    </div>

                    <div class="text-center mt-5 small text-muted">
                        Dokumen ini dihasilkan melalui Sistem Jurnal
                        7 Kebiasaan Anak Indonesia Hebat (7 KAIH).
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
