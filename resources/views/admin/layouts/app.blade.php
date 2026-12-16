<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.layouts.partials.head')
    @stack('styles')
</head>

<body id="body" class="dark-sidebar">

    @include('admin.layouts.partials.sidebar')

    @include('admin.layouts.partials.header')

    <div class="page-wrapper">
        <div class="page-content-tab">

            <div class="container-fluid">
                @yield('content')
            </div>

            @include('admin.layouts.partials.appearance')

            @include('admin.layouts.partials.footer')

        </div>
    </div>

    @include('admin.layouts.partials.scripts')

    @stack('scripts')

</body>

</html>
