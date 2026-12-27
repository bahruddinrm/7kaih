<!DOCTYPE html>
<html lang="en">
@include('layouts.orangtua.head')

<body class="layout-fixed">
    @include('layouts.orangtua.sidebar')

    <div class="layout-main">
        @include('layouts.orangtua.topbar')

        <main class="layout-content">
            @yield('content')
        </main>

        @include('layouts.orangtua.footer')
    </div>

    @include('layouts.orangtua.script')
</body>
</html>