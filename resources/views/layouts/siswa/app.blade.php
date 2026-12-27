<!DOCTYPE html>
<html lang="en">
@include('layouts.siswa.head')

<body class="layout-fixed">
    @include('layouts.siswa.sidebar')

    <div class="layout-main">
        @include('layouts.siswa.topbar')

        <main class="layout-content">
            @yield('content')
        </main>

        @include('layouts.siswa.footer')
    </div>

    @include('layouts.siswa.script')
</body>
</html>