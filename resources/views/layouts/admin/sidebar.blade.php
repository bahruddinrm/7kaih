<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="../dashboard/index.html" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
        <img src="{{ asset('template/siswa/dist/assets/images/logo.svg') }}" alt="" class="logo logo-lg" />
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">

        <li class="pc-item pc-caption">
          <label>Dashboard</label>
          <i class="ti ti-dashboard"></i>
        </li>
        <li class="pc-item">
          <a href="{{ route('admin.dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span>
          </a>
        </li>
        
        <li class="pc-item pc-caption">
          <label>Kelola</label>
          <i class="ti ti-dashboard"></i>
        </li>
        
        <li class="pc-item">
            <a href="{{ route('admin.pengguna') }}" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-user"></i>
                </span>
                <span class="pc-mtext">Pengguna</span>
            </a>
        </li>

        <li class="pc-item">
            <a href="{{ route('admin.guru.index') }}" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-id"></i>
                </span>
                <span class="pc-mtext">Guru</span>
            </a>
        </li>

        <li class="pc-item">
            <a href="{{ route('admin.siswa.index') }}" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-user-check"></i>
                </span>
                <span class="pc-mtext">Siswa</span>
            </a>
        </li>

        <li class="pc-item">
            <a href="{{ route('admin.orangtua.index') }}" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-user"></i>
                </span>
                <span class="pc-mtext">Orang Tua</span>
            </a>
        </li>

        <li class="pc-item">
            <a href="{{ route('admin.kelas.index') }}" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-school"></i>
                </span>
                <span class="pc-mtext">Kelas</span>
            </a>
        </li>
        
        <li class="pc-item pc-caption">
          <label>Log Out</label>
          <i class="ti ti-apps"></i>
        </li>
        <li class="pc-item">
            <a href="#" class="pc-link"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="pc-micon">
                    <i class="ti ti-logout"></i>
                </span>
                <span class="pc-mtext">Log Out</span>
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>

      </ul>
      <div class="w-100 text-center">
        <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
      </div>
    </div>
  </div>
</nav>