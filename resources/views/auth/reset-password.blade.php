@extends('auth.app')

@section('title', 'Сброс пароля')

@push('scripts')
    <script src="{{ asset('dist/js/auth/reset-password.js') }}" defer></script>
@endpush

@section('auth-content')
    <form class="auth__form form-default form-default--size" method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('email') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" placeholder="Email" id="email">
            </div>
            @error('email')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('password') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="password" name="password" placeholder="Пароль" id="password">
            </div>
            @error('password')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('password_confirmation') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="password" name="password_confirmation" placeholder="Потверждение пароля" id="verification-password"/>
            </div>
            @error('password_confirmation')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Сбросить пароль</button>
    </form>
@endsection