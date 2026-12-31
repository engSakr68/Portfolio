@php
    $measurementId = config('services.google_analytics.id');

    // The EEA, the UK and Switzerland, where analytics cookies need consent first.
    $consentRegions = [
        'AT', 'BE', 'BG', 'CH', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI', 'FR', 'GB', 'GR', 'HR', 'HU',
        'IE', 'IS', 'IT', 'LI', 'LT', 'LU', 'LV', 'MT', 'NL', 'NO', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK',
    ];
@endphp

@if ($measurementId)
    {{-- The page shows no consent banner, so it sets no analytics cookies in those regions and no ad cookies anywhere. --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }

        gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'granted',
        });
        gtag('consent', 'default', { analytics_storage: 'denied', region: @js($consentRegions) });

        gtag('js', new Date());
        gtag('config', @js($measurementId));
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($measurementId) }}"></script>
@endif
