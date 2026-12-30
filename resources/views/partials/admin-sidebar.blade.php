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
            @if(appAuth()->user()->can())
                <div class="sidebar-menu-title">@lang('Адміністрування')</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('roles.index') }}" class="sidebar-menu-link" id="menu-houses" title="@lang('Ролі')">
                            <i class="bi bi-shield-check"></i>
                            <span>@lang('Ролі')</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('permissions.index') }}" class="sidebar-menu-link" id="menu-users" title="@lang('Права доступу')">
                            <i class="bi bi-unlock-fill"></i>
                            <span>@lang('Права доступу')</span>
                        </a>
                    </li>
                </ul>
            @endif

            <div class="sidebar-menu-title">@lang('Списки')</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('houses.index') }}" class="sidebar-menu-link" id="menu-houses" title="@lang('Будинки')">
                        <i class="bi bi-houses"></i>
                        <span>@lang('Будинки')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('users.index') }}" class="sidebar-menu-link" id="menu-users" title="@lang('Мешканці')">
                        <i class="bi bi-people"></i>
                        <span>@lang('Мешканці')</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-menu-title">@lang('Фінанси')</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('payments.index') }}" class="sidebar-menu-link" id="menu-payments" title="@lang('Фінансові збори')">
                        <i class="bi bi-cash-coin"></i>
                        <span>@lang('Платежі')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('fundraising.index') }}" class="sidebar-menu-link" id="menu-fundraising" title="@lang('Фінансові збори')">
                        <i class="bi bi-piggy-bank"></i>
                        <span>@lang('Фінансові збори')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('claims.index') }}" class="sidebar-menu-link" id="menu-claims" title="@lang('Видатки')">
                        <i class="bi bi-cash-coin"></i>
                        <span>@lang('Видатки')</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-menu-title">@lang('Інженірінг')</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('ingeniring.pump-house.data.index') }}" class="sidebar-menu-link" id="menu-ingeniring-pump-house" title="@lang('Насосна')">
                        <i class="bi bi-building-gear"></i>
                        <span>@lang('Насосна')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('ingeniring.pump-house.generator.index') }}" class="sidebar-menu-link" id="menu-menu-ingeniring-путукфещк" title="@lang('Генератор')">
                        <i class="bi bi-building-gear"></i>
                        <span>@lang('Генератор')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="javascript:void(0)" class="sidebar-menu-link" id="menu-fundraising" title="@lang('Керування воротами')">
                        <i class="bi bi-building-lock"></i>
                        <span>@lang('Керування воротами')</span>
                    </a>
                </li>
            </ul>
        </div>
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
