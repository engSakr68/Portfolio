@props(['profile'])

@php
    $title = $profile['name'].' | '.$profile['title'];
    $image = asset('images/og-image.png');

    $person = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile['name'],
        'jobTitle' => $profile['title'],
        'description' => $profile['description'],
        'url' => route('home'),
        'image' => \App\Support\PortfolioAsset::url($profile['photo']),
        'email' => 'mailto:'.$profile['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Cairo',
            'addressCountry' => 'EG',
        ],
        'sameAs' => [$profile['linkedin'], $profile['github']['url']],
        'knowsAbout' => ['Flutter', 'Dart', 'Clean Architecture', 'Mobile app development', 'REST APIs', 'Laravel', 'React'],
        'alumniOf' => [
            '@type' => 'CollegeOrUniversity',
            'name' => config('portfolio.education.school'),
        ],
    ];
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $profile['description'] }}">
<meta name="author" content="{{ $profile['name'] }}">
<link rel="canonical" href="{{ route('home') }}">
<meta name="theme-color" content="#f5f7fb" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#070b16" media="(prefers-color-scheme: dark)">

<meta property="og:type" content="profile">
<meta property="og:site_name" content="{{ $profile['name'] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $profile['description'] }}">
<meta property="og:url" content="{{ route('home') }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $profile['name'] }}, {{ $profile['title'] }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $profile['description'] }}">
<meta name="twitter:image" content="{{ $image }}">

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ route('manifest') }}">
<meta name="apple-mobile-web-app-title" content="{{ $profile['name'] }}">

<script type="application/ld+json">{!! json_encode($person, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
