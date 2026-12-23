@props(['store'])

<x-icon :name="match ($store) { 'App Store' => 'app-store', 'Google Play' => 'google-play', default => 'globe' }" {{ $attributes }} />
