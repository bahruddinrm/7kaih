@extends('layouts.siswa.app')
@section('title', 'Dashboard Siswa')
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

            {{-- Tepat Waktu --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-success">
                    <div class="kaih-card-icon">
                        <i class="ti ti-alarm"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Tepat Waktu</span>
                        <h3>{{ $tepat ?? 0 }} <small>Hari</small></h3>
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
                        <h3>{{ $terlambat ?? 0 }} <small>Hari</small></h3>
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
                        <h3>{{ $persentase ?? 0 }}<small>%</small></h3>

                        <div class="kaih-progress">
                            <div style="width: {{ min(100, max(0, $persentase ?? 0)) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Filter --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET">
                    <div class="row g-2 align-items-end">

                        <div class="col-lg-4 col-md-5 col-6">
                            <label class="form-label small fw-semibold mb-1">
                                Bulan
                            </label>
                            <select name="bulan" class="form-select form-select-sm">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}"
                                        {{ request('bulan', date('n')) == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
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


        {{-- Rekap --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Rekap Bangun Pagi</h5>
                    <small class="text-muted">Riwayat jurnal kebiasaan bangun pagi</small>
                </div>

                <button class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalBangunPagi">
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
                                <th>Target Bangun</th>
                                <th>Waktu Bangun</th>
                                <th>Keterangan</th>
                                <th>Verifikasi</th>
                                <th width="90">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($jurnal as $item)
                                <tr>
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold">04:30</span>
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($item->jam_bangun)->format('H:i') }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($item->jam_bangun <= '04:30')
                                            <span class="badge bg-success-subtle text-success">
                                                Tepat Waktu
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning">
                                                Terlambat
                                            </span>
                                        @endif

                                        @if($item->catatan)
                                            <div class="small text-muted mt-1">
                                                {{ $item->catatan }}
                                            </div>
                                        @endif
                                    </td>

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

                                        @if ($item->verifikasi?->catatan)
                                            <div class="small text-danger mt-1">
                                                {{ $item->verifikasi->catatan }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <form action="{{ route('siswa.BangunPagi.destroy', $item->id) }}"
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
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="ti ti-calendar-off fs-3 d-block mb-2"></i>
                                        Belum ada jurnal Bangun Pagi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                    {{-- Pagination --}}
                    @if ($jurnal->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                            <div class="text-muted small">
                                Menampilkan
                                {{ $jurnal->firstItem() ?? 0 }}
                                sampai
                                {{ $jurnal->lastItem() ?? 0 }}
                                dari
                                {{ $jurnal->total() }} jurnal
                            </div>

                            <div>
                                {{ $jurnal->links('pagination::bootstrap-5') }}
                            </div>

                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
  </div>
</div>


<!-- Modal Tambah Jurnal -->
<div class="modal fade" id="modalBangunPagi" tabindex="-1">
    <div class="modal-dialog">

        <form action="{{ route('siswa.BangunPagi.store') }}" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Jurnal Bangun Pagi
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Target Bangun</label>
                        <input type="text"
                            class="form-control"
                            value="04:30"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Bangun</label>
                        <input type="time"
                            name="jam_bangun"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan"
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
                        <i class="ti ti-device-floppy"></i> Simpan
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- Toastify CSS -->
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<!-- Toastify JS -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Toastify({
            text: "{{ session('success') }}",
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

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Toastify({
            text: "{{ $errors->first() }}",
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-hapus-jurnal').forEach(function(form) {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data jurnal Bangun Pagi yang dihapus tidak dapat dikembalikan!',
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

@endsection