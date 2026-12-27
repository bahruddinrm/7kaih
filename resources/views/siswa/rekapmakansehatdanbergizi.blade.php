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

            {{-- Komponen Lengkap --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-success">
                    <div class="kaih-card-icon">
                        <i class="ti ti-apple"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Komponen Lengkap</span>
                        <h3>{{ $bergizi ?? 0 }} <small>Hari</small></h3>
                    </div>
                </div>
            </div>

            {{-- Belum Lengkap --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-danger">
                    <div class="kaih-card-icon">
                        <i class="ti ti-alert-circle"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Belum Lengkap</span>
                        <h3>{{ $belumBergizi ?? 0 }} <small>Hari</small></h3>
                    </div>
                </div>
            </div>

            {{-- Persentase --}}
            <div class="col-xl-3 col-md-6 col-6">
                <div class="kaih-card card-warning">
                    <div class="kaih-card-icon">
                        <i class="ti ti-chart-donut"></i>
                    </div>
                    <div class="kaih-card-info">
                        <span>Kelengkapan Komponen</span>
                        <h3>{{ $persentase ?? 0 }}<small>%</small></h3>

                        <div class="kaih-progress">
                            <div style="width: {{ min(100, max(0, $persentase ?? 0)) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTER MAKAN SEHAT DAN BERGIZI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET">
                    <div class="row g-2 align-items-end">

                        {{-- Filter Bulan --}}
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

                        {{-- Filter Tahun --}}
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


        {{-- REKAP MAKAN SEHAT DAN BERGIZI --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3 px-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Rekap Makan Sehat dan Bergizi</h5>
                    <small class="text-muted">
                        Riwayat jurnal kebiasaan makan sehat dan bergizi
                    </small>
                </div>

                <button class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalMakanSehat">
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
                                <th>Makanan Pokok</th>
                                <th>Lauk-Pauk</th>
                                <th>Sayuran</th>
                                <th>Buah</th>
                                <th>Susu</th>
                                <th>Kelengkapan</th>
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

                                    <td>{{ $item->menu_makanan['makanan_pokok'] ?? '-' }}</td>
                                    <td>{{ $item->menu_makanan['lauk_pauk'] ?? '-' }}</td>
                                    <td>{{ $item->menu_makanan['sayuran'] ?? '-' }}</td>
                                    <td>{{ $item->menu_makanan['buah'] ?? '-' }}</td>
                                    <td>{{ $item->menu_makanan['susu'] ?? '-' }}</td>

                                    <td>
                                        @if(
                                            !empty($item->menu_makanan['makanan_pokok']) &&
                                            !empty($item->menu_makanan['lauk_pauk']) &&
                                            !empty($item->menu_makanan['sayuran']) &&
                                            !empty($item->menu_makanan['buah'])
                                        )
                                            <span class="badge bg-success">Lengkap</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Lengkap</span>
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
                                        <form action="{{ route('siswa.makansehatdanbergizi.destroy', $item->id) }}"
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
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="ti ti-calendar-off fs-3 d-block mb-2"></i>
                                        Belum ada jurnal Makan Sehat dan Bergizi.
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
                                {{ $jurnal->firstItem() }}
                                sampai
                                {{ $jurnal->lastItem() }}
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


{{-- Modal Tambah Jurnal --}}
<div class="modal fade" id="modalMakanSehat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">

        <form action="{{ route('siswa.makansehatdanbergizi.store') }}" method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Tambah Jurnal Makan Sehat dan Bergizi
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <div class="alert alert-primary py-2">
                        <i class="ti ti-apple me-1"></i>
                        <strong>Komponen 4 Sehat 5 Sempurna</strong>
                        <div class="small">
                            Isi makanan yang dikonsumsi hari ini.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            1. Makanan Pokok
                        </label>
                        <input type="text" name="makanan_pokok"
                            class="form-control"
                            placeholder="Contoh: Nasi, jagung, kentang">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            2. Lauk-Pauk
                        </label>
                        <input type="text" name="lauk_pauk"
                            class="form-control"
                            placeholder="Contoh: Telur, ikan, tempe">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            3. Sayuran
                        </label>
                        <input type="text" name="sayuran"
                            class="form-control"
                            placeholder="Contoh: Bayam, wortel, kangkung">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            4. Buah-buahan
                        </label>
                        <input type="text" name="buah"
                            class="form-control"
                            placeholder="Contoh: Pisang, jeruk, pepaya">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            5. Susu
                            <span class="badge bg-secondary">Opsional</span>
                        </label>
                        <input type="text" name="susu"
                            class="form-control"
                            placeholder="Contoh: Susu sapi, susu kedelai">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Catatan (Opsional)
                        </label>
                        <textarea name="catatan"
                            rows="3"
                            class="form-control"
                            placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Simpan Jurnal
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

{{-- TOASTIFY CSS --}}
<link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

{{-- TOASTIFY JS --}}
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


{{-- NOTIFIKASI BERHASIL --}}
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


{{-- KONFIRMASI HAPUS JURNAL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-hapus-jurnal').forEach(function(form) {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data jurnal Makan Sehat dan Bergizi yang dihapus tidak dapat dikembalikan!',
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