<!DOCTYPE html>
<html lang="en">
@include('layouts.guru.head')

<body class="layout-fixed">
    @include('layouts.guru.sidebar')

    <div class="layout-main">
        @include('layouts.guru.topbar')

        <main class="layout-content">
            @yield('content')
        </main>

        @include('layouts.guru.footer')
    </div>

    @include('layouts.guru.script')
</body>
</html>