@extends('panel.app')

@section('title', 'Редактирование клиента "' . $customer->title . '"')

@push('scripts')
    <script src="{{ asset('dist/js/panel/customer.js') }}" defer></script>
@endpush

@section('panel-content')
    <form class="customer-edit form-default form-default--size" method="POST" action="{{ route('panel.edit.customer', $customer->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('title') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="text" name="title" placeholder="Наименование" value="{{ old('title') ? old('title') : $customer->title }}" id="field-title">
            </div>
            @error('title')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('email') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') ? old('email') : $customer->email }}" id="field-email">
            </div>
            @error('email')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <div class="field__box">
                <svg class="field__error-icon <?= $errors->has('from_whom') ? "field__error-icon--active" : ""; ?>" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6"/>
                    <path d="m9 9 6 6"/>
                </svg>
                <input type="text" name="from_whom" placeholder="Откуда пришел?" value="{{ old('from_whom') ? old('from_whom') : $customer->from_whom }}" id="field-from-whom">
            </div>
            @error('from_whom')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
        </div>
        <label class="avatar-edit">
            <img id="customer-logo__img" src="{{ asset('dist/images/company-logo/' . ($customer->logo ? $customer->logo : config('const.default_company_logo_url')) ) }}" alt="logo"/>
            <p>Логотип</p>
            @error('logo')
                <p class="field__error-text">{{ $message }}</p>
            @enderror
            <input class="hidden" id="customer-logo__file" type="file" name="logo" accept="image/png, image/jpeg, image/jpg">
        </label>
        <button type="submit">Сохранить</button>
    </div>
@endsection