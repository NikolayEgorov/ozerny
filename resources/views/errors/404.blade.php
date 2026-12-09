<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>404 Page Not Found - Spark Admin Premium Bootstrap 5 Admin Dashboard Template</title>

        <!-- SEO Optimization -->
        <meta name="description" content="404 Page Not Found - Spark Admin Premium Bootstrap 5 Admin Dashboard Template">
        <meta name="author" content="Spark Admin Team">

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.ico') }}">

        <!-- Local Third-Party Libraries (100% Offline Compatible) -->
        <link rel="stylesheet" href="{{ asset('assets/admin/libs/bootstrap/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/admin/libs/bootstrap-icons/bootstrap-icons.css') }}">

        <!-- Main Design System & Custom Stylesheet -->
        <link rel="stylesheet" href="{{ asset('assets/admin/css/main.css') }}">
    </head>

    <body>
        <!-- ==========================================
             START: 404 Error Page Container & Card
             ========================================== -->
        <div class="login-wrapper">
            <!-- Glowing background shapes matching theme aesthetic -->
            <div class="login-bg-shape login-bg-shape-1"></div>
            <div class="login-bg-shape login-bg-shape-2"></div>

            <!-- Main centered error card layout -->
            <div class="login-card text-center">

                <!-- Brand Identity -->
                <a href="{{ route('index') }}" class="login-brand text-decoration-none">
                    <i class="bi bi-asterisk"></i>
                    <span>@lang('Головна')</span>
                </a>

                <!-- Giant 404 header with spinning asterisk Zero -->
                <div class="error-title-huge">
                    <span>4</span>
                    <i class="bi bi-asterisk"></i>
                    <span>4</span>
                </div>

                <h2 class="error-subtitle">@lang('Сторінку не знайдено')</h2>
                <p class="error-desc">
                    @lang('Сторінку, яку ви шукаєте не знайдено, перевірте правильність адреси')
                </p>

                <div class="error-actions-group">
                    <a href="{{ route('home') }}" class="btn-custom btn-custom-primary">
                        <i class="bi bi-claude"></i></i> @lang('Сервіси')
                    </a>
                </div>

            </div>
        </div>
        <!-- END: 404 Error Page Container -->

        <!-- Local Third-Party Libraries Script dependencies -->
        <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>
