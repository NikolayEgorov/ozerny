<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />

        @section('layout-styles')
            <link href="{{ asset('assets/css/bootstrap-5.3.9.min.css') }}" rel="stylesheet">
        @show

        <title>@lang('Озерний Рай') | @section('page-title') @lang('Сервіс') @show</title>
    </head>
    <body>
        @section('navbar') @include('partials.admin-navbar') @show

        @yield('content')
        @yield('footer')

        @section('layout-scripts')
            <script src="{{ asset('assets/js/bootstrap-5.3.9.min.js') }}"></script>
        @endsection
    </body>
</html>
