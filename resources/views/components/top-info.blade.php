<?php
    $myCompany = App\Models\Company::firstWhere('author_id', Auth::id());
    $myCompanyTitle = $myCompany->title;

    $userAvatar = Auth::user()->avatar ? Auth::user()->avatar : config('const.default_avatar_url');
?>

<section class="top-info">
    <h1 class="title">@yield('title')</h1>
    <div class="top-info__user">
        <div class="top-info__user-data">
            <h6>{{ Auth::user()->name }} <span>[{{ $myCompanyTitle ? $myCompanyTitle : config('const.default_company_name') }}]</span></h6>
            <p>{{ Auth::user()->email }}</p>
        </div>
        <img src="{{ asset('dist/images/avatars/' . $userAvatar) }}" alt="logo user">
    </div>
</section>