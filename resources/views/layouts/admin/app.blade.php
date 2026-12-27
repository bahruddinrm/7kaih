<!DOCTYPE html>
<html lang="en">
@include('layouts.admin.head')

<body class="layout-fixed">
    @include('layouts.admin.sidebar')

    <div class="layout-main">
        @include('layouts.admin.topbar')

        <main class="layout-content">
            @yield('content')
        </main>

        @include('layouts.admin.footer')
    </div>

    @include('layouts.admin.script')
</body>
</html>