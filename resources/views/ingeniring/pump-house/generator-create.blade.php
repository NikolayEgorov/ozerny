@extends('layouts.admin')

@section('content')
    <form action="{{ route('ingeniring.pump-house.generator-store') }}" method="post">
        @csrf

        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\Generator::getStartColumn() }}" class="form-label-custom">@lang('Початок роботи')</label>
                        <input type="datetime-local" class="form-control-custom" id="{{ \App\Models\Generator::getStartColumn() }}" name="{{ \App\Models\Generator::getStartColumn() }}" value="{{ lNow()->toDateTimeString() }}">
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-3">
                        <label for="{{ \App\Models\Generator::getEndColumn() }}" class="form-label-custom">@lang('Закінчення роботи')</label>
                        <input type="datetime-local" class="form-control-custom" id="{{ \App\Models\Generator::getEndColumn() }}" name="{{ \App\Models\Generator::getEndColumn() }}" value="{{ lNow()->addMinutes(30)->toDateTimeString() }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="{{ \App\Models\Generator::getDescriptionColumn() }}" class="form-label-custom">@lang('Примітки')</label>
                        <textarea class="form-control-custom" id="{{ \App\Models\Generator::getDescriptionColumn() }}" name="{{ \App\Models\Generator::getDescriptionColumn() }}" rows="7"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <button class="btn-custom btn-custom-secondary" type="submit">
            <i class="bi bi-check-lg"></i> @lang('Додати')
        </button>
    </form>
@endsection
