@extends('layouts.admin.app')
@section('title', 'Data Kelas')
@section('content')

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="pc-container">
    <div class="pc-content">
        <div class="row">
        <div class="container-fluid">

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Data Kelas</h4>
                            <small class="text-muted">Kelola data kelas dan wali kelas</small>
                        </div>
                        <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambahKelas">
                            <i class="ti ti-plus"></i>
                            Tambah Kelas
                        </button>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0">

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="60" class="text-center">No</th>
                                    <th>Nama Kelas</th>
                                    <th width="120" class="text-center">Tingkat</th>
                                    <th>Wali Kelas</th>
                                    <th width="140" class="text-center">Jumlah Murid</th>
                                    <th width="160" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kelas as $item)
                                    <tr>
                                        {{-- No --}}
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Nama Kelas --}}
                                        <td>
                                            <strong>{{ $item->nama_kelas }}</strong>
                                        </td>

                                        {{-- Tingkat --}}
                                        <td class="text-center">
                                            <span class="badge bg-primary">
                                                Kelas {{ $item->tingkat }}
                                            </span>
                                        </td>

                                        {{-- Wali Kelas --}}
                                        <td>
                                            {{ $item->waliKelas?->user?->nama ?? 'Belum ditentukan' }}
                                        </td>

                                        {{-- Jumlah Murid --}}
                                        <td class="text-center">
                                            <span class="badge bg-info text-dark">
                                                {{ $item->siswa_count }} Murid
                                            </span>
                                        </td>

                                        {{-- AKSI --}}
                                        <td class="text-center">
                                            {{-- DETAIL --}}
                                            <button type="button"
                                                    class="btn btn-sm btn-light-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailKelas{{ $item->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="Detail">
                                                    <i class="ti ti-eye"></i>
                                            </button>

                                            {{-- EDIT --}}
                                            <button type="button"
                                                    class="btn btn-sm btn-light-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditKelas{{ $item->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="Edit">
                                                    <i class="ti ti-edit"></i>
                                            </button>

                                            {{-- HAPUS --}}
                                            <form action="{{ route('admin.kelas.destroy', $item->id) }}"
                                                method="POST"
                                                class="d-inline form-hapus-kelas"
                                                data-nama="{{ $item->nama_kelas }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-light-danger"
                                                        data-bs-toggle="tooltip"
                                                        title="Hapus">
                                                        <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                Belum ada data kelas
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- MODAL DETAIL KELAS --}}
                        @foreach ($kelas as $item)
                            <div class="modal fade"
                                id="modalDetailKelas{{ $item->id }}"
                                tabindex="-1"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="bi bi-info-circle me-2"></i>
                                                Detail Kelas
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Tutup"></button>
                                        </div>

                                        <div class="modal-body">
                                            <table class="table table-bordered mb-0">
                                                <tr>
                                                    <th width="40%">ID Kelas</th>
                                                    <td>{{ $item->id }}</td>
                                                </tr>

                                                <tr>
                                                    <th>Nama Kelas</th>
                                                    <td>{{ $item->nama_kelas }}</td>
                                                </tr>

                                                <tr>
                                                    <th>Tingkat</th>
                                                    <td>{{ $item->tingkat }}</td>
                                                </tr>

                                                <tr>
                                                    <th>Wali Kelas</th>
                                                    <td>
                                                        {{ $item->waliKelas?->user?->nama ?? '-' }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Tutup
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach


                        {{-- MODAL EDIT KELAS --}}
                        @foreach ($kelas as $item)
                            <div class="modal fade"
                                id="modalEditKelas{{ $item->id }}"
                                tabindex="-1"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <form action="{{ route('admin.kelas.update', $item->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="bi bi-pencil-square me-2"></i>
                                                    Edit Kelas
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Nama Kelas
                                                    </label>

                                                    <input type="text"
                                                        name="nama_kelas"
                                                        class="form-control"
                                                        value="{{ $item->nama_kelas }}"
                                                        required
                                                        maxlength="100">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Tingkat
                                                    </label>

                                                    <select name="tingkat"
                                                            class="form-select"
                                                            required>
                                                        <option value="">-- Pilih Tingkat --</option>

                                                        @foreach ([7, 8, 9] as $tingkat)
                                                            <option value="{{ $tingkat }}"
                                                                @selected((string) $item->tingkat === (string) $tingkat)>
                                                                Kelas {{ $tingkat }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- WALI KELAS --}}
                                                <div class="mb-3">
                                                    <label class="form-label">Wali Kelas</label>

                                                    <select name="wali_kelas_id" class="form-select">
                                                        <option value="">-- Belum Ada Wali Kelas --</option>

                                                        @foreach ($guruList as $guru)
                                                            <option value="{{ $guru->id }}"
                                                                @selected(
                                                                    (string) $item->wali_kelas_id === (string) $guru->id
                                                                )>
                                                                {{ $guru->user?->nama ?? 'Nama guru tidak tersedia' }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <small class="text-muted">
                                                        Pilih guru yang akan menjadi wali kelas.
                                                    </small>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save me-1"></i>
                                                    Simpan Perubahan
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- MODAL TAMBAH KELAS --}}
                        <div class="modal fade"
                            id="modalTambahKelas"
                            tabindex="-1"
                            aria-labelledby="judulTambahKelas"
                            aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <form action="{{ route('admin.kelas.store') }}" method="POST">
                                        @csrf

                                        {{-- HEADER --}}
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="judulTambahKelas">
                                                <i class="ti ti-plus me-2"></i>
                                                Tambah Kelas
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Tutup"></button>
                                        </div>

                                        {{-- BODY --}}
                                        <div class="modal-body">

                                            {{-- NAMA KELAS --}}
                                            <div class="mb-3">
                                                <label for="nama_kelas" class="form-label">
                                                    Nama Kelas <span class="text-danger">*</span>
                                                </label>

                                                <input type="text"
                                                    name="nama_kelas"
                                                    id="nama_kelas"
                                                    class="form-control @error('nama_kelas') is-invalid @enderror"
                                                    placeholder="Contoh: 7A"
                                                    value="{{ old('nama_kelas') }}"
                                                    maxlength="100"
                                                    required>

                                                @error('nama_kelas')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- TINGKAT --}}
                                            <div class="mb-3">
                                                <label for="tingkat" class="form-label">
                                                    Tingkat <span class="text-danger">*</span>
                                                </label>

                                                <select name="tingkat"
                                                        id="tingkat"
                                                        class="form-select @error('tingkat') is-invalid @enderror"
                                                        required>

                                                    <option value="">-- Pilih Tingkat --</option>

                                                    @foreach ([7, 8, 9] as $tingkat)
                                                        <option value="{{ $tingkat }}"
                                                            @selected((string) old('tingkat') === (string) $tingkat)>
                                                            Kelas {{ $tingkat }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @error('tingkat')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- WALI KELAS --}}
                                            <div class="mb-3">
                                                <label for="wali_kelas_id" class="form-label">
                                                    Wali Kelas
                                                </label>

                                                <select name="wali_kelas_id"
                                                        id="wali_kelas_id"
                                                        class="form-select @error('wali_kelas_id') is-invalid @enderror">

                                                    <option value="">-- Belum Ada Wali Kelas --</option>

                                                    @foreach ($guruList as $guru)
                                                        <option value="{{ $guru->id }}"
                                                            @selected((string) old('wali_kelas_id') === (string) $guru->id)>
                                                            {{ $guru->user?->nama ?? 'Nama guru tidak tersedia' }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @error('wali_kelas_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                                <small class="text-muted">
                                                    Wali kelas dapat dipilih sekarang atau ditentukan nanti.
                                                </small>
                                            </div>

                                        </div>

                                        {{-- FOOTER --}}
                                        <div class="modal-footer">
                                            <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti ti-device-floppy me-1"></i>
                                                Simpan Kelas
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- SWEETALERT2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- TOASTIFY CSS --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

{{-- TOASTIFY JS --}}
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // KONFIRMASI HAPUS KELAS
    document.querySelectorAll('.form-hapus-kelas').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const namaKelas = form.dataset.nama || 'kelas ini';

            Swal.fire({
                title: 'Hapus Kelas?',
                text: `Apakah Anda yakin ingin menghapus ${namaKelas}?`,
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

    // TOASTIFY SETELAH BERHASIL
    @if (session('success'))
        Toastify({
            text: @json(session('success')),
            duration: 3500,
            close: true,
            gravity: 'top',
            position: 'right',
            stopOnFocus: true,
            style: {
                background: '#16a34a',
                borderRadius: '8px'
            }
        }).showToast();
    @endif

    // TOASTIFY JIKA GAGAL
    @if (session('error'))
        Toastify({
            text: @json(session('error')),
            duration: 4500,
            close: true,
            gravity: 'top',
            position: 'right',
            style: {
                background: '#dc2626',
                borderRadius: '8px'
            }
        }).showToast();
    @endif

});

</script>

@endsection