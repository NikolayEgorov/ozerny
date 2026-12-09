@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">@lang('Додавання платежу')</h1>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted-green">@lang('Головна')</a></li>
                <li class="breadcrumb-item text-muted-green">@lang('Фінанси')</li>
                <li class="breadcrumb-item"><a href="{{ route('payments.index') }}" class="text-decoration-none text-muted-green">@lang('Платежі')</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">@lang('Додавання платежу')</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4 mb-4">
        <form action="{{ route('payments.store') }}" method="post">
            @csrf

            <!-- Column 1: Basic controls -->
            <div class="col-12 col-lg-6">
                <div class="card border-light shadow-sm p-4 h-100">
                    <h5 class="card-title mb-4">@lang('Додавання платежу')</h5>

                    <div class="mb-3">
                        <label for="{{ \App\Models\Payment::getSumColumn() }}" class="form-label-custom">@lang('Сума')</label>
                        <input type="text" class="form-control-custom" id="{{ \App\Models\Payment::getSumColumn() }}" name="{{ \App\Models\Payment::getSumColumn() }}" placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label for="{{ \App\Models\Payment::getFundraisingIdColumn() }}" class="form-label-custom">@lang('Збір')</label>
                        <select class="form-select-custom" id="{{ \App\Models\Payment::getFundraisingIdColumn() }}" name="{{ \App\Models\Payment::getFundraisingIdColumn() }}">
                            @foreach($fundraisings as $fundraising)
                                <option value="{{ $fundraising->id }}">{{ $fundraising->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="{{ \App\Models\Payment::getHouseIdColumn() }}" class="form-label-custom">@lang('Будинок')</label>
                        <select class="form-select-custom" id="{{ \App\Models\Payment::getHouseIdColumn() }}" name="{{ \App\Models\Payment::getHouseIdColumn() }}">
                            @foreach($houses as $house)
                                <option value="{{ $house->id }}">{{ $house->number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn-custom btn-custom-primary" type="submit">@lang('Додати')</button>
                </div>
            </div>

        </form>
    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
