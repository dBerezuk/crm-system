@extends('panel.app')

@section('title', 'Компании')

@section('panel-content')
    <table class="customers-table">
        <thead class="customers-table__top">
            <tr>
                <th>Изоброжение</th>
                <th>Наименование</th>
                <th>Email</th>
                <th>Откуда пришел</th>
            </tr>
        </thead>
        <tbody class="customers-table__content">
            @foreach($customers as $customer)
                <tr>
                    <td>
                        <a class="customers-table__content-link" href="{{ route('panel.customer', $customer->id) }}">
                            <img class="customers-table__content-logo" src="{{ asset('dist/images/company-logo/' . ($customer->logo ? $customer->logo : config('const.default_company_logo_url')) ) }}" alt="logo"/>
                        </a>
                    </td>
                    <td>
                        {{ $customer->title }}
                    </td>
                    <td>
                        {{ $customer->email }}
                    </td>
                    <td>
                        {{ $customer->from_whom }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </div>
@endsection