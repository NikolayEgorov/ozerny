<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template</title>

        <!-- SEO Optimization -->
        <meta name="description" content="Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template">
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
             START: Authentication Container & Login Card
             ========================================== -->
        <div class="login-wrapper">
            <!-- Glowing background shapes for modern visual appearance -->
            <div class="login-bg-shape login-bg-shape-1"></div>
            <div class="login-bg-shape login-bg-shape-2"></div>

            <!-- Main centered login card -->
            <div class="login-card">

                <!-- Brand Identity -->
                <a href="{{ route('index') }}" class="login-brand text-decoration-none">
                    <i class="bi bi-asterisk"></i>
                    <span>@lang('Головна')</span>
                </a>

                <p class="login-subtitle">@lang('Будь ласка, авторизуйтеся для доступу в сервіси')</p>

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="post" id="loginForm" class="needs-validation" novalidate>
                    @csrf

                    <!-- Email Input Group -->
                    <div class="login-form-group">
                        <label for="{{ \App\Models\User::getUsernameColumn() }}" class="login-form-label">Email</label>
                        <div class="login-input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" id="{{ \App\Models\User::getUsernameColumn() }}" class="login-input" name="{{ \App\Models\User::getUsernameColumn() }}" placeholder="name@company.com" required>
                        </div>
                    </div>

                    <!-- Password Input Group -->
                    <div class="login-form-group">
                        <label for="password" class="login-form-label">@lang('Пароль')</label>
                        <div class="login-input-group">
                            <i class="bi bi-shield-lock input-icon"></i>
                            <input type="password" id="{{ \App\Models\User::getPasswordColumn() }}" class="login-input login-input-password" name="{{ \App\Models\User::getPasswordColumn() }}" placeholder="••••••••" required>
                            <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Options (Remember me & Forgot Password) -->
                    <div class="login-options">
                        <label class="custom-control-label">
                            <input type="checkbox" class="custom-checkbox-input" id="rememberMe">
                            <span>@lang("Запам'ятати мене")</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-password-link">@lang('Забули пароль')?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-login" id="btn-submit">
                        <span>@lang('Увійти')</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

{{--                <!-- Divider -->--}}
{{--                <div class="login-divider">Or sign in with</div>--}}

{{--                <!-- Social Logins -->--}}
{{--                <div class="social-login-grid">--}}
{{--                    <button class="btn-social" type="button" id="btn-google">--}}
{{--                        <i class="bi bi-google text-danger"></i>--}}
{{--                        <span>Google</span>--}}
{{--                    </button>--}}
{{--                    <button class="btn-social" type="button" id="btn-github">--}}
{{--                        <i class="bi bi-github"></i>--}}
{{--                        <span>GitHub</span>--}}
{{--                    </button>--}}
{{--                </div>--}}

{{--                <!-- Footer Link -->--}}
{{--                <p class="login-footer-text">--}}
{{--                    Don't have an account? <a href="#" id="link-register">Register Now</a>--}}
{{--                </p>--}}

            </div>
        </div>
        <!-- END: Authentication Container -->

        <!-- Local Bootstrap bundle -->
        <script src="{{ asset('assets/admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        <!-- Custom Authentication interactions script -->
        <script src="{{ asset('assets/admin/js/auth.js') }}"></script>
    </body>
</html>
