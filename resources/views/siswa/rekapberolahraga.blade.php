@extends('layouts.siswa.app')
@section('title', 'Jurnal Berolahraga')
@section('content')


<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
/* =====================================
   STATISTIK CARD
===================================== */
.kaih-card {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    min-height: 105px;
    padding: 18px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(30, 41, 59, .035);
    transition: transform .25s ease, box-shadow .25s ease;
    overflow: hidden;
}

.kaih-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(30, 41, 59, .08);
}

/* =====================================
   ICON
===================================== */
.kaih-card-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 24px;
}

/* VARIASI WARNA ICON */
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

/* =====================================
   INFORMASI CARD
===================================== */
.kaih-card-info {
    flex: 1;
    min-width: 0;
}

.kaih-card-info span {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #7b8494;
    letter-spacing: .2px;
    white-space: nowrap;
}

.kaih-card-info h3 {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
    line-height: 1.2;
    color: #263238;
    white-space: nowrap;
}

.kaih-card-info h3 small {
    font-size: 12px;
    font-weight: 500;
    color: #929baa;
}

/* =====================================
   PROGRESS BAR
===================================== */
.kaih-progress {
    width: 100%;
    max-width: 110px;
    height: 5px;
    margin-top: 9px;
    overflow: hidden;
    border-radius: 20px;
    background: #f1e5c9;
}

.kaih-progress div {
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg, #f59e0b, #d97706);
    transition: width .5s ease;
}

/* =====================================
   TABLET
===================================== */
@media (max-width: 991px) {
    .kaih-card {
        min-height: 95px;
        padding: 14px;
        gap: 11px;
    }

    .kaih-card-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        font-size: 22px;
    }

    .kaih-card-info h3 {
        font-size: 23px;
    }
}

/* =====================================
   MOBILE
===================================== */
@media (max-width: 576px) {
    .kaih-card {
        min-height: 83px;
        padding: 11px 9px;
        gap: 8px;
        border-radius: 10px;
    }

    .kaih-card-icon {
        width: 34px;
        height: 34px;
        min-width: 34px;
        font-size: 18px;
        border-radius: 9px;
    }

    .kaih-card-info span {
        font-size: 10px;
        margin-bottom: 5px;
        letter-spacing: 0;
    }

    .kaih-card-info h3 {
        font-size: 20px;
    }

    .kaih-card-info h3 small {
        font-size: 9px;
    }

    .kaih-progress {
        max-width: 75px;
        height: 4px;
        margin-top: 6px;
    }
}

/* =====================================
   SMALL MOBILE
===================================== */
@media (max-width: 380px) {
    .kaih-card {
        padding: 9px 7px;
        gap: 6px;
    }

    .kaih-card-icon {
        width: 30px;
        height: 30px;
        min-width: 30px;
        font-size: 16px;
    }

    .kaih-card-info span {
        font-size: 9px;
    }

    .kaih-card-info h3 {
        font-size: 18px;
    }
}
</style>


<div class="pc-container">
  <div class="pc-content">
    <div class="row">
        <div class="container-fluid">

        {{-- FUTURISTIC STATISTICS --}}
        <div class="row g-3 mb-4">

            {{-- Total Jurnal --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-total">
                    <div class="kaih-card-icon">
                        <i class="ti ti-calendar"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Total Jurnal</span>
                        <h3>{{ $total ?? 0 }} <small>Hari</small></h3>
                    </div>
                </div>
            </div>

            {{-- Berolahraga --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-success">
                    <div class="kaih-card-icon">
                        <i class="ti ti-run"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Berolahraga</span>
                        <h3>{{ $jumlahBerolahraga ?? 0 }} <small>Hari</small></h3>
                    </div>
                </div>
            </div>

            {{-- Tidak Berolahraga --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-danger">
                    <div class="kaih-card-icon">
                        <i class="ti ti-moon"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Tidak Berolahraga</span>
                        <h3>{{ max(0, ($total ?? 0) - ($jumlahBerolahraga ?? 0)) }} <small>Hari</small></h3>
                    </div>
                </div>
            </div>

            {{-- Persentase Aktivitas --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-warning">
                    <div class="kaih-card-icon">
                        <i class="ti ti-chart-donut"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Persentase Aktivitas</span>
                        <h3>{{ $persentase ?? 0 }}<small>%</small></h3>

                        <div class="kaih-progress">
                            <div style="width: {{ min(100, max(0, $persentase ?? 0)) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    
        {{-- FILTER JURNAL BEROLAHRAGA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('siswa.berolahraga') }}">
                    <div class="row g-2 align-items-end">

                        {{-- Bulan --}}
                        <div class="col-lg-4 col-md-5 col-6">
                            <label class="form-label small fw-semibold mb-1">
                                Bulan
                            </label>
                            <select name="bulan" class="form-select form-select-sm">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}"
                                        {{ ($bulan ?? request('bulan', date('n'))) == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- Tahun --}}
                        <div class="col-lg-4 col-md-4 col-6">
                            <label class="form-label small fw-semibold mb-1">
                                Tahun
                            </label>
                            <select name="tahun" class="form-select form-select-sm">
                                @for($i = date('Y'); $i >= 2025; $i--)
                                    <option value="{{ $i }}"
                                        {{ ($tahun ?? request('tahun', date('Y'))) == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        {{-- Tombol Tampilkan --}}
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
    
        {{-- REKAP BEROLAHRAGA --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Rekap Berolahraga</h5>
                    <small class="text-muted">Riwayat jurnal kebiasaan berolahraga</small>
                </div>

                <button class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalBerolahraga">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Jurnal
                </button>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0 jurnal-table">

                        <thead>
                            <tr>
                                <th width="55">No</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Jenis Olahraga</th>
                                <th>Durasi</th>
                                <th>Intensitas</th>
                                <th>Catatan</th>
                                <th>Verifikasi</th>
                                <th width="90">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Nomor --}}
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Tanggal --}}
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        @if($item->status)
                                            <span class="badge bg-success-subtle text-success">
                                                Berolahraga
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
                                                Tidak Berolahraga
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Jenis Olahraga --}}
                                    <td>
                                        {{ $item->jenis_olahraga ?? '-' }}
                                    </td>

                                    {{-- Durasi --}}
                                    <td>
                                        @if($item->durasi)
                                            <span class="fw-semibold">
                                                {{ $item->durasi }} menit
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Intensitas --}}
                                    <td>
                                        @if($item->intensitas)
                                            @php
                                                $warnaIntensitas = [
                                                    'Ringan' => 'success',
                                                    'Sedang' => 'warning',
                                                    'Berat' => 'danger',
                                                ];
                                            @endphp

                                            <span class="badge bg-{{ $warnaIntensitas[$item->intensitas] ?? 'secondary' }}-subtle text-{{ $warnaIntensitas[$item->intensitas] ?? 'secondary' }}">
                                                {{ $item->intensitas }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Catatan --}}
                                    <td>
                                        @if($item->catatan)
                                            <span class="small text-muted">
                                                {{ $item->catatan }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Verifikasi --}}
                                    <td>
                                        @if ($item->verifikasi?->status === 'diterima')
                                            <span class="badge bg-success">
                                                Sudah Diverifikasi
                                            </span>
                                        @elseif ($item->verifikasi?->status === 'ditolak')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-center">
                                        <form action="{{ route('siswa.berolahraga.destroy', $item->id) }}"
                                            method="POST"
                                            class="form-hapus-jurnal d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus jurnal">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="ti ti-calendar-off fs-3 d-block mb-2"></i>
                                        Belum ada jurnal Berolahraga.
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
                </div>
            </div>
        </div>

        
    </div>
  </div>
</div>

{{-- MODAL TAMBAH JURNAL BEROLAHRAGA --}}
<div class="modal fade" id="modalBerolahraga" tabindex="-1">
    <div class="modal-dialog">

        <form action="{{ route('siswa.berolahraga.store') }}" method="POST">
            @csrf

            {{-- Status otomatis Berolahraga --}}
            <input type="hidden" name="status" value="1">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti ti-run me-1"></i>
                        Tambah Jurnal Berolahraga
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            max="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    {{-- Jenis Olahraga --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Jenis Olahraga
                        </label>

                        <input type="text"
                            name="jenis_olahraga"
                            class="form-control"
                            value="{{ old('jenis_olahraga') }}"
                            placeholder="Contoh: Jogging, Sepak Bola, Bersepeda"
                            required>
                    </div>

                    {{-- Durasi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Durasi Olahraga
                        </label>

                        <div class="input-group">
                            <input type="number"
                                name="durasi"
                                class="form-control"
                                value="{{ old('durasi') }}"
                                min="1"
                                placeholder="Contoh: 30"
                                required>

                            <span class="input-group-text">Menit</span>
                        </div>
                    </div>

                    {{-- Intensitas --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Intensitas Olahraga
                        </label>

                        <select name="intensitas"
                            class="form-select"
                            required>
                            <option value="">-- Pilih Intensitas --</option>
                            <option value="Ringan" {{ old('intensitas') == 'Ringan' ? 'selected' : '' }}>
                                Ringan
                            </option>
                            <option value="Sedang" {{ old('intensitas') == 'Sedang' ? 'selected' : '' }}>
                                Sedang
                            </option>
                            <option value="Berat" {{ old('intensitas') == 'Berat' ? 'selected' : '' }}>
                                Berat
                            </option>
                        </select>
                    </div>

                    {{-- Catatan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Catatan (Opsional)
                        </label>

                        <textarea name="catatan"
                            rows="3"
                            class="form-control"
                            placeholder="Masukkan catatan jika ada...">{{ old('catatan') }}</textarea>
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

<link rel="stylesheet "href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
{{-- ========================================================= --}}
{{-- SCRIPT --}}
{{-- ========================================================= --}}
{{-- SCRIPT TAMPIL/SEMBUNYIKAN DETAIL OLAHRAGA --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#modalBerolahraga form');

        if (!form) return;

        form.querySelector('[name="jenis_olahraga"]').required = true;
        form.querySelector('[name="durasi"]').required = true;
        form.querySelector('[name="intensitas"]').required = true;

        // Catatan tetap opsional
        form.querySelector('[name="catatan"]').required = false;
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        @if (session('success'))
            Toastify({
                text: @json(session('success')),
                duration: 3500,
                gravity: "top",
                position: "right",
                close: true,
                style: {
                    background: "#28a745",
                    borderRadius: "8px"
                }
            }).showToast();
        @endif

        @if (session('error'))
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
        @endif

        @if ($errors->any())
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
        @endif

    });
</script>

@endsection