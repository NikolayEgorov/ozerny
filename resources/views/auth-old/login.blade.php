<!DOCTYPE html>
<!-- Coding By CodingNepal - www.codingnepalweb.com -->
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@lang('Озерний Рай') | @lang('Авторизація')</title>
        <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    </head>

    <body>
        <div class="wrapper">
            <form action="{{ route('auth.login-process') }}" method="post">
                @csrf

                <h2>@lang('Авторизація')</h2>
                <div class="input-field">
                    <input type="text" name="email" required>
                    <label>@lang('Введіть ваш') email</label>
                </div>
                <div class="input-field">
                    <input type="password" name="password" required>
                    <label>@lang('Введіть ваш пароль')</label>
                </div>
                <div class="forget">
                    <a href="{{ route('auth.password-forget') }}">@lang('Забули пароль')?</a>
                </div>
                <button type="submit">@lang('Увійти')</button>
            </form>
        </div>
    </body>
</html>
