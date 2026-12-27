@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <div class="row">
        <div class="container-fluid">

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Data Orang Tua</h4>
                            <small class="text-muted">Kelola seluruh Orang Tua Siswa</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tabelOrangTua">

                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Orang Tua</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Nama Anak</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orangtua as $item)
                                    <tr>
                                        {{-- NO --}}
                                        <td>{{ $loop->iteration }}</td>

                                        {{-- NAMA ORANG TUA --}}
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar avtar-s bg-light-primary me-2">
                                                    <i class="ti ti-user"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">
                                                        {{ $item->user?->nama ?? '-' }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $item->user?->username ?? '-' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- USERNAME --}}
                                        <td>{{ $item->user?->username ?? '-' }}</td>

                                        {{-- EMAIL --}}
                                        <td>{{ $item->user?->email ?? '-' }}</td>

                                        {{-- NO HP --}}
                                        <td>{{ $item->user?->no_hp ?? '-' }}</td>

                                        {{-- NAMA ANAK --}}
                                        <td>
                                            @if ($item->siswa)
                                                <strong>
                                                    {{ $item->siswa->user?->nama ?? '-' }}
                                                </strong>

                                                @if ($item->siswa->nisn)
                                                    <br>
                                                    <small class="text-muted">
                                                        NISN: {{ $item->siswa->nisn }}
                                                    </small>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>

                                        {{-- AKSI --}}
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button"
                                                    class="btn btn-sm btn-light-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailOrangTua{{ $item->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="Detail">
                                                    <i class="ti ti-eye"></i>
                                                </button>

                                                <button type="button"
                                                        class="btn btn-sm btn-light-warning"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditOrangTua{{ $item->id }}"
                                                        title="Edit">
                                                    <i class="ti ti-edit"></i>
                                                </button>

                                                {{-- <form action="{{ route('admin.orangtua.destroy', $item->id) }}"
                                                    method="POST"
                                                    class="form-hapus-orang-tua d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-light-danger"
                                                            data-nama="{{ $item->user?->nama ?? '-' }}"
                                                            title="Hapus">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Belum ada data orang tua.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>


                        </table>
                    </div>
                        {{-- MODAL DETAIL ORANG TUA --}}
                        @foreach ($orangtua as $item)
                        <div class="modal fade"
                        id="modalDetailOrangTua{{ $item->id }}"
                        tabindex="-1"
                                aria-labelledby="judulDetailOrangTua{{ $item->id }}"
                                aria-hidden="true">

                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title"
                                                id="judulDetailOrangTua{{ $item->id }}">
                                                Detail Orang Tua
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Tutup"></button>
                                        </div>

                                        <div class="modal-body">
                                            <h6 class="mb-3">Data Akun Orang Tua</h6>

                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="35%">Nama Orang Tua</th>
                                                    <td>{{ $item->user?->nama ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Username</th>
                                                    <td>{{ $item->user?->username ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Email</th>
                                                    <td>{{ $item->user?->email ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>No. HP</th>
                                                    <td>{{ $item->user?->no_hp ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Hubungan</th>
                                                    <td>{{ $item->hubungan ?? '-' }}</td>
                                                </tr>
                                            </table>

                                            <h6 class="mb-3 mt-4">Data Anak</h6>

                                            <table class="table table-bordered">
                                                <tr>
                                                    <th width="35%">Nama Anak</th>
                                                    <td>{{ $item->siswa?->user?->nama ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>NISN</th>
                                                    <td>{{ $item->siswa?->nisn ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Kelas</th>
                                                    <td>{{ $item->siswa?->kelas?->nama_kelas ?? '-' }}</td>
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
                        {{-- END MODAL DETAIL ORANG TUA --}}

                        {{-- MODAL EDIT ORANG TUA --}}
                        @foreach ($orangtua as $item)
                            <div class="modal fade"
                                id="modalEditOrangTua{{ $item->id }}"
                                tabindex="-1"
                                aria-labelledby="judulEditOrangTua{{ $item->id }}"
                                aria-hidden="true">

                                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content">

                                        <form action="{{ route('admin.orangtua.update', $item->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="judulEditOrangTua{{ $item->id }}">
                                                    Edit Data Orang Tua
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                            </div>

                                            <div class="modal-body">
                                                <h6 class="mb-3">Data Akun Orang Tua</h6>

                                                <div class="mb-3">
                                                    <label class="form-label">Nama Orang Tua</label>
                                                    <input type="text"
                                                        name="nama"
                                                        class="form-control"
                                                        value="{{ old('nama', $item->user?->nama) }}"
                                                        required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text"
                                                        name="username"
                                                        class="form-control"
                                                        value="{{ old('username', $item->user?->username) }}"
                                                        required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email"
                                                        name="email"
                                                        class="form-control"
                                                        value="{{ old('email', $item->user?->email) }}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">No. HP</label>
                                                    <input type="text"
                                                        name="no_hp"
                                                        class="form-control"
                                                        value="{{ old('no_hp', $item->user?->no_hp) }}">
                                                </div>

                                                <hr>

                                                <h6 class="mb-3">Data Anak</h6>

                                                <div class="mb-3">
                                                    <label class="form-label">Nama Anak</label>

                                                    <select name="siswa_id" class="form-select" required>
                                                        <option value="">-- Pilih Anak --</option>

                                                        @foreach ($siswaList as $siswa)
                                                            <option value="{{ $siswa->id }}"
                                                                @selected(
                                                                    (string) old('siswa_id', $item->siswa_id)
                                                                    === (string) $siswa->id
                                                                )>
                                                                {{ $siswa->user?->nama ?? 'Nama tidak tersedia' }}
                                                                @if ($siswa->nisn)
                                                                    — {{ $siswa->nisn }}
                                                                @endif
                                                                @if ($siswa->kelas?->nama_kelas)
                                                                    ({{ $siswa->kelas->nama_kelas }})
                                                                @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Hubungan dengan Anak</label>

                                                    <select name="hubungan" class="form-select" required>
                                                        <option value="">-- Pilih Hubungan --</option>

                                                        @foreach (['Ayah', 'Ibu', 'Wali'] as $hubungan)
                                                            <option value="{{ $hubungan }}"
                                                                @selected(
                                                                    old('hubungan', $item->hubungan) === $hubungan
                                                                )>
                                                                {{ $hubungan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="alert alert-info mb-0">
                                                    Password akun tidak diubah melalui formulir ini.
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
                        {{-- END MODAL EDIT ORANG TUA --}}


                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- SEARCH ORANG TUA --}}
<script>
    document.getElementById('searchOrangTua').addEventListener('keyup', function () {

        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelOrangTua tbody tr');

        rows.forEach(function (row) {

            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? '' : 'none';

        });

    });


    
    {{-- TOASTIFY CSS --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    {{-- TOASTIFY JS --}}
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Toastify({
                    text: @json(session('success')),
                    duration: 3500,
                    close: true,
                    gravity: 'top',
                    position: 'right',
                    stopOnFocus: true,
                    style: {
                        background: '#16a34a',
                        borderRadius: '8px',
                        boxShadow: '0 4px 12px rgba(0,0,0,0.15)'
                    }
                }).showToast();
            });
        </script>
    @endif

</script>
    
@endsection