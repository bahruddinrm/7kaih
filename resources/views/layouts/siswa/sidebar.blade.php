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
          <a href="{{ route('siswa.dashboard') }}" class="pc-link"
            ><span class="pc-micon"><i class="ti ti-dashboard"></i></span><span class="pc-mtext">Dashboard</span></a
          >
        </li>
        <li class="pc-item pc-caption">
            <label>Rekap Jurnal</label>
            <i class="ti ti-apps"></i>
        </li>
        <li class="pc-item pc-hasmenu">
            <a href="#!" class="pc-link">
                <span class="pc-micon">
                    <i class="ti ti-notebook"></i>
                </span>
                <span class="pc-mtext">Rekap Jurnal 7 KAIH</span>
                <span class="pc-arrow">
                    <i class="ti ti-chevron-right"></i>
                </span>
            </a>
            <ul class="pc-submenu">
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapbangunpagi') }}">
                        Bangun Pagi
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapberibadah') }}">
                        Beribadah
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapberolahraga') }}">
                        Berolahraga
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapmakansehatdanbergizi') }}">
                        Makan Sehat dan Bergizi
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapkebiasaanbelajar') }}">
                        Kebiasaan Belajar
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekapbermasyarakat') }}">
                        Bermasyarakat
                    </a>
                </li>
                <li class="pc-item">
                    <a class="pc-link" href="{{ route('siswa.rekaptidurlebihawal') }}">
                        Tidur Lebih Awal
                    </a>
                </li>
            </ul>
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