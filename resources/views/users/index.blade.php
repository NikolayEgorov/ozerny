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
                <th></th>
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
                    <td><a class="btn btn-link" href="{{ route('users.profile', ['id' => $item->id]) }}">@lang('Профіль')</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
