@extends('auth.app')

@section('title', 'Регистрация')

@push('scripts')
    <script src="{{ asset('dist/js/auth/registration.js') }}" defer></script>
@endpush

@section('auth-content')
    <form class="auth__form form-default form-default--size" method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('email') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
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
                <svg class="field__error-icon <?= $errors->has('name') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Имя" id="name">
            </div>
            @error('name')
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
        <button type="submit">Зарегистрироваться</button>
    </form>
    <div class="auth__link">
        <a href="{{ route('login') }}">Войти</a>
    </div>
@endsection

{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}
