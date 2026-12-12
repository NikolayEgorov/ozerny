@extends('layouts.admin')

@section('content')
    <h1>@lang('Температура в приміщенні'): <span id="temperature"></span>°C</h1>
    <h1>@lang('Вологість в приміщенні'): <span id="humidity"></span>%</h1>
@endsection

@section('page-scripts')
    <script>
        function dataUpdate() {
            http('{{ route('ingeniring.pump-house.data.get-data') }}').then(r => {
                if(r.status) {
                    getElById('temperature').innerText = r.data.temperature;
                    getElById('humidity').innerText = r.data.humidity;
                }
            });
        }

        let intervalID = window.setInterval(dataUpdate, 5000);
        dataUpdate();
    </script>
@endsection
