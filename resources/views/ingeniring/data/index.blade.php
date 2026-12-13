@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="col-lg-4">
            <div class="alert-custom alert-custom-danger temperature">
                <div class="alert-custom-content">
                    <strong>@lang('Температура в приміщенні'):</strong> <temperature></temperature>°C
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="alert-custom alert-custom-success humidity">
                <div class="alert-custom-content">
                    <strong>@lang('Вологість в приміщенні'):</strong> <humidity></humidity>%
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script>
        function dataUpdate() {
            http('{{ route('ingeniring.pump-house.data.get-data') }}').then(r => {
                if(r.status) {
                    let color = 'alert-custom-info';
                    let alert = getElByClss('temperature');
                    alert.className = 'alert-custom temperature';

                    let temperature = parseFloat(r.data.temperature)
                    getElByQs('temperature').innerText = temperature;
                    if(temperature > 5 && temperature < 30) color = 'alert-custom-warning';
                    if(temperature > 30) color = 'alert-custom-danger';
                    alert.classList.add(color);

                    getElByQs('humidity').innerText = r.data.humidity;
                }
            });
        }

        let intervalID = window.setInterval(dataUpdate, 5000);
        dataUpdate();
    </script>
@endsection
