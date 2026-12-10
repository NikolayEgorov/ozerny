@extends('layouts.admin')

@section('content')
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('Прізвище')</th>
                <th scope="col">@lang("Ім`я")</th>
                <th scope="col">@lang('По-батькові')</th>
                <th scope="col">@lang('Будинок')</th>
                <th scope="col">@lang('Телефон')</th>
                <th style="text-align: center">@lang('Дії')</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <th scope="row">{{ $item->id }}</th>
                    <td>{{ $item->surname }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->middle_name }}</td>
                    <td>{{ $item->house->number }}</td>
                    <td>{{ $item->phone }}</td>
                    <td style="text-align: center">
                        <a href="{{ route('users.profile', ['id' => $item->id]) }}" class="btn-custom btn-custom-primary btn-custom-sm" type="button" title="@lang('Профіль')">
                            <i class="bi bi-person-fill-gear"></i>
                        </a>

                        @if(appAuth()->user()->can())
                            <a class="btn-custom btn-custom-primary btn-custom-sm" type="button" title="@lang('Зміна ролі')">
                                <i class="bi bi-shield-fill-check"></i>
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
