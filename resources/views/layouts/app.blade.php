<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <title>@lang('Озерний Рай') | @yield('page-title')</title>

        @section('layout-styles')
            <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">

            <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
            <noscript><link rel="stylesheet" href="{{ asset('assets/css/noscript.css') }}" /></noscript>
        @show

        @yield('page-styles')
    </head>
    <body class="is-preload">

        <!-- Wrapper -->
        <div id="wrapper">
            @yield('header')

            <!-- Main -->
            <div id="main">
                @yield('navbar')
                @yield('content')
            </div>

            @section('footer') @include('partials.footer') @show
        </div>

        <!-- BG -->
        <div id="bg"></div>

        @section('layout-scripts')
            <!-- Scripts -->
            <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
            <script src="{{ asset('assets/js/browser.min.js') }}"></script>
            <script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
            <script src="{{ asset('assets/js/util.js') }}"></script>
            <script src="{{ asset('assets/js/main.js') }}"></script>
        @show
        @yield('page-scripts')
    </body>
</html>
