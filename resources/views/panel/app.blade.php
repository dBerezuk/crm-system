@extends('layouts.app')

@section('content')
    <div class="flex">
        @include('components.aside-menu')
        <main class="p-10 flex-grow max-w-[1250px] mx-auto">
            @include('components.top-info')
            @yield('panel-content')
        </main>
    </div>
@endsection
