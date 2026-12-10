@extends('layouts.admin')

@section('content')
    <table class="table">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">@lang('Будинок')</th>
            <th scope="col">@lang('З')</th>
            <th scope="col">@lang('По')</th>
            <th scope="col">@lang('Опис')</th>
            <th scope="col">@lang('Час роботи') (@lang('хв'))</th>
{{--            <th style="text-align: center">@lang('Дії')</th>--}}
        </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <th scope="row">{{ $item->id }}</th>
                <td>{{ $item->house->number }}</td>
                <td>{{ $item->start->toDateTimeString() }}</td>
                <td>{{ $item->end->toDateTimeString() }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->working_time }}</td>
{{--                <td style="text-align: center">--}}
{{--                    <a href="{{ route('users.profile', ['id' => $item->id]) }}" class="btn-custom btn-custom-primary btn-custom-sm" type="button" title="@lang('Профіль')">--}}
{{--                        <i class="bi bi-person-fill-gear"></i>--}}
{{--                    </a>--}}

{{--                    @if(appAuth()->user()->can())--}}
{{--                        <a class="btn-custom btn-custom-primary btn-custom-sm" type="button" title="@lang('Зміна ролі')">--}}
{{--                            <i class="bi bi-shield-fill-check"></i>--}}
{{--                        </a>--}}
{{--                    @endif--}}
{{--                </td>--}}
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
