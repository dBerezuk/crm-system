@extends('auth.app')

@section('title', 'Вход')

@push('scripts')
    <script src="{{ asset('dist/js/auth/login.js') }}" defer></script>
@endpush

@section('auth-content')
    <form class="auth__form form-default form-default--size" method="POST" action="{{ route('login') }}" novalidate>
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
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('password') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="password" name="password" value="{{ old('password') }}" placeholder="Пароль" id="password">
            </div>
            @error('password')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Войти</button>
    </form>
    <div class="auth__link">
        <a href="{{ route('password.request') }}">Забыли пароль ?</a>
        <a href="{{ route('register') }}">Регистрация</a>
    </div>
@endsection



{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form class="bg-" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
