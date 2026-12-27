<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | 7 KAIH</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/login/fonts/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template/login/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/login/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/login/css/style.css') }}">
    <style>
        .contents .container{
            height:100%;
        }
        .contents .row{
            min-height:100vh;
        }
        html,
        body{
            font-family: 'Roboto', sans-serif;
            background:#f5f6fa;
            height:100%;
        }
        .contents{
            min-height:100vh;
            display:flex;
            align-items:center;
            min-height:100vh;
        }
        .login-card{
            border:none;
            border-radius:15px;
            box-shadow:0 15px 35px rgba(0,0,0,.1);
        }
        .logo{
            width:90px;
        }
        .btn-login{
            border-radius:10px;
            padding:12px;
            font-weight:600;
        }
        .form-control,
        .custom-select{
            height:48px;
            border-radius:10px;
        }
        .bg{
            background-size:cover !important;
            background-position:center !important;
        }
    </style>
</head>
<body>
<div class="d-lg-flex half">
    <!-- Background -->
    <div class="bg order-1 order-md-2"
         style="background-image:url('{{ asset('template/login/images/7kaih.png') }}');">
    </div>

    <!-- Login -->
    <div class="contents order-2 order-md-1 d-flex align-items-center">
        <div class="container h-100">
            <div class="row h-100 justify-content-center align-items-center">
                <div class="col-lg-8 col-md-10">

                    <!-- Header -->
                    <div class="text-center mb-4">
                        <img src="{{ asset('template/login/images/logo_spensa.png') }}"
                             class="logo mb-3">

                        <h2 class="font-weight-bold">7 KAIH</h2>

                        <p class="text-muted">
                            Sistem Jurnal 7 Kebiasaan Anak Indonesia Hebat
                        </p>
                    </div>

                    <!-- Login Card -->
                    <div class="card login-card">
                        <div class="card-body p-4">

                            <form method="POST" action="{{ route('login.process') }}">
                                @csrf

                                <!-- Pesan Error Login -->
                                @if ($errors->has('login'))
                                    <div class="alert alert-danger alert-dismissible fade show"
                                         role="alert">
                                        <strong>Login Gagal!</strong><br>
                                        {{ $errors->first('login') }}

                                        <button type="button"
                                                class="close"
                                                data-dismiss="alert"
                                                aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif

                                <!-- Pesan Error Validasi -->
                                @if ($errors->any() && !$errors->has('login'))
                                    <div class="alert alert-danger" role="alert">
                                        <strong>Periksa kembali data Anda.</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Username -->
                                <div class="form-group">
                                    <label>Username</label>
                                    <input
                                        type="text"
                                        name="username"
                                        class="form-control @error('username') is-invalid @enderror"
                                        placeholder="Masukkan Username"
                                        value="{{ old('username') }}"
                                        autocomplete="username"
                                        required>

                                    @error('username')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="form-group">
                                    <label>Password</label>
                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Masukkan Password"
                                        autocomplete="current-password"
                                        required>
                                </div>

                                <!-- Role -->
                                <div class="form-group">
                                    <label>Login Sebagai</label>
                                    <select
                                        name="role"
                                        class="custom-select @error('role') is-invalid @enderror"
                                        required>

                                        <option value="">-- Pilih Role --</option>

                                        <option value="admin"
                                            {{ old('role') == 'admin' ? 'selected' : '' }}>
                                            Admin
                                        </option>

                                        <option value="guru"
                                            {{ old('role') == 'guru' ? 'selected' : '' }}>
                                            Guru
                                        </option>

                                        <option value="siswa"
                                            {{ old('role') == 'siswa' ? 'selected' : '' }}>
                                            Siswa
                                        </option>

                                        <option value="orang_tua"
                                            {{ old('role') == 'orang_tua' ? 'selected' : '' }}>
                                            Orang Tua
                                        </option>
                                    </select>

                                    @error('role')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Tombol Login -->
                                <button
                                    type="submit"
                                    class="btn btn-primary btn-block btn-login">
                                    Login
                                </button>

                            </form>

                            <!-- Informasi Bantuan -->
                            <div class="alert alert-info mt-4 mb-0" role="note">
                                <strong>💡 Tidak bisa login?</strong>
                                <ul class="mb-0 mt-2 pl-3">
                                    <li>Pastikan username dan password sudah benar.</li>
                                    <li>Pilih jenis akun sesuai dengan akun yang terdaftar.</li>
                                    <li>Jika lupa password atau akun tidak dapat digunakan,
                                        silakan hubungi admin sekolah.</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-4 text-muted">
                        © {{ date('Y') }} SMP Negeri 1 Pekalongan
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('template/login/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('template/login/js/popper.min.js') }}"></script>
<script src="{{ asset('template/login/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('template/login/js/main.js') }}"></script>

</body>
</html>