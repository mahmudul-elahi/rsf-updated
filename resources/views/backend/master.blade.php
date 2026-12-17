<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title', 'Admin') · {{ $settings['site_name'] ?? 'RSF Israel' }} Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    @include('backend.layout.style')
    @yield('style')
</head>

<body>

    @include('backend.layout.sidenav')

    <main class="content">

        @include('backend.layout.header')

        @yield('content')

        @include('backend.layout.footer')
    </main>

    @include('backend.layout.script')
    @include('backend.layout.flash')
    @yield('script')
    @stack('scripts')


</body>

</html>
