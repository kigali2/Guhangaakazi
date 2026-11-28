<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<meta name="theme-color" content="#0f1f3d">
<title>@yield('title', \App\Models\Setting::get('seo_title', config('site.name'))) | {{ config('site.name') }}</title>
<meta name="description" content="@yield('description', \App\Models\Setting::get('seo_description', config('site.description')))">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:site_name" content="{{ config('site.name') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', \App\Models\Setting::get('seo_title', config('site.name')))">
<meta property="og:description" content="@yield('description', \App\Models\Setting::get('seo_description', config('site.description')))">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@vite(['resources/scss/app.scss', 'resources/js/app.js'])
@include('public.partials.seo-head')
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-xl navbar-dark site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route("site.home") }}">@include("public.partials.logo", ["size" => 34])<span>Guhanga<span class="text-warning">Akazi</span></span></a>
        <button type="button" class="btn btn-link text-white ms-auto me-1 ms-xl-2 order-xl-last js-open-search" aria-label="Search"><i class="bi bi-search fs-5"></i></button>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu" aria-controls="siteMenu" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="siteMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @foreach (config('site.nav') as $n)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($n[2]) ? 'active' : '' }}" href="{{ route($n[1]) }}">
                            <i class="bi {{ config("icons")[$n[1]] ?? "bi-circle" }} me-1 d-xl-none d-xxl-inline"></i>{{ $n[0] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
@yield('content')
</main>

<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="fs-4 fw-bold text-white mb-2 d-flex align-items-center gap-2">@include("public.partials.logo", ["size" => 40])<span>Guhanga<span class="text-warning">Akazi</span></span></div>
                <p class="small">{{ config('site.description') }}</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach (config('site.contacts') as $c)
                        <a class="social-btn" href="{{ $c[2] }}" aria-label="{{ $c[0] }}" title="{{ $c[0] }}" @if (str_starts_with($c[2], 'http')) target="_blank" rel="noopener noreferrer" @endif><i class="bi {{ $c[1] }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="fw-semibold text-white mb-3">Quick links</div>
                <ul class="list-unstyled row row-cols-2 row-cols-md-3 g-2 small mb-0">
                    @foreach (config('site.footer') as $f)
                        <li class="col"><a href="{{ route($f[1]) }}"><i class="bi {{ config("icons")[$f[1]] ?? "bi-chevron-right" }} me-1"></i>{{ $f[0] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="small text-center">&copy; {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</div>
    </div>
</footer>
@include('public.partials.card-modal')
@include('public.partials.media-viewer')
@include('public.partials.search-overlay')
@stack('scripts')
</body>
</html>
