<!DOCTYPE HTML>
<html>
    <head>
        <title>@lang('Озерний Рай') | @yield('page-title')</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <noscript><link rel="stylesheet" href="{{ asset('assets/css/noscript.css') }}" /></noscript>
    </head>
        <body class="is-preload">

        <!-- Wrapper -->
        <div id="wrapper">

            <!-- Header -->
            <header id="header">
                <div class="logo">
                    <span class="icon fa-gem"></span>
                </div>
                <div class="content">
                    <div class="inner">
                        <h1>@lang('Озерний Рай')</h1>
                        <p>A fully responsive site template designed by <a href="https://html5up.net">HTML5 UP</a> and released<br />
                            for free under the <a href="https://html5up.net/license">Creative Commons</a> license.</p>
                    </div>
                </div>
                <nav>
                    <ul>
                        <li><a href="{{ route('information') }}">@lang('Інформація')</a></li>
                        <li><a href="{{ route('gallery') }}">@lang('Галерея')</a></li>
                        <li><a href="{{ route('contact') }}">@lang('Контакти')</a></li>
                        <li><a href="{{ route('auth.login') }}">@lang('Сервіс')</a></li>
                        <!--<li><a href="#elements">Elements</a></li>-->
                    </ul>
                </nav>
            </header>

            <!-- Main -->
            <div id="main"> @yield('content') </div>

            <!-- Footer -->
            <footer id="footer">
                <p class="copyright">&copy; Untitled. Design: <a href="https://html5up.net">HTML5 UP</a>.</p>
            </footer>

        </div>

        <!-- BG -->
        <div id="bg"></div>

        <!-- Scripts -->
        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/browser.min.js') }}"></script>
        <script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
        <script src="{{ asset('assets/js/util.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>

    </body>
</html>
