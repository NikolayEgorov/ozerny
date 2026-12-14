@extends('layouts.admin')

@section('content')
    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div><h1 class="page-title">@lang('Платежі')</h1></div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted-green">@lang('Домашня')</a></li>
                <li class="breadcrumb-item text-muted-green">@lang('Фінанси')</li>
                <li class="breadcrumb-item active text-main" aria-current="page">@lang('Платежі')</li>
            </ol>
        </nav>

        <div>
            <a href="{{ route('payments.create') }}" class="btn-custom btn-custom-secondary" type="button">
                <i class="bi bi-plus-square"></i> @lang('Додати платіж')
            </a>
        </div>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Basic Table Card Container -->
    <div class="table-card-custom">
        <!-- Header Controls -->
        <div class="table-header-control">
            <!-- Search bar -->
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Search orders or products...">
            </div>

            <!-- Action buttons / Filter options -->
            <div class="table-filter-group">
                <div class="dropdown">
                    <button class="btn-table-action dropdown-toggle" type="button" id="dropdownFilterStatus"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> @lang('Збір')
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownFilterStatus">
                        <li><a class="dropdown-item" href="{{ route('payments.index') }}">@lang('Всі')</a></li>

                        @foreach($fundraisings ?? [] as $fundraising)
                            <li><a class="dropdown-item" href="{{ route('payments.index', ['fundraising_id' => $fundraising->id]) }}">{{ $fundraising->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
{{--                <button class="btn-table-action" type="button">--}}
{{--                    <i class="bi bi-file-earmark-arrow-down"></i> Export--}}
{{--                </button>--}}
            </div>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('Збір')</th>
                        <th>@lang('Будинок')</th>
                        <th>@lang('Сума')</th>
                        <th>@lang('Дата платежу')</th>
                        <th>@lang('Відповідальний')</th>
                        <th>@lang('Дата видалення')</th>
                        <th>@lang('Відповідальний')</th>
                    <th class="text-center">@lang('Дії')</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="table-order-id">{{ $item->id }}</td>
                            <td class="table-product-name">{{ $item->fundraising->title }}</td>
                            <td class="table-product-name">{{ $item->house->number }}</td>
                            <td>{{ $item->sum }}</td>
                            <td>{{ $item->date->toDateString() }}</td>
                            <td>{{ $item->manager->full_name }}</td>
                            <td>{{ $item->deleted_at ? $item->deleted_at->toDateString() : '' }}</td>
                            <td>{{ $item->deleteManager ? $item->deleteManager->full_name : '' }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
{{--                                <a href="#" class="table-btn-action" title="View details"><i class="bi bi-eye"></i></a>--}}
{{--                                <a href="#" class="table-btn-action" title="Edit row"><i class="bi bi-pencil"></i></a>--}}
                                @if(appAuth()->user()->can(\App\Enums\PermissionsEnum::FINANCES))
                                    <form action="{{ route('payments.delete') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="payment_id" value="{{ $item->id }}">
                                        <a href="javascript:void(0)" onclick="this.closest('form').submit()" class="table-btn-danger" title="@lang('Видалити')"><i class="bi bi-trash"></i></a>
                                    </form>
                                @endif
                            </div>
                        </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {!! $items->links('partials.pagination') !!}
@endsection
