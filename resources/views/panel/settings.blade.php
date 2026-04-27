@extends('panel.app')

@section('title', 'Настройки')

@push('scripts')
    <script src="{{ asset('dist/js/panel/settings.js') }}" defer></script>
@endpush

@section('panel-content')
    <form class="settings form-default form-default--size" method="POST" action="{{ route('panel.settings.edit') }}" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('company_name') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="text" name="company_name" placeholder="Название компании" value="{{ old('company_name') ? old('company_name') : $company_title }}" id="field-name-company">
            </div>
            @error('company_name')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <label class="avatar-edit">
            <img id="avatar-img" src="{{ asset('dist/images/avatars/' . ( Auth::user()->avatar ? Auth::user()->avatar : config('const.default_avatar_url') )) }}" alt="avatar"/>
            <p>Аватарка</p>
            @error('avatar')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
            <input class="hidden" id="avatar-file" type="file" name="avatar" accept="image/png, image/jpeg, image/jpg">
        </label>
        <button type="submit">Сохранить</button>
    </div>
@endsection