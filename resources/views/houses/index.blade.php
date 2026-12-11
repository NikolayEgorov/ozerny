@extends('layouts.admin')

@section('content')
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
