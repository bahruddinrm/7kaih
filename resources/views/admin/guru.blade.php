@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid">

            {{-- HEADER --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Data Guru</h4>
                            <small class="text-muted">
                                Kelola data guru dan akun guru
                            </small>
                        </div>
                    <button class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahGuru">
                        <i class="ti ti-plus"></i>
                        Tambah Guru
                    </button>
                    </div>
                </div>
            </div>
            {{-- Tabel Guru --}}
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
                                    id="searchGuru"
                                    class="form-control"
                                    placeholder="Cari nama, NIP, email, atau no. HP...">
                            </div>
                        </div>
                    </div> --}}

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tabelGuru">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Guru</th>
                                    <th>NIP</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($guru as $item)
                                    <tr>
                                        {{-- NO --}}
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        {{-- NAMA --}}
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
                                        {{-- NIP --}}
                                        <td>
                                            @if ($item->nip)
                                                <span class="badge bg-light-primary text-primary">
                                                    {{ $item->nip }}
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        {{-- EMAIL --}}
                                        <td>
                                            {{ $item->user?->email ?? '-' }}
                                        </td>
                                        {{-- NO HP --}}
                                        <td>
                                            {{ $item->user?->no_hp ?? '-' }}
                                        </td>
                                        {{-- AKSI --}}
                                        <td>
                                            <div class="d-flex gap-1">
                                                {{-- DETAIL --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-light-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailGuru{{ $item->id }}">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                                {{-- EDIT --}}
                                                <button type="button"
                                                    class="btn btn-sm btn-light-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditGuru{{ $item->id }}">
                                                    <i class="ti ti-edit"></i>
                                                </button>
                                                {{-- HAPUS --}}
                                                <form action="{{ route('admin.guru.destroy', $item->id) }}"
                                                    method="POST"
                                                    class="form-hapus-guru d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-light-danger"
                                                            data-nama="{{ $item->user?->nama ?? '-' }}"
                                                            data-bs-toggle="tooltip"
                                                            title="Hapus">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    {{-- ========================================================= --}}
                                    {{-- MODAL DETAIL GURU --}}
                                    {{-- ========================================================= --}}
                                    <div class="modal fade"
                                        id="modalDetailGuru{{ $item->id }}"
                                        tabindex="-1"
                                        aria-labelledby="modalDetailGuruLabel{{ $item->id }}"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">

                                                {{-- Header --}}
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="modalDetailGuruLabel{{ $item->id }}">
                                                        <i class="ti ti-user-circle me-2"></i>
                                                        Detail Guru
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
                                                                Guru
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <div class="row g-3">

                                                        {{-- NIP --}}
                                                        <div class="col-md-6">
                                                            <label class="form-label text-muted mb-1">
                                                                NIP
                                                            </label>

                                                            <div class="fw-semibold">
                                                                {{ $item->nip ?? '-' }}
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
                                    {{-- MODAL EDIT GURU --}}
                                    {{-- ========================================================= --}}
                                    <div class="modal fade"
                                        id="modalEditGuru{{ $item->id }}"
                                        tabindex="-1"
                                        aria-labelledby="modalEditGuruLabel{{ $item->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.guru.update', $item->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="modalEditGuruLabel{{ $item->id }}">
                                                            <i class="ti ti-edit me-2"></i>
                                                            Edit Data Guru
                                                        </h5>
                                                        <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close">
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Informasi -->
                                                        <div class="alert alert-info">
                                                            <i class="ti ti-info-circle me-1"></i>
                                                            Perubahan data guru akan memperbarui
                                                            data akun login yang terkait.
                                                        </div>
                                                        <div class="row">
                                                            <!-- Nama -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Nama Lengkap
                                                                    <span class="text-danger">*</span>
                                                                </label>
                                                                <input type="text"
                                                                    name="nama"
                                                                    class="form-control"
                                                                    value="{{ $item->user->nama ?? '' }}"
                                                                    placeholder="Masukkan nama lengkap"
                                                                    required>
                                                            </div>
                                                            <!-- NIP -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    NIP
                                                                </label>
                                                                <input type="text"
                                                                    name="nip"
                                                                    class="form-control"
                                                                    value="{{ $item->nip }}"
                                                                    placeholder="Masukkan NIP">
                                                            </div>
                                                            <!-- Email -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Email
                                                                </label>
                                                                <input type="email"
                                                                    name="email"
                                                                    class="form-control"
                                                                    value="{{ $item->user->email ?? '' }}"
                                                                    placeholder="Masukkan email">
                                                            </div>
                                                            <!-- No HP -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    No. HP
                                                                </label>
                                                                <input type="text"
                                                                    name="no_hp"
                                                                    class="form-control"
                                                                    value="{{ $item->user->no_hp ?? '' }}"
                                                                    placeholder="08xxxxxxxxxx">
                                                            </div>
                                                            <!-- Tanggal Lahir -->
                                                            {{-- <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Tanggal Lahir
                                                                </label>
                                                                <input type="date"
                                                                    name="tanggal_lahir"
                                                                    class="form-control"
                                                                    value="{{ $item->tanggal_lahir }}">
                                                            </div> --}}

                                                            <div class="col-md-6 mb-3">
                                                                <label for="tanggal_lahir{{ $item->id }}" class="form-label">
                                                                    Tanggal Lahir
                                                                </label>

                                                                <input
                                                                    type="date"
                                                                    class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                                                    id="tanggal_lahir{{ $item->id }}"
                                                                    name="tanggal_lahir"
                                                                    value="{{ old('tanggal_lahir', $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '') }}"
                                                                >

                                                                @error('tanggal_lahir')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>


                                                            <!-- Jenis Kelamin -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Jenis Kelamin
                                                                </label>
                                                                <select name="jenis_kelamin"
                                                                    class="form-select">
                                                                    <option value="">
                                                                        -- Pilih Jenis Kelamin --
                                                                    </option>
                                                                    <option value="Laki-laki"
                                                                        {{ $item->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                                                        Laki-laki
                                                                    </option>
                                                                    <option value="Perempuan"
                                                                        {{ $item->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                                                        Perempuan
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <!-- Agama -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Agama
                                                                </label>
                                                                <select name="agama"
                                                                    class="form-select">
                                                                    <option value="">
                                                                        -- Pilih Agama --
                                                                    </option>
                                                                    <option value="Islam"
                                                                        {{ $item->agama == 'Islam' ? 'selected' : '' }}>
                                                                        Islam
                                                                    </option>
                                                                    <option value="Kristen"
                                                                        {{ $item->agama == 'Kristen' ? 'selected' : '' }}>
                                                                        Kristen
                                                                    </option>
                                                                    <option value="Katolik"
                                                                        {{ $item->agama == 'Katolik' ? 'selected' : '' }}>
                                                                        Katolik
                                                                    </option>
                                                                    <option value="Hindu"
                                                                        {{ $item->agama == 'Hindu' ? 'selected' : '' }}>
                                                                        Hindu
                                                                    </option>
                                                                    <option value="Buddha"
                                                                        {{ $item->agama == 'Buddha' ? 'selected' : '' }}>
                                                                        Buddha
                                                                    </option>
                                                                    <option value="Khonghucu"
                                                                        {{ $item->agama == 'Khonghucu' ? 'selected' : '' }}>
                                                                        Khonghucu
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            <!-- Username -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Username
                                                                </label>
                                                                <input type="text"
                                                                    name="username"
                                                                    class="form-control"
                                                                    value="{{ $item->user->username ?? '' }}"
                                                                    placeholder="Username">
                                                                <small class="text-muted">
                                                                    Username digunakan untuk login guru.
                                                                </small>
                                                            </div>
                                                            <!-- Password -->
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">
                                                                    Password Baru
                                                                </label>
                                                                <input type="password"
                                                                    name="password"
                                                                    class="form-control"
                                                                    minlength="6"
                                                                    placeholder="Kosongkan jika tidak ingin mengubah">
                                                                <small class="text-muted">
                                                                    Minimal 6 karakter. Kosongkan jika
                                                                    password tidak ingin diubah.
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            <i class="ti ti-x me-1"></i>
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                            class="btn btn-primary">
                                                            <i class="ti ti-device-floppy me-1"></i>
                                                            Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-users fs-2 d-block mb-2"></i>
                                                Belum ada data guru.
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
{{-- MODAL TAMBAH GURU --}}
{{-- ========================================================= --}}
<div class="modal fade"
     id="modalTambahGuru"
     tabindex="-1"
     aria-labelledby="modalTambahGuruLabel"
     aria-hidden="true">
<div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title"
                id="modalTambahGuruLabel">
                <i class="ti ti-user-plus me-1"></i>
                Tambah Guru
            </h5>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
            </button>
        </div>
        <form action="{{ route('admin.guru.store') }}"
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
            <div class="alert alert-info">
                    <i class="ti ti-info-circle me-1"></i>
                    Setelah data guru disimpan, sistem akan
                    <strong>otomatis membuat akun login guru.</strong>
                </div>
                <div class="row">
                    {{-- NAMA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Nama Lengkap
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>
                    {{-- NIP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            NIP
                        </label>
                        <input type="text"
                               name="nip"
                               class="form-control"
                               value="{{ old('nip') }}"
                               placeholder="Masukkan NIP">
                    </div>
                    {{-- EMAIL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Email
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email">
                    </div>
                    {{-- NO HP --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            No. HP
                        </label>
                        <input type="text"
                               name="no_hp"
                               class="form-control"
                               value="{{ old('no_hp') }}"
                               placeholder="08xxxxxxxxxx">
                    </div>
                    {{-- TANGGAL LAHIR --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Tanggal Lahir
                        </label>
                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control"
                               value="{{ old('tanggal_lahir') }}">
                    </div>
                    {{-- JENIS KELAMIN --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Jenis Kelamin
                        </label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">-- Pilih Jenis Kelamin --</option>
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
                    {{-- AGAMA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Agama
                        </label>
                        <select name="agama" class="form-select">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam"
                                {{ old('agama') == 'Islam' ? 'selected' : '' }}>
                                Islam
                            </option>
                            <option value="Kristen"
                                {{ old('agama') == 'Kristen' ? 'selected' : '' }}>
                                Kristen
                            </option>
                            <option value="Katolik"
                                {{ old('agama') == 'Katolik' ? 'selected' : '' }}>
                                Katolik
                            </option>
                            <option value="Hindu"
                                {{ old('agama') == 'Hindu' ? 'selected' : '' }}>
                                Hindu
                            </option>
                            <option value="Buddha"
                                {{ old('agama') == 'Buddha' ? 'selected' : '' }}>
                                Buddha
                            </option>
                            <option value="Khonghucu"
                                {{ old('agama') == 'Khonghucu' ? 'selected' : '' }}>
                                Khonghucu
                            </option>
                        </select>
                    </div>
                    {{-- USERNAME --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Username
                        </label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Kosongkan untuk otomatis">
                        <small class="text-muted">
                            Username akan dibuat otomatis jika dikosongkan.
                        </small>
                    </div>
                    {{-- PASSWORD --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Password
                        </label>
                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            minlength="6"
                            placeholder="Minimal 6 karakter">
                        <small class="text-muted">
                            Password minimal 6 karakter.
                            Jika dikosongkan, password akan dibuat otomatis.
                        </small>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit"
                        class="btn btn-primary">
                    <i class="ti ti-device-floppy me-1"></i>
                    Simpan Guru
                </button>
            </div>
        </form>
    </div>
</div>
</div>






{{-- ========================================================= --}}
{{-- SCRIPT --}}
{{-- ========================================================= ---}}


<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchGuru');
    const table = document.getElementById('tableGuru');
    if (!searchInput || !table) {
        return;
    }
    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display =
                text.includes(keyword) ? '' : 'none';
        });
    });
});
// ========================================================
// ========================================================
// ========================================================
document.addEventListener('DOMContentLoaded', function () {
    // =====================================================
    // KONFIRMASI DELETE
    // =====================================================
    const deleteForms = document.querySelectorAll('.form-hapus-guru');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const namaGuru = form.querySelector('button').dataset.nama || 'guru ini';
            Swal.fire({
                title: 'Hapus Data Guru?',
                html: `Apakah kamu yakin ingin menghapus data guru <strong>${namaGuru}</strong>?<br>
                    <small class="text-muted">
                        Data guru dan akun login yang terkait juga akan dihapus.
                    </small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="ti ti-trash me-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
    // =====================================================
    // TOASTIFY SUCCESS
    // =====================================================
    @if (session('success'))
        Toastify({
            text: "{{ session('success') }}",
            duration: 3500,
            gravity: "top",
            position: "right",
            close: true,
            stopOnFocus: true,
            style: {
                background: "#28a745",
                borderRadius: "8px",
                padding: "12px 18px"
            }
        }).showToast();
    @endif
    // =====================================================
    // TOASTIFY ERROR
    // =====================================================
    @if (session('error'))
        Toastify({
            text: "{{ session('error') }}",
            duration: 4000,
            gravity: "top",
            position: "right",
            close: true,
            stopOnFocus: true,
            style: {
                background: "#dc3545",
                borderRadius: "8px",
                padding: "12px 18px"
            }
        }).showToast();
    @endif
});

// =====================================================
// =====================================================
// =====================================================
document.addEventListener('DOMContentLoaded', function () {
    @if ($errors->any())
        const modalElement = document.getElementById('modalTambahGuru');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    @endif
});
</script>
// =====================================================
// MODAL TETAP TERBUKA KETIKA ADA ERROR
// =====================================================
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalGuru = document.getElementById('modalTambahGuru');
        if (modalGuru) {
            const modal = new bootstrap.Modal(modalGuru);
            modal.show();
        }
    });
</script>
@endif
@endsection