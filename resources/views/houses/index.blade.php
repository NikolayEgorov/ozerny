@extends('layouts.admin')

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div><h1 class="page-title">@lang('Платежі')</h1></div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted-green">@lang('Домашня')</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">@lang('Будинки')</li>
            </ol>
        </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Basic Table Card Container -->
    <div class="table-card-custom">
        <!-- Header Controls -->
        <div class="table-header-control">
            <!-- Action buttons / Filter options -->
            <div class="table-filter-group">
                <div class="dropdown">
                    <button class="btn-table-action dropdown-toggle" type="button" id="dropdownFilterStatus"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> @lang('Група')
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownFilterStatus">
                        <li><a class="dropdown-item" href="{{ route('houses.index') }}">@lang('Всі')</a></li>

                        @foreach($groups as $group)
                            <li><a class="dropdown-item" href="{{ route('houses.index', ['group_id' => $group->id]) }}">{{ $group->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('Номер')</th>
                <th scope="col">@lang('Група')</th>
                <th scope="col">@lang('Власники')</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <th scope="row">{{ $item->id }}</th>
                    <td>{{ $item->number }}</td>
                    <td>{{ $item->group->name }}</td>
                    <td><a class="btn btn-link" href="{{ route('houses.hosts', ['id' => $item->id]) }}">@lang('Переглянути')</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {!! $items->links('partials.pagination') !!}
@endsection
