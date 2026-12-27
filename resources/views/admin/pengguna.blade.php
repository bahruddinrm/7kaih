@extends('layouts.admin.app')
@section('title', 'Dashboard Admin')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <div class="row">
        <div class="container-fluid">

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Data belum dapat disimpan.</strong>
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
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Berhasil!</strong>
                {{ session('success') }}
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif
        
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Data Pengguna</h4>
                            <small class="text-muted">Kelola seluruh pengguna sistem</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0">
                
                
                <div class="card-body">
                    <!-- Nav Pills -->
                    <ul class="nav nav-pills mb-4" id="pengguna-tab" role="tablist">
                        <li class="nav-item me-2" role="presentation">
                            <button class="nav-link active"
                                id="guru-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#guru"
                                type="button">
                                Guru
                            </button>
                        </li>
                        <li class="nav-item me-2" role="presentation">
                            <button class="nav-link"
                                id="siswa-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#siswa"
                                type="button">
                                Siswa
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link"
                                id="ortu-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#ortu"
                                type="button">
                                Orang Tua
                            </button>
                        </li>
                    </ul>
                    <!-- Isi Tab -->
                    <div class="tab-content">
                        <!-- Guru -->
                        <div class="tab-pane fade show active" id="guru">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="60">No</th>
                                            <th>Nama</th>
                                            <th>NIP</th>
                                            <th>Email</th>
                                            <th>Tanggal Lahir</th>
                                            <th>No HP</th>
                                            {{-- <th width="140">Aksi</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($guru ?? [] as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                {{-- Nama dari tabel users --}}
                                                <td>{{ $item->user?->nama ?? '-' }}</td>

                                                {{-- NIP dari tabel guru --}}
                                                <td>{{ $item->nip ?? '-' }}</td>

                                                {{-- Email dari tabel users --}}
                                                <td>{{ $item->user?->email ?? '-' }}</td>

                                                {{-- Tanggal lahir dari tabel guru --}}
                                                <td>
                                                    {{ $item->tanggal_lahir
                                                        ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y')
                                                        : '-' }}
                                                </td>

                                                {{-- Nomor HP dari tabel users --}}
                                                <td>{{ $item->user?->no_hp ?? '-' }}</td>

                                                {{-- <td>
                                                    <button type="button"
                                                            class="btn btn-warning btn-sm"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditGuru{{ $item->id }}">
                                                        <i class="ti ti-edit"></i>
                                                    </button>

                                                    <form action="#"
                                                        method="POST"
                                                        class="d-inline form-hapus-guru">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm btn-hapus-guru"
                                                                data-nama="{{ $item->user?->nama ?? '-' }}"
                                                                title="Hapus Guru">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </td> --}}
                                            </tr>
                                                <!-- Modal Edit Guru -->
                                                <div class="modal fade"
                                                    id="modalEditGuru{{ $item->id }}"
                                                    tabindex="-1"
                                                    aria-labelledby="modalEditGuruLabel{{ $item->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <!-- HEADER -->
                                                            <div class="modal-header">
                                                                <div>
                                                                    <h5 class="modal-title"
                                                                        id="modalEditGuruLabel{{ $item->id }}">
                                                                        Edit Data Guru
                                                                    </h5>
                                                                    <small class="text-muted">
                                                                        Perbarui informasi guru
                                                                    </small>
                                                                </div>
                                                                <button type="button"
                                                                        class="btn-close"
                                                                        data-bs-dismiss="modal">
                                                                </button>
                                                            </div>
                                                            <!-- FORM -->
                                                            <form action="
                                                            {{-- {{ route('admin.pengguna.guru.update', $item->id) }} --}}
                                                             "
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <!-- NAMA -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Nama Lengkap
                                                                                <span class="text-danger">*</span>
                                                                            </label>
                                                                            <input type="text"
                                                                                name="nama"
                                                                                class="form-control"
                                                                                value="{{ old('nama', $item->nama) }}"
                                                                                required>
                                                                        </div>
                                                                        <!-- NIP -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                NIP
                                                                                <span class="text-danger">*</span>
                                                                            </label>
                                                                            <input type="text"
                                                                                name="nip"
                                                                                class="form-control"
                                                                                value="{{ old('nip', $item->nip) }}">
                                                                        </div>
                                                                        <!-- EMAIL -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Email
                                                                            </label>
                                                                            <input type="email"
                                                                                name="email"
                                                                                class="form-control"
                                                                                value="{{ old('email', $item->email) }}"
                                                                                placeholder="Masukkan email">
                                                                        </div>
                                                                        <!-- TANGGAL LAHIR -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Tanggal Lahir
                                                                            </label>
                                                                            <input type="date"
                                                                                name="tanggal_lahir"
                                                                                class="form-control"
                                                                                value="{{ old('tanggal_lahir', $item->tanggal_lahir) }}"
                                                                                placeholder="Masukkan tanggal lahir">
                                                                        </div>
                                                                        <!-- NO HP -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                No. HP
                                                                            </label>
                                                                            <input type="text"
                                                                                name="no_hp"
                                                                                class="form-control"
                                                                                value="{{ old('no_hp', $item->no_hp) }}"
                                                                                placeholder="08xxxxxxxxxx">
                                                                        </div>
                                                                        <!-- JENIS KELAMIN -->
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
                                                                                    {{ old('jenis_kelamin', $item->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                                                                    Laki-laki
                                                                                </option>
                                                                                <option value="Perempuan"
                                                                                    {{ old('jenis_kelamin', $item->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                                                                    Perempuan
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                        <!-- AGAMA -->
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
                                                                                <option value="Islam"
                                                                                    {{ old('agama', $item->agama) == 'Islam' ? 'selected' : '' }}>
                                                                                    Islam
                                                                                </option>
                                                                                <option value="Kristen"
                                                                                    {{ old('agama', $item->agama) == 'Kristen' ? 'selected' : '' }}>
                                                                                    Kristen
                                                                                </option>
                                                                                <option value="Katolik"
                                                                                    {{ old('agama', $item->agama) == 'Katolik' ? 'selected' : '' }}>
                                                                                    Katolik
                                                                                </option>
                                                                                <option value="Hindu"
                                                                                    {{ old('agama', $item->agama) == 'Hindu' ? 'selected' : '' }}>
                                                                                    Hindu
                                                                                </option>
                                                                                <option value="Buddha"
                                                                                    {{ old('agama', $item->agama) == 'Buddha' ? 'selected' : '' }}>
                                                                                    Buddha
                                                                                </option>
                                                                                <option value="Khonghucu"
                                                                                    {{ old('agama', $item->agama) == 'Khonghucu' ? 'selected' : '' }}>
                                                                                    Khonghucu
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                        <!-- USERNAME -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Username
                                                                                <span class="text-danger">*</span>
                                                                            </label>
                                                                            <input type="text"
                                                                                name="username"
                                                                                class="form-control"
                                                                                value="{{ old('username', $item->username) }}"
                                                                                required>
                                                                        </div>
                                                                        <!-- PASSWORD -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Password Baru
                                                                            </label>
                                                                            <input type="password"
                                                                                name="password"
                                                                                class="form-control"
                                                                                placeholder="Kosongkan jika tidak ingin mengubah">
                                                                            <small class="text-muted">
                                                                                Kosongkan jika password tidak ingin diubah.
                                                                            </small>
                                                                        </div>
                                                                        <!-- KONFIRMASI PASSWORD -->
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">
                                                                                Konfirmasi Password Baru
                                                                            </label>
                                                                            <input type="password"
                                                                                name="password_confirmation"
                                                                                class="form-control"
                                                                                placeholder="Ulangi password baru">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- FOOTER -->
                                                                <div class="modal-footer">
                                                                    <button type="button"
                                                                            class="btn btn-light"
                                                                            data-bs-dismiss="modal">
                                                                        Batal
                                                                    </button>
                                                                    <button type="submit"
                                                                            class="btn btn-primary">
                                                                        <i class="ti ti-device-floppy me-1"></i>
                                                                        Update Guru
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Belum ada data guru
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Siswa -->
                        <div class="tab-pane fade" id="siswa">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="60">No</th>
                                            <th>Nama</th>
                                            <th>NISN</th>
                                            <th>Kelas</th>
                                            <th>Tanggal Lahir</th>
                                            {{-- <th width="140">Aksi</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($siswa ?? [] as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                {{-- Nama dari tabel users --}}
                                                <td>{{ $item->nama ?? '-' }}</td>

                                                {{-- NISN dari tabel siswa --}}
                                                <td>{{ $item->siswa?->nisn ?? '-' }}</td>

                                                {{-- Kelas dari relasi kelas --}}
                                                <td>{{ $item->siswa?->kelas?->nama_kelas ?? '-' }}</td>

                                                {{-- Tanggal lahir dari tabel siswa --}}
                                                <td>
                                                    {{ $item->siswa?->tanggal_lahir
                                                        ? \Carbon\Carbon::parse($item->siswa->tanggal_lahir)->format('d-m-Y')
                                                        : '-' }}
                                                </td>

                                                {{-- <td>
                                                    <button type="button"
                                                            class="btn btn-warning btn-sm btn-edit-siswa"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditSiswa"
                                                            data-id="{{ $item->id }}"
                                                            data-nama="{{ $item->nama }}"
                                                            data-nisn="{{ $item->siswa?->nisn }}"
                                                            data-tanggal-lahir="{{ $item->siswa?->tanggal_lahir }}"
                                                            data-kelas-id="{{ $item->kelas_id }}"
                                                            data-jenis-kelamin="{{ $item->siswa?->jenis_kelamin }}"
                                                            data-agama="{{ $item->siswa?->agama }}"
                                                            title="Edit Siswa">
                                                        <i class="ti ti-edit"></i>
                                                    </button>

                                                    <form action="#"
                                                        method="POST"
                                                        class="d-inline form-hapus-siswa">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm btn-hapus-siswa"
                                                                data-nama="{{ $item->nama }}"
                                                                data-nisn="{{ $item->siswa?->nisn }}"
                                                                title="Hapus Siswa">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </td> --}}
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    Belum ada data siswa.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <!-- ========================================= -->
                                <!-- MODAL EDIT SISWA -->
                                <!-- ========================================= -->
                                <div class="modal fade"
                                    id="modalEditSiswa"
                                    tabindex="-1"
                                    aria-labelledby="modalEditSiswaLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <!-- Header -->
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="modalEditSiswaLabel">
                                                    <i class="ti ti-user-edit me-2"></i>
                                                    Edit Data Siswa
                                                </h5>
                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                </button>
                                            </div>
                                            <!-- Form -->
                                            <form id="formEditSiswa"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="alert alert-info">
                                                        <i class="ti ti-info-circle me-1"></i>
                                                        Username siswa menggunakan NISN.
                                                        Password menggunakan tanggal lahir
                                                        dengan format <strong>ddmmyyyy</strong>.
                                                        <br>
                                                        <small>
                                                            Jika NISN atau tanggal lahir diubah,
                                                            akun orang tua juga akan diperbarui.
                                                        </small>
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
                                                                id="editNamaSiswa"
                                                                class="form-control"
                                                                required>
                                                        </div>
                                                        <!-- NISN -->
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">
                                                                NISN
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text"
                                                                name="nisn"
                                                                id="editNisnSiswa"
                                                                class="form-control"
                                                                required>
                                                        </div>
                                                        <!-- Tanggal Lahir -->
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">
                                                                Tanggal Lahir
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="date"
                                                                name="tanggal_lahir"
                                                                id="editTanggalLahirSiswa"
                                                                class="form-control"
                                                                required>
                                                        </div>
                                                        <!-- Kelas -->
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">
                                                                Kelas
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <select name="kelas_id"
                                                                    id="editKelasSiswa"
                                                                    class="form-select"
                                                                    required>
                                                                <option value="">
                                                                    -- Pilih Kelas --
                                                                </option>
                                                                {{-- @foreach($kelas as $itemKelas)
                                                                    <option value="{{ $itemKelas->id }}">
                                                                        {{ $itemKelas->nama_kelas }}
                                                                    </option>
                                                                @endforeach --}}
                                                            </select>
                                                        </div>
                                                        <!-- Jenis Kelamin -->
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">
                                                                Jenis Kelamin
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <select name="jenis_kelamin"
                                                                    id="editJenisKelaminSiswa"
                                                                    class="form-select"
                                                                    required>
                                                                <option value="">
                                                                    -- Pilih Jenis Kelamin --
                                                                </option>
                                                                <option value="Laki-laki">
                                                                    Laki-laki
                                                                </option>
                                                                <option value="Perempuan">
                                                                    Perempuan
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <!-- Agama -->
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">
                                                                Agama
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <select name="agama"
                                                                    id="editAgamaSiswa"
                                                                    class="form-select"
                                                                    required>
                                                                <option value="">
                                                                    -- Pilih Agama --
                                                                </option>
                                                                <option value="Islam">
                                                                    Islam
                                                                </option>
                                                                <option value="Kristen">
                                                                    Kristen
                                                                </option>
                                                                <option value="Katolik">
                                                                    Katolik
                                                                </option>
                                                                <option value="Hindu">
                                                                    Hindu
                                                                </option>
                                                                <option value="Buddha">
                                                                    Buddha
                                                                </option>
                                                                <option value="Khonghucu">
                                                                    Khonghucu
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Footer -->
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
                            </div>
                        </div>
                        <!-- Orang Tua -->
                        <div class="tab-pane fade" id="ortu">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="60">No</th>
                                            <th>Nama Orang Tua</th>
                                            <th>Nama Murid</th>
                                            <th>No HP</th>
                                            <th>Username</th>
                                            {{-- <th width="140">Aksi</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($orangTua ?? [] as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                {{-- Nama orang tua dari tabel users --}}
                                                <td>{{ $item->nama ?? '-' }}</td>
                                                
                                                {{-- Nama siswa melalui profil orang tua --}}
                                                <td>{{ $item->orangTua?->siswa?->user?->nama ?? '-' }}</td>
                                                
                                                {{-- No HP dari tabel users --}}
                                                <td>{{ $item->no_hp ?? '-' }}</td>
                                                
                                                {{-- Username dari tabel users --}}
                                                <td>{{ $item->username ?? '-' }}</td>

                                                {{-- <td>
                                                    <a href="#"
                                                    class="btn btn-warning btn-sm"
                                                    title="Edit orang tua">
                                                        <i class="ti ti-edit"></i>
                                                    </a>

                                                    <form action="#"
                                                        method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="return confirm('Hapus pengguna?')">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </form>
                                                </td> --}}
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    Belum ada data orang tua.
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
    </div>
</div>

<!-- Modal Tambah Pengguna -->
<div class="modal fade"
     id="modalTambahPengguna"
     tabindex="-1"
     aria-labelledby="modalTambahPenggunaLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="
            {{-- {{ route('admin.pengguna.store') }} --}}
             "
                  method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"
                        id="modalTambahPenggunaLabel">
                        <i class="ti ti-user-plus me-2"></i>
                        Tambah Pengguna
                    </h5>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <!-- ================================= -->
                    <!-- PILIH ROLE -->
                    <!-- ================================= -->
                    <div class="mb-4">
                        <label for="role" class="form-label">
                            Role Pengguna
                            <span class="text-danger">*</span>
                        </label>
                        <select name="role"
                                id="role"
                                class="form-select"
                                required
                                onchange="ubahFormPengguna()">
                            <option value="">
                                -- Pilih Role --
                            </option>
                            <option value="guru">
                                Guru
                            </option>
                            <option value="siswa">
                                Siswa
                            </option>
                        </select>
                    </div>
                    <!-- ================================= -->
                    <!-- FORM GURU -->
                    <!-- ================================= -->
                    <div id="formGuru" style="display: none;">
                        <div class="alert alert-primary d-flex align-items-center">
                            <i class="ti ti-school me-2 fs-4"></i>
                            <div>
                                <strong>Data Guru</strong>
                                <br>
                                <small>
                                    Lengkapi data guru yang akan ditambahkan.
                                </small>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Nama -->
                            <div class="col-md-6 mb-3">
                                <label for="namaGuru" class="form-label">
                                    Nama Lengkap
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nama"
                                       id="namaGuru"
                                       class="form-control"
                                       placeholder="Masukkan nama lengkap">
                            </div>
                            <!-- NIP -->
                            <div class="col-md-6 mb-3">
                                <label for="nipGuru" class="form-label">
                                    NIP
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nip"
                                       id="nipGuru"
                                       class="form-control"
                                       placeholder="Masukkan NIP">
                            </div>
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="emailGuru" class="form-label">
                                    Email
                                </label>
                                <input type="email"
                                       name="email"
                                       id="emailGuru"
                                       class="form-control"
                                       placeholder="Masukkan email">
                            </div>
                            <!-- No HP -->
                            <div class="col-md-6 mb-3">
                                <label for="noHpGuru" class="form-label">
                                    No. HP
                                </label>
                                <input type="text"
                                       name="no_hp"
                                       id="noHpGuru"
                                       class="form-control"
                                       placeholder="Masukkan nomor HP">
                            </div>
                            <!-- Jenis Kelamin -->
                            <div class="col-md-6 mb-3">
                                <label for="jenisKelaminGuru" class="form-label">
                                    Jenis Kelamin
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="jenis_kelamin"
                                        id="jenisKelaminGuru"
                                        class="form-select">
                                    <option value="">
                                        -- Pilih Jenis Kelamin --
                                    </option>
                                    <option value="Laki-laki">
                                        Laki-laki
                                    </option>
                                    <option value="Perempuan">
                                        Perempuan
                                    </option>
                                </select>
                            </div>
                            <!-- Agama -->
                            <div class="col-md-6 mb-3">
                                <label for="agamaGuru" class="form-label">
                                    Agama
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="agama"
                                        id="agamaGuru"
                                        class="form-select">
                                    <option value="">
                                        -- Pilih Agama --
                                    </option>
                                    <option value="Islam">
                                        Islam
                                    </option>
                                    <option value="Kristen">
                                        Kristen
                                    </option>
                                    <option value="Katolik">
                                        Katolik
                                    </option>
                                    <option value="Hindu">
                                        Hindu
                                    </option>
                                    <option value="Buddha">
                                        Buddha
                                    </option>
                                    <option value="Khonghucu">
                                        Khonghucu
                                    </option>
                                </select>
                            </div>
                            <!-- Username -->
                            <div class="col-md-6 mb-3">
                                <label for="usernameGuru" class="form-label">
                                    Username
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="username"
                                       id="usernameGuru"
                                       class="form-control"
                                       placeholder="Username guru">
                            </div>
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="passwordGuru" class="form-label">
                                    Password
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="password"
                                       name="password"
                                       id="passwordGuru"
                                       class="form-control"
                                       placeholder="Minimal 6 karakter">
                            </div>
                        </div>
                    </div>
                    <!-- ================================= -->
                    <!-- FORM SISWA -->
                    <!-- ================================= -->
                    <div id="formSiswa" style="display: none;">
                        <div class="alert alert-success d-flex align-items-center">
                            <i class="ti ti-user me-2 fs-4"></i>
                            <div>
                                <strong>Data Siswa</strong>
                                <br>
                                <small>
                                    Lengkapi data siswa.
                                    Akun login akan dibuat otomatis.
                                </small>
                            </div>
                        </div>
                        <div class="row">
                            <!-- Nama -->
                            <div class="col-md-6 mb-3">
                                <label for="namaSiswa" class="form-label">
                                    Nama Lengkap
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nama"
                                       id="namaSiswa"
                                       class="form-control"
                                       placeholder="Masukkan nama lengkap">
                            </div>
                            <!-- NISN -->
                            <div class="col-md-6 mb-3">
                                <label for="nisnSiswa" class="form-label">
                                    NISN
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nisn"
                                       id="nisnSiswa"
                                       class="form-control"
                                       placeholder="Masukkan NISN">
                                <small class="text-muted">
                                    NISN otomatis menjadi username.
                                </small>
                            </div>
                            <!-- Tanggal Lahir -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggalLahirSiswa"
                                       class="form-label">
                                    Tanggal Lahir
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       name="tanggal_lahir"
                                       id="tanggalLahirSiswa"
                                       class="form-control">
                                <small class="text-muted">
                                    Tanggal lahir otomatis menjadi password
                                    dengan format ddmmyyyy.
                                </small>
                            </div>
                            <!-- Kelas -->
                            <div class="col-md-6 mb-3">
                                <label for="kelasSiswa"
                                       class="form-label">
                                    Kelas
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="kelas_id"
                                        id="kelasSiswa"
                                        class="form-select">
                                    <option value="">
                                        -- Pilih Kelas --
                                    </option>
                                    {{-- @foreach($kelas as $itemKelas)
                                        <option value="{{ $itemKelas->id }}">
                                            {{ $itemKelas->nama_kelas }}
                                        </option>
                                    @endforeach --}}
                                </select>
                            </div>
                            <!-- Jenis Kelamin -->
                            <div class="col-md-6 mb-3">
                                <label for="jenisKelaminSiswa"
                                       class="form-label">
                                    Jenis Kelamin
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="jenis_kelamin"
                                        id="jenisKelaminSiswa"
                                        class="form-select">
                                    <option value="">
                                        -- Pilih Jenis Kelamin --
                                    </option>
                                    <option value="Laki-laki">
                                        Laki-laki
                                    </option>
                                    <option value="Perempuan">
                                        Perempuan
                                    </option>
                                </select>
                            </div>
                            <!-- Agama -->
                            <div class="col-md-6 mb-3">
                                <label for="agamaSiswa"
                                       class="form-label">
                                    Agama
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="agama"
                                        id="agamaSiswa"
                                        class="form-select">
                                    <option value="">
                                        -- Pilih Agama --
                                    </option>
                                    <option value="Islam">
                                        Islam
                                    </option>
                                    <option value="Kristen">
                                        Kristen
                                    </option>
                                    <option value="Katolik">
                                        Katolik
                                    </option>
                                    <option value="Hindu">
                                        Hindu
                                    </option>
                                    <option value="Buddha">
                                        Buddha
                                    </option>
                                    <option value="Khonghucu">
                                        Khonghucu
                                    </option>
                                </select>
                            </div>
                        </div>
                        <!-- Informasi Akun -->
                        <div class="alert alert-info mt-2 mb-0">
                            <div class="d-flex">
                                <i class="ti ti-info-circle me-2 fs-4"></i>
                                <div>
                                    <strong>
                                        Akun Login Otomatis
                                    </strong>
                                    <div class="mt-1">
                                        <small>
                                            <strong>Username:</strong>
                                            NISN siswa
                                        </small>
                                        <br>
                                        <small>
                                            <strong>Password:</strong>
                                            tanggal lahir
                                            (<code>ddmmyyyy</code>)
                                        </small>
                                        <br>
                                        <small>
                                            Akun orang tua juga dibuat
                                            otomatis.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ================================= -->
                <!-- FOOTER -->
                <!-- ================================= -->
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn btn-primary">
                        <i class="ti ti-device-floppy me-1"></i>
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /* =====================================================
       FORM TAMBAH PENGGUNA
       ===================================================== */
    window.ubahFormPengguna = function () {
        const role = document.getElementById('role');
        if (!role) {
            return;
        }
        const formGuru = document.getElementById('formGuru');
        const formSiswa = document.getElementById('formSiswa');
        if (!formGuru || !formSiswa) {
            return;
        }
        const guruInputs =
            formGuru.querySelectorAll('input, select, textarea');
        const siswaInputs =
            formSiswa.querySelectorAll('input, select, textarea');
        // Sembunyikan form Guru
        formGuru.style.display = 'none';
        guruInputs.forEach(function (input) {
            input.disabled = true;
        });
        // Sembunyikan form Siswa
        formSiswa.style.display = 'none';
        siswaInputs.forEach(function (input) {
            input.disabled = true;
        });
        // Tampilkan form Guru
        if (role.value === 'guru') {
            formGuru.style.display = 'block';
            guruInputs.forEach(function (input) {
                input.disabled = false;
            });
        }
        // Tampilkan form Siswa
        if (role.value === 'siswa') {
            formSiswa.style.display = 'block';
            siswaInputs.forEach(function (input) {
                input.disabled = false;
            });
        }
    };
    /* =====================================================
        UBAH FORM PENGGUNA
       ===================================================== */
    function ubahFormPengguna() {
        const role = document.getElementById('role').value;
        const formGuru = document.getElementById('formGuru');
        const formSiswa = document.getElementById('formSiswa');
        // Sembunyikan semua form
        formGuru.style.display = 'none';
        formSiswa.style.display = 'none';
        // Guru
        if (role === 'guru') {
            formGuru.style.display = 'block';
        }
        // Siswa
        if (role === 'siswa') {
            formSiswa.style.display = 'block';
        }
    }
    /* =====================================================
       DELETE GURU - SWEETALERT
       ===================================================== */
    const formHapusGuru =
        document.querySelectorAll('.form-hapus-guru');
    formHapusGuru.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const tombol =
                form.querySelector('.btn-hapus-guru');
            if (!tombol) {
                return;
            }
            const nama =
                tombol.getAttribute('data-nama');
            Swal.fire({
                title: 'Hapus Data Guru?',
                text:
                    `Apakah Anda yakin ingin menghapus ${nama}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText:
                    '<i class="ti ti-trash"></i> Ya, Hapus',
                cancelButtonText:
                    '<i class="ti ti-x"></i> Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
    /* =====================================================
       DELETE SISWA - SWEETALERT
       ===================================================== */
    const formHapusSiswa =
        document.querySelectorAll('.form-hapus-siswa');

    formHapusSiswa.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const tombol =
                form.querySelector('.btn-hapus-siswa');
            if (!tombol) {
                return;
            }
            const nama =
                tombol.getAttribute('data-nama');
            const nisn =
                tombol.getAttribute('data-nisn');
            Swal.fire({
                title: 'Hapus Data Siswa?',
                html: `
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus
                        <strong>${nama}</strong>?
                    </p>
                    <div class="alert alert-warning text-start mb-0">
                        <i class="ti ti-alert-triangle me-1"></i>
                        <strong>Perhatian!</strong>
                        <br>
                        Menghapus siswa juga akan menghapus
                        akun orang tua yang terkait.
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText:
                    '<i class="ti ti-trash"></i> Ya, Hapus',
                cancelButtonText:
                    '<i class="ti ti-x"></i> Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
    /* =====================================================
       EDIT SISWA
       ===================================================== */
    const tombolEditSiswa =
        document.querySelectorAll('.btn-edit-siswa');
    const formEditSiswa =
        document.getElementById('formEditSiswa');
    if (formEditSiswa) {
        tombolEditSiswa.forEach(function (button) {
            button.addEventListener('click', function () {
                const id =
                    this.dataset.id;
                const nama =
                    this.dataset.nama;
                const nisn =
                    this.dataset.nisn;
                const tanggalLahir =
                    this.dataset.tanggalLahir;
                const kelasId =
                    this.dataset.kelasId;
                const jenisKelamin =
                    this.dataset.jenisKelamin;
                const agama =
                    this.dataset.agama;
                /* ===============================
                   ISI DATA KE MODAL
                   =============================== */
                const inputNama =
                    document.getElementById('editNamaSiswa');
                const inputNisn =
                    document.getElementById('editNisnSiswa');
                const inputTanggalLahir =
                    document.getElementById(
                        'editTanggalLahirSiswa'
                    );
                const inputKelas =
                    document.getElementById(
                        'editKelasSiswa'
                    );
                const inputJenisKelamin =
                    document.getElementById(
                        'editJenisKelaminSiswa'
                    );
                const inputAgama =
                    document.getElementById(
                        'editAgamaSiswa'
                    );
                if (inputNama) {
                    inputNama.value = nama;
                }
                if (inputNisn) {
                    inputNisn.value = nisn;
                }
                if (inputTanggalLahir) {
                    inputTanggalLahir.value =
                        tanggalLahir;
                }
                if (inputKelas) {
                    inputKelas.value =
                        kelasId;
                }
                if (inputJenisKelamin) {
                    inputJenisKelamin.value =
                        jenisKelamin;
                }
                if (inputAgama) {
                    inputAgama.value =
                        agama;
                }
                /* ===============================
                   SET ACTION FORM
                   =============================== */
                formEditSiswa.action =
                    `/admin/pengguna/siswa/${id}`;
            });
        });
    }
    /* =====================================================
       SWEETALERT SUCCESS
       ===================================================== */
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: @json(session('success')),
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6',
            timer: 2500,
            timerProgressBar: true
        });
    @endif
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection