@extends('layouts.app')

@push('scripts')
    <script src="{{ asset('dist/js/auth/auth.js') }}" defer></script>
@endpush

@section('content')
    <div class="flex justify-center items-center min-h-dvh">
        <div class="auth">
            <h3>@yield('title')</h3>
            @yield('auth-content')
        </div>
    </div>
@endsection
