<!DOCTYPE html>
<html lang="id">

<head>
    @include('landing.layouts.partials.head')

    @stack('css')
</head>

<body>

    @include('landing.layouts.partials.header')

    @yield('content')

    @include('landing.layouts.partials.footer')

    @include('landing.layouts.partials.scripts')

    @stack('scripts')

</body>

</html>
