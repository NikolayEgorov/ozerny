@extends('layouts.admin')

@section('content')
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
                    <label for="{{ \App\Models\User::getPhoneColumn() }}" class="form-label">Email</label>
                    <input type="email" class="form-control form-control-lg" disabled id="{{ \App\Models\User::getPhoneColumn() }}" value="{{ $item->phone }}">
                </div>
            </div>
        </div>

        @if(auth()->user()->id === $item->id)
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
@endsection
