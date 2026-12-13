<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- SEO Optimization -->
        <meta name="description" content="Spark Admin - Premium Bootstrap 5 Admin Dashboard Template">
        <meta name="author" content="Spark Admin Team">

        <title>@lang('Озерний Рай') | @section('page-title') @lang('Сервіс') @show</title>

        @section('layout-styles')
            <!-- Favicon -->
            <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">

            <!-- Local Third-Party Libraries (100% Offline Compatible) -->
            <link rel="stylesheet" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/admin/libs/bootstrap-icons/bootstrap-icons.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/admin/libs/apexcharts/apexcharts.css') }}">
            <link rel="stylesheet" href="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.css') }}">

            <!-- Main Design System & Custom Stylesheet -->
            <link rel="stylesheet" href="{{ asset('assets/admin/css/main.css') }}">
        @show
        @yield('page-styles')
    </head>

    <body>
        @section('sidebar') @include('partials.admin-sidebar') @show

        <!-- ==========================================
               START: Main Content Area
               ========================================== -->
        <div class="main-wrapper">
            @section('navbar') @include('partials.admin-navbar') @show
            @yield('content')
        </div>

        @section('footer') @include('partials.admin-footer') @show
        <!-- ==========================================
               END: Main Content Area
               ========================================== -->

        @section('layout-scripts')
            <!-- Local Third-Party Libraries Script dependencies -->
            <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('assets/admin/libs/apexcharts/apexcharts.min.js') }}"></script>
            <script src="{{ asset('assets/admin/libs/flatpickr/flatpickr.min.js') }}"></script>

            <script src="{{ asset('assets/js/elements.js') }}"></script>
            <script src="{{ asset('assets/js/Preloader.js') }}"></script>
            <script src="{{ asset('assets/js/HttpRequest.js') }}"></script>
        @show

        @yield('page-scripts')
    </body>
</html>
