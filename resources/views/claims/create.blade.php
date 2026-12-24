@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted-green">@lang('Головна')</a></li>
                <li class="breadcrumb-item text-muted-green">@lang('Фінанси')</li>
                <li class="breadcrumb-item"><a href="{{ route('claims.index') }}" class="text-decoration-none text-muted-green">@lang('Платежі')</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">@lang('Додавання платежу')</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4 mb-4">
        <form action="{{ route('claims.store') }}" method="post">
            @csrf

            <!-- Column 1: Basic controls -->
            <div class="col-12 col-lg-6">
                <div class="card border-light shadow-sm p-4 h-100">
                    <h5 class="card-title mb-4">@lang('Додавання платежу')</h5>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="{{ \App\Models\Claim::getTitleColumn() }}" class="form-label">@lang('Короткий опис')</label>
                                <input type="text" class="form-control form-control-lg" id="{{ \App\Models\Claim::getTitleColumn() }}" name="{{ \App\Models\Claim::getTitleColumn() }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="{{ \App\Models\Claim::getSumColumn() }}" class="form-label-custom">@lang('Сума')*</label>
                        <input type="text" class="form-control-custom" id="{{ \App\Models\Payment::getSumColumn() }}" name="{{ \App\Models\Claim::getSumColumn() }}" placeholder="0">
                    </div>

                    <div class="mb-3">
                        <label for="{{ \App\Models\Claim::getFundraisingIdColumn() }}" class="form-label-custom">@lang('Збір')</label>
                        <select class="form-select-custom" id="{{ \App\Models\Payment::getFundraisingIdColumn() }}" name="{{ \App\Models\Claim::getFundraisingIdColumn() }}">
                            @foreach($fundraisings as $fundraising)
                                <option value="{{ $fundraising->id }}">{{ $fundraising->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="mb-3">
                            <label for="{{ \App\Models\Claim::getDescriptionColumn() }}" class="form-label-custom">@lang('Примітки')</label>
                            <textarea class="form-control-custom" id="{{ \App\Models\Claim::getDescriptionColumn() }}" name="{{ \App\Models\Claim::getDescriptionColumn() }}" rows="7"></textarea>
                        </div>
                    </div>

                    <button class="btn-custom btn-custom-primary" type="submit">@lang('Додати')</button>
                </div>
            </div>

        </form>
    </div>
    <!-- END: Form Component Row Grid Layout -->
@endsection
