@extends('auth.app')

@section('title', 'Востановление пароля')

@push('scripts')
    <script src="{{ asset('dist/js/auth/forgot-password.js') }}" defer></script>
@endpush

@section('auth-content')
    <form class="auth__form form-default form-default--size" method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('email') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" id="email">
            </div>
            @error('email')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Востановить пароль</button>
        @if(session()->has('status'))
            <p class="p-2 mt-6 border-1 border-slate-800 text-center text-xs">{{ session('status') }}</p>
        @endif
    </form>
    <div class="auth__link">
        <a href="{{ route('login') }}">Войти</a>
    </div>
@endsection