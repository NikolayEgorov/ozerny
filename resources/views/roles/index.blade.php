@extends('layouts.admin')

@section('content')
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('Назва')</th>
                <th scope="col">@lang('Опис')</th>
                <th scope="col">@lang('Дії')</th>
            </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <th scope="row">{{ $item->id }}</th>
                <td>{{ $item->name }}</td>
                <td>{{ $item->description }}</td>
                <td><a class="btn btn-link" href="{{ route('roles.create') }}">@lang('Додати')</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
