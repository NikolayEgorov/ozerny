@extends('layouts.admin')

@section('content')
    <form action="{{ route('users.update') }}" method="post">
        @csrf

        <input type="hidden" name="user_id" value="{{ $item->id }}">

        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\User::getUsernameColumn() }}" class="form-label">Email</label>
                        <input type="email" class="form-control form-control-lg" disabled id="{{ \App\Models\User::getUsernameColumn() }}" value="{{ $item->email }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\User::getSurnameColumn() }}" class="form-label">@lang('Прізвище')</label>
                        <input type="email" class="form-control form-control-lg" id="{{ \App\Models\User::getSurnameColumn() }}" value="{{ $item->surname }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\User::getNameColumn() }}" class="form-label">@lang("Ім'я")</label>
                        <input type="email" class="form-control form-control-lg" id="{{ \App\Models\User::getNameColumn() }}" value="{{ $item->name }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\User::getMiddleNameColumn() }}" class="form-label">@lang('По-батькові')</label>
                        <input type="email" class="form-control form-control-lg" id="{{ \App\Models\User::getMiddleNameColumn() }}" value="{{ $item->middle_name }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\User::getPhoneColumn() }}" class="form-label">@lang('Телефон')</label>
                        <input type="text" class="form-control form-control-lg" id="{{ \App\Models\User::getPhoneColumn() }}" name="{{ \App\Models\User::getPhoneColumn() }}" value="{{ $item->phone }}">
                    </div>
                </div>
            </div>

            @if(appAuth()->user()->can() || appAuth()->user()->id === $item->id)
                <div class="row">
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label for="{{ \App\Models\User::getPasswordColumn() }}" class="form-label">@lang('Пароль') (@lang('Лише для зміни'))</label>
                            <input class="form-control form-control-lg" type="password" id="{{ \App\Models\User::getPasswordColumn() }}" name="{{ \App\Models\User::getPasswordColumn() }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label for="password-repeat" class="form-label">@lang('Повторення паролю') (@lang('Лише для зміни'))</label>
                            <input class="form-control form-control-lg" type="password" id="password-repeat" name="password_repeat">
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <button class="btn-custom btn-custom-secondary" type="submit">
            <i class="bi bi-check-lg"></i> @lang('Змінити')
        </button>
    </form>
@endsection
