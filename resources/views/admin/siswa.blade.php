@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')
@section('content')



<div class="pc-container">
    <div class="pc-content">
        <div class="row">
        <div class="container-fluid">
            
            {{-- =====================================================
                 NOTIFIKASI IMPORT / EXPORT / CRUD SISWA
            ===================================================== --}}
            
            {{-- BERHASIL --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ti ti-check-circle me-2"></i>
                    {{ session('success') }}
            
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            {{-- PERINGATAN --}}
            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="ti ti-alert-triangle me-2"></i>
                    {{ session('warning') }}
            
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            {{-- GAGAL --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ti ti-alert-circle me-2"></i>
                    {{ session('error') }}
            
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            {{-- DETAIL KESALAHAN IMPORT --}}
            @if (session('import_errors'))
                <div class="alert alert-warning" role="alert">
            
                    <h6 class="alert-heading">
                        <i class="ti ti-file-alert me-2"></i>
                        Detail Kesalahan Import Excel
                    </h6>
            
                    <hr>
            
                    <ul class="mb-0">
                        @foreach (session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
            
                </div>
            @endif
            
            {{-- VALIDASI FORM --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
            
                    <strong>
                        <i class="ti ti-alert-triangle me-2"></i>
                        Terdapat kesalahan pada input:
                    </strong>
            
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
            
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            {{-- Header --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Data Siswa</h4>
                            <small class="text-muted">
                                Kelola seluruh data siswa
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            {{-- Export Excel --}}
                            <button type="button" class="btn btn-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalExcelSiswa">
                                <i class="ti ti-file-spreadsheet me-1"></i>
                                Export Excel
                            </button>
                            {{-- Tambah Siswa --}}
                            <button type="button"
                                    class="btn btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalTambahSiswa">
                                <i class="ti ti-plus me-1"></i>
                                Tambah Siswa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Tabel Siswa --}}
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    {{-- SEARCH BAR --}}
                    {{-- <div class="row mb-3">
                        <div class="col-md-6 col-lg-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="ti ti-search"></i>
                                </span>
                                <input type="text"
                                    id="searchSiswa"
                                    class="form-control"
                                    placeholder="Cari nama, NISN, email, atau no. HP...">
                            </div>
                        </div>
                    </div> --}}

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tabelSiswa">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Siswa</th>
                                    <th>NISN</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($siswa as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    {{-- Nama & Username --}}
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avtar avtar-s bg-light-primary me-2">
                                                <i class="ti ti-user"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">
                                                    {{ $item->user->nama ?? '-' }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $item->user->username ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    {{-- NISN --}}
                                    <td>
                                        {{ $item->nisn ?? '-' }}
                                    </td>
                                    {{-- Email --}}
                                    <td>
                                        {{ $item->user->email ?? '-' }}
                                    </td>
                                    {{-- No HP --}}
                                    <td>
                                        {{ $item->user->no_hp ?? '-' }}
                                    </td>
                                    {{-- Kelas --}}
                                    <td>
                                        @if ($item->kelas)
                                            <span class="badge bg-light-primary text-primary">
                                                {{ $item->kelas->nama_kelas }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    {{-- Jenis Kelamin --}}
                                    <td>
                                        @if ($item->jenis_kelamin == 'Laki-laki')
                                            <span class="badge bg-light-info text-info">
                                                Laki-laki
                                            </span>
                                        @elseif ($item->jenis_kelamin == 'Perempuan')
                                            <span class="badge bg-light-danger text-danger">
                                                Perempuan
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    {{-- Aksi --}}
                                    <td>
                                        <div class="d-flex gap-1">
                                            {{-- Detail --}}
                                           <button type="button"
                                                class="btn btn-sm btn-light-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetailSiswa{{ $item->id }}"
                                                data-bs-toggle="tooltip"
                                                title="Detail">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            {{-- Edit --}}
                                            <button type="button"
                                                class="btn btn-sm btn-light-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditSiswa{{ $item->id }}"
                                                title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            {{-- Hapus --}}
                                            <form action="{{ route('admin.siswa.destroy', $item->id) }}"
                                                method="POST"
                                                class="form-hapus-siswa d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-light-danger"
                                                    data-nama="{{ $item->user?->nama ?? '-' }}"
                                                    title="Hapus">

                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- ========================================================= --}}
                                {{-- MODAL DETAIL SISWA --}}
                                {{-- ========================================================= --}}
                                <div class="modal fade"
                                    id="modalDetailSiswa{{ $item->id }}"
                                    tabindex="-1"
                                    aria-labelledby="modalDetailSiswaLabel{{ $item->id }}"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            {{-- Header --}}
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="modalDetailSiswaLabel{{ $item->id }}">
                                                    <i class="ti ti-user me-2"></i>
                                                    Detail Siswa
                                                </h5>
                                                <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                </button>
                                            </div>
                                            {{-- Body --}}
                                            <div class="modal-body">
                                                {{-- Identitas utama --}}
                                                <div class="d-flex align-items-center mb-4">
                                                    <div class="avtar avtar-lg bg-light-primary me-3">
                                                        <i class="ti ti-user fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="mb-1">
                                                            {{ $item->user?->nama ?? '-' }}
                                                        </h5>
                                                        <span class="badge bg-light-primary text-primary">
                                                            Siswa
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="row g-3">
                                                    {{-- NISN --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            NISN
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->nisn ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Kelas --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Kelas
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->kelas?->nama_kelas ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Nama --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Nama Lengkap
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->user?->nama ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Username --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Username
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->user?->username ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Email --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Email
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->user?->email ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- No HP --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            No. HP
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->user?->no_hp ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Tanggal Lahir --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Tanggal Lahir
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->tanggal_lahir
                                                                ? \Carbon\Carbon::parse($item->tanggal_lahir)->translatedFormat('d F Y')
                                                                : '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Jenis Kelamin --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Jenis Kelamin
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->jenis_kelamin ?? '-' }}
                                                        </div>
                                                    </div>
                                                    {{-- Agama --}}
                                                    <div class="col-md-6">
                                                        <label class="form-label text-muted mb-1">
                                                            Agama
                                                        </label>
                                                        <div class="fw-semibold">
                                                            {{ $item->agama ?? '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Footer --}}
                                            <div class="modal-footer">
                                                <button type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                    <i class="ti ti-x me-1"></i>
                                                    Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- ========================================================= --}}
                                {{-- END MODAL DETAIL SISWA --}}
                                {{-- ========================================================= --}}
                                
                                {{-- ========================================================= --}}
                                {{-- MODAL EDIT SISWA --}}
                                {{-- ========================================================= --}}
                                <div class="modal fade"
                                    id="modalEditSiswa{{ $item->id }}"
                                    tabindex="-1"
                                    aria-labelledby="modalEditSiswaLabel{{ $item->id }}"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">

                                            <form action="{{ route('admin.siswa.update', $item->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('PUT')

                                                {{-- HEADER --}}
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="modalEditSiswaLabel{{ $item->id }}">
                                                        <i class="ti ti-edit me-2"></i>
                                                        Edit Data Siswa
                                                    </h5>

                                                    <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                    </button>
                                                </div>

                                                {{-- BODY --}}
                                                <div class="modal-body">
                                                    <div class="row g-3">

                                                        {{-- NAMA --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">
                                                                Nama Lengkap <span class="text-danger">*</span>
                                                            </label>

                                                            <input type="text"
                                                                name="nama"
                                                                class="form-control"
                                                                value="{{ old('nama', $item->user?->nama) }}"
                                                                required>
                                                        </div>

                                                        {{-- NISN --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">NISN</label>

                                                            <input type="text"
                                                                name="nisn"
                                                                class="form-control"
                                                                value="{{ old('nisn', $item->nisn) }}">
                                                        </div>

                                                        {{-- KELAS --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">
                                                                Kelas <span class="text-danger">*</span>
                                                            </label>

                                                            <select name="kelas_id"
                                                                class="form-select"
                                                                required>

                                                                <option value="">-- Pilih Kelas --</option>

                                                                @foreach ($kelas as $k)
                                                                    <option value="{{ $k->id }}"
                                                                        {{ (string) old('kelas_id', $item->kelas_id) === (string) $k->id ? 'selected' : '' }}>
                                                                        {{ $k->nama_kelas }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        {{-- TANGGAL LAHIR --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">Tanggal Lahir</label>

                                                            <input type="date"
                                                                name="tanggal_lahir"
                                                                class="form-control"
                                                                value="{{ old('tanggal_lahir', $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '') }}">
                                                        </div>

                                                        {{-- JENIS KELAMIN --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">
                                                                Jenis Kelamin <span class="text-danger">*</span>
                                                            </label>

                                                            <select name="jenis_kelamin"
                                                                class="form-select"
                                                                required>

                                                                <option value="">-- Pilih Jenis Kelamin --</option>

                                                                @foreach (['Laki-laki', 'Perempuan'] as $jk)
                                                                    <option value="{{ $jk }}"
                                                                        {{ old('jenis_kelamin', $item->jenis_kelamin) === $jk ? 'selected' : '' }}>
                                                                        {{ $jk }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        {{-- AGAMA --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">
                                                                Agama <span class="text-danger">*</span>
                                                            </label>

                                                            <select name="agama"
                                                                class="form-select"
                                                                required>

                                                                <option value="">-- Pilih Agama --</option>

                                                                @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'] as $agama)
                                                                    <option value="{{ $agama }}"
                                                                        {{ old('agama', $item->agama) === $agama ? 'selected' : '' }}>
                                                                        {{ $agama }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        {{-- EMAIL --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">Email</label>

                                                            <input type="email"
                                                                name="email"
                                                                class="form-control"
                                                                value="{{ old('email', $item->user?->email) }}">
                                                        </div>

                                                        {{-- NO HP --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">No. HP</label>

                                                            <input type="text"
                                                                name="no_hp"
                                                                class="form-control"
                                                                value="{{ old('no_hp', $item->user?->no_hp) }}">
                                                        </div>

                                                        {{-- USERNAME --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">
                                                                Username <span class="text-danger">*</span>
                                                            </label>

                                                            <input type="text"
                                                                name="username"
                                                                class="form-control"
                                                                value="{{ old('username', $item->user?->username) }}"
                                                                required>
                                                        </div>

                                                        {{-- PASSWORD --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">Password Baru</label>

                                                            <input type="password"
                                                                name="password"
                                                                class="form-control"
                                                                minlength="6"
                                                                placeholder="Kosongkan jika tidak diubah"
                                                                autocomplete="new-password">

                                                            <small class="text-muted">
                                                                Minimal 6 karakter.
                                                            </small>
                                                        </div>

                                                        {{-- KONFIRMASI PASSWORD --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label">Konfirmasi Password</label>

                                                            <input type="password"
                                                                name="password_confirmation"
                                                                class="form-control"
                                                                minlength="6"
                                                                placeholder="Ulangi password baru"
                                                                autocomplete="new-password">
                                                        </div>

                                                    </div>
                                                </div>

                                                {{-- FOOTER --}}
                                                <div class="modal-footer">
                                                    <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        <i class="ti ti-x me-1"></i>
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
                                {{-- ========================================================= --}}
                                {{-- END MODAL EDIT SISWA --}}
                                {{-- ========================================================= --}}

                                <!-- Modal Excel Siswa -->
                                <div class="modal fade" id="modalExcelSiswa" tabindex="-1"
                                    aria-labelledby="modalExcelSiswaLabel" aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalExcelSiswaLabel">
                                                    <i class="ti ti-file-spreadsheet text-success me-2"></i>
                                                    Export / Import Excel Siswa
                                                </h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <!-- Download Template -->
                                                <div class="card border mb-4">
                                                    <div class="card-body">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="bg-light-success rounded p-3">
                                                                <i class="ti ti-file-download text-success fs-2"></i>
                                                            </div>

                                                            <div class="flex-grow-1">
                                                                <h6 class="mb-1">Download Template Excel</h6>
                                                                <small class="text-muted">
                                                                    Unduh template Excel untuk mengisi data siswa.
                                                                </small>
                                                            </div>
                                                        </div>

                                                        <a href="{{ route('admin.siswa.template') }}"
                                                        class="btn btn-outline-success w-100 mt-3">
                                                            <i class="ti ti-download me-1"></i>
                                                            Download Template
                                                        </a>
                                                    </div>
                                                </div>

                                                <!-- Upload Excel -->
                                                <div class="card border">
                                                    <div class="card-body">

                                                        <h6 class="mb-1">
                                                            <i class="ti ti-upload text-primary me-1"></i>
                                                            Upload File Excel
                                                        </h6>

                                                        <small class="text-muted">
                                                            Upload file Excel yang sudah diisi menggunakan template.
                                                        </small>

                                                        <form action="{{ route('admin.siswa.import') }}"
                                                            method="POST"
                                                            enctype="multipart/form-data"
                                                            class="mt-3">

                                                            @csrf

                                                            <div class="mb-3">
                                                                <label class="form-label">
                                                                    Pilih File Excel
                                                                </label>

                                                                <input type="file"
                                                                    name="file"
                                                                    class="form-control"
                                                                    accept=".xlsx,.xls"
                                                                    required>

                                                                <small class="text-muted">
                                                                    Format file: .xlsx atau .xls
                                                                </small>
                                                            </div>

                                                            <button type="submit"
                                                                    class="btn btn-primary w-100">
                                                                <i class="ti ti-upload me-1"></i>
                                                                Upload dan Proses Data
                                                            </button>

                                                        </form>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Tutup
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ti ti-users-off fs-3 d-block mb-2"></i>
                                            Belum ada data siswa.
                                        </div>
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

{{-- ========================================================= --}}
{{-- MODAL TAMBAH SISWA --}}
{{-- ========================================================= --}}
<div class="modal fade"
     id="modalTambahSiswa"
     tabindex="-1"
     aria-labelledby="modalTambahSiswaLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahSiswaLabel">
                    <i class="ti ti-user-plus me-1"></i>
                    Tambah Siswa
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>
            <form action="{{ route('admin.siswa.store') }}"
                  method="POST">
                @csrf
                <div class="modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Data belum dapat disimpan.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row">
                        {{-- Nama --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nama Siswa
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   placeholder="Masukkan nama siswa"
                                   value="{{ old('nama') }}"
                                   required>
                        </div>
                        {{-- NISN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                NISN
                            </label>
                            <input type="text"
                                   name="nisn"
                                   class="form-control"
                                   placeholder="Masukkan NISN"
                                   value="{{ old('nisn') }}">
                        </div>
                        {{-- Username --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Username
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Masukkan username"
                                   value="{{ old('username') }}"
                                   required>
                        </div>
                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Email
                            </label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan email"
                                   value="{{ old('email') }}">
                        </div>
                        {{-- No HP --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                No. HP
                            </label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   value="{{ old('no_hp') }}">
                        </div>
                        {{-- Kelas --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Kelas
                                <span class="text-danger">*</span>
                            </label>
                            <select name="kelas_id" id="kelasSiswa" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Tanggal Lahir --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Tanggal Lahir
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                name="tanggal_lahir"
                                class="form-control"
                                value="{{ old('tanggal_lahir') }}"
                                required>
                        </div>
                        {{-- Jenis Kelamin --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Jenis Kelamin
                                <span class="text-danger">*</span>
                            </label>
                            <select name="jenis_kelamin"
                                    class="form-select"
                                    required>
                                <option value="">
                                    -- Pilih Jenis Kelamin --
                                </option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>
                        {{-- Agama --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Agama
                                <span class="text-danger">*</span>
                            </label>
                            <select name="agama"
                                    class="form-select"
                                    required>
                                <option value="">
                                    -- Pilih Agama --
                                </option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Khonghucu">Khonghucu</option>
                            </select>
                        </div>
                        {{-- Password --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Password
                                <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Minimal 6 karakter"
                                   minlength="6"
                                   required>
                            <small class="text-muted">
                                Password minimal 6 karakter.
                            </small>
                        </div>
                        {{-- Konfirmasi Password --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Konfirmasi Password
                                <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password"
                                   minlength="6"
                                   required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



{{-- ========================================================= --}}
{{-- MODAL EDIT SISWA --}}
{{-- ========================================================= --}}




{{-- ========================================================= --}}
{{-- SWEETALERT DELETE --}}
{{-- ========================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form-hapus-siswa').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nama = form.querySelector('button').dataset.nama;
            Swal.fire({
                title: 'Hapus Siswa?',
                text: `Data siswa "${nama}" akan dihapus secara permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
{{-- ========================================================= --}}
{{-- TOASTIFY --}}
{{-- ========================================================= --}}

@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Toastify({
            text: "{{ session('success') }}",
            duration: 3000,
            gravity: "top",
            position: "right",
            close: true
        }).showToast();
    });
</script>
@endif
@if (session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Toastify({
            text: "{{ session('error') }}",
            duration: 4000,
            gravity: "top",
            position: "right",
            close: true
        }).showToast();
    });
</script>
@endif

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('modalTambahSiswa');

            if (modalElement && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            }
        });
    </script>
@endif

@endsection