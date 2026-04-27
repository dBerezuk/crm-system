@extends('panel.app')

@section('title', 'Главная')

@section('panel-content')
    <section class="statistics">
        <div class="statistics__items">
            <div class="statistics__items-item">
                <h4>Входящие</h4>
                <h6>{{ array_key_exists(1, $orders) ? count($orders[1]) : 0 }}</h6>
            </div>
            <div class="statistics__items-item">
                <h4>На согласование</h4>
                <h6>{{ array_key_exists(2, $orders) ? count($orders[2]) : 0 }}</h6>
            </div>
            <div class="statistics__items-item">
                <h4>В производстве</h4>
                <h6>{{ array_key_exists(3, $orders) ? count($orders[3]) : 0 }}</h6>
            </div>
            <div class="statistics__items-item">
                <h4>Произведено</h4>
                <h6>{{ array_key_exists(4, $orders) ? count($orders[4]) : 0 }}</h6>
            </div>
            <div class="statistics__items-item">
                <h4>К отгрузке</h4>
                <h6>{{ array_key_exists(5, $orders) ? count($orders[5]) : 0 }}</h6>
            </div>
        </div>
    </section>
@endsection
