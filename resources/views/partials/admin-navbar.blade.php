<nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="javascript:void(0)" style="cursor: auto">{{ auth()->user()->name }}</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('index') }}">@lang('Головна')</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users.index') }}">@lang('Мешканці')</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('houses.index') }}">@lang('Будинки')</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users.profile', [ 'id' => auth()->user()->id ]) }}">@lang('Мій профіль')</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @lang('Звіти')
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('reports.index') }}">@lang('Головний')</a></li>
{{--                        <li><a class="dropdown-item" href="#">Another action</a></li>--}}
{{--                        <li><hr class="dropdown-divider"></li>--}}
{{--                        <li><a class="dropdown-item" href="#">Something else here</a></li>--}}
                    </ul>
                </li>
            </ul>

            <form class="d-flex" role="search" action="{{ route('logout') }}" method="post">
                @csrf
                <button class="btn btn-outline-secondary" type="submit">@lang('Вийти')</button>
            </form>
        </div>
    </div>
</nav>
