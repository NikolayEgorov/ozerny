<!-- ==========================================
               START: Sidebar Component
               Highly polished, dark-green sticky navigation
               ========================================== -->
<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('index') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>@lang('Головна')</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">@lang('Меню')</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('home') }}" class="sidebar-menu-link active" id="menu-overview" title="Overview">
                        <i class="bi bi-grid-fill"></i>
                        <span>@lang('Домашня')</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Group: Components -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">@lang('Списки')</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('houses.index') }}" class="sidebar-menu-link" id="menu-basictables" title="@lang('Будинки')">
                        <i class="bi bi-houses"></i>
                        <span>@lang('Будинки')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('users.index') }}" class="sidebar-menu-link" id="menu-basictables" title="@lang('Мешканці')">
                        <i class="bi bi-people"></i>
                        <span>@lang('Мешканці')</span>
                    </a>
                </li>

{{--                <li class="sidebar-menu-item">--}}
{{--                    <a href="ui-forms.html" class="sidebar-menu-link" id="menu-uiforms" title="Forms and Input">--}}
{{--                        <i class="bi bi-input-cursor-text"></i>--}}
{{--                        <span>Forms & Input</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="sidebar-menu-item">--}}
{{--                    <a href="ui-buttons.html" class="sidebar-menu-link" id="menu-uibuttons" title="Buttons">--}}
{{--                        <i class="bi bi-menu-button-wide-fill"></i>--}}
{{--                        <span>Buttons & Alerts</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
            </ul>
        </div>

{{--        <!-- Group: Pages -->--}}
{{--        <div class="sidebar-menu-section">--}}
{{--            <div class="sidebar-menu-title">Pages</div>--}}
{{--            <ul class="sidebar-menu-list">--}}
{{--                <li class="sidebar-menu-item">--}}
{{--                    <a href="page-blank.html" class="sidebar-menu-link" id="menu-blankpage" title="Blank Page">--}}
{{--                        <i class="bi bi-file-earmark"></i>--}}
{{--                        <span>Blank Page</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="sidebar-menu-item">--}}
{{--                    <a href="page-login.html" class="sidebar-menu-link" id="menu-loginpage" title="Login Page">--}}
{{--                        <i class="bi bi-box-arrow-in-right"></i>--}}
{{--                        <span>Login Screen</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--                <li class="sidebar-menu-item">--}}
{{--                    <a href="page-404.html" class="sidebar-menu-link" id="menu-404" title="404 Page">--}}
{{--                        <i class="bi bi-slash-circle"></i>--}}
{{--                        <span>Error 404</span>--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--            </ul>--}}
{{--        </div>--}}
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
        <img src="{{ asset('assets/admin/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">@lang('Адміністратор')</div>
            <div class="sidebar-profile-email">{{ config('app.admin.email') }}</div>
        </div>
    </div>
</div>
<!-- ==========================================
       END: Sidebar Component
       ========================================== -->
